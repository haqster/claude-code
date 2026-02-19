<section class="auth-section">
    <div class="auth-card auth-card--wide">
        <h1>Create Your Account</h1>
        <p class="auth-sub">Already have an account? <a href="/login">Login</a></p>

        <form action="/register" method="POST" novalidate>
            <?= csrf_field() ?>

            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First Name <span class="req">*</span></label>
                    <input type="text" id="first_name" name="first_name"
                           value="<?= htmlspecialchars(flash('old_first_name') ?? '') ?>"
                           required autofocus>
                </div>
                <div class="form-group">
                    <label for="last_name">Last Name <span class="req">*</span></label>
                    <input type="text" id="last_name" name="last_name"
                           value="<?= htmlspecialchars(flash('old_last_name') ?? '') ?>"
                           required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address <span class="req">*</span></label>
                <input type="email" id="email" name="email"
                       value="<?= htmlspecialchars(flash('old_email') ?? '') ?>"
                       required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="company">Company / Firm</label>
                    <input type="text" id="company" name="company"
                           value="<?= htmlspecialchars(flash('old_company') ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone"
                           value="<?= htmlspecialchars(flash('old_phone') ?? '') ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password <span class="req">*</span></label>
                    <input type="password" id="password" name="password"
                           required minlength="8"
                           placeholder="Minimum 8 characters">
                </div>
                <div class="form-group">
                    <label for="password_confirm">Confirm Password <span class="req">*</span></label>
                    <input type="password" id="password_confirm" name="password_confirm"
                           required minlength="8">
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Create Account</button>

            <p class="terms-note">By registering, you agree to our Terms of Service and Privacy Policy.</p>
        </form>
    </div>
</section>
