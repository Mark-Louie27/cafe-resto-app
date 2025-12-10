<?php require __DIR__ . '/../layouts/header.php'; ?>
<h2>Forgot Password</h2>
<form method="post" action="/auth/forgot">
    <label>Email<input type="email" name="email"></label>
    <button type="submit">Send Reset Link</button>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
