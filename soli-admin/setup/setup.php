<?php

if(!isset($_SESSION['a'])){
    exit();
}

//verifica se a está defenido na URL
$a = '';
if(isset($_GET['a'])){
    $a = $_GET['a'];
}

switch ($a) {

    case 'setup_criar_bd':
        include('setup/setup_criar_bd.php');
    break;

    case 'setup_inserir_utilizadores':
        include('setup/setup_inserir_utilizadores.php');
    break;
    
    
}

?>


<div class="container-fluid  text-center">

    <h2 class="text-center bg-info p-2 ">Setup</h2>

    <p> <a href="?a=setup_criar_bd" class="btn btn-primary p-2 btn-300">Criar BD</a> </p>
    <p> <a href="?a=setup_inserir_utilizadores" class="btn btn-primary p-2 btn-300">Inserir Utilizadores</a> </p>
    <hr>

    <a href="?a=inicio" class="btn btn-primary p-2 btn-300">Voltar</a>
</div>