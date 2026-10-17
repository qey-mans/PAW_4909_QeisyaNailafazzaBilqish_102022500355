<?php

$koneksi = mysqli_connect("localhost", "root", "", "db_coach");
if (mysqli_connect_errno()) {
    echo "Koneksi database gagal: " . mysqli_connect_error();
}

if (isset($_GET['hapus'])) {
    $id_hapus = $_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM coaches WHERE id = '$id_hapus'");
    header("Location: index.php");
    exit;
}


if (isset($_POST['simpan'])) {
    $nama          = $_POST['nama'];
    $no_lisensi    = $_POST['no_lisensi'];
    $cabor         = $_POST['cabor'];
    $tarif_per_jam = $_POST['tarif_per_jam'];
    $no_hp         = $_POST['no_hp'];

    mysqli_query($koneksi, "INSERT INTO coaches (nama, no_lisensi, cabor, tarif_per_jam, no_hp) 
                            VALUES ('$nama', '$no_lisensi', '$cabor', '$tarif_per_jam', '$no_hp')");
    header("Location: index.php");
    exit;
}


if (isset($_POST['update'])) {
    $id            = $_POST['id'];
    $nama          = $_POST['nama'];
    $no_lisensi    = $_POST['no_lisensi'];
    $cabor         = $_POST['cabor'];
    $tarif_per_jam = $_POST['tarif_per_jam'];
    $no_hp         = $_POST['no_hp'];

    mysqli_query($koneksi, "UPDATE coaches SET 
                            nama = '$nama', 
                            no_lisensi = '$no_lisensi', 
                            cabor = '$cabor', 
                            tarif_per_jam = '$tarif_per_jam', 
                            no_hp = '$no_hp' 
                            WHERE id = '$id'");
    header("Location: index.php");
    exit;
}


$is_edit = false;
$nama_val = "";
$no_lisensi_val = "";
$cabor_val = "";
$tarif_val = "";
$no_hp_val = "";
$id_edit = "";

if (isset($_GET['edit'])) {
    $is_edit = true;
    $id_edit = $_GET['edit'];
    $ambil = mysqli_query($koneksi, "SELECT * FROM coaches WHERE id = '$id_edit'");
    $d_edit = mysqli_fetch_array($ambil);

    if ($d_edit) {
        $nama_val       = $d_edit['nama'];
        $no_lisensi_val = $d_edit['no_lisensi'];
        $cabor_val      = $d_edit['cabor'];
        $tarif_val      = $d_edit['tarif_per_jam'];
        $no_hp_val      = $d_edit['no_hp'];
    }
}


$cabor_filter = isset($_GET['cabor']) ? $_GET['cabor'] : '';
if ($cabor_filter != '') {
    $query_data = mysqli_query($koneksi, "SELECT * FROM coaches WHERE cabor = '$cabor_filter' ORDER BY id DESC");
} else {
    $query_data = mysqli_query($koneksi, "SELECT * FROM coaches ORDER BY id DESC");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pengelolaan Data Instruktur &amp; Coach Venue</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Data Instruktur &amp; Pelatih Mitra Venue</h2>

    <div class="form-box">
        <h3><?php echo $is_edit ? "Edit Data Coach" : "Tambah Coach Baru"; ?></h3>

        <form method="POST" action="index.php">
            <?php if ($is_edit): ?>
                <input type="hidden" name="id" value="<?php echo $id_edit; ?>">
            <?php endif; ?>

            <div class="form-grid">
                <div class="form-group">
                    <label>Nama Lengkap Coach:</label>
                    <input type="text" name="nama" required value="<?php echo $nama_val; ?>" placeholder="Contoh: Budi Santoso, S.Pd">
                </div>

                <div class="form-group">
                    <label>Nomor Lisensi Resmi:</label>
                    <input type="text" name="no_lisensi" required value="<?php echo $no_lisensi_val; ?>" placeholder="Contoh: AFC-FUT-LV1-2024">
                </div>

                <div class="form-group">
                    <label>Cabang Olahraga:</label>
                    <select name="cabor" required>
                        <option value="">-- Pilih Cabor --</option>
                        <option value="Futsal" <?php if($cabor_val == 'Futsal') echo 'selected'; ?>>Futsal</option>
                        <option value="Bulu Tangkis" <?php if($cabor_val == 'Bulu Tangkis') echo 'selected'; ?>>Bulu Tangkis</option>
                        <option value="Bola Basket" <?php if($cabor_val == 'Bola Basket') echo 'selected'; ?>>Bola Basket</option>
                        <option value="Tenis Lapangan" <?php if($cabor_val == 'Tenis Lapangan') echo 'selected'; ?>>Tenis Lapangan</option>
                        <option value="Renang" <?php if($cabor_val == 'Renang') echo 'selected'; ?>>Renang</option>
                        <option value="Bola Voli" <?php if($cabor_val == 'Bola Voli') echo 'selected'; ?>>Bola Voli</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tarif Sewa / Jam (Rp):</label>
                    <input type="number" name="tarif_per_jam" required value="<?php echo $tarif_val; ?>" placeholder="150000">
                </div>

                <div class="form-group">
                    <label>No HP / WhatsApp:</label>
                    <input type="text" name="no_hp" required value="<?php echo $no_hp_val; ?>" placeholder="08123456789">
                </div>
            </div>

            <div style="margin-top: 10px;">
                <?php if ($is_edit): ?>
                    <button type="submit" name="update" class="btn btn-update">Simpan Perubahan</button>
                    <a href="index.php" class="btn btn-batal">Batal</a>
                <?php else: ?>
                    <button type="submit" name="simpan" class="btn btn-simpan">+ Simpan Data</button>
                <?php endif; ?>
            </div>
        </form>
    </div>

    
    <div class="filter-box">
        <form method="GET" action="index.php" style="display:flex; align-items:center; gap:10px;">
            <label><strong>Filter Cabang Olahraga:</strong></label>
            <select name="cabor" onchange="this.form.submit()">
                <option value="">-- Semua Cabor --</option>
                <option value="Futsal" <?php if($cabor_filter == 'Futsal') echo 'selected'; ?>>Futsal</option>
                <option value="Bulu Tangkis" <?php if($cabor_filter == 'Bulu Tangkis') echo 'selected'; ?>>Bulu Tangkis</option>
                <option value="Bola Basket" <?php if($cabor_filter == 'Bola Basket') echo 'selected'; ?>>Bola Basket</option>
                <option value="Tenis Lapangan" <?php if($cabor_filter == 'Tenis Lapangan') echo 'selected'; ?>>Tenis Lapangan</option>
                <option value="Renang" <?php if($cabor_filter == 'Renang') echo 'selected'; ?>>Renang</option>
                <option value="Bola Voli" <?php if($cabor_filter == 'Bola Voli') echo 'selected'; ?>>Bola Voli</option>
            </select>
            <?php if($cabor_filter != ''): ?>
                <a href="index.php" style="font-size: 13px; color: #7f8c8d;">Reset Filter</a>
            <?php endif; ?>
        </form>
    </div>

    
    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Pelatih</th>
                <th>Nomor Lisensi</th>
                <th>Cabang Olahraga</th>
                <th>Tarif / Jam</th>
                <th>No HP / WA</th>
                <th width="15%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if (mysqli_num_rows($query_data) > 0) {
                while ($d = mysqli_fetch_array($query_data)) {
            ?>
            <tr>
                <td align="center"><?php echo $no++; ?></td>
                <td><strong><?php echo $d['nama']; ?></strong></td>
                <td><code><?php echo $d['no_lisensi']; ?></code></td>
                <td><span class="badge-cabor"><?php echo $d['cabor']; ?></span></td>
                <td>Rp <?php echo number_format($d['tarif_per_jam'], 0, ',', '.'); ?></td>
                <td><?php echo $d['no_hp']; ?></td>
                <td align="center">
                    <a href="index.php?edit=<?php echo $d['id']; ?>" class="btn btn-edit">Edit</a>
                    <a href="index.php?hapus=<?php echo $d['id']; ?>" class="btn btn-hapus" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                </td>
            </tr>
            <?php 
                }
            } else {
            ?>
            <tr>
                <td colspan="7" align="center" style="color: #888; padding: 20px;">
                    Belum ada data coach untuk cabang olahraga ini.
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

</body>
</html>