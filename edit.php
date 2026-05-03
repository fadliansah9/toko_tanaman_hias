<?php
include 'koneksi.php';
$id = $_GET['id'];

$data = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id");
$row = mysqli_fetch_assoc($data);
?>

<form method="POST">
    Nama: <input type="text" name="nama" value="<?php echo $row['nama']; ?>"><br>
    Harga: <input type="number" name="harga" value="<?php echo $row['harga']; ?>"><br>
    Stok: <input type="number" name="stok" value="<?php echo $row['stok']; ?>"><br>
    <button type="submit" name="update">Update</button>
</form>

<?php
if (isset($_POST['update'])) {
    mysqli_query($conn, "UPDATE produk SET 
        nama='$_POST[nama]',
        harga='$_POST[harga]',
        stok='$_POST[stok]'
        WHERE id=$id");

    header("Location: index.php");
}
?>