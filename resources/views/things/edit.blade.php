<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Редактировать вещь</h1>

    <form method="POST" action="{{ route('things.update', $thing) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block">Название</label>
            <input type="text" name="name" value="{{ $thing->name }}" class="border p-2 w-full">
        </div>

        <div>
            <label class="block">Описание</label>
            <textarea name="description" class="border p-2 w-full">{{ $thing->description }}</textarea>
        </div>

        <div>
            <label class="block">Гарантия / срок годности</label>
            <input type="text" name="wrnt" value="{{ $thing->wrnt }}" class="border p-2 w-full">
        </div>

        <div>
            <label class="block">Место хранения</label>
            <select name="place_id" class="border p-2 w-full">
                @foreach($places as $place)
                    <option value="{{ $place->id }}" @selected($thing->place_id == $place->id)>
                        {{ $place->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">Сохранить</button>
    </form>
</x-app-layout>
