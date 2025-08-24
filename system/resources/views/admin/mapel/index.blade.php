<x-admin>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">Mata Pelajaran</h3>
            <div class="mb-3">
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#disablebackdrop">
                    Tambah Mata Pelajaran
                </button>
            </div>

            <table class="table datatable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mata Pelajaran</th>
                        <th>Guru Pengampu</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mapel as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->mapel }}</td>
                            <td>{{ $item->guru->nama }}</td>
                            <td>
                                <!-- Button Edit -->
                                <button type="button" class="btn btn-warning" data-bs-toggle="modal"
                                    data-bs-target="#editMapelModal{{ $item->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <a href="{{ url('admin/mapel/delete', $item->id) }}" class="btn btn-danger">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Modal Edit per item -->
                        <div class="modal fade" id="editMapelModal{{ $item->id }}" tabindex="-1"
                            aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content shadow-lg rounded-3">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title">
                                            <i class="bi bi-journal-plus me-2"></i> Edit Mata Pelajaran
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                            aria-label="Close"></button>
                                    </div>
                                    <form action="{{ url('admin/mapel/update/' . $item->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label">Mata Pelajaran</label>
                                                    <select name="mapel" class="form-select">
                                                        <option value="">-- Pilih --</option>
                                                        <option value="Matematika"
                                                            {{ $item->mapel == 'Matematika' ? 'selected' : '' }}>
                                                            Matematika</option>
                                                        <option value="Bahasa Indonesia"
                                                            {{ $item->mapel == 'Bahasa Indonesia' ? 'selected' : '' }}>
                                                            Bahasa Indonesia</option>
                                                        <option value="Bahasa Inggris"
                                                            {{ $item->mapel == 'Bahasa Inggris' ? 'selected' : '' }}>
                                                            Bahasa Inggris</option>
                                                        <option value="IPA"
                                                            {{ $item->mapel == 'IPA' ? 'selected' : '' }}>IPA</option>
                                                        <option value="IPS"
                                                            {{ $item->mapel == 'IPS' ? 'selected' : '' }}>IPS</option>
                                                        <option value="Agama"
                                                            {{ $item->mapel == 'Agama' ? 'selected' : '' }}>Agama
                                                        </option>
                                                        <option value="PKN"
                                                            {{ $item->mapel == 'PKN' ? 'selected' : '' }}>PKN</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Guru Pengampu</label>
                                                    <select name="guru_id" class="form-select">
                                                        <option value="">-- Pilih Guru --</option>
                                                        @foreach ($guru as $g)
                                                            <option value="{{ $g->id }}"
                                                                {{ $item->guru_id == $g->id ? 'selected' : '' }}>
                                                                {{ $g->nama }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light border"
                                                data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </tbody>
            </table>
            {{-- Modal Tambah --}}
            <div class="modal fade" id="disablebackdrop" tabindex="-1" data-bs-backdrop="false"
                aria-labelledby="mapelModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content shadow-lg rounded-3">
                        <div class="modal-header bg-primary text-white">
                            <h5 class="modal-title" id="mapelModalLabel">
                                <i class="bi bi-journal-plus me-2"></i> Tambah Mata Pelajaran
                            </h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                                aria-label="Close"></button>
                        </div>
                        <form action="{{ url('admin/mapel/store') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Mata Pelajaran</label>
                                        <select name="mapel" class="form-select">
                                            <option value="">-- Pilih --</option>
                                            <option value="Matematika">Matematika</option>
                                            <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                                            <option value="Bahasa Inggris">Bahasa Inggris</option>
                                            <option value="IPA">IPA</option>
                                            <option value="IPS">IPS</option>
                                            <option value="Agama">Agama</option>
                                            <option value="PKN">PKN</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Guru Pengampu</label>
                                        <select name="guru_id" class="form-select">
                                            <option value="">-- Pilih Guru --</option>
                                            @foreach ($guru as $g)
                                                <option value="{{ $g->id }}">{{ $g->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light border"
                                    data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin>
