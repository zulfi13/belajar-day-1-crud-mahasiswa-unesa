<?php include "config.php"; 
// Tentukan jumlah data per halaman
$limit = 10;

// Hitung total data
$result_count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM mahasiswa");
$row_count = mysqli_fetch_assoc($result_count);
$total_data = $row_count['total'];

// Hitung total halaman
$total_pages = ceil($total_data / $limit);

// Cek halaman aktif
$page = (isset($_GET['page'])) ? $_GET['page'] : 1;
if($page < 1) $page = 1;
if($page > $total_pages) $page = $total_pages;

// Tentukan offset
$offset = ($page - 1) * $limit;

// Query ambil data sesuai halaman
$query = "SELECT * FROM mahasiswa LIMIT $offset, $limit";
$result = mysqli_query($conn, $query);

// Search keyword
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Hitung total data (untuk pagination)
if($search != ''){
    $result_count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM mahasiswa 
                                         WHERE nim LIKE '%$search%' OR nama LIKE '%$search%'");
} else {
    $result_count = mysqli_query($conn, "SELECT COUNT(*) AS total FROM mahasiswa");
}

$row_count = mysqli_fetch_assoc($result_count);
$total_data = $row_count['total'];
$total_pages = ceil($total_data / $limit);

// Query ambil data sesuai halaman
if($search != ''){
    $query = "SELECT * FROM mahasiswa 
              WHERE nim LIKE '%$search%' OR nama LIKE '%$search%' 
              LIMIT $offset, $limit";
} else {
    $query = "SELECT * FROM mahasiswa LIMIT $offset, $limit";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>CRUD Mahasiswa Unesa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2>Data Mahasiswa Unesa</h2>
    <a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Data</a>
    <br> 
    <br>
    <form method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari nama atau NIM..." value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
        <button class="btn btn-primary" type="submit">Search</button>
    </div>
    </form>
        <br>
        <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
           while ($row = mysqli_fetch_assoc($result)) : ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= $row['nim']; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['prodi']; ?></td>
                    <td>
                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- Pagination -->
    <nav>
  <ul class="pagination justify-content-center">
    <!-- Tombol Previous -->
    <li class="page-item <?php if($page <= 1){ echo 'disabled'; } ?>">
      <a class="page-link" href="?page=<?php echo $page-1; ?>">Previous</a>
    </li>

    <!-- Halaman 1 selalu tampil -->
    <li class="page-item <?php if($page == 1){ echo 'active'; } ?>">
      <a class="page-link" href="?page=1">1</a>
    </li>

    <!-- Titik-titik di awal -->
    <?php if($page > 3): ?>
      <li class="page-item disabled"><span class="page-link">...</span></li>
    <?php endif; ?>

    <!-- Nomor Halaman di sekitar halaman aktif -->
    <?php for($i = max(2, $page-1); $i <= min($total_pages-1, $page+1); $i++): ?>
      <li class="page-item <?php if($page == $i){ echo 'active'; } ?>">
        <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
      </li>
    <?php endfor; ?>

    <!-- Titik-titik di akhir -->
    <?php if($page < $total_pages-2): ?>
      <li class="page-item disabled"><span class="page-link">...</span></li>
    <?php endif; ?>

    <!-- Halaman terakhir selalu tampil (jika > 1) -->
    <?php if($total_pages > 1): ?>
      <li class="page-item <?php if($page == $total_pages){ echo 'active'; } ?>">
        <a class="page-link" href="?page=<?php echo $total_pages; ?>"><?php echo $total_pages; ?></a>
      </li>
    <?php endif; ?>

    <!-- Tombol Next -->
    <li class="page-item <?php if($page >= $total_pages){ echo 'disabled'; } ?>">
      <a class="page-link" href="?page=<?php echo $page+1; ?>">Next</a>
    </li>
  </ul>
</nav>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>