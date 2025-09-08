<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>
    <h1>Edit Produk</h1>
    <form method="post">
        <p>Nama Produk: <input type="text" name="nama" required></p>
        <p>Kategori: <input type="text" name="kategori" required></p>
        <p>Deskripsi: <input type="text" name="deskripsi"></p>
        <button type="submit">Simpan</button>
    </form>
    <a href="<?php echo site_url('produk'); ?>">Kembali</a>
</body>
</html>
