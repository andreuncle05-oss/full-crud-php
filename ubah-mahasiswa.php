<?php 

session_start();

$title = 'ubah Mahasiswa';

include "layout/header.php";
require_once "config/app.php";

if (isset($_POST['ubah'])) {
    if (update_mahasiswa($_POST) > 0) {
        echo "<script>
                 alert ('Data Mahasiswa Berhasil Diubahkan');
                 document.location.href = 'mahasiswa.php';
        </script>";
    } else {
        echo "<script>
                 alert('Data Mahasiswa Gagal Diubahkan');
                 document.location.href = 'mahasiswa.php';
                </script>";
    }
}

// ambil id mahasiswa dari url
$id_mahasiswa = (int) $_GET['id_mahasiswa'];


//quer ambil data mahasiswa
$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa") [0];

?>
<div class="content-wrapper">
    <div class="container mt-5">
        <h1>ubah Data Mahasiswa</h1>
        <hr>
     <form action="" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">
        <input type="hidden" name="fotoLama"     value="<?= $mahasiswa['foto']; ?>">
            
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Mahasiswa</label>
                <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan Nama Mahasiswa" required value ="<?= $mahasiswa['nama']; ?>">
            </div>

            <div class="row">
            <div class="nb-3 col-6">
                <label for="prodi" class="form-label">Program Studi</label>
                <select name="prodi" id="prodi" class="form-control" required>
                    <?php $prodi = $mahasiswa['prodi']; ?>
                    <option value="Teknik Informatika" <?= $prodi == 'Teknik Informatika' ? 'selected' :  null ?>>Teknik Informatika</option>
                    <option value="Teknik Mesin" <?= $prodi == 'Teknik Mesin' ? 'selected' :  null ?>>Teknik Mesin</option>
                    <option value="Teknik Listrik" <?= $prodi == 'Teknik Listrik' ? 'selected' :  null ?>>Teknik Listrik</option>
                </select>
            </div>

            <div class="nb-3 col-6">
                <label for="jk" class="form-label">Jenis Kelamin</label>
                <select name="jk" id="prodi" class="form-control" required>
                    <?php $jk = $mahasiswa['jk']; ?>
                    <option value="Laki-laki" <?= $jk == 'Laki-laki' ? 'selected' : null?>>Laki-laki</option>
                    <option value="Perempuan" <?= $jk == 'Perempuan' ? 'selected' : null?>>Perempuan</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="telepon" class="form-label">Telepon</label>
                <input type="number" class="form-control" id="telepon" name="telepon" placeholder="Masukan No Telepon" required value="<?= $mahasiswa['telepon']; ?>">
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea name="alamat" id="alamat"><?= $mahasiswa['alamat']; ?></textarea>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control" id="email" name="email" placeholder=" Masukan Email" required value="<?= $mahasiswa['email']; ?>">
            </div>

            <div class="mb-3">
                <label for="foto" class="form-label">Foto</label>
                <input type="file" class="form-control" id="foto" name="foto" placeholder="Foto">
                <p>
                    <small>Gambar Sebelumnnya</small>
                </p>
                <img src="assets/img/<?= $mahasiswa['foto']; ?>" alt="foto" width="100px">
            </div>

            <button type="submit" name="ubah" class="btn btn-primary" style="float: right;"> <i class="fas fa-plus"></i> ubah </button>
    </form>

    </div>
</div>

<?php include "layout/footer.php"; ?>