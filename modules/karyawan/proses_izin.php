<?php
session_start();
require_once '../../config/database.php';

// 1. Proteksi Akses: Cek Session & Role
if (!isset($_SESSION['id_karyawan']) || $_SESSION['role'] !== 'Karyawan' || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../../index.php");
    exit;
}

if (isset($_POST['submit_izin'])) {
    $id_karyawan = $_SESSION['id_karyawan'];
    $status      = $_POST['status']; // 'Sakit' atau 'Izin'
    $keterangan  = htmlspecialchars($_POST['keterangan']);
    $tanggal     = date('Y-m-d');

    // 2. Validasi: Cek apakah sudah absen/izin hari ini
    $check = $pdo->prepare("SELECT id_absensi FROM absensi WHERE id_karyawan = ? AND tanggal = ?");
    $check->execute([$id_karyawan, $tanggal]);
    if ($check->rowCount() > 0) {
        header("Location: dashboard.php?status=error&msg=sudah_absen");
        exit;
    }

    // 3. Konfigurasi Upload
    $target_dir = "../../assets/img/bukti_sakit/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }

    // Cek apakah ada file yang diupload
    if (!isset($_FILES['bukti_foto']) || $_FILES['bukti_foto']['error'] === 4) {
        header("Location: dashboard.php?status=error&msg=file_kosong");
        exit;
    }

    $file_tmp  = $_FILES["bukti_foto"]["tmp_name"];
    $file_size = $_FILES["bukti_foto"]["size"];
    $file_ext  = strtolower(pathinfo($_FILES["bukti_foto"]["name"], PATHINFO_EXTENSION));
    
    $allowed_extensions = ['jpg', 'jpeg', 'png'];
    $new_filename = "IZIN_" . $id_karyawan . "_" . time() . "." . $file_ext;
    $target_file = $target_dir . $new_filename;

    // 4. Validasi File
    if (!in_array($file_ext, $allowed_extensions)) {
        header("Location: dashboard.php?status=error&msg=format_salah");
        exit;
    }

    if ($file_size > 2000000) { // Limit 2MB
        header("Location: dashboard.php?status=error&msg=file_terlalu_besar");
        exit;
    }

    // 5. Eksekusi Upload & Database
    if (move_uploaded_file($file_tmp, $target_file)) {
        try {
            $sql = "INSERT INTO absensi (id_karyawan, tanggal, status, keterangan, bukti_foto) 
                    VALUES (?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_karyawan, $tanggal, $status, $keterangan, $new_filename]);
            
            header("Location: dashboard.php?status=success_izin");
            exit;
        } catch (PDOException $e) {
            // Hapus file jika query database gagal
            if (file_exists($target_file)) unlink($target_file);
            header("Location: dashboard.php?status=error&msg=db_error");
            exit;
        }
    } else {
        header("Location: dashboard.php?status=error&msg=upload_gagal");
        exit;
    }
} else {
    header("Location: dashboard.php");
    exit;
}