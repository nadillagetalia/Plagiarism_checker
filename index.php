<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Deteksi Kata Duplikat dan Typo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header-title">
        <h2>Sistem Deteksi <span>Kata Duplikat</span> & Typo</h2>
        <p>
            Sistem berbasis web untuk mendeteksi kesamaan kata dan kesalahan penulisan
            pada proposal mahasiswa menggunakan algoritma <i>string matching</i>.
        </p>
    </div>

    <div class="input-card">
        <form action="proses_deteksi.php" method="post" enctype="multipart/form-data">

            <label>Masukkan teks proposal:</label>
            <textarea 
                name="teks"
                placeholder="Contoh:
Sistim sistem webside ini digunakan untuk menditeksi data data
pada dokumen proposal mahasiswa..."
            ></textarea>

            <div class="divider">— ATAU —</div>

            <label>Upload file teks (.txt):</label>
            <input type="file" name="file_teks" accept=".txt">

            <button type="submit">🔍 Proses Deteksi</button>

        </form>
    </div>

</div>

</body>
</html>