<?php
include '../config.php';

// Cek apakah id diberikan
if (isset($_GET['no'])) {
    $id_poli = $_GET['no'];

    try {
        // Hapus berdasarkan ID
        $sql = "DELETE FROM poli WHERE id_poli = :id_poli";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id_poli", $id_poli, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: ../poli.php?status=success&msg=Data berhasil dihapus!");
            exit();
        } else {
            // Redirect dengan notifikasi gagal
            header("Location: ../poli.php?status=error&msg=Gagal hapus data.");
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "ID tidak ditemukan.";
}
?>