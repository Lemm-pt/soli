<!DOCTYPE html>
<html lang="pt-pt">
<head>


<!-- =================================================================================================================== -->


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="format-detection" content="telephone=no"/>
  	<meta name="keywords" content="">
    <meta name="author" content="LEMM.pt">
    <meta name="description" content="">

    <title>SOLI</title>

    <!--[if lt IE 9]>
  <html class="lt-ie9">
  <div style=" clear: both; text-align:center; position: relative;">
    <a href="http://windows.microsoft.com/en-US/internet-explorer/..">
      <img src="images/ie8-panel/warning_bar_0000_us.jpg" border="0" height="42" width="820"
           alt="You are using an outdated browser. For a faster, safer browsing experience, upgrade for free today."/>
    </a>
  </div>
  <script src="js/html5shiv.js"></script>
  <![endif]-->


  
                                                    <!-- ajax -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

                   <!-- jquery para fixar o head da tabela -->
                   <script src="inc/fixedheader.js"></script>          

<!--=============================== CSS =================================-->
<!-- Bootstrap -->
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" 
integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" 
crossorigin="anonymous">

<!-- fontawesome -->


<!-- versao 5.8.1-->
<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css" integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

<!-- meu css-->
<link rel="stylesheet" href="inc/css/web/main_web.css">
<!--======================================================================-->

<!-- datatables-->
<link rel="stylesheet" href="inc/datatables.min.css">

<!--======================================================================-->

<link rel="icon" href="images/favicon.ico" type="image/x-icon">


<script src="inc/main.js"></script>

<!-- ===== GOOGLE ANALYTICS GA4 ===== -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-R2MM0TP377"></script>
<script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new window.Date());
    gtag('config', 'G-R2MM0TP377');
</script>


</head>
<body>

 <!-- botao top -->
 <button onclick="topFunction()" id="myBtn" title="Ir para o topo">
 <i class="far fa-arrow-alt-circle-up"></i></button>


<div><!--fecha embaixo no rodape -->

<!-- barra do cliente -->
<?php 
  //inclui a barra do cliente
 include_once('colaboradores/barra_cliente.php');
?>

<!-- cabeçalho -->

<div class="container-fluid  text-center">
  <!-- <img class="" src="images/background_topo.jpg"  > -->


