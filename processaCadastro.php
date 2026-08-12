```php
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Realizado</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="container">

        <h1>Cadastro realizado!</h1>

        <?php

        
        $nome = $_POST["nome1"];
        $idade = $_POST["idade2"];
        $profissao = $_POST["profissao3"];
        $salario = $_POST["salario4"];
        $experiencia = $_POST["experiencia5"];

        
        echo "<p><strong>Nome:</strong> $nome</p>";
        echo "<p><strong>Idade:</strong> $idade anos</p>";
        echo "<p><strong>Profissão:</strong> $profissao</p>";
        echo "<p><strong>Salário pretendido:</strong> R$ $salario</p>";
        echo "<p><strong>Experiência anterior:</strong> $experiencia</p>";

        ?>

        <hr>

        <h2>Mensagem</h2>

        <?php

        
        echo "<p>Olá, <strong>$nome</strong>! Recebemos seu cadastro para a profissão de <strong>$profissao</strong>.</p>";

        echo "<p>Agradecemos por compartilhar sua experiência: <strong>$experiencia</strong>. Seus dados foram registrados para análise da equipe.</p>";

        ?>

        <a href="cadastro.html">
            <button type="button">Voltar ao formulário</button>
        </a>

    </div>

</body>

</html>
```
