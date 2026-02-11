<?php

if (!function_exists('format_status')) {
    function format_status($status)
    {
        $statuses = [
            'pending' => '<span class="badge bg-warning">En Attente</span>',
            'approved' => '<span class="badge bg-success">Approuvé</span>',
            'rejected' => '<span class="badge bg-danger">Rejeté</span>',
            'en attente' => '<span class="badge bg-warning">En Attente</span>',
            'acceptée' => '<span class="badge bg-success">Acceptée</span>',
            'refusée' => '<span class="badge bg-danger">Refusée</span>',
        ];

        return $statuses[$status] ?? $status;
    }
}

if (!function_exists('calculate_days')) {
    function calculate_days($start_date, $end_date)
    {
        $start = \Carbon\Carbon::parse($start_date);
        $end = \Carbon\Carbon::parse($end_date);
        return $start->diffInDays($end) + 1;
    }
}

if (!function_exists('get_leave_types')) {
    function get_leave_types()
    {
        return config('demandes.leave_types', []);
    }
}

if (!function_exists('get_absence_types')) {
    function get_absence_types()
    {
        return config('demandes.absence_types', []);
    }
}
