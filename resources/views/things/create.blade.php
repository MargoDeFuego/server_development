<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Добавить вещь</h1>

    <form method="POST" action="{{ route('things.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block">Название</label>
            <input type="text" name="name" class="border p-2 w-full" value="{{ old('name') }}">
            @error('name') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block">Описание</label>
            <textarea name="description" class="border p-2 w-full">{{ old('description') }}</textarea>
        </div>

        <div>
            <label class="block">Гарантия / срок годности</label>
            <input type="date" name="wrnt" class="border p-2 w-full" value="{{ old('wrnt') }}">
        </div>

        <div>
            <label class="block">Место хранения</label>
            <select name="place_id" class="border p-2 w-full">
                @foreach($places as $place)
                    <option value="{{ $place->id }}" @selected(old('place_id') == $place->id)>
                        {{ $place->name }}
                    </option>
                @endforeach
            </select>
            @error('place_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block">Количество</label>
            <input type="number" name="amount" class="border p-2 w-full" min="1" value="{{ old('amount', 1) }}">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Создать</button>
    </form>
</x-app-layout>
