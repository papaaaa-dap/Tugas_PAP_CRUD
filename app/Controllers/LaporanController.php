<?php

namespace App\Controllers;

use App\Models\BookModel;
use App\Models\MemberModel;

class LaporanController extends BaseController
{
    public function buku()
    {
        $bookModel = new BookModel();
        $data['books'] = $bookModel->findAll();
        $data['title'] = 'Laporan Data Buku';

        return view('laporan/buku', $data);
    }

    public function cetakBuku()
    {
        $bookModel = new BookModel();
        $data['books'] = $bookModel->findAll();
        $data['title'] = 'Laporan Data Buku';

        return view('laporan/cetak_buku', $data);
    }

    public function labelBuku()
    {
        $bookModel = new BookModel();
        $data['books'] = $bookModel->findAll();
        $data['title'] = 'Cetak Label Buku';

        return view('laporan/label_buku', $data);
    }

    public function cetakLabelBuku()
    {
        $bookModel = new BookModel();
        $data['books'] = $bookModel->findAll();
        $data['title'] = 'Cetak Label Buku';

        return view('laporan/cetak_label_buku', $data);
    }

    public function cetakLabelSatu($id)
    {
        $bookModel = new BookModel();
        $data['book'] = $bookModel->find($id);

        if (empty($data['book'])) {
            return redirect()->to('/laporan/label-buku');
        }

        $data['title'] = 'Cetak Label Buku';

        return view('laporan/cetak_label_satu', $data);
    }

    public function labelMember()
    {
        $memberModel = new MemberModel();
        $data['members'] = $memberModel->findAll();
        $data['title'] = 'Cetak Label Member';

        return view('laporan/label_member', $data);
    }

    public function cetakLabelMember()
    {
        $memberModel = new MemberModel();
        $data['members'] = $memberModel->findAll();
        $data['title'] = 'Cetak Label Member';

        return view('laporan/cetak_label_member', $data);
    }

    public function cetakLabelMemberSatu($id)
    {
        $memberModel = new MemberModel();
        $data['member'] = $memberModel->find($id);

        if (empty($data['member'])) {
            return redirect()->to('/laporan/label-member');
        }

        $data['title'] = 'Cetak Label Member';

        return view('laporan/cetak_label_member_satu', $data);
    }

    public function member()
    {
        $memberModel = new MemberModel();
        $data['members'] = $memberModel->findAll();
        $data['title'] = 'Laporan Data Member';

        return view('laporan/member', $data);
    }

    public function cetakMember()
    {
        $memberModel = new MemberModel();
        $data['members'] = $memberModel->findAll();
        $data['title'] = 'Laporan Data Member';

        return view('laporan/cetak_member', $data);
    }
}
