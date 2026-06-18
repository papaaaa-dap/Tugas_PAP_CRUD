<form action="<?= base_url('update/transaction') ?>" method="post" id="editPeminjamanForm">
    <?= csrf_field() ?>
    <div class="card-body">
        <input type="hidden" name="id_peminjaman" value="<?= esc($detail_peminjaman['id_peminjaman'] ?? $id_peminjaman ?? '') ?>">

        <div class="form-group">
            <label>Nama Member</label>
            <select name="id_member" class="form-control" required>
                <option value="">Pilih member</option>
                <?php foreach($members as $member): ?>
                    <option value="<?= $member['id_member'] ?>" <?= isset($detail_peminjaman['id_member']) && $detail_peminjaman['id_member'] == $member['id_member'] ? 'selected' : '' ?>>
                        <?= $member['name_member'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Judul Buku</label>
            <select name="id_book" class="form-control" required>
                <option value="">Pilih buku</option>
                <?php foreach($books as $book): ?>
                    <option value="<?= $book['id_book'] ?>" <?= isset($detail_peminjaman['id_book']) && $detail_peminjaman['id_book'] == $book['id_book'] ? 'selected' : '' ?>>
                        <?= $book['title_book'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" value="<?= esc($detail_peminjaman['tgl_pinjam'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Tanggal Harus Kembali</label>
            <input type="date" name="tgl_harus_kembali" class="form-control" value="<?= esc($detail_peminjaman['tgl_harus_kembali'] ?? '') ?>" required>
        </div>
    </div>
    <div class="card-footer">
        <button type="button" class="btn btn-primary" id="updateButton">Update</button>
    </div>
</form>