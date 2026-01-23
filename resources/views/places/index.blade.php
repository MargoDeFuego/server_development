<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Места хранения</h1>

    <a href="{{ route('places.create') }}" class="text-blue-600 underline">Добавить место</a>

    <div class="mt-6 space-y-2">
        @foreach($places as $place)
            <div class="p-4 border rounded flex items-center justify-between">
                <div>
                    <div class="font-semibold">{{ $place->name }}</div>

                    <div class="mt-1">
                        <a href="{{ route('places.show', $place) }}" class="text-blue-600">Просмотр</a>
                        <span class="text-gray-400">|</span>
                        <a href="{{ route('places.edit', $place) }}" class="text-green-600">Редактировать</a>
                    </div>
                </div>

                <form method="POST"
                      action="{{ route('places.destroy', $place) }}"
                      onsubmit="return confirm('Удалить место хранения?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800">
                        Удалить
                    </button>
                </form>
            </div>
        @endforeach
    </div>
</x-app-layout>
