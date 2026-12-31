<?php
include "config.php";
include "header.php";

if (!isset($_GET['id'])) {
    header("Location: pembayaran.php");
    exit();
}

$id = (int)$_GET['id'];

// Ambil data pembayaran berdasarkan ID
$stmt = $conn->prepare("SELECT * FROM tbpembayaran WHERE idBayar = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<p>Data tidak ditemukan.</p>";
    include "footer.php";
    exit();
}

// Update jika form dikirim
if (isset($_POST['update'])) {
    $idTagihan = $_POST['idTagihan'];
    $tglBayar = $_POST['tglBayar'];
    $jumlah = $_POST['jumlah'];
    $metode = $_POST['metode'];

    $stmt = $conn->prepare("UPDATE tbpembayaran SET idTagihan=?, tglBayar=?, jumlah=?, metode=? WHERE idBayar=?");
    $stmt->bind_param("isisi", $idTagihan, $tglBayar, $jumlah, $metode, $id);
    if ($stmt->execute()) {
        header("Location: pembayaran.php");
        exit();
    } else {
        echo "<p>Gagal update: " . $conn->error . "</p>";
    }
}
?>

<main>
<h2>Edit Pembayaran</h2>
<form method="post">
    <div class="form-grid">
        <label>Tagihan:</label>
        <select name="idTagihan" required>
            <option value="">-- Pilih Tagihan --</option>
            <?php
            $tagihan = $conn->query("SELECT tbtagihan.idTagihan, tbpelanggan.nama, tbtagihan.bulan FROM tbtagihan JOIN tbpelanggan ON tbtagihan.idPelanggan = tbpelanggan.idPelanggan ORDER BY idTagihan DESC");
            while ($t = $tagihan->fetch_assoc()) {
                $selected = ($t['idTagihan'] == $data['idTagihan']) ? "selected" : "";
                echo "<option value='{$t['idTagihan']}' $selected>{$t['nama']} - {$t['bulan']}</option>";
            }
            ?>
        </select>

        <label>Tanggal Bayar:</label>
        <input type="date" name="tglBayar" value="<?= htmlspecialchars($data['tglBayar']) ?>" required>

        <label>Jumlah Bayar (Rp):</label>
        <input type="number" name="jumlah" value="<?= htmlspecialchars($data['jumlah']) ?>" required>

        <label>Metode Pembayaran:</label>
        <select name="metode" required>
            <option value="Transfer" <?= $data['metode'] == 'Transfer' ? 'selected' : '' ?>>Transfer</option>
            <option value="Tunai" <?= $data['metode'] == 'Tunai' ? 'selected' : '' ?>>Tunai</option>
        </select>

        <div class="form-submit">
            <input type="submit" name="update" value="Update Pembayaran">
        </div>
    </div>
</form>
</main>

<?php include "footer.php"; ?>
