<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <a href="index.php" class="logo">💊 PharmaAI</a>
    
    <div class="nav-links">
        <a href="index.php">Ana Sayfa</a>
        
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="history.php">Geçmiş</a>
            <a href="logout.php" class="btn-nav" style="color:#ff6b6b; border-color:#ff6b6b;">Çıkış Yap</a>
        <?php else: ?>
            <a href="login.php" class="btn-nav">Giriş Yap</a>
            <a href="register.php" class="btn-nav">Kayıt Ol</a>
        <?php endif; ?>
    </div>
</nav>

<div class="wave-container">
    <div class="wave"></div>
    <div class="wave"></div>
    <div class="wave"></div>
</div>