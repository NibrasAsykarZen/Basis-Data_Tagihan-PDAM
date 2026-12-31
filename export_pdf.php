<?php
// File: TAGIHAN_PDAM/export_pdf.php

// -----------------------------------------------------------
// 1. Sertakan (Include) Library FPDF
require('fpdf.php'); // Pastikan fpdf.php dan folder font ada di direktori yang sama

// -----------------------------------------------------------
// 2. Sertakan File Konfigurasi Database Anda
include 'config.php'; // Asumsi file ini berisi $conn untuk koneksi MySQLi

// -----------------------------------------------------------
// 3. Ambil Semua Data Tagihan yang Statusnya 'Sudah Bayar' dari Database
$data_laporan = []; // Variabel untuk menyimpan data yang akan ditampilkan di PDF

// Query SQL yang disesuaikan dengan nama tabel dan kolom Anda:
// tbpelanggan, tbtagihan, tbpembayaran
// idPelanggan, nama, alamat, noHp, golongan
// idTagihan, bulan, pemakaian, total, status
// idBayar, tglBayar, jumlah, metode
$sql_laporan = "
    SELECT
        t.idTagihan, t.bulan, t.pemakaian, t.total, t.status,
        p.idBayar, p.tglBayar, p.jumlah AS jumlah_bayar_aktual, p.metode,
        pl.idPelanggan, pl.nama, pl.alamat, pl.noHp, pl.golongan
    FROM
        tbtagihan t
    JOIN
        tbpelanggan pl ON t.idPelanggan = pl.idPelanggan
    LEFT JOIN -- Gunakan LEFT JOIN karena tidak semua tagihan pasti ada entri di tbpembayaran (misal: belum dibayar)
        tbpembayaran p ON t.idTagihan = p.idTagihan
    WHERE
        t.status = 'Sudah Bayar' -- Hanya tagihan dengan status 'Sudah Bayar'
    ORDER BY
        t.bulan DESC, pl.nama ASC
";

$result_laporan = mysqli_query($conn, $sql_laporan);

// Periksa apakah query berhasil
if ($result_laporan) {
    if (mysqli_num_rows($result_laporan) > 0) {
        // Ambil semua baris data ke dalam array
        while ($row = mysqli_fetch_assoc($result_laporan)) {
            $data_laporan[] = $row;
        }
    } else {
        // Jika tidak ada data yang 'Sudah Bayar'
        $pdf = new FPDF();
        $pdf->AddPage();
        $pdf->SetFont('Arial','B',16);
        $pdf->Cell(0,10,'Tidak Ada Data Tagihan "Sudah Bayar" untuk Laporan',0,1,'C');
        $pdf->Output('I', 'laporan_kosong.pdf');
        exit();
    }
} else {
    // Jika ada error pada query database
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',16);
    $pdf->Cell(0,10,'Error Database: ' . mysqli_error($conn),0,1,'C');
    $pdf->Output('I', 'error_db.pdf');
    exit();
}

// Tutup koneksi database setelah selesai mengambil data
mysqli_close($conn);

// -----------------------------------------------------------
// 4. Buat Objek FPDF dan Isi Konten Laporan PDF
$pdf = new FPDF();
$pdf->AddPage('L'); // Menggunakan orientasi Landscape ('L') agar tabel lebar bisa muat
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Laporan Tagihan PDAM (Status Sudah Bayar)',0,1,'C');
$pdf->Ln(10); // Spasi

// Informasi Umum Laporan
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,7,'Dicetak pada: ' . date('d F Y H:i:s') . ' WIB',0,1,'R'); // Tanggal cetak di kanan
$pdf->Ln(5);

// Header Tabel Laporan
$pdf->SetFillColor(200,220,255); // Warna latar belakang header tabel
$pdf->SetFont('Arial','B',8); // Font lebih kecil agar muat banyak kolom
$pdf->Cell(10,8,'ID Tagihan',1,0,'C',true);
$pdf->Cell(20,8,'ID Pelanggan',1,0,'C',true);
$pdf->Cell(40,8,'Nama Pelanggan',1,0,'C',true);
$pdf->Cell(40,8,'Alamat',1,0,'C',true);
$pdf->Cell(25,8,'No. HP',1,0,'C',true);
$pdf->Cell(20,8,'Bulan',1,0,'C',true);
$pdf->Cell(20,8,'Pemakaian',1,0,'C',true);
$pdf->Cell(25,8,'Total Tagihan',1,0,'C',true);
$pdf->Cell(25,8,'Tgl. Bayar',1,0,'C',true);
$pdf->Cell(20,8,'Jumlah Bayar',1,0,'C',true);
$pdf->Cell(20,8,'Metode',1,1,'C',true); // Cell terakhir dengan pindah baris (true)

// Isi Tabel Laporan
$pdf->SetFont('Arial','',8);
foreach ($data_laporan as $row) {
    $pdf->Cell(10,6,$row['idTagihan'],1,0,'C');
    $pdf->Cell(20,6,$row['idPelanggan'],1,0,'C'); // Menggunakan idPelanggan sebagai ID Pelanggan
    $pdf->Cell(40,6,$row['nama'],1,0);
    $pdf->Cell(40,6,$row['alamat'],1,0);
    $pdf->Cell(25,6,$row['noHp'],1,0,'C');
    $pdf->Cell(20,6,$row['bulan'],1,0,'C');
    $pdf->Cell(20,6,$row['pemakaian'] . ' m3',1,0,'R'); // Menambahkan 'm3'
    $pdf->Cell(25,6,'Rp ' . number_format($row['total'], 0, ',', '.'),1,0,'R');
    // Cek jika tglBayar tidak null sebelum memformat tanggal
    $tgl_bayar_formatted = $row['tglBayar'] ? date('d-m-Y', strtotime($row['tglBayar'])) : '-';
    $pdf->Cell(25,6,$tgl_bayar_formatted,1,0,'C');
    // Cek jika jumlah_bayar_aktual tidak null sebelum memformat
    $jumlah_bayar_formatted = $row['jumlah_bayar_aktual'] ? 'Rp ' . number_format($row['jumlah_bayar_aktual'], 0, ',', '.') : '-';
    $pdf->Cell(20,6,$jumlah_bayar_formatted,1,0,'R');
    $pdf->Cell(20,6,($row['metode'] ? $row['metode'] : '-'),1,1); // Tampilkan metode atau '-' jika null
}

$pdf->Ln(10);
$pdf->SetFont('Arial','I',8);
$pdf->Cell(0,5,'Laporan ini hanya mencakup tagihan dengan status "Sudah Bayar".',0,1,'C');
$pdf->Cell(0,5,'Dibuat oleh Sistem PDAM NIBRAS.',0,1,'C');


// -----------------------------------------------------------
// 5. Output PDF ke Browser
$nama_file_pdf = 'Laporan_Tagihan_Sudah_Bayar_PDAM_' . date('Ymd_His') . '.pdf';
$pdf->Output('I', $nama_file_pdf);

?>