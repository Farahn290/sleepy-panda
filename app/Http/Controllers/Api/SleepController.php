<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SleepController extends Controller
{
    /**
     * Get daily sleep data
     */
    public function daily(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        
        $sleepData = [
            'date' => $date,
            'sleep_time' => '22:30',
            'wake_time' => '06:30',
            'duration' => 8,
            'quality' => 85,
            'deep_sleep' => 2.5,
            'light_sleep' => 4,
            'rem_sleep' => 1.5,
            'hourly' => []
        ];
        
        for ($i = 0; $i < 24; $i++) {
            $sleepData['hourly'][] = [
                'hour' => sprintf('%02d:00', $i),
                'status' => ($i >= 22 || $i < 7) ? rand(60, 100) : 0
            ];
        }

        return response()->json([
            'data' => $sleepData
        ]);
    }

    /**
     * Get weekly sleep data
     */
    public function weekly(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfWeek()->format('Y-m-d'));
        
        $data = [];
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        
        foreach ($days as $day) {
            $data[] = [
                'day' => $day,
                'duration' => rand(5, 9) + (rand(0, 59) / 60),
                'quality' => rand(60, 100),
                'deep_sleep' => rand(1, 3),
                'light_sleep' => rand(3, 5),
                'rem_sleep' => rand(1, 2)
            ];
        }

        return response()->json([
            'start_date' => $startDate,
            'data' => $data
        ]);
    }

    /**
     * Get monthly sleep data
     */
    public function monthly(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        
        $data = [];
        for ($i = 1; $i <= 30; $i++) {
            $data[] = [
                'day' => $i,
                'duration' => rand(5, 9) + (rand(0, 59) / 60),
                'quality' => rand(60, 100)
            ];
        }

        return response()->json([
            'month' => $month,
            'data' => $data
        ]);
    }

    /**
     * Store sleep data
     */
    public function store(Request $request)
    {
        $request->validate([
            'sleep_time' => 'required',
            'wake_time' => 'required',
            'quality' => 'required|integer|min:1|max:100',
            'notes' => 'nullable|string'
        ]);

        // In a real application, you would save this to database
        return response()->json([
            'message' => 'Sleep data saved successfully',
            'data' => $request->all()
        ], 201);
    }
}
