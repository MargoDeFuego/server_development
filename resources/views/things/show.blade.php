<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">{{ $thing->name }}</h1>

    @if (session('success'))
        <div class="p-3 mb-4 border rounded bg-green-50">
            {{ session('success') }}
        </div>
    @endif

    <p><strong>Описание:</strong> {{ $thing->description ?? '—' }}</p>
    <p><strong>Гарантия:</strong> {{ $thing->wrnt ?? '—' }}</p>

    <p>
        <strong>Место:</strong>
        {{ optional(optional($thing->currentUse)->place)->name ?? 'не указано' }}
    </p>

    <p>
        <strong>Хозяин:</strong>
        {{ optional($thing->master)->name ?? 'не указан' }}
    </p>

    <div class="mt-4">
        <a href="{{ route('things.edit', $thing) }}" class="text-green-600">Редактировать</a>
    </div>

    <hr class="my-6">

    <h2 class="text-xl font-semibold mb-3">Передать вещь пользователю</h2>

    <form method="POST" action="{{ route('things.transfer', $thing) }}" class="space-y-4">
        @csrf

        <div>
            <label class="block">Кому передать</label>
            <select name="user_id" class="border p-2 w-full">
                @foreach($users as $u)
                    <option value="{{ $u->id }}" @selected(old('user_id') == $u->id)>
                        {{ $u->name }} ({{ $u->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>

        <div>
            <label class="block">Где будет храниться</label>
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
            <input type="number" name="amount" min="1" class="border p-2 w-full" value="{{ old('amount', 1) }}">
            @error('amount') <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">Передать</button>
    </form>

    <hr class="my-6">

    <h2 class="text-xl font-semibold mb-3">Кому выдано</h2>

    <div class="space-y-2">
        @forelse($thing->uses as $use)
            <div class="p-3 border rounded">
                <div><strong>Пользователь:</strong> {{ optional($use->user)->name ?? '—' }}</div>
                <div><strong>Место:</strong> {{ optional($use->place)->name ?? '—' }}</div>
                <div><strong>Количество:</strong> {{ $use->amount ?? '—' }}</div>
            </div>
        @empty
            <div class="text-gray-600">Пока никому не выдано.</div>
        @endforelse
    </div>
</x-app-layout>
