<?php
include "config.php";

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM siswa WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];

    mysqli_query($conn, "UPDATE siswa SET nama='$nama', kelas='$kelas' WHERE id=$id");
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>edit | main</title>
</head>
<body>
    <h2>edit data bang</h2>
    <form action="" method="POST">
        <label for="nama">nama :</label>
        <input type="text" name="nama" value="<?= $row['nama']; ?>" require>
        <br>
        <label for="kelas">kelas :</label>
        <input type="text" name="kelas" value="<?= $row['kelas']; ?>" require>

        <button type="submit">update</button>
        <br>
        <a href="index.php">kembali</a>
    </form>
</body>
</html>