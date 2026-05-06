<?php
// Koneksi ke database tokoroti
$conn = mysqli_connect("localhost", "root", "", "tokoroti");

if (!$conn) {
    die(json_encode(["error" => "Koneksi Gagal"]));
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method == 'POST') {
    // 1. Logika untuk HAPUS DATA
    if (isset($_POST['action']) && $_POST['action'] == 'delete') {
        $id = $_POST['id'];
        $sql = "DELETE FROM produk WHERE id = '$id'";
        if (mysqli_query($conn, $sql)) {
            echo json_encode(["status" => "success", "message" => "Data Berhasil Dihapus"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menghapus data"]);
        }
    } 
    // 2. Logika untuk TAMBAH DATA (Tanpa input ID manual)
    else {
        $nama  = $_POST['nama_produk'];
        $stok  = $_POST['stok'];
        $harga = $_POST['harga'];

        // ID tidak dimasukkan ke query karena sudah Auto Increment di database
        $sql = "INSERT INTO produk (nama_produk, stok, harga) VALUES ('$nama', '$stok', '$harga')";
        
        if (mysqli_query($conn, $sql)) {
            echo json_encode(["status" => "success", "message" => "Data Berhasil Ditambah"]);
        } else {
            echo json_encode(["status" => "error", "message" => "Gagal menyimpan ke database"]);
        }
    }
} 
// 3. Logika untuk AMBIL DATA (Tampilan Tabel)
else if ($method == 'GET') {
    $query = mysqli_query($conn, "SELECT * FROM produk");
    $data = mysqli_fetch_all($query, MYSQLI_ASSOC);
    echo json_encode($data);
}

mysqli_close($conn);
?>
