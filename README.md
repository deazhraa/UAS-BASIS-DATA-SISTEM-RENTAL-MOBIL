# LAPORAN PRAKTIKUM UJIAN AKHIR SEMESTER

## Mata Kuliah: Basis Data 
## Dosen Pengampu: Asmunin, S.Kom., M.Kom.

**Nama:** Ella Dea Azahra  
**NIM:** 25091397098  
**Program Studi:** D-4 Manajemen Informatika  
**Universitas Negeri Surabaya**

# A. Topik yang Dipilih

## Sistem Informasi Rental Mobil

Topik Sistem Informasi Rental Mobil dipilih karena memiliki kompleksitas relasi data Many-to-Many yang sangat ideal untuk mendemonstrasikan tahapan normalisasi, sekaligus relevan untuk menguji keandalan satu basis data terpusat ketika diintegrasikan secara real-time lintas platform menggunakan Python dan PHP.

---

# B. Proses Bisnis, Modul, dan Aktor yang Terlibat

## 1. Modul Manajemen Kendaraan & Pelanggan

### Proses Bisnis
Admin mengelola data armada mobil (input, update, status ketersediaan) dan melakukan registrasi data pelanggan baru sebelum mereka dapat menyewa.

### Aktor
- Admin

## 2. Modul Transaksi Penyewaan (Rental)

### Proses Bisnis
Pelanggan memilih mobil yang tersedia. Admin mencatat transaksi penyewaan yang meliputi tanggal sewa, tanggal kembali, dan total biaya. Status mobil berubah menjadi **Disewa**.

### Aktor
- Pelanggan
- Admin

## 3. Modul Pengembalian & Pembayaran

### Proses Bisnis
Pelanggan mengembalikan mobil. Admin mengecek tanggal pengembalian. Jika terlambat, sistem otomatis menghitung denda. Admin menerima pembayaran dan status mobil kembali menjadi **Tersedia**.

### Aktor
- Admin
- Pelanggan

---

# C. Entity Relationship Diagram (ERD) dan Kardinalitas
## ERD

<img width="998" height="332" alt="image" src="https://github.com/user-attachments/assets/8ec6f554-02be-44b0-a84c-bc14d766e351" />

## 1. Entitas dan Atribut

### Pelanggan
- id_pelanggan (PK)
- nama
- no_telp
- alamat

### Mobil
- id_mobil (PK)
- merk
- plat_nomor
- harga_sewa
- status

### Sewa (Transaksi)
- id_sewa (PK)
- id_pelanggan (FK)
- id_mobil (FK)
- tgl_sewa
- tgl_kembali_rencana
- tgl_realisasi_kembali
- total_bayar
- denda

## 2. Kardinalitas Relasi

### Pelanggan → Sewa (1:N)
Satu pelanggan dapat melakukan banyak transaksi penyewaan secara bergantian, namun satu transaksi sewa hanya tercatat untuk satu pelanggan.

### Mobil → Sewa (1:N)
Satu mobil dapat disewa berkali-kali dalam transaksi yang berbeda, namun satu transaksi sewa spesifik hanya melibatkan satu mobil.

---

# D. Proses Normalisasi Database

## 1. Bentuk Tidak Normal (UNF)

Data struk sewa masih menyatu dalam satu tabel besar yang redundan (misalnya nama pelanggan dan merk mobil ditulis berulang-ulang setiap ada transaksi baru).

---

## 2. First Normal Form (1NF)

Pada tahap 1NF, semua atribut harus bernilai atomik (tidak ada grup berulang atau atribut bernilai ganda dalam satu kolom).

| Kolom/Atribut | Tipe Data | Keterangan |
|--------------|-----------|------------|
| id_pelanggan | INT | Primary Key (Sementara) |
| nama | VARCHAR(100) | Data Pelanggan |
| no_telp | VARCHAR(15) | Data Pelanggan |
| alamat | TEXT | Data Pelanggan |
| id_mobil | INT | Primary Key (Sementara) |
| merk | VARCHAR(50) | Data Mobil |
| plat_nomor | VARCHAR(15) | Data Mobil |
| harga_sewa | INT | Data Mobil |
| status | ENUM | Status Ketersediaan Mobil |
| tgl_sewa | DATE | Data Transaksi |
| tgl_kembali_rencana | DATE | Data Transaksi |
| tgl_realisasi_kembali | DATE | Data Transaksi |
| total_bayar | INT | Data Transaksi |
| denda | INT | Data Transaksi |

---

## 3. Second Normal Form (2NF)

### Tabel Master Pelanggan

| Nama Kolom | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id_pelanggan | INT | PK | ID Unik Pelanggan |
| nama | VARCHAR(100) | - | Nama Lengkap |
| no_telp | VARCHAR(15) | - | Nomor Telepon |
| alamat | TEXT | - | Alamat Rumah |

### Tabel Master Mobil

| Nama Kolom | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id_mobil | INT | PK | ID Unik Mobil |
| merk | VARCHAR(50) | - | Merk/Tipe Mobil |
| plat_nomor | VARCHAR(15) | UNIQUE | Nomor Polisi Kendaraan |
| harga_sewa | INT | - | Tarif Sewa per Hari |
| status | ENUM | - | Tersedia atau Disewa |

### Tabel Sewa Sementara

| Nama Kolom | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id_sewa | INT | PK | ID Transaksi |
| id_pelanggan | INT | FK | Relasi ke pelanggan |
| id_mobil | INT | FK | Relasi ke mobil |
| tgl_sewa | DATE | - | Tanggal Mulai Sewa |
| tgl_kembali_rencana | DATE | - | Batas Pengembalian |
| tgl_realisasi_kembali | DATE | - | Tanggal Mobil Dikembalikan |
| total_bayar | INT | - | Total Tarif |
| denda | INT | - | Denda Keterlambatan |

---

## 4. Third Normal Form (3NF)

Pada tahap 3NF, ketergantungan transitif dihilangkan sehingga atribut turunan tidak disimpan secara langsung.

### Rumus

1. Total Bayar = (tgl_kembali_rencana - tgl_sewa) × harga_sewa
2. Denda = (tgl_realisasi_kembali - tgl_kembali_rencana) × tarif_denda

### Tabel Sewa (Final)

| Nama Kolom | Tipe Data | Key | Keterangan |
|------------|-----------|-----|------------|
| id_sewa | INT | PK | Auto Increment |
| id_pelanggan | INT | FK | Relasi ke pelanggan |
| id_mobil | INT | FK | Relasi ke mobil |
| tgl_sewa | DATE | - | Tanggal Mobil Keluar |
| tgl_kembali_rencana | DATE | - | Batas Pengembalian |
| tgl_realisasi_kembali | DATE | - | Tanggal Realisasi Pengembalian |

> **Catatan Implementasi**
>
> Secara teori pada tahap Third Normal Form (3NF), atribut `total_bayar` dan `denda` merupakan atribut turunan (*derived attributes*) karena nilainya dapat dihitung dari data transaksi dan tarif sewa. Namun pada implementasi MySQL, kedua atribut tersebut tetap disimpan dalam tabel `sewa` untuk mempermudah proses transaksi, pelaporan, dan mempercepat pengambilan data tanpa harus melakukan perhitungan ulang setiap saat.
---

# E. Implementasi DBMS (MySQL)

## 1. Create Database dan Tabel

### Kode SQL

```sql
CREATE DATABASE uas_rental_mobil;
USE uas_rental_mobil;

-- Tabel Pelanggan
CREATE TABLE pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_telp VARCHAR(15) NOT NULL,
    alamat TEXT
);

-- Tabel Mobil
CREATE TABLE mobil (
    id_mobil INT AUTO_INCREMENT PRIMARY KEY,
    merk VARCHAR(50) NOT NULL,
    plat_nomor VARCHAR(15) UNIQUE NOT NULL,
    harga_sewa INT NOT NULL,
    status ENUM('Tersedia', 'Disewa') DEFAULT 'Tersedia'
);

-- Tabel Sewa (Transaksi)
CREATE TABLE sewa (
    id_sewa INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan INT,
    id_mobil INT,
    tgl_sewa DATE NOT NULL,
    tgl_kembali_rencana DATE NOT NULL,
    tgl_realisasi_kembali DATE NULL,
    total_bayar INT DEFAULT 0,
    denda INT DEFAULT 0,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE CASCADE,
    FOREIGN KEY (id_mobil) REFERENCES mobil(id_mobil) ON DELETE CASCADE
);
```

### Output

<img width="591" height="86" alt="image" src="https://github.com/user-attachments/assets/f6f8197e-5cc3-421f-a0e7-74284d30e1a6" />


---

## 2. Insert Data, Update Data, dan Delete Data

### Insert Data

#### Kode SQL

```sql
-- Insert Pelanggan
INSERT INTO pelanggan (nama, no_telp, alamat) VALUES 
('Budi Santoso', '08123456789', 'Jl. Merdeka No. 10'),
('Siti Aminah', '08571234567', 'Jl. Sudirman No. 5');

-- Insert Mobil
INSERT INTO mobil (merk, plat_nomor, harga_sewa, status) VALUES 
('Toyota Avanza', 'B 1234 ABC', 350000, 'Tersedia'),
('Honda Jazz', 'B 5678 DEF', 400000, 'Tersedia');

-- Insert Transaksi Sewa
INSERT INTO sewa (id_pelanggan, id_mobil, tgl_sewa, tgl_kembali_rencana) VALUES 
(1, 1, '2026-06-01', '2026-06-03');
```

#### Tabel Mobil

<img width="451" height="88" alt="image" src="https://github.com/user-attachments/assets/4eb24199-203d-4bfa-a94f-abf8d39b94a3" />

#### Tabel Pelanggan

<img width="455" height="81" alt="image" src="https://github.com/user-attachments/assets/63c59424-0d84-4201-b381-4543bc477463" />

#### Tabel Sewa

<img width="581" height="70" alt="image" src="https://github.com/user-attachments/assets/58808d2f-8dd6-4ff5-8829-302e4e27e898" />

---

### Update Data

#### Kode SQL

```sql
-- Mengubah nomor telepon pelanggan
UPDATE pelanggan SET no_telp = '08111111111' WHERE id_pelanggan = 1;

-- Mengubah status mobil saat disewa
UPDATE mobil SET status = 'Disewa' WHERE id_mobil = 1;
```

#### Output

<img width="1306" height="467" alt="image" src="https://github.com/user-attachments/assets/5a30935e-07dc-4ff0-be48-4c95d284f115" />

---

### Delete Data

#### Kode SQL

```sql
-- Menghapus data pelanggan dengan ID 3
DELETE FROM pelanggan WHERE id_pelanggan = 3;
```

#### Output

<img width="573" height="82" alt="image" src="https://github.com/user-attachments/assets/50f01f91-b295-4ae3-bff8-917351c51c98" />

Perintah hapus data di atas hanya menghapus data pelanggan nomor 3.

---

# F. Aplikasi CRUD Menggunakan Python dan PHP

## 1. Versi Python

### Langkah-Langkah

1. Buka Command Prompt (CMD).
2. Install library `mysql-connector`.
3. Buat file `crud_pelanggan.py`.
4. Masukkan kode program.

### Source Code Python

```python
import mysql.connector

def get_connection():
    return mysql.connector.connect(
        host="localhost",
        user="root",
        password="",
        database="uas_rental_mobil"
    )

# ==================== CRUD TABEL PELANGGAN ====================
def create_pelanggan(nama, no_telp, alamat):
    db = get_connection()
    cursor = db.cursor()
    cursor.execute("INSERT INTO pelanggan (nama, no_telp, alamat) VALUES (%s, %s, %s)", (nama, no_telp, alamat))
    db.commit()
    print("\n[SUKSES] Pelanggan berhasil ditambahkan!")
    db.close()

def read_pelanggan():
    db = get_connection()
    cursor = db.cursor()
    cursor.execute("SELECT * FROM pelanggan")
    print("\n=== DATA PELANGGAN ===")
    for row in cursor.fetchall():
        print(f"ID: {row[0]} | Nama: {row[1]} | Telp: {row[2]} | Alamat: {row[3]}")
    db.close()

def update_pelanggan(id_p, nama, no_telp, alamat):
    db = get_connection()
    cursor = db.cursor()
    cursor.execute("UPDATE pelanggan SET nama=%s, no_telp=%s, alamat=%s WHERE id_pelanggan=%s", (nama, no_telp, alamat, id_p))
    db.commit()
    print("\n[SUKSES] Data pelanggan berhasil diubah!")
    db.close()

def delete_pelanggan(id_p):
    db = get_connection()
    cursor = db.cursor()
    cursor.execute("DELETE FROM pelanggan WHERE id_pelanggan=%s", (id_p,))
    db.commit()
    print("\n[SUKSES] Pelanggan berhasil dihapus!")
    db.close()


# ==================== CRUD TABEL MOBIL ====================
def create_mobil(merk, plat, harga):
    db = get_connection()
    cursor = db.cursor()
    cursor.execute("INSERT INTO mobil (merk, plat_nomor, harga_sewa) VALUES (%s, %s, %s)", (merk, plat, harga))
    db.commit()
    print("\n[SUKSES] Mobil berhasil ditambahkan!")
    db.close()

def read_mobil():
    db = get_connection()
    cursor = db.cursor()
    cursor.execute("SELECT * FROM mobil")
    print("\n=== DATA MOBIL ===")
    for row in cursor.fetchall():
        print(f"ID: {row[0]} | Merk: {row[1]} | Plat: {row[2]} | Harga: Rp {row[3]:,} | Status: {row[4]}")
    db.close()

def update_mobil(id_m, harga_baru):
    db = get_connection()
    cursor = db.cursor()
    cursor.execute("UPDATE mobil SET harga_sewa=%s WHERE id_mobil=%s", (harga_baru, id_m))
    db.commit()
    print("\n[SUKSES] Harga mobil berhasil diubah!")
    db.close()

def delete_mobil(id_m):
    db = get_connection()
    cursor = db.cursor()
    cursor.execute("DELETE FROM mobil WHERE id_mobil=%s", (id_m,))
    db.commit()
    print("\n[SUKSES] Mobil berhasil dihapus!")
    db.close()


# ==================== MENU UTAMA INTERAKTIF ====================
if __name__ == "__main__":
    while True:
        print("\n====================================")
        print("   APLIKASI CRUD RENTAL MOBIL UAS   ")
        print("====================================")
        print("1. Tampilkan Semua Data (Pelanggan & Mobil)")
        print("2. Tambah Pelanggan Baru")
        print("3. Ubah Data Pelanggan")
        print("4. Hapus Pelanggan")
        print("5. Tambah Mobil Baru")
        print("6. Ubah Harga Sewa Mobil")
        print("7. Hapus Mobil")
        print("0. Keluar Aplikasi")
        
        pilihan = input("Pilih menu (0-7): ")
        
        if pilihan == "1":
            read_pelanggan()
            read_mobil()
        elif pilihan == "2":
            nama = input("Nama Pelanggan: ")
            telp = input("No Telepon: ")
            alamat = input("Alamat: ")
            create_pelanggan(nama, telp, alamat)
        elif pilihan == "3":
            id_p = input("Masukkan ID Pelanggan yang mau diubah: ")
            nama = input("Nama Baru: ")
            telp = input("No Telepon Baru: ")
            alamat = input("Alamat Baru: ")
            update_pelanggan(id_p, nama, telp, alamat)
        elif pilihan == "4":
            id_p = input("Masukkan ID Pelanggan yang mau dihapus: ")
            delete_pelanggan(id_p)
        elif pilihan == "5":
            merk = input("Merk Mobil: ")
            plat = input("Plat Nomor: ")
            harga = input("Harga Sewa/Hari: ")
            create_mobil(merk, plat, harga)
        elif pilihan == "6":
            id_m = input("Masukkan ID Mobil yang mau diubah: ")
            harga = input("Harga Sewa Baru: ")
            update_mobil(id_m, harga)
        elif pilihan == "7":
            id_m = input("Masukkan ID Mobil yang mau dihapus: ")
            delete_mobil(id_m)
        elif pilihan == "0":
            print("Terima kasih, program selesai.")
            break
        else:
            print("Pilihan tidak valid!")
```

### Output Python: Menggunakan contoh Tambah Pelanggan Baru

<img width="398" height="297" alt="image" src="https://github.com/user-attachments/assets/8fc8f0d0-c261-44cc-9f0a-0ba4ed809eb7" />
<img width="856" height="397" alt="image" src="https://github.com/user-attachments/assets/005af395-8020-49ec-8d0b-ab6856683a56" />

---

## 2. Versi PHP

### Langkah-Langkah

1. Buka folder `C:\xampp\htdocs`.
2. Buat folder `rental_mobil`.
3. Buat file `mobil.php`.
4. Masukkan kode PHP.

### Source Code PHP

```php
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
```

### Output PHP

<img width="1881" height="887" alt="image" src="https://github.com/user-attachments/assets/cc3b0802-fc30-4f48-9286-d7d4896a5250" />

---

# G. Kesimpulan

1. Desain awal menunjukkan hubungan **Many-to-Many (M:N)** antara Pelanggan dan Mobil.
2. Untuk menghindari redundansi data, relasi M:N dipecah melalui proses normalisasi menjadi hubungan **One-to-Many (1:N)** dengan membentuk tabel **Sewa**.
3. Implementasi database MySQL berhasil menerapkan **Primary Key**, **Foreign Key**, dan **ON DELETE CASCADE** untuk menjaga konsistensi data saat proses Insert, Update, dan Delete.
4. Basis data terpusat yang sama berhasil dikelola secara **real-time** melalui dua platform, yaitu **Python (CLI)** dan **PHP (Web GUI)**.
