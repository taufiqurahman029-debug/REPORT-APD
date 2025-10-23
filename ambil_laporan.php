<?php
include 'config.php';

$result = $conn->query("SELECT * FROM laporan ORDER BY dibuat DESC");

$laporan = [];
while ($row = $result->fetch_assoc()) {
    $laporan[] = $row;
}

echo json_encode($laporan);
$conn->close();
?>
