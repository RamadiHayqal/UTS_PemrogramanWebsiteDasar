<?php
$conn = mysqli_connect("localhost", "root", "", "crud_mahasiswa");

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>