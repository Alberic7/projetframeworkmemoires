<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Mes favoris</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @forelse ($memoires as $memoire)
                <div class="bg-white shadow rounded-lg p-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <a href="{{ route('catalogue.show', $memoire) }}" class="font-semibold text-gray-900 hover:underline">
                            {{ $memoire->titre }}
                        </a>
                        <p class="text-sm text-gray-600">
                            {{ $memoire->auteurs->pluck('name')->join(' & ') }}
                            &middot; {{ $memoire->anneeAcademique->libelle ?? '' }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('favoris.toggle', $memoire) }}">
                        @csrf
                        <button class="px-3 py-1 text-sm rounded border border-gray-300 hover:bg-gray-50">Retirer</button>
                    </form>
                </div>
            @empty
                <p class="text-gray-600">Aucun favori pour le moment.</p>
            @endforelse

            {{ $memoires->links() }}
        </div>
    </div>
</x-app-layout>