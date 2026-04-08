@extends('layouts.app')
@section('content')
<h1>Izveidot jaunu biļeti</h1>
<form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Virsraksts</label>
        <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Apraksts</label>
        <textarea name="description" class="form-control" rows="5" required></textarea>
    </div>
    <div class="mb-3">
        <label>Faili</label>
        <input type="file" name="attachments[]" class="form-control" multiple>
    </div>
    <button type="submit" class="btn btn-primary">Izveidot biļeti</button>
</form>
@endsection