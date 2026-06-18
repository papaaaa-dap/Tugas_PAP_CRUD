<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengembalianModel;
use App\Models\PeminjamanModel;
use App\Models\MemberModel;
use App\Models\BookModel;

class PengembalianController extends BaseController
{
    public function index()
    {
        $data['title'] = 'Data Pengembalian';
        return view('pengembalian/index', $data);
    }

    public function ajaxTable()
    {
        $pengembalianModel = new PengembalianModel();
        $peminjamanModel = new PeminjamanModel();
        $memberModel = new MemberModel();
        $bookModel = new BookModel();

        $pengembalian = $pengembalianModel->findAll();

        foreach ($pengembalian as $index => $item) {
            $peminjaman = $peminjamanModel->find($item['id_peminjaman']);
            $pengembalian[$index]['peminjaman_data'] = $peminjaman;
            $pengembalian[$index]['member_data'] = $peminjaman ? $memberModel->find($peminjaman['id_member']) : null;
            $pengembalian[$index]['book_data'] = $peminjaman ? $bookModel->find($peminjaman['id_book']) : null;
        }

        $data['pengembalian'] = $pengembalian;
        return view('pengembalian/_table', $data);
    }

    public function ajaxCreate()
    {
        $peminjamanModel = new PeminjamanModel();
        $data['peminjaman'] = $peminjamanModel->findAll();
        return view('pengembalian/_create', $data);
    }

    public function ajaxEdit($id)
    {
        $pengembalianModel = new PengembalianModel();
        $peminjamanModel = new PeminjamanModel();

        $data['detail_pengembalian'] = $pengembalianModel->find($id);

        if (empty($data['detail_pengembalian'])) {
            return $this->response->setStatusCode(404)->setBody('Data pengembalian tidak ditemukan.');
        }

        $data['peminjaman'] = $peminjamanModel->findAll();
        $data['id_pengembalian'] = $id;

        return view('pengembalian/_edit', $data);
    }

    private function validationRules()
    {
        return [
            'id_peminjaman' => 'required|is_not_unique[peminjaman.id_peminjaman]',
            'tgl_kembali' => 'required|valid_date[Y-m-d]',
            'denda' => 'required|numeric',
        ];
    }

    public function store()
    {
        if ($this->request->isAJAX()) {
            if (! $this->validate($this->validationRules())) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'code' => 422,
                    'message' => 'Validasi data pengembalian gagal.',
                    'errors' => service('validation')->getErrors(),
                ]);
            }

            $pengembalianModel = new PengembalianModel();
            $isSaved = $pengembalianModel->save([
                'id_peminjaman' => $this->request->getPost('id_peminjaman'),
                'tgl_kembali' => $this->request->getPost('tgl_kembali'),
                'denda' => $this->request->getPost('denda'),
            ]);

            if ($isSaved) {
                return $this->response->setJSON(['status' => 'success', 'code' => 200, 'message' => 'Pengembalian berhasil disimpan!']);
            }

            return $this->response->setJSON(['status' => 'error', 'code' => 500, 'message' => 'Gagal menyimpan pengembalian. Silakan coba lagi.']);
        }

        return redirect()->to('/list/pengembalian');
    }

    public function update()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id_pengembalian');

            if (empty($id)) {
                return $this->response->setJSON(['status' => 'error', 'code' => 400, 'message' => 'ID pengembalian tidak ditemukan.']);
            }

            if (! $this->validate($this->validationRules())) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'code' => 422,
                    'message' => 'Validasi data pengembalian gagal.',
                    'errors' => service('validation')->getErrors(),
                ]);
            }

            $pengembalianModel = new PengembalianModel();
            $isUpdated = $pengembalianModel->update($id, [
                'id_peminjaman' => $this->request->getPost('id_peminjaman'),
                'tgl_kembali' => $this->request->getPost('tgl_kembali'),
                'denda' => $this->request->getPost('denda'),
            ]);

            if ($isUpdated) {
                return $this->response->setJSON(['status' => 'success', 'code' => 200, 'message' => 'Pengembalian berhasil diperbarui!']);
            }

            return $this->response->setJSON(['status' => 'error', 'code' => 500, 'message' => 'Gagal memperbarui pengembalian. Silakan coba lagi.']);
        }

        return redirect()->to('/list/pengembalian');
    }

    public function delete($id)
    {
        if ($this->request->isAJAX()) {
            $pengembalianModel = new PengembalianModel();
            $pengembalian = $pengembalianModel->find($id);

            if (empty($pengembalian)) {
                return $this->response->setJSON(['status' => 'error', 'code' => 404, 'message' => 'Data pengembalian tidak ditemukan.']);
            }

            $isDeleted = $pengembalianModel->delete($id);

            if ($isDeleted) {
                return $this->response->setJSON(['status' => 'success', 'code' => 200, 'message' => 'Pengembalian berhasil dihapus!']);
            }

            return $this->response->setJSON(['status' => 'error', 'code' => 500, 'message' => 'Gagal menghapus pengembalian. Silakan coba lagi.']);
        }

        return redirect()->to('/list/pengembalian');
    }
}
