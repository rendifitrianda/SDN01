<x-admin>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title"><i class="bi bi-person-plus-fill"></i> Tambah Data Siswa</h3>
            <div class="mb-3">
                <a href="{{ url('admin/siswa') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
            </div>
            <form action="{{ url('admin/siswa/store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-4">
                        <label for="" class="form-label">Nama</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama"
                            value="{{ old('nama') }}" placeholder="Nama">
                        @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="" class="form-label">NIS</label>
                        <input type="text" class="form-control @error('nis') is-invalid @enderror" name="nis" value="{{ old('nis') }}"
                            placeholder="NIS">
                        @error('nis')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="" class="form-label">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                            <option value="">--Pilih--</option>
                            <option value="laki-laki" {{ old('jenis_kelamin') == 'laki-laki' ? 'selected' : '' }}>
                                Laki-laki</option>
                            <option value="perempuan" {{ old('jenis_kelamin') == 'perempuan' ? 'selected' : '' }}>
                                Perempuan
                            </option>
                        </select>
                        @error('jenis_kelamin')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-4">
                        <label for="" class="form-label">Tempat Lahir</label>
                        <input type="text" class="form-control @error('tempat_lahir') is-invalid @enderror" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                            placeholder="Tempat Lahir">
                        @error('tempat_lahir')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="" class="form-label">Tanggal Lahir</label>
                        <input type="date" class="form-control @error('tanggal_lahir') is-invalid @enderror" name="tanggal_lahir"
                            value="{{ old('tanggal_lahir') }}">
                        @error('tanggal_lahir')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="" class="form-label">Alamat</label>
                        <input type="text" class="form-control @error('alamat') is-invalid @enderror" name="alamat" value="{{ old('alamat') }}"
                            placeholder="Alamat">
                        @error('alamat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="" class="form-label">Wali Murid</label>
                        <select name="wali_murid_id" class="form-select @error('wali_murid_id') is-invalid @enderror">
                            <option value="">--pilih--</option>
                            @foreach ($walimurid as $w)
                                <option
                                    value="{{ $w->id }} {{ old('wali_murid_id') == $w->id ? 'selected' : '' }}">
                                    {{ $w->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('wali_murid_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="" class="form-label">Kelas</label>
                        <select name="kelas_id" class="form-select @error('kelas_id') is-invalid @enderror">
                            <option value="">--Pilih--</option>
                            @foreach ($kelas as $k)
                                <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kls }}
                                </option>
                            @endforeach
                        </select>
                        @error('kelas_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-save fs-5"> </i>Simpan</button>
            </form>
        </div>
    </div>
</x-admin>
