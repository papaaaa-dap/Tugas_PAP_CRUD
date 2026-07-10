<form action="<?= base_url('update/member') ?>" method="post" id="editMemberForm">
        <?= csrf_field() ?>
         <div class="card-body">

            <input type="hidden" name="id" value="<?php echo $id;?>">
            <div class="form-group">
                <label>Kode Member</label>
                <input type="text" name="kode" class="form-control" placeholder="Contoh: MBR-001" value="<?php echo esc($detail_member['code_member']);?>">
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" value="<?php echo esc($detail_member['name_member']);?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" placeholder="Masukkan alamat email" value="<?php echo esc($detail_member['email_member']);?>">
            </div>
            <div class="form-group">
                <label>No. Telepon</label>
                <input type="text" name="telepon" class="form-control" placeholder="Contoh: 08123456789" value="<?php echo esc($detail_member['phone_member']);?>">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" rows="3"><?php echo esc($detail_member['address_member']);?></textarea>
            </div>
            <div class="form-group">
                <label>Tanggal Bergabung</label>
                <input type="date" name="tanggal_bergabung" class="form-control" value="<?php echo esc($detail_member['join_date']);?>">
            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary" id="updateButton">Update</button>
            </div>
         </div>
    </form>
