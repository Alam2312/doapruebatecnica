@extends('layouts.principal')

@section('title', 'Gestión de Citas - Sistema de Gestión de Citas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-calendar-alt me-2"></i>Gestión de Citas</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#appointmentModal" onclick="openAppointmentModal()">
                <i class="fas fa-plus me-1"></i>Nueva Cita
            </button>
        </div>
    </div>
</div>

<!-- Filtros -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h6 class="card-title">Filtros</h6>
                <div class="row">
                    <div class="col-md-3">
                        <label for="statusFilter" class="form-label">Estado</label>
                        <select class="form-select" id="statusFilter">
                            <option value="">Todos</option>
                            <option value="scheduled">Programada</option>
                            <option value="done">Completada</option>
                            <option value="cancelled">Cancelada</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="startDateFilter" class="form-label">Fecha Inicio</label>
                        <input type="date" class="form-control" id="startDateFilter">
                    </div>
                    <div class="col-md-3">
                        <label for="endDateFilter" class="form-label">Fecha Fin</label>
                        <input type="date" class="form-control" id="endDateFilter">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">&nbsp;</label>
                        <div>
                            <button class="btn btn-outline-primary" onclick="applyFilters()">
                                <i class="fas fa-filter me-1"></i>Filtrar
                            </button>
                            <button class="btn btn-outline-secondary" onclick="clearFilters()">
                                <i class="fas fa-times me-1"></i>Limpiar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabla de Citas -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Cliente</th>
                                <th>Fecha y Hora</th>
                                <th>Estado</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody id="appointmentsTableBody">
                            <!-- Los datos se cargarán aquí dinámicamente -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Nueva/Editar Cita -->
<div class="modal fade" id="appointmentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="appointmentModalTitle">Nueva Cita</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="appointmentForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="appointmentCustomer" class="form-label">Cliente *</label>
                        <select class="form-select" id="appointmentCustomer" required>
                            <option value="">Seleccionar cliente...</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="appointmentDateTime" class="form-label">Fecha y Hora *</label>
                        <input type="datetime-local" class="form-control" id="appointmentDateTime" required>
                    </div>
                    <div class="mb-3">
                        <label for="appointmentStatus" class="form-label">Estado</label>
                        <select class="form-select" id="appointmentStatus">
                            <option value="scheduled">Programada</option>
                            <option value="done">Completada</option>
                            <option value="cancelled">Cancelada</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let appointments = [];
let customers = [];
let editingAppointmentId = null;

// Cargar datos al iniciar
$(document).ready(function() {
    loadCustomers();
    loadAppointments();
    
    $('#appointmentForm').on('submit', function(e) {
        e.preventDefault();
        saveAppointment();
    });
    
    // Establecer fecha mínima como hoy
    const now = new Date();
    const minDateTime = now.toISOString().slice(0, 16);
    $('#appointmentDateTime').attr('min', minDateTime);
});

function loadCustomers() {
    $.ajax({
        url: 'http://localhost:5245/api/customers',
        method: 'GET',
        success: function(data) {
            console.log('Clientes cargados:', data); // Debug
            customers = data;
            populateCustomerSelect();
        },
        error: function(xhr) {
            console.error('Error cargando clientes:', xhr.responseText); // Debug
            showAlert('Error al cargar clientes: ' + (xhr.responseJSON?.message || 'Error desconocido'), 'danger');
        }
    });
}

function loadAppointments() {
    $.ajax({
        url: 'http://localhost:5245/api/appointments',
        method: 'GET',
        success: function(data) {
            appointments = data;
            renderAppointmentsTable();
        },
        error: function(xhr) {
            showAlert('Error al cargar citas: ' + (xhr.responseJSON?.message || 'Error desconocido'), 'danger');
        }
    });
}

function populateCustomerSelect() {
    const select = $('#appointmentCustomer');
    select.empty().append('<option value="">Seleccionar cliente...</option>');
    
    customers.forEach(customer => {
        select.append(`<option value="${customer.id}">${customer.name}</option>`);
    });
}

function renderAppointmentsTable() {
    const tbody = $('#appointmentsTableBody');
    tbody.empty();
    
    if (appointments.length === 0) {
        tbody.append('<tr><td colspan="6" class="text-center">No hay citas registradas</td></tr>');
        return;
    }
    
    appointments.forEach(appointment => {
        const row = `
            <tr>
                <td>${appointment.id.substring(0, 8)}...</td>
                <td>${appointment.customerName || 'Cliente no encontrado'}</td>
                <td>${formatDateTime(appointment.dateTime)}</td>
                <td><span class="badge bg-${getStatusColor(appointment.status)}">${getStatusText(appointment.status)}</span></td>
                <td>${formatDateTime(appointment.createdAt)}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="editAppointment('${appointment.id}')">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteAppointment('${appointment.id}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}

function formatDateTime(dateTimeString) {
    const date = new Date(dateTimeString);
    return date.toLocaleString('es-ES');
}

function getStatusColor(status) {
    switch(status) {
        case 'scheduled': return 'primary';
        case 'done': return 'success';
        case 'cancelled': return 'danger';
        default: return 'secondary';
    }
}

function getStatusText(status) {
    switch(status) {
        case 'scheduled': return 'Programada';
        case 'done': return 'Completada';
        case 'cancelled': return 'Cancelada';
        default: return status;
    }
}

function openAppointmentModal() {
    editingAppointmentId = null;
    $('#appointmentModalTitle').text('Nueva Cita');
    $('#appointmentForm')[0].reset();
    
    // Establecer fecha mínima como hoy
    const now = new Date();
    const minDateTime = now.toISOString().slice(0, 16);
    $('#appointmentDateTime').attr('min', minDateTime);
}

function editAppointment(id) {
    const appointment = appointments.find(a => a.id === id);
    if (!appointment) return;
    
    editingAppointmentId = id;
    $('#appointmentModalTitle').text('Editar Cita');
    $('#appointmentCustomer').val(appointment.customerId);
    $('#appointmentDateTime').val(new Date(appointment.dateTime).toISOString().slice(0, 16));
    $('#appointmentStatus').val(appointment.status);
    
    $('#appointmentModal').modal('show');
}

function saveAppointment() {
    const customerId = $('#appointmentCustomer').val();
    const dateTime = $('#appointmentDateTime').val();
    const status = $('#appointmentStatus').val();
    
    // Validaciones
    if (!customerId) {
        showAlert('Por favor selecciona un cliente', 'danger');
        return;
    }
    
    if (!dateTime) {
        showAlert('Por favor selecciona una fecha y hora', 'danger');
        return;
    }
    
    const formData = {
        customerId: customerId,
        dateTime: dateTime,
        status: status
    };
    
    console.log('Enviando datos:', formData); // Debug
    
    const url = editingAppointmentId ? `http://localhost:5245/api/appointments/${editingAppointmentId}` : 'http://localhost:5245/api/appointments';
    const method = editingAppointmentId ? 'PUT' : 'POST';
    
    $.ajax({
        url: url,
        method: method,
        contentType: 'application/json',
        data: JSON.stringify(formData),
        success: function() {
            showAlert(editingAppointmentId ? 'Cita actualizada exitosamente' : 'Cita creada exitosamente', 'success');
            $('#appointmentModal').modal('hide');
            loadAppointments();
        },
        error: function(xhr) {
            console.error('Error response:', xhr.responseText); // Debug
            const errorMessage = xhr.responseJSON?.message || xhr.responseText || 'Error al guardar la cita';
            showAlert('Error: ' + errorMessage, 'danger');
        }
    });
}

function deleteAppointment(id) {
    if (!confirm('¿Estás seguro de que deseas eliminar esta cita?')) return;
    
    $.ajax({
        url: `http://localhost:5245/api/appointments/${id}`,
        method: 'DELETE',
        success: function() {
            showAlert('Cita eliminada exitosamente', 'success');
            loadAppointments();
        },
        error: function(xhr) {
            const errorMessage = xhr.responseJSON?.message || 'Error al eliminar la cita';
            showAlert('Error: ' + errorMessage, 'danger');
        }
    });
}

function applyFilters() {
    const status = $('#statusFilter').val();
    const startDate = $('#startDateFilter').val();
    const endDate = $('#endDateFilter').val();
    
    let url = 'http://localhost:5245/api/appointments?';
    const params = [];
    
    if (status) params.push(`status=${status}`);
    if (startDate) params.push(`start_date=${startDate}`);
    if (endDate) params.push(`end_date=${endDate}`);
    
    if (params.length > 0) {
        url += params.join('&');
    }
    
    $.ajax({
        url: url,
        method: 'GET',
        success: function(data) {
            appointments = data;
            renderAppointmentsTable();
        },
        error: function(xhr) {
            showAlert('Error al aplicar filtros: ' + (xhr.responseJSON?.message || 'Error desconocido'), 'danger');
        }
    });
}

function clearFilters() {
    $('#statusFilter').val('');
    $('#startDateFilter').val('');
    $('#endDateFilter').val('');
    loadAppointments();
}

function showAlert(message, type) {
    const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('.container').prepend(alertHtml);
    
    setTimeout(() => {
        $('.alert').fadeOut();
    }, 5000);
}
</script>
@endsection