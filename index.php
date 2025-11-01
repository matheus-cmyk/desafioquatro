<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercícios de Lógica com PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 20px;
        }
        h2 {
            background-color: #007BFF;
            color: white;
            padding: 10px;
            border-radius: 5px;
        }
        form {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }
        input, select, button {
            margin: 5px 0;
            padding: 5px;
        }
        .resultado {
            background: #e9ecef;
            padding: 8px;
            border-radius: 4px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // 1. Conversor de Moedas
    if (isset($_POST['real'], $_POST['cotacao']) && !empty($_POST['real']) && !empty($_POST['cotacao'])) {
        $real = floatval($_POST['real']);
        $cotacao = floatval($_POST['cotacao']);
        $dolar = $real / $cotacao;
        $res1 = "R$ " . number_format($real, 2, ',', '.') . " equivalem a US$ " . number_format($dolar, 2, ',', '.');
    }

    // 2. Área e Perímetro
    if (isset($_POST['base'], $_POST['altura']) && !empty($_POST['base']) && !empty($_POST['altura'])) {
        $base = floatval($_POST['base']);
        $altura = floatval($_POST['altura']);
        $area = $base * $altura;
        $perimetro = 2 * ($base + $altura);
        $res2 = "Área: {$area} m² | Perímetro: {$perimetro} m";
    }

    // 3. Consumo de Combustível
    if (isset($_POST['distancia'], $_POST['combustivel']) && !empty($_POST['distancia']) && !empty($_POST['combustivel'])) {
        $consumo = floatval($_POST['distancia']) / floatval($_POST['combustivel']);
        $res3 = "Consumo médio: " . number_format($consumo, 2, ',', '.') . " Km/L";
    }

    // 4. Situação do Aluno
    if (isset($_POST['n1'], $_POST['n2'])) {
        $n1 = floatval($_POST['n1']);
        $n2 = floatval($_POST['n2']);
        $media = ($n1 + $n2) / 2;
        if ($media >= 7) $situacao = "Aprovado";
        elseif ($media >= 4) $situacao = "Em Recuperação";
        else $situacao = "Reprovado";
        $res4 = "Média: {$media} | Situação: {$situacao}";
    }

    // 5. Verificador de Idade
    if (isset($_POST['nascimento']) && !empty($_POST['nascimento'])) {
        $anoAtual = date("Y");
        $idade = $anoAtual - intval($_POST['nascimento']);
        if ($idade < 16) $msg = "Não pode votar";
        elseif (($idade >= 16 && $idade < 18) || $idade >= 70) $msg = "Voto Facultativo";
        else $msg = "Voto Obrigatório";
        $res5 = "Idade: {$idade} anos | {$msg}";
    }

    // 6. Par ou Ímpar
    if (isset($_POST['numero_parimpar'])) {
        $num = intval($_POST['numero_parimpar']);
        $tipo = ($num % 2 == 0) ? "PAR" : "ÍMPAR";
        $res6 = "O número {$num} é {$tipo}";
    }

    // 7. Dia da Semana
    if (isset($_POST['dia'])) {
        switch ($_POST['dia']) {
            case 1: $res7 = "1 - Domingo"; break;
            case 2: $res7 = "2 - Segunda-feira"; break;
            case 3: $res7 = "3 - Terça-feira"; break;
            case 4: $res7 = "4 - Quarta-feira"; break;
            case 5: $res7 = "5 - Quinta-feira"; break;
            case 6: $res7 = "6 - Sexta-feira"; break;
            case 7: $res7 = "7 - Sábado"; break;
            default: $res7 = "Número inválido!";
        }
    }

    // 8. Calculadora Simples
    if (isset($_POST['op1'], $_POST['op2'], $_POST['operacao'])) {
        $a = floatval($_POST['op1']);
        $b = floatval($_POST['op2']);
        switch ($_POST['operacao']) {
            case "somar": $res8 = "{$a} + {$b} = " . ($a + $b); break;
            case "subtrair": $res8 = "{$a} - {$b} = " . ($a - $b); break;
            case "multiplicar": $res8 = "{$a} × {$b} = " . ($a * $b); break;
            case "dividir":
                if ($b != 0) $res8 = "{$a} ÷ {$b} = " . ($a / $b);
                else $res8 = "Erro: divisão por zero!";
                break;
        }
    }

    // 9. Mês por Extenso
    if (isset($_POST['mes'])) {
        $meses = [1=>"Janeiro","Fevereiro","Março","Abril","Maio","Junho","Julho","Agosto","Setembro","Outubro","Novembro","Dezembro"];
        $res9 = isset($meses[$_POST['mes']]) ? "{$meses[$_POST['mes']]}" : "Número inválido!";
    }

    // 10. Fatorial
    if (isset($_POST['fat'])) {
        $n = intval($_POST['fat']);
        $fatorial = 1;
        for ($i = $n; $i > 1; $i--) $fatorial *= $i;
        $res10 = "O fatorial de {$n} é {$fatorial}";
    }

    // 11. Somatório
    if (isset($_POST['somatorio'])) {
        $n = intval($_POST['somatorio']);
        $soma = 0;
        for ($i = 1; $i <= $n; $i++) $soma += $i;
        $res11 = "A soma de 1 até {$n} é {$soma}";
    }

    // 12. Pares no Intervalo
    if (isset($_POST['inicio'], $_POST['fim'])) {
        $inicio = intval($_POST['inicio']);
        $fim = intval($_POST['fim']);
        $pares = [];
        for ($i = $inicio; $i <= $fim; $i++) if ($i % 2 == 0) $pares[] = $i;
        $res12 = "Pares entre {$inicio} e {$fim}: " . implode(", ", $pares);
    }

    // 13. Média de Vários Valores
    if (isset($_POST['notas'])) {
        $notas = array_map('floatval', $_POST['notas']);
        $media = array_sum($notas) / count($notas);
        $res13 = "Média das notas: " . number_format($media, 2, ',', '.');
    }

    // 14. Lista de Compras
    if (isset($_POST['itens'])) {
        $res14 = "Itens selecionados: " . implode(", ", $_POST['itens']);
    }

    // 15. Maior Valor
    if (isset($_POST['numeros'])) {
        $numeros = array_map('floatval', $_POST['numeros']);
        $maior = max($numeros);
        $res15 = "O maior número digitado foi: {$maior}";
    }
}
?>

<h1>Exercícios de Lógica com PHP</h1>

<h2>Bloco 1: Algoritmos Sequenciais</h2>
<form method="post">
    <b>1. Conversor de Moedas:</b><br>
    Valor em R$: <input type="number" step="0.01" name="real">
    Cotação do Dólar: <input type="number" step="0.01" name="cotacao">
    <button type="submit">Converter</button>
    <div class="resultado"><?= $res1 ?? '' ?></div>
</form>

<form method="post">
    <b>2. Área e Perímetro:</b><br>
    Base: <input type="number" step="0.01" name="base">
    Altura: <input type="number" step="0.01" name="altura">
    <button type="submit">Calcular</button>
    <div class="resultado"><?= $res2 ?? '' ?></div>
</form>

<form method="post">
    <b>3. Consumo de Combustível:</b><br>
    Distância (Km): <input type="number" step="0.1" name="distancia">
    Combustível (L): <input type="number" step="0.1" name="combustivel">
    <button type="submit">Calcular</button>
    <div class="resultado"><?= $res3 ?? '' ?></div>
</form>

<h2>Bloco 2: Condicionais if/else</h2>
<form method="post">
    <b>4. Situação do Aluno:</b><br>
    Nota 1: <input type="number" step="0.1" name="n1">
    Nota 2: <input type="number" step="0.1" name="n2">
    <button type="submit">Ver Resultado</button>
    <div class="resultado"><?= $res4 ?? '' ?></div>
</form>

<form method="post">
    <b>5. Verificador de Idade:</b><br>
    Ano de Nascimento: <input type="number" name="nascimento">
    <button type="submit">Verificar</button>
    <div class="resultado"><?= $res5 ?? '' ?></div>
</form>

<form method="post">
    <b>6. Par ou Ímpar:</b><br>
    Número: <input type="number" name="numero_parimpar">
    <button type="submit">Verificar</button>
    <div class="resultado"><?= $res6 ?? '' ?></div>
</form>

<h2>Bloco 3: Condicionais switch/case</h2>
<form method="post">
    <b>7. Dia da Semana:</b><br>
    Número (1–7): <input type="number" name="dia" min="1" max="7">
    <button type="submit">Mostrar</button>
    <div class="resultado"><?= $res7 ?? '' ?></div>
</form>

<form method="post">
    <b>8. Calculadora Simples:</b><br>
    N1: <input type="number" step="0.1" name="op1">
    N2: <input type="number" step="0.1" name="op2">
    Operação:
    <select name="operacao">
        <option value="somar">Somar</option>
        <option value="subtrair">Subtrair</option>
        <option value="multiplicar">Multiplicar</option>
        <option value="dividir">Dividir</option>
    </select>
    <button type="submit">Calcular</button>
    <div class="resultado"><?= $res8 ?? '' ?></div>
</form>

<form method="post">
    <b>9. Mês por Extenso:</b><br>
    Número (1–12): <input type="number" name="mes" min="1" max="12">
    <button type="submit">Mostrar</button>
    <div class="resultado"><?= $res9 ?? '' ?></div>
</form>

<h2>Bloco 4: Laços de Repetição</h2>
<form method="post">
    <b>10. Fatorial:</b><br>
    Número: <input type="number" name="fat">
    <button type="submit">Calcular</button>
    <div class="resultado"><?= $res10 ?? '' ?></div>
</form>

<form method="post">
    <b>11. Somatório:</b><br>
    Número: <input type="number" name="somatorio">
    <button type="submit">Calcular</button>
    <div class="resultado"><?= $res11 ?? '' ?></div>
</form>

<form method="post">
    <b>12. Pares no Intervalo:</b><br>
    Início: <input type="number" name="inicio">
    Fim: <input type="number" name="fim">
    <button type="submit">Mostrar</button>
    <div class="resultado"><?= $res12 ?? '' ?></div>
</form>

<h2>Bloco 5: Manipulação de Arrays</h2>
<form method="post">
    <b>13. Média de 5 Notas:</b><br>
    <?php for ($i=1;$i<=5;$i++): ?>
        Nota <?= $i ?>: <input type="number" step="0.1" name="notas[]"><br>
    <?php endfor; ?>
    <button type="submit">Calcular Média</button>
    <div class="resultado"><?= $res13 ?? '' ?></div>
</form>

<form method="post">
    <b>14. Lista de Compras:</b><br>
    <label><input type="checkbox" name="itens[]" value="Arroz"> Arroz</label>
    <label><input type="checkbox" name="itens[]" value="Feijão"> Feijão</label>
    <label><input type="checkbox" name="itens[]" value="Leite"> Leite</label>
    <label><input type="checkbox" name="itens[]" value="Ovos"> Ovos</label><br>
    <button type="submit">Mostrar Itens</button>
    <div class="resultado"><?= $res14 ?? '' ?></div>
</form>

<form method="post">
    <b>15. Maior Valor:</b><br>
    <?php for ($i=1;$i<=5;$i++): ?>
        Número <?= $i ?>: <input type="number" step="0.1" name="numeros[]"><br>
    <?php endfor; ?>
    <button type="submit">Encontrar Maior</button>
    <div class="resultado"><?= $res15 ?? '' ?></div>
</form>

</body>
</html>
