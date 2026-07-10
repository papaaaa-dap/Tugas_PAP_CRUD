<?php /** @var string $title */ ?>
<?php /** @var array $members */ ?>
<?= $this->extend('layouts/template') ?>

<?= $this->section('header') ?>
<div class="row mb-2">
    <div class="col-sm-6">
        <h1><?= $title ?></h1>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div class="card-header">
        <div class="d-flex justify-content-between align-items-center w-100">
            <h3 class="card-title mb-0">Daftar Member — Pilih untuk Cetak Label</h3>
            <a href="<?= base_url('/laporan/cetak-label-member') ?>" target="_blank" class="btn btn-danger btn-sm ml-auto">
                <i class="fas fa-print"></i> Cetak Semua Label
            </a>
        </div>
    </div>

    <div class="card-body table-responsive">
        <table id="tabelLabelMember" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th width="50">No.</th>
                    <th>Kode Member</th>
                    <th>Nama Member</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 0; foreach ($members as $member): $no++; ?>
                <tr>
                    <td><?= $no ?></td>
                    <td><?= esc($member['code_member']) ?></td>
                    <td><?= esc($member['name_member']) ?></td>
                    <td><?= esc($member['email_member'] ?? '-') ?></td>
                    <td><?= esc($member['phone_member'] ?? '-') ?></td>
                    <td><?= esc($member['address_member'] ?? '-') ?></td>
                    <td>
                        <a href="<?= base_url('/laporan/cetak-label-member/' . $member['id_member']) ?>" target="_blank" class="btn btn-warning btn-sm">
                            <i class="fas fa-tag"></i> Cetak Label
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('js') ?>
<link rel="stylesheet" href="<?= base_url('adminlte/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') ?>">
<script src="<?= base_url('adminlte/plugins/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('adminlte/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') ?>"></script>
<script>
    $(document).ready(function () {
        $('#tabelLabelMember').DataTable({
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                zeroRecords: 'Data tidak ditemukan',
                paginate: {
                    first: 'Pertama',
                    last: 'Terakhir',
                    next: 'Selanjutnya',
                    previous: 'Sebelumnya'
                }
            }
        });
    });
</script>
<?= $this->endSection() ?>
