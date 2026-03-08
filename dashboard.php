<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

include "config.php";
$sql = "SELECT * FROM user";
$stmt = $pdo->query($sql);

function getCount($pdo, $table)
{
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM $table");
    $stmt->execute();
    return $stmt->fetchColumn();
}

$jumlahPasien = getCount($pdo, 'pasien');
$jumlahDokter = getCount($pdo, 'dokter');
$jumlahPoli = getCount($pdo, 'poli');
$jumlahObat = getCount($pdo, 'obat');
$jumlahKunjungan = getCount($pdo, 'kunjungan');
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="dashboard">
        <?php include "sidebar.php"; ?>
        <main class="content">
            <div class="top">
                <img src="img/dashboard.png" alt="">
                <h2>Selamat Datang, <?= htmlspecialchars($_SESSION['username']) ?></h2>
            </div>
            <h3>Data Klinik:</h3>
            <div class="data-cards">
                <div class="card">
                    <img src="img/card-patient.png" alt="">
                    <h4>Pasien</h4>
                    <p><?= $jumlahPasien ?></p>
                </div>
                <div class="card">
                    <img src="img/card-doctor.png" alt="">
                    <h4>Dokter</h4>
                    <p><?= $jumlahDokter ?></p>
                </div>
                <div class="card">
                    <img src="img/card-poli.png" alt="">
                    <h4>Poli</h4>
                    <p><?= $jumlahPoli ?></p>
                </div>
                <div class="card">
                    <img src="img/user.png" alt="">
                    <h4>User</h4>
                    <p><?= $jumlahObat ?></p>
                </div>
            </div>

    </div>
    </main>
    </div>
</body>

</html>