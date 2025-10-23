<?php
include 'config.php';
$id = $_POST['id'];

if ($conn->query("DELETE FROM laporan WHERE id = $id") === TRUE) {
    echo "success";
} else {
    echo "error";
}
$conn->close();
?>

