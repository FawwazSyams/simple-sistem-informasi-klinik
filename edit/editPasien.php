<?php
include '../config.php';

// Cek apakah ID diberikan
if (isset($_GET['no'])) {
    $id_pasien = $_GET['no'];

    try {
        // Ambil data berdasarkan ID
        $sql = "SELECT * FROM pasien WHERE id_pasien = :id_pasien";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":id_pasien", $id_pasien, PDO::PARAM_INT);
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
            $tanggal_lahir = $_POST['tanggal_lahir'];
            $diagnosis = $_POST['diagnosis'];
            $alamat = $_POST['alamat'];
            $no_telp = $_POST['no_telp'];

            // Update data memakai prepared statement
            $updateQuery = "UPDATE pasien SET nama = :nama, jenis_kelamin = :jenis_kelamin, tanggal_lahir = :tanggal_lahir, diagnosis = :diagnosis, alamat = :alamat, no_telp = :no_telp WHERE id_pasien = :id_pasien";
            $updateStmt = $pdo->prepare($updateQuery);
            $updateStmt->bindParam(':id_pasien', $id_pasien, PDO::PARAM_INT);
            $updateStmt->bindParam(':nama', $nama);
            $updateStmt->bindParam(':jenis_kelamin', $jenis_kelamin);
            $updateStmt->bindParam(':tanggal_lahir', $tanggal_lahir);
            $updateStmt->bindParam(':diagnosis', $diagnosis);
            $updateStmt->bindParam(':alamat', $alamat);
            $updateStmt->bindParam(':no_telp', $no_telp);

            if ($updateStmt->execute()) {
                header("Location: ../pasien.php?status=success&msg=Perubahan data pasien berhasil!");
                exit();
            } else {
                header("Location: ../pasien.php?status=error&msg=Semua field harus diisi!");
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
            <h2>Edit Data Pasien</h2>
            <div class="container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nama">Nama:</label><br>
                        <input type="text" name="nama" id="nama" value="<?php echo $data['nama']; ?>" required><br>
                    </div>
                    <div class="form-group">
                        <label for="jenis_kelamin">Jenis Kelamin:</label><br>
                        <select name="jenis_kelamin" id="jenis_kelamin">
                            <option value="">-- Pilih Jenis Kelamin --</option>
                            <option value="Laki-Laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tanggal_lahir">Tanggal Lahir:</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir"
                            value="<?php echo $data['tanggal_lahir']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="diagnosis">Diagnosis:</label>
                        <input type="text" name="diagnosis" id="diagnosis">
                    </div>

                    <div class="form-group">
                        <label for="alamat">Alamat:</label>
                        <input type="textarea" name="alamat" id="alamat">
                    </div>

                    <div class="form-group">
                        <label for="no_telp">No. Telp:</label>
                        <input type="number" name="no_telp" id="no_telp">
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