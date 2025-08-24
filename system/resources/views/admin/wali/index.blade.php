<x-admin>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">Wali Murid</h3>
            <a href="{{ url('admin/wali-murid/create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah
            </a>
        </div>
        <table class="table datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>No Handphone</th>
                    <th>Alamat</th>
                    <th>Hubungan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($wali as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->no_hp }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->hubungan }}</td>
                        <td>
                            <a href="{{ url('admin/wali-murid/edit', $item->id) }}" class="btn btn-warning">
                                <i class="bi bi-pencil-square"></i>
                            </a>
                            <a href="{{ url('admin/wali-murid/delete', $item->id) }}" class="btn btn-danger">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-admin>
