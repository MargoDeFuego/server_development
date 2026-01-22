<x-app-layout>
    <h1 class="text-2xl font-bold mb-4">Вещи</h1>

    <a href="{{ route('things.create') }}" class="text-blue-600 underline">Добавить вещь</a>

    <h2 class="text-xl font-semibold mt-6 mb-3">Мои вещи</h2>

    <div class="space-y-2">
        @forelse($myThings as $thing)
            @php
                $issued = $thing->uses->where('user_id', '!=', auth()->id());
            @endphp

            <div class="p-4 border rounded">
                <div class="font-semibold">{{ $thing->name }}</div>

                <div class="text-gray-600 text-sm">
                    Место: {{ optional(optional($thing->currentUse)->place)->name ?? 'не указано' }}
                </div>

                <div class="text-gray-600 text-sm mt-1">
                    Выдано:
                    @if($issued->count())
                        {{ $issued->map(fn($u) => optional($u->user)->name . ' ×' . $u->amount)->join(', ') }}
                    @else
                        никому
                    @endif
                </div>

                <div class="mt-2">
                    <a href="{{ route('things.show', $thing) }}" class="text-blue-600">Просмотр</a>
                    <span class="mx-1">|</span>
                    <a href="{{ route('things.edit', $thing) }}" class="text-green-600">Редактировать</a>
                </div>
            </div>
        @empty
            <div class="text-gray-600">Пока нет ваших вещей.</div>
        @endforelse
    </div>

    <h2 class="text-xl font-semibold mt-10 mb-3">Мне передали</h2>

    <div class="space-y-2">
        @forelse($receivedUses as $use)
            <div class="p-4 border rounded">
                <div class="font-semibold">{{ $use->thing->name ?? '—' }}</div>

                <div class="text-gray-600 text-sm">
                    От кого: {{ optional(optional($use->thing)->master)->name ?? '—' }}
                </div>

                <div class="text-gray-600 text-sm">
                    Место: {{ optional($use->place)->name ?? '—' }}
                </div>

                <div class="text-gray-600 text-sm">
                    Количество: {{ $use->amount ?? '—' }}
                </div>
            </div>
        @empty
            <div class="text-gray-600">Пока вам ничего не передавали.</div>
        @endforelse
    </div>
</x-app-layout>
