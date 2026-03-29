<x-app-layout>
    <div class="py-12 bg-pink-250 min-h-screen">
        <div class="max-w-4xl mx-auto px-6">

            {{-- CARD PROFILE --}}
            <div class="bg-white rounded-3xl shadow-lg border border-pink-200 p-10">

                {{-- HEADER --}}
                <div class="flex justify-between items-center mb-10">
                    <div>
                        <h1 class="text-3xl font-extrabold text-pink-600">Profil Saya</h1>
                        <p class="text-sm text-gray-500 mt-1">Informasi akun peminjam</p>
                    </div>

                    <a href="{{ route('profil-peminjam.edit') }}"
                       class="bg-pink-600 hover:bg-pink-700 text-white px-6 py-2 rounded-2xl transition shadow">
                        Edit Profil
                    </a>
                </div>

                {{-- GRID INFO --}}
                <div class="grid md:grid-cols-2 gap-x-12 gap-y-8">

                    {{-- NAMA --}}
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Nama Lengkap</p>
                        <div class="p-4 rounded-2xl bg-pink-50 border border-pink-200 text-pink-700 font-semibold">
                            {{ $user->nama }}
                        </div>
                    </div>

                    {{-- USERNAME --}}
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Username</p>
                        <div class="p-4 rounded-2xl bg-pink-50 border border-pink-200 text-pink-700 font-semibold">
                            {{ $user->username }}
                        </div>
                    </div>

                    {{-- EMAIL --}}
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Email</p>
                        <div class="p-4 rounded-2xl bg-pink-50 border border-pink-200 text-pink-700 font-semibold">
                            {{ $user->email }}
                        </div>
                    </div>

                    {{-- NO HP --}}
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Nomor Telepon</p>
                        <div class="p-4 rounded-2xl bg-pink-50 border border-pink-200 text-pink-700 font-semibold">
                            {{ $user->profil->nomor_telepon ?? '-' }}
                        </div>
                    </div>

                    {{-- ALAMAT - FULL ROW --}}
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-500 mb-1">Alamat</p>
                        <div class="p-4 rounded-2xl bg-pink-50 border border-pink-200 text-pink-700 font-semibold">
                            {{ $user->profil->alamat ?? '-' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>