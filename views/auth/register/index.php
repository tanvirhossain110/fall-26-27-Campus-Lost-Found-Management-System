<?php $method = $_SERVER["REQUEST_METHOD"]; $title = "Register"; require __DIR__ . "/../../layouts/header.php"; ?>
<section class="auth-card auth-register-card">
    <span class="eyebrow">Join the campus community</span>
    <h2>Create your account</h2>
    <p class="muted-copy">Register with your campus role to access the relevant modules.</p>
    <?php if ($error !== ""): ?><div class="notice notice-error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post" action="index.php?page=register" class="form-grid one-column">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
        <label>Account Role<select name="role" required><option value="">Select your role</option><?php foreach (["Student", "Faculty", "Officer", "Verifier"] as $role): ?><option value="<?= $role ?>" <?= ($_POST["role"] ?? "") === $role ? "selected" : "" ?>><?= $role ?></option><?php endforeach; ?></select></label>
        <label>Full Name<input type="text" name="full_name" value="<?= htmlspecialchars($_POST["full_name"] ?? "") ?>" maxlength="120" required></label>
        <label>Email Address<input type="email" name="email" value="<?= htmlspecialchars($_POST["email"] ?? "") ?>" autocomplete="username" required></label>
        <label>Mobile Number<input type="tel" name="phone" value="<?= htmlspecialchars($_POST["phone"] ?? "") ?>" placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" maxlength="11" required></label>
        <label>Password<input type="password" name="password" minlength="6" autocomplete="new-password" required></label>
        <label>Confirm Password<input type="password" name="confirm" minlength="6" autocomplete="new-password" required></label>
        <button class="auth-submit" type="submit">Create Account</button>
    </form>
    <p class="auth-switch">Already have an account? <a href="index.php?page=login">Sign in</a></p>
    <p class="small-note">Administrator accounts are created by the system administrator.</p>
</section>
<?php require __DIR__ . "/../../layouts/footer.php"; ?>
