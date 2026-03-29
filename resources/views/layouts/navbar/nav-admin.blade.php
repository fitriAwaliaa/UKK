<nav x-data="{ menu:false, userMenu:false }"
class="bg-gradient-to-r from-pink-500 via-pink-600 to-pink-500 shadow-md border-b border-pink-400">

    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-16">

            <!-- LOGO -->
            <a href="{{ route('admin.admin.dashboard') }}"
               class="flex items-center gap-2 text-white font-bold text-xl">
                <span>✦ FYLibrary</span>
            </a>

            <!-- MENU TENGAH -->
            <div class="hidden md:flex flex-1 justify-center">
                @php
                    $menus = [
                        ['Dashboard', 'admin.admin.dashboard'],
                        ['Validasi', 'admin.validasi-peminjaman.index'],
                        ['Peminjaman', 'admin.admin.data-peminjaman.index'],
                        ['Peminjam', 'admin.admin.data-peminjam.index'],
                        ['Petugas', 'admin.admin.data-petugas.index'],
                        ['Kategori', 'admin.admin.data-kategori.index'],
                        ['Buku', 'admin.admin.data-buku.index'],
                        ['Ulasan', 'admin.admin.data-ulasan.index'],
                        ['Riwayat', 'admin.admin.riwayat-peminjaman'],
                    ];
                @endphp

                <ul class="flex items-center gap-3 text-sm font-medium">
                    @foreach ($menus as $m)
                        <li>
                            <a href="{{ route($m[1]) }}"
                               class="px-3 py-2 rounded-lg transition flex items-center gap-1
                               {{ request()->routeIs($m[1])
                                    ? 'bg-white text-pink-600 font-semibold shadow'
                                    : 'text-white hover:bg-pink-500' }}">

                                {{ $m[0] }}

                                {{-- NOTIF --}}
                                @if($m[0] === 'Peminjaman')
                                    @php
                                        $pendingReturnsAdmin = \App\Models\Peminjaman::where('status','menunggu_konfirmasi_kembali')->count();
                                    @endphp

                                    @if($pendingReturnsAdmin > 0)
                                        <span class="bg-yellow-300 text-yellow-900 text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                                            {{ $pendingReturnsAdmin }}
                                        </span>
                                    @endif
                                @endif

                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- USER -->
            <div class="hidden md:block relative">
                <button @click="userMenu = !userMenu"
                        class="flex items-center gap-3 text-white">

                    <div class="w-8 h-8 rounded-full bg-white text-pink-600 flex items-center justify-center font-semibold text-sm">
                        {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
                    </div>

                    <span class="text-sm">
                        {{ Auth::user()->nama }}
                    </span>

                    <svg class="h-4 w-4 transition-transform"
                         :class="{ 'rotate-180': userMenu }"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- DROPDOWN -->
                <div x-show="userMenu"
                     x-transition
                     @click.outside="userMenu = false"
                     class="absolute right-0 mt-3 w-44 bg-white rounded-xl shadow-lg border border-pink-100 overflow-hidden z-50">

                    <a href="{{ route('admin.profil-admin.index') }}"
                       class="block px-4 py-3 text-sm text-gray-700 hover:bg-pink-50">
                        Profil Saya
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-4 py-3 text-sm text-red-600 hover:bg-red-50">
                            Logout
                        </button>
                    </form>

                </div>
            </div>

            <!-- MOBILE BUTTON -->
            <button @click="menu = !menu"
                    class="md:hidden text-white text-2xl">
                ☰
            </button>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div x-show="menu"
         x-transition
         class="md:hidden bg-pink-500 px-6 py-4 space-y-2 text-white text-sm">

        @foreach ($menus as $m)
            <a href="{{ route($m[1]) }}"
               class="block px-3 py-2 rounded-lg hover:bg-pink-400">
                {{ $m[0] }}
            </a>
        @endforeach

        <div class="pt-4 border-t border-white/30">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="text-red-200 hover:text-red-100">
                    Logout
                </button>
            </form>
        </div>

    </div>

</nav>