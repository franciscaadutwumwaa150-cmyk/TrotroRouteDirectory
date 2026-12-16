<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trotro Route Directory</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body>
<header>
    <h1>Trotro Route Directory</h1>
    <nav>
        <a href="index.php">Routes</a>
        <?php if (is_logged_in()): ?>
            <a href="form.php">Add route</a>
            <form method="post" action="logout.php">
                <?= csrf_field() ?>
                <button type="submit">Log out</button>
            </form>
        <?php else: ?>
            <a href="login.php">Admin login</a>
        <?php endif; ?>
    </nav>
</header>
<main>

</main>
<footer>
    <p>DICT237 mini project</p>
</footer>
</body>
</html>