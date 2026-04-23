<nav x-data="{ open: false }" class="bg-white dark:bg-gray-800 border-b border-slate-200 dark:border-gray-700 sticky top-0 z-40 backdrop-blur-md bg-white/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <div class="bg-blue-600 p-1.5 rounded-lg shadow-sm">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                        </div>
                        <span class="font-bold text-slate-800 dark:text-white tracking-tight uppercase text-sm">FreshWash</span>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    @php
                        $dashRoute = match(auth()->user()->role) {
                            'owner' => 'owner.dashboard',
                            'admin' => 'admin.dashboard',
                            'karyawan' => 'karyawan.dashboard',
                            default => 'pelanggan.dashboard',
                        };
                    @endphp
                    <x-nav-link :href="route($dashRoute)" :active="request()->routeIs('*.dashboard') || request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-slate-200 dark:border-gray-700 text-sm font-medium rounded-full text-slate-600 dark:text-gray-400 bg-slate-50 dark:bg-gray-900 hover:bg-slate-100 transition duration-150 ease-in-out">
                            <div>{{ Auth::user()->name }} <span class="ml-1 text-[10px] bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full uppercase">{{ Auth::user()->role }}</span></div>
                            <div class="ms-1 italic text-slate-400">
                                <svg class="fill-current h-4 w-4" viewBox="0 0 20 20 text-blue-500"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                <span class="text-red-600 font-medium">{{ __('Log Out') }}</span>
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
            </div>
    </div>
</nav>