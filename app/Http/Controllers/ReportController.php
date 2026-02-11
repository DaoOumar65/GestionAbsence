<?php

namespace App\Http\Controllers;

use App\Models\Request;
use App\Models\User;
use Illuminate\Http\Request as HttpRequest;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(HttpRequest $request)
    {
        $period = $request->get('period', 'month');
        $startDate = $this->getStartDate($period);
        $endDate = now();
        
        $stats = [
            'total_requests' => Request::whereBetween('created_at', [$startDate, $endDate])->count(),
            'approved' => Request::whereBetween('created_at', [$startDate, $endDate])->where('status', 'approved')->count(),
            'pending' => Request::whereBetween('created_at', [$startDate, $endDate])->where('status', 'pending')->count(),
            'rejected' => Request::whereBetween('created_at', [$startDate, $endDate])->where('status', 'rejected')->count(),
            'total_days' => Request::whereBetween('created_at', [$startDate, $endDate])->where('status', 'approved')->sum('days_count'),
        ];
        
        $topAbsentees = User::withCount(['requests' => function($query) use ($startDate, $endDate) {
            $query->whereBetween('created_at', [$startDate, $endDate])
                  ->where('status', 'approved');
        }])->orderBy('requests_count', 'desc')->take(10)->get();
        
        $byType = Request::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->get();
        
        $byCategory = Request::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->orderBy('count', 'desc')
            ->get();
        
        return view('reports.index', compact('stats', 'topAbsentees', 'byType', 'byCategory', 'period'));
    }
    
    private function getStartDate($period)
    {
        return match($period) {
            'week' => now()->startOfWeek(),
            'month' => now()->startOfMonth(),
            'quarter' => now()->startOfQuarter(),
            'year' => now()->startOfYear(),
            default => now()->startOfMonth(),
        };
    }
}
