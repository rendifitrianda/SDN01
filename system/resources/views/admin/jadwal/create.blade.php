<x-admin>
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <h3 class="card-title">Jadwal</h3>
                <a href="{{ url('admin/jadwal') }}" class="btn btn-primary"><i class="bi bi-arrow-left-circle"></i>
                    Kembali</a>
            </div>
            <form action="{{ url('admin/jadwal/store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="kelas_id" class="form-label">Kelas</label>
                        <select name="kelas_id" class="form-select" id="">
                            <option value="kelas_id">--pilih--</option>
                            @foreach ($kelas as $item)
                                <option value="{{ $item->id }}">{{ $item->nama_kls }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-select" id="">
                            <option value="">--pilih--</option>
                            @foreach ($mapel as $item)
                                <option value="{{ $item->id }}">{{ $item->mapel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="hari" class="form-label">Hari</label>
                        <select name="hari" class="form-select" id="">
                            <option value="">--pilih--</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="jam_mulai" class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" id="jam_mulai"
                            value="{{ old('jam_mulai') }}">
                        @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="jam_mulai" class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" id="jam_mulai"
                            value="{{ old('jam_mulai') }}">
                        @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-save fs-5"></i>
                    Simpan
                </button>
            </form>
        </div>
    </div>
</x-admin>
