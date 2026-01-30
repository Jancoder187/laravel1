<h1>Test #{{ $test->id }}</h1>
<p><b>Name:</b> {{ $test->name }}</p>
<p><b>Skill:</b> {{ $test->skill }}</p>
<p><b>Bio:</b> {{ $test->bio }}</p>
<a href="{{ route('tests.menu') }}">Zurück zum Menü</a>
<br><br>
<form action="{{ route('tests.destroy', $test->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" >Löschen</button>
</form>
