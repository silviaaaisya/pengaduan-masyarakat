<nav x-data="{ open: false }" class="bg-white/90 backdrop-blur-sm border-b border-slate-100 sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-20">
            <div class="flex">
                {{-- Logo diganti Teks --}}
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="group flex items-center">
                        <span class="text-2xl font-black text-emerald-600 tracking-tighter italic">{{ config('app.name') }}</span>
                    </a>
                </div>

                <div class="hidden space-x-2 sm:-my-px sm:ms-10 sm:flex items-center">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" 
                        class="px-5 py-2 rounded-2xl border-none text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 transition-all font-semibold">
                        {{ __('Beranda') }}
                    </x-nav-link>

                    @if(Auth::user()->level !== 'masyarakat')
                        <x-nav-link :href="route('tanggapan.index')" :active="request()->routeIs('tanggapan.*')"
                            class="px-5 py-2 rounded-2xl border-none text-slate-500 hover:text-emerald-600 hover:bg-emerald-50 transition-all font-semibold">
                            {{ __('Verifikasi') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-5">
                <div class="flex items-center space-x-3 bg-slate-50 px-4 py-2 rounded-2xl border border-slate-100">
                    <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                        <span class="text-emerald-700 font-bold text-xs">{{ substr(Auth::user()->name, 0, 1) }}</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xs font-bold text-slate-700 leading-none">{{ Auth::user()->name }}</span>
                        <span class="text-[10px] font-medium text-slate-400 mt-1 uppercase tracking-tight">{{ Auth::user()->level }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" 
                            onclick="return confirm('Akhiri sesi Anda?')"
                            class="text-xs font-bold px-5 py-2.5 bg-slate-900 text-white rounded-2xl hover:bg-emerald-600 transition-all shadow-md shadow-slate-200">
                        {{ __('KELUAR') }}
                    </button>
                </form>
            </div>

            {{-- Hamburger --}}
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-xl bg-slate-50 text-slate-400 hover:text-emerald-600 transition-all">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-slate-50 px-4 py-4 space-y-2">
        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-xl border-none bg-slate-50">
            {{ __('Beranda') }}
        </x-responsive-nav-link>
        
        @if(Auth::user()->level !== 'masyarakat')
            <x-responsive-nav-link :href="route('tanggapan.index')" :active="request()->routeIs('tanggapan.*')" class="rounded-xl border-none">
                {{ __('Verifikasi') }}
            </x-responsive-nav-link>
        @endif

        <div class="pt-4 mt-4 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-center py-3 bg-red-50 text-red-600 font-bold rounded-xl text-sm">
                    {{ __('LOGOUT SEKARANG') }}
                </button>
            </form>
        </div>
    </div>
</nav>