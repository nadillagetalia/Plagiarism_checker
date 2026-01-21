<?php
include 'config/koneksi.php';
if (!isset($_POST['teks'])) {
    header("Location: index.php");
    exit;
}

$teks = $_POST['teks'];

// 1. Ubah ke huruf kecil
$teks = strtolower($teks);

// 2. Hapus tanda baca
$teks = preg_replace('/[^a-zA-Z\s]/', '', $teks);

// 3. Pecah jadi kata
$kata = explode(' ', $teks);

// 4. Hapus spasi kosong
$kata = array_filter($kata);

// 5. Hitung frekuensi kata
$frekuensi = array_count_values($kata);

// 6. Ambil kata duplikat
$duplikat = [];
foreach ($frekuensi as $k => $jumlah) {
    if ($jumlah > 1) {
        $duplikat[$k] = $jumlah;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Hasil Deteksi Duplikat</title>
</head>
<body>

<h2>Hasil Deteksi Kata Duplikat</h2>

<?php if (empty($duplikat)): ?>
    <p>Tidak ditemukan kata duplikat.</p>
<?php else: ?>
    <table border="1" cellpadding="8">
        <tr>
            <th>Kata</th>
            <th>Jumlah Kemunculan</th>
        </tr>
        <?php foreach ($duplikat as $k => $j): ?>
        <tr>
            <td><?= $k ?></td>
            <td><?= $j ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<br>
<a href="index.php">← Kembali</a>

</body>
</html>