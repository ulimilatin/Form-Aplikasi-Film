<?php
include "koneksi.php";

// Ambil data lama
$id = $_GET['id'];
$query = mysqli_query($koneksi, "SELECT * FROM film WHERE film_id=$id");
$film = mysqli_fetch_assoc($query);

if (isset($_POST['update'])) {
    $nama_film   = $_POST['nama_film'];
    $genre       = $_POST['genre'];
    $sutradara   = $_POST['sutradara'];
    $durasi      = $_POST['durasi'];
    $sinopsis    = $_POST['sinopsis'];
    $status      = $_POST['status'];
    $release_date= $_POST['release_date'];

    // Default: pakai poster lama
    $poster_baru = $film['poster'];

    // Kalau user upload poster baru
    if ($_FILES['poster']['name'] != '') {
        $folder = "uploads/";
        $poster_baru = $folder . time() . "_" . basename($_FILES['poster']['name']);

        // Hapus poster lama
        if (!empty($film['poster']) && file_exists($film['poster'])) {
            @unlink($film['poster']);
        }

        // Upload file baru
        move_uploaded_file($_FILES['poster']['tmp_name'], $poster_baru);
    }

    // Update ke database
    $update = mysqli_query($koneksi, "UPDATE film SET 
        nama_film='$nama_film',
        genre='$genre',
        sutradara='$sutradara',
        durasi='$durasi',
        sinopsis='$sinopsis',
        status='$status',
        release_date='$release_date',
        poster='$poster_baru'
        WHERE film_id=$id
    ");

    if ($update) {
        echo "<script>alert('Data berhasil diperbarui'); window.location='index.php';</script>";
    } else {
        echo "Gagal update: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #2a2f4f, #4a3f6d);
            color: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            background: #3b3b58;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.25);
        }
        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #c3b4f5;
        }
        label {
            color: #dcdcff;
        }
        .form-control, .form-select {
            background: #282846;
            border: none;
            color: #fff;
        }
        .form-control:focus, .form-select:focus {
            background: #35355d;
            box-shadow: 0 0 8px rgba(160,130,255,0.7);
        }
        .btn-custom {
            background: linear-gradient(135deg, #5b5fc7, #8e79d8);
            border: none;
            color: #fff;
        }
        .btn-custom:hover {
            background: linear-gradient(135deg, #6b6fdc, #9e8be6);
        }
        .poster-preview {
            text-align: center;
            margin: 15px 0;
        }
        .poster-preview img {
            border-radius: 10px;
            max-height: 200px;
        }
    </style>
</head>
<body>
<div class="container my-5">
    <h1>Edit Film</h1>
    <div class="card">
        <form action="" method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Film</label>
                <input type="text" name="nama_film" class="form-control" value="<?php echo $film['nama_film']; ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Genre</label>
                <input type="text" name="genre" class="form-control" value="<?php echo $film['genre']; ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Sutradara</label>
                <input type="text" name="sutradara" class="form-control" value="<?php echo $film['sutradara']; ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Durasi (menit)</label>
                <input type="number" name="durasi" class="form-control" value="<?php echo $film['durasi']; ?>" required>
            </div>
            <div class="col-12">
                <label class="form-label">Sinopsis</label>
                <textarea name="sinopsis" class="form-control" rows="3" required><?php echo $film['sinopsis']; ?></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select" required>
                    <option value="Now Playing" <?php if ($film['status']=="Now Playing") echo "selected"; ?>>Now Playing</option>
                    <option value="Upcoming" <?php if ($film['status']=="Upcoming") echo "selected"; ?>>Upcoming</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Release Date</label>
                <input type="date" name="release_date" class="form-control" value="<?php echo $film['release_date']; ?>" required>
            </div>

            <!-- Poster lama -->
            <div class="col-12 poster-preview">
                <p>Poster lama :</p>
                <img src="<?php echo $film['poster']; ?>" alt="Poster Lama">
            </div>

            <div class="col-12">
                <label class="form-label">Upload Poster Baru (opsional)</label>
                <input type="file" name="poster" class="form-control">
            </div>

            <div class="col-12 d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary">⬅ Kembali</a>
                <button type="submit" name="update" class="btn btn-custom">Update</button>
            </div>
        </form>
    </div>
</div>
</body>
</html>