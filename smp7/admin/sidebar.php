<?php
$current = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar" id="sidebar">

    <!-- Brand -->
    <div class="sidebar-brand">
        <img src="../assets/image/logo.jpg" alt="Logo" style="width:20%; height:100%; object-fit:cover;">
        <div>
            <div class="brand-name">SMPN 7 Manado</div>
            <div class="brand-sub">Panel Admin</div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="sidebar-section-label">Menu Utama</div>

        <a href="dashboard.php" class="sidebar-nav-link <?= $current == 'dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <div class="sidebar-section-label" style="margin-top:12px;">Manajemen</div>

        <a href="pengumuman.php" class="sidebar-nav-link <?= $current == 'pengumuman.php' ? 'active' : '' ?>">
            <i class="bi bi-megaphone"></i>
            Pengumuman
        </a>

        <a href="pengaduan.php" class="sidebar-nav-link <?= $current == 'pengaduan.php' ? 'active' : '' ?>">
            <i class="bi bi-chat-square-dots"></i>
            Data Pengaduan
        </a>

        <div class="sidebar-section-label" style="margin-top:12px;">Akun</div>

        <a href="../logout.php" class="sidebar-nav-link logout-link"
            onclick="return confirm('Yakin ingin logout?')">
            <i class="bi bi-box-arrow-right"></i>
            Logout
        </a>
    </nav>

    <!-- User Footer -->
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?>
            </div>
            <div class="user-info">
                <span class="user-name"><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?></span>
                <span class="user-role">Administrator</span>
            </div>
        </div>
    </div>

</div>