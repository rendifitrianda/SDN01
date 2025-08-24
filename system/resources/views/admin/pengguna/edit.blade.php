<x-admin>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title"> <i class="bi bi-person-plus-fill"></i> Tambah Data Pengguna</h5>
            <div class="mb-4">
                <a href="{{ url('admin/pengguna') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left-circle"></i> Kembali
                </a>
            </div>
            <!-- Multi Columns Form -->
            <form action="{{ url('admin/pengguna/update', $user->id) }}" method="POST" class="row g-3">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label for="inputName5" class="form-label">Nama</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama"
                            value="{{ old('nama', $user->nama) }}">
                        @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="inputName5" class="form-label">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                            value="{{ old('email', $user->email) }}">
                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="role" class="form-label">Role</label>
                        <select class="form-select @error('role') is-invalid @enderror" name="role">
                            <option value="">-- Pilih -- </option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>ADMIN
                            </option>
                            <option value="guru" {{ old('role', $user->role) == 'guru' ? 'selected' : '' }}>GURU
                            </option>
                            <option value="wali" {{ old('role', $user->role) == 'wali' ? 'selected' : '' }}>WALI
                            </option>
                            <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>SISWA
                            </option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            name="password" id="password" value="{{ old('password', $user->password) }}">

                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary mt-3 col-md-8">Submit</button>
                    </div>
                </div>
            </form><!-- End Multi Columns Form -->

        </div>
    </div>
</x-admin>
