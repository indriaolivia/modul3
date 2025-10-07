
<!DOCTYPE html>
<html>
<head>
    <title>Daftar Tamu</title>
</head>
<body>
    <h1>Daftar Tamu</h1>
    <table border="1" cellpadding="10">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Umur</th>
            <th>Alamat</th>
        </tr>
        @forelse($tamu as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item['nama'] }}</td>
                <td>{{ $item['umur'] }}</td>
                <td>{{ $item['alamat'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Belum ada tamu yang mendaftar</td>
            </tr>
        @endforelse
    </table>

    <br>
    <a href="/daftar">Tambah Tamu Baru</a>
</body>
</html>
