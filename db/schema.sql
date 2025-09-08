-- Esquema de Base de Datos para Sistema de Gestión de Citas
-- Compatible con SQL Server

-- Crear base de datos (opcional)
-- CREATE DATABASE appointments_db;

-- Usar la base de datos
-- USE appointments_db;

-- Tabla de Clientes (doaprueba)
CREATE TABLE doaprueba (
    Id UNIQUEIDENTIFIER DEFAULT NEWID() PRIMARY KEY,
    Name NVARCHAR(120) NOT NULL,
    Email NVARCHAR(255) NULL,
    created_at DATETIME2 DEFAULT GETDATE(),
    updated_at DATETIME2 DEFAULT GETDATE()
);

-- Tabla de Citas (doa)
CREATE TABLE doa (
    Id UNIQUEIDENTIFIER DEFAULT NEWID() PRIMARY KEY,
    CustomerId UNIQUEIDENTIFIER NOT NULL REFERENCES doaprueba(Id),
    DateTime DATETIME2 NOT NULL,
    Status NVARCHAR(20) NOT NULL DEFAULT 'scheduled' CHECK (Status IN ('scheduled','done','cancelled')),
    created_at DATETIME2 DEFAULT GETDATE(),
    updated_at DATETIME2 DEFAULT GETDATE()
);

-- Constraint único para evitar doble booking
CREATE UNIQUE INDEX UQ_Appointments_Slot ON doa(CustomerId, DateTime);

-- Índices adicionales para mejorar el rendimiento
CREATE INDEX IX_Appointments_DateTime ON doa(DateTime);
CREATE INDEX IX_Appointments_Status ON doa(Status);
CREATE INDEX IX_Appointments_CustomerId ON doa(CustomerId);
CREATE INDEX IX_Customers_Email ON doaprueba(Email);

-- Comentarios en las tablas
EXEC sp_addextendedproperty 
    @name = N'MS_Description', 
    @value = N'Tabla que almacena la información de los clientes del sistema', 
    @level0type = N'SCHEMA', @level0name = N'dbo', 
    @level1type = N'TABLE', @level1name = N'doaprueba';

EXEC sp_addextendedproperty 
    @name = N'MS_Description', 
    @value = N'Tabla que almacena las citas programadas por los clientes', 
    @level0type = N'SCHEMA', @level0name = N'dbo', 
    @level1type = N'TABLE', @level1name = N'doa';

-- Comentarios en las columnas
EXEC sp_addextendedproperty 
    @name = N'MS_Description', 
    @value = N'Identificador único del cliente', 
    @level0type = N'SCHEMA', @level0name = N'dbo', 
    @level1type = N'TABLE', @level1name = N'doaprueba', 
    @level2type = N'COLUMN', @level2name = N'Id';

EXEC sp_addextendedproperty 
    @name = N'MS_Description', 
    @value = N'Nombre completo del cliente', 
    @level0type = N'SCHEMA', @level0name = N'dbo', 
    @level1type = N'TABLE', @level1name = N'doaprueba', 
    @level2type = N'COLUMN', @level2name = N'Name';

EXEC sp_addextendedproperty 
    @name = N'MS_Description', 
    @value = N'Dirección de correo electrónico del cliente', 
    @level0type = N'SCHEMA', @level0name = N'dbo', 
    @level1type = N'TABLE', @level1name = N'doaprueba', 
    @level2type = N'COLUMN', @level2name = N'Email';

EXEC sp_addextendedproperty 
    @name = N'MS_Description', 
    @value = N'Identificador único de la cita', 
    @level0type = N'SCHEMA', @level0name = N'dbo', 
    @level1type = N'TABLE', @level1name = N'doa', 
    @level2type = N'COLUMN', @level2name = N'Id';

EXEC sp_addextendedproperty 
    @name = N'MS_Description', 
    @value = N'Referencia al cliente que tiene la cita', 
    @level0type = N'SCHEMA', @level0name = N'dbo', 
    @level1type = N'TABLE', @level1name = N'doa', 
    @level2type = N'COLUMN', @level2name = N'CustomerId';

EXEC sp_addextendedproperty 
    @name = N'MS_Description', 
    @value = N'Fecha y hora programada para la cita', 
    @level0type = N'SCHEMA', @level0name = N'dbo', 
    @level1type = N'TABLE', @level1name = N'doa', 
    @level2type = N'COLUMN', @level2name = N'DateTime';

EXEC sp_addextendedproperty 
    @name = N'MS_Description', 
    @value = N'Estado actual de la cita: scheduled, done, cancelled', 
    @level0type = N'SCHEMA', @level0name = N'dbo', 
    @level1type = N'TABLE', @level1name = N'doa', 
    @level2type = N'COLUMN', @level2name = N'Status';
