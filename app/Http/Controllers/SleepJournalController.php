<?php

namespace App\Http\Controllers;

use App\Models\SleepJournal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SleepJournalController extends Controller
{
    /**
     * Display daily sleep journal
     */
    public function daily(Request $request)
    {
        $date = $request->get('date', Carbon::today()->format('Y-m-d'));
        
        // Generate mock data for demonstration
        $sleepData = $this->generateMockSleepData('daily', $date);
        
        return view('dashboard.journal.daily', compact('sleepData', 'date'));
    }

    /**
     * Display weekly sleep journal
     */
    public function weekly(Request $request)
    {
        $startDate = $request->get('start_date', Carbon::now()->startOfWeek()->format('Y-m-d'));
        
        // Generate mock data for demonstration
        $sleepData = $this->generateMockSleepData('weekly', $startDate);
        
        return view('dashboard.journal.weekly', compact('sleepData', 'startDate'));
    }

    /**
     * Display monthly sleep journal
     */
    public function monthly(Request $request)
    {
        $month = $request->get('month', Carbon::now()->format('Y-m'));
        
        // Generate mock data for demonstration
        $sleepData = $this->generateMockSleepData('monthly', $month);
        
        return view('dashboard.journal.monthly', compact('sleepData', 'month'));
    }

    /**
     * Generate mock sleep data for demonstration
     */
    private function generateMockSleepData($type, $date)
    {
        $data = [];
        
        switch ($type) {
            case 'daily':
                $data = [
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
                    $data['hourly'][] = [
                        'hour' => sprintf('%02d:00', $i),
                        'status' => ($i >= 22 || $i < 7) ? rand(60, 100) : 0
                    ];
                }
                break;
                
            case 'weekly':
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
                break;
                
            case 'monthly':
                for ($i = 1; $i <= 30; $i++) {
                    $data[] = [
                        'day' => $i,
                        'duration' => rand(5, 9) + (rand(0, 59) / 60),
                        'quality' => rand(60, 100)
                    ];
                }
                break;
        }
        
        return $data;
    }

    /**
     * Store sleep journal entry
     */
    public function store(Request $request)
    {
        $request->validate([
            'sleep_time' => 'required',
            'wake_time' => 'required',
            'quality' => 'required|integer|min:1|max:100',
            'notes' => 'nullable|string'
        ]);

        // Calculate duration
        $sleepTime = Carbon::parse($request->sleep_time);
        $wakeTime = Carbon::parse($request->wake_time);
        
        if ($wakeTime < $sleepTime) {
            $wakeTime->addDay();
        }
        
        $duration = $sleepTime->diffInMinutes($wakeTime) / 60;

        // For now, just return success since we're using mock data
        return redirect()->back()->with('success', 'Data tidur berhasil disimpan');
    }
}
