<?php
include '../config.php';

// Cek apakah ID diberikan
if (isset($_GET['no'])) {
    $id_poli = $_GET['no'];

    try {
        // Ambil data berdasarkan ID
        $sql = "SELECT * FROM poli WHERE id_poli = :id_poli";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id_poli", $id_poli, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            echo "Data tidak ditemukan";
            exit;
        }

        // Jika form disubmit
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_poli = $_POST['nama_poli'];
            $keterangan = $_POST['keterangan'];

            // Update data memakai prepared statement
            $updateQuery = "UPDATE poli SET nama_poli = :nama_poli, keterangan = :keterangan WHERE id_poli = :id_poli";
            $updateStmt = $pdo->prepare($updateQuery);
            $updateStmt->bindParam(':id_poli', $id_poli, PDO::PARAM_INT);
            $updateStmt->bindParam(':nama_poli', $nama_poli);
            $updateStmt->bindParam(':keterangan', $keterangan);

            if ($updateStmt->execute()) {
                header("Location: ../poli.php?status=success&msg=Perubahan data pasien berhasil!");
                exit();
            } else {
                // Redirect dengan notifikasi gagal
                header("Location: ../poli.php?status=error&msg=Semua field harus diisi!");
                exit();
            }
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    echo "ID tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Pasien</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="dashboard">
        <main class="content">
            <h2>Edit Data Poli</h2>
            <div class="container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nama_poli">Nama Poli:</label><br>
                        <input type="text" name="nama_poli" id="nama_poli" value="<?php echo $data['nama_poli']; ?>"
                            required><br>
                    </div>
                    <div class="form-group">
                        <label for="keterangan">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" value="<?php echo $data['keterangan']; ?>"
                            required></textarea>
                    </div>
                    <div class="btn-action">
                        <button type="submit" class="btn-submit">Simpan Perubahan</button>
                        <button type="button" onclick="history.back()" class="secondary"
                            style="background-color: red; ">Batalkan</button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>

</html>