<?php

namespace App\Http\Controllers;

use App\Models\AlatMusik;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AlatMusikController extends Controller
{
    /**
     * Menampilkan seluruh data alat musik.
     */
    public function index()
    {
        $alatMusiks = AlatMusik::latest()->get();

        return view('admin.alat-musik.index', compact('alatMusiks'));
    }

    /**
     * Menampilkan formulir tambah data.
     */
    public function create()
    {
        return view('admin.alat-musik.create');
    }

    /**
     * Menyimpan data alat musik baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_alat' => [
                'required',
                'string',
                'max:30',
                'unique:alat_musiks,kode_alat',
            ],
            'gambar' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'nama_alat' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:100'],
            'kondisi' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'max:100'],
            'merk' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:2000'],
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('alat-musik', 'public');

        AlatMusik::create($validated);

        return redirect()
            ->route('admin.alat-musik.index')
            ->with('success', 'Data alat musik berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail alat musik.
     */
    public function show(AlatMusik $alatMusik)
    {
        return view('admin.alat-musik.show', compact('alatMusik'));
    }

    /**
     * Menampilkan formulir edit.
     */
    public function edit(AlatMusik $alatMusik)
    {
        return view('admin.alat-musik.edit', compact('alatMusik'));
    }

    /**
     * Memperbarui data alat musik.
     */
    public function update(Request $request, AlatMusik $alatMusik)
    {
        $validated = $request->validate([
            'kode_alat' => [
                'required',
                'string',
                'max:30',
                Rule::unique('alat_musiks', 'kode_alat')
                    ->ignore($alatMusik->id),
            ],
            'gambar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'nama_alat' => ['required', 'string', 'max:255'],
            'jenis' => ['required', 'string', 'max:100'],
            'kondisi' => ['required', 'string', 'max:100'],
            'status' => ['required', 'string', 'max:100'],
            'merk' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'max:2000'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($alatMusik->gambar) {
                Storage::disk('public')->delete($alatMusik->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('alat-musik', 'public');
        }

        $alatMusik->update($validated);

        return redirect()
            ->route('admin.alat-musik.index')
            ->with('success', 'Data alat musik berhasil diperbarui.');
    }

    /**
     * Menghapus data alat musik.
     */
    public function destroy(AlatMusik $alatMusik)
    {
        if ($alatMusik->gambar) {
            Storage::disk('public')->delete($alatMusik->gambar);
        }

        $alatMusik->delete();

        return redirect()
            ->route('admin.alat-musik.index')
            ->with('success', 'Data alat musik berhasil dihapus.');
    }

    /**
     * Mengunduh laporan inventaris dalam format PDF.
     */
    public function exportPdf()
    {
        $alatMusiks = AlatMusik::orderBy('kode_alat')->get();

        $pdf = Pdf::loadView(
            'admin.alat-musik.pdf',
            compact('alatMusiks')
        )->setPaper('a4', 'landscape');

        return $pdf->download('laporan-inventaris-alat-musik.pdf');
    }
}
