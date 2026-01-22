<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Добавить место</h1>

    <form method="POST" action="{{ route('places.store') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block">Название</label>
            <input type="text" name="name" class="border p-2 w-full">
        </div>

        <div>
            <label class="block">Описание</label>
            <textarea name="description" class="border p-2 w-full"></textarea>
        </div>

        <div>
            <label class="block">Ремонт / мойка</label>
            <input type="checkbox" name="repair" value="1">
        </div>

        <div>
            <label class="block">В работе</label>
            <input type="checkbox" name="work" value="1">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Создать</button>
    </form>
</x-app-layout>
