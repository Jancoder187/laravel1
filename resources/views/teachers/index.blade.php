<x-layout>
    <h2>Alle Lehrer</h2>


    <ul>
        @foreach($lehrer as $l)
    <li>
        <x-card href="/teachers/show/{{ $l['id']}}">

        <h3>{{ $l ['name'] }}</h3>

        </x-card>
    </li>
        @endforeach

    </ul>
</x-layout>