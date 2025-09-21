<?php include "config.php"; ?>
<?php
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE id=$id");
$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>
</head>
<body>
    <h2>Edit Mahasiswa</h2>
    <form method="post">
        NIM: <input type="text" name="nim" value="<?= $data['nim']; ?>"><br>
        Nama: <input type="text" name="nama" value="<?= $data['nama']; ?>"><br>
        Prodi: <input type="text" name="prodi" value="<?= $data['prodi']; ?>"><br>
        <input type="submit" name="submit" value="Update">
    </form>
</body>
</html>

<?php
if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $prodi = $_POST['prodi'];

    mysqli_query($conn, "UPDATE mahasiswa SET nim='$nim', nama='$nama', prodi='$prodi' WHERE id=$id");
    header("Location: index.php");
}
?>
