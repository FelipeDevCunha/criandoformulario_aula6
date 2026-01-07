<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrando Produto</title>
</head>

<body>
    <form action="produto.php" method="post">
        <label for="Título">Lista</label>
        <input type="text" name="codigo">
        <br><br>
        <label name="produto">Qual produto?</label>
        <input type="string" name="produto">
        <br><br>
        <label name="dataEntrega">Em qual data foi entregue?</label>
        <input type="number" name="dataEntrega">
        <br><br>
        <label name="quantidade">Qual é quantidade?</label>
        <input type="number" name="quantidade">
        <br><br>
        <label name="dataValidade">Qual é a data de vencimento?</label>
        <input type="date" name="dataValidade">

        <input type="submit">

    </form>
</body>

</html>