<x-admin>
    <div class="card">
        <div class="card-body">
            <div class="mb-3">
                <h3 class="card-title">Edit Jadwal</h3>
                <a href="{{ url('admin/jadwal') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
            </div>
            <form action="{{ url('admin/jadwal/update', $jadwal->id) }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="kelas_id" class="form-label">Kelas</label>
                        <select name="kelas_id" class="form-select" id="kelas_id">
                            <option value="">--pilih--</option>
                            @foreach ($kelas as $item)
                                <option value="{{ $item->id }}"
                                    {{ $jadwal->kelas_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->nama_kls }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="mapel_id" class="form-label">Mata Pelajaran</label>
                        <select name="mapel_id" class="form-select" id="mapel_id">
                            <option value="">--pilih--</option>
                            @foreach ($mapel as $item)
                                <option value="{{ $item->id }}"
                                    {{ $jadwal->mapel_id == $item->id ? 'selected' : '' }}>
                                    {{ $item->mapel }}
                                </option>
                            @endforeach
                        </select>
                        @error('mapel_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="hari" class="form-label">Hari</label>
                        <select name="hari" class="form-select" id="hari">
                            <option value="">--pilih--</option>
                            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'] as $h)
                                <option value="{{ $h }}" {{ $jadwal->hari == $h ? 'selected' : '' }}>
                                    {{ $h }}
                                </option>
                            @endforeach
                        </select>
                        @error('hari')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="jam_mulai" class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control" id="jam_mulai"
                            value="{{ old('jam_mulai', $jadwal->jam_mulai) }}">
                        @error('jam_mulai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="jam_selesai" class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control" id="jam_selesai"
                            value="{{ old('jam_selesai', $jadwal->jam_selesai) }}">
                        @error('jam_selesai')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary mt-3">
                    <i class="bi bi-save fs-5"></i> Simpan
                </button>
            </form>
        </div>
    </div>
</x-admin>
