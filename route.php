<?php
require 'includes/functions.php';

$id = (int) ($_GET['id'] ?? 0);

try{
    $statement = $pdo->prepare(
        'SELECT route_name, station, stop_name, fare_from_start
        FROM routes
        JOIN stops ON stops.route_id = routes.id
        WHERE routes.id = ?
        ORDER BY stop_order'
    );
    $statement->execute([$id]);
    $stops = $statement->fetchAll();
} catch(PDOException $ex) {
    exit('Could not load the route.');
}

require 'includes/header.php';
?>

<?php if (!$stops): ?>
    <p>Route not found. <a href="index.php">Back to all routes</a></p>
<?php else: ?>
    <h2><?= e($stops[0]['route_name']) ?></h2>
    <p>Board at <?= e($stops[0]['station']) ?></p>
    <table>
        <tr><th>No.</th><th>Stop</th><th>Fare from start</th></tr>
        <?php foreach ($stops as $i => $stop): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= e($stop['stop_name']) ?></td>
                <td>GH¢ <?= e($stop['fare_from_start']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <p><a href="index.php">Back to all routes</a></p>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>