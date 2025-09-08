using Microsoft.EntityFrameworkCore;
using DoaPruebaApi.Models;

namespace DoaPruebaApi.Data
{
    public class AppDbContext : DbContext
    {
        public AppDbContext(DbContextOptions<AppDbContext> options) : base(options)
        {
        }

        public DbSet<Customer> Customers { get; set; }
        public DbSet<Appointment> Appointments { get; set; }

        protected override void OnModelCreating(ModelBuilder modelBuilder)
        {
            base.OnModelCreating(modelBuilder);

            // Configure Customer entity
            modelBuilder.Entity<Customer>(entity =>
            {
                entity.HasKey(e => e.Id);
                entity.Property(e => e.Name).IsRequired().HasMaxLength(120);
                entity.Property(e => e.Email).HasMaxLength(255);
            });

            // Configure Appointment entity
            modelBuilder.Entity<Appointment>(entity =>
            {
                entity.HasKey(e => e.Id);
                entity.Property(e => e.Status).IsRequired().HasMaxLength(20).HasDefaultValue("scheduled");

                // Foreign key relationship
                entity.HasOne(e => e.Customer)
                      .WithMany(c => c.Appointments)
                      .HasForeignKey(e => e.CustomerId)
                      .OnDelete(DeleteBehavior.Cascade);

                // Unique constraint to prevent double booking
                entity.HasIndex(e => new { e.CustomerId, e.DateTime })
                      .HasDatabaseName("UQ_Appointments_Slot")
                      .IsUnique();
            });

            // Seed data
            SeedData(modelBuilder);
        }

        private void SeedData(ModelBuilder modelBuilder)
        {
            var customers = new List<Customer>
            {
                new Customer { Id = Guid.NewGuid(), Name = "Juan Pérez García", Email = "juan.perez@email.com" },
                new Customer { Id = Guid.NewGuid(), Name = "María López Rodríguez", Email = "maria.lopez@email.com" },
                new Customer { Id = Guid.NewGuid(), Name = "Carlos Martínez Silva", Email = "carlos.martinez@email.com" },
                new Customer { Id = Guid.NewGuid(), Name = "Ana González Fernández", Email = "ana.gonzalez@email.com" },
                new Customer { Id = Guid.NewGuid(), Name = "Pedro Sánchez Ruiz", Email = "pedro.sanchez@email.com" }
            };

            modelBuilder.Entity<Customer>().HasData(customers);

            var appointments = new List<Appointment>();
            foreach (var customer in customers)
            {
                appointments.AddRange(new[]
                {
                    new Appointment 
                    { 
                        Id = Guid.NewGuid(), 
                        CustomerId = customer.Id, 
                        DateTime = DateTime.UtcNow.AddDays(1), 
                        Status = "scheduled" 
                    },
                    new Appointment 
                    { 
                        Id = Guid.NewGuid(), 
                        CustomerId = customer.Id, 
                        DateTime = DateTime.UtcNow.AddDays(3), 
                        Status = "scheduled" 
                    },
                    new Appointment 
                    { 
                        Id = Guid.NewGuid(), 
                        CustomerId = customer.Id, 
                        DateTime = DateTime.UtcNow.AddDays(-1), 
                        Status = "done" 
                    }
                });
            }

            modelBuilder.Entity<Appointment>().HasData(appointments);
        }
    }
}
