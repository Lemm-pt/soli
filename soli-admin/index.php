<!DOCTYPE html>
<html lang="pt-pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soli</title>

    <link rel=" icon" type="image/png" href="assets/imagens/ico.png">
    <!-- <link rel="shortcut icon" type="image/x-icon" href="imagens/favicon.ico"> -->

    <!--css bootstrap cdn-->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
        integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">

    <!-- css bootstrap local -->
    <!-- <link rel="stylesheet" href="assets/css/bootstrap.min.css"> -->

    <!-- fontawesome versao 5.8.1-->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
        integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">


    <!-- animate css cdn -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />


    <link rel="stylesheet" href="assets/css/estilo.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">

      
                                                    <!-- ajax -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>

                   <!-- jquery para fixar o head da tabela -->
                   <script src="inc/fixedheader.js"></script>

    <!-- datatables-->
<link rel="stylesheet" href="inc/datatables.min.css">

    <script src="inc/main.js"></script>

</head>
<!-- //================================================================================================== -->

<body>

 <!-- verificar sessao -->
 <?php
 
 session_start();

if(!isset($_SESSION['a'])){
    $_SESSION['a'] = 'inicio';
}

//inclui as funções necessárias ao sistem
  //-----------------------------------------
     //  
     include_once 'inc/funcoes.php';
     include_once 'inc/emails.php';
     include_once 'inc/gestorBD.php';

     // //função estatica dentro de uma class para formatar a data atual para a BD usada em utilizadores_adicionar.php
    include_once('inc/cl_datas.php');
     //-------------------------------------


    //-----------------------------------------
     //      inserir cabeçalho
       include_once '_cabecalho.php';
     //-------------------------------------



//-----------------------------------------
     //      inserir cabeçalho
       include_once 'routes.php';
     //-------------------------------------


    //-----------------------------------------
     //      inserir rodape
       include_once '_rodape.php';
     //-------------------------------------

 
?>

    <!-- <footer class="container-fluid fixed-bottom bg-dark text-white p-5 text-center">
        <p>Desenvolvido por LEMM-pt</p>
    </footer> -->


    </div>
    <!-- bootstrap js cdn -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
        integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous">
    </script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"
        integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous">
    </script>



    <!-- js bootstrap local -->
    <!-- <script src="assets/js/jquery-3.5.1.min.js"></script>
   <script src="assets/js/bootstrap.min.js"></script>
   <script src="assets/js/popper.min.js"></script> -->


   <script src="inc/main.js"></script>
</body>

</html>