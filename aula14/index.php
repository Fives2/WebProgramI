<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aulas</title>
</head>
<body></body>
<?php

require_once 'class_calculadora.php';
require_once 'class_computador.php';
require_once 'class_jogador.php';
require_once 'class_time.php';
require_once 'class_usuario.php';
require_once 'class_session.php';

$calculadora = new calculadora();
$calculadora->setNumero1(10);
$calculadora->setNumero2(5);

$resultadoSoma = $calculadora->somar();
$resultadoSubtracao = $calculadora->subtrair();
$resultadoMultiplicacao = $calculadora->multiplicar();
$resultadoDivisao = $calculadora->dividir();

echo "Exercício 1 Resultados da Calculadora:<br>";
echo "Soma: " . $resultadoSoma . "<br>";
echo "Subtração: " . $resultadoSubtracao . "<br>";
echo "Multiplicação: " . $resultadoMultiplicacao . "<br>";
echo "Divisão: " . $resultadoDivisao . "<br>";

echo "<br>Exercício 1 Operações com Computador:<br><br>";

$computador1 = new Computador('computador 1');
$computador1->ligar();
$computador1->status();

$computador1->desligar();
$computador1->status();

$computador2 = new Computador('computador 2');
$computador2->status();
$computador2->desligar();

echo "<br>Exercício 2 Time e jogadores:<br><br>";

$jogador1 = new jogador();
$jogador1->setNome('Jorge');
$jogador1->setPosicao('Atacante');
$jogador1->setDataNascimento('1990-01-01');

$jogador2 = new jogador();
$jogador2->setNome('Maria');
$jogador2->setPosicao('Defensor');
$jogador2->setDataNascimento('1992-02-02');

$time = new time();
$time->setNome('Time A');
$time->setAnoFundacao(2000);
$time->adicionarJogador($jogador1);
$time->adicionarJogador($jogador2);

echo "Time: " . $time->getNome() . "<br><br>";
foreach ($time->getJogadores() as $jogador) {
    echo "Nome: " . $jogador->getNome() . "<br>";
    echo "Posição: " . $jogador->getPosicao() . "<br>";
    echo "Data de Nascimento: " . $jogador->getDataNascimento() . "<br><br>";
}

echo "<br>Exercício 3 Sessões e usuários:<br><br>";


$usuario = new usuario('john_doe', 'johndoe', 'password123');
$session = new session(1, $usuario);
$session->isActive();

echo "Usuário da sessão: " . $session->getUsuarioSessao()->getUserName() . "<br>";

$session->finalizaSession(); 
$session->isActive();

?>

</body>
</html>