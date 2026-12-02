<h1>Data Buku</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="/buku/create">Tambah Buku</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Kode Buku</th>
            <th>Judul Buku</th>
            <th>Kategori</th>
            <th>Tanggal Dibuat</th>
        </tr>
    </thead>
    <tbody>
        @foreach($bukus as $index => $buku)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $buku->kode_buku }}</td>
            <td>{{ $buku->judul_buku }}</td>
            <td>{{ $buku->kategori }}</td>
            <td>{{ $buku->created_at->format('d-m-Y H:i') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>