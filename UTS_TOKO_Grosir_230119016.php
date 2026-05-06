<?php
header("Content-Type: application/json");

$conn = mysqli_connect("localhost", "root", "", "db_grosir");

if (!$conn) {
    echo json_encode(["error" => "Koneksi gagal"]);
    exit;
}

// AMBIL PRODUK
if (isset($_GET['aksi']) && $_GET['aksi'] == "get_produk") {
    $query = mysqli_query($conn, "SELECT * FROM produk");
    $data = [];

    while ($row = mysqli_fetch_assoc($query)) {
        $data[] = $row;
    }

    echo json_encode($data);
}

// TAMBAH PRODUK
if (isset($_POST['aksi']) && $_POST['aksi'] == "tambah_produk") {
    $nama = $_POST['nama'];
    $stok = $_POST['stok'];

    mysqli_query($conn, "INSERT INTO produk (nama_produk, stok_produk) VALUES ('$nama', '$stok')");

    echo json_encode(["status" => "berhasil"]);
}

// 🔥 EDIT PRODUK
if (isset($_POST['aksi']) && $_POST['aksi'] == "edit_produk") {
    $id = $_POST['id'];
    $nama = $_POST['nama'];
    $stok = $_POST['stok'];

    $query = mysqli_query($conn, "UPDATE produk SET nama_produk='$nama', stok_produk='$stok' WHERE id_produk='$id'");

    if ($query) {
        echo json_encode(["status" => "berhasil"]);
    } else {
        echo json_encode(["error" => mysqli_error($conn)]);
    }
}

// 🔥 HAPUS PRODUK
if (isset($_POST['aksi']) && $_POST['aksi'] == "hapus_produk") {
    $id = $_POST['id'];

    $query = mysqli_query($conn, "DELETE FROM produk WHERE id_produk='$id'");

    if ($query) {
        echo json_encode(["status" => "berhasil"]);
    } else {
        echo json_encode(["error" => mysqli_error($conn)]);
    }
}
?>