namespace DoaPruebaApi.Models
{
    public class CreateAppointmentDto
    {
        public Guid CustomerId { get; set; }
        public DateTime DateTime { get; set; }
        public string Status { get; set; } = "scheduled";
    }
}
