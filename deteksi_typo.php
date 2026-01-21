<?php
include 'config/koneksi.php';

$teks = strtolower($_POST['teks']);
$kata_input = preg_split('/\s+/', preg_replace('/[^a-zA-Z ]/', '', $teks));

// Ambil semua kata baku dari database
$data = mysqli_query($koneksi, "SELECT kata FROM kamus_kata");
$kamus = [];
while ($row = mysqli_fetch_assoc($data)) {
    $kamus[] = $row['kata'];
}

echo "<h2>Hasil Deteksi Typo</h2>";

$typo_ditemukan = false;

foreach ($kata_input as $kata) {
    if (strlen($kata) < 3) continue;

    if (!in_array($kata, $kamus)) {
        foreach ($kamus as $kata_baku) {
            $jarak = levenshtein($kata, $kata_baku);

            if ($jarak <= 2) {
                echo "Kata <b>$kata</b> kemungkinan typo dari <b>$kata_baku</b><br>";
                $typo_ditemukan = true;
                break;
            }
        }
    }
}

if (!$typo_ditemukan) {
    echo "Tidak ditemukan kesalahan penulisan kata.";
}
?>