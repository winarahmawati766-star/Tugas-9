
<?php
require_once 'Product.php';

$product = new Product();
$productKedua = new Product();

$productKedua->catatAktivitas("Aktivitas khusus objek kedua");

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_POST['aksi'] === 'tambah') {
        $berhasil = $product->create(
            $_POST['nama'],
            $_POST['ukuran'],
            $_POST['harga'],
            $_POST['stok'],
            $_POST['deskripsi']
        );

        $pesan = $berhasil ? "Produk berhasil ditambahkan!" : "Produk gagal ditambahkan!";
    }

    if ($_POST['aksi'] === 'ubah') {
        $berhasil = $product->update(
            $_POST['id'],
            $_POST['nama'],
            $_POST['ukuran'],
            $_POST['harga'],
            $_POST['stok'],
            $_POST['deskripsi']
        );

        $pesan = $berhasil ? "Produk berhasil diubah!" : "Produk gagal diubah!";
    }
}

if (isset($_GET['hapus'])) {
    $berhasil = $product->delete($_GET['hapus']);
    $pesan = $berhasil ? "Produk berhasil dihapus!" : "Produk gagal dihapus!";
}

$editData = null;

if (isset($_GET['edit'])) {
    $editData = $product->find($_GET['edit']);
}

$dataBaju = $product->getAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WINA WEAR</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <header>
        <h1>WINA WEAR</h1>
        <p>Aplikasi Pengelolaan Data Baju</p>
    </header>

    <?php if ($pesan !== ""): ?>
        <div class="pesan">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2><?= $editData ? "Edit Produk" : "Tambah Produk" ?></h2>

        <form method="POST">
            <input type="hidden" name="aksi" value="<?= $editData ? 'ubah' : 'tambah' ?>">

            <?php if ($editData): ?>
                <input type="hidden" name="id" value="<?= $editData['id'] ?>">
            <?php endif; ?>

            <label>Nama Baju</label>
            <input type="text" name="nama" required
                value="<?= htmlspecialchars($editData['nama'] ?? '') ?>">

            <label>Ukuran</label>
            <select name="ukuran" required>
                <?php
                $ukuranTerpilih = $editData['ukuran'] ?? '';
                foreach (['S', 'M', 'L', 'XL', 'XXL'] as $ukuran):
                ?>
                    <option value="<?= $ukuran ?>"
                        <?= $ukuranTerpilih === $ukuran ? 'selected' : '' ?>>
                        <?= $ukuran ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Harga</label>
            <input type="number" name="harga" required
                value="<?= htmlspecialchars((string)($editData['harga'] ?? '')) ?>">

            <label>Stok</label>
            <input type="number" name="stok" required
                value="<?= htmlspecialchars((string)($editData['stok'] ?? '')) ?>">

            <label>Deskripsi</label>
            <textarea name="deskripsi"><?= htmlspecialchars($editData['deskripsi'] ?? '') ?></textarea>

            <button type="submit">
                <?= $editData ? "Simpan Perubahan" : "Tambah Produk" ?>
            </button>

            <?php if ($editData): ?>
                <a href="index.php" class="batal">Batal</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="card">
        <h2>Daftar Produk</h2>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Ukuran</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php if ($dataBaju && $dataBaju->num_rows > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($baju = $dataBaju->fetch_assoc()): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($baju['nama']) ?></td>
                            <td><?= htmlspecialchars($baju['ukuran']) ?></td>
                            <td>Rp<?= number_format($baju['harga'], 0, ',', '.') ?></td>
                            <td><?= $baju['stok'] ?></td>
                            <td><?= htmlspecialchars($baju['deskripsi']) ?></td>
                            <td>
                                <a href="index.php?edit=<?= $baju['id'] ?>" class="edit">Edit</a>
                                <a href="index.php?hapus=<?= $baju['id'] ?>"
                                   class="hapus"
                                   onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    Hapus
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">Belum ada data produk.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card">
        <h2>Riwayat Aktivitas Objek Pertama</h2>
        <?php $product->tampilkanRiwayatAktivitas(); ?>
    </div>

    <div class="card">
        <h2>Riwayat Aktivitas Objek Kedua</h2>
        <?php $productKedua->tampilkanRiwayatAktivitas(); ?>
    </div>

</div>

</body>
</html>
