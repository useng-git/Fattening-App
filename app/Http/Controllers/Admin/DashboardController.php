<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Domba;
use App\Models\RekamBobot;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        // Get today's date
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        
        // User statistics
        $userStats = [
            'total' => User::count(),
            'active' => User::where('status', 'active')->count(),
            'inactive' => User::where('status', 'inactive')->count(),
            'admin' => User::where('role', 'admin')->count(),
            'peternak' => User::where('role', 'peternak')->count(),
            'new_today' => User::whereDate('created_at', $today)->count(),
            'new_this_month' => User::where('created_at', '>=', $startOfMonth)->count(),
        ];
        
        // Domba statistics
        $dombaStats = [
            'total' => Domba::count(),
            'jantan' => Domba::where('jenis_kelamin', 'jantan')->count(),
            'betina' => Domba::where('jenis_kelamin', 'betina')->count(),
            'new_today' => Domba::whereDate('created_at', $today)->count(),
            'new_this_month' => Domba::where('created_at', '>=', $startOfMonth)->count(),
            'without_data' => Domba::whereDoesntHave('rekamBobots')->count(),
        ];
        
        // Rekam Bobot statistics
        $rekamStats = [
            'total' => RekamBobot::count(),
            'today' => RekamBobot::whereDate('created_at', $today)->count(),
            'this_month' => RekamBobot::where('created_at', '>=', $startOfMonth)->count(),
            'average_weight' => RekamBobot::avg('bobot') ?? 0,
        ];
        
        // Recent users (last 5)
        $recentUsers = User::latest()->take(5)->get();
        
        // Recent activities
        $recentActivities = $this->getRecentActivities();
        
        // System info
        $systemInfo = [
            'app_version' => '1.0.0',
            'laravel_version' => app()->version(),
            'php_version' => PHP_VERSION,
            'server_time' => now()->format('d F Y H:i:s'),
            'total_users' => $userStats['total'],
            'total_domba' => $dombaStats['total'],
            'total_records' => $rekamStats['total'],
        ];

        return view('admin.dashboard', compact(
            'userStats', 
            'dombaStats', 
            'rekamStats', 
            'recentUsers', 
            'recentActivities',
            'systemInfo'
        ));
    }
    
    private function getRecentActivities()
    {
        $today = Carbon::today();
        
        return [
            'new_users_today' => User::whereDate('created_at', $today)->count(),
            'new_domba_today' => Domba::whereDate('created_at', $today)->count(),
            'new_rekam_today' => RekamBobot::whereDate('created_at', $today)->count(),
            'login_today' => 0, // You can add login tracking if needed
            'user_registrations' => User::whereDate('created_at', '>=', $today->subDays(7))->count(),
            'domba_added' => Domba::whereDate('created_at', '>=', $today->subDays(7))->count(),
            'rekam_added' => RekamBobot::whereDate('created_at', '>=', $today->subDays(7))->count(),
        ];
    }
}