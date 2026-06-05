<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cuti;

class CutiController extends Controller
{
    // Menampilkan halaman form utama beserta riwayat data
    public function index()
    {
        $riwayat = Cuti::latest()->get();
        return view('cuti.form', compact('riwayat'));
    }

    // Memproses data yang dikirim dari form
    public function store(Request $request)
    {
        // Aturan Validasi Ketat Sesuai Studi Kasus
        $request->validate([
            'nama' => 'required|min:5',
            'nip' => 'required|numeric|min_digits:6',
            'divisi' => 'required|in:IT,Keuangan,HRD,Marketing,Operasional',
            'jenis_cuti' => 'required|in:Cuti Tahunan,Cuti Sakit,Cuti Melahirkan,Cuti Urusan Keluarga',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'required|min:20',
            'kontak_darurat' => 'required|numeric',
            'persetujuan' => 'required',
            'dokumen_pendukung' => 'nullable|mimes:pdf|max:2048' // Bonus upload PDF
        ], [
            // Pesan Error Kustom Bahasa Indonesia
            'nama.required' => 'Nama karyawan wajib diisi.',
            'nama.min' => 'Nama minimal 5 karakter.',
            'nip.required' => 'NIP wajib diisi.',
            'nip.numeric' => 'NIP harus berupa angka.',
            'nip.min_digits' => 'NIP minimal harus 6 digit.',
            'divisi.required' => 'Divisi wajib dipilih.',
            'jenis_cuti.required' => 'Jenis cuti wajib dipilih.',
            'tanggal_mulai.required' => 'Tanggal mulai cuti wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai cuti tidak valid.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai cuti tidak valid.',
            'alasan.required' => 'Alasan cuti wajib diisi.',
            'alasan.min' => 'Minimal 20 karakter.',
            'kontak_darurat.required' => 'Nomor kontak darurat wajib diisi.',
            'kontak_darurat.numeric' => 'Nomor kontak harus berupa angka.',
            'persetujuan.required' => 'Persetujuan wajib dicentang.',
            'dokumen_pendukung.mimes' => 'Dokumen pendukung harus format PDF.',
        ]);

        // Handle Upload File PDF jika ada
        $path = null;
        if ($request->hasFile('dokumen_pendukung')) {
            $path = $request->file('dokumen_pendukung')->store('dokumen_cuti', 'public');
        }

        // Simpan Data Valid ke Database
        $cuti = Cuti::create([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'divisi' => $request->divisi,
            'jenis_cuti' => $request->jenis_cuti,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'alasan' => $request->alasan,
            'kontak_darurat' => $request->kontak_darurat,
            'dokumen_pendukung' => $path,
        ]);

        // Teruskan ke halaman konfirmasi dengan membawa data yang sukses diinput
        return redirect()->route('cuti.konfirmasi')->with('sukses_data', $request->all());
    }

    // Menampilkan Halaman Konfirmasi Sukses
    public function konfirmasi()
    {
        if (!session('sukses_data')) {
            return redirect()->route('cuti.index');
        }
        return view('cuti.konfirmasi');
    }
}
