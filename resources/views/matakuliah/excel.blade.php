<table border="1">
    <thead>
        <tr>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Jurusan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($mataKuliah as $item)
        <tr>
            <td>{{ $item->nama_matakuliah }}</td>
            <td>{{ $item->sks }}</td>
            <td>{{ $item->jurusan->nama_jurusan }}</td>
        </tr>
        @endforeach
    </tbody>
</table>