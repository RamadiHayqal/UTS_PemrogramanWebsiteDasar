<?php
include 'koneksi.php';

$id = "";
$nim = "";
$nama = "";
$jurusan = "";
$foto = "";

if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id='$id'");
    $data = mysqli_fetch_assoc($query);

    $nim = $data['nim'];
    $nama = $data['nama_lengkap'];
    $jurusan = $data['jurusan'];
    $foto = $data['foto'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2><?= $id ? 'Edit' : 'Tambah' ?> Data Mahasiswa</h2>

<form action="simpan.php" method="POST" enctype="multipart/form-data" onsubmit="return validasi()">

    <input type="hidden" name="id" value="<?= $id ?>">
    <input type="hidden" name="foto_lama" value="<?= $foto ?>">

    <p>NIM</p>
    <input type="text" name="nim" id="nim" value="<?= $nim ?>" style="width:100%; padding:10px;">

    <p>Nama Lengkap</p>
    <input type="text" name="nama" id="nama" value="<?= $nama ?>" style="width:100%; padding:10px;">

    <p>Jurusan</p>
    <input type="text" name="jurusan" id="jurusan" value="<?= $jurusan ?>" style="width:100%; padding:10px;">

    <p>Foto</p>
    <input type="file" name="foto" id="foto">

    <br><br>

    <button type="submit" class="tambah">Simpan</button>

</form>

</div>

<script>
function validasi(){

    let nim = document.getElementById('nim').value;
    let nama = document.getElementById('nama').value;
    let jurusan = document.getElementById('jurusan').value;
    let foto = document.getElementById('foto').files[0];

    if(nim == "" || nama == "" || jurusan == ""){
        alert("Semua field wajib diisi!");
        return false;
    }

    if(foto){
        let ext = foto.name.split('.').pop().toLowerCase();

        if(ext != 'jpg' && ext != 'jpeg' && ext != 'png'){
            alert("File harus jpg, jpeg, atau png");
            return false;
        }

        if(foto.size > 2 * 1024 * 1024){
            alert("Ukuran file maksimal 2MB");
            return false;
        }
    }

    return true;
}
</script>

</body>
</html>