<?php session_start(); ?>
<!DOCTYPE html>
<html>
<head>
    <title>Hasil Duplikasi</title>
</head>
<body>

<h3>Hasil Deteksi Duplikasi</h3>

<?php if (empty($_SESSION['hasil'])): ?>
    <p>Tidak ditemukan duplikasi.</p>
<?php else: ?>
<table border="1" cellpadding="8">
<tr>
    <th>Kalimat Baru</th>
    <th>Kalimat Pembanding</th>
    <th>Similarity (%)</th>
</tr>
<?php foreach ($_SESSION['hasil'] as $h): ?>
<tr>
    <td><?= $h['kalimat_baru']; ?></td>
    <td><?= $h['kalimat_lama']; ?></td>
    <td><?= $h['similarity']; ?>%</td>
</tr>
<?php endforeach; ?>
</table>
<?php endif; ?>

</body>
</html>