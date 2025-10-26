


<?php 

    // verificar a sessão
    if(!isset($_SESSION['a'])){
        exit();
    }

    $area_expandida2 = '';
if(isset($_GET['area_expandida2'])){
    $area_expandida2 = $_GET['area_expandida2'];
}

$area_expandida3 = '';
if(isset($_GET['area_expandida3'])){
    $area_expandida3 = $_GET['area_expandida3'];
}



$area_expandida1 = '';
if(isset($_GET['area_expandida1'])){
    $area_expandida1 = $_GET['area_expandida1'];
}

$area_expandida4 = '';
if(isset($_GET['area_expandida4'])){
    $area_expandida4 = $_GET['area_expandida4'];
}
          

?>



   <div class="row">

   <div class="col-md-12 col-sm-12 col-xs-12">

<div class="comtaimer text-center ">
    <h1 style="color:aqua;  letter-spacing: 5px;  text-shadow: 1px 4px 7px aqua;">SOLI APP <br>
        <div class="text-center mt-2">
            <img class="img-responsive " src="images/bobines_principal.png" width="127px" alt="bobines">
        </div>
   
</div>

</div>



   
    <!-- ///////////////////////////////////////////////////////////////////////////////////// -->


  

    </div>

    <!-- fim da row -->


<hr class="" style="border:solid 2px orange">






    <!-- ///////////////////////////////////////////////////////////////////////////////////// -->

    <div class="row">

<div class="col-md-6 col-sm-12 col-xs-12 text-center mt-5" style="text-decoration:none">
<a href="?a=dias_4_turnos" class="text-center h3 text-info text-decoration-none">Calendário 4 turnos<br>
    <i class="far fa-calendar-alt h1 text-decoration-none text-warning"></i> &nbsp &nbsp <i class="fas fa-search-plus h1 text-warning text-decoration-none"></i><br><br>

</a>
</div>



<div class="col-md-6 col-sm-12 col-xs-12 text-center">

<div class=" ">
    <div class="">
        <a href="?a=empilhador">
            <P class="h1 text-info text-center "> Cargas</p>
            <p class="text-center"> <img class="img-responsive " src="images/empilhador.png" width="157px"
                    alt="Cargas">
            </P>
        </a>
    </div>
  
</div>

</div>


</div>


 <hr class="" style="border:solid 2px orange">  
  



<?php



  ?>


<?php if(!funcoes::VerificarLoginCliente()) :   ?>




<div class="row">

    <div class="col-4 text-center">
        <img class="img-responsive foto_move_login  mb-5" src="images/adicionar_ordem.gif" width="145px"
            alt="login">
    </div>

    <div class="col-8 text-center">
        <div class="dropdown d-inline"><?php   //d-inline mantem o login e signup na mesma linha ?>
            <!-- interruptor -->

            <a style="font-size:27px" href="" class="text-primary" id="dropdownMenuButton" data-toggle="dropdown"
                aria-haspopup="true" aria-expanded="false">

                <i class="fas fa-sign-in-alt"></i> &nbsp Entrar</a>



            <?php // ?a=  a query da url que está asoociada à sessão emcima  ?>
            <!-- caixa -->
            <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="background-color:aqua">
                <div class="p-3" style="background-color:aqua">
                    <form action="?a=login" method="post">




                        <input type="text" class="form-control mt-1 sombra" name="text_numero"
                            placeholder="Numero" required pattern=".{0,5}"
                            title="Digite entre 3 e 50 caracteres">


                        <input type="password" class="form-control mt-3 sombra" name="text_senha"
                            placeholder="Palvra-passe" required pattern=".{3,20}"
                            title="Digite entre 3 e 20 caracteres" id="text-codigo1">
                        <button class="rounded-circle bg-success" type="button" id="btn-ver1"><i
                                class="fas fa-eye"></i></button>

                        <div class="text-center mt-2">

                            <a href="?a=recuperar_password" class="text-center text-danger">Esqueceu-se da
                                palavra-passe &nbsp
                                <i class="fab fa-keycdn h3"></i></a>
                        </div>
                        <div class="text-center">

                            <button class="btn-size-150 button_anime">
                                <i class="fab fa-studiovinari h4"></i>&nbsp Entrar</button>
                        </div>





                    </form>
                </div>
            </div>
        </div>
        <br>
        <br>
        <a style="font-size:27px" href="?a=signup" class="text-primary"> <i class="fas fa-user-plus"></i> &nbsp Registe-se
            &nbsp</a>

        <!-- =============================================================================================================== -->

    </div>
</div>


    <!-- fim botao para modal info -->

<br>
<hr>

<?php     endif;  // fim de if login  ?>







<div class="container text-center text-primary">




    <div class="accordion" id="accordionExample">







