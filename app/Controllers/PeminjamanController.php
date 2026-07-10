<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\MemberModel;
use App\Models\BookModel;

class PeminjamanController extends BaseController
{
    // Tampilkan halaman utama peminjaman
    public function index(): string
    {
        $data['title'] = 'Peminjaman Buku';
        return view('peminjaman/index', $data);
    }

    // AJAX: Cari anggota berdasarkan kode yang dikirim dari form
    public function getAnggota()
    {
        $kode = $this->request->getPost('kode_anggota');

        $memberModel = new MemberModel();
        $member      = $memberModel->where('code_member', $kode)->first();

        if (!$member) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Anggota tidak ditemukan.'
            ]);
        }

        $peminjamanModel = new PeminjamanModel();
        $peminjaman      = $peminjamanModel->getByMember($member['id_member']);

        return $this->response->setJSON([
            'success'    => true,
            'member'     => $member,
            'peminjaman' => $peminjaman,
        ]);
    }

    // Simpan data peminjaman baru
    public function store()
    {
        $kode_buku      = $this->request->getPost('kode_buku');
        $id_member      = $this->request->getPost('id_member');
        $tanggal_pinjam = $this->request->getPost('tanggal_pinjam');
        $durasi_pinjam  = (int) $this->request->getPost('durasi_pinjam') ?: 3;

        $bookModel = new BookModel();
        $book      = $bookModel->where('code_book', $kode_buku)->first();
        if (!$book) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Buku tidak ditemukan.'
            ]);
        }

        $peminjamanModel = new PeminjamanModel();
        $sedangDipinjam  = $peminjamanModel
            ->where('id_book', $book['id_book'])
            ->where('status', 'dipinjam')
            ->first();

        if ($sedangDipinjam) {
            $pesanBlokir = ($sedangDipinjam['id_member'] == $id_member)
                ? 'Buku ini masih Anda pinjam dan belum dikembalikan.'
                : 'Buku sedang dipinjam oleh anggota lain.';

            return $this->response->setJSON([
                'success' => false,
                'message' => $pesanBlokir
            ]);
        }

        $batas_kembali = date('Y-m-d', strtotime($tanggal_pinjam . ' +' . $durasi_pinjam . ' days'));

        $isSaved = $peminjamanModel->save([
            'kode_peminjaman' => $peminjamanModel->generateCode(),
            'id_member'       => $id_member,
            'id_book'         => $book['id_book'],
            'tanggal_pinjam'  => $tanggal_pinjam,
            'batas_kembali'   => $batas_kembali,
            'durasi_pinjam'   => $durasi_pinjam,
            'status'          => 'dipinjam',
        ]);

        if ($isSaved) {
            $peminjaman = $peminjamanModel->getByMember($id_member);
            return $this->response->setJSON([
                'success'    => true,
                'message'    => 'Peminjaman berhasil disimpan.',
                'peminjaman' => $peminjaman
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Gagal menyimpan peminjaman.'
        ]);
    }

    // Proses pengembalian buku
    public function kembalikan(int $id_peminjaman)
    {
        $peminjamanModel = new PeminjamanModel();
        $data            = $peminjamanModel->find($id_peminjaman);

        if (!$data) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data peminjaman tidak ditemukan.'
            ]);
        }

        $denda          = (int) $this->request->getPost('denda');
        $tanggalKembali = date('Y-m-d');

        $hariTerlambat = (int) floor(
            (strtotime($tanggalKembali) - strtotime($data['batas_kembali'])) / 86400
        );

        $isUpdated = $peminjamanModel->update($id_peminjaman, [
            'status'               => 'dikembalikan',
            'tanggal_dikembalikan' => $tanggalKembali,
            'denda'                => $denda,
        ]);

        if ($isUpdated) {
            $peminjaman = $peminjamanModel->getByMember($data['id_member']);

            $message = $denda > 0
                ? "Buku berhasil dikembalikan. Denda Rp "
                  . number_format($denda, 0, ',', '.')
                  . ($hariTerlambat > 0 ? " (terlambat {$hariTerlambat} hari)." : '.')
                : 'Buku berhasil dikembalikan' . ($hariTerlambat <= 0 ? ' tepat waktu.' : '.');

            return $this->response->setJSON([
                'success'    => true,
                'message'    => $message,
                'denda'      => $denda,
                'peminjaman' => $peminjaman,
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Gagal memproses pengembalian.'
        ]);
    }

    // Daftar semua peminjaman (semua anggota)
    public function semua()
    {
        $peminjamanModel = new PeminjamanModel();

        $data['peminjaman'] = $peminjamanModel
            ->select('peminjaman.*, members.code_member, members.name_member, books.code_book, books.title_book')
            ->join('members', 'members.id_member = peminjaman.id_member')
            ->join('books', 'books.id_book = peminjaman.id_book')
            ->orderBy('peminjaman.tanggal_pinjam', 'DESC')
            ->findAll();

        $data['title'] = 'Daftar Peminjaman';

        return view('peminjaman/semua_peminjaman', $data);
    }
}
