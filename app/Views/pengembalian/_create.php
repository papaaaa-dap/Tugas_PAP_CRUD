<form action="<?= base_url('create/pengembalian') ?>" method="post" id="pengembalianForm">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-group">
            <label>Transaksi Peminjaman</label>
            <select name="id_peminjaman" class="form-control" required>
                <option value="">Pilih transaksi peminjaman</option>
                <?php foreach ($peminjaman as $item): ?>
                    <option value="<?= esc($item['id_peminjaman']) ?>" <?= old('id_peminjaman') == $item['id_peminjaman'] ? 'selected' : '' ?> >
                        <?= esc($item['id_peminjaman']) ?> - <?= esc($item['tgl_pinjam']) ?> / <?= esc($item['tgl_harus_kembali']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" class="form-control" value="<?= esc(old('tgl_kembali')) ?>" required>
        </div>
        <div class="form-group">
            <label>Denda</label>
            <input type="number" name="denda" class="form-control" step="0.01" value="<?= esc(old('denda', '0.00')) ?>" required>
        </div>
    </div>
    <div class="card-footer">
        <button type="button" class="btn btn-primary" id="saveButton">Simpan</button>
    </div>
</form>

