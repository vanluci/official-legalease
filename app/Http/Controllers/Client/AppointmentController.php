<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use App\Mail\AppointmentScheduled;
use App\Notifications\NewAppointmentNotification;

class AppointmentController extends Controller
{
    public function index()
    {
        $appointments = Auth::user()
            ->appointments()
            ->with(['service'])
            ->orderBy('appointment_date', 'desc')
            ->paginate(10);

        return view('client.appointments.index', compact('appointments'));
    }

    public function create()
    {
        $services = Service::all();
        $existingAppointments = $this->getExistingAppointments();
        $settings = $this->getAppointmentSettings();

        return view('client.appointments.create', compact('services', 'existingAppointments', 'settings'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after_or_equal:today|before_or_equal:+30 days',
            'appointment_time' => 'required|date_format:H:i',
            'document_description' => 'required|string|min:10',
        ]);

        // Check if the time slot is available
        $existingAppointment = Appointment::where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->first();

        if ($existingAppointment) {
            return back()->withErrors(['appointment_time' => 'This time slot is no longer available.'])->withInput();
        }

        $appointment = new Appointment();
        $appointment->client_id = Auth::id();
        $appointment->service_id = $validated['service_id'];
        $appointment->appointment_date = $validated['appointment_date'];
        $appointment->appointment_time = $validated['appointment_time'];
        $appointment->notes = $validated['document_description'];
        $appointment->status = 'pending';
        $appointment->save();

        // Send confirmation email to client (best-effort)
        try {
            if (Auth::user() && Auth::user()->email) {
                Mail::to(Auth::user()->email)->send(new AppointmentScheduled($appointment));
            }
        } catch (\Exception $e) {
            // log or ignore; do not block user flow
        }

        // Notify admin users (best-effort)
        try {
            $admins = User::where('role', 'admin')->get();
            Notification::send($admins, new NewAppointmentNotification($appointment));
        } catch (\Exception $e) {
            // ignore
        }

        return redirect()
            ->route('client.appointments.show', $appointment)
            ->with('success', 'Appointment scheduled successfully.');
    }

    public function show(Appointment $appointment)
    {
        if (!Gate::allows('view', $appointment)) {
            abort(403);
        }

        $appointment->load('service');
        return view('client.appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        if (!Gate::allows('update', $appointment)) {
            abort(403);
        }

        if (!$appointment->canBeModified()) {
            return back()->with('error', 'This appointment can no longer be modified.');
        }

        $services = Service::all();
        $existingAppointments = $this->getExistingAppointments($appointment);
        $settings = $this->getAppointmentSettings();

        return view('client.appointments.edit', compact('appointment', 'services', 'existingAppointments', 'settings'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        if (!Gate::allows('update', $appointment)) {
            abort(403);
        }

        if (!$appointment->canBeModified()) {
            return back()->with('error', 'This appointment can no longer be modified.');
        }

        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'appointment_date' => 'required|date|after_or_equal:today|before_or_equal:+30 days',
            'appointment_time' => 'required|date_format:H:i',
            'document_description' => 'required|string|min:10',
        ]);

        $existingAppointment = Appointment::where('id', '!=', $appointment->id)
            ->where('appointment_date', $validated['appointment_date'])
            ->where('appointment_time', $validated['appointment_time'])
            ->first();

        if ($existingAppointment) {
            return back()->withErrors(['appointment_time' => 'This time slot is no longer available.'])->withInput();
        }

        $appointment->service_id = $validated['service_id'];
        $appointment->appointment_date = $validated['appointment_date'];
        $appointment->appointment_time = $validated['appointment_time'];
        $appointment->notes = $validated['document_description'];
        $appointment->save();

        return redirect()
            ->route('client.appointments.show', $appointment)
            ->with('success', 'Appointment updated successfully.');
    }

    public function destroy(Appointment $appointment)
    {
        if (!Gate::allows('delete', $appointment)) {
            abort(403);
        }

        if (!$appointment->canBeCancelled()) {
            return back()->with('error', 'This appointment can no longer be cancelled.');
        }

        $appointment->status = 'cancelled';
        $appointment->save();

        return redirect()
            ->route('client.appointments.index')
            ->with('success', 'Appointment cancelled successfully.');
    }

    /**
     * Return booked slots for a given date as JSON (for availability checks)
     */
    public function availability(Request $request)
    {
        $date = $request->query('date');
        if (!$date) {
            return response()->json(['booked' => []]);
        }

        $appointments = Appointment::where('status', '!=', 'cancelled')
            ->whereDate('appointment_date', $date)
            ->get();

        $booked = $appointments->map(function ($a) {
            // appointment_time stored as "H:i" string or Carbon
            if (is_string($a->appointment_time))
                return $a->appointment_time;
            return optional($a->appointment_time)->format('H:i');
        })->filter()->values()->all();

        return response()->json(['booked' => $booked]);
    }

    private function getExistingAppointments(Appointment $excludeAppointment = null)
    {
        $query = Appointment::where('status', '!=', 'cancelled')
            ->whereDate('appointment_date', '>=', today())
            ->whereDate('appointment_date', '<=', today()->addDays(30));

        if ($excludeAppointment) {
            $query->where('id', '!=', $excludeAppointment->id);
        }

        $appointments = $query->get();

        $existingSlots = [];
        foreach ($appointments as $appointment) {
            $date = $appointment->appointment_date->format('Y-m-d');
            if (!isset($existingSlots[$date])) {
                $existingSlots[$date] = [];
            }
            $existingSlots[$date][] = is_string($appointment->appointment_time) ? $appointment->appointment_time : $appointment->appointment_time->format('H:i');
        }

        return $existingSlots;
    }

    private function getAppointmentSettings()
    {
        return [
            'business_hours_start' => '09:00',
            'business_hours_end' => '17:00',
            'appointment_interval' => 30, // minutes
        ];
    }
}