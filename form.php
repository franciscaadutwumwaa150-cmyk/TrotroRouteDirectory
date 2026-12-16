<?php
require 'includes/functions.php';
require_login();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$errors = [];
$route_name = '';
$station = '';
$stops = [];

// DELETE
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    check_csrf();
    try {
        $pdo->prepare('DELETE FROM routes WHERE id = ?')->execute([$id]);
    } catch (PDOException $ex) {
        exit('Could not delete the route.');
    }
    header('Location: index.php');
    exit;
}

// EDIT: load the existing route into the form
if ($id > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    try {
        $statement = $pdo->prepare('SELECT route_name, station FROM routes WHERE id = ?');
        $statement->execute([$id]);
        $route = $statement->fetch();
        if (!$route) {
            exit('Route not found.');
        }
        $route_name = $route['route_name'];
        $station = $route['station'];

        $statement = $pdo->prepare(
            'SELECT stop_name, fare_from_start FROM stops WHERE route_id = ? ORDER BY stop_order'
        );
        $statement->execute([$id]);
        foreach ($statement->fetchAll() as $row) {
            $stops[] = ['name' => $row['stop_name'], 'fare' => $row['fare_from_start']];
        }
    } catch (PDOException $ex) {
        exit('Could not load the route.');
    }
}

// SAVE (add or edit)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $route_name = trim($_POST['route_name'] ?? '');
    $station = trim($_POST['station'] ?? '');
    $names = is_array($_POST['stop_name'] ?? null) ? $_POST['stop_name'] : [];
    $fares = is_array($_POST['fare'] ?? null) ? $_POST['fare'] : [];

    foreach ($names as $i => $name) {
        $name = trim((string) $name);
        $fare = trim((string) ($fares[$i] ?? ''));
        if ($name !== '' || $fare !== '') {   // ignore empty rows
            $stops[] = ['name' => $name, 'fare' => $fare];
        }
    }

    // Validation
    if ($route_name === '') {
        $errors[] = 'Route name is required.';
    }
    if ($station === '') {
        $errors[] = 'Station is required.';
    }
    if (count($stops) < 2) {
        $errors[] = 'Add at least 2 stops.';
    }
    foreach ($stops as $i => $stop) {
        if ($stop['name'] === '' || !is_numeric($stop['fare']) || $stop['fare'] < 0) {
            $errors[] = 'Stop ' . ($i + 1) . ' needs a name and a fare of 0 or more.';
        }
    }

    if (!$errors) {
        try {
            $pdo->beginTransaction();

            if ($id > 0) {
                $statement = $pdo->prepare('UPDATE routes SET route_name = ?, station = ? WHERE id = ?');
                $statement->execute([$route_name, $station, $id]);
                $pdo->prepare('DELETE FROM stops WHERE route_id = ?')->execute([$id]);
                $savedId = $id;
            } else {
                $statement = $pdo->prepare('INSERT INTO routes (route_name, station) VALUES (?, ?)');
                $statement->execute([$route_name, $station]);
                $savedId = (int) $pdo->lastInsertId();
            }

            $insert = $pdo->prepare(
                'INSERT INTO stops (route_id, stop_name, stop_order, fare_from_start) VALUES (?, ?, ?, ?)'
            );
            foreach ($stops as $i => $stop) {
                $insert->execute([$savedId, $stop['name'], $i + 1, $stop['fare']]);
            }

            $pdo->commit();
            header('Location: route.php?id=' . $savedId);
            exit;
        } catch (PDOException $ex) {
            $pdo->rollBack();
            if ($ex->getCode() === '23000') {
                $errors[] = 'A route with that name already exists.';
            } else {
                $errors[] = 'Could not save the route. Try again.';
            }
        }
    }
}

// Always show at least 4 stop rows
while (count($stops) < 4) {
    $stops[] = ['name' => '', 'fare' => ''];
}

require 'includes/header.php';
?>

<h2><?= $id > 0 ? 'Edit route' : 'Add route' ?></h2>

<?php if ($errors): ?>
    <ul class="error">
        <?php foreach ($errors as $error): ?>
            <li><?= e($error) ?></li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>

<form method="post" action="form.php" id="route-form" novalidate>
    <?= csrf_field() ?>
    <input type="hidden" name="id" value="<?= $id ?>">

    <label for="route_name">Route name</label>
    <input type="text" id="route_name" name="route_name" value="<?= e($route_name) ?>">

    <label for="station">Boarding station</label>
    <input type="text" id="station" name="station" value="<?= e($station) ?>">

    <h3>Stops in travel order (first stop fare is 0)</h3>
    <?php foreach ($stops as $stop): ?>
        <div class="stop-row">
            <input type="text" name="stop_name[]" placeholder="Stop name" value="<?= e($stop['name']) ?>">
            <input type="number" name="fare[]" step="0.01" min="0" placeholder="Fare" value="<?= e($stop['fare']) ?>">
        </div>
    <?php endforeach; ?>

    <ul class="error" id="js-errors" hidden></ul>
    <button type="submit">Save route</button>
</form>

<?php require 'includes/footer.php'; ?>