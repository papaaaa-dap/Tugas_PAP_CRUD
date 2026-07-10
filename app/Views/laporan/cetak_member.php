<?php /** @var string $title */ ?>
<?php /** @var array $members */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; background: #fff; margin: 18px; }
        h2 { text-align: center; margin-bottom: 10px; font-size: 18px; }
        .sub { text-align: center; margin-bottom: 12px; color: #555; font-size: 11px; }
        table { width: 100%; border-collapse: collapse; font-size: 11px; }
        th, td { border: 1px solid #444; padding: 6px; vertical-align: top; }
        th { background: #f2f2f2; text-align: left; }
        .btn-wrap { text-align: center; margin-bottom: 12px; }
        .btn-wrap button { padding: 8px 16px; border: none; border-radius: 4px; color: #fff; background: #dc3545; cursor: pointer; }
        .btn-wrap button:hover { opacity: 0.88; }
        @media print {
            body { margin: 0; }
            .btn-wrap { display: none; }
        }
    </style>
</head>
<body>
    <div class="btn-wrap">
        <button onclick="window.print()">📄 Cetak / Simpan PDF</button>
        <button onclick="window.close()" style="background:#6c757d; margin-left:6px;">✖ Tutup</button>
    </div>
   <h2><?= esc($title) ?></h2>
    <div class="sub">Dicetak: <?= date('d F Y, H:i') ?> WIB &mdash; Total: <?= count($members) ?> member</div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Kode</th>
                <th>Nama Member</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Tgl Bergabung</th>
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
                <td><?= esc($member['join_date'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        window.onload = function () { window.print(); };
    </script>
</body>
</html>