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