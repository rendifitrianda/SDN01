<x-admin>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">Data Kelas</h3>
            <a href="{{ url('admin/kelas/create') }}" class="btn btn-primary mb-4">
                <i class="bi bi-plus-lg"></i> Tambah Kelas
            </a>

            <table class="table datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kelas</th>
                        <th>Tingkat</th>
                        <th>Wali Kelas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kelas as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama_kls }}</td>
                            <td>{{ $item->tingkat }}</td>
                            <td>{{ $item->guru->nama ?? 'Tidak ada' }}</td>
                            <td>
                                <a href="{{ url('admin/kelas/edit', $item->id) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>
                                <a href="{{ url('admin/kelas/delete', $item->id) }}" class="btn btn-danger"><i
                                        class="bi bi-trash"></i>Hapus</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin>
