  <form action="<?= base_url('create/member') ?>" method="post" id="memberForm">
    <?= csrf_field() ?>
    <div class="card-body">
        <div class="form-group">
            <label>Nama Member</label>
            <input type="text" name="name_member" class="form-control" placeholder="Masukkan nama member" required>
        </div>
        <div class="form-group">
            <label>Email Member</label>
            <input type="email" name="email_member" class="form-control" placeholder="Masukkan email member" required>
        </div>
        <div class="form-group">
            <label>Kontak Member</label>
            <input type="text" name="contact_member" class="form-control" placeholder="Masukkan nomor kontak" required>
        </div>
        <div class="form-group">
            <label>Status Member</label>
            <select name="status_member" class="form-control" required>
                <option value="">Pilih status</option>
                <option value="Aktif">Aktif</option>
                <option value="Nonaktif">Nonaktif</option>
            </select>
        </div>
    </div>
    <div class="card-footer">
        <button type="button" class="btn btn-primary" id="saveButton">Simpan</button>
    </div>
</form>