<form action="<?= basePath() ?>/register" method="POST" class="auth-form">
    <h2>Register</h2>

    <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" required autofocus>
    </div>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required minlength="6">
    </div>

    <div class="form-group">
        <label for="password_confirm">Confirm Password</label>
        <input type="password" id="password_confirm" name="password_confirm" required minlength="6">
    </div>

    <button type="submit" class="btn btn-primary btn-block">Register</button>

    <p class="auth-footer">
        Already have an account? <a href="<?= basePath() ?>/login">Login</a>
    </p>
</form>
