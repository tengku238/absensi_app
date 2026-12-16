<?php
session_start();
require_once '../../config/database.php';

// 1. Proteksi Halaman (Pastikan hanya Admin yang bisa menghapus)
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] != 'Admin') {
    header("Location: ../../index.php");
    exit;
}

// 2. Cek apakah ada parameter ID yang dikirimkan
if (isset($_GET['id'])) {
    $id_karyawan = $_GET['id'];

    try {
        // 3. Query Hapus Data menggunakan Prepared Statement agar aman dari SQL Injection
        $query = "DELETE FROM karyawan WHERE id_karyawan = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':id', $id_karyawan, PDO::PARAM_INT);
        
        // Eksekusi query
        if ($stmt->execute()) {
            // Jika berhasil, buat pesan sukses (opsional) lalu redirect
            echo "<script>
                    alert('Data karyawan berhasil dihapus!');
                    window.location.href = 'data_karyawan.php'; // Ganti dengan nama file daftar karyawan Anda jika bukan index.php
                  </script>";
        } else {
            echo "<script>
                    alert('Gagal menghapus data.');
                    window.location.href = 'data_karyawan.php';
                  </script>";
        }

    } catch (PDOException $e) {
        // 4. Penanganan Error Constraint (Relasi Database)
        // Jika karyawan sudah pernah melakukan absensi/cuti, database akan menolak penghapusan
        if ($e->getCode() == '23000') {
            echo "<script>
                    alert('Data tidak dapat dihapus karena karyawan ini memiliki riwayat absensi atau pengajuan cuti yang masih terhubung.');
                    window.location.href = 'data_karyawan.php';
                  </script>";
        } else {
            die("Error: " . $e->getMessage());
        }
    }
} else {
    // Jika tidak ada ID di URL, kembalikan ke halaman utama
    header("Location: data_karyawan.php");
    exit;
}
?>