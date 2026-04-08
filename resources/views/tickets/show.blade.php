@extends('layouts.app')

@section('content')
<div class="mb-3">
    <h1>{{ $ticket->title }}</h1>
    <p><strong>Status:</strong> {{ ucfirst($ticket->status) }}</p>
    <p><strong>Apraksts:</strong> {{ $ticket->description }}</p>
    @if(auth()->user()->role === 'it_staff')
        <p><strong>Lietotājs:</strong> {{ $ticket->user->name }} ({{ $ticket->user->email }})</p>
        <!-- Šeit IT var pievienot statusa maiņu vai komentārus -->
    @endif

    @if($ticket->attachments->isNotEmpty())
        <h5>Pievienotie faili:</h5>
        <ul>
            @foreach($ticket->attachments as $file)
                <li><a href="{{ asset('storage/'.$file->file_path) }}" target="_blank">Skatīt</a></li>
            @endforeach
        </ul>
    @endif
</div>

<a href="{{ url()->previous() }}" class="btn btn-secondary">Atpakaļ</a>
@endsection