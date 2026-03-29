<nav x-data="{ profilOpen: false, menu:false }"
class="bg-gradient-to-r from-pink-500 via-pink-600 to-pink-500 shadow-lg">

    <div class="max-w-7xl mx-auto px-6">
        <div class="flex items-center justify-between h-16">

            <!-- BRAND -->
            <a href="{{ route('peminjam.dashboard') }}"
               class="text-white text-lg font-semibold tracking-wide">
                ✦ FYLibrary
            </a>

            <!-- MENU DESKTOP -->
            <div class="hidden md:flex items-center gap-3 text-sm font-medium">

                <a href="{{ route('peminjam.dashboard') }}"
                   class="px-4 py-2 rounded-lg transition
                   {{ request()->routeIs('peminjam.dashboard')
                        ? 'bg-white text-pink-600 shadow'
                        : 'text-white hover:bg-pink-500' }}">
                    Dashboard
                </a>

                <a href="{{ route('peminjam.buku.index') }}"
                   class="px-4 py-2 rounded-lg transition
                   {{ request()->routeIs('peminjam.buku.*')
                        ? 'bg-white text-pink-600 shadow'
                        : 'text-white hover:bg-pink-500' }}">
                    Buku
                </a>

                <a href="{{ route('peminjam.pengembalian.index') }}"
                   class="px-4 py-2 rounded-lg transition
                   {{ request()->routeIs('peminjam.pengembalian.*')
                        ? 'bg-white text-pink-600 shadow'
                        : 'text-white hover:bg-pink-500' }}">
                    Pengembalian
                </a>

                <a href="{{ route('peminjam.riwayat-peminjaman.index') }}"
                   class="px-4 py-2 rounded-lg transition
                   {{ request()->routeIs('peminjam.riwayat-peminjaman.*')
                        ? 'bg-white text-pink-600 shadow'
                        : 'text-white hover:bg-pink-500' }}">
                    Riwayat
                </a>

                <a href="{{ route('profil-peminjam.index') }}"
                   class="px-4 py-2 rounded-lg transition
                   {{ request()->routeIs('profil-peminjam.*')
                        ? 'bg-white text-pink-600 shadow'
                        : 'text-white hover:bg-pink-500' }}">
                    Profil
                </a>

            </div>

            <!-- USER -->
            <div class="relative">
                <button @click="profilOpen = !profilOpen"
                        class="flex items-center gap-3 text-white">

                    <div class="w-8 h-8 rounded-full bg-white text-pink-600 flex items-center justify-center font-semibold text-sm">
                        {{ strtoupper(substr(Auth::user()->nama,0,1)) }}
                    </div>

                    <span class="hidden md:block text-sm">
                        {{ Auth::user()->nama }}
                    </span>

                    <svg class="w-4 h-4 transition-transform"
                         :class="{ 'rotate-180': profilOpen }"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>

                <!-- DROPDOWN -->
                <div x-show="profilOpen"
                     @click.outside="profilOpen = false"
                     x-transition
                     class="absolute right-0 mt-3 w-48 bg-white rounded-xl shadow-lg border border-pink-100 overflow-hidden z-50">

                    <a href="{{ route('profil-peminjam.index') }}"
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

        <a href="{{ route('peminjam.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-pink-400">Dashboard</a>
        <a href="{{ route('peminjam.buku.index') }}" class="block px-3 py-2 rounded-lg hover:bg-pink-400">Buku</a>
        <a href="{{ route('peminjam.pengembalian.index') }}" class="block px-3 py-2 rounded-lg hover:bg-pink-400">Pengembalian</a>
        <a href="{{ route('peminjam.riwayat-peminjaman.index') }}" class="block px-3 py-2 rounded-lg hover:bg-pink-400">Riwayat</a>
        <a href="{{ route('profil-peminjam.index') }}" class="block px-3 py-2 rounded-lg hover:bg-pink-400">Profil</a>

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