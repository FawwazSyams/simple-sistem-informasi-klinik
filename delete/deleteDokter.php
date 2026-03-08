<?php
include '../config.php';

// Cek apakah id diberikan
if (isset($_GET['no'])) {
    $id_dokter = $_GET['no'];

    try {
        // Hapus berdasarkan ID
        $sql = "DELETE FROM dokter WHERE id_dokter = :id_dokter";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id_dokter", $id_dokter, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: ../dokter.php?status=success&msg=Data berhasil dihapus!");
            exit();
        } else {
            // Redirect dengan notifikasi gagal
            header("Location: ../dokter.php?status=error&msg=Gagal hapus data.");
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "ID tidak ditemukan.";
}
?>