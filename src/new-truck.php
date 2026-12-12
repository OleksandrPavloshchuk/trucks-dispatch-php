<?php
$is_action = $_SERVER['REQUEST_METHOD'] === 'POST';
$title = $is_action ? 'Вантажівку зареєстровано' : 'Прибула вантажівка';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?></title>
</head>
<body>
<a href="index.php">Головна сторінка</a>
<h1><?= $title ?></h1>
<hr/>

<?php if ($is_action) {
    $name = $_POST["name"];
    $capacity = $_POST["capacity"];
    $truck = new Truck($name, floatval($capacity));
    $truckArrived = new TruckArrived($truck);
    $registration_result = (new DispatchService())->registerTruck($truckArrived);
    ?>
    <table>
        <tr>
            <td>Назва</td>
            <td><?= $name ?></td>
        </tr>
        <tr>
            <td>Вантажопідйомність</td>
            <td><?= $capacity ?></td>
        </tr>
    </table>
<?php } else { ?>
    <form method="post" action="">
        <label>
            Назва:
            <input type="text" name="name"/>
        </label>
        <label>
            Вантажопідйомність:
            <input type="number" name="capacity"/>
        </label>
        <input type="submit" value="Зареєструвати вантажівку"/>
    </form>
<?php } ?>

</body>
</html>


