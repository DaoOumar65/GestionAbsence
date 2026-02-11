<?php

namespace App\Http\Controllers;

use App\Models\Request;
use Illuminate\Http\Request as HttpRequest;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index(HttpRequest $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        
        $startDate = Carbon::create($year, $month, 1)->startOfMonth();
        $endDate = Carbon::create($year, $month, 1)->endOfMonth();
        
        $absences = Request::with('user')
            ->where('status', 'approved')
            ->where(function($query) use ($startDate, $endDate) {
                $query->whereBetween('start_date', [$startDate, $endDate])
                      ->orWhereBetween('end_date', [$startDate, $endDate])
                      ->orWhere(function($q) use ($startDate, $endDate) {
                          $q->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                      });
            })
            ->get();
        
        $conflicts = $this->detectConflicts($absences);
        
        return view('calendar.index', compact('absences', 'month', 'year', 'conflicts'));
    }
    
    private function detectConflicts($absences)
    {
        $conflicts = [];
        $dateGroups = [];
        
        foreach ($absences as $absence) {
            $start = Carbon::parse($absence->start_date);
            $end = Carbon::parse($absence->end_date);
            
            for ($date = $start; $date->lte($end); $date->addDay()) {
                $key = $date->format('Y-m-d');
                if (!isset($dateGroups[$key])) {
                    $dateGroups[$key] = [];
                }
                $dateGroups[$key][] = $absence;
            }
        }
        
        foreach ($dateGroups as $date => $group) {
            if (count($group) >= 3) {
                $conflicts[$date] = count($group);
            }
        }
        
        return $conflicts;
    }
}
