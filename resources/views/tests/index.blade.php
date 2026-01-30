<h1>Alle Tests</h1>
<a href="{{ route('tests.menu') }}">Zurück zum Menü</a>
<br><br>
<ul>
    @foreach($tests as $test)
        <li>
            {{ $test->id }} - {{ $test->name }}
            (<a href="{{ route('tests.show', $test->id) }}">anzeigen</a>)
            <form action="{{ route('tests.destroy', $test->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Wirklich löschen?')">löschen</button>
            </form>
        </li>
    @endforeach
</ul>
