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

$title = 'Detail Data Siswa';
include 'layout/header.php';

$id_mahasiswa = isset($_GET['id_mahasiswa']) ? (int)$_GET['id_mahasiswa'] : 0;

$hasil = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa");


if (!$hasil) {
    echo "<script>
        alert('Data mahasiswa tidak ditemukan');
        document.location.href = 'mahasiswa.php';
    </script>";
    exit;
}

$mahasiswa = $hasil[0];
?>

<div class="content-wrapper">

  <section class="content pt-3">
    <div class="container-fluid">

      <!-- Detail dalam kartu -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Data <?= htmlspecialchars($mahasiswa['nama']); ?></h3>
        </div>

        <div class="card-body">
          <table class="table table-bordered table-striped">
            <tr>
              <td width="30%">Nama</td>
              <td>: <?= htmlspecialchars($mahasiswa['nama']); ?></td>
            </tr>
            <tr>
              <td>Program Studi</td>
              <td>: <?= htmlspecialchars($mahasiswa['prodi']); ?></td>
            </tr>
            <tr>
              <td>Jenis Kelamin</td>
              <td>: <?= htmlspecialchars($mahasiswa['jk']); ?></td>
            </tr>
            <tr>
              <td>Telepon</td>
              <td>: <?= htmlspecialchars($mahasiswa['telepon']); ?></td>
            </tr>
            <tr>
              <td>Alamat</td>
              <td><?= $mahasiswa['alamat']; ?></td>
            </tr>
            <tr>
              <td>Email</td>
              <td>: <?= htmlspecialchars($mahasiswa['email']); ?></td>
            </tr>
            <tr>
              <td>Foto</td>
              <td>
                <a href="assets/img/<?= htmlspecialchars($mahasiswa['foto']); ?>">
                  <img src="assets/img/<?= htmlspecialchars($mahasiswa['foto']); ?>" alt="foto" class="img-fluid img-thumbnail" style="max-width: 250px;">
                </a>
              </td>
            </tr>
          </table>
        </div>

        <div class="card-footer">
          <a href="mahasiswa.php" class="btn btn-secondary btn-sm float-right">Kembali</a>
        </div>
      </div>

    </div>
  </section>
</div>

<?php include 'layout/footer.php'; ?>