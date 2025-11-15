<?php
// app/Http/Controllers/AdminController.php
namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use App\Models\NotarialJournal;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $todayAppointments = Appointment::today()->count();
        $totalClients = User::where('role', 'client')->count();
        $pendingActions = Appointment::pending()->count();

        // Calculate monthly revenue
        $monthlyRevenue = NotarialJournal::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('notarial_fee');

        $todaysAppointments = Appointment::with(['client', 'service'])
            ->whereDate('appointment_date', today())
            ->orderBy('appointment_time')
            ->get();

        return view('admin.dashboard', compact(
            'todayAppointments',
            'totalClients',
            'monthlyRevenue',
            'pendingActions',
            'todaysAppointments'
        ));
    }

    public function reports()
    {
        return view('admin.reports.index');
    }

    public function appointmentsReport(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth());

        $appointments = Appointment::with(['client', 'service'])
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->orderBy('appointment_date')
            ->paginate(15);

        return view('admin.reports.appointments', compact('appointments', 'startDate', 'endDate'));
    }

    public function revenueReport(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth());

        $revenue = NotarialJournal::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(notarial_fee) as total_revenue'),
            DB::raw('COUNT(*) as total_transactions')
        )
            ->whereBetween('created_at', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return view('admin.reports.revenue', compact('revenue', 'startDate', 'endDate'));
    }

    public function servicesReport()
    {
        $services = Service::withCount([
            'appointments' => function ($query) {
                $query->whereMonth('appointment_date', Carbon::now()->month);
            }
        ])
            ->orderByDesc('appointments_count')
            ->get();

        return view('admin.reports.services', compact('services'));
    }

    public function exportReport(Request $request, $type)
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth());
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth());

        switch ($type) {
            case 'appointments':
                $data = Appointment::with(['client', 'service'])
                    ->whereBetween('appointment_date', [$startDate, $endDate])
                    ->get();
                break;
            case 'revenue':
                $data = NotarialJournal::whereBetween('created_at', [$startDate, $endDate])
                    ->get();
                break;
            case 'services':
                $data = Service::withCount('appointments')
                    ->get();
                break;
            default:
                return redirect()->back()->with('error', 'Invalid report type.');
        }

        // TODO: Implement export functionality (CSV, Excel, PDF)
        return redirect()->back()->with('success', 'Report exported successfully.');
    }

    public function settings()
    {
        return view('admin.settings.index');
    }

    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_email' => 'required|email',
            'appointment_interval' => 'required|integer|min:15',
            'business_hours_start' => 'required|date_format:H:i',
            'business_hours_end' => 'required|date_format:H:i',
            'notarial_fee_minimum' => 'required|numeric|min:0',
        ]);

        foreach ($validated as $key => $value) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Settings updated successfully.');
    }
}