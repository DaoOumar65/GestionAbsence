<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Request as RequestModel;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        
        $stats = [
            'conges_pending' => RequestModel::where('user_id', $user->id)->conge()->pending()->count(),
            'absences_pending' => RequestModel::where('user_id', $user->id)->absence()->pending()->count(),
            'total_requests' => RequestModel::where('user_id', $user->id)->count(),
            'approved_requests' => RequestModel::where('user_id', $user->id)->approved()->count(),
        ];
        
        $recentRequests = RequestModel::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'recentRequests'));
    }
}
