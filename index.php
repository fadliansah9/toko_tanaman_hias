<?php include 'koneksi.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Toko Tanaman Hias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <h2 class="text-center">🌿 Toko Tanaman Hias</h2>
    <a href="tambah.php" class="btn btn-success mb-3">+ Tambah Produk</a>

    <div class="row">
        <?php
        $query = "SELECT * FROM produk";
        $result = mysqli_query($conn, $query);

        while ($row = mysqli_fetch_assoc($result)) {
        ?>
            <div class="col-md-4">
                <div class="card mb-3">
                    <img src="img/<?php echo $row['gambar']; ?>" class="card-img-top">
                    <div class="card-body">
                        <h5><?php echo $row['nama']; ?></h5>
                        <p>Rp <?php echo $row['harga']; ?></p>
                        <p>Stok: <?php echo $row['stok']; ?></p>

                        <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                        <a href="hapus.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Hapus</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>