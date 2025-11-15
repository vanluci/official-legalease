<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotarialJournal;
use App\Models\Appointment;
use Illuminate\Http\Request;

class NotarialJournalController extends Controller
{
    public function index()
    {
        $entries = NotarialJournal::with(['client', 'appointment.service'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.journal.index', compact('entries'));
    }

    public function create()
    {
        $appointments = Appointment::where('status', 'completed')
            ->whereDoesntHave('notarialJournal')
            ->with(['client', 'service'])
            ->get();

        return view('admin.journal.create', compact('appointments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'document_type' => 'required|string|max:255',
            'id_type' => 'required|string|max:255',
            'id_number' => 'required|string|max:255',
            'notarial_fee' => 'required|numeric|min:0',
            'additional_notes' => 'nullable|string',
        ]);

        // Get client_id from appointment
        $appointment = Appointment::findOrFail($validated['appointment_id']);
        $validated['client_id'] = $appointment->client_id;

        NotarialJournal::create($validated);

        return redirect()
            ->route('admin.journal.index')
            ->with('success', 'Journal entry created successfully.');
    }

    public function show(NotarialJournal $journal)
    {
        $journal->load(['client', 'appointment.service']);
        return view('admin.journal.show', compact('journal'));
    }

    public function edit(NotarialJournal $journal)
    {
        $appointments = Appointment::where('status', 'completed')
            ->where(function ($query) use ($journal) {
                $query->whereDoesntHave('notarialJournal')
                    ->orWhere('id', $journal->appointment_id);
            })
            ->with(['client', 'service'])
            ->get();

        return view('admin.journal.edit', compact('journal', 'appointments'));
    }

    public function update(Request $request, NotarialJournal $journal)
    {
        $validated = $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
            'document_type' => 'required|string|max:255',
            'id_type' => 'required|string|max:255',
            'id_number' => 'required|string|max:255',
            'notarial_fee' => 'required|numeric|min:0',
            'additional_notes' => 'nullable|string',
        ]);

        // Update client_id if appointment changed
        if ($journal->appointment_id !== $validated['appointment_id']) {
            $appointment = Appointment::findOrFail($validated['appointment_id']);
            $validated['client_id'] = $appointment->client_id;
        }

        $journal->update($validated);

        return redirect()
            ->route('admin.journal.index')
            ->with('success', 'Journal entry updated successfully.');
    }

    public function destroy(NotarialJournal $journal)
    {
        $journal->delete();

        return redirect()
            ->route('admin.journal.index')
            ->with('success', 'Journal entry deleted successfully.');
    }
}