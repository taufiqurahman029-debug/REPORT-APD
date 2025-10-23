<?php
include 'config.php';

if ($conn->query("DELETE FROM laporan") === TRUE) {
    echo "success";
} else {
    echo "error";
}
$conn->close();
?>
