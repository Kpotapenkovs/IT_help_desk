<h1>Welcome, {{ Auth::user()->name }}</h1>
<p>Loma: {{ Auth::user()->role }}</p>
<a href="{{ route('tickets.index') }}">Manas biļetes</a>
<form method="POST" action="/logout">
    @csrf
    <button type="submit">Logout</button>
</form>