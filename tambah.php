<?php include "config.php"; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data</title>
</head>
<body>
    <h2>Tambah Mahasiswa</h2>
    <form method="post">
        NIM: <input type="text" name="nim"><br>
        Nama: <input type="text" name="nama"><br>
        Prodi: <input type="text" name="prodi"><br>
        <input type="submit" name="submit" value="Simpan">
    </form>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];

    mysqli_query($conn, "INSERT INTO mahasiswa (nim, nama, prodi) VALUES ('$nim','$nama','$prodi')");
    header("Location: index.php");
}
?>
