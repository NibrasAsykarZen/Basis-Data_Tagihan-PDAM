<?php
include "config.php";
include "header.php";

// Proses tambah data
if (isset($_POST['tambah'])) {
    $idPelanggan = $_POST['idPelanggan'];
    $bulan = $_POST['bulan'];
    $pemakaian = $_POST['pemakaian'];
    $total = $_POST['total'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("INSERT INTO tbtagihan (idPelanggan, bulan, pemakaian, total, `STATUS`) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("isiss", $idPelanggan, $bulan, $pemakaian, $total, $status);
    $stmt->execute();
    header("Location: tagihan.php");
    exit();
}

// Proses hapus data
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM tbtagihan WHERE idTagihan = $id");
    header("Location: tagihan.php");
    exit();
}
?>

<h2>Data Tagihan</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama Pelanggan</th>
            <th>Bulan</th>
            <th>Pemakaian</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sql = "SELECT tbtagihan.*, tbpelanggan.nama FROM tbtagihan JOIN tbpelanggan ON tbtagihan.idPelanggan = tbpelanggan.idPelanggan ORDER BY idTagihan DESC";
        $result = $conn->query($sql);
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['idTagihan'] ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['bulan']) ?></td>
            <td><?= htmlspecialchars($row['pemakaian']) ?> m³</td>
            <td>Rp <?= number_format($row['total']) ?></td>
            <td><?= $row['status'] ?></td>
            <td>
                <a href="edit_tagihan.php?id=<?= $row['idTagihan'] ?>">Edit</a> |
                <a href="tagihan.php?hapus=<?= $row['idTagihan'] ?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<h3>Tambah Tagihan</h3>
<form method="post" action="">
    <div class="form-grid">
        <label for="idPelanggan">Pelanggan:</label>
        <select name="idPelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php
            $pelanggan = $conn->query("SELECT * FROM tbpelanggan ORDER BY nama ASC");
            while ($p = $pelanggan->fetch_assoc()) {
                echo "<option value='{$p['idPelanggan']}'>{$p['nama']}</option>";
            }
            ?>
        </select>

        <label>Bulan:</label>
        <input type="text" name="bulan" placeholder="Misal: Juni 2025" required>

        <label>Pemakaian (m³):</label>
        <input type="number" name="pemakaian" required>

        <label>Total (Rp):</label>
        <input type="number" name="total" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="Belum Bayar">Belum Bayar</option>
            <option value="Sudah Bayar">Sudah Bayar</option>
        </select>

        <div class="form-submit">
            <input type="submit" name="tambah" value="Tambah Tagihan">
        </div>
    </div>
</form>

<?php include "footer.php"; ?>
