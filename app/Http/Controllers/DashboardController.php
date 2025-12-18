<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Check if user is admin using the is_admin field
        if ($user->is_admin) {
            return $this->adminDashboard();
        }

        return $this->userDashboard();
    }

    private function userDashboard()
    {
        $user = Auth::user();
        $todayAttendance = $user->today_attendance;

        $monthlyAttendance = $user->monthly_attendance;


        $stats = $user->attendance_stats;

        return view('dashboard', compact('todayAttendance', 'monthlyAttendance', 'stats'));
    }

    public function adminIndex()
    {
        $totalUsers = User::count();
        $todayAttendances = Attendance::today()->count();
        $thisMonthAttendances = Attendance::thisMonth()->count();
        $lateToday = Attendance::today()->where('status', 'late')->count();

        $recentAttendances = Attendance::with('user')
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();


        $monthlyStats = Attendance::thisMonth()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Get daily attendance trend for current month
        $attendanceTrend = Attendance::thisMonth()
            ->selectRaw('DATE(date) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        $recentTransactions = Transaction::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $totalTransactions = Transaction::count();
        $completedTransactions = Transaction::where('status', 'completed')->count();
        $pendingTransactions = Transaction::where('status', 'pending')->count();

        return view('admin.dashboard', compact(
            'totalUsers',
            'todayAttendances',
            'thisMonthAttendances',
            'lateToday',
            'recentAttendances',

            'monthlyStats',
            'attendanceTrend',
            'recentTransactions',
            'totalTransactions',
            'completedTransactions',
            'pendingTransactions'
        ));
    }

    private function adminDashboard()
    {
        return $this->adminIndex();
    }
}
