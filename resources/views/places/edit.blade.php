<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Редактировать место</h1>

    <form method="POST" action="{{ route('places.update', $place) }}" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block">Название</label>
            <input type="text" name="name" value="{{ $place->name }}" class="border p-2 w-full">
        </div>

        <div>
            <label class="block">Описание</label>
            <textarea name="description" class="border p-2 w-full">{{ $place->description }}</textarea>
        </div>

        <div>
            <label class="block">Ремонт / мойка</label>
            <input type="checkbox" name="repair" value="1" @checked($place->repair)>
        </div>

        <div>
            <label class="block">В работе</label>
            <input type="checkbox" name="work" value="1" @checked($place->work)>
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded">Сохранить</button>
    </form>
</x-app-layout>
