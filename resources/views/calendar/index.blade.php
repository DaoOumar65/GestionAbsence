@extends('layouts.app')

@section('content')
<style>
    .calendar-header {
        background: white;
        padding: 24px;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-bottom: 24px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .calendar-title {
        font-size: 24px;
        font-weight: 600;
        color: #1f2937;
    }

    .calendar-nav {
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .nav-btn {
        padding: 8px 16px;
        background: #667eea;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        display: inline-block;
    }

    .nav-btn:hover {
        background: #5568d3;
    }

    .calendar-grid {
        background: white;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .calendar-weekdays {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        background: #667eea;
        color: white;
    }

    .weekday {
        padding: 16px;
        text-align: center;
        font-weight: 600;
        font-size: 14px;
    }

    .calendar-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 1px;
        background: #e5e7eb;
    }

    .day-cell {
        background: white;
        min-height: 120px;
        padding: 8px;
        position: relative;
    }

    .day-cell.other-month {
        background: #f9fafb;
        opacity: 0.5;
    }

    .day-number {
        font-weight: 600;
        color: #374151;
        margin-bottom: 8px;
    }

    .day-cell.today .day-number {
        background: #667eea;
        color: white;
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .absence-item {
        background: #dbeafe;
        border-left: 3px solid #3b82f6;
        padding: 4px 6px;
        margin-bottom: 4px;
        border-radius: 3px;
        font-size: 11px;
        color: #1e40af;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .absence-item.conge {
        background: #fef3c7;
        border-left-color: #f59e0b;
        color: #92400e;
    }

    .conflict-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: #e74c3c;
        color: white;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 600;
    }

    .legend {
        background: white;
        padding: 20px 24px;
        border-radius: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        margin-top: 24px;
        display: flex;
        gap: 24px;
        flex-wrap: wrap;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .legend-color {
        width: 20px;
        height: 20px;
        border-radius: 4px;
    }
</style>

<div class="calendar-header">
    <h1 class="calendar-title">
        <i class="fas fa-calendar-alt"></i>
        Calendrier des Absences - {{ \Carbon\Carbon::create($year, $month)->locale('fr')->isoFormat('MMMM YYYY') }}
    </h1>
    <div class="calendar-nav">
        <a href="{{ route('calendar.index', ['month' => $month == 1 ? 12 : $month - 1, 'year' => $month == 1 ? $year - 1 : $year]) }}" class="nav-btn">
            <i class="fas fa-chevron-left"></i> Précédent
        </a>
        <a href="{{ route('calendar.index', ['month' => now()->month, 'year' => now()->year]) }}" class="nav-btn">
            Aujourd'hui
        </a>
        <a href="{{ route('calendar.index', ['month' => $month == 12 ? 1 : $month + 1, 'year' => $month == 12 ? $year + 1 : $year]) }}" class="nav-btn">
            Suivant <i class="fas fa-chevron-right"></i>
        </a>
    </div>
</div>

<div class="calendar-grid">
    <div class="calendar-weekdays">
        <div class="weekday">Lun</div>
        <div class="weekday">Mar</div>
        <div class="weekday">Mer</div>
        <div class="weekday">Jeu</div>
        <div class="weekday">Ven</div>
        <div class="weekday">Sam</div>
        <div class="weekday">Dim</div>
    </div>

    <div class="calendar-days">
        @php
            $startOfMonth = \Carbon\Carbon::create($year, $month, 1);
            $endOfMonth = $startOfMonth->copy()->endOfMonth();
            $startDay = $startOfMonth->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
            $endDay = $endOfMonth->copy()->endOfWeek(\Carbon\Carbon::SUNDAY);
            $today = now()->format('Y-m-d');
        @endphp

        @for ($date = $startDay; $date->lte($endDay); $date->addDay())
            @php
                $dateStr = $date->format('Y-m-d');
                $isToday = $dateStr === $today;
                $isCurrentMonth = $date->month == $month;
                $dayAbsences = $absences->filter(function($absence) use ($date) {
                    return $date->between($absence->start_date, $absence->end_date);
                });
            @endphp

            <div class="day-cell {{ !$isCurrentMonth ? 'other-month' : '' }} {{ $isToday ? 'today' : '' }}">
                <div class="day-number">{{ $date->day }}</div>
                
                @if(isset($conflicts[$dateStr]))
                    <div class="conflict-badge" title="{{ $conflicts[$dateStr] }} absences">!</div>
                @endif

                @foreach($dayAbsences->take(3) as $absence)
                    <div class="absence-item {{ $absence->type }}" title="{{ $absence->user->name }} - {{ $absence->category }}">
                        {{ $absence->user->name }}
                    </div>
                @endforeach

                @if($dayAbsences->count() > 3)
                    <div style="font-size: 10px; color: #6b7280; text-align: center; margin-top: 4px;">
                        +{{ $dayAbsences->count() - 3 }} autres
                    </div>
                @endif
            </div>
        @endfor
    </div>
</div>

<div class="legend">
    <div class="legend-item">
        <div class="legend-color" style="background: #dbeafe; border-left: 3px solid #3b82f6;"></div>
        <span>Absence</span>
    </div>
    <div class="legend-item">
        <div class="legend-color" style="background: #fef3c7; border-left: 3px solid #f59e0b;"></div>
        <span>Congé</span>
    </div>
    <div class="legend-item">
        <div class="conflict-badge" style="position: static;">!</div>
        <span>Conflit (3+ absences)</span>
    </div>
</div>
@endsection
