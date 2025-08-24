<x-admin>
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">Tambah Wali Murid</h3>
            <form action="{{ url('admin/wali-murid/update', $wali->id) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label for="" class="form-label">Nama</label>
                        <input type="text" class="form-control" name="nama" value="{{ old('nama', $wali->nama) }}"
                            placeholder="Nama">
                    </div>
                    <div class="col-md-6">
                        <label for="" class="form-label">No Handphone</label>
                        <input type="number" class="form-control" name="no_hp"
                            value="{{ old('no_hp', $wali->no_hp) }}" placeholder="No Handphone">
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="" class="form-label">Alamat</label>
                        <input type="text" class="form-control" name="alamat"
                            value="{{ old('alamat', $wali->alamat) }}" placeholder="Alamat">
                    </div>
                    <div class="col-md-6">
                        <label for="" class="form-label">Hubungan</label>
                        <select name="hubungan" class="form-select">
                            <option value="">--Pilih--</option>
                            <option value="ayah" {{ old('hubungan', $wali->hubungan) == 'ayah' ? 'selected' : '' }}>
                                Ayah</option>
                            <option value="ibu" {{ old('hubungan', $wali->hubungan) == 'ibu' ? 'selected' : '' }}>
                                Ibu</option>
                            <option value="wali" {{ old('hubungan', $wali->hubungan) == 'wali' ? 'selected' : '' }}>
                                Wali</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3"><i class="bi bi-save fs-5"> </i>Simpan</button>
            </form>
        </div>
    </div>
</x-admin>
