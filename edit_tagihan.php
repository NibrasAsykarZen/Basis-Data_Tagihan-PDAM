<?php
include "config.php";
include "header.php";

if (!isset($_GET['id'])) {
    header("Location: tagihan.php");
    exit();
}

$id = (int)$_GET['id'];

// Ambil data tagihan berdasarkan ID
$sql = "SELECT * FROM tbtagihan WHERE idTagihan = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) {
    echo "<p>Data tidak ditemukan.</p>";
    include "footer.php";
    exit();
}

// Proses update
if (isset($_POST['update'])) {
    $idPelanggan = $_POST['idPelanggan'];
    $bulan = $_POST['bulan'];
    $pemakaian = $_POST['pemakaian'];
    $total = $_POST['total'];
    $status = $_POST['status'];

    $sql_update = "UPDATE tbtagihan SET idPelanggan=?, bulan=?, pemakaian=?, total=?, `STATUS`=? WHERE idTagihan=?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("isiisi", $idPelanggan, $bulan, $pemakaian, $total, $status, $id);
    if ($stmt_update->execute()) {
        header("Location: tagihan.php");
        exit();
    } else {
        echo "<p>Gagal update data: " . $conn->error . "</p>";
    }
}
?>

<h2>Edit Tagihan</h2>
<form method="post" action="">
    <div class="form-grid">
        <label>Pelanggan:</label>
        <select name="idPelanggan" required>
            <option value="">-- Pilih Pelanggan --</option>
            <?php
            $pelanggan = $conn->query("SELECT * FROM tbpelanggan ORDER BY nama ASC");
            while ($p = $pelanggan->fetch_assoc()) {
                $selected = ($p['idPelanggan'] == $data['idPelanggan']) ? "selected" : "";
                echo "<option value='{$p['idPelanggan']}' $selected>{$p['nama']}</option>";
            }
            ?>
        </select>

        <label>Bulan:</label>
        <input type="text" name="bulan" value="<?= htmlspecialchars($data['bulan']) ?>" required />

        <label>Pemakaian (m3):</label>
        <input type="number" name="pemakaian" value="<?= htmlspecialchars($data['pemakaian']) ?>" required />

        <label>Total (Rp):</label>
        <input type="number" name="total" value="<?= htmlspecialchars($data['total']) ?>" required />

        <label>Status:</label>
        <select name="status" required>
            <option value="Belum Bayar" <?= $data['status'] == 'Belum Bayar' ? 'selected' : '' ?>>Belum Bayar</option>
            <option value="Sudah Bayar" <?= $data['status'] == 'Sudah Bayar' ? 'selected' : '' ?>>Sudah Bayar</option>
        </select>

        <div class="form-submit">
            <input type="submit" name="update" value="Update Tagihan" />
        </div>
    </div>
</form>

<?php include "footer.php"; ?>
