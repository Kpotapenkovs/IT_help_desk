@extends('layouts.app')

@section('content')
<h1>Visas biļetes (IT Personālam)</h1>

@if($tickets->isEmpty())
    <p>Nav biļešu.</p>
@else
    <div class="list-group">
        @foreach($tickets as $ticket)
            <a href="{{ route('tickets.show', $ticket->id) }}" class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between">
                    <h5>{{ $ticket->title }}</h5>
                    <small>Lietotājs: {{ $ticket->user->name }} | Status: <span class="badge bg-{{ $ticket->status==='open'?'success':'secondary' }}">{{ ucfirst($ticket->status) }}</span></small>
                </div>
                <p>{{ Str::limit($ticket->description, 100) }}</p>
            </a>
        @endforeach
    </div>
@endif
@endsection