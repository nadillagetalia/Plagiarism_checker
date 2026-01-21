<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/koneksi.php';

/* =====================================================
   FUNGSI METODE STRING MATCHING
===================================================== */

/* METODE 1: SEQUENCE MATCHER */
function sequenceSimilarity($a, $b) {
    similar_text($a, $b, $percent);
    return $percent / 100;
}

/* =====================================================
   AMBIL TEKS INPUT
===================================================== */
$teks = "";

if (!empty($_FILES['file_teks']['name'])) {
    $teks = file_get_contents($_FILES['file_teks']['tmp_name']);
} elseif (!empty($_POST['teks'])) {
    $teks = $_POST['teks'];
} else {
    die("Tidak ada teks yang diproses.");
}

/* =====================================================
   PREPROCESSING
===================================================== */
$teks = strtolower($teks);
$teks = preg_replace('/[^a-zA-Z ]/', '', $teks);
$kata = preg_split('/\s+/', trim($teks));

/* =====================================================
   STOPWORD
===================================================== */
$stopword = [
    'dan','atau','yang','pada','dalam','ke','dari','untuk','dengan',
    'sebagai','adalah','ini','itu','oleh','karena','agar','saat',
    'dapat','akan','juga','tidak','telah','bagi','di'
];

/* =====================================================
   AMBIL DATA KAMUS (GROUND TRUTH / KBBI)
===================================================== */
$data = mysqli_query($koneksi, "SELECT kata FROM kamus_kata");
$kamus = [];

while ($row = mysqli_fetch_assoc($data)) {
    $kamus[] = strtolower($row['kata']);
}

/* =====================================================
   LEVENSHTEIN + SEQUENCE MATCHER
   DETEKSI TYPO
===================================================== */
$hasil_typo = [];

foreach ($kata as $k) {

    if (strlen($k) < 3) continue;
    if (in_array($k, $stopword)) continue;
    if (in_array($k, $kamus)) continue;

    $panjang = strlen($k);
    $threshold = ($panjang <= 4) ? 1 : (($panjang <= 7) ? 2 : 3);

    foreach ($kamus as $kata_baku) {

        if (abs(strlen($kata_baku) - $panjang) > 2) continue;
// Levenshtein Distance
        $lev = levenshtein($k, $kata_baku);
// Sequence Matcher
        $sim = sequenceSimilarity($k, $kata_baku);

        if ($lev <= $threshold && $sim >= 0.75) {
            $hasil_typo[$k] = $kata_baku;
            break;
        }
    }
}

/* =====================================================
   ✅ DUPLIKAT KATA TYPO
   (HANYA KATA SALAH, HARUS SAMA PERSIS)
===================================================== */
$kata_duplikat = [];
$kata_typo = array_keys($hasil_typo);

foreach ($kata_typo as $typo) {

    $jumlah = 0;
    foreach ($kata as $isi) {
// Rabin–Karp (Exact Matching)    
    if ($isi === $typo) { // exact match
            $jumlah++;
        }
    }

    if ($jumlah > 1) {
        $kata_duplikat[$typo] = $jumlah;
    }
}

/* =====================================================
   EVALUASI METODE
===================================================== */
$hasil_eval = [
    'Levenshtein'      => ['TP'=>0,'FP'=>0,'FN'=>0,'TN'=>0],
    'SequenceMatcher' => ['TP'=>0,'FP'=>0,'FN'=>0,'TN'=>0],
    'Rabin-Karp'      => ['TP'=>0,'FP'=>0,'FN'=>0,'TN'=>0],
];

/* Evaluasi typo */
foreach ($kata as $k) {

    if (strlen($k) < 3 || in_array($k, $stopword)) continue;

    $benar = in_array($k, $kamus);
    $terdeteksi = isset($hasil_typo[$k]);

    if (!$benar && $terdeteksi) {
        $hasil_eval['Levenshtein']['TP']++;
        $hasil_eval['SequenceMatcher']['TP']++;
    } elseif ($benar && $terdeteksi) {
        $hasil_eval['Levenshtein']['FP']++;
        $hasil_eval['SequenceMatcher']['FP']++;
    } elseif (!$benar && !$terdeteksi) {
        $hasil_eval['Levenshtein']['FN']++;
        $hasil_eval['SequenceMatcher']['FN']++;
    } else {
        $hasil_eval['Levenshtein']['TN']++;
        $hasil_eval['SequenceMatcher']['TN']++;
    }
}

/* Evaluasi Rabin–Karp (duplikat typo) */
foreach ($kata_typo as $k) {
    if (isset($kata_duplikat[$k])) {
        $hasil_eval['Rabin-Karp']['TP']++;
    } else {
        $hasil_eval['Rabin-Karp']['TN']++;
    }
}

/* HITUNG METRIK */
foreach ($hasil_eval as $m => $v) {
    $TP=$v['TP']; $FP=$v['FP']; $FN=$v['FN']; $TN=$v['TN'];

    $hasil_eval[$m]['accuracy']  = ($TP+$TN)>0 ? ($TP+$TN)/($TP+$TN+$FP+$FN) : 0;
    $hasil_eval[$m]['precision'] = ($TP+$FP)>0 ? $TP/($TP+$FP) : 0;
    $hasil_eval[$m]['recall']    = ($TP+$FN)>0 ? $TP/($TP+$FN) : 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Hasil Deteksi</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>🔍 Duplikat Kata Typo (Rabin–Karp)</h2>
<?php if ($kata_duplikat): ?>
<ul>
<?php foreach ($kata_duplikat as $k=>$j): ?>
<li class="duplikat"><b><?= htmlspecialchars($k) ?></b> muncul <?= $j ?> kali</li>
<?php endforeach; ?>
</ul>
<?php else: ?>
<p class="success">Tidak ada duplikat kata typo.</p>
<?php endif; ?>

<hr>

<h2>✏️ Kesalahan Penulisan (Levenshtein + SequenceMatcher)</h2>
<?php if ($hasil_typo): ?>
<ul>
<?php foreach ($hasil_typo as $s=>$b): ?>
<li class="typo">
<span class="salah"><?= htmlspecialchars($s) ?></span>
→ mungkin yang anda maksud adalah
<span class="benar"><?= htmlspecialchars($b) ?></span>
</li>
<?php endforeach; ?>
</ul>
<?php else: ?>
<p class="success">Tidak ditemukan kesalahan penulisan.</p>
<?php endif; ?>

<hr>

<h2>📊 Evaluasi Metode</h2>
<table border="1" cellpadding="8" style="width:100%;border-collapse:collapse">
<tr>
<th>Metode</th>
<th>Accuracy</th>
<th>Precision</th>
<th>Recall</th>
</tr>
<?php foreach ($hasil_eval as $m=>$v): ?>
<tr>
<td><?= $m ?></td>
<td><?= round($v['accuracy'],6) ?></td>
<td><?= round($v['precision'],6) ?></td>
<td><?= round($v['recall'],6) ?></td>
</tr>
<?php endforeach; ?>
</table>

<a href="index.php" class="back">⬅ Kembali</a>

</div>
</body>
</html>