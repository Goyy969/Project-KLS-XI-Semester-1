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


if ($_SESSION['level'] != 1 and $_SESSION['level'] != 2) {
    echo "<script>
        alert('Perhatian anda tidak punya hak akses');
        document.location.href = 'crud-modal.php';
    </script>";
    exit;
}

$title = 'Ubah Data Barang';
include 'layout/header.php';

$id_barang = (int)$_GET['id_barang'];

$barang = select("SELECT * FROM barang WHERE id_barang = $id_barang")[0];

if (isset($_POST['ubah'])) {
    if (update_barang($_POST) > 0) {
        echo "<script>
                alert('Data Barang Berhasil Diubah');
                document.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Barang Gagal Diubah');
                document.location.href = 'index.php';
              </script>";
    }
}
?>

<div class="content-wrapper">

  <section class="content pt-3">
    <div class="container-fluid">

      <!-- Form dalam kartu -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Ubah Data Barang</h3>
        </div>

        <form action="" method="post">
          <input type="hidden" name="id_barang" value="<?= $barang['id_barang']; ?>">

          <div class="card-body">

            <div class="form-group">
              <label for="nama">Nama Barang</label>
              <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($barang['nama']); ?>" placeholder="Nama Barang..." required>
            </div>

            <div class="form-group">
              <label for="jumlah">Jumlah</label>
              <input type="number" class="form-control" id="jumlah" name="jumlah" value="<?= htmlspecialchars($barang['jumlah']); ?>" placeholder="Jumlah Barang..." required>
            </div>

            <div class="form-group">
              <label for="harga">Harga Barang</label>
              <input type="number" class="form-control" id="harga" name="harga" value="<?= htmlspecialchars($barang['harga']); ?>" placeholder="Harga Barang..." required>
            </div>

          </div>

          <div class="card-footer">
            <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
            <button type="submit" name="ubah" class="btn btn-primary btn-sm float-right">
              <i class="fas fa-edit"></i> Ubah
            </button>
          </div>
        </form>
      </div>

    </div>
  </section>
</div>

<?php include 'layout/footer.php'; ?>