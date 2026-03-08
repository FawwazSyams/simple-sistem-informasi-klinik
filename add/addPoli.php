<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: ../login.php");
    exit();
}

include "../config.php";

// Proses jika form disubmit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama_poli = $_POST["nama_poli"] ?? '';
    $keterangan = $_POST["keterangan"] ?? '';

    if ($nama_poli && $keterangan) {
        $sql = "INSERT INTO poli (nama_poli, keterangan) VALUES (:nama_poli, :keterangan)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nama_poli' => $nama_poli,
            ':keterangan' => $keterangan
        ]);

       header("Location: ../poli.php?status=success&msg=Data pasien berhasil ditambahkan");
        exit();
    } else {
        // Redirect dengan notifikasi gagal
        header("Location: ../poli.php?status=error&msg=Semua field harus diisi");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Poli</title>
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <div class="content-add-pasien">
        <div class="form-container">
            <h2>Tambah Data Poli</h2>

            <?php if (isset($error)): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="nama">Nama Poli</label>
                    <input type="text" name="nama_poli" id="nama_poli" required>
                </div>
                <div class="form-group">
                    <label for="keterangan"></label>
                    <textarea name="keterangan" id="keterangan"></textarea>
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