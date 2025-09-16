<?php

require_once("variaveis_padrao.php");

echo "O nome do sistema é: $nome_do_sistema";
echo "<br>";
echo " A versão do sistema é: $versao_do_sistema";
echo "<br>";
echo "Pais Origem: $pais_padrao";
echo "<br>";

echo "<hr>";
date_default_timezone_set("America/Sao_Paulo");
echo  date("d/m/Y H:i:s"); 
echo "<hr>";

/*echo "OS utilizado no sistema é: $os_padrao";*/
echo " O maximo de usuarios suportado pelo sistema é:$maximo_usuarios";
echo "<hr>";

function sistema () {
    global $os_padrao;

    $os_padrao = "Ubuntu";
    echo $os_padrao;

}
echo "OS utilizado no sistema é:"; // OS utilizado no sistema foi alterado.
sistema();

echo "<hr>";

function user () {
    global $maximo_usuarios;

    $maximo_usuarios = "200";
    echo $maximo_usuarios;

}
echo " O maximo de usuarios suportados é:"; // Numero de usuaruios alterado.
user();

echo "<hr>";
echo EMISSAO;
echo "<br>";
echo ANALISE;
echo "<br>";
echo AUTOMACAO;

echo"<hr>";
$versao_do_sistema = 1.0;
if ($versao_do_sistema < 2.0) {
    echo " O sistema esta desatualizado!";

} else{
    echo "O sistema esta atualizado";

}

?> 


