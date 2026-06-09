<div class="login-overlay">
    <form method="post" action="?page=login" class="modal-login-card">
        <a class="modal-close" href="?page=home" aria-label="Tutup login">&times;</a>
        <div class="modal-logo">
            <span class="logo-mark"><span></span></span>
            <strong>GHAVA<br>LAUNDRY</strong>
        </div>
        <h1>Login Admin</h1>
        <p>Masuk untuk mengakses dashboard admin</p>
        <label>
            Username
            <span class="modal-field user">
                <input name="username" required autofocus placeholder="Masukkan username">
            </span>
        </label>
        <label>
            Password
            <span class="modal-field lock">
                <input type="password" name="password" required placeholder="Masukkan password">
            </span>
        </label>
        <button class="modal-login-button" type="submit">Login</button>
        <div class="modal-divider"><span>atau</span></div>
        <a class="back-home-button" href="?page=home">Kembali ke Beranda</a>
    </form>
</div>
