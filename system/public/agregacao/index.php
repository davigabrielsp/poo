<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        include_once("Funcionario.php");
        include_once("Departamento.php");

    $f1 = new Funcionario("Silva", "Engenheiro de Software");
    $f2 = new Funcionario("Oliveira", "Front End");
    $f3 = new Funcionario("Carlos", "Designer");

    $d1 = new Departamento("TI");
    $d2 = new Departamento("Marketing");

    $d1->inserirFuncionarios($f1);
    $d1->inserirFuncionarios($f2);
    $d2->inserirFuncionarios($f3);
    ?>

    <h1><?= $d1->nomeDepartamento;?></h1>
    <?= $d1->listarFuncionario(); ?>

    <h1><?= $d2->nomeDepartamento; ?></h1>
    <?= $d2->listarFuncionario(); ?>
</body>
</html>