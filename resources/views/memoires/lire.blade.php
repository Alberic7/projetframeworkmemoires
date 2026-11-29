<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">{{ $memoire->titre }}</h2>
            <a href="{{ route('catalogue.show', $memoire) }}" class="text-sm text-gray-600 underline">Fiche du mémoire</a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white shadow rounded-lg p-4">

                <div class="flex flex-wrap items-center justify-center gap-3 mb-4 text-sm">
                    <button id="pdf-prev" type="button" class="px-3 py-1 rounded border hover:bg-gray-50">&larr; Précédente</button>
                    <span>Page <span id="pdf-page">1</span> / <span id="pdf-total">-</span></span>
                    <button id="pdf-next" type="button" class="px-3 py-1 rounded border hover:bg-gray-50">Suivante &rarr;</button>
                    <span class="mx-2 text-gray-300">|</span>
                    <button id="pdf-zoom-out" type="button" class="px-3 py-1 rounded border hover:bg-gray-50">&minus;</button>
                    <button id="pdf-zoom-in" type="button" class="px-3 py-1 rounded border hover:bg-gray-50">+</button>
                </div>

                <div id="pdf-viewer"
                     data-url="{{ route('memoires.pdf', $memoire) }}"
                     class="overflow-auto bg-gray-200 rounded p-2">
                    <canvas id="pdf-canvas"></canvas>
                </div>

                <p id="pdf-erreur" class="hidden mt-3 text-sm text-red-700">
                    Impossible de charger le document.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>