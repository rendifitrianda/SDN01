<x-admin>
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <h3 class="card-title">Jadwal</h3>
                <a href="{{ url('admin/jadwal/create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i>Tambah
                    Jadwal</a>
            </div>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kelas</th>
                        <th>Mapel</th>
                        <th>Hari</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jadwal as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->kelas->nama_kls }}</td>
                            <td>{{ $item->mapel->mapel }}</td>
                            <td>{{ $item->hari }}</td>
                            <td>{{ $item->jam_mulai }}</td>
                            <td>{{ $item->jam_selesai }}</td>
                            <td>
                                <a href="{{ url('admin/jadwal/edit', $item->id) }}" class="btn btn-warning"><i
                                        class="bi bi-pencil-square"></i></a>
                                <a href="{{ url('admin/jadwal/delete', $item->id) }}" class="btn btn-danger"><i
                                        class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin>
