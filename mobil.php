<?php
$host = 'localhost';
$db   = 'uas_rental_mobil';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// ==================== PROSES ACTIONS PELANGGAN ====================
if (isset($_POST['tambah_pelanggan'])) {
    $stmt = $pdo->prepare("INSERT INTO pelanggan (nama, no_telp, alamat) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['nama'], $_POST['no_telp'], $_POST['alamat']]);
    header("Location: mobil.php");
}
if (isset($_GET['hapus_pelanggan'])) {
    $stmt = $pdo->prepare("DELETE FROM pelanggan WHERE id_pelanggan = ?");
    $stmt->execute([$_GET['hapus_pelanggan']]);
    header("Location: mobil.php");
}

// ==================== PROSES ACTIONS MOBIL ====================
if (isset($_POST['tambah_mobil'])) {
    $stmt = $pdo->prepare("INSERT INTO mobil (merk, plat_nomor, harga_sewa) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['merk'], $_POST['plat_nomor'], $_POST['harga_sewa']]);
    header("Location: mobil.php");
}
if (isset($_GET['hapus_mobil'])) {
    $stmt = $pdo->prepare("DELETE FROM mobil WHERE id_mobil = ?");
    $stmt->execute([$_GET['hapus_mobil']]);
    header("Location: mobil.php");
}
if (isset($_POST['update_harga'])) {
    $stmt = $pdo->prepare("UPDATE mobil SET harga_sewa = ? WHERE id_mobil = ?");
    $stmt->execute([$_POST['harga_baru'], $_POST['id_mobil']]);
    header("Location: mobil.php");
}

// ==================== AMBIL DATA UNTUK READ ====================
$p_stmt = $pdo->query("SELECT * FROM pelanggan");
$data_pelanggan = $p_stmt->fetchAll(PDO::FETCH_ASSOC);

$m_stmt = $pdo->query("SELECT * FROM mobil");
$data_mobil = $m_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>UAS - CRUD Master Data</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #fafafa; }
        .box { background: white; padding: 20px; border: 1px solid #ddd; margin-bottom: 30px; border-radius: 5px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #333; color: white; }
        input, textarea { margin-bottom: 10px; padding: 5px; width: 300px; display: block; }
        button { padding: 5px 15px; cursor: pointer; background-color: #007bff; color: white; border: none; }
    </style>
</head>
<body>

    <h2>PANEL KENDALI UTAMA - RENTAL MOBIL</h2>

    <div class="box">
        <h3>1. MANAJEMEN MASTER PELANGGAN</h3>
        <form method="POST">
            <input type="text" name="nama" placeholder="Nama Pelanggan" required>
            <input type="text" name="no_telp" placeholder="No Telepon" required>
            <textarea name="alamat" placeholder="Alamat Pelanggan" required></textarea>
            <button type="submit" name="tambah_pelanggan">Tambah Pelanggan</button>
        </form>

        <table>
            <tr>
                <th>ID</th><th>Nama</th><th>No Telepon</th><th>Alamat</th><th>Aksi</th>
            </tr>
            <?php foreach ($data_pelanggan as $p): ?>
            <tr>
                <td><?= $p['id_pelanggan'] ?></td>
                <td><?= $p['nama'] ?></td>
                <td><?= $p['no_telp'] ?></td>
                <td><?= $p['alamat'] ?></td>
                <td><a href="mobil.php?hapus_pelanggan=<?= $p['id_pelanggan'] ?>" onclick="return confirm('Hapus pelanggan?')" style="color:red;">Hapus</a></td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="box">
        <h3>2. MANAJEMEN MASTER MOBIL</h3>
        <form method="POST">
            <input type="text" name="merk" placeholder="Merk Mobil" required>
            <input type="text" name="plat_nomor" placeholder="Plat Nomor" required>
            <input type="number" name="harga_sewa" placeholder="Harga Sewa / Hari" required>
            <button type="submit" name="tambah_mobil" style="background-color: #28a745;">Tambah Mobil</button>
        </form>

        <table>
            <tr>
                <th>ID</th><th>Merk</th><th>Plat Nomor</th><th>Harga Sewa</th><th>Status</th><th>Aksi</th>
            </tr>
            <?php foreach ($data_mobil as $m): ?>
            <tr>
                <td><?= $m['id_mobil'] ?></td>
                <td><?= $m['merk'] ?></td>
                <td><?= $m['plat_nomor'] ?></td>
                <td>Rp <?= number_format($m['harga_sewa']) ?></td>
                <td><?= $m['status'] ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="id_mobil" value="<?= $m['id_mobil'] ?>">
                        <input type="number" name="harga_baru" placeholder="Harga Baru" required style="width:100px; display:inline;">
                        <button type="submit" name="update_harga" style="background-color: #ffc107; color: black;">Update</button>
                    </form> | 
                    <a href="mobil.php?hapus_mobil=<?= $m['id_mobil'] ?>" onclick="return confirm('Hapus mobil?')" style="color:red;">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>

</body>
</html>