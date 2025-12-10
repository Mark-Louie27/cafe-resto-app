<?php require __DIR__ . '/../layouts/header.php'; ?>
<h2>Register</h2>
<form method="post" action="/auth/register">
    <label>Name<input type="text" name="name"></label>
    <label>Email<input type="email" name="email"></label>
    <label>Password<input type="password" name="password"></label>
    <button type="submit">Register</button>
</form>
<?php require __DIR__ . '/../layouts/footer.php'; ?>
