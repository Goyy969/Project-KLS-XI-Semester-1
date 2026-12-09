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

$title = 'Ubah Data Siswa';
include 'layout/header.php';

if (isset($_POST['Ubah'])) {
    if (update_mahasiswa($_POST) > 0) {
        echo "<script>
                alert('Data Siswa Berhasil Diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Siswa Gagal Diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    }
}

$id_mahasiswa = (int)$_GET['id_mahasiswa'];

$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
?>

<div class="content-wrapper">

  <section class="content pt-3">
    <div class="container-fluid">

      <!-- Form dalam kartu -->
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Ubah Data Siswa</h3>
        </div>

        <form action="" method="post" enctype="multipart/form-data">
          <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
          <input type="hidden" name="fotoLama" value="<?= htmlspecialchars($mahasiswa['foto']); ?>">

          <div class="card-body">

            <div class="form-group">
              <label for="nama">Nama Siswa</label>
              <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama siswa....." required value="<?= htmlspecialchars($mahasiswa['nama']); ?>">
            </div>

            <div class="row">
              <div class="form-group col-md-6">
                <label for="prodi">Jurusan</label>
                <select name="prodi" id="prodi" class="form-control" required>
                  <?php $prodi = $mahasiswa['prodi']; ?>
                  <option value="">-- Pilih Jurusan --</option>
                  <option value="Agribisnis Tanaman Pangan dan Holtikultura" <?= $prodi == 'Agribisnis Tanaman Pangan dan Holtikultura' ? 'selected' : null ?>>Agribisnis Tanaman Pangan dan Holtikultura</option>
                  <option value="Agribisnis Pengolahan Pangan Hasil Pertanian" <?= $prodi == 'Agribisnis Pengolahan Pangan Hasil Pertanian' ? 'selected' : null ?>>Agribisnis Pengolahan Pangan Hasil Pertanian</option>
                  <option value="Rekayasa Perangkat Lunak" <?= $prodi == 'Rekayasa Perangkat Lunak' ? 'selected' : null ?>>Rekayasa Perangkat Lunak</option>
                  <option value="Teknik Alat Berat" <?= $prodi == 'Teknik Alat Berat' ? 'selected' : null ?>>Teknik Alat Berat</option>
                  <option value="Teknik Kendaraan Ringan" <?= $prodi == 'Teknik Kendaraan Ringan' ? 'selected' : null ?>>Teknik Kendaraan Ringan</option>
                  <option value="Teknik Sepeda Motor" <?= $prodi == 'Teknik Sepeda Motor' ? 'selected' : null ?>>Teknik Sepeda Motor</option>
                  <option value="Teknik Logistik" <?= $prodi == 'Teknik Logistik' ? 'selected' : null ?>>Teknik Logistik</option>
                </select>
              </div>

              <div class="form-group col-md-6">
                <label for="jk">Jenis Kelamin</label>
                <select name="jk" id="jk" class="form-control" required>
                  <?php $jk = $mahasiswa['jk']; ?>
                  <option value="">-- Pilih Jenis Kelamin --</option>
                  <option value="Laki-Laki" <?= $jk == 'Laki-Laki' ? 'selected' : null ?>>Laki-Laki</option>
                  <option value="Perempuan" <?= $jk == 'Perempuan' ? 'selected' : null ?>>Perempuan</option>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label for="telepon">Telepon</label>
              <input type="number" class="form-control" id="telepon" name="telepon" placeholder="Telepon....." required value="<?= htmlspecialchars($mahasiswa['telepon']); ?>">
            </div>

            <div class="form-group">
              <label for="alamat">Alamat</label>
              <textarea name="alamat" id="alamat"><?= htmlspecialchars($mahasiswa['alamat']); ?></textarea>
            </div>

            <div class="form-group">
              <label for="email">Email</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="email....." required value="<?= htmlspecialchars($mahasiswa['email']); ?>">
            </div>

            <div class="form-group">
              <label for="foto">Foto</label>
              <input type="file" class="form-control-file" id="foto" name="foto" onchange="previewImg()">
              <p class="mt-2 mb-1"><small>Foto saat ini (berganti jika kamu memilih foto baru)</small></p>
              <img src="assets/img/<?= htmlspecialchars($mahasiswa['foto']); ?>" alt="foto" class="img-thumbnail img-preview" width="100px">
            </div>

          </div>

          <div class="card-footer">
            <a href="mahasiswa.php" class="btn btn-secondary btn-sm">Kembali</a>
            <button type="submit" name="Ubah" class="btn btn-primary btn-sm float-right">
              <i class="fas fa-edit"></i> Ubah
            </button>
          </div>
        </form>
      </div>

    </div>
  </section>
</div>

<script>
  // menampilkan preview foto yang dipilih
  function previewImg() {
    const foto = document.querySelector('#foto');
    const imgPreview = document.querySelector('.img-preview');

    if (foto.files.length === 0) {
      return;
    }

    const fileFoto = new FileReader();
    fileFoto.readAsDataURL(foto.files[0]);

    fileFoto.onload = function (e) {
      imgPreview.src = e.target.result;
    };
  }
</script>

<!-- CKEditor + CKFinder untuk kolom alamat (sesuai modul) -->
<script src="https://cdn.ckeditor.com/4.19.0/full/ckeditor.js"></script>
<script>
  if (document.getElementById('alamat') && !CKEDITOR.instances.alamat) {
    CKEDITOR.replace('alamat', {
      versionCheck: false,
      filebrowserBrowseUrl: 'assets/ckfinder/ckfinder.html',
      filebrowserUploadUrl: 'assets/ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
      height: '400px'
    });
  }
</script>

<?php include 'layout/footer.php'; ?>