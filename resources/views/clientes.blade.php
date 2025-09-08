@extends('layouts.principal')

@section('title', 'Gestión de Clientes - Sistema de Gestión de Citas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-users me-2"></i>Gestión de Clientes</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#customerModal" onclick="openCustomerModal()">
                <i class="fas fa-plus me-1"></i>Nuevo Cliente
            </button>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="customersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Citas</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Los datos se cargarán dinámicamente -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para crear/editar cliente -->
<div class="modal fade" id="customerModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="customerModalTitle">Nuevo Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="customerForm">
                <div class="modal-body">
                    <input type="hidden" id="customerId">
                    <div class="mb-3">
                        <label for="customerName" class="form-label">Nombre *</label>
                        <input type="text" class="form-control" id="customerName" required maxlength="120">
                        <div class="invalid-feedback"></div>
                    </div>
                    <div class="mb-3">
                        <label for="customerEmail" class="form-label">Email</label>
                        <input type="email" class="form-control" id="customerEmail" maxlength="255">
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i>Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
let customers = [];
let editingCustomerId = null;

// Cargar clientes al iniciar
$(document).ready(function() {
    loadCustomers();
    
    $('#customerForm').on('submit', function(e) {
        e.preventDefault();
        saveCustomer();
    });
});

function loadCustomers() {
    $.ajax({
        url: 'http://localhost:5245/api/customers',
        method: 'GET',
        success: function(data) {
            customers = data;
            renderCustomersTable();
        },
        error: function(xhr) {
            showAlert('Error al cargar clientes: ' + xhr.responseJSON?.message || 'Error desconocido', 'danger');
        }
    });
}

function renderCustomersTable() {
    const tbody = $('#customersTable tbody');
    tbody.empty();
    
    customers.forEach(customer => {
        const row = `
            <tr>
                <td><small class="text-muted">${customer.id.substring(0, 8)}...</small></td>
                <td>${customer.name}</td>
                <td>${customer.email || '<span class="text-muted">Sin email</span>'}</td>
                <td><span class="badge bg-info">${customer.appointments ? customer.appointments.length : 0}</span></td>
                <td><small class="text-muted">${new Date(customer.created_at).toLocaleDateString()}</small></td>
                <td>
                    <button class="btn btn-sm btn-outline-primary me-1" onclick="editCustomer('${customer.id}')">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" onclick="deleteCustomer('${customer.id}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });
}

function openCustomerModal() {
    editingCustomerId = null;
    $('#customerModalTitle').text('Nuevo Cliente');
    $('#customerForm')[0].reset();
    $('#customerId').val('');
    clearValidationErrors();
}

function editCustomer(id) {
    const customer = customers.find(c => c.id === id);
    if (!customer) return;
    
    editingCustomerId = id;
    $('#customerModalTitle').text('Editar Cliente');
    $('#customerId').val(customer.id);
    $('#customerName').val(customer.name);
    $('#customerEmail').val(customer.email || '');
    clearValidationErrors();
    
    $('#customerModal').modal('show');
}

function saveCustomer() {
    const formData = {
        name: $('#customerName').val(),
        email: $('#customerEmail').val() || null
    };
    
    const url = editingCustomerId ? `http://localhost:5245/api/customers/${editingCustomerId}` : 'http://localhost:5245/api/customers';
    const method = editingCustomerId ? 'PUT' : 'POST';
    
    $.ajax({
        url: url,
        method: method,
        contentType: 'application/json',
        data: JSON.stringify(formData),
        success: function(data) {
            $('#customerModal').modal('hide');
            showAlert(editingCustomerId ? 'Cliente actualizado exitosamente' : 'Cliente creado exitosamente', 'success');
            loadCustomers();
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                showValidationErrors(xhr.responseJSON.errors);
            } else {
                showAlert('Error al guardar cliente: ' + (xhr.responseJSON?.message || 'Error desconocido'), 'danger');
            }
        }
    });
}

function deleteCustomer(id) {
    if (!confirm('¿Estás seguro de que deseas eliminar este cliente?')) return;
    
    $.ajax({
        url: `http://localhost:5245/api/customers/${id}`,
        method: 'DELETE',
        success: function() {
            showAlert('Cliente eliminado exitosamente', 'success');
            loadCustomers();
        },
        error: function(xhr) {
            showAlert('Error al eliminar cliente: ' + (xhr.responseJSON?.message || 'Error desconocido'), 'danger');
        }
    });
}

function showValidationErrors(errors) {
    clearValidationErrors();
    
    Object.keys(errors).forEach(field => {
        const input = $(`#customer${field.charAt(0).toUpperCase() + field.slice(1)}`);
        input.addClass('is-invalid');
        input.siblings('.invalid-feedback').text(errors[field][0]);
    });
}

function clearValidationErrors() {
    $('.form-control').removeClass('is-invalid');
    $('.invalid-feedback').text('');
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
