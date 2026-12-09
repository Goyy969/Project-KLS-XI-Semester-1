<?php
session_start();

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

$title = 'Data Barang';
include 'layout/header.php';

if (isset($_POST['filter'])) {
    $tgl_awal  = mysqli_real_escape_string($db, $_POST['tgl_awal']) . " 00:00:00";
    $tgl_akhir = mysqli_real_escape_string($db, $_POST['tgl_akhir']) . " 23:59:59";

    // query filter data
    $data_barang = select("SELECT * FROM barang WHERE tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir' ORDER BY id_barang DESC");
} else {
    
    $jumlahDataPerhalaman = 2;
    $jumlahData     = count(select("SELECT * FROM barang"));
    $jumlahHalaman  = ceil($jumlahData / $jumlahDataPerhalaman);
    $halamanAktif   = isset($_GET['halaman']) ? (int)$_GET['halaman'] : 1;
    if ($halamanAktif < 1) { $halamanAktif = 1; }
    $awalData       = ($jumlahDataPerhalaman * $halamanAktif) - $jumlahDataPerhalaman;

    $data_barang = select("SELECT * FROM barang ORDER BY id_barang DESC LIMIT $awalData, $jumlahDataPerhalaman");
}
?>

<div class="content-wrapper">

  <section class="content pt-3">
    <div class="container-fluid">
      <div class="row">

        <div class="col-lg-3 col-6">
          <div class="small-box bg-info">
            <div class="inner"><h3>150</h3><p>New Orders</p></div>
            <div class="icon"><i class="ion ion-bag"></i></div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-success">
            <div class="inner"><h3>53<sup style="font-size: 20px">%</sup></h3><p>Bounce Rate</p></div>
            <div class="icon"><i class="ion ion-stats-bars"></i></div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-warning">
            <div class="inner"><h3>44</h3><p>User Registrations</p></div>
            <div class="icon"><i class="ion ion-person-add"></i></div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <div class="col-lg-3 col-6">
          <div class="small-box bg-danger">
            <div class="inner"><h3>65</h3><p>Unique Visitors</p></div>
            <div class="icon"><i class="ion ion-pie-graph"></i></div>
            <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
          </div>
        </div>

      </div>

      <!-- Tabel dalam kartu -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title"><i class="fas fa-solid fa-list"></i> Tabel Data Barang</h3>
        </div>
        <div class="card-body">
          <a href="tambah-barang.php" class="btn btn-primary btn-sm mb-2"><i class="fas fa-plus-circle"></i> Tambah</a>

          <button type="button" class="btn btn-success btn-sm mb-2" data-toggle="modal" data-target="#modalFilter">
            <i class="fas fa-search"></i> Filter Data
          </button>

          <?php if (isset($_POST['filter'])) : ?>
            <a href="index.php" class="btn btn-secondary btn-sm mb-2">Tampilkan Semua</a>
          <?php endif; ?>

          <table id="example" class="table table-bordered table-striped mt-3" id="table">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Barcode</th>
                <th>Tanggal</th>
                <th>Aksi</th> 
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; ?>
              <?php foreach ($data_barang as $barang) : ?>
                <tr>
                  <td><?= $no++; ?></td>
                  <td><?= $barang['nama']; ?></td>
                  <td><?= $barang['jumlah']; ?></td>
                  <td>Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
                  <td>
                    <img alt="barcode" src="barcode.php?codetype=Code128&size=15&text=<?= $barang['barcode']; ?>&print=true" />
                  </td>
                  <td><?= date("d/m/Y", strtotime($barang['tanggal'])); ?></td>
                  <td width="15%" class="text-center text-nowrap">
                    <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-success btn-sm"><i class="fas fa-edit fa-fw"></i> Ubah</a>
                    <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin Data Barang Akan Dihapus ?')"><i class="fas fa-trash fa-fw"></i> Hapus</a>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>

          
          <?php if (!isset($_POST['filter'])) : ?>
          <div class="mt-2 justify-content-end d-flex">
            <nav aria-label="Page navigation example">
              <ul class="pagination">

                <?php if ($halamanAktif > 1) : ?>
                  <li class="page-item">
                    <a class="page-link" href="?halaman=<?= $halamanAktif - 1; ?>" aria-label="Previous">
                      <span aria-hidden="true">&laquo;</span>
                    </a>
                  </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $jumlahHalaman; $i++) : ?>
                  <?php if ($i == $halamanAktif) : ?>
                    <li class="page-item active"><a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a></li>
                  <?php else : ?>
                    <li class="page-item"><a class="page-link" href="?halaman=<?= $i; ?>"><?= $i; ?></a></li>
                  <?php endif; ?>
                <?php endfor; ?>

                <?php if ($halamanAktif < $jumlahHalaman) : ?>
                  <li class="page-item">
                    <a class="page-link" href="?halaman=<?= $halamanAktif + 1; ?>" aria-label="Next">
                      <span aria-hidden="true">&raquo;</span>
                    </a>
                  </li>
                <?php endif; ?>

              </ul>
            </nav>
          </div>
          <?php endif; ?>

        </div>
      </div>

    </div>
  </section>
</div>

<!-- Modal Filter -->
<div class="modal fade" id="modalFilter" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success">
        <h5 class="modal-title" id="exampleModalLabel"><i class="fas fa-search"></i> Filter Data</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="" method="post">
          <div class="form-group">
            <label for="tgl_awal">Tanggal Awal</label>
            <input type="date" name="tgl_awal" id="tgl_awal" class="form-control" required>
          </div>

          <div class="form-group">
            <label for="tgl_akhir">Tanggal Akhir</label>
            <input type="date" name="tgl_akhir" id="tgl_akhir" class="form-control" required>
          </div>

          <div class="modal-footer">
            <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-success btn-sm" name="filter">Submit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include 'layout/footer.php'; ?>