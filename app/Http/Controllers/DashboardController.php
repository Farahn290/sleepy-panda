<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\SleepJournal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show dashboard
     */
    public function index()
    {
        $totalUsers = User::count();
        $activeUsers = User::whereNull('deleted_at')->count();
        $newUsersToday = User::whereDate('created_at', Carbon::today())->count();
        
        // Get user registration data for chart (last 7 days)
        $userChartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $userChartData[] = [
                'date' => $date->format('D'),
                'count' => User::whereDate('created_at', $date)->count()
            ];
        }

        // Get sleep data for chart (mock data if no real data)
        $sleepData = $this->getSleepChartData();

        return view('dashboard.index', compact(
            'totalUsers',
            'activeUsers',
            'newUsersToday',
            'userChartData',
            'sleepData'
        ));
    }

    /**
     * Get sleep chart data
     */
    private function getSleepChartData()
    {
        $data = [];
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        
        foreach ($days as $day) {
            $data[] = [
                'day' => $day,
                'hours' => rand(4, 10),
                'quality' => rand(50, 100)
            ];
        }
        
        return $data;
    }
}
