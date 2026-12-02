<h1>Tambah Buku</h1>

<form action="/buku" method="POST">
    @csrf
    <label>Kode Buku</label><br>
    <input type="text" name="kode_buku" placeholder="BK-001" required><br><br>

    <label>Judul Buku</label><br>
    <input type="text" name="judul_buku" required><br><br>

    <label>Kategori</label><br>
    <select name="kategori" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="Fiksi">Fiksi</option>
        <option value="Non Fiksi">Non Fiksi</option>
        <option value="Pendidikan">Pendidikan</option>
        <option value="Teknologi">Teknologi</option>
        <option value="Sejarah">Sejarah</option>
    </select><br><br>

    <button type="submit">Simpan</button>
</form>