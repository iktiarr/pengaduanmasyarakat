<?php
require_once '../config/database.php';
check_role(['admin']); 

if (isset($_GET['id'])) {
    $id_user = intval($_GET['id']);

    if ($id_user == $_SESSION['user_id']) {
        header("Location: dashboard.php?msg=tidak_boleh_hapus_diri_sendiri");
        exit();
    }

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ? AND role = 'masyarakat'");
    $stmt->bind_param("i", $id_user);

    if ($stmt->execute()) {
        header("Location: dashboard.php?msg=hapus_berhasil");
    } else {
        header("Location: dashboard.php?msg=hapus_gagal");
    }
    $stmt->close();
} else {
    header("Location: dashboard.php");
}
exit();
