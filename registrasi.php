<?php
include 'config.php';

// cek jika form di submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    try {
        //Query untuk insert data
        $sql = "INSERT INTO user (username, email, password) VALUES (:username, :email, :password)";
        $stmt = $pdo->prepare($sql);

        // Bind Parameter
        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam('password', $password);

        $stmt->execute();

        header("Location: dashboard.php");
        exit;
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
$pdo = null
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="dashboard">
        <div class="content">
            <div class="container">
                <h2>Registrasi</h2>
                <form method="POST" action="">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>

                    <label for="email">Email:</label>
                    <input type="text" id="email" name="email" required>

                    <label for="nama">Password:</label>
                    <input type="password" id="password" name="password" required>

                    <div class="btn-action">
                        <button type="submit">Registrasi</button>
                        <button type="button" onclick="history.back()" class="secondary"
                            style="background-color: red;">Batalkan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>