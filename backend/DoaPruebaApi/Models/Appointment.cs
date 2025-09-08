using System.ComponentModel.DataAnnotations;
using System.ComponentModel.DataAnnotations.Schema;

namespace DoaPruebaApi.Models
{
    [Table("doa")]
    public class Appointment
    {
        [Key]
        public Guid Id { get; set; }

        [Required]
        public Guid CustomerId { get; set; }

        [Required]
        public DateTime DateTime { get; set; }

        [Required]
        [StringLength(20)]
        public string Status { get; set; } = "scheduled";

        public DateTime CreatedAt { get; set; } = DateTime.UtcNow;
        public DateTime UpdatedAt { get; set; } = DateTime.UtcNow;

        // Navigation property
        [ForeignKey("CustomerId")]
        public virtual Customer Customer { get; set; } = null!;
    }

    public enum AppointmentStatus
    {
        Scheduled,
        Done,
        Cancelled
    }
}



