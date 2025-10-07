<!DOCTYPE html>
<html>
<head>
    <title>Form Daftar Tamu</title>
</head>
<body>
    <h1>Form Daftar Tamu</h1>
    <form action="/proses" method="POST">
        @csrf
        <label>Nama:</label>
        <input type="text" name="nama" required><br><br>

        <label>Umur:</label>
        <input type="number" name="umur" required><br><br>

        <label>Alamat:</label>
        <input type="text" name="alamat" required><br><br>

        <button type="submit">Kirim</button>
    </form>

    <br>
    <a href="/daftar-tamu">Lihat Daftar Tamu</a>
</body>
</html>
