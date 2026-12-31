<?php
include "config.php";
include "header.php";

// Tambah pelanggan
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $noHP = $_POST['noHP'];
    $golongan = $_POST['golongan'];

    $stmt = $conn->prepare("INSERT INTO tbpelanggan (nama, alamat, noHP, golongan) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nama, $alamat, $noHP, $golongan);
    $stmt->execute();
    header("Location: pelanggan.php");
    exit();
}

// Hapus pelanggan
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $conn->query("DELETE FROM tbpelanggan WHERE idPelanggan = $id");
    header("Location: pelanggan.php");
    exit();
}
?>

<h2>Data Pelanggan</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Golongan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $result = $conn->query("SELECT * FROM tbpelanggan ORDER BY idPelanggan DESC");
        while ($row = $result->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['idPelanggan'] ?></td>
            <td><?= htmlspecialchars($row['nama']) ?></td>
            <td><?= htmlspecialchars($row['alamat']) ?></td>
            <td><?= htmlspecialchars($row['noHP']) ?></td>
            <td><?= htmlspecialchars($row['golongan']) ?></td>
            <td>
                <a href="edit_pelanggan.php?id=<?= $row['idPelanggan'] ?>">Edit</a> |
                <a href="pelanggan.php?hapus=<?= $row['idPelanggan'] ?>" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<h3>Tambah Pelanggan</h3>
<form method="post" action="">
    <div class="form-grid">
        <label>Nama:</label>
        <input type="text" name="nama" required>

        <label>Alamat:</label>
        <textarea name="alamat" rows="2" required></textarea>

        <label>No HP:</label>
        <input type="text" name="noHP" required>

        <label>Golongan:</label>
        <input type="text" name="golongan" required>

        <div class="form-submit">
            <input type="submit" name="tambah" value="Tambah Pelanggan">
        </div>
    </div>
</form>

<?php include "footer.php"; ?>
