<?php
include 'config.php';

$nama = $_POST['nama'];
$bagian = $_POST['bagian'];
$tanggal = $_POST['tanggal'];
$jenis = $_POST['jenis'];
$deskripsi = $_POST['deskripsi'];

// Simpan foto jika ada
$fotoPath = "";
if (!empty($_FILES['foto']['name'])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir);
    $fotoPath = $targetDir . basename($_FILES["foto"]["name"]);
    move_uploaded_file($_FILES["foto"]["tmp_name"], $fotoPath);
}

$sql = "INSERT INTO laporan (nama, bagian, tanggal, jenis, deskripsi, foto) 
        VALUES ('$nama', '$bagian', '$tanggal', '$jenis', '$deskripsi', '$fotoPath')";

if ($conn->query($sql) === TRUE) {
    echo "success";
} else {
    echo "error: " . $conn->error;
}

$conn->close();
?>
