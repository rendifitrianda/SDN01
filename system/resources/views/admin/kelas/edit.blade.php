<x-admin>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">Kelas</h3>
            <div class="mb-3">
                <a href="{{ url('admin/kelas') }}" class="btn btn-primary"><i class="bi bi-arrow-left-circle"></i>
                    Kembali</a>
            </div>
            <form action="{{ url('admin/kelas/update', $kelas->id) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label for="" class="form-label">Nama Kelas</label>
                        <input type="text" class="form-control @error('nama_kls') is-invalid @enderror"
                            name="nama_kls" value="{{ old('nama_kls', $kelas->nama_kls) }}" placeholder="Nama Kelas">
                        @error('nama_kls')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="" class="form-label">Tingkat Kelas</label>
                        <input type="text" class="form-control @error('tingkat') is-invalid @enderror" name="tingkat"
                            value="{{ old('tingkat', $kelas->tingkat) }}" placeholder="Tingkat Kelas">
                        @error('tingkat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-12">
                            <label for="" class="form-label">Wali Kelas</label>
                            <select name="guru_id" class="form-select @error('guru_id') is-invalid @enderror">
                                <option value="">--Pilih Wali Kelas--</option>
                                @foreach ($guru as $wali)
                                    <option value="{{ $wali->id }}"
                                        {{ old('wali_kelas_id', $kelas->guru_id) == $wali->id ? 'selected' : '' }}>
                                        {{ $wali->nama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('guru_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-save fs-5"></i>
                    Simpan
                </button>
            </form>
        </div>
    </div>
</x-admin>
