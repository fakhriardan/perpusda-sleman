<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Buku;
use App\Models\Genre;
use Illuminate\Support\Str;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'genre_id' => ['nullable', 'integer', 'exists:genres,id'],
            'harga_min' => ['nullable', 'integer', 'min:0'],
            'harga_max' => ['nullable', 'integer', 'min:0', 'gte:harga_min'],
        ], [
            'q.max' => 'Kata pencarian maksimal 100 karakter.',
            'genre_id.exists' => 'Genre yang dipilih tidak tersedia.',
            'harga_min.integer' => 'Harga minimum harus berupa bilangan bulat.',
            'harga_min.min' => 'Harga minimum tidak boleh negatif.',
            'harga_max.integer' => 'Harga maksimum harus berupa bilangan bulat.',
            'harga_max.min' => 'Harga maksimum tidak boleh negatif.',
            'harga_max.gte' => 'Harga maksimum tidak boleh lebih kecil daripada harga minimum.',
        ]);

        $query = Buku::with('genre');

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->q . '%')
                ->orWhere('deskripsi', 'like', '%' . $request->q . '%');
            });
        }

        if ($request->filled('genre_id')) {
            $query->where('genre_id', $request->genre_id);
        }

        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', $request->harga_min);
        }

        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', $request->harga_max);
        }

        $bukuList = $query
            ->latest()
            ->orderBy('id', 'desc')
            ->paginate(9)
            ->withQueryString();

        return view('buku.index', [
            'bukuList' => $bukuList,
            'genres' => Genre::all(),
        ]);
    }


    public function create()
    {
        return view('buku.create', [
            'genres' => Genre::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => [
                'required',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:2048',
            ],
        ]);

        $data['gambar_cover'] = $request->file('gambar_cover')
            ->store('buku/cover', 'public');

        Buku::create($data);

        return redirect()->route('buku');
    }

    public function edit(Buku $buku)
    {
        return view('buku.edit', [
            'buku' => $buku,
            'genres' => Genre::all(),
        ]);
    }

    public function show(string $id)
    {
        return 'Detail buku '.$id;
    }

    public function downloadCover(Buku $buku)
    {
    $path = $buku->gambar_cover;

    if (!$path || !Storage::disk('public')->exists($path)) {
        abort(404);
    }

    $slug = Str::slug($buku->judul);

    $extension = pathinfo($path, PATHINFO_EXTENSION);

    $filename = ($slug ?: 'buku-' . $buku->id) . '.' . $extension;

    return response()->download(Storage::disk('public')->path($path), $filename);
    }

    public function update(Request $request, Buku $buku)
    {
        $data = $request->validate([
            'judul' => ['required', 'max:255'],
            'harga' => ['required', 'max:255'],
            'deskripsi' => ['required', 'max:255'],
            'genre_id' => ['required', 'exists:genres,id'],
            'gambar_cover' => [
                'nullable',
                'image',
                'mimes:jpeg,jpg,png,webp',
                'max:2048',
            ],
        ]);

        $coverLama = $buku->gambar_cover;

        if ($request->hasFile('gambar_cover')) {
            $data['gambar_cover'] = $request->file('gambar_cover')
                ->store('buku/cover', 'public');
        } else {
            unset($data['gambar_cover']);
        }

        $buku->update($data);

        if (
            $request->hasFile('gambar_cover') &&
            $coverLama
        ) {
            Storage::disk('public')->delete($coverLama);
        }

        return redirect()->route('buku');
    }

    public function destroy(Buku $buku)
    {
        if ($buku->gambar_cover) {
            Storage::disk('public')->delete($buku->gambar_cover);
        }

        $buku->delete();

        return redirect()->route('buku');
    }
}
