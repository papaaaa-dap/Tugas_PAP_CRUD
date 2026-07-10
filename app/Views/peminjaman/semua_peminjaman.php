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
        <h3 class="card-title">
            <i class="fas fa-list mr-2"></i>Semua Data Peminjaman
        </h3>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-striped table-sm">
            <thead>
                <tr>
                    <th width="50">No.</th>
                    <th>Kode Peminjaman</th>
                    <th>Kode Anggota</th>
                    <th>Nama Anggota</th>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Kembali</th>
                    <th>Tgl Dikembalikan</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th>Denda</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($peminjaman)): ?>
                    <tr>
                        <td colspan="12" class="text-center text-muted">Belum ada data peminjaman.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 0; ?>
                    <?php foreach ($peminjaman as $p): ?>
                        <?php $no++; ?>
                        <tr>
                            <td><?= $no ?></td>
                            <td><?= esc($p['kode_peminjaman']) ?></td>
                            <td><?= esc($p['code_member']) ?></td>
                            <td><?= esc($p['name_member']) ?></td>
                            <td><?= esc($p['code_book']) ?></td>
                            <td><?= esc($p['title_book']) ?></td>
                            <td><?= esc($p['tanggal_pinjam']) ?></td>
                            <td><?= esc($p['batas_kembali']) ?></td>
                            <td><?= esc($p['tanggal_dikembalikan'] ?? '-') ?></td>
                            <td><?= esc($p['durasi_pinjam']) ?> hari</td>
                            <td>
                                <?php if ($p['status'] === 'dipinjam'): ?>
                                    <span class="badge badge-warning">Dipinjam</span>
                                <?php else: ?>
                                    <span class="badge badge-success">Dikembalikan</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($p['status'] === 'dipinjam'): ?>
                                    <span class="text-muted">-</span>
                                <?php elseif ((int)$p['denda'] > 0): ?>
                                    <span class="text-danger font-weight-bold">
                                        Rp <?= number_format((int)$p['denda'], 0, ',', '.') ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-success">Rp 0</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
