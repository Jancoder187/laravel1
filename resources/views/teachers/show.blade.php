<x-layout>
    <h2>Lehrer ID - {{ $id}}</h2>

    <p><strong>ID:</strong> {{ $lehrer['id'] }}</p>
    <p><strong>Name:</strong> {{ $lehrer['name'] }}</p>
    <p><strong>Kürzel:</strong> {{ $lehrer['kuerzel'] }}</p>

    <p><a href="{{ url('/teachers') }}">Zurück zur Liste</a></p>

</x-layout>