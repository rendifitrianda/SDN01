<x-admin>
    <div class="card">
        <div class="cad-body">
            <h3 class="mb-4 mt-3">Data Pengguna</h3>
            <a href="{{ url('admin/pengguna/create') }}" class="btn btn-primary mb-4">
                <i class="bi bi-plus-lg"></i> Tambah Pengguna
            </a>
            <table class="table datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($user as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->email }}</td>
                            <td>{{ $item->role }}</td>
                            <td>
                                <a href="" class="btn btn-primary">
                                    <i class="bi bi-info-circle"></i>
                                </a>
                                <a href="{{ url('admin/pengguna/edit', $item->id) }}" class="btn btn-warning"><i
                                        class="bi bi-pencil-square"></i></a>
                                <a href="{{ url('admin/pengguna/delete', $item->id) }}" class="btn btn-danger"><i
                                        class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

</x-admin>
