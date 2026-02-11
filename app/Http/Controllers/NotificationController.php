<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $notifications = auth()->user()->isAdmin() || auth()->user()->isManager()
            ? \App\Models\Request::where('status', 'pending')
                ->with('user')
                ->latest()
                ->get()
                ->map(function($request) {
                    return [
                        'id' => $request->id,
                        'type' => 'request_pending',
                        'message' => "{$request->user->name} a soumis une demande de {$request->type}",
                        'date' => $request->created_at,
                        'link' => route('requests.show', $request->id)
                    ];
                })
            : auth()->user()->requests()
                ->whereNotNull('approved_by')
                ->latest()
                ->take(10)
                ->get()
                ->map(function($request) {
                    return [
                        'id' => $request->id,
                        'type' => 'request_' . $request->status,
                        'message' => "Votre demande de {$request->type} a été " . ($request->status == 'approved' ? 'approuvée' : 'rejetée'),
                        'date' => $request->decision_date,
                        'link' => route('requests.show', $request->id)
                    ];
                });
        
        return view('notifications.index', compact('notifications'));
    }
}
