<?php
// app/Http/Controllers/NotarialJournalController.php
namespace App\Http\Controllers;

use App\Models\NotarialJournal;
use App\Models\Appointment;
use Illuminate\Http\Request;

class NotarialJournalController extends Controller
{
    public function index()
    {
        $entries = NotarialJournal::with(['client', 'appointment'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('admin.journal.index', compact('entries'));
    }

    public function create()
    {
        $appointments = Appointment::where('status', 'completed')
            ->whereDoesntHave('notarialJournal')
            ->with('client')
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
        $appointment = Appointment::find($validated['appointment_id']);
        $validated['client_id'] = $appointment->client_id;

        NotarialJournal::create($validated);

        return redirect()->route('journal.index')
            ->with('success', 'Journal entry created successfully.');
    }

    public function show(NotarialJournal $journal)
    {
        return view('admin.journal.show', compact('journal'));
    }

    public function edit(NotarialJournal $journal)
    {
        $appointments = Appointment::where('status', 'completed')
            ->with('client')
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

        $journal->update($validated);

        return redirect()->route('journal.index')
            ->with('success', 'Journal entry updated successfully.');
    }

    public function destroy(NotarialJournal $journal)
    {
        $journal->delete();

        return redirect()->route('journal.index')
            ->with('success', 'Journal entry deleted successfully.');
    }
}