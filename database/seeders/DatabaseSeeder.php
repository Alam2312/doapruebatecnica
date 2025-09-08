<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Appointment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear clientes de ejemplo
        $customers = [
            ['name' => 'Juan Pérez García', 'email' => 'juan.perez@email.com'],
            ['name' => 'María López Rodríguez', 'email' => 'maria.lopez@email.com'],
            ['name' => 'Carlos Martínez Silva', 'email' => 'carlos.martinez@email.com'],
            ['name' => 'Ana González Fernández', 'email' => 'ana.gonzalez@email.com'],
            ['name' => 'Pedro Sánchez Ruiz', 'email' => 'pedro.sanchez@email.com'],
        ];

        foreach ($customers as $customerData) {
            $customer = Customer::create([
                'id' => Str::uuid(),
                'name' => $customerData['name'],
                'email' => $customerData['email'],
            ]);

            // Crear citas para cada cliente
            $appointments = [
                ['date_time' => now()->addDays(1), 'status' => 'scheduled'],
                ['date_time' => now()->addDays(3), 'status' => 'scheduled'],
                ['date_time' => now()->subDays(1), 'status' => 'done'],
            ];

            foreach ($appointments as $appointmentData) {
                Appointment::create([
                    'id' => Str::uuid(),
                    'customer_id' => $customer->id,
                    'date_time' => $appointmentData['date_time'],
                    'status' => $appointmentData['status'],
                ]);
            }
        }
    }
}
