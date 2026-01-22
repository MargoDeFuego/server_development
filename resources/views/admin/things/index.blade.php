<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin panel: All things
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead class="text-left border-b">
                            <tr>
                                <th class="py-2 pr-4">ID</th>
                                <th class="py-2 pr-4">Name</th>
                                <th class="py-2 pr-4">Description</th>
                                <th class="py-2 pr-4">WRNT</th>
                                <th class="py-2 pr-4">Owner (master)</th>
                                <th class="py-2 pr-4">Current place</th>
                                <th class="py-2 pr-4">Current user</th>
                                <th class="py-2 pr-4">All uses (user/place/amount)</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y">
                            @forelse($things as $thing)
                                <tr>
                                    <td class="py-2 pr-4">{{ $thing->id }}</td>
                                    <td class="py-2 pr-4 font-medium">{{ $thing->name }}</td>
                                    <td class="py-2 pr-4">{{ $thing->description ?? '—' }}</td>
                                    <td class="py-2 pr-4">{{ $thing->wrnt ?? '—' }}</td>
                                    <td class="py-2 pr-4">{{ $thing->master?->name ?? '—' }}</td>
                                    <td class="py-2 pr-4">{{ $thing->currentUse?->place?->name ?? '—' }}</td>
                                    <td class="py-2 pr-4">{{ $thing->currentUse?->user?->name ?? '—' }}</td>
                                    <td class="py-2 pr-4">
                                        @if($thing->uses->count())
                                            <ul class="list-disc pl-4">
                                                @foreach($thing->uses as $use)
                                                    <li>
                                                        {{ $use->user?->name ?? '—' }} /
                                                        {{ $use->place?->name ?? '—' }} /
                                                        {{ $use->amount ?? '—' }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td class="py-3" colspan="8">No things found.</td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $things->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
