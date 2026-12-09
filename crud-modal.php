<?php
session_start();

if (!isset($_SESSION["login"])) {
    echo "<script>
        alert('Login dulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

$title = 'Data Akun';
include 'layout/header.php';
$data_akun = select("SELECT * FROM akun");

$id_akun = $_SESSION['id_akun'];
$data_bylogin = select("SELECT * FROM akun WHERE id_akun = $id_akun");

if (isset($_POST['tambah'])) {
    if (create_akun($_POST) > 0) {
        echo "<script>
                alert('Data Akun Berhasil Ditambahkan');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Akun Gagal Ditambahkan');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}


if (isset($_POST['ubah'])) {
    if (update_akun($_POST) > 0) {
        echo "<script>
                alert('Data Akun Berhasil Diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Akun Gagal Diubah');
                document.location.href = 'crud-modal.php';
              </script>";
    }
}

?>

<div class="content-wrapper">

  <section class="content pt-3">
    <div class="container-fluid">

      <!-- Tabel dalam kartu -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-solid fa-user"></i> Tabel Data Akun</h3>
        </div>
        <div class="card-body">

          <?php if ($_SESSION['level'] == 1) : ?>
            <button type="button" class="btn btn-primary btn-sm mb-2" data-toggle="modal" data-target="#modalTambah">
              <i class="fas fa-plus-circle"></i> Tambah
            </button>
          <?php endif; ?>

          <style>
            .table th, .table td {
              text-align: center;
              vertical-align: middle;
            }
          </style>

          <table id="example" class="table table-bordered table-striped mt-3">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php if ($_SESSION['level'] == 1) : ?>
                <?php foreach ($data_akun as $akun) : ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $akun['nama']; ?></td>
                    <td><?= $akun['username']; ?></td>
                    <td><?= $akun['email']; ?></td>
                    <td>Password Ter-enkripsi</td>
                    <td width="20%" class="text-center text-nowrap">
                      <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalUbah<?= $akun['id_akun']; ?>"><i class="fas fa-edit fa-fw"></i> Ubah</button>
                      <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#modalHapus<?= $akun['id_akun']; ?>"><i class="fas fa-trash fa-fw"></i> Hapus</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else : ?>
                <!-- tampil data berdasarkan user login -->
                <?php foreach ($data_bylogin as $akun) : ?>
                  <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $akun['nama']; ?></td>
                    <td><?= $akun['username']; ?></td>
                    <td><?= $akun['email']; ?></td>
                    <td>Password Ter-enkripsi</td>
                    <td width="20%" class="text-center text-nowrap">
                      <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalUbah<?= $akun['id_akun']; ?>"><i class="fas fa-edit fa-fw"></i> Ubah</button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>

        </div>
      </div>

    </div>
  </section>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-primary">
        <h5 class="modal-title" id="modalTambahLabel">Tambah Akun</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <form action="" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" name="nama" id="nama" class="form-control" required>
          </div>

          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" name="username" id="username" class="form-control" required>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" class="form-control" required>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" class="form-control" required minlength="6">
          </div>

          <div class="form-group">
            <label for="level">Level</label>
            <select name="level" id="level" class="form-control" required>
              <option value="">-- pilih level --</option>
              <option value="1">Admin</option>
              <option value="2">Operator Barang</option>
              <option value="3">Operator Mahasiswa</option>
            </select>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
          <button type="submit" name="tambah" class="btn btn-primary">Tambah</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Hapus -->
<?php foreach ($data_akun as $akun) : ?>
<div class="modal fade" id="modalHapus<?= $akun['id_akun']; ?>" tabindex="-1" aria-labelledby="modalHapusLabel<?= $akun['id_akun']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalHapusLabel<?= $akun['id_akun']; ?>">Hapus Akun</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p>Yakin Ingin Menghapus Data Akun : <?= $akun['nama']; ?> ?</p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <a href="hapus-akun.php?id_akun=<?= $akun['id_akun']; ?>" class="btn btn-danger">Hapus</a>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<!-- Modal Ubah -->
<?php foreach ($data_akun as $akun) : ?>
<div class="modal fade" id="modalUbah<?= $akun['id_akun']; ?>" tabindex="-1" aria-labelledby="modalUbahLabel<?= $akun['id_akun']; ?>" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title" id="modalUbahLabel<?= $akun['id_akun']; ?>">Ubah Akun</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="" method="post">
          <input type="hidden" name="id_akun" value="<?= $akun['id_akun']; ?>">

          <div class="form-group">
            <label for="nama<?= $akun['id_akun']; ?>">Nama</label>
            <input type="text" name="nama" id="nama<?= $akun['id_akun']; ?>" class="form-control" value="<?= $akun['nama']; ?>" required>
          </div>

          <div class="form-group">
            <label for="username<?= $akun['id_akun']; ?>">Username</label>
            <input type="text" name="username" id="username<?= $akun['id_akun']; ?>" class="form-control" value="<?= $akun['username']; ?>" required>
          </div>

          <div class="form-group">
            <label for="email<?= $akun['id_akun']; ?>">Email</label>
            <input type="email" name="email" id="email<?= $akun['id_akun']; ?>" class="form-control" value="<?= $akun['email']; ?>" required>
          </div>

          <div class="form-group">
            <label for="password<?= $akun['id_akun']; ?>">Password <small>(Masukkan password baru/lama)</small></label>
            <input type="password" name="password" id="password<?= $akun['id_akun']; ?>" class="form-control" required minlength="6">
          </div>

          <?php if ($_SESSION['level'] == 1) : ?>
            <div class="form-group">
              <label for="level<?= $akun['id_akun']; ?>">Level</label>
              <select name="level" id="level<?= $akun['id_akun']; ?>" class="form-control" required>
                <?php $level = $akun['level']; ?>
                <option value="1" <?= $level == '1' ? 'selected' : null ?>>Admin</option>
                <option value="2" <?= $level == '2' ? 'selected' : null ?>>Operator Barang</option>
                <option value="3" <?= $level == '3' ? 'selected' : null ?>>Operator Mahasiswa</option>
              </select>
            </div>
          <?php else : ?>
            <input type="hidden" name="level" value="<?= $akun['level']; ?>">
          <?php endif; ?>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
            <button type="submit" name="ubah" class="btn btn-success">Ubah</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
<?php endforeach; ?>

<?php include 'layout/footer.php'; ?>