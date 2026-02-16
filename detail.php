<?php
require 'functions.php';

// 1. Ambil ID dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    echo "<script>alert('ID Drama tidak ditemukan!'); window.location='index.php';</script>";
    exit;
}

// 2. Request ke API Detail
$apiUrl = "https://dramabox.sansekai.my.id/api/dramabox/detail?bookId=" . $id;
$data = callApi($apiUrl);

// Cek apakah data ditemukan
if (!$data || !isset($data['bookId'])) {
    echo "<div class='container mt-5 text-center'><h3>Maaf, detail drama tidak dapat dimuat.</h3><a href='index.php'>Kembali</a></div>";
    exit;
}

// 3. Parsing Data dari Respon API
$title = $data['bookName'];
$cover = $data['coverWap']; // Menggunakan 'coverWap' dari respon API
$intro = $data['introduction'];
$totalEpisodes = $data['chapterCount']; // Jumlah episode (misal: 88)
$tags = $data['tags'] ?? []; // Array tags
$status = $data['bookShelfStatus'] == 1 ? "On Going" : "Completed"; // Asumsi status

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> - Detail Drama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #121212;
            color: #e0e0e0;
            font-family: sans-serif;
        }

        /* Hero Section dengan efek blur background */
        .hero-header {
            position: relative;
            background: #000;
            overflow: hidden;
            padding: 40px 0;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('<?= $cover ?>');
            background-size: cover;
            background-position: center;
            filter: blur(20px) brightness(0.4);
            z-index: 0;
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .poster-img {
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 250px;
        }

        /* Tags Badge */
        .badge-tag {
            background-color: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ddd;
            margin-right: 5px;
            margin-bottom: 5px;
            font-weight: normal;
        }

        /* Episode List */
        .episode-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 10px;
        }

        .btn-episode {
            background-color: #1f1f1f;
            color: #aaa;
            border: 1px solid #333;
            font-size: 0.9rem;
            padding: 8px 0;
            transition: all 0.2s;
        }

        .btn-episode:hover {
            background-color: #e50914;
            color: #fff;
            border-color: #e50914;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-black sticky-top border-bottom border-secondary">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="index.php">
                <span class="text-danger">&larr;</span> Kembali
            </a>
        </div>
    </nav>

    <div class="hero-header">
        <div class="hero-bg"></div>
        <div class="container hero-content">
            <div class="row">
                <div class="col-md-4 col-lg-3 text-center text-md-start mb-4 mb-md-0">
                    <img src="<?= $cover ?>" alt="<?= htmlspecialchars($title) ?>" class="poster-img">
                </div>

                <div class="col-md-8 col-lg-9">
                    <h1 class="fw-bold text-white mb-2"><?= htmlspecialchars($title) ?></h1>

                    <div class="mb-3">
                        <?php foreach ($tags as $tag): ?>
                            <span class="badge badge-tag rounded-pill px-3"><?= $tag ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="d-flex align-items-center gap-4 mb-4 text-secondary small">
                        <span><i class="bi bi-collection-play"></i> <?= $totalEpisodes ?> Episode</span>
                        <span>Status: <?= $status ?></span>
                    </div>

                    <div class="card bg-dark bg-opacity-50 text-light border-0">
                        <div class="card-body">
                            <h6 class="text-uppercase text-secondary fw-bold" style="font-size: 0.8rem;">Sinopsis</h6>
                            <p class="card-text small" style="line-height: 1.6;">
                                <?= nl2br(htmlspecialchars($intro)) ?>
                            </p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="watch.php?id=<?= $id ?>&ep=1" class="btn btn-danger btn-lg px-5 fw-bold shadow">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-play-fill me-1" viewBox="0 0 16 16">
                                <path d="m11.596 8.697-6.363 3.692c-.54.313-1.233-.066-1.233-.697V4.308c0-.63.692-1.01 1.233-.696l6.363 3.692a.802.802 0 0 1 0 1.393z" />
                            </svg>
                            Mulai Nonton
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="text-white border-start border-4 border-danger ps-3">Pilih Episode</h4>
            <span class="text-secondary small">Total: <?= $totalEpisodes ?> Eps</span>
        </div>

        <div class="episode-grid">
            <?php
            // Loop dari 1 sampai Total Episode dari API (chapterCount)
            if ($totalEpisodes > 0):
                for ($i = 1; $i <= $totalEpisodes; $i++):
            ?>
                    <a href="watch.php?id=<?= $id ?>&ep=<?= $i ?>" class="btn btn-episode">
                        <?= $i ?>
                    </a>
                <?php
                endfor;
            else:
                ?>
                <div class="col-12 text-muted">Belum ada episode tersedia.</div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="text-center py-4 text-secondary small">
        &copy; <?= date('Y') ?> DramaBox Viewer
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>