<?php
require 'functions.php';

// 1. Ambil Parameter
$id = $_GET['id'] ?? null;
$ep = $_GET['ep'] ?? 1; // Default episode 1

if (!$id) {
    echo "<script>alert('ID Drama tidak valid!'); window.location='index.php';</script>";
    exit;
}

// 2. Request API Semua Episode
$apiUrl = "https://dramabox.sansekai.my.id/api/dramabox/allepisode?bookId=" . $id;
$episodes = callApi($apiUrl);

if (!$episodes) {
    die("Gagal memuat data episode.");
}

// 3. Tentukan Index Array
$currentIndex = $ep - 1;

// Cek validitas episode
if (!isset($episodes[$currentIndex])) {
    echo "<div class='container text-center mt-5'><h3>Episode tidak ditemukan.</h3><a href='detail.php?id=$id'>Kembali</a></div>";
    exit;
}

$currentData = $episodes[$currentIndex];
$totalEpisodes = count($episodes);

// 4. LOGIKA BARU (Sama seperti Debug.php)
// Loop semua CDN untuk mencari link terbaik
$videoUrl = "";
$qualityLabel = "";

if (!empty($currentData['cdnList'])) {
    foreach ($currentData['cdnList'] as $cdn) {
        if (isset($cdn['videoPathList'])) {
            foreach ($cdn['videoPathList'] as $video) {
                // Prioritas 1: Cari 720p
                if ($video['quality'] == 720) {
                    $videoUrl = $video['videoPath'];
                    $qualityLabel = "720p HD";
                    break 2; // Stop semua loop jika ketemu 720p
                }

                // Prioritas 2: Ambil link APAPUN sebagai cadangan (jika link masih kosong)
                if (empty($videoUrl)) {
                    $videoUrl = $video['videoPath'];
                    $qualityLabel = $video['quality'] . "p";
                }
            }
        }
    }
}

// Fallback: Jika setelah loop videoUrl masih kosong
if (empty($videoUrl)) {
    die("<div class='container mt-5'><h3>Maaf, stream video belum tersedia untuk episode ini.</h3><a href='index.php'>Kembali</a></div>");
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nonton Episode <?= $ep ?> - DramaBox</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #0f0f0f;
            color: #e0e0e0;
            font-family: sans-serif;
        }

        .video-wrapper {
            position: relative;
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            background: #000;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.7);
        }

        /* Player Style */
        video {
            width: 100%;
            height: auto;
            display: block;
            max-height: 85vh;
            /* Agar tidak terlalu panjang di layar HP */
        }

        /* Tombol Navigasi */
        .ep-nav-btn {
            background-color: #222;
            border: 1px solid #333;
            color: #fff;
            padding: 10px 20px;
            text-decoration: none;
            transition: 0.2s;
            border-radius: 5px;
            display: inline-block;
        }

        .ep-nav-btn:hover {
            background-color: #e50914;
            /* Merah Netflix */
            border-color: #e50914;
            color: #fff;
        }

        .ep-nav-btn.disabled {
            opacity: 0.5;
            pointer-events: none;
            cursor: default;
        }

        /* Grid Episode Box */
        .ep-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(60px, 1fr));
            gap: 8px;
            max-height: 300px;
            overflow-y: auto;
            padding-right: 5px;
        }

        .ep-item {
            background: #1f1f1f;
            color: #aaa;
            text-align: center;
            padding: 10px 0;
            font-size: 0.9rem;
            text-decoration: none;
            border-radius: 4px;
            border: 1px solid transparent;
        }

        .ep-item:hover {
            background: #333;
            color: #fff;
            border-color: #555;
        }

        .ep-item.active {
            background: #e50914;
            color: #fff;
            font-weight: bold;
            border-color: #ff3b3b;
        }

        /* Custom Scrollbar */
        .ep-grid::-webkit-scrollbar {
            width: 6px;
        }

        .ep-grid::-webkit-scrollbar-track {
            background: #111;
        }

        .ep-grid::-webkit-scrollbar-thumb {
            background: #444;
            border-radius: 3px;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-dark bg-black border-bottom border-secondary mb-4">
        <div class="container">
            <a class="navbar-brand text-white" href="detail.php?id=<?= $id ?>">
                <i class="bi bi-chevron-left"></i> Kembali
            </a>
            <span class="navbar-text text-white fw-bold d-none d-md-block">
                Episode <?= $ep ?> <span class="badge bg-danger ms-2"><?= $qualityLabel ?></span>
            </span>
        </div>
    </nav>

    <div class="container pb-5">

        <div class="video-wrapper mb-4">
            <video controls playsinline poster="<?= $currentData['chapterImg'] ?? '' ?>">
                <source src="<?= $videoUrl ?>" type="video/mp4">
                Browser Anda tidak mendukung tag video.
            </video>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-5" style="max-width: 900px; margin: 0 auto;">

            <?php if ($ep > 1): ?>
                <a href="watch.php?id=<?= $id ?>&ep=<?= $ep - 1 ?>" class="ep-nav-btn">
                    <i class="bi bi-skip-backward-fill me-1"></i> Prev
                </a>
            <?php else: ?>
                <span class="ep-nav-btn disabled">
                    <i class="bi bi-skip-backward-fill me-1"></i> Prev
                </span>
            <?php endif; ?>

            <span class="fw-bold d-md-none">Eps <?= $ep ?></span>

            <?php if ($ep < $totalEpisodes): ?>
                <a href="watch.php?id=<?= $id ?>&ep=<?= $ep + 1 ?>" class="ep-nav-btn">
                    Next <i class="bi bi-skip-forward-fill ms-1"></i>
                </a>
            <?php else: ?>
                <span class="ep-nav-btn disabled">
                    Next <i class="bi bi-skip-forward-fill ms-1"></i>
                </span>
            <?php endif; ?>
        </div>

        <div class="card bg-dark text-white border-secondary mx-auto shadow-lg" style="max-width: 900px;">
            <div class="card-header border-secondary bg-black">
                <h6 class="mb-0 py-1"><i class="bi bi-collection-play me-2"></i>Daftar Episode</h6>
            </div>
            <div class="card-body bg-black">
                <div class="ep-grid">
                    <?php foreach ($episodes as $item):
                        $epNum = $item['chapterIndex'] + 1;
                        $isActive = ($epNum == $ep) ? 'active' : '';
                    ?>
                        <a href="watch.php?id=<?= $id ?>&ep=<?= $epNum ?>" class="ep-item <?= $isActive ?>">
                            <?= $epNum ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>