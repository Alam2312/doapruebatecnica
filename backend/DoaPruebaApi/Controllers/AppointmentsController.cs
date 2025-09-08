using Microsoft.AspNetCore.Mvc;
using Microsoft.EntityFrameworkCore;
using DoaPruebaApi.Data;
using DoaPruebaApi.Models;

namespace DoaPruebaApi.Controllers
{
    [ApiController]
    [Route("api/[controller]")]
    public class AppointmentsController : ControllerBase
    {
        private readonly AppDbContext _context;

        public AppointmentsController(AppDbContext context)
        {
            _context = context;
        }

        // GET: api/appointments
        [HttpGet]
        public async Task<ActionResult<IEnumerable<AppointmentDto>>> GetAppointments(
            [FromQuery] string? status,
            [FromQuery] DateTime? startDate,
            [FromQuery] DateTime? endDate)
        {
            var query = _context.Appointments
                .Include(a => a.Customer)
                .AsQueryable();

            // Apply filters
            if (!string.IsNullOrEmpty(status))
            {
                query = query.Where(a => a.Status.ToLower() == status.ToLower());
            }

            if (startDate.HasValue)
            {
                query = query.Where(a => a.DateTime >= startDate.Value);
            }

            if (endDate.HasValue)
            {
                query = query.Where(a => a.DateTime <= endDate.Value);
            }

            var appointments = await query.OrderBy(a => a.DateTime).ToListAsync();
            return appointments.Select(a => new AppointmentDto
            {
                Id = a.Id,
                CustomerId = a.CustomerId,
                CustomerName = a.Customer.Name,
                DateTime = a.DateTime,
                Status = a.Status,
                CreatedAt = a.CreatedAt,
                UpdatedAt = a.UpdatedAt
            }).ToList();
        }

        // GET: api/appointments/5
        [HttpGet("{id}")]
        public async Task<ActionResult<AppointmentDto>> GetAppointment(Guid id)
        {
            var appointment = await _context.Appointments
                .Include(a => a.Customer)
                .FirstOrDefaultAsync(a => a.Id == id);

            if (appointment == null)
            {
                return NotFound();
            }

            return new AppointmentDto
            {
                Id = appointment.Id,
                CustomerId = appointment.CustomerId,
                CustomerName = appointment.Customer.Name,
                DateTime = appointment.DateTime,
                Status = appointment.Status,
                CreatedAt = appointment.CreatedAt,
                UpdatedAt = appointment.UpdatedAt
            };
        }

        // POST: api/appointments
        [HttpPost]
        public async Task<ActionResult<AppointmentDto>> PostAppointment(CreateAppointmentDto createAppointmentDto)
        {
            if (!ModelState.IsValid)
            {
                return BadRequest(ModelState);
            }

            // Validate that the appointment is in the future
            if (createAppointmentDto.DateTime <= DateTime.UtcNow)
            {
                return BadRequest(new { message = "La cita debe ser programada para una fecha futura" });
            }

            // Check if customer exists
            var customer = await _context.Customers.FindAsync(createAppointmentDto.CustomerId);
            if (customer == null)
            {
                return BadRequest(new { message = "El cliente especificado no existe" });
            }

            // Check for double booking
            var existingAppointment = await _context.Appointments
                .FirstOrDefaultAsync(a => a.CustomerId == createAppointmentDto.CustomerId 
                                        && a.DateTime == createAppointmentDto.DateTime 
                                        && a.Status != "cancelled");

            if (existingAppointment != null)
            {
                return Conflict(new { message = "El cliente ya tiene una cita programada en esta fecha y hora" });
            }

            var appointment = new Appointment
            {
                Id = Guid.NewGuid(),
                CustomerId = createAppointmentDto.CustomerId,
                DateTime = createAppointmentDto.DateTime,
                Status = createAppointmentDto.Status,
                CreatedAt = DateTime.UtcNow,
                UpdatedAt = DateTime.UtcNow
            };

            _context.Appointments.Add(appointment);
            
            try
            {
                await _context.SaveChangesAsync();
            }
            catch (DbUpdateException)
            {
                return Conflict(new { message = "Ya existe una cita para este cliente en esta fecha y hora" });
            }

            // Load customer for response
            await _context.Entry(appointment)
                .Reference(a => a.Customer)
                .LoadAsync();

            return CreatedAtAction("GetAppointment", new { id = appointment.Id }, new AppointmentDto
            {
                Id = appointment.Id,
                CustomerId = appointment.CustomerId,
                CustomerName = appointment.Customer?.Name ?? "",
                DateTime = appointment.DateTime,
                Status = appointment.Status,
                CreatedAt = appointment.CreatedAt,
                UpdatedAt = appointment.UpdatedAt
            });
        }

        // PUT: api/appointments/5
        [HttpPut("{id}")]
        public async Task<IActionResult> PutAppointment(Guid id, Appointment appointment)
        {
            if (id != appointment.Id)
            {
                return BadRequest();
            }

            if (!ModelState.IsValid)
            {
                return BadRequest(ModelState);
            }

            // Validate that the appointment is in the future (if date is being changed)
            if (appointment.DateTime <= DateTime.UtcNow)
            {
                return BadRequest(new { message = "La cita debe ser programada para una fecha futura" });
            }

            // Check if customer exists (if customer is being changed)
            var customer = await _context.Customers.FindAsync(appointment.CustomerId);
            if (customer == null)
            {
                return BadRequest(new { message = "El cliente especificado no existe" });
            }

            // Check for double booking (excluding current appointment)
            var existingAppointment = await _context.Appointments
                .FirstOrDefaultAsync(a => a.CustomerId == appointment.CustomerId 
                                        && a.DateTime == appointment.DateTime 
                                        && a.Status != "cancelled"
                                        && a.Id != id);

            if (existingAppointment != null)
            {
                return Conflict(new { message = "El cliente ya tiene una cita programada en esta fecha y hora" });
            }

            appointment.UpdatedAt = DateTime.UtcNow;

            _context.Entry(appointment).State = EntityState.Modified;

            try
            {
                await _context.SaveChangesAsync();
            }
            catch (DbUpdateConcurrencyException)
            {
                if (!AppointmentExists(id))
                {
                    return NotFound();
                }
                else
                {
                    throw;
                }
            }
            catch (DbUpdateException)
            {
                return Conflict(new { message = "Ya existe una cita para este cliente en esta fecha y hora" });
            }

            return NoContent();
        }

        // DELETE: api/appointments/5
        [HttpDelete("{id}")]
        public async Task<IActionResult> DeleteAppointment(Guid id)
        {
            var appointment = await _context.Appointments.FindAsync(id);
            if (appointment == null)
            {
                return NotFound();
            }

            _context.Appointments.Remove(appointment);
            await _context.SaveChangesAsync();

            return NoContent();
        }

        private bool AppointmentExists(Guid id)
        {
            return _context.Appointments.Any(e => e.Id == id);
        }
    }
}



