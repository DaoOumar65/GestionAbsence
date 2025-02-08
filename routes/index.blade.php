@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des demandes de congés</h1>
    <a href="{{ route('create') }}" class="btn btn-primary">Faire une demande</a>
    <table class="table">
        <thead>
            <tr>
                <th>Type de congé</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($leaveRequests as $request)
                <tr>
                    <td>{{ $request->leave_type }}</td>
                    <td>{{ $request->status }}</td>
                    <td>
                        <a href="{{ route('leave_requests.show', $request->id) }}" class="btn btn-info">Voir</a>
                        <form action="{{ route('leave_requests.destroy', $request->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
