<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Informasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InformasiController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $kategori = trim((string) $request->query('kategori', ''));

        $query = Informasi::query()->latest('tanggal_publikasi')->latest('id');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('isi', 'like', "%{$search}%");
            });
        }

        if ($kategori !== '' && in_array($kategori, Informasi::KATEGORI_LIST, true)) {
            $query->where('kategori', $kategori);
        }

        $informasis = $query->paginate(5)->withQueryString();

        $allCounts = Informasi::query()->select(['is_published'])->get();

        return view('admin.informasi', [
            'informasis' => $informasis,
            'search' => $search,
            'activeKategori' => $kategori,
            'kategoriList' => Informasi::KATEGORI_LIST,
            'targetList' => Informasi::TARGET_LIST,
            'stats' => [
                'total' => $allCounts->count(),
                'published' => $allCounts->where('is_published', true)->count(),
                'draft' => $allCounts->where('is_published', false)->count(),
                'kategoriCount' => count(Informasi::KATEGORI_LIST),
            ],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'kategori' => ['required', Rule::in(Informasi::KATEGORI_LIST)],
            'target_penerima' => ['required', Rule::in(Informasi::TARGET_LIST)],
            'tanggal_publikasi' => ['nullable', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'isi' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'judul.required' => 'Judul informasi wajib diisi.',
            'isi.required' => 'Isi informasi wajib diisi.',
            'isi.min' => 'Isi informasi minimal 10 karakter.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('informasi', 'public');
        }

        Informasi::create([
            'user_id' => $request->user()->id,
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'target_penerima' => $validated['target_penerima'],
            'tanggal_publikasi' => $validated['tanggal_publikasi'] ?: now()->toDateString(),
            'foto_path' => $fotoPath,
            'isi' => $validated['isi'],
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('admin.informasi.index')
            ->with('success', 'Informasi berhasil ditambahkan.');
    }

    public function update(Request $request, Informasi $informasi): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:180'],
            'kategori' => ['required', Rule::in(Informasi::KATEGORI_LIST)],
            'target_penerima' => ['required', Rule::in(Informasi::TARGET_LIST)],
            'tanggal_publikasi' => ['nullable', 'date'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'isi' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $fotoPath = $informasi->foto_path;
        if ($request->hasFile('foto')) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }
            $fotoPath = $request->file('foto')->store('informasi', 'public');
        }

        $informasi->update([
            'judul' => $validated['judul'],
            'kategori' => $validated['kategori'],
            'target_penerima' => $validated['target_penerima'],
            'tanggal_publikasi' => $validated['tanggal_publikasi'] ?: $informasi->tanggal_publikasi,
            'foto_path' => $fotoPath,
            'isi' => $validated['isi'],
            'is_published' => $request->boolean('is_published'),
        ]);

        return redirect()
            ->route('admin.informasi.index')
            ->with('success', 'Informasi berhasil diperbarui.');
    }

    public function destroy(Informasi $informasi): RedirectResponse
    {
        if ($informasi->foto_path) {
            Storage::disk('public')->delete($informasi->foto_path);
        }

        $informasi->delete();

        return redirect()
            ->route('admin.informasi.index')
            ->with('success', 'Informasi berhasil dihapus.');
    }
}
