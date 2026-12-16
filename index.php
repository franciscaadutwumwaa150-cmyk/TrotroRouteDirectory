<?php
require 'includes/functions.php';
try {
    $rows = $pdo->query(
        'SELECT routes.id, route_name, station, stop_name, fare_from_start
        FROM routes
        JOIN stops ON stops.route_id = routes.id
        ORDER BY route_name, stop_order'
    )->fetchAll();
} catch (PDOException $ex) {
    exit('Could not load the routes.');
}

// Put each route's stops together
$routes = [];
foreach ($rows as $row) {
    $id = $row['id'];
    $routes[$id]['name'] = $row['route_name'];
    $routes[$id]['station'] = $row['station'];
    $routes[$id]['stops'][] = $row;
}
require 'includes/header.php';
?>

<label for="search">Search by stop name</label>
<input type="search" id="search" placeholder="e.g. Sofoline" autocomplete="off">
<p id="result-count"></p>

<?php foreach ($routes as $id => $route): ?>
    <article class="route-card">
        <h2><a href="route.php?id=<?=(int) $id ?>"><?=  e($route['name']) ?></h2>
        <p>Board at <?= e($route['station']) ?></p>
        <ul>
            <?php foreach ($route['stops'] as $stop): ?>
                <li class="stop"><?= e($stop['stop_name']) ?> - GH¢ <?= e($stop['fare_from_start']) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php if (is_logged_in()): ?>
        <a href="form.php?id=<?= (int) $id ?>">Edit</a>
    <form method="post" action="form.php">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="delete">
        <input type="hidden" name="id" value="<?= (int) $id ?>">
        <button type="submit">Delete</button>
    </form>
    <?php endif; ?>
    </article>
<?php endforeach; ?>
<p id="no-results" hidden>No routes found.</p>
<?php require 'includes/footer.php'; ?>