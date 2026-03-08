<?php
include '../config.php';

if (isset($_GET['no'])) {
    $id_pasien = $_GET['no'];

    try {
        $sql = "DELETE FROM pasien WHERE id_pasien = :id_pasien";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id_pasien", $id_pasien, PDO::PARAM_INT);

        if ($stmt->execute()) {
            header("Location: ../pasien.php?status=success&msg=Data berhasil dihapus!");
            exit();
        } else {
            header("Location: ../pasien.php?status=error&msg=Gagal hapus data.");
            exit();
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "ID tidak ditemukan.";
}
?>