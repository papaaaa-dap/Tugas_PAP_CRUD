  <form action="<?= base_url('create/transaction') ?>" method="post" id="peminjamanForm">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-group">
            <label>Nama Member</label>
            <select name="id_member" class="form-control" required>
                <option value="">Pilih member</option>
                <?php foreach($members as $member): ?>
                    <option value="<?= $member['id_member'] ?>"><?= $member['name_member'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Judul Buku</label>
            <select name="id_book" class="form-control" required>
                <option value="">Pilih buku</option>
                <?php foreach($books as $book): ?>
                    <option value="<?= $book['id_book'] ?>"><?= $book['title_book'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Tanggal Pinjam</label>
            <input type="date" name="tgl_pinjam" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Tanggal Harus Kembali</label>
            <input type="date" name="tgl_harus_kembali" class="form-control" required>
        </div>
    </div>
    <div class="card-footer">
        <button type="button" class="btn btn-primary" id="saveButton">Simpan</button>
    </div>
</form>