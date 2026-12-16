<?php
require 'includes/functions.php';

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Enter your username and password.';
    } else {
        try {
            $statement = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = ?');
            $statement->execute([$username]);
            $user = $statement->fetch();
        } catch (PDOException $ex) {
            exit('Could not log in. Try again.');
        }

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            header('Location: index.php');
            exit;
        }
        $error = 'Wrong username or password.';
    }
}

require 'includes/header.php';
?>

<h2>Admin login</h2>

<?php if ($error !== ''): ?>
    <p class="error"><?= e($error) ?></p>
<?php endif; ?>

<form method="post" action="login.php" id="login-form" novalidate>
    <?= csrf_field() ?>
    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= e($username) ?>">

    <label for="password">Password</label>
    <input type="password" id="password" name="password">

    <ul class="error" id="js-errors" hidden></ul>
    <button type="submit">Log in</button>
</form>

<?php require 'includes/footer.php'; ?>