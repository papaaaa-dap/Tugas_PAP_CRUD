
<thead>
 <tr>
      <th width="50">No.</th>
                    <th>Kode</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Tanggal Bergabung</th>
                    <th>Aksi</th>
 </tr>
</thead>
<tbody>
                <?php $no=0; ?>
                <?php foreach($members as $member): ?>
                    <?php $no++; ?>
                    <tr>
                        <td><?php echo $no ?></td>
                        <td><?php echo esc($member['code_member']) ?></td>
                        <td><?php echo esc($member['name_member']) ?></td>
                        <td><?php echo esc($member['email_member'] ?? '-') ?></td>
                        <td><?php echo esc($member['phone_member'] ?? '-') ?></td>
                        <td><?php echo esc($member['address_member'] ?? '-') ?></td>
                        <td><?php echo esc($member['join_date'] ?? '-') ?></td>
                        <td>
                            <a href="<?= base_url('ajax/edit/member/' . $member['id_member']) ?>" class="btn btn-info btn-sm editBtn">Edit</a>
                            <form action="<?= base_url('delete/member/' . $member['id_member']) ?>" method="post" style="display: inline;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm deleteBtn" >Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
</tbody>
