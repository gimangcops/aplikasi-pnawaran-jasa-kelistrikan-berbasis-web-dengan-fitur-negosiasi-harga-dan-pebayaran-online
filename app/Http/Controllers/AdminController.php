<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Layanan;
use App\Models\Negosiasi;
use App\Models\Pembayaran;
use App\Models\Pengajuan;
use App\Models\Penawaran;
use App\Models\DetailPenawaran;
use App\Models\Komentar;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $jumlahPengajuanBaru = Pengajuan::where('status', 'Menunggu Konfirmasi')->count();
        $jumlahPenawaranBerjalan = Penawaran::whereIn('status', ['Menunggu Respon', 'Negosiasi'])->count();
        $jumlahInvoiceBelumLunas = Invoice::where('status', 'Belum Dibayar')->count();
        $pendapatanBulanIni = Invoice::where('status', 'Lunas')
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('total_tagihan');
        $jumlahCustomer = User::where('role', 'customer')->count();

        $pengajuanTerbaru = Pengajuan::with('user', 'layanan')->latest()->take(5)->get();

        $bulanLabels = [];
        $bulanCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $bulanLabels[] = $bulan->translatedFormat('M Y');
            $bulanCounts[] = Pengajuan::whereMonth('created_at', $bulan->month)
                ->whereYear('created_at', $bulan->year)
                ->count();
        }

        return view('admin.dashboard', compact(
            'jumlahPengajuanBaru',
            'jumlahPenawaranBerjalan',
            'jumlahInvoiceBelumLunas',
            'pendapatanBulanIni',
            'jumlahCustomer',
            'pengajuanTerbaru',
            'bulanLabels',
            'bulanCounts'
        ));
    }

    // ================= Layanan =================

    public function layanan()
    {
        $layanans = Layanan::latest()->get();
        return view('admin.layanan', compact('layanans'));
    }

    public function layanantambah()
    {
        return view('admin.layanantambah');
    }

    public function layanansimpan(Request $request)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga_mulai' => 'nullable|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('nama_layanan', 'deskripsi', 'harga_mulai');

        if ($request->hasFile('foto')) {
            $data['foto'] = basename($request->file('foto')->store('layanan', 'public'));
        }

        Layanan::create($data);

        return redirect('admin/layanan')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function layananedit($id)
    {
        $layanan = Layanan::findOrFail($id);
        return view('admin.layanantambahedit', compact('layanan'));
    }

    public function layananupdate(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);

        $request->validate([
            'nama_layanan' => 'required|string|max:255',
            'deskripsi' => 'nullable|string',
            'harga_mulai' => 'nullable|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only('nama_layanan', 'deskripsi', 'harga_mulai');

        if ($request->hasFile('foto')) {
            $data['foto'] = basename($request->file('foto')->store('layanan', 'public'));
        }

        $layanan->update($data);

        return redirect('admin/layanan')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function layananhapus($id)
    {
        Layanan::destroy($id);
        return redirect('admin/layanan')->with('success', 'Layanan berhasil dihapus.');
    }

    // ================= Pengajuan =================

    public function pengajuan(Request $request)
    {
        $status = $request->status;

        $pengajuans = Pengajuan::with('user', 'layanan')
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()
            ->get();

        return view('admin.pengajuan', compact('pengajuans', 'status'));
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
        ])->findOrFail($id);

        $isAdmin = true;

        return view('admin.pengajuandetail', compact('pengajuan', 'isAdmin'));
    }

    public function pengajuanTolak($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        $pengajuan->update(['status' => 'Ditolak']);

        return redirect()->back()->with('success', 'Pengajuan berhasil ditolak.');
    }

    public function penawaranStore(Request $request, $pengajuanId)
    {
        $pengajuan = Pengajuan::findOrFail($pengajuanId);

        $request->validate([
            'catatan' => 'nullable|string',
            'nama_pekerjaan' => 'required|array|min:1',
            'nama_pekerjaan.*' => 'required|string|max:255',
            'deskripsi' => 'nullable|array',
            'deskripsi.*' => 'nullable|string',
            'harga_satuan' => 'required|array',
            'harga_satuan.*' => 'required|numeric|min:0',
            'jumlah' => 'required|array',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        $penawaran = Penawaran::create([
            'pengajuan_id' => $pengajuan->id,
            'nomor_penawaran' => 'PNW-' . date('Ymd') . '-' . str_pad($pengajuan->id, 4, '0', STR_PAD_LEFT),
            'tanggal_penawaran' => now()->toDateString(),
            'catatan' => $request->catatan,
            'status' => 'Menunggu Respon',
        ]);

        $total = 0;
        foreach ($request->nama_pekerjaan as $i => $nama) {
            $hargaSatuan = $request->harga_satuan[$i];
            $jumlah = $request->jumlah[$i];
            $totalHarga = $hargaSatuan * $jumlah;
            $total += $totalHarga;

            DetailPenawaran::create([
                'penawaran_id' => $penawaran->id,
                'nama_pekerjaan' => $nama,
                'deskripsi' => $request->deskripsi[$i] ?? null,
                'harga_satuan' => $hargaSatuan,
                'jumlah' => $jumlah,
                'total_harga' => $totalHarga,
            ]);
        }

        $penawaran->update(['total_harga' => $total]);
        $pengajuan->update(['status' => 'Diproses']);

        return redirect('admin/pengajuan/' . $pengajuan->id)->with('success', 'Penawaran berhasil dibuat.');
    }

    public function negosiasiStore(Request $request, $penawaranId)
    {
        $penawaran = Penawaran::findOrFail($penawaranId);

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
        $penawaran = Penawaran::with('negosiasis')->findOrFail($penawaranId);

        if (in_array($penawaran->status, ['Disepakati', 'Ditolak'])) {
            return redirect()->back()->with('error', 'Penawaran ini sudah tidak dapat diproses.');
        }

        $hargaDisepakati = optional($penawaran->negosiasis->last())->harga_usulan ?? $penawaran->total_harga;

        $penawaran->update([
            'status' => 'Disepakati',
            'total_disepakati' => $hargaDisepakati,
        ]);

        if ($lastNegosiasi = $penawaran->negosiasis->last()) {
            $lastNegosiasi->update(['is_kesepakatan' => true]);
        }

        Invoice::create([
            'penawaran_id' => $penawaran->id,
            'nomor_invoice' => 'INV-' . date('Ymd') . '-' . str_pad($penawaran->id, 4, '0', STR_PAD_LEFT),
            'tanggal_invoice' => now()->toDateString(),
            'total_tagihan' => $hargaDisepakati,
            'status' => 'Belum Dibayar',
        ]);

        return redirect()->back()->with('success', 'Kesepakatan harga berhasil dikonfirmasi, invoice telah diterbitkan.')->withFragment('invoice');
    }

    public function negosiasiTolak($penawaranId)
    {
        $penawaran = Penawaran::findOrFail($penawaranId);
        $penawaran->update(['status' => 'Ditolak']);
        $penawaran->pengajuan()->update(['status' => 'Ditolak']);

        return redirect()->back()->with('success', 'Penawaran berhasil ditolak.')->withFragment('negosiasi');
    }

    public function pembayaranKonfirmasi(Request $request, $id)
    {
        $pembayaran = Pembayaran::with('invoice.penawaran.pengajuan')->findOrFail($id);

        $request->validate([
            'status' => 'required|in:Dikonfirmasi,Ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        $pembayaran->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin,
        ]);

        if ($request->status === 'Dikonfirmasi') {
            $pembayaran->invoice->update(['status' => 'Lunas']);
            $pembayaran->invoice->penawaran->pengajuan->update(['status' => 'Selesai']);
        }

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.')->withFragment('pembayaran');
    }

    public function invoiceCetak($id)
    {
        $invoice = Invoice::with('penawaran.pengajuan.user', 'penawaran.detailPenawarans')->findOrFail($id);

        $pdf = FacadePdf::loadView('invoice.cetak', compact('invoice'))->setPaper('a4', 'portrait');

        return $pdf->stream('Invoice-' . $invoice->nomor_invoice . '.pdf');
    }

    public function penawaranCetak($id)
    {
        $penawaran = Penawaran::with('pengajuan.user', 'pengajuan.layanan', 'detailPenawarans')->findOrFail($id);

        $pdf = FacadePdf::loadView('penawaran.cetak', compact('penawaran'))->setPaper('a4', 'portrait');

        return $pdf->stream('Penawaran-' . str_replace('/', '-', $penawaran->nomor_penawaran) . '.pdf');
    }

    public function komentarStore(Request $request, $pengajuanId)
    {
        $pengajuan = Pengajuan::findOrFail($pengajuanId);

        $request->validate([
            'isi' => 'required|string',
        ]);

        Komentar::create([
            'pengajuan_id' => $pengajuan->id,
            'user_id' => Auth::id(),
            'isi' => $request->isi,
        ]);

        return redirect()->back()->with('success', 'Komentar berhasil dikirim.')->withFragment('komentar');
    }

    // ================= Laporan Transaksi =================

    public function laporantransaksi()
    {
        return view('admin.laporantransaksi');
    }

    public function cetaklaporantransaksi(Request $request)
    {
        if (!$request->filled('tanggal_awal') || !$request->filled('tanggal_akhir')) {
            return redirect()->back()->with('error', 'Silakan pilih tanggal awal dan akhir terlebih dahulu.');
        }

        $pengajuans = Pengajuan::with('user', 'layanan', 'penawaran.invoice')
            ->where('status', 'Selesai')
            ->whereBetween('tanggal_pengajuan', [$request->tanggal_awal, $request->tanggal_akhir])
            ->orderBy('tanggal_pengajuan')
            ->get();

        $grandTotal = $pengajuans->sum(fn($p) => optional($p->penawaran->invoice)->total_tagihan);

        $pdf = FacadePdf::loadView('admin.cetaklaporantransaksi', [
            'pengajuans' => $pengajuans,
            'grandTotal' => $grandTotal,
            'tanggalAwal' => $request->tanggal_awal,
            'tanggalAkhir' => $request->tanggal_akhir,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('Laporan_Transaksi.pdf');
    }

    // ================= Customer =================

    public function customer()
    {
        $customers = User::where('role', 'customer')->latest()->get();
        return view('admin.customer', compact('customers'));
    }

    public function customertambah()
    {
        return view('admin.customertambah');
    }

    public function customertambahsimpan(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'nohp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'nohp' => $request->nohp,
            'alamat' => $request->alamat,
            'role' => 'customer',
        ]);

        return redirect('admin/customer')->with('success', 'Customer berhasil ditambahkan.');
    }

    public function customeredit($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        return view('admin.customeredit', compact('customer'));
    }

    public function customereditsimpan(Request $request, $id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:100|unique:users,username,' . $customer->id,
            'email' => 'required|email|unique:users,email,' . $customer->id,
            'password' => 'nullable|string|min:6',
            'nohp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        $data = $request->only('name', 'username', 'email', 'nohp', 'alamat');
        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        $customer->update($data);

        return redirect('admin/customer')->with('success', 'Customer berhasil diperbarui.');
    }

    public function customerhapus($id)
    {
        User::where('role', 'customer')->findOrFail($id)->delete();
        return redirect('admin/customer')->with('success', 'Customer berhasil dihapus.');
    }

    // ================= Profil Admin =================

    public function profile()
    {
        $profile = User::findOrFail(Auth::id());
        return view('admin.profile', compact('profile'));
    }

    public function profileupdate(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:50|unique:users,username,' . Auth::id(),
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'password' => 'nullable|string|min:6',
        ]);

        $data = $request->only('name', 'username', 'email');
        if (!empty($request->password)) {
            $data['password'] = Hash::make($request->password);
        }

        User::where('id', Auth::id())->update($data);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }
}
