<form action="<?= base_url('update/member') ?>" method="post" id="editMemberForm">
    <?= csrf_field() ?>
    <div class="card-body">
        <input type="hidden" name="id_member" value="<?= esc($detail_member['id_member'] ?? $id_member ?? '') ?>">

        <div class="form-group">
            <label>Nama Member</label>
            <input type="text" name="name_member" class="form-control" placeholder="Masukkan nama member" value="<?= esc($detail_member['name_member'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Email Member</label>
            <input type="email" name="email_member" class="form-control" placeholder="Masukkan email member" value="<?= esc($detail_member['email_member'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Kontak Member</label>
            <input type="text" name="contact_member" class="form-control" placeholder="Masukkan nomor kontak" value="<?= esc($detail_member['contact_member'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label>Status Member</label>
            <select name="status_member" class="form-control" required>
                <option value="">Pilih status</option>
                <option value="Aktif" <?= isset($detail_member['status_member']) && $detail_member['status_member'] === 'Aktif' ? 'selected' : '' ?>>Aktif</option>
                <option value="Nonaktif" <?= isset($detail_member['status_member']) && $detail_member['status_member'] === 'Nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
    </div>
    <div class="card-footer">
        <button type="button" class="btn btn-primary" id="updateButton">Update</button>
    </div>
</form>