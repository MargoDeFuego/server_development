<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Места хранения</h1>

    <a href="{{ route('places.create') }}" class="text-blue-600 underline">Добавить место</a>

    <div class="mt-6 space-y-2">
        @foreach($places as $place)
            <div class="p-4 border rounded">
                <div class="font-semibold">{{ $place->name }}</div>
                <a href="{{ route('places.show', $place) }}" class="text-blue-600">Просмотр</a> |
                <a href="{{ route('places.edit', $place) }}" class="text-green-600">Редактировать</a>
            </div>
        @endforeach
    </div>
</x-app-layout>
