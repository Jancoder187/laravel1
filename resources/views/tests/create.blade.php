<h1>Neuen Test erstellen</h1>
<a href="{{ route('tests.menu') }}">Zurück zum Menü</a>
<br><br>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<form action="{{ route('tests.store') }}" method="POST">
    @csrf

    <label>Name</label><br>
    <input type="text" name="name" value="{{ old('name') }}" required><br><br>

    <label>Skill</label><br>
    <input type="number" name="skill" value="{{ old('skill') }}" required><br><br>

    <label>Bio</label><br>
    <textarea name="bio">{{ old('bio') }}</textarea><br><br>

    <button type="submit">Speichern</button>
</form>
