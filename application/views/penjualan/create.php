<h2>Transaksi Penjualan</h2>
<form method="post" action="<?= site_url('penjualan/create') ?>">
    <label>Produk ID</label>
    <input type="text" name="produk_id"><br>

    <label>Qty</label>
    <input type="number" id="qty" name="qty"><br>

    <label>Harga</label>
    <input type="number" id="harga" name="harga"><br>

    <label>Total Unit</label>
    <input type="text" id="total_unit" name="total_unit" readonly><br><br>

    <label>Panjang (P)</label>
    <input type="number" id="p" name="p"><br>

    <label>Lebar (L)</label>
    <input type="number" id="l" name="l"><br>

    <label>Tinggi (H)</label>
    <input type="number" id="h" name="h"><br>

    <label>Area</label>
    <input type="text" id="area" name="area" readonly><br><br>

    <button type="submit">Simpan</button>
</form>

<script>
    function hitung() {
        let qty   = parseFloat(document.getElementById("qty").value)   || 0;
        let harga = parseFloat(document.getElementById("harga").value) || 0;
        let p     = parseFloat(document.getElementById("p").value)     || 0;
        let l     = parseFloat(document.getElementById("l").value)     || 0;
        let h     = parseFloat(document.getElementById("h").value)     || 0;

        // perhitungan
        let total_unit = qty * harga;
        let area       = p * l * h;

        // tampilkan hasil
        document.getElementById("total_unit").value = total_unit;
        document.getElementById("area").value       = area;
    }

    // jalankan saat input berubah
    document.querySelectorAll("#qty, #harga, #p, #l, #h").forEach(el => {
        el.addEventListener("input", hitung);
    });
</script>
