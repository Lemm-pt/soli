<?php

//==========================================================
//index da página web
//===========================================================

session_start();

// 1. Captura a rota solicitada via URL (?a=...)
$rota_solicitada = isset($_GET['a']) ? $_GET['a'] : '';

// 2. Validação Restritiva: 
// Se não houver rota ou se a rota for diferente de 'calendario',
// podemos redirecionar ou forçar a variável de sessão.
// if ($rota_solicitada !== 'calendario') {
//     // Opção A: Forçar o erro ou acesso negado
//     // die("Acesso restrito apenas ao calendário.");
    
//     // Opção B: Redirecionar automaticamente para o calendário (Recomendado)
//     header("Location: indexapp.php?a=calendario");
//     exit;
// }

// Define a sessão com base na rota validada
$_SESSION['a'] = $rota_solicitada;

//--------------------------------------------------------

// inclui as funções necessárias do sistema
include_once('inc/funcoes.php');
include_once('inc/cl_datas.php');
include_once('inc/emails.php');
include_once('inc/gestorBD.php');

//=============================================================
include_once('_cabecalho.php');
//==============================================================

// O routes.php agora só processará o 'calendario' porque validámos acima
include_once('routes.php');

//==============================================================
include_once('_rodape.php');

?>