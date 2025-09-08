-- Datos de ejemplo para el Sistema de Gestión de Citas
-- Este archivo contiene datos de prueba para desarrollo y testing

-- Insertar clientes de ejemplo
INSERT INTO Customers (Id, Name, Email, created_at, updated_at) VALUES
(NEWID(), 'Juan Pérez García', 'juan.perez@email.com', GETDATE(), GETDATE()),
(NEWID(), 'María López Rodríguez', 'maria.lopez@email.com', GETDATE(), GETDATE()),
(NEWID(), 'Carlos Martínez Silva', 'carlos.martinez@email.com', GETDATE(), GETDATE()),
(NEWID(), 'Ana González Fernández', 'ana.gonzalez@email.com', GETDATE(), GETDATE()),
(NEWID(), 'Pedro Sánchez Ruiz', 'pedro.sanchez@email.com', GETDATE(), GETDATE()),
(NEWID(), 'Laura Jiménez Torres', 'laura.jimenez@email.com', GETDATE(), GETDATE()),
(NEWID(), 'Miguel Hernández Castro', 'miguel.hernandez@email.com', GETDATE(), GETDATE()),
(NEWID(), 'Carmen Díaz Moreno', 'carmen.diaz@email.com', GETDATE(), GETDATE()),
(NEWID(), 'Francisco Romero Vega', 'francisco.romero@email.com', GETDATE(), GETDATE()),
(NEWID(), 'Isabel Navarro Ramos', 'isabel.navarro@email.com', GETDATE(), GETDATE());

-- Obtener IDs de clientes para las citas
DECLARE @Customer1 UNIQUEIDENTIFIER = (SELECT TOP 1 Id FROM Customers WHERE Name = 'Juan Pérez García');
DECLARE @Customer2 UNIQUEIDENTIFIER = (SELECT TOP 1 Id FROM Customers WHERE Name = 'María López Rodríguez');
DECLARE @Customer3 UNIQUEIDENTIFIER = (SELECT TOP 1 Id FROM Customers WHERE Name = 'Carlos Martínez Silva');
DECLARE @Customer4 UNIQUEIDENTIFIER = (SELECT TOP 1 Id FROM Customers WHERE Name = 'Ana González Fernández');
DECLARE @Customer5 UNIQUEIDENTIFIER = (SELECT TOP 1 Id FROM Customers WHERE Name = 'Pedro Sánchez Ruiz');
DECLARE @Customer6 UNIQUEIDENTIFIER = (SELECT TOP 1 Id FROM Customers WHERE Name = 'Laura Jiménez Torres');
DECLARE @Customer7 UNIQUEIDENTIFIER = (SELECT TOP 1 Id FROM Customers WHERE Name = 'Miguel Hernández Castro');
DECLARE @Customer8 UNIQUEIDENTIFIER = (SELECT TOP 1 Id FROM Customers WHERE Name = 'Carmen Díaz Moreno');
DECLARE @Customer9 UNIQUEIDENTIFIER = (SELECT TOP 1 Id FROM Customers WHERE Name = 'Francisco Romero Vega');
DECLARE @Customer10 UNIQUEIDENTIFIER = (SELECT TOP 1 Id FROM Customers WHERE Name = 'Isabel Navarro Ramos');

-- Insertar citas de ejemplo
INSERT INTO Appointments (Id, CustomerId, DateTime, Status, created_at, updated_at) VALUES
(NEWID(), @Customer1, DATEADD(day, 1, GETDATE()), 'scheduled', GETDATE(), GETDATE()),
(NEWID(), @Customer2, DATEADD(day, 2, GETDATE()), 'scheduled', GETDATE(), GETDATE()),
(NEWID(), @Customer3, DATEADD(day, 3, GETDATE()), 'scheduled', GETDATE(), GETDATE()),
(NEWID(), @Customer4, DATEADD(day, 4, GETDATE()), 'scheduled', GETDATE(), GETDATE()),
(NEWID(), @Customer5, DATEADD(day, 5, GETDATE()), 'scheduled', GETDATE(), GETDATE()),
(NEWID(), @Customer6, DATEADD(day, 6, GETDATE()), 'scheduled', GETDATE(), GETDATE()),
(NEWID(), @Customer7, DATEADD(day, 7, GETDATE()), 'scheduled', GETDATE(), GETDATE()),
(NEWID(), @Customer8, DATEADD(day, 8, GETDATE()), 'scheduled', GETDATE(), GETDATE()),
(NEWID(), @Customer9, DATEADD(day, 9, GETDATE()), 'scheduled', GETDATE(), GETDATE()),
(NEWID(), @Customer10, DATEADD(day, 10, GETDATE()), 'scheduled', GETDATE(), GETDATE()),
(NEWID(), @Customer1, DATEADD(day, -1, GETDATE()), 'done', GETDATE(), GETDATE()),
(NEWID(), @Customer2, DATEADD(day, -2, GETDATE()), 'done', GETDATE(), GETDATE()),
(NEWID(), @Customer3, DATEADD(day, -3, GETDATE()), 'done', GETDATE(), GETDATE()),
(NEWID(), @Customer4, DATEADD(day, -4, GETDATE()), 'cancelled', GETDATE(), GETDATE()),
(NEWID(), @Customer5, DATEADD(day, -5, GETDATE()), 'cancelled', GETDATE(), GETDATE());

-- Consultas de verificación
PRINT 'Datos insertados exitosamente:';
PRINT 'Clientes: ' + CAST((SELECT COUNT(*) FROM Customers) AS NVARCHAR(10));
PRINT 'Citas: ' + CAST((SELECT COUNT(*) FROM Appointments) AS NVARCHAR(10));

-- Mostrar resumen por estado
SELECT 
    Status as 'Estado',
    COUNT(*) as 'Cantidad'
FROM Appointments 
GROUP BY Status
ORDER BY Status;

-- Mostrar próximas citas
SELECT TOP 5
    c.Name as 'Cliente',
    a.DateTime as 'Fecha y Hora',
    a.Status as 'Estado'
FROM Appointments a
INNER JOIN Customers c ON a.CustomerId = c.Id
WHERE a.DateTime >= GETDATE()
ORDER BY a.DateTime ASC;



