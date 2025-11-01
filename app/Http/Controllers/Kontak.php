<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Kontak extends Controller
{
    // Menampilkan halaman kontak
    public function index()
    {
        return view('kontak');
    }

    // Mengirim pesan ke WhatsApp
    public function kirim(Request $request)
    {
        // Validasi input biar tidak kosong
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'no_hp' => 'required|string|max:20',
            'pesan' => 'required|string|max:500',
        ]);

        // Ambil data dari form
        $nama = $validated['nama'];
        $email = $validated['email'];
        $no_hp = $validated['no_hp'];
        $pesan = $validated['pesan'];

        // Format teks untuk dikirim ke WhatsApp
        $text = "Nama: $nama\nEmail: $email\nNo HP: $no_hp\nPesan: $pesan";

        // Nomor tujuan WA (gunakan format internasional tanpa +)
        $no_tujuan = "6285702096075"; 

        // Buat link API WhatsApp
        $url = "https://api.whatsapp.com/send?phone={$no_tujuan}&text=" . urlencode($text);

        // Arahkan user ke WhatsApp
        return redirect()->away($url);
    }
}
