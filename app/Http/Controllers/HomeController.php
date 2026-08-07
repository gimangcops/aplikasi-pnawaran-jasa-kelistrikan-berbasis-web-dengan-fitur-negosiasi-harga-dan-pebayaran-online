<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Komentar;
use App\Models\Layanan;
use App\Models\Negosiasi;
use App\Models\Pembayaran;
use App\Models\Pengajuan;
use App\Models\Penawaran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class HomeController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function tentang()
    {
        return view('home.tentang');
    }

    public function kontak()
    {
        return view('home.kontak');
    }

    public function layanan(Request $request)
    {
        $search = $request->search;

        $layanans = Layanan::when($search, function ($q) use ($search) {
            $q->where('nama_layanan', 'like', "%$search%");
        })->latest()->get();

        return view('home.layanan', compact('layanans', 'search'));
    }

    public function layanandetail($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('home.layanandetail', compact('layanan'));
    }

    public function pengajuanForm(Request $request)
    {
        $layanans = Layanan::orderBy('nama_layanan')->get();
        $selectedLayananId = $request->query('layanan_id');

        return view('home.pengajuanform', compact('layanans', 'selectedLayananId'));
    }

    public function pengajuanStore(Request $request)
    {
        $request->validate([
            'layanan_id' => 'required|exists:layanans,id',
            'deskripsi_kebutuhan' => 'required|string',
            'alamat_lokasi' => 'required|string|max:255',
            'tanggal_pengajuan' => 'required|date',
            'no_hp' => 'required|string|max:20',
            'lampiran' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $lampiran = null;
        if ($request->hasFile('lampiran')) {
            $lampiran = basename($request->file('lampiran')->store('pengajuan', 'public'));
        }

        Pengajuan::create([
            'user_id' => Auth::id(),
            'layanan_id' => $request->layanan_id,
            'deskripsi_kebutuhan' => $request->deskripsi_kebutuhan,
            'alamat_lokasi' => $request->alamat_lokasi,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'no_hp' => $request->no_hp,
            'lampiran' => $lampiran,
            'status' => 'Menunggu Konfirmasi',
        ]);

        return redirect('riwayat')->with('success', 'Pengajuan berhasil dikirim, silakan tunggu konfirmasi admin.');
    }

    public function riwayat()
    {
        $pengajuans = Pengajuan::with('layanan')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('home.riwayat', compact('pengajuans'));
    }

    public function pengajuanDetail($id)
    {
        $pengajuan = Pengajuan::with([
            'layanan',
            'user',
            'komentars.user',
            'penawaran.detailPenawarans',
            'penawaran.negosiasis.user',
            'penawaran.invoice.pembayaran',
        ])->where('user_id', Auth::id())->findOrFail($id);

        $isAdmin = false;

        return view('home.pengajuandetail', compact('pengajuan', 'isAdmin'));
    }

    public function komentarStore(Request $request, $pengajuanId)
    {
        $pengajuan = Pengajuan::where('user_id', Auth::id())->findOrFail($pengajuanId);

        $request->validate([
            'isi' => 'required|string',
        ]);

        Komentar::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => Auth::id(),
            'isi' => $request->isi,
        ]);

        return redirect()->back()->with('success', 'Chat berhasil dikirim.')->withFragment('komentar');
    }

    public function negosiasiStore(Request $request, $penawaranId)
    {
        $penawaran = Penawaran::whereHas('pengajuan', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($penawaranId);

        if (in_array($penawaran->status, ['Disepakati', 'Ditolak'])) {
            return redirect()->back()->with('error', 'Penawaran ini sudah tidak dapat dinegosiasikan.');
        }

        $request->validate([
            'harga_usulan' => 'required|numeric|min:0',
            'catatan' => 'nullable|string',
        ]);

        Negosiasi::create([
            'penawaran_id' => $penawaran->id,
            'user_id' => Auth::id(),
            'harga_usulan' => $request->harga_usulan,
            'catatan' => $request->catatan,
        ]);

        $penawaran->update(['status' => 'Negosiasi']);

        return redirect()->back()->with('success', 'Usulan harga berhasil dikirim.')->withFragment('negosiasi');
    }

    public function negosiasiSetuju($penawaranId)
    {
        $penawaran = Penawaran::with('negosiasis')->whereHas('pengajuan', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($penawaranId);

        if (in_array($penawaran->status, ['Disepakati', 'Ditolak'])) {
            return redirect()->back()->with('error', 'Penawaran ini sudah tidak dapat diproses.');
        }

        $lastNegosiasi = $penawaran->negosiasis->last();

        if ($lastNegosiasi && $lastNegosiasi->user_id === Auth::id()) {
            return redirect()->back()->with('error', 'Menunggu respon admin terlebih dahulu.');
        }

        $hargaSetuju = optional($lastNegosiasi)->harga_usulan ?? $penawaran->total_harga;

        // Customer hanya menyatakan setuju. Pembuatan invoice tetap menjadi wewenang admin.
        Negosiasi::create([
            'penawaran_id' => $penawaran->id,
            'user_id' => Auth::id(),
            'harga_usulan' => $hargaSetuju,
            'catatan' => 'Customer menyetujui harga ini.',
            'is_kesepakatan' => true,
        ]);

        $penawaran->update(['status' => 'Negosiasi']);

        return redirect()->back()->with('success', 'Anda telah menyetujui harga ini. Menunggu admin menerbitkan invoice.')->withFragment('negosiasi');
    }

    public function pembayaranStore(Request $request, $invoiceId)
    {
        $invoice = Invoice::whereHas('penawaran.pengajuan', function ($q) {
            $q->where('user_id', Auth::id());
        })->findOrFail($invoiceId);

        $request->validate([
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'nama_pengirim' => 'required|string|max:255',
            'bank_pengirim' => 'required|string|max:100',
            'tanggal_bayar' => 'required|date',
            'jumlah_bayar' => 'required|numeric|min:0',
        ]);

        $bukti = basename($request->file('bukti_transfer')->store('buktibayar', 'public'));

        Pembayaran::updateOrCreate(
            ['invoice_id' => $invoice->id],
            [
                'bukti_transfer' => $bukti,
                'nama_pengirim' => $request->nama_pengirim,
                'bank_pengirim' => $request->bank_pengirim,
                'tanggal_bayar' => $request->tanggal_bayar,
                'jumlah_bayar' => $request->jumlah_bayar,
                'status' => 'Menunggu Konfirmasi',
                'catatan_admin' => null,
            ]
        );

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil dikirim, menunggu konfirmasi admin.')->withFragment('pembayaran');
    }

    public function invoiceCetak($id)
    {
        $invoice = Invoice::whereHas('penawaran.pengajuan', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('penawaran.pengajuan.user', 'penawaran.detailPenawarans')->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('invoice.cetak', compact('invoice'))->setPaper('a4', 'portrait');

        return $pdf->stream('Invoice-' . str_replace('/', '-', $invoice->nomor_invoice) . '.pdf');
    }

    public function penawaranCetak($id)
    {
        $penawaran = Penawaran::whereHas('pengajuan', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('pengajuan.user', 'pengajuan.layanan', 'detailPenawarans')->findOrFail($id);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('penawaran.cetak', compact('penawaran'))->setPaper('a4', 'portrait');

        return $pdf->stream('Penawaran-' . str_replace('/', '-', $penawaran->nomor_penawaran) . '.pdf');
    }

    public function profile()
    {
        $user = User::findOrFail(Auth::id());
        return view('home.profile', compact('user'));
    }

    public function profileupdate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . Auth::id(),
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'nohp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:6',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'nohp' => $request->nohp,
            'alamat' => $request->alamat,
        ];
        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        User::where('id', Auth::id())->update($data);

        return redirect()->back()->with('success', 'Profile berhasil diperbarui!');
    }
}
