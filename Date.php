<?php

date_default_timezone_set("Asia/Manila");


$datetimeNow = date("l, F d, Y | h:i:s A");


$philippines = new DateTime("now", new DateTimeZone("Asia/Manila"));




$nationals= [];
$newyear = [
    "date" => "January 1, 2026",
    "name" => "New Year's Day",
    "type" => "Regular Holiday",
    "img" => "NewYear.jpg",
];
$nationals[] = $newyear;

$independence = [
    "date" => "June 12, 2026",
    "name" => "Independence Day",
    "type" => "Regular Holiday",
    "img" => "Independent day.jpg",
];
$nationals[] = $independence;
    $ninoy = [
    "date" => "August 21, 2026",
    "name" => "Ninoy Aquin Day",
    "type" => "Regular Holiday",
    "img" => "Ninoy.jpg",
];
$nationals[] = $ninoy;

$heroes = [
    "date" => "August 31, 2026",
    "name" => "National Heroes Day",
    "type" => "Regular Holiday",
    "img" => "National.png",
];
$nationals[] = $heroes;
$bonifacio = [
    "date" => "November 30, 2026",
    "name" => "Bonifacio Day",
    "type" => "Regular Holiday",
    "img" => "Bonifacio.jpeg",
];
$nationals[] = $bonifacio;


$rizal = [
    "date" => "Decemeber 30, 2026",
    "name" => "Rizal Day",
    "type" => "Regular Holiday",
    "img" => "National.png",
];
$nationals[] = $rizal;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>PHILIPPINE HOLIDAYS 2026</title>
<link rel="stylesheet" href="styles.css">
</head>

<body>

<header>
    <h1>PHILIPPINE HOLIDAYS 2026</h1>
    <div><?= $datetimeNow ?></div>
</header>

<div class="table">
<?php foreach ($nationals as $holiday): ?>

    <div class="index">
        <img src="<?= $holiday['img'] ?>" alt="<?= $holiday['name'] ?>">
        <div class="card-content">
            <h3><?= $holiday['name'] ?></h3>
            <p><?= $holiday['date'] ?></p>
            <small><?= $holiday['type'] ?></small>
        </div>
    </div>
<?php endforeach; ?>
</div>

<footer>
    <p>
        Philippines: <?= $philippines->format("h:i:s A") ?> |
        
    </p>
    <p><strong>Created by: Mervin V. Silverio Jr.</strong></p>
</footer>

</body>
</html>
