<?php
session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
        alert('Login dulu!');
        document.location.href = 'login.php';
    </script>";
    exit;
}

// hanya level 1 dan 3 yang boleh membuka halaman ini
if ($_SESSION['level'] != 1 and $_SESSION['level'] != 3) {
    echo "<script>
        alert('Perhatian anda tidak punya hak akses');
        document.location.href = 'crud-modal.php';
    </script>";
    exit;
}

$title = 'Data Siswa';
include 'layout/header.php';

$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC");
?>

<div class="content-wrapper">

  <section class="content pt-3">
    <div class="container-fluid">


       <div class="card">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-solid fa-users"></i> Tabel Data Siswa</h3>
        </div>
        <div class="card-body">
          <a href="tambah-mahasiswa.php" class="btn btn-primary btn-sm mb-2"><i class="fas fa-plus-circle"></i> Tambah</a>
          <a href="download-excel-mahasiswa.php" class="btn btn-success btn-sm mb-2"><i class="fas fa-file-excel"></i> Download Excel</a>
          <a href="download-pdf-mahasiswa.php" class="btn btn-danger btn-sm mb-2"><i class="fas fa-file-pdf"></i> Download PDF</a>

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
                <th>Jurusan</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Alamat</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach ($data_mahasiswa as $mahasiswa) : ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $mahasiswa['nama']; ?></td>
                  <td><?= $mahasiswa['prodi']; ?></td>
                  <td><?= $mahasiswa['jk']; ?></td>
                  <td><?= $mahasiswa['telepon']; ?></td>
                  <td><?= $mahasiswa['alamat']; ?></td>
                  <td width="20%" class="text-center text-nowrap">
                    <a href="detail-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-secondary btn-sm"><i class="fas fa-eye fa-fw"></i> Detail</a>
                    <a href="ubah-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-success btn-sm"><i class="fas fa-edit fa-fw"></i> Ubah</a>
                    <a href="hapus-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin Data Mahasiswa Akan Dihapus ?')"><i class="fas fa-trash fa-fw"></i> Hapus</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

        </div>
      </div>

    </div>
  </section>
</div>

<?php include 'layout/footer.php'; ?>