<x-layout>
    <main class="min-h-[calc(100vh-4.5rem)] bg-slate-50">
        <div class="mx-auto max-w-7xl px-5 py-12 sm:px-8 sm:py-16 lg:px-12">

            <header class="mb-10 max-w-2xl">
                <h1 class="text-3xl font-semibold tracking-tight text-slate-900 sm:text-4xl">
                    Ini adalah buku
                </h1>

                <p class="mt-3 text-base leading-7 text-slate-600">
                    Jelajahi koleksi buku pilihan kami di Perpusda Sleman
                </p>

                <div aria-hidden="true" class="mt-6 h-1 w-16 rounded-full bg-gradient-to-r from-red-500 to-red-300"></div>
            </header>

            <div class="flex justify-end mb-5">
                <a href="{{ route('buku.create') }}"
                    class="bg-sky-600 hover:bg-sky-700 px-4 py-2.5 rounded-xl text-white font-semibold shadow-sm transition">
                    + Tambah Buku
                </a>
            </div>

            <!-- Form Pencarian dan Filter -->
            <div class="mb-8 rounded-2xl border border-sky-100 bg-white p-6 shadow-sm">

                <h2 class="mb-5 text-lg font-semibold text-slate-900">
                    Cari dan Filter Buku
                </h2>

                <form action="{{ route('buku') }}" method="GET">

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <!-- Pencarian -->
                        <div class="md:col-span-2">
                            <label for="q" class="mb-2 block text-sm font-medium text-slate-700">
                                Cari Judul atau Deskripsi Buku
                            </label>

                            <input
                                type="text"
                                name="q"
                                id="q"
                                value="{{ request('q') }}"
                                maxlength="100"
                                placeholder="Masukkan judul atau kata kunci buku..."
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-100">

                            @error('q')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Genre -->
                        <div>
                            <label for="genre_id" class="mb-2 block text-sm font-medium text-slate-700">
                                Genre
                            </label>

                            <select
                                name="genre_id"
                                id="genre_id"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-100">

                                <option value="">Semua Genre</option>

                                @foreach ($genres as $genre)
                                    <option value="{{ $genre->id }}"
                                        {{ request('genre_id') == $genre->id ? 'selected' : '' }}>
                                        {{ $genre->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('genre_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga Minimum -->
                        <div>
                            <label for="harga_min" class="mb-2 block text-sm font-medium text-slate-700">
                                Harga Minimum (Rp)
                            </label>

                            <input
                                type="number"
                                name="harga_min"
                                id="harga_min"
                                value="{{ request('harga_min') }}"
                                min="0"
                                placeholder="Contoh: 50000"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-100">

                            @error('harga_min')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Harga Maksimum -->
                        <div>
                            <label for="harga_max" class="mb-2 block text-sm font-medium text-slate-700">
                                Harga Maksimum (Rp)
                            </label>

                            <input
                                type="number"
                                name="harga_max"
                                id="harga_max"
                                value="{{ request('harga_max') }}"
                                min="0"
                                placeholder="Contoh: 150000"
                                class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm outline-none transition focus:border-sky-500 focus:ring-2 focus:ring-sky-100">

                            @error('harga_max')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <!-- Tombol -->
                    <div class="mt-6 flex flex-wrap items-center gap-3">

                        <button type="submit"
                            class="rounded-xl bg-sky-600 px-5 py-2.5 font-semibold text-white shadow-sm transition hover:bg-sky-700">
                            Cari dan Filter
                        </button>

                        <a href="{{ route('buku') }}"
                            class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 font-semibold text-slate-600 transition hover:bg-slate-100">
                            Reset
                        </a>

                    </div>

                </form>
            </div>

            <!-- Informasi Jumlah Buku -->
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">

                <p class="text-sm text-slate-600">
                    @if ($bukuList->total() > 0)
                        Menampilkan
                        <span class="font-semibold text-slate-900">
                            {{ $bukuList->firstItem() }}–{{ $bukuList->lastItem() }}
                        </span>
                        dari
                        <span class="font-semibold text-slate-900">
                            {{ $bukuList->total() }}
                        </span>
                        buku
                    @else
                        Tidak ada buku yang ditemukan.
                    @endif
                </p>

            </div>

            <!-- Daftar Buku -->
            @if ($bukuList->count() > 0)

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                    @foreach ($bukuList as $buku)
                        <x-card :buku="$buku" />
                    @endforeach

                </div>

                <!-- Pagination -->
                @if ($bukuList->hasPages())
                    <div class="mt-10">
                        {{ $bukuList->links() }}
                    </div>
                @endif

            @else

                <!-- Tampilan Jika Buku Tidak Ditemukan -->
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-16 text-center">

                    <div class="mb-4 flex justify-center">
                        <svg class="h-12 w-12 text-slate-300" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253" />
                        </svg>
                    </div>

                    <h2 class="text-lg font-semibold text-slate-800">
                        Buku Tidak Ditemukan
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Maaf, tidak ada buku yang sesuai dengan pencarian atau filter yang dipilih.
                    </p>

                    <a href="{{ route('buku') }}"
                        class="mt-5 inline-block rounded-xl bg-sky-600 px-5 py-2.5 font-semibold text-white transition hover:bg-sky-700">
                        Hapus Filter
                    </a>

                </div>

            @endif

        </div>
    </main>
</x-layout>
