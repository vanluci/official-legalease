<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\NotarialJournal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ClientController extends Controller
{
    public function dashboard()
    {
        $user = auth()->user();

        $upcomingAppointments = Appointment::where('client_id', $user->id)
            ->where('appointment_date', '>=', today())
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->limit(5)
            ->get();

        $pastAppointments = Appointment::where('client_id', $user->id)
            ->where('appointment_date', '<', today())
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->limit(5)
            ->get();

        $notarialServices = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('client.dashboard', compact('upcomingAppointments', 'pastAppointments', 'notarialServices'));
    }

    /**
     * Display a listing of the client's appointments.
     */
    public function index()
    {
        $appointments = Appointment::where('client_id', auth()->id())
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(10);

        return view('client.appointments.index', compact('appointments'));
    }

    /**
     * Show the form for creating a new appointment.
     */
    public function create()
    {
        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        $settings = [
            'business_hours_start' => '09:00',
            'business_hours_end' => '17:00',
            'appointment_interval' => 30
        ];

        // Get all appointments for the next 7 days to check availability
        $existingAppointments = Appointment::whereBetween('appointment_date', [
            now()->startOfDay(),
            now()->addDays(7)->endOfDay()
        ])
            ->get()
            ->groupBy('appointment_date')
            ->map(function ($items) {
                return $items->pluck('appointment_time')->toArray();
            })
            ->toArray();

        return view('client.appointments.create', compact('services', 'settings', 'existingAppointments'));
    }

    /**
     * Store a newly created appointment in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'document_description' => 'required|string|max:500',
        ]);

        // Map document_description => notes (database column)
        $appointment = new Appointment();
        $appointment->client_id = auth()->id();
        $appointment->service_id = $validated['service_id'];
        $appointment->appointment_date = $validated['appointment_date'];
        $appointment->appointment_time = $validated['appointment_time'];
        $appointment->notes = $validated['document_description'];
        $appointment->status = 'pending';
        $appointment->save();

        return redirect()->route('client.appointments.index')
            ->with('success', 'Appointment requested successfully. Please wait for confirmation.');
    }

    /**
     * Display the specified appointment.
     */
    public function show(Appointment $appointment)
    {
        if ($appointment->client_id !== auth()->id()) {
            abort(403);
        }

        return view('client.appointments.show', compact('appointment'));
    }

    /**
     * Show the form for editing the specified appointment.
     */
    public function edit(Appointment $appointment)
    {
        if ($appointment->client_id !== auth()->id()) {
            abort(403);
        }

        if ($appointment->status !== 'pending') {
            return redirect()->route('client.appointments.show', $appointment)
                ->with('error', 'Only pending appointments can be edited.');
        }

        $services = Service::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('client.appointments.edit', compact('appointment', 'services'));
    }

    /**
     * Update the specified appointment in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        if ($appointment->client_id !== auth()->id()) {
            abort(403);
        }

        if ($appointment->status !== 'pending') {
            return redirect()->route('client.appointments.show', $appointment)
                ->with('error', 'Only pending appointments can be updated.');
        }

        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after_or_equal:today',
            'appointment_time' => 'required|date_format:H:i',
            'document_description' => 'required|string|max:500',
        ]);

        $appointment->update($validated);

        return redirect()->route('client.appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully.');
    }

    /**
     * Cancel the specified appointment.
     */
    public function destroy(Appointment $appointment)
    {
        if ($appointment->client_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($appointment->status, ['pending', 'confirmed'])) {
            return redirect()->route('client.appointments.show', $appointment)
                ->with('error', 'This appointment cannot be cancelled.');
        }

        $appointment->status = 'cancelled';
        $appointment->save();

        return redirect()->route('client.appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }
}
