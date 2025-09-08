<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
</head>
<body>
    <h1>Daftar Produk</h1>
    <a href="<?php echo site_url('produk/create'); ?>">Tambah Produk</a>
    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Kategori</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($produk as $p): ?>
        <tr>
            <td><?php echo $p->id; ?></td>
            <td><?php echo $p->nama; ?></td>
            <td><?php echo $p->kategori; ?></td>
            <td><?php echo $p->deskripsi; ?></td>
            <td>
                <a href="<?php echo site_url('produk/edit/'.$p->id); ?>">Edit</a>|
                <a href="<?php echo site_url('produk/delete/'.$p->id); ?>" onclick="return confirm('Yakin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
