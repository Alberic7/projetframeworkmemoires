@php
    $user = auth()->user();
    $notifs = $user ? $user->notifications()->latest()->take(10)->get() : collect();
    $unreadCount = $user ? $user->unreadNotifications()->count() : 0;
@endphp

<div class="contents" x-data="{ notifying: {{ $unreadCount > 0 ? 'true' : 'false' }} }">
    <x-ui.dropdown-menu>
        <x-ui.dropdown-menu.trigger as-child>
            <x-ui.button variant="outline" size="icon-lg" class="relative" aria-label="Notifications" x-on:click.capture="notifying = false">
                @if ($unreadCount > 0)
                    <span x-bind:class="notifying ? 'flex' : 'hidden'" class="absolute end-0 -top-0.5 z-10 h-2.5 w-2.5 translate-x-1/2 rounded-full bg-orange-400 rtl:-translate-x-1/2">
                        <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-orange-400 opacity-75"></span>
                    </span>
                @endif
                <x-svg.bell class="size-auto!" />
            </x-ui.button>
        </x-ui.dropdown-menu.trigger>

        <x-ui.dropdown-menu.content align="end" :side-offset="12" class="w-87.5 overflow-hidden p-3 sm:w-90.25 dark:bg-[#1E2635]">
            <div class="flex items-center justify-between pb-3">
                <div class="flex items-center gap-2">
                    <h5 class="text-lg font-semibold text-gray-800 dark:text-gray-200">Notifications</h5>
                    @if ($unreadCount > 0)
                        <span class="rounded-full bg-orange-100 px-2 py-0.5 text-xs font-semibold text-orange-700 dark:bg-orange-900/30 dark:text-orange-300">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </div>
                <x-ui.button variant="ghost" size="icon-xs" aria-label="Fermer les notifications" x-on:click="close()">
                    <x-svg.x class="size-5" />
                </x-ui.button>
            </div>

            <x-ui.dropdown-menu.separator class="my-0" />

            <div class="max-h-96 overflow-y-auto overflow-x-hidden custom-scrollbar">
                <div class="flex flex-col pe-1">
                    @forelse ($notifs as $item)
                        @php
                            $message = $item->data['message'] ?? 'Nouvelle notification';
                            $url = $item->data['url'] ?? route('dashboard');
                            $isUnread = is_null($item->read_at);
                        @endphp
                        <a href="{{ $url }}" class="flex items-start gap-3 rounded-lg p-3 hover:bg-gray-100 dark:hover:bg-white/5 transition {{ $isUnread ? 'bg-brand-50/50 dark:bg-brand-900/10' : '' }}">
                            <span class="mt-1 flex h-8 w-8 shrink-0 items-center justify-center rounded-full {{ $isUnread ? 'bg-brand-100 text-brand-600 dark:bg-brand-900/40 dark:text-brand-400' : 'bg-gray-100 text-gray-500 dark:bg-gray-800 dark:text-gray-400' }}">
                                <x-svg.bell class="size-4" />
                            </span>
                            <span class="block flex-1 text-start">
                                <span class="mb-1 block text-sm text-gray-700 dark:text-gray-200 leading-snug">
                                    {{ $message }}
                                </span>
                                <span class="block text-xs text-gray-500 dark:text-gray-400">
                                    {{ $item->created_at->diffForHumans() }}
                                </span>
                            </span>
                        </a>
                        <x-ui.dropdown-menu.separator class="my-0.5 bg-gray-100 last-of-type:hidden dark:bg-gray-700" />
                    @empty
                        <div class="py-10 text-center text-sm text-gray-500 dark:text-gray-400">
                            Aucune notification pour le moment.
                        </div>
                    @endforelse
                </div>
            </div>

            @if ($user && ($user->role === 'etudiant' || ($user->role instanceof \BackedEnum && $user->role->value === 'etudiant')))
                <x-ui.button as="a" href="{{ route('binome.invitations') }}" variant="outline" size="default" class="mt-3 w-full" x-on:click="close()">
                    Voir les invitations de binôme
                </x-ui.button>
            @endif
        </x-ui.dropdown-menu.content>
    </x-ui.dropdown-menu>
</div>
