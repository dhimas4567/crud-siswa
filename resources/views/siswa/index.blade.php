<h2>Data Siswa</h2>

<a href="/siswa/create">Tambah Siswa</a>

<table border="1">
<tr>
    <th>Nama</th>
    <th>Umur</th>
    <th>Nilai</th>
    <th>Aksi</th>
</tr>

@foreach($siswas as $siswa)
<tr>
    <td>{{ $siswa->nama }}</td>
    <td>{{ $siswa->umur }}</td>
    <td>{{ $siswa->nilai }}</td>
    <td>
        <a href="/siswa/edit/{{ $siswa->id }}">Edit</a>
        <a href="/siswa/delete/{{ $siswa->id }}">Delete</a>
    </td>
</tr>
@endforeach

</table>