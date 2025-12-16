<?php
$conn = new mysqli("localhost", "root", "", "mytracker_db");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$nama = $_POST['nama'];
$mulai = $_POST['mulai'];
$selesai = $_POST['selesai'];
$aliran = $_POST['aliran'];
$gejala = $_POST['gejala'];
$mood = $_POST['mood'];

$sql = "INSERT INTO pengguna (nama, mulai, selesai, aliran, gejala, mood) VALUES 
        ('$nama', '$mulai', '$selesai', '$aliran', '$gejala', '$mood')";

if ($conn->query($sql) === TRUE) {
    echo "Data berhasil disimpan!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
