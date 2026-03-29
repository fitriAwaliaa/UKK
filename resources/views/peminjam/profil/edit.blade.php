<x-app-layout>
    <div class="py-12 bg-pink-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-6">

            <div class="bg-white rounded-3xl shadow-lg border border-pink-200 p-10">

                {{-- HEADER --}}
                <h1 class="text-3xl font-bold text-pink-600 mb-8">
                    Edit Profil
                </h1>

                <form method="POST" action="{{ route('profil-peminjam.update') }}" class="space-y-8">
                    @csrf
                    @method('PUT')

                    <div class="grid md:grid-cols-2 gap-x-10 gap-y-8">

                        {{-- NAMA --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-600 mb-1">Nama Lengkap</label>
                            <input type="text" name="nama"
                                   value="{{ old('nama', $user->nama) }}"
                                   class="w-full rounded-2xl border border-pink-300 bg-pink-50 text-pink-700 px-4 py-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                        </div>

                        {{-- USERNAME --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-600 mb-1">Username</label>
                            <input type="text" name="username"
                                   value="{{ old('username', $user->username) }}"
                                   class="w-full rounded-2xl border border-pink-300 bg-pink-50 text-pink-700 px-4 py-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                        </div>

                        {{-- EMAIL --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-600 mb-1">Email</label>
                            <input type="email" name="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="w-full rounded-2xl border border-pink-300 bg-pink-50 text-pink-700 px-4 py-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                        </div>

                        {{-- NO TELEPON --}}
                        <div>
                            <label class="block text-sm font-medium text-pink-600 mb-1">Nomor Telepon</label>
                            <input type="text" name="nomor_telepon"
                                   value="{{ old('nomor_telepon', $user->profil->nomor_telepon ?? '') }}"
                                   class="w-full rounded-2xl border border-pink-300 bg-pink-50 text-pink-700 px-4 py-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400">
                        </div>

                        {{-- ALAMAT --}}
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-pink-600 mb-1">Alamat</label>
                            <textarea name="alamat" rows="3"
                                class="w-full rounded-2xl border border-pink-300 bg-pink-50 text-pink-700 px-4 py-3 focus:ring-2 focus:ring-pink-400 focus:border-pink-400">{{ old('alamat', $user->profil->alamat ?? '') }}</textarea>
                        </div>
                    </div>

                    {{-- BUTTONS --}}
                    <div class="flex justify-end gap-4 pt-6">

                        <a href="{{ route('profil-peminjam.index') }}"
                           class="px-6 py-2 rounded-2xl border border-pink-300 text-pink-600 bg-pink-50 hover:bg-pink-100 transition shadow-sm">
                            Batal
                        </a>

                        <button type="submit"
                            class="px-8 py-2 rounded-2xl bg-pink-600 hover:bg-pink-700 text-white font-semibold transition shadow">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
</x-app-layout>