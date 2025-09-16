<?php
include "koneksi.php";

// Tambah Film langsung di index
if (isset($_POST['submit'])) {
    $nama_film   = $_POST['nama_film'];
    $genre       = $_POST['genre'];
    $sutradara   = $_POST['sutradara'];
    $durasi      = $_POST['durasi'];
    $sinopsis    = $_POST['sinopsis'];
    $status      = $_POST['status'];
    $release     = $_POST['release_date'];

    // Upload Poster
    $poster = $_FILES['poster']['name'];
    $tmp    = $_FILES['poster']['tmp_name'];
    $folder = "uploads/" . basename($poster);

    if (move_uploaded_file($tmp, $folder)) {
        $query = "INSERT INTO film 
                  (nama_film, genre, sutradara, durasi, poster, sinopsis, status, release_date)
                  VALUES 
                  ('$nama_film', '$genre', '$sutradara', '$durasi', '$folder', '$sinopsis', '$status', '$release')";
        mysqli_query($koneksi, $query);
        header("Location: index.php");
        exit;
    } else {
        echo "<div class='alert alert-danger text-center'>Upload poster gagal!</div>";
    }
}

// Fitur Search
$keyword = "";
if (isset($_GET['search'])) {
    $keyword = $_GET['search'];
    $result = mysqli_query($koneksi, "SELECT * FROM film 
              WHERE nama_film LIKE '%$keyword%' 
                 OR genre LIKE '%$keyword%' 
                 OR sutradara LIKE '%$keyword%'
              ORDER BY film_id DESC");
} else {
    $result = mysqli_query($koneksi, "SELECT * FROM film ORDER BY film_id DESC");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #2a2f4f, #4a3f6d);
        margin: 0;
        padding: 0;
        color: #f3f4f6;
    }

    .container {
        max-width: 1200px;
        margin: 40px auto;
    }

    .form-section {
        background: #3b3b58;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.25);
        margin-bottom: 40px;
    }

    h1, h2 {
        text-align: center;
        color: #c3b4f5;
    }

    label {
        color: #dcdcff;
        font-weight: 500;
    }

    .form-control, .form-select, textarea {
        background-color: #4a4a6a;
        color: #f3f4f6;          
        border: 1px solid #6a6a8e;
        border-radius: 8px;
    }

    .form-control:focus, .form-select:focus, textarea:focus {
        background-color: #5a5a7a;
        border-color: #8e79d8;
        box-shadow: 0 0 6px rgba(142, 121, 216, 0.6);
        color: #fff;
    }

    .card {
        border-radius: 15px;
        overflow: hidden;
        transition: transform .2s;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }

    .search-bar {
        margin: 20px 0;
    }

    .btn-custom {
        background: linear-gradient(135deg, #5b5fc7, #8e79d8);
        color: #fff;
        border: none;
    }

    .btn-custom:hover {
        background: linear-gradient(135deg, #6b6fdc, #9e8be6);
    }
</style>
</head>
<body>

<div class="container">
    <h1 class="mb-4">Daftar Film</h1>

    <!-- Form Tambah Film -->
    <div class="form-section">
        <form action="" method="post" enctype="multipart/form-data" class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nama Film</label>
                <input type="text" name="nama_film" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Genre</label>
                <input type="text" name="genre" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Sutradara</label>
                <input type="text" name="sutradara" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Durasi (menit)</label>
                <input type="number" name="durasi" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Sinopsis</label>
                <textarea name="sinopsis" class="form-control" rows="2" required></textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Now Playing">Now Playing</option>
                    <option value="Upcoming">Upcoming</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Release Date</label>
                <input type="date" name="release_date" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Poster</label>
                <input type="file" name="poster" class="form-control" accept="image/*" required>
            </div>
            <div class="col-12">
                <button type="submit" name="submit" class="btn btn-custom w-100">Tambah Film</button>
            </div>
        </form>
    </div>

    <!-- Search Bar -->
    <form method="get" class="search-bar d-flex">
        <input type="text" name="search" value="<?= $keyword ?>" class="form-control me-2" placeholder="Cari film, genre, atau sutradara...">
        <button type="submit" class="btn btn-custom">Search</button>
    </form>

    <!-- List Film -->
    <div class="row g-4 mt-2">
        <?php while ($film = mysqli_fetch_assoc($result)) { ?>
            <div class="col-md-3 col-sm-6">
                <div class="card h-100">
                    <img src="<?php echo $film['poster']; ?>" class="card-img-top" 
                         alt="<?php echo $film['nama_film']; ?>" 
                         style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $film['nama_film']; ?></h5>
                        <p class="card-text">
                            <small><strong>Genre:</strong> <?php echo $film['genre']; ?></small><br>
                            <small><strong>Status:</strong> <?php echo $film['status']; ?></small><br>
                            <small><strong>Rilis:</strong> <?php echo $film['release_date']; ?></small>
                        </p>
                        <p class="text-muted" style="font-size: 0.8rem;">
                            <?php echo substr($film['sinopsis'], 0, 70); ?>...
                        </p>
                    </div>
                    <div class="card-footer bg-white border-0 d-flex justify-content-between">
                        <a href="edit_film.php?id=<?php echo $film['film_id']; ?>" class="btn btn-success btn-sm">Edit</a>
                        <a href="hapus_film.php?id=<?php echo $film['film_id']; ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus film ini?')">Hapus</a>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</div>

</body>
</html>