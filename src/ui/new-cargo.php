<?php
$is_action = $_SERVER['REQUEST_METHOD'] === 'POST';
$title = $is_action ? 'Вантаж зареєстровано' : 'Прибув вантаж';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
</head>
<body>
<a href="../index.php">Головна сторінка</a>
<h1><?= $title ?></h1>
<hr/>

<?php if ($is_action) {
    $name = $_POST["name"];
    $weight = $_POST["weight"];

    include_once __DIR__ . "/../services/DispatchService.php";

    $cargo = new Cargo($name, floatval($weight));
    $cargoArrived = new CargoArrived($cargo);
    $registration_result = (new DispatchService())->registerCargo($cargoArrived);

    include_once __DIR__ . "/../cargo-utils.php";
    ?>
    <?= message($registration_result) ?>
<?php } else { ?>
    <form method="post" action="">
        <label>
            Назва:
            <input type="text" name="name"/>
        </label>
        <label>
            Вага:
            <input type="number" name="weight"/>
        </label>
        <input type="submit" value="Зареєструвати вантаж"/>
    </form>
<?php } ?>

</body>
</html>


