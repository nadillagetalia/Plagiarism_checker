<!DOCTYPE html>
<html>
<head>
    <title>Input Proposal</title>
</head>
<body>
<h3>Input Proposal Mahasiswa</h3>

<form action="proses/simpan_proposal.php" method="post">
    Nama Mahasiswa:<br>
    <input type="text" name="nama" required><br><br>

    Judul Proposal:<br>
    <input type="text" name="judul" required><br><br>

    Isi Proposal:<br>
    <textarea name="isi" rows="10" cols="80" required></textarea><br><br>

    <button type="submit">Simpan & Cek Duplikasi</button>
</form>
</body>
</html>