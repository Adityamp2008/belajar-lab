<?php
include 'config.php';
if ($_SERVER['REQUEST_METHOD'] == "POST"){
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    $query = mysqli_query($conn,
    "INSERT INTO siswa (nama, kelas) VALUES('$nama','$kelas')");
    if ($query) {
        $_SESSION['succes'] = "Data Berhasil Ditambah";
        header("Location :index.php");
    }else{
        $_SESSION['error'] = "Data Gagal Ditambah";
    };
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>yuni love kadal</title>
</head>
<body>
    <h2 style="text-align: center;">tambah data</h2>

    <form method="POST">
        <?php 
        if ($_SESSION['succes']) {
            echo $_SESSION['succes'];
        }
        ?>
        <label for="nama">NAMA :</label>
        <input type="text" name="nama" id="nama" require>
        <br><br>
        <label for="kelas">KELAS :</label>
        <input type="text" name="kelas" id="kelas" require>
            <br><br>
        <button type="submit" style="background-color: blue;">
            <a href="index.php" style="color: black;">Kirim</a>
        </button>
    </form>
</body>
</html>