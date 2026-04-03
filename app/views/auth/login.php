<form action="<?= basePath() ?>/login" method="POST" class="auth-form">
    <h2>Login</h2>

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required autofocus>
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>
    </div>

    <button type="submit" class="btn btn-primary btn-block">Login</button>

    <p class="auth-footer">
        Don't have an account? <a href="<?= basePath() ?>/register">Register</a>
    </p>
</form>
