<?php
require 'functions.php';

$results = [];
$query = '';

// Jika ada request search
if (isset($_GET['q']) && !empty($_GET['q'])) {
    $query = urlencode($_GET['q']);
    $apiUrl = "https://dramabox.sansekai.my.id/api/dramabox/search?query={$query}";
    $results = callApi($apiUrl);
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nonton Drama Pendek</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            color: #fff;
        }

        .card {
            background-color: #1e1e1e;
            border: none;
            color: #fff;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: scale(1.02);
        }

        .card-img-top {
            height: 250px;
            object-fit: cover;
        }

        .badge-genre {
            background-color: #e50914;
            font-size: 0.7rem;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-black mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="index.php">DRAMA<span class="text-white">KU</span></a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center mb-5">
            <div class="col-md-8">
                <form action="" method="GET" class="d-flex gap-2">
                    <input type="text" name="q" class="form-control form-control-lg bg-dark text-white border-secondary" placeholder="Cari judul drama (misal: Jodoh)..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : '' ?>">
                    <button type="submit" class="btn btn-danger btn-lg">Cari</button>
                </form>
            </div>
        </div>

        <?php if (isset($_GET['q'])): ?>
            <h4 class="mb-3">Hasil pencarian: "<?= htmlspecialchars($_GET['q']) ?>"</h4>

            <div class="row row-cols-2 row-cols-md-4 row-cols-lg-5 g-3">
                <?php if ($results && count($results) > 0): ?>
                    <?php foreach ($results as $drama): ?>
                        <div class="col">
                            <a href="detail.php?id=<?= $drama['bookId'] ?>" class="text-decoration-none">
                                <div class="card h-100">
                                    <img src="<?= $drama['cover'] ?>" class="card-img-top" alt="<?= $drama['bookName'] ?>">
                                    <div class="card-body p-2">
                                        <h6 class="card-title text-truncate"><?= $drama['bookName'] ?></h6>
                                        <div class="mb-2">
                                            <?php if (isset($drama['tagNames'][0])): ?>
                                                <span class="badge badge-genre"><?= $drama['tagNames'][0] ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="card-text small text-secondary" style="font-size: 12px;">
                                            <?= truncate($drama['introduction'], 50) ?>
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center text-muted">
                        <p>Tidak ditemukan drama dengan kata kunci tersebut.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center mt-5 text-secondary">
                <p>Silakan cari drama favoritmu di kolom pencarian.</p>
            </div>
        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>