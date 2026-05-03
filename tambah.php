<?php include 'koneksi.php'; ?>

<form method="POST" enctype="multipart/form-data">
    Nama: <input type="text" name="nama"><br>
    Harga: <input type="number" name="harga"><br>
    Stok: <input type="number" name="stok"><br>
    Deskripsi: <textarea name="deskripsi"></textarea><br>
    Gambar: <input type="file" name="gambar"><br>
    <button type="submit" name="submit">Simpan</button>
</form>

<?php
if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $deskripsi = $_POST['deskripsi'];

    $gambar = $_FILES['gambar']['name'];
    move_uploaded_file($_FILES['gambar']['tmp_name'], "img/".$gambar);

    mysqli_query($conn, "INSERT INTO produk (nama, harga, stok, deskripsi, gambar) 
    VALUES ('$nama', '$harga', '$stok', '$deskripsi', '$gambar')");

    header("Location: index.php");
}
?>