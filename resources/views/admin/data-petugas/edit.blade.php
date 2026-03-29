<x-app-layout>
    <x-slot name="header">
        Edit Petugas
    </x-slot>

    <div class="py-8">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-xl rounded-2xl p-8">

                <form action="{{ route('admin.admin.data-petugas.update', $petugas->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-5">
                        <label class="block text-sm font-medium mb-1 text-pink-700">Nama</label>
                        <input type="text" name="nama"
                               value="{{ $petugas->nama }}"
                               class="w-full border border-pink-400 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-700"
                               required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium mb-1 text-pink-700">Username</label>
                        <input type="text" name="username"
                               value="{{ $petugas->username }}"
                               class="w-full border border-pink-400 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-700"
                               required>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-medium mb-1 text-pink-700">Email</label>
                        <input type="email" name="email"
                               value="{{ $petugas->email }}"
                               class="w-full border border-pink-400 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-700"
                               required>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-medium mb-1 text-pink-700">
                            Password <span class="text-gray-400 text-xs">(Kosongkan jika tidak diubah)</span>
                        </label>
                        <input type="password" name="password"
                               class="w-full border border-pink-400 rounded-lg px-4 py-2 focus:ring-2 focus:ring-pink-700">
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('admin.admin.data-petugas.index') }}"
                           class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-lg transition">
                            Kembali
                        </a>

                        <button class="bg-pink-700 hover:bg-pink-800 text-white px-6 py-2 rounded-lg shadow transition">
                            Update
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>
