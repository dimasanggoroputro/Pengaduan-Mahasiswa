<?php
include "../config/db.php";
session_start();

if (isset($_POST['delete'])) {
    $id_pengaduan = $_POST['id_pengaduan'];
    $id_user = $_SESSION['id_user'];

    // Pastikan hanya pengaduan milik user yang bisa dihapus
    $query_check = "SELECT * FROM pengaduan WHERE id_pengaduan='$id_pengaduan' AND id_user='$id_user'";
    $result_check = mysqli_query($conn, $query_check);

    if (mysqli_num_rows($result_check) > 0) {
        $delete_query = "DELETE FROM pengaduan WHERE id_pengaduan='$id_pengaduan'";
        if (mysqli_query($conn, $delete_query)) {
            $_SESSION['success'] = "Pengaduan berhasil dihapus!";
            header("Location: dashboard.php?success=Pengaduan berhasil dihapus!");
            exit();
        } else {
            $_SESSION['error'] = "Gagal menghapus pengaduan.";
            header("Location: dashboard.php?error=Gagal menghapus pengaduan.");
            exit();
        }
    } else {
        $_SESSION['error'] = "Anda tidak memiliki izin untuk menghapus pengaduan ini.";
        header("Location: dashboard.php?");
        exit();
    }
}
?>
