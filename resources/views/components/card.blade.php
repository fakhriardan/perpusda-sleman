<article class="group relative flex h-full min-h-64 flex-col overflow-hidden rounded-2xl border border-sky-100 bg-white p-6 shadow-sm shadow-slate-900/5 transition duration-300 hover:-translate-y-1 hover:border-sky-200 hover:shadow-xl hover:shadow-sky-900/5">
    <div aria-hidden="true" class="absolute inset-x-0 top-0 h-px bg-gradient-to-r from-transparent via-sky-400/70 to-transparent opacity-60 transition-opacity duration-300 group-hover:opacity-100"></div>

    <div class="flex items-start justify-between gap-4">
        <div class="flex min-w-0 items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-sky-100 bg-sky-50 text-sky-700 transition duration-300 group-hover:border-sky-200 group-hover:bg-sky-100">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>

            <h2 class="pt-1 text-lg font-semibold leading-6 tracking-tight text-slate-900 transition-colors duration-200 group-hover:text-sky-800">
                {{ $buku->judul }}
            </h2>
        </div>
        <span class="shrink-0 rounded-lg border border-sky-100 bg-sky-50 px-3 py-1.5 text-xs font-semibold text-sky-800">
            Rp {{ number_format($buku->harga, 0, ',', '.') }}
        </span>
    </div>

    <div class="mt-4 flex justify-center">
        @if ($buku->gambar_cover && \Illuminate\Support\Facades\Storage::disk('public')->exists($buku->gambar_cover))
            <img
                src="{{ asset('storage/' . $buku->gambar_cover) }}"
                alt="Cover {{ $buku->judul }}"
                class="h-56 w-40 rounded-lg border border-slate-200 object-cover shadow-sm">
        @else
            <div class="flex h-56 w-40 flex-col items-center justify-center rounded-lg border border-dashed border-slate-300 bg-slate-50 text-slate-400">
                <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253"/>
                </svg>
                <span class="mt-2 text-xs font-medium">Belum ada cover</span>
            </div>
        @endif
    </div>

    <div aria-hidden="true" class="my-5 h-px bg-gradient-to-r from-sky-200 via-slate-200 to-transparent"></div>

    <p class="text-sm leading-7 text-slate-600 flex-1">
    <p class="text-blue-300 font-bold">{{ $buku->genre->name }}</p>
        {{ $buku->deskripsi }}
    </p>

    <div class="mt-5 flex items-center justify-end gap-2 border-t border-slate-100 pt-4">

        <a href="{{ route('buku.download-cover', $buku->id) }}"
            class="rounded-lg bg-sky-500 px-3.5 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-sky-600">
            Download Cover
        </a>

        <a href="{{ route('buku.edit', $buku->id) }}" class="rounded-lg bg-amber-400 px-3.5 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-amber-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-amber-500">
            Edit

        </a>

        <form action="{{ route('buku.destroy', $buku->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class ="rounded-lg bg-red-500 px-3.5 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-red-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600">
                Hapus
            </button>
        </form>
    </div>
</article>
