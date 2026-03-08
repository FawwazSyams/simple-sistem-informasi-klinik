<?php
include '../config.php';

// Cek apakah ID diberikan
if (isset($_GET['no'])) {
    $id_dokter = $_GET['no'];

    try {
        // Ambil data berdasarkan ID
        $sql = "SELECT * FROM dokter WHERE id_dokter = :id_dokter";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id_dokter", $id_dokter, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$data) {
            echo "Data tidak ditemukan";
            exit;
        }

        // Jika form disubmit
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama'];
            $jenis_kelamin = $_POST['jenis_kelamin'];
            $spesialis = $_POST['spesialis'];
            $alamat = $_POST['alamat'];
            $no_telp = $_POST['no_telp'];

            // Update data memakai prepared statement
            $updateQuery = "UPDATE dokter SET nama = :nama, jenis_kelamin = :jenis_kelamin, spesialis = :spesialis, alamat = :alamat, no_telp = :no_telp WHERE id_dokter= :id_dokter";
            $updateStmt = $pdo->prepare($updateQuery);
            $updateStmt->bindParam(':id_dokter', $id_dokter, PDO::PARAM_INT);
            $updateStmt->bindParam(':nama', $nama);
            $updateStmt->bindParam(':jenis_kelamin', $jenis_kelamin);
            $updateStmt->bindParam(':spesialis', $spesialis);
            $updateStmt->bindParam(':alamat', $alamat);
            $updateStmt->bindParam(':no_telp', $no_telp);

            if ($updateStmt->execute()) {
                header("Location: ../dokter.php?status=success&msg=Perubahan data dokter berhasil!");
                exit();
            } else {
                // Redirect dengan notifikasi gagal
                header("Location: ../dokter.php?status=error&msg=Semua field harus diisi!");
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
    <title>Edit Data Dokter</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="dashboard">
        <main class="content">
            <h2>Edit Data Dokter</h2>
            <div class="container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nama">Nama:</label><br>
                        <input type="text" name="nama" id="nama" value="<?php echo $data['nama']; ?>" required><br>
                    </div>
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin:</label><br>
                        <select name="jenis_kelamin" id="jenis_kelamin" value="<?php echo $data['jenis_kelamin']; ?>" required>
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-Laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="spesialis">Spesialis:</label>
                        <input type="text" name="spesialis" id="spesialis" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat:</label>
                        <input type="textarea" name="alamat" id="alamat" required>
                    </div>

                    <div class="form-group">
                        <label for="no_telp">No. Telp:</label>
                        <input type="number" name="no_telp" id="no_telp" required>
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