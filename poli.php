<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

include "config.php";

$limit = 8;
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1)
    $page = 1;
$offset = ($page - 1) * $limit;

// Ambil data pasien terbatas
$sql = "SELECT * FROM poli LIMIT :limit OFFSET :offset";
$stmtPasien = $pdo->prepare($sql);
$stmtPasien->bindValue(':limit', $limit, PDO::PARAM_INT);
$stmtPasien->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmtPasien->execute();
$poliList = $stmtPasien->fetchAll(PDO::FETCH_ASSOC);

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
    <title>Daftar Poli</title>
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
                    <h3>Daftar Poli</h3>
                    <a href="add/addPoli.php" class="btn-tambah">+ Tambah Poli</a>
                </div>

                <div class="pasien-table">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Poli</th>
                                <th>Keterangan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($poliList as $index => $poli): ?>
                                <tr>
                                    <td><?= $offset + $index + 1 ?></td>
                                    <td><?= htmlspecialchars($poli['nama_poli']) ?></td>
                                    <td><?= htmlspecialchars($poli['keterangan']) ?></td>
                                    <td>
                                        <a href="edit/editPoli.php?no=<?php echo $poli['id_poli']; ?>"><img
                                                src="img/edit.png" alt=""></a>
                                        <a href="delete/deletePoli.php?no=<?php echo $poli['id_poli']; ?>"
                                            onclick="return confirm('Yakin ingin menghapus poli ini?')"><img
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