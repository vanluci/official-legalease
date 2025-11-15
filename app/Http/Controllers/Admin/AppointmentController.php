<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use App\Models\NotarialJournal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Appointment::with(['client', 'service'])
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('admin.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $clients = User::where('role', 'client')->orderBy('first_name')->get();
        $services = Service::active()->orderBy('name')->get();
        return view('admin.appointments.create', compact('clients', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after:today',
            'appointment_time' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Combine date and time
        $appointmentDateTime = Carbon::parse($validated['appointment_date'])
            ->setTimeFromTimeString($validated['appointment_time']);

        // Check for scheduling conflicts
        $conflicts = Appointment::where('appointment_date', $appointmentDateTime->toDateString())
            ->where(function ($query) use ($validated, $appointmentDateTime) {
                $query->where('service_id', $validated['service_id'])
                    ->orWhere('client_id', $validated['client_id']);
            })
            ->exists();

        if ($conflicts) {
            return back()
                ->withInput()
                ->with('error', 'There is a scheduling conflict. Please choose a different time.');
        }

        // Store appointment with separate date and time fields
        Appointment::create([
            'client_id' => $validated['client_id'],
            'service_id' => $validated['service_id'],
            'appointment_date' => $appointmentDateTime->toDateString(),
            'appointment_time' => $validated['appointment_time'],
            'status' => 'pending',
            'notes' => $validated['notes'],
        ]);

        return redirect()
            ->route('admin.appointments.index')
            ->with('success', 'Appointment created successfully.');
    }

    public function show(Appointment $appointment)
    {
        $appointment->load(['client', 'service']);
        return view('admin.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        $clients = User::where('role', 'client')->orderBy('first_name')->get();
        $services = Service::active()->orderBy('name')->get();
        return view('admin.appointments.edit', compact('appointment', 'clients', 'services'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        // If this is a status-only update (from show page buttons)
        if ($request->has('status') && !$request->has('client_id')) {
            $validated = $request->validate([
                'status' => 'required|in:pending,confirmed,cancelled,completed',
                'service_fee' => 'required_if:status,completed|numeric|min:0',
                'completion_notes' => 'nullable|string'
            ]);

            // If completing the appointment, create a journal entry
            if ($validated['status'] === 'completed') {
                // Explicitly load the service relationship and get service details
                $service = Service::find($appointment->service_id);
                if (!$service) {
                    return back()->with('error', 'Service not found');
                }

                $appointment->notarialJournal()->create([
                    'client_id' => $appointment->client_id,
                    'document_type' => $service['name'],
                    'id_type' => 'Government ID', // Default value
                    'id_number' => 'N/A', // Default value
                    'notarial_fee' => $validated['service_fee'],
                    'additional_notes' => $validated['completion_notes'] ?? null
                ]);
            }

            $appointment->update([
                'status' => $validated['status'],
                'notes' => $appointment->notes . "\n\n" . ($validated['completion_notes'] ?? ''),
            ]);

            return redirect()
                ->route('admin.appointments.show', $appointment)
                ->with('success', 'Appointment status updated successfully.');
        }

        // For full appointment updates (from edit page)
        $validated = $request->validate([
            'client_id' => 'required|exists:users,id',
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required|date_format:H:i',
            'status' => 'required|in:pending,confirmed,cancelled,completed',
            'notes' => 'nullable|string|max:1000',
        ]);

        // Combine date and time
        $appointmentDateTime = Carbon::parse($validated['appointment_date'])
            ->setTimeFromTimeString($validated['appointment_time']);

        // Check for scheduling conflicts (excluding current appointment)
        $conflicts = Appointment::where('id', '!=', $appointment->id)
            ->where('appointment_date', $appointmentDateTime->toDateString())
            ->where(function ($query) use ($validated, $appointmentDateTime) {
                $query->where('service_id', $validated['service_id'])
                    ->orWhere('client_id', $validated['client_id']);
            })
            ->exists();

        if ($conflicts) {
            return back()
                ->withInput()
                ->with('error', 'There is a scheduling conflict. Please choose a different time.');
        }

        $appointment->update([
            'client_id' => $validated['client_id'],
            'service_id' => $validated['service_id'],
            'appointment_date' => $appointmentDateTime->toDateString(),
            'appointment_time' => $validated['appointment_time'],
            'status' => $validated['status'],
            'notes' => $validated['notes'],
        ]);

        return redirect()
            ->route('admin.appointments.index')
            ->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        // Don't allow deletion of completed appointments that have journal entries
        if ($appointment->status === 'completed' && $appointment->notarialJournal()->exists()) {
            return back()->with('error', 'Cannot delete appointment with associated journal entry.');
        }

        $appointment->delete();

        return redirect()
            ->route('admin.appointments.index')
            ->with('success', 'Appointment deleted successfully.');
    }
}