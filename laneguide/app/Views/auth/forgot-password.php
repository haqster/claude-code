<section class="auth-section">
    <div class="auth-card">
        <h1>Reset Your Password</h1>
        <p class="auth-sub">Enter your email and we'll send you a reset link.</p>

        <form action="/forgot-password" method="POST" novalidate>
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required autofocus>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Send Reset Link</button>
        </form>

        <p class="auth-back"><a href="/login">&larr; Back to Login</a></p>
    </div>
</section>
