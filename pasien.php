<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

include "config.php";

// Pagination
$limit = 8;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1)
    $page = 1;
$offset = ($page - 1) * $limit;

// Ambil data pasien terbatas
$sql = "SELECT * FROM pasien LIMIT :limit OFFSET :offset";
$stmtPasien = $pdo->prepare($sql);
$stmtPasien->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmtPasien->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtPasien->execute();
$pasienList = $stmtPasien->fetchAll(PDO::FETCH_ASSOC);

// Hitung total data
$totalStmt = $pdo->query("SELECT COUNT(*) FROM pasien");
$totalData = $totalStmt->fetchColumn();
$totalPages = ceil($totalData / $limit);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pasien</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container-pasien">
        <?php if (isset($_GET['status']) && isset($_GET['msg'])): ?>
            <div id="popupNotif" class="popup-notif <?= $_GET['status'] ?>">
                <div class="popup-content">
                    <div class="icon">
                        <?php if ($_GET['status'] === 'success'): ?>
                            <img src="img/check.png" alt="">
                        <?php else: ?>
                            <img src="img/failed.png" alt="">
                        <?php endif; ?>
                    </div>
                    <div class="message"><?= htmlspecialchars($_GET['msg']) ?></div>
                </div>
            </div>

        <?php endif; ?>
        <?php include "sidebar.php"; ?>

        <div class="content">
            <div class="data-pasien">
                <div class="pasien-header">
                    <h3>Data Pasien</h3>
                    <a href="add/addPasien.php" class="btn-tambah">+ Tambah Pasien</a>
                </div>

                <div class="pasien-table">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Jenis Kelamin</th>
                                <th>Tanggal Lahir</th>
                                <th>Diagnosis</th>
                                <th>Alamat</th>
                                <th>No. Telp</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pasienList as $index => $pasien): ?>
                                <tr>
                                    <td><?= $offset + $index + 1 ?></td>
                                    <td><?= htmlspecialchars($pasien['nama']) ?></td>
                                    <td><?= htmlspecialchars($pasien['jenis_kelamin']) ?></td>
                                    <td><?= htmlspecialchars($pasien['tanggal_lahir']) ?></td>
                                    <td><?= htmlspecialchars($pasien['diagnosis']) ?></td>
                                    <td><?= htmlspecialchars($pasien['alamat']) ?></td>
                                    <td><?= htmlspecialchars($pasien['no_telp']) ?></td>
                                    <td>
                                        <a href="edit/editPasien.php?no=<?php echo $pasien['id_pasien']; ?>"><img
                                                src="img/edit.png" alt=""></a>
                                        <a href="delete/deletePasien.php?no=<?php echo $pasien['id_pasien']; ?>"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')"><img
                                                src="img/delete.png" alt=""></a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <div class="pagination" style="margin-top: 20px; text-align: center;">
                        <?php if ($page > 1): ?>
                            <a href="?page=<?= $page - 1 ?>" style="margin-right: 10px;">&laquo; Prev</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                            <a href="?page=<?= $i ?>" <?= ($i === $page) ? 'style="font-weight:bold; color:blue;"' : '' ?>>
                                <?= $i ?>
                            </a>
                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="?page=<?= $page + 1 ?>" style="margin-left: 10px;">Next &raquo;</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="notif.js"></script>
</body>

</html>