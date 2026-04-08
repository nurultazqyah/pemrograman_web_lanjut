<?php
session_start();
if (!isset($_SESSION['data_buah'])) {
    $_SESSION['data_buah'] = [];
}

// Fitur Hapus
if (isset($_GET['action']) && $_GET['action'] == 'hapus') {
    $id_hapus = $_GET['id'];
    foreach ($_SESSION['data_buah'] as $k => $v) {
        if ($v['id'] == $id_hapus) {
            unset($_SESSION['data_buah'][$k]);
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Fitur Simpan (Tambah & Update)
if (isset($_POST['simpan_data'])) {
    $id_form = $_POST['id_buah'];
    $nama    = $_POST['nama'];
    $harga   = $_POST['harga'];

    if ($id_form == "") {
        // Input Baru
        $_SESSION['data_buah'][] = [
            'id' => time(),
            'nama' => $nama,
            'harga' => $harga
        ];
    } else {
        // Update data lama
        foreach ($_SESSION['data_buah'] as $key => $val) {
            if ($val['id'] == $id_form) {
                $_SESSION['data_buah'][$key]['nama'] = $nama;
                $_SESSION['data_buah'][$key]['harga'] = $harga;
            }
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// Ambil data buat diedit
$e_id = ""; $e_nama = ""; $e_harga = "";
if (isset($_GET['action']) && $_GET['action'] == 'edit') {
    foreach ($_SESSION['data_buah'] as $b) {
        if ($b['id'] == $_GET['id']) {
            $e_id = $b['id'];
            $e_nama = $b['nama'];
            $e_harga = $b['harga'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tugas II Pemrograman Web Lanjut</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <style>
        body { padding: 40px; background-color: #f4f4f4; }
        .box-putih { background: #fff; padding: 25px; border-radius: 5px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        h2 { text-transform: uppercase; font-weight: bold; color: #333; }
        
        /* Styling Header Card sesuai Gambar */
        .card-header-custom {
            background-color: #007bff; /* Biru untuk input */
            color: white;
            padding: 10px 15px;
            font-weight: bold;
        }
        .card-header-table {
            background-color: #212529; /* Hitam untuk tabel */
            color: white;
            padding: 10px 15px;
            font-weight: bold;
        }
        .form-control-custom { border-radius: 5px; }
        .btn-simpan { background-color: #1e4d2b; border: none; color: white; }
        .btn-simpan:hover { background-color: #14351d; color: white; }
    </style>
</head>
<body>

<div class="container box-putih">
    <h2 class="text-center mb-5">TUGAS II PEMROGRAMAN WEB LANJUT</h2>

    <div class="card mb-4">
        <div class="card-header-custom">
            Fungsi CRUD (Input Data)
        </div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <input type="hidden" name="id_buah" value="<?= $e_id ?>">
                <div class="col-md-5">
                    <input type="text" name="nama" class="form-control" placeholder="Nama Buah" value="<?= $e_nama ?>" required>
                </div>
                <div class="col-md-5">
                    <input type="number" name="harga" class="form-control" placeholder="Harga (Contoh: 20.000)" value="<?= $e_harga ?>" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="simpan_data" class="btn btn-simpan w-100">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header-table">
            Table (Dengan DataTable)
        </div>
        <div class="card-body">
            <table id="tabel_kita" class="table table-bordered table-hover mt-3">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Buah</th>
                        <th>Harga per KG</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($_SESSION['data_buah'] as $row) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['nama']) ?></td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td>
                            <a href="?action=edit&id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                            <a href="?action=hapus&id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#tabel_kita').DataTable({
            "language": {
                "lengthMenu": "Show _MENU_ entries",
                "search": "Search:"
            }
        });
    });
</script>

</body>
</html>
