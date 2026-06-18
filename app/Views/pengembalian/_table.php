
<thead>
 <tr>
      <th width="50">No.</th>
      <th>ID Pengembalian</th>
      <th>ID Peminjaman</th>
      <th>Nama Member</th>
      <th>Judul Buku</th>
      <th>Tanggal Kembali</th>
      <th>Denda</th>
      <th>Aksi</th>
    </tr>
</thead>
<tbody>
                <?php $no = 0; ?>
                <?php foreach ($pengembalian as $item): ?>
                    <?php $no++; ?>
                    <tr>
                        <td><?= esc($no) ?></td>
                        <td><?= esc($item['id_pengembalian']) ?></td>
                        <td><?= esc($item['id_peminjaman']) ?></td>
                        <td><?= esc($item['member_data']['name_member'] ?? 'N/A') ?></td>
                        <td><?= esc($item['book_data']['title_book'] ?? 'N/A') ?></td>
                        <td><?= esc($item['tgl_kembali']) ?></td>
                        <td><?= esc($item['denda']) ?></td>
                        <td>
                            <a href="<?= base_url('ajax/edit/pengembalian/' . esc($item['id_pengembalian'])) ?>" class="btn btn-info btn-sm editBtn">Edit</a>
                            <form action="<?= base_url('delete/pengembalian/' . esc($item['id_pengembalian'])) ?>" method="post" class="d-inline">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm deleteBtn">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
</tbody>
