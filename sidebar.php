<aside id="sidebar" class="sidebar">
    <button id="toggleSidebar" class="toggle-btn">&#9776;</button>
    <div class="sidebar-logo">
        <img src="img/klinik_logo.png" class="img-klinik" style="width: 60px; height: auto;">
        <h2 class="logo-text">Klinik Daya Juang Bangsa</h2>
    </div>
    <br>
    <hr>
    <h2 class="sidebar-title">Rekam Medis</h2>
    <ul>
        <li>
            <a href="dashboard.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'dashboard.php')
                echo 'active'; ?>">
                <img src="img/dashboard.png" alt="">
                <span class="menu-text">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="pasien.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'pasien.php')
                echo 'active'; ?>">
                <img src="img/patient.png" alt="">
                <span class="menu-text">Data Pasien</span>
            </a>
        </li>
        <li>
            <a href="dokter.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'dokter.php')
                echo 'active'; ?>">
                <img src="img/doctor.png" alt="">
                <span class="menu-text">Data Dokter</span>
            </a>
        </li>
        <li>
            <a href="poli.php" class="<?php if (basename($_SERVER['PHP_SELF']) == 'poli.php')
                echo 'active'; ?>">
                <img src="img/poli.png" alt="">
                <span class="menu-text">Poli</span>
            </a>
        </li>
        <li>
            <div class="logout-li">
                <a href="logout.php">
                    <img src="img/logout.png" alt="">
                    <span class="menu-text">Logout</span>
            </div>
            </a>
        </li>
    </ul>
</aside>

<script src="script.js"></script>