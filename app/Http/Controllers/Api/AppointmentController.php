<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\QueryException;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Appointment::with('customer');

        // Filtros
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->byDateRange($request->start_date, $request->end_date);
        }

        if ($request->has('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $appointments = $query->orderBy('date_time', 'asc')->get();
        return response()->json($appointments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'customer_id' => 'required|exists:doaprueba,id',
                'date_time' => 'required|date|after:now',
                'status' => 'sometimes|in:scheduled,done,cancelled',
            ]);

            // Verificar que el cliente existe
            $customer = Customer::findOrFail($validated['customer_id']);

            // Verificar disponibilidad (evitar doble booking)
            $existingAppointment = Appointment::where('customer_id', $validated['customer_id'])
                ->where('date_time', $validated['date_time'])
                ->where('status', '!=', 'cancelled')
                ->first();

            if ($existingAppointment) {
                return response()->json([
                    'message' => 'El cliente ya tiene una cita programada en esta fecha y hora'
                ], 409);
            }

            $appointment = Appointment::create($validated);
            $appointment->load('customer');
            
            return response()->json($appointment, 201);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (QueryException $e) {
            if ($e->getCode() == 23000) { // Violación de constraint único
                return response()->json([
                    'message' => 'Ya existe una cita para este cliente en esta fecha y hora'
                ], 409);
            }
            throw $e;
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id): JsonResponse
    {
        $appointment = Appointment::with('customer')->findOrFail($id);
        return response()->json($appointment);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id): JsonResponse
    {
        try {
            $appointment = Appointment::findOrFail($id);
            
            $validated = $request->validate([
                'customer_id' => 'sometimes|exists:doaprueba,id',
                'date_time' => 'sometimes|date|after:now',
                'status' => 'sometimes|in:scheduled,done,cancelled',
            ]);

            // Verificar disponibilidad si se cambia la fecha/hora
            if (isset($validated['date_time']) || isset($validated['customer_id'])) {
                $customerId = $validated['customer_id'] ?? $appointment->customer_id;
                $dateTime = $validated['date_time'] ?? $appointment->date_time;
                
                $existingAppointment = Appointment::where('customer_id', $customerId)
                    ->where('date_time', $dateTime)
                    ->where('id', '!=', $id)
                    ->where('status', '!=', 'cancelled')
                    ->first();

                if ($existingAppointment) {
                    return response()->json([
                        'message' => 'El cliente ya tiene una cita programada en esta fecha y hora'
                    ], 409);
                }
            }

            $appointment->update($validated);
            $appointment->load('customer');
            
            return response()->json($appointment);
        } catch (ValidationException $e) {
            return response()->json(['errors' => $e->errors()], 422);
        } catch (QueryException $e) {
            if ($e->getCode() == 23000) {
                return response()->json([
                    'message' => 'Ya existe una cita para este cliente en esta fecha y hora'
                ], 409);
            }
            throw $e;
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id): JsonResponse
    {
        $appointment = Appointment::findOrFail($id);
        $appointment->delete();
        return response()->json(['message' => 'Cita eliminada exitosamente']);
    }
}
