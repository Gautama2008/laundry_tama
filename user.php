<?php 
include 'header.php'; 
include 'koneksi.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-normal text-secondary mb-0">Manajemen User</h3>
    <button class="btn btn-primary fw-medium px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahUser" style="border-radius: 6px; font-size: 14px;">+ Tambah User Baru</button>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 8px;">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th width="30%">Nama</th>
                        <th width="25%">Username</th>
                        <th width="20%">Role</th>
                        <th width="20%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $query = mysqli_query($conn, "SELECT * FROM tb_user");
                    while($data = mysqli_fetch_array($query)){
                        // Atur warna badge
                        $badge_class = 'bg-primary';
                        if($data['role'] == 'kasir') $badge_class = 'bg-success';
                        if($data['role'] == 'owner') $badge_class = 'bg-warning text-dark';
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><?php echo $data['nama']; ?></td>
                        <td><?php echo $data['username']; ?></td>
                        <td><span class="badge <?php echo $badge_class; ?> px-2 py-1" style="border-radius: 4px; font-weight: 600; font-size: 12px;"><?php echo ucfirst($data['role']); ?></span></td>
                        <td>
                            <button type="button" class="btn btn-outline-warning btn-aksi text-warning" data-bs-toggle="modal" data-bs-target="#modalEdit<?php echo $data['id']; ?>" style="border-color: #f6c23e;"><i class="bi bi-pencil"></i></button>
                            <a href="user_aksi.php?aksi=hapus&id=<?php echo $data['id']; ?>" class="btn btn-outline-danger btn-aksi text-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')" style="border-color: #e74a3b;"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>

                    <!-- Modal Edit -->
                    <div class="modal fade" id="modalEdit<?php echo $data['id']; ?>" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form action="user_aksi.php?aksi=edit" method="POST">
                            <div class="modal-header">
                              <h5 class="modal-title" id="modalEditLabel">Edit User</h5>
                              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                              <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
                              <div class="mb-3">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" name="nama" value="<?php echo $data['nama']; ?>" required>
                              </div>
                              <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" value="<?php echo $data['username']; ?>" required>
                              </div>
                              <div class="mb-3">
                                <label class="form-label">Password <small class="text-muted">(Kosongkan jika tidak diubah)</small></label>
                                <input type="password" class="form-control" name="password">
                              </div>
                              <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select class="form-select" name="role" required>
                                    <option value="admin" <?php if($data['role'] == 'admin') echo 'selected'; ?>>Admin</option>
                                    <option value="kasir" <?php if($data['role'] == 'kasir') echo 'selected'; ?>>Kasir</option>
                                    <option value="owner" <?php if($data['role'] == 'owner') echo 'selected'; ?>>Owner</option>
                                </select>
                              </div>
                              <div class="mb-3">
                                <label class="form-label">Outlet</label>
                                <select class="form-select" name="id_outlet" required>
                                    <?php 
                                    $query_outlet = mysqli_query($conn, "SELECT * FROM tb_outlet");
                                    while($data_outlet = mysqli_fetch_array($query_outlet)){
                                    ?>
                                    <option value="<?php echo $data_outlet['id']; ?>" <?php if($data['id_outlet'] == $data_outlet['id']) echo 'selected'; ?>><?php echo $data_outlet['nama']; ?></option>
                                    <?php } ?>
                                </select>
                              </div>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                              <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="user_aksi.php?aksi=tambah" method="POST">
        <div class="modal-header">
          <h5 class="modal-title" id="modalTambahLabel">Tambah User Baru</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Username</label>
            <input type="text" class="form-control" name="username" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" class="form-control" name="password" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Role</label>
            <select class="form-select" name="role" required>
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
                <option value="owner">Owner</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Outlet</label>
            <select class="form-select" name="id_outlet" required>
                <?php 
                $query_outlet = mysqli_query($conn, "SELECT * FROM tb_outlet");
                while($data_outlet = mysqli_fetch_array($query_outlet)){
                ?>
                <option value="<?php echo $data_outlet['id']; ?>"><?php echo $data_outlet['nama']; ?></option>
                <?php } ?>
            </select>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
