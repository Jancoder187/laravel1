<h1>Test-Menü</h1>
<ul>
    <li><a href="{{ route('tests.index') }}">Find all (alle Tests)</a></li>
    <li>
        <form action="{{ route('tests.show', 1) }}" method="GET"
              onsubmit="this.action = '/tests/show/' + this.elements['id'].value;">
            <label>ID für Find one:</label>
            <input type="number" name="id" min="1" required>
            <button type="submit">Find one</button>
        </form>
    </li>
    <li><a href="{{ route('tests.create') }}">Create (neuen Test)</a></li>
</ul>
