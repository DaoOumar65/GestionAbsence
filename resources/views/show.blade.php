<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
</head>
<body>
    
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails de la demande</h1>
    <p><strong>Type de congé :</strong> {{ $leaveRequest->leave_type }}</p>
    <p><strong>Date de début :</strong> {{ $leaveRequest->start_date }}</p>
    <p><strong>Date de fin :</strong> {{ $leaveRequest->end_date }}</p>
    <p><strong>Statut :</strong> {{ $leaveRequest->status }}</p>
    <p><strong>Commentaire :</strong> {{ $leaveRequest->comment }}</p>
    @if ($leaveRequest->attachment)
        <p><strong>Pièce jointe :</strong> <a href="{{ Storage::url($leaveRequest->attachment) }}" target="_blank">Voir</a></p>
    @endif
</div>
@endsection

</body>
</html>