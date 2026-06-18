<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PeminjamanModel;
use App\Models\MemberModel;
use App\Models\BookModel;

class PeminjamanController extends BaseController
{
    public function index()
    {
        $data['title'] = 'Data Peminjaman';
        return view('peminjaman/index', $data);
    }

    public function ajaxTable()
    {
        $peminjamanModel = new PeminjamanModel();
        $memberModel = new MemberModel();
        $bookModel = new BookModel();
        
        $peminjaman = $peminjamanModel->findAll();
        
        foreach ($peminjaman as &$item) {
            $item['member_data'] = $memberModel->find($item['id_member']);
            $item['book_data'] = $bookModel->find($item['id_book']);
        }
        
        $data['peminjaman'] = $peminjaman;
        return view('peminjaman/_table', $data);
    }

    public function ajaxCreate()
    {
        $memberModel = new MemberModel();
        $bookModel = new BookModel();
        
        $data['members'] = $memberModel->findAll();
        $data['books'] = $bookModel->findAll();
        
        return view('peminjaman/_create', $data);
    }

    public function ajaxEdit($id)
    {
        $peminjamanModel = new PeminjamanModel();
        $memberModel = new MemberModel();
        $bookModel = new BookModel();
        
        $data['detail_peminjaman'] = $peminjamanModel->find($id);
        $data['members'] = $memberModel->findAll();
        $data['books'] = $bookModel->findAll();
        $data['id_peminjaman'] = $id;
        
        return view('peminjaman/_edit', $data);
    }

    private function validationRules()
    {
        return [
            'id_member' => 'required|is_not_unique[members.id_member]',
            'id_book' => 'required|is_not_unique[books.id_book]',
            'tgl_pinjam' => 'required|valid_date[Y-m-d]',
            'tgl_harus_kembali' => 'required|valid_date[Y-m-d]',
        ];
    }

    public function store()
    {
        if ($this->request->isAJAX()) {
            if (! $this->validate($this->validationRules())) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'code' => 422,
                    'message' => 'Validasi data peminjaman gagal.',
                    'errors' => service('validation')->getErrors(),
                ]);
            }

            $peminjamanModel = new PeminjamanModel();
            $isSaved = $peminjamanModel->save([
                'id_member' => $this->request->getPost('id_member'),
                'id_book' => $this->request->getPost('id_book'),
                'tgl_pinjam' => $this->request->getPost('tgl_pinjam'),
                'tgl_harus_kembali' => $this->request->getPost('tgl_harus_kembali'),
            ]);

            if ($isSaved) {
                return $this->response->setJSON(['status' => 'success', 'code' => 200, 'message' => 'Peminjaman berhasil disimpan!']);
            }

            return $this->response->setJSON(['status' => 'error', 'code' => 500, 'message' => 'Gagal menyimpan peminjaman. Silakan coba lagi.']);
        }

        return redirect()->to('/list/transactions');
    }

    public function update()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id_peminjaman');

            if (empty($id)) {
                return $this->response->setJSON(['status' => 'error', 'code' => 400, 'message' => 'ID peminjaman tidak ditemukan.']);
            }

            if (! $this->validate($this->validationRules())) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'code' => 422,
                    'message' => 'Validasi data peminjaman gagal.',
                    'errors' => service('validation')->getErrors(),
                ]);
            }

            $peminjamanModel = new PeminjamanModel();
            $isUpdated = $peminjamanModel->update($id, [
                'id_member' => $this->request->getPost('id_member'),
                'id_book' => $this->request->getPost('id_book'),
                'tgl_pinjam' => $this->request->getPost('tgl_pinjam'),
                'tgl_harus_kembali' => $this->request->getPost('tgl_harus_kembali'),
            ]);

            if ($isUpdated) {
                return $this->response->setJSON(['status' => 'success', 'code' => 200, 'message' => 'Peminjaman berhasil diperbarui!']);
            }

            return $this->response->setJSON(['status' => 'error', 'code' => 500, 'message' => 'Gagal memperbarui peminjaman. Silakan coba lagi.']);
        }

        return redirect()->to('/list/transactions');
    }

    public function delete($id)
    {
        if ($this->request->isAJAX()) {
            $peminjamanModel = new PeminjamanModel();
            $isDeleted = $peminjamanModel->delete($id);

            if ($isDeleted) {
                return $this->response->setJSON(['status' => 'success', 'code' => 200, 'message' => 'Peminjaman berhasil dihapus!']);
            }

            return $this->response->setJSON(['status' => 'error', 'code' => 500, 'message' => 'Gagal menghapus peminjaman. Silakan coba lagi.']);
        }

        return redirect()->to('/list/transactions');
    }
}
