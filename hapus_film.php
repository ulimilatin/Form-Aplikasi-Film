<?php
include "koneksi.php";

// Pastikan ada parameter id
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Ambil data film dulu untuk tahu nama file posternya
    $result = mysqli_query($koneksi, "SELECT * FROM film WHERE film_id=$id");
    $film = mysqli_fetch_assoc($result);

    if ($film) {
        $poster = $film['poster'];

        // Hapus data dari database
        $delete = mysqli_query($koneksi, "DELETE FROM film WHERE film_id=$id");

        if ($delete) {
            // Jika ada file poster, hapus dari folder
            if (!empty($poster) && file_exists($poster)) {
                unlink($poster);
            }
            echo "<script>
                    alert('Film berhasil dihapus!');
                    window.location='index.php';
                  </script>";
        } else {
            echo "Gagal menghapus data!";
        }
    } else {
        echo "Film tidak ditemukan!";
    }
} else {
    echo "ID film tidak diberikan!";
}
?>