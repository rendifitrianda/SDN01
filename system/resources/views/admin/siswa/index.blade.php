<x-admin>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">Data Siswa</h3>
            <div class="mb-3">
                <a href="{{ url('admin/siswa/create') }}" class="btn btn-primary">
                    <i class="bi bi-person-plus-fill"></i> Tambah Data Siswa
                </a>
            </div>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>NIS</th>
                        <th>Jenis Kelamin</th>
                        <th>Tempat Lahir</th>
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>Kelas</th>
                        <th>Wali Murid</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($siswa as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nis }}</td>
                            <td>{{ $item->jenis_kelamin }}</td>
                            <td>{{ $item->tempat_lahir }}</td>
                            <td>{{ $item->tanggal_lahir }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>{{ $item->kelas->nama_kls }}</td>
                            <td>{{ $item->walimurid->nama }}</td>
                            <td>
                                <a href="{{ url('admin/siswa/edit', $item->id) }}" class="btn btn-warning"><i class="bi bi-pencil-square"></i></a>
                                <a href="{{ url('admin/siswa/delete', $item->id) }}" class="btn btn-danger"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin>
