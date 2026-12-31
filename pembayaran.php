<?php
include "config.php";
include "header.php";

// Tambah pembayaran
if (isset($_POST['tambah'])) {
    $idTagihan = $_POST['idTagihan'];
    $tglBayar = $_POST['tglBayar'];
    $jumlah = $_POST['jumlah'];
    $metode = $_POST['metode'];

    $stmt = $conn->prepare("INSERT INTO tbpembayaran (idTagihan, tglBayar, jumlah, metode) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isis", $idTagihan, $tglBayar, $jumlah, $metode);
    $stmt->execute();
    header("Location: pembayaran.php");
    exit();
}

// Hapus pembayaran
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM tbpembayaran WHERE idBayar = $id");
    header("Location: pembayaran.php");
    exit();
}
?>

<h2>Data Pembayaran</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>Bulan</th>
            <th>Tanggal Bayar</th>
            <th>Jumlah</th>
            <th>Metode</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT tbpembayaran.*, tbtagihan.bulan, tbpelanggan.nama 
                FROM tbpembayaran
                JOIN tbtagihan ON tbpembayaran.idTagihan = tbtagihan.idTagihan
                JOIN tbpelanggan ON tbtagihan.idPelanggan = tbpelanggan.idPelanggan
                ORDER BY idBayar DESC";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['idBayar'] ?></td>
            <td><?= $row['nama'] ?></td>
            <td><?= $row['bulan'] ?></td>
            <td><?= $row['tglBayar'] ?></td>
            <td>Rp <?= number_format($row['jumlah']) ?></td>
            <td><?= $row['metode'] ?></td>
            <td>
                <a href="edit_pembayaran.php?id=<?= $row['idBayar'] ?>">Edit</a> |
                <a href="pembayaran.php?hapus=<?= $row['idBayar'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<h3>Tambah Pembayaran</h3>
<form method="post" action="">
    <div class="form-grid">
        <label for="idTagihan">Tagihan:</label>
        <select name="idTagihan" required>
            <option value="">-- Pilih Tagihan --</option>
            <?php
            $tagihan = $conn->query("SELECT tbtagihan.*, tbpelanggan.nama FROM tbtagihan JOIN tbpelanggan ON tbtagihan.idPelanggan = tbpelanggan.idPelanggan ORDER BY tbtagihan.idTagihan DESC");
            while ($t = $tagihan->fetch_assoc()) {
                echo "<option value='{$t['idTagihan']}'>[{$t['idTagihan']}] {$t['nama']} - {$t['bulan']}</option>";
            }
            ?>
        </select>

        <label for="tglBayar">Tanggal Bayar:</label>
        <input type="date" name="tglBayar" required>

        <label for="jumlah">Jumlah (Rp):</label>
        <input type="number" name="jumlah" required>

        <label for="metode">Metode:</label>
        <input type="text" name="metode" required>

        <div class="form-submit">
            <input type="submit" name="tambah" value="Tambah Pembayaran">
        </div>
    </div>
</form>

<?php include "footer.php"; ?>
