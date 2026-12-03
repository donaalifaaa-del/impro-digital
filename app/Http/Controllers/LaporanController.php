<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Laporan::where('user_id', auth()->id())
            ->latest('tanggal')
            ->latest('id')
            ->get();

        return view('laporan.index', compact('laporan'));
    }


    public function create()
    {
        return view('laporan.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],

            'judul' => [
                'required',
                'string',
                'max:255',
            ],

            'deskripsi' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:direncanakan,dikerjakan,selesai',
            ],

            'durasi' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'file' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
                'max:20480',
            ],
        ]);


        $namaFile = null;


        if ($request->hasFile('file')) {

            $namaFile = $request->file('file')->store(
                'laporan',
                'public'
            );
        }


        Laporan::create([
            'user_id' => auth()->id(),
            'tanggal' => $request->tanggal,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
            'durasi' => $request->durasi,
            'file' => $namaFile,
        ]);


        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan kerja berhasil ditambahkan.');
    }


    public function edit(Laporan $laporan)
    {
        // Pastikan laporan milik user yang sedang login
        abort_unless($laporan->user_id === auth()->id(), 403);

        return view('laporan.edit', compact('laporan'));
    }


    public function update(Request $request, Laporan $laporan)
    {
        // Pastikan laporan milik user yang sedang login
        abort_unless($laporan->user_id === auth()->id(), 403);


        $request->validate([
            'tanggal' => ['required', 'date'],

            'judul' => [
                'required',
                'string',
                'max:255',
            ],

            'deskripsi' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:direncanakan,dikerjakan,selesai',
            ],

            'durasi' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'file' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png',
                'max:20480',
            ],
        ]);


        $data = [
            'tanggal' => $request->tanggal,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'status' => $request->status,
            'durasi' => $request->durasi,
        ];


        /*
        |--------------------------------------------------------------------------
        | HAPUS FILE LAMA
        |--------------------------------------------------------------------------
        */

        if ($request->boolean('hapus_file')) {

            if ($laporan->file) {

                Storage::disk('public')->delete($laporan->file);
            }

            $data['file'] = null;
        }


        /*
        |--------------------------------------------------------------------------
        | GANTI FILE
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('file')) {

            // Hapus file lama
            if ($laporan->file) {

                Storage::disk('public')->delete($laporan->file);
            }


            // Simpan file baru
            $data['file'] = $request->file('file')->store(
                'laporan',
                'public'
            );
        }


        $laporan->update($data);


        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan kerja berhasil diperbarui.');
    }


    public function destroy(Laporan $laporan)
    {
        // Pastikan laporan milik user yang sedang login
        abort_unless($laporan->user_id === auth()->id(), 403);


        // Hapus file lampiran jika ada
        if ($laporan->file) {

            Storage::disk('public')->delete($laporan->file);
        }


        // Hapus laporan
        $laporan->delete();


        return redirect()
            ->route('laporan.index')
            ->with('success', 'Laporan kerja berhasil dihapus.');
    }
}