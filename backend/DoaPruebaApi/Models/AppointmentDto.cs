namespace DoaPruebaApi.Models
{
    public class AppointmentDto
    {
        public Guid Id { get; set; }
        public Guid CustomerId { get; set; }
        public string CustomerName { get; set; } = string.Empty;
        public DateTime DateTime { get; set; }
        public string Status { get; set; } = "scheduled";
        public DateTime CreatedAt { get; set; }
        public DateTime UpdatedAt { get; set; }
    }
}
