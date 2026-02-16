<?php
require 'functions.php';

// Ambil ID dan Episode
$id = $_GET['id'] ?? '42000005001'; // Default ID jika kosong
$ep = $_GET['ep'] ?? 23;

echo "<h1>Mode Debugging Video</h1>";
echo "ID: $id | Episode: $ep <br><hr>";

// 1. Cek API URL
$apiUrl = "https://dramabox.sansekai.my.id/api/dramabox/allepisode?bookId=" . $id;
echo "<strong>Request API ke:</strong> <a href='$apiUrl' target='_blank'>$apiUrl</a><br><br>";

// 2. Ambil Data
$episodes = callApi($apiUrl);

if (!$episodes) {
    die("<h3 style='color:red'>GAGAL: API tidak merespon atau data kosong.</h3>");
}

echo "<strong>Total Episode ditemukan:</strong> " . count($episodes) . "<br>";

// 3. Ambil Data Episode Target
$index = $ep - 1;
if (!isset($episodes[$index])) {
    die("<h3 style='color:red'>GAGAL: Episode $ep (Index $index) tidak ada di array.</h3>");
}

$dataEp = $episodes[$index];
echo "<h3>Detail Data Episode $ep:</h3>";

// Cek Struktur CDN List
if (empty($dataEp['cdnList'])) {
    echo "<h3 style='color:red'>CRITICAL: 'cdnList' KOSONG! Tidak ada source video.</h3>";
    echo "<pre>";
    print_r($dataEp);
    echo "</pre>";
    exit;
}

// 4. Simulasi Logika Pencarian Video (Sama seperti watch.php)
echo "<h3>Proses Pencarian Link Video:</h3>";
$foundUrl = "";
$quality = "";

// Loop melalui provider CDN (biasanya ada 2: hwztvideo dan hwztakavideo)
foreach ($dataEp['cdnList'] as $key => $cdn) {
    echo "<strong>Pengecekan CDN Provider #$key ({$cdn['cdnDomain']}):</strong><br>";

    if (isset($cdn['videoPathList'])) {
        foreach ($cdn['videoPathList'] as $video) {
            echo "&nbsp;&nbsp; - Menemukan kualitas: " . $video['quality'] . "p ... ";

            // Logika kita: Cari 720p, kalau gak ada ambil apa saja
            if ($video['quality'] == 720) {
                $foundUrl = $video['videoPath'];
                $quality = "720p (Prioritas)";
                echo "<span style='color:green'>DIPILIH (720p)</span><br>";
                break 2; // Stop semua loop
            }
        }
    }
}

// Jika 720p tidak ketemu, ambil fallback index 0
if (empty($foundUrl) && isset($dataEp['cdnList'][0]['videoPathList'][0])) {
    $foundUrl = $dataEp['cdnList'][0]['videoPathList'][0]['videoPath'];
    $quality = "Fallback (Kualitas Tersedia)";
    echo "<br><span style='color:orange'>Info: 720p tidak ada, mengambil link pertama yang ditemukan.</span><br>";
}

echo "<hr>";

// 5. HASIL AKHIR
if ($foundUrl) {
    echo "<h2 style='color:green'>BERHASIL MENEMUKAN URL!</h2>";
    echo "<strong>Kualitas:</strong> $quality<br>";
    echo "<strong>URL Video:</strong> <input type='text' value='$foundUrl' style='width:100%'><br><br>";

    echo "<h3>Tes Player Manual:</h3>";
    echo "<video width='400' height='250' controls src='$foundUrl'></video><br>";

    echo "<br><strong>Coba Klik Link Langsung:</strong><br>";
    echo "<a href='$foundUrl' target='_blank'>KLIK DISINI UNTUK BUKA FILE ASLI (.MP4)</a>";
    echo "<p><em>Jika diklik muncul '403 Forbidden' atau 'Access Denied', berarti server video memblokir akses langsung atau token kadaluarsa.</em></p>";
} else {
    echo "<h2 style='color:red'>GAGAL TOTAL: Tidak ada URL video yang bisa diekstrak.</h2>";
    echo "Dump Data Mentah Episode:<br>";
    echo "<pre>";
    print_r($dataEp);
    echo "</pre>";
}
