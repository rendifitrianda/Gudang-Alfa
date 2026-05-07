<x-app>
    <div class="card card-info card-outline mb-4">
        <div class="card">
            <div class="card-header">
                <div class="card-title">
                    Add User
                </div>
            </div>
            <div class="card-body">
                <form action="{{ url('user') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" placeholder="Masukkan nama">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Masukkan email">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Masukkan password">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Role</label>
                            <select class="form-select" name="role" aria-label="Default select example">
                                <option selected disabled>Pilih Role</option>
                                <option value="admin">Admin</option>
                                <option value="manager">Manager</option>
                                <option value="staff_gudang">Staff Gudang</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary mt-3">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app>
