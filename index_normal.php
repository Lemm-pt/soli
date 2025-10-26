<?php

//==========================================================
//index da página web
//===========================================================

//controlo de sessão questões  de segurança para evitar entrada directa através da url
session_start();
if(!isset($_SESSION['a'])){
    $_SESSION['a'] = 'inicio';
}
//--------------------------------------------------------

// inclui as funções necessárias do sistema
 include_once('inc/funcoes.php');
// //função estatica dentro de uma class para formatar a data atual para a BD usada em utilizadores_adicionar.php
 include_once('inc/cl_datas.php');
// # inclui as funções necessárias do sistema de emails para envio
 include_once('inc/emails.php');
// # inclui as funções necessárias do sistema da class gestorBD() para o sql
include_once('inc/gestorBD.php');


//=============================================================
include_once('_cabecalho.php');
//==============================================================

//echo '<i class="fas fa-frown h3"></i>';
include_once('routes.php');//controlador definador de caminhos



//==============================================================
include_once('_rodape.php');

?>