<?php
include "config.php";
include "header.php";

if (!isset($_GET['id'])) {
    echo "<p>ID tidak ditemukan.</p>";
    include "footer.php";
    exit();
}

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM tbpelanggan WHERE idPelanggan = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<p>Data pelanggan tidak ditemukan.</p>";
    include "footer.php";
    exit();
}

// Proses update data
if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $noHP = $_POST['noHP'];
    $golongan = $_POST['golongan'];

    $stmt = $conn->prepare("UPDATE tbpelanggan SET nama=?, alamat=?, noHP=?, golongan=? WHERE idPelanggan=?");
    $stmt->bind_param("ssssi", $nama, $alamat, $noHP, $golongan, $id);
    $stmt->execute();

    header("Location: pelanggan.php");
    exit();
}
?>

<h2>Edit Data Pelanggan</h2>
<form method="post" action="">
    <div class="form-grid">
        <label>Nama:</label>
        <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required />

        <label>Alamat:</label>
        <textarea name="alamat" required><?= htmlspecialchars($data['alamat']) ?></textarea>

        <label>No HP:</label>
        <input type="text" name="noHP" value="<?= htmlspecialchars($data['noHP']) ?>" required />

        <label>Golongan:</label>
        <input type="text" name="golongan" value="<?= htmlspecialchars($data['golongan']) ?>" required />

        <div class="form-submit">
            <input type="submit" name="update" value="Update Pelanggan" />
        </div>
    </div>
</form>

<?php include "footer.php"; ?>

