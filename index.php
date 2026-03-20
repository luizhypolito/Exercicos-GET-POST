<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercicios Formulário</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">

        <div class="row text-center fw-bold ">

            <h1>Exercicios GET e POST</h1>

        </div>

        <div class="row">
            <div class="col-6">

                <div class="card shadow">
                    <div class="card-body">
                        <form action="valor.php" method="POST">
                            <p>Sistema de Pedidos com Adicionais</p>
                            <div class="mb-3">
                                <label for="campoNome" class="form-label">Insira o seu nome:
                                </label>
                                <input type="text" class="form-control" id="campoNome" name="txtNome">
                            </div>
                            <p>Escolhas seus adicionais:</p>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="bacon" id="checkBacon" name="adicionais[]">
                                <label class="form-check-label" for="checkBacon">
                                    Bacon: R$ 3,00
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="cheddar" id="checkCheddar" name="adicionais[]">
                                <label class="form-check-label" for="checkCheddar">
                                    Cheddar Cremoso: R$ 2,50
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Cebola" id="checkCebola" name="adicionais[]">
                                <label class="form-check-label" for="checkCebola">
                                    Cebola Caramelizada: R$ 2,00
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="Ham" id="checkHam" name="adicionais[]">
                                <label class="form-check-label" for="checkHam">
                                    Hambúrguer Extra: R$ 5,00
                                </label>
                            </div>
                            <div class="row text-center p-4  vstack gap-3">
                                <button type="reset" class="btn btn-warning">Limpar Dados</button>
                                <button type="submit" class="btn btn-success">Enviar</button>
                            </div>
                        </form>
                    </div>
                </div>


            </div>
            <div class="col-6" id="Borda">

                <div class="card shadow">
                    <div class="card-body">
                        <p>Gerador de Tabuada Dinâmica</p>
                        <form action=" " method="GET">
                            <div class="mb-3">
                                <label for="campoConsumo" class="form-label">Escolha o número:
                                </label>
                                <input type="number" class="form-control" id="campoconsumo" name="txtConsumo">
                            </div>
                            <div class="row text-center p-4  vstack gap-3">
                                <button type="reset" class="btn btn-warning">Limpar Dados</button>
                                <button type="submit" class="btn btn-success">Enviar</button>
                            </div>

                        </form>
                    </div>
                </div>


            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>