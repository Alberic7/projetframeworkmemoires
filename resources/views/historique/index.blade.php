<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Historique de lecture</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg divide-y">
                @forelse ($lectures as $lecture)
                    <div class="p-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <a href="{{ route('catalogue.show', $lecture->memoire) }}" class="font-medium text-gray-900 hover:underline">
                                {{ $lecture->memoire->titre }}
                            </a>
                            <p class="text-xs text-gray-500">Lu le {{ $lecture->created_at->format('d/m/Y à H:i') }}</p>
                        </div>
                        <a href="{{ route('memoires.lire', $lecture->memoire) }}" class="text-sm text-indigo-600 hover:underline">
                            Relire
                        </a>
                    </div>
                @empty
                    <p class="p-6 text-gray-600">Vous n'avez encore lu aucun mémoire.</p>
                @endforelse
            </div>

            <div class="mt-4">{{ $lectures->links() }}</div>
        </div>
    </div>
</x-app-layout>