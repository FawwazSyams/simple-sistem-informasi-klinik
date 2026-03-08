<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit();
}

include "../config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = $_POST["nama"] ?? '';
    $jenis_kelamin = $_POST["jenis_kelamin"] ?? '';
    $tanggal_lahir = $_POST["tanggal_lahir"] ?? '';
    $diagnosis = $_POST["diagnosis"] ?? '';
    $alamat = $_POST["alamat"] ?? '';
    $no_telp = $_POST["no_telp"] ?? '';

    if ($nama && $jenis_kelamin && $tanggal_lahir && $diagnosis && $alamat && $no_telp) {
        $sql = "INSERT INTO pasien (nama, jenis_kelamin, tanggal_lahir, diagnosis, alamat, no_telp)
                VALUES (:nama, :jenis_kelamin, :tanggal_lahir, :diagnosis, :alamat, :no_telp)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nama' => $nama,
            ':jenis_kelamin' => $jenis_kelamin,
            ':tanggal_lahir' => $tanggal_lahir,
            ':diagnosis' => $diagnosis,
            ':alamat' => $alamat,
            ':no_telp' => $no_telp
        ]);

        header("Location: ../pasien.php?status=success&msg=Data pasien berhasil ditambahkan");
        exit();
    } else {
        header("Location: ../pasien.php?status=error&msg=Semua field harus diisi");
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Pasien</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="content-add-pasien">
        <div class="form-container">
            <h2>Tambah Data Pasien</h2>

            <?php if (isset($error)): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" name="nama" id="nama" required>
                </div>

                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select name="jenis_kelamin" id="jenis_kelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" required>
                </div>

                <div class="form-group">
                    <label for="diagnosis">Diagnosis</label>
                    <input type="text" name="diagnosis" id="diagnosis" required>
                </div>

                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="3" required></textarea>
                </div>

                <div class="form-group">
                    <label for="no_telp">No. Telp</label>
                    <input type="text" name="no_telp" id="no_telp" required>
                </div>
                <div class="btn-action">
                    <button type="submit" class="btn-submit">Simpan</button>
                    <button type="button" onclick="history.back()" class="secondary"
                        style="background-color: red;">Batalkan</button>
                </div>
            </form>
        </div>
    </div>
</body>

</html>