<section class="auth-section">
    <div class="auth-card">
        <h1>Login to Lane Guide</h1>
        <p class="auth-sub">Don't have an account? <a href="/register">Subscribe now</a></p>

        <form action="/login" method="POST" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars(flash('old_email') ?? '') ?>"
                       required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-footer">
                <a href="/forgot-password" class="forgot-link">Forgot your password?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>
    </div>
</section>
