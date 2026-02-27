<h2>Tambah Siswa</h2>

<form action="/siswa/store" method="POST">
@csrf

Nama:
<input type="text" name="nama"><br>

Umur:
<input type="number" name="umur"><br>

Nilai:
<input type="text" name="nilai"><br>

<button type="submit">Simpan</button>

</form>