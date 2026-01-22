<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">{{ $place->name }}</h1>

    <p><strong>Описание:</strong> {{ $place->description }}</p>
    <p><strong>Ремонт:</strong> {{ $place->repair ? 'Да' : 'Нет' }}</p>
    <p><strong>В работе:</strong> {{ $place->work ? 'Да' : 'Нет' }}</p>

    <a href="{{ route('places.edit', $place) }}" class="text-green-600">Редактировать</a>
</x-app-layout>
