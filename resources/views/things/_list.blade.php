<div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 text-gray-900">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left border-b">
                <tr>
                    <th class="py-2 pr-4">Name</th>
                    <th class="py-2 pr-4">Owner</th>
                    <th class="py-2 pr-4">Place</th>
                    <th class="py-2 pr-4">Used by</th>
                    <th class="py-2 pr-4">Amount</th>
                    <th class="py-2 pr-4">Warranty</th>
                </tr>
                </thead>
                <tbody class="divide-y">
                @forelse($things as $thing)
                    <tr>
                        <td class="py-2 pr-4">
                            <a class="text-indigo-600 hover:underline"
                               href="{{ route('things.show', $thing) }}">
                                {{ $thing->name }}
                            </a>
                        </td>
                        <td class="py-2 pr-4">{{ $thing->master?->name ?? '—' }}</td>
                        <td class="py-2 pr-4">{{ $thing->currentUse?->place?->name ?? '—' }}</td>
                        <td class="py-2 pr-4">{{ $thing->currentUse?->user?->name ?? '—' }}</td>
                        <td class="py-2 pr-4">{{ $thing->currentUse?->amount ?? '—' }}</td>
                        <td class="py-2 pr-4">
                            {{ $thing->wrnt ? \Illuminate\Support\Carbon::parse($thing->wrnt)->format('Y-m-d') : '—' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="py-3" colspan="6">Nothing found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($things, 'links'))
            <div class="mt-4">
                {{ $things->links() }}
            </div>
        @endif
    </div>
</div>
