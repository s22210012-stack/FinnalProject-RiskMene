<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\LayananModel;

class Dashboard extends BaseController
{
    protected $bookingModel;
    protected $layananModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->layananModel = new LayananModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Dashboard Admin',
            'statistik'  => $this->bookingModel->getStatistik(),
            'terbaru'    => $this->bookingModel->getAllBooking('menunggu')
        ];

        return view('admin/dashboard', $data);
    }

    public function pesanan()
    {
        $status = $this->request->getGet('status') ?? '';

        $data = [
            'title'       => 'Kelola Pesanan',
            'pesanan'     => $this->bookingModel->getAllBooking($status),
            'status_filter' => $status
        ];

        return view('admin/pesanan/index', $data);
    }

    public function detail(int $id)
    {
        $booking = $this->bookingModel->getDetail($id);

        if (!$booking) {
            return redirect()->to('/admin/pesanan')
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        $data = [
            'title'   => 'Detail Pesanan',
            'booking' => $booking
        ];

        return view('admin/pesanan/detail', $data);
    }

    public function update(int $id)
    {
        $booking     = $this->bookingModel->getDetail($id);
        $beratAktual = $this->request->getPost('berat_aktual');
        $status      = $this->request->getPost('status');

        $updateData = ['status' => $status];

        // Hitung total harga jika berat aktual diisi
        if ($beratAktual) {
            $total = $this->bookingModel->hitungTotal($id, (float)$beratAktual);
            $updateData['berat_aktual'] = $beratAktual;
            $updateData['total_harga']  = $total;
        }

        $this->bookingModel->update($id, $updateData);

        // Generate link WA notifikasi ke pelanggan
        $pesan = "Update pesanan laundry kamu!\n"
            . "Kode: {$booking['kode_booking']}\n"
            . "Status: " . strtoupper($status) . "\n"
            . "Cek status: " . base_url('cek-status');

        $waLink = 'https://wa.me/' . $booking['no_hp'] . '?text=' . urlencode($pesan);

        return redirect()->to('/admin/pesanan/detail/' . $id)
            ->with('success', 'Pesanan berhasil diupdate.')
            ->with('wa_link', $waLink);
    }

    public function konfirmasiBayar(int $id)
    {
        $booking = $this->bookingModel->getDetail($id);

        if (!$booking || $booking['status'] !== 'menunggu_konfirmasi') {
            return redirect()->back()->with('error', 'Pesanan tidak valid.');
        }

        $this->bookingModel->update($id, ['status' => 'diambil']);

        // Notif WA ke pelanggan
        $pesan = "Pembayaran kamu sudah dikonfirmasi!\n"
            . "Kode: {$booking['kode_booking']}\n"
            . "Total: Rp " . number_format($booking['total_harga'], 0, ',', '.') . "\n"
            . "Terima kasih sudah menggunakan Cobex Laundry!";

        $waLink = 'https://wa.me/' . $booking['no_hp'] . '?text=' . urlencode($pesan);

        return redirect()->to('/admin/pesanan/detail/' . $id)
            ->with('success', 'Pembayaran berhasil dikonfirmasi.')
            ->with('wa_link', $waLink);
    }

    public function layanan()
    {
        $data = [
            'title'   => 'Kelola Layanan',
            'layanan' => $this->layananModel->findAll()
        ];

        return view('admin/layanan/index', $data);
    }

}
