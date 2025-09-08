<h2>Data Penjualan</h2>
<a href="<?= site_url('penjualan/create') ?>">Tambah Penjualan</a><br><br>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Kategori Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Total Unit</th>
            <th>Area</th>
        </tr>
    </thead>
    <tbody>
        <?php if(!empty($penjualan)): ?>
            <?php foreach($penjualan as $row): ?>
                <tr>
                    <td><?= $row->id ?></td>
                    <td><?= $row->nama_produk ?></td>
                    <td><?= $row->kategori_produk ?></td>
                    <td><?= $row->qty ?></td>
                    <td><?= number_format($row->harga, 0, ',', '.') ?></td>
                    <td><?= $row->total_unit ?></td>
                    <td><?= $row->area ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="8">Belum ada data</td></tr>
        <?php endif; ?>
    </tbody>
</table>
