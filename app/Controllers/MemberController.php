<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MemberModel;

class MemberController extends BaseController
{
    public function index()
    {
        $data['title'] = 'Data Member';
        return view('members/index', $data);
    }

    public function ajaxTable()
    {
        $memberModel = new MemberModel();
        $data['members'] = $memberModel->findAll();
        return view('members/_table', $data);
    }

    public function ajaxCreate()
    {
        return view('members/_create');
    }

    public function ajaxEdit($id)
    {
        $memberModel = new MemberModel();
        $data['detail_member'] = $memberModel->find($id);
        $data['id_member'] = $id;
        return view('members/_edit', $data);
    }

    public function store()
    {
        if ($this->request->isAJAX()) {
            $memberModel = new MemberModel();
            $isSaved = $memberModel->save([
                'name_member' => $this->request->getPost('name_member'),
                'email_member' => $this->request->getPost('email_member'),
                'contact_member' => $this->request->getPost('contact_member'),
                'status_member' => $this->request->getPost('status_member'),
            ]);

            if ($isSaved) {
                return $this->response->setJSON(['status' => 'success', 'code' => 200, 'message' => 'Member berhasil disimpan!']);
            }

            return $this->response->setJSON(['status' => 'error', 'code' => 500, 'message' => 'Gagal menyimpan member. Silakan coba lagi.']);
        }

        return redirect()->to('/list/members');
    }

    public function update()
    {
        if ($this->request->isAJAX()) {
            $id = $this->request->getPost('id_member');
            $memberModel = new MemberModel();
            $isUpdated = $memberModel->update($id, [
                'name_member' => $this->request->getPost('name_member'),
                'email_member' => $this->request->getPost('email_member'),
                'contact_member' => $this->request->getPost('contact_member'),
                'status_member' => $this->request->getPost('status_member'),
            ]);

            if ($isUpdated) {
                return $this->response->setJSON(['status' => 'success', 'code' => 200, 'message' => 'Member berhasil diperbarui!']);
            }

            return $this->response->setJSON(['status' => 'error', 'code' => 500, 'message' => 'Gagal memperbarui member. Silakan coba lagi.']);
        }

        return redirect()->to('/list/members');
    }

    public function delete($id)
    {
        if ($this->request->isAJAX()) {
            $memberModel = new MemberModel();
            $isDeleted = $memberModel->delete($id);

            if ($isDeleted) {
                return $this->response->setJSON(['status' => 'success', 'code' => 200, 'message' => 'Member berhasil dihapus!']);
            }

            return $this->response->setJSON(['status' => 'error', 'code' => 500, 'message' => 'Gagal menghapus member. Silakan coba lagi.']);
        }

        return redirect()->to('/list/members');
    }
}