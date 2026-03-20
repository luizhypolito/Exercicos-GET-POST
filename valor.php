<?php

$name = $_POST['txtNome'];
$valor = 20;
$valorfinal = 0;
$adicionais = $_POST['adicionais'] ?? [];

for ($i = 0; $i < count($adicionais); $i++) {

    if ($adicionais[$i] == "bacon") {
        $valorfinal += 3.00;
    } else if ($adicionais[$i] == "cheddar") {
        $valorfinal += 2.50;
    } else if ($adicionais[$i] == "Cebola") {
        $valorfinal += 2.00;
    } else if ($adicionais[$i] == "Ham") {
        $valorfinal +=  5.00;
    }
}
$valorfinal += $valor;

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>

    <div class="d-flex p-2 mx-auto p-2 row text-center" style="width: 200px;">
        <div class="card shadow ">
            <div class="card-body">
                <div class="res">
                    <?php echo "Nome do pedido:" ?>
                    <?php echo $name ?>
                    <br>
                    <?php echo "Valor a pagar: " ?>
                    <?php echo number_format($valorfinal, 2, ',', '.'); ?>
                    <br>
                    <?php echo 'Adicionais: <br>' ?>
                    <?php for ($i = 0; $i < count($adicionais); $i++) {?>
                         <?php if ($adicionais[$i] == "bacon") { 
                           echo 'Bacon  <br>';
                        }?><?php  if ($adicionais[$i] == "cheddar") {
                            echo 'Cheddar <br>';
                        }?><?php  if ($adicionais[$i] == "Cebola") {
                          echo 'Cebola <br>';
                        }?><?php  if ($adicionais[$i] == "Ham") {
                           echo 'Hamburguer <br>';
                        }?><?php
                    } ?> 
                   
                    <br>
                    <a href="index.php">
                        <button type="button" class="btn btn-primary">Voltar</button>
                    </a>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>

</body>

</html>