<?php

session_start();

// membatasi halaman sebelum login
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('Login dulu');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// membatasi halaman sesuai user login
if ($_SESSION["level"] != 1 and $_SESSION["level"] != 2) {
    echo "<script>
            alert('perhatian anda tidakmemiliki akses');
            document.location.href = 'crud-modal.php';
          </script>";
    exit;
}

$title = 'Daftar Barang';

include "layout/header.php";

$data_barang = select("SELECT * FROM barang ORDER BY id_barang ASC");

?>

<!-- / .row -->
  <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">DataTable with minimal features & hover style</h3>
              </div>
            <!-- /.card-header -->
            <div class="card-body">
                <a href="tambah-barang.php" class="btn btn-primary btn-sm mb-2"><i class="fas fa-plus"></i> Tambah Barang</a>
            <table id="example2" class="table table-bordered table-hover">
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

            <td class="text-center">
                <img alt="barcode" src="barcode.php?codetype=Code128&size=15&text=<?= $barang['barcode']; ?>&print=true">
            </td>
            
            <td><?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?></td>
            <td width="15%" class="text-center">
                <a href="ubah-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-success">Ubah</a>
                <a href="hapus-barang.php?id_barang=<?= $barang['id_barang']; ?>" class="btn btn-danger" onclick="return confirm('Yakin Data Barang Akan Dihapus');">Hapus</a>
            </td>
        </tr>

        <?php endforeach; ?>

    </tbody>
            </table>
        </div>
        <!-- /.card-body -->
        </div>
        <!-- /.card -->
        </div>
    </div>

<?php include "layout/footer.php"; ?>