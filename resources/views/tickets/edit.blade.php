<h2>Edit Biļete</h2>
<form method="POST" action="{{ route('tickets.update',$ticket->id) }}">
    @csrf
    @method('PUT')
    <input type="text" name="title" value="{{ $ticket->title }}" required><br>
    <textarea name="description" required>{{ $ticket->description }}</textarea><br>
    <button type="submit">Update</button>
</form>
<a href="{{ route('tickets.index') }}">Atpakaļ</a>