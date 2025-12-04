<?php

// verificar a sessão
if (!isset($_SESSION['a'])) {
    exit();
}

$area_expandida2 = '';
if (isset($_GET['area_expandida2'])) {
    $area_expandida2 = $_GET['area_expandida2'];
}

$area_expandida3 = '';
if (isset($_GET['area_expandida3'])) {
    $area_expandida3 = $_GET['area_expandida3'];
}



$area_expandida1 = '';
if (isset($_GET['area_expandida1'])) {
    $area_expandida1 = $_GET['area_expandida1'];
}

$area_expandida4 = '';
if (isset($_GET['area_expandida4'])) {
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
            </h1>
        </div>

    </div>

</div>

<hr class="" style="border:solid 2px orange">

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
                    <P class="h1 text-info text-center "> Empilhador</p>
                    <p class="text-center"> <img class="img-responsive " src="images/empilhador.png" width="157px"
                            alt="Cargas">
                    </P>
                </a>
            </div>
        </div>
    </div>
</div>
<hr class="" style="border:solid 2px orange">
<div class="row text-center m-5">


    <div class="col-md-3 col-sm-6 col-xs-12 ">

        <P class=""> <a href="?a=trefiladoras_listar">
                <img class="img-responsive  d-inline-block" src="images/speed.gif" width="57px"
                    alt="trefiladoras"><br>
                <span class="h3"> TR Trefiladoras
                </span>
            </a>
        </P>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-12 ">

        <P class=""> <a href="?a=cableadoras_listar">
                <img class="img-responsive   d-inline-block" src="images/speed.gif" width="57px"
                    alt="Cableadoras"><br>
                <span class="h3"> CN Cableadoras
                </span>
            </a>
        </P>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-12 ">

        <P class=""> <a href="?a=cableadoras_ci_listar">
                <img class="img-responsive  d-inline-block" src="images/speed.gif" width="57px"
                    alt="Cableadoras isolados"><br>
                <span class="h3 "> CI Cableadoras isolados
                </span>
            </a>
        </P>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-12 ">

        <P class=""> <a href="?a=isolados_listar">
                <img class="img-responsive   d-inline-block" src="images/speed.gif" width="57px"
                    alt="Linhas de extrusão"><br>
                <span class="h3"> LE Linhas de extrusão
                </span>
            </a>
        </P>
    </div>

</div>

<hr class="" style="border:solid 2px orange">

<h3 class="m-1 text-center" style="color: green; letter-spacing: 5px;"> Insira um novo resumo de ordem de fabrico<br> </h3>

    <!-- botao para modal info -->
    <button type="button" class="btn btn-outline-warning mt-2 bg-info" data-toggle="modal" data-target="#exampleModalCenter">
        <i class="fas fa-info text-light  h1 "></i>
    </button>
    <!-- Modal -->
    <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
        aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title text-success" id="exampleModalLongTitle"><i
                            class="fas fa-user-secret h1"></i>
                        &nbsp
                        Informação</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <h5 class="text-justify">
                        Depois de estar registado e entrar,<br>
                        poderá adicionar uma nova ordem de fabrico, <BR>
                        colocar os devidos parâmetros,
                        se quiser inserir parâmetros que não exista no formulário, <BR>
                        poderá colocá-los em:<BR>
                        OUTROS PARÀMETROS<BR> ou: <BR>
                        OBSERVAÇÕES(opcional),

                    </h5>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                </div>
            </div>
        </div>
    </div>


<?php

// if (isset($_SESSION['numero'])) {
//    $numero = $_SESSION['numero'];
//     $numero_visitas++;

//     echo "Número de visitas : " . $numero_visitas;
// }

?>


<?php if (!funcoes::VerificarLoginCliente()) :   ?>

    <div class="row">
     <div class="col-md-6 col-sm-6 col-xs-12 ">
            <div class="dropdown d-inline"><?php   //d-inline mantem o login e signup na mesma linha 
                                            ?>
                <!-- interruptor -->

                <a style="font-size:27px" href="" class="text-primary" id="dropdownMenuButton" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">

                    <i class="fas fa-sign-in-alt"></i> &nbsp Entrar</a>

                <?php // ?a=  a query da url que está asoociada à sessão emcima  
                ?>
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

                                <a href="?a=recuperar_password" class="text-center text-danger">Esqueceu pass</a>
                            </div>
                            <div class="text-center">
                                <button class="btn-size-150 button_anime">
                                <i class="fab fa-studiovinari h4"></i>Entrar</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
         </div>
            
      <div class="col-md-6 col-sm-6 col-xs-12 ">
            <a style="font-size:27px" href="?a=signup" class="text-primary"> <i class="fas fa-user-plus"></i> Registe-se</a>
      </div>
    </div>


    <!-- fim botao para modal info -->

    <br>
    <hr>

<?php endif;  // fim de if login  
?>

<div class="container text-center text-primary">

    <div class="accordion" id="accordionExample">


        <?php                                      // Zona do script do form -->

        $gestor = new cl_gestorBD();
        $erro = false;
        $sucesso = false;
        $mensagem = '';
        $numero =  $_SESSION['numero'];
        $id_colaborador =  $_SESSION['id_colaborador'];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {

            //fazer switch com os varios diametros

            $metro_peso = 0;


            $produto = '';
            $maquina  = '';
            $diametro  = 0;
            $metros_pedidos  = 0;
            $duro  = '';
            $metros_nucleo  = 0;
            $nucleo  = 0;
            $total_bobines  =  0;
            $total_metros   =  0;
            $total_quilos  = 0;
            $tempo_segundos  = 0;
            $fieira_final  = 0;
            $metros_1 = 0;
            $camada_1 = 0;
            $metros_2 = 0;
            $camada_2 = 0;
            $metros_3 = 0;
            $camada_3 = 0;
            $metros_4 = 0;
            $camada_4 = 0;
            $metros_5 = 0;
            $camada_5 = 0;

            $fieira_1  = 0;
            $fieira_2  = 0;
            $fieira_3  = 0;
            $fieira_4  = 0;
            $fieira_5  = 0;
            $fieira_6  = 0;
            $fieira_7  = 0;
            $fieira_8  = 0;
            $fieira_9  = 0;
            $fieira_10  = 0;
            $fieira_11 = 0;
            $fieira_12 = 0;
            $fieira_13 = 0;
            $fieira_14 = 0;
            $fieira_15  = 0;
            $total_fieiras  = 0;
            $metros_paragem  = 0;
            $bailarina  = 0;
            $outros_parametros  = '';
            $observacoes  = '';

            if (isset($_POST['text_produto'])) {
                $produto = $_POST['text_produto'];
            } else {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Preencha o campo Produto.</span>';
            }

            if (isset($_POST['text_duro'])) {
                $duro = $_POST['text_duro'];
            } else {
                $duro = 'no';
            }


            if (isset($_POST['text_diametro'])) {
                $diametro =    $_POST['text_diametro'];
            } else {
                if ($diametro == 0) {
                    $erro = true;
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Preencha o campo Diametro.</span>';
                }
            }


            if (isset($_POST['fieira_final'])) {
                $fieira_final =    $_POST['fieira_final'];
            } else {
                if ($fieira_final == 0) {
                    $erro = true;
                    $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Preencha o campo da fieira final.</span>';
                }
            }



            if (isset($_POST['destino'])) {
                $destino =     $_POST['destino'];
            } else {

                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Selecione uma opção em destino .</span>';
            }




            if (isset($_POST['check_maquina'])) {
                $maquina =     $_POST['check_maquina'];
            } else {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Selecione uma opção em máquina .</span>';
            }


            if (isset($_POST['text_material'])) {
                $material =     $_POST['text_material'];
            } elseif ($material == '') {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Selecione uma opção em material .</span>';
            }


            if (isset($_POST['velocidade'])) {
                $velocidade =     $_POST['velocidade'];
            }




            if (isset($_POST['text_metros_pedidos'])) {
                $metros_pedidos =     $_POST['text_metros_pedidos'];
            } else {
                $metros_pedidos = 0;
            }


            if (isset($_POST['bailarina'])) {
                $bailarina =     $_POST['bailarina'];
            } else {
                $bailarina = 0;
            }

            if (isset($_POST['tempo_carga_tr'])) {
                $tempo_carga_tr =     $_POST['tempo_carga_tr'];
            } else {
                $tempo_carga_tr = 0;
            }


            if (isset($_POST['bobines_nucleo'])) {
                $nucleo =     $_POST['bobines_nucleo'];
            } else {
                $nucleo = 0;
            }

            if (isset($_POST['nucleo_metros'])) {
                $metros_nucleo =     $_POST['nucleo_metros'];
            } else {
                $metros_nucleo = 0;
            }



            if (isset($_POST['bobines_camada_1'])) {
                $camada_1 =     $_POST['bobines_camada_1'];
            } else {
                $camada_1 = 0;
            }

            if (isset($_POST['bobines_camada_2'])) {
                $camada_2 =     $_POST['bobines_camada_2'];
            } else {
                $camada_2 = 0;
            }

            if (isset($_POST['bobines_camada_3'])) {
                $camada_3 =     $_POST['bobines_camada_3'];
            } else {
                $camada_3 = 0;
            }

            if (isset($_POST['bobines_camada_4'])) {
                $camada_4 =     $_POST['bobines_camada_4'];
            } else {
                $camada_4 = 0;
            }

            if (isset($_POST['bobines_camada_5'])) {
                $camada_5 =     $_POST['bobines_camada_5'];
            } else {
                $camada_5 = 0;
            }

            if (isset($_POST['camada_metros_1'])) {
                $metros_1 =     $_POST['camada_metros_1'];
            } else {
                $metros_1 = 0;
            }

            if (isset($_POST['camada_metros_2'])) {
                $metros_2 =     $_POST['camada_metros_2'];
            } else {
                $metros_2 = 0;
            }


            if (isset($_POST['camada_metros_3'])) {
                $metros_3 =     $_POST['camada_metros_3'];
            } else {
                $metros_3 = 0;
            }

            if (isset($_POST['camada_metros_4'])) {
                $metros_4 =     $_POST['camada_metros_4'];
            } else {
                $metros_4 = 0;
            }

            if (isset($_POST['camada_metros_5'])) {
                $metros_5 =     $_POST['camada_metros_5'];
            } else {
                $metros_5 = 0;
            }


            /////////////////////////////////////////////////////////////
            //////             fieiras    //////////////////////////////


            if (isset($_POST['fieira_1'])) {
                $fieira_1 =     $_POST['fieira_1'];
                if ($fieira_1 > 0)
                    $total_fieiras++;
            } else {
                $fieira_1 = 0;
            }


            if (isset($_POST['fieira_2'])) {
                $fieira_2 =     $_POST['fieira_2'];
                if ($fieira_2 > 0)
                    $total_fieiras++;
            } else {
                $fieira_2 = 0;
            }


            if (isset($_POST['fieira_3'])) {
                $fieira_3 =     $_POST['fieira_3'];
                if ($fieira_3 > 0)
                    $total_fieiras++;
            } else {
                $fieira_3 = 0;
            }


            if (isset($_POST['fieira_4'])) {
                $fieira_4 =     $_POST['fieira_4'];
                if ($fieira_4 > 0)
                    $total_fieiras++;
            } else {
                $fieira_4 = 0;
            }


            if (isset($_POST['fieira_5'])) {
                $fieira_5 =     $_POST['fieira_5'];
                if ($fieira_5 > 0)
                    $total_fieiras++;
            } else {
                $fieira_5 = 0;
            }


            if (isset($_POST['fieira_6'])) {
                $fieira_6 =     $_POST['fieira_6'];
                if ($fieira_6 > 0)
                    $total_fieiras++;
            } else {
                $fieira_6 = 0;
            }


            if (isset($_POST['fieira_7'])) {
                $fieira_7 =     $_POST['fieira_7'];
                if ($fieira_7 > 0)
                    $total_fieiras++;
            } else {
                $fieira_7 = 0;
            }


            if (isset($_POST['fieira_8'])) {
                $fieira_8 =     $_POST['fieira_8'];
                if ($fieira_8 > 0)
                    $total_fieiras++;
            } else {
                $fieira_8 = 0;
            }


            if (isset($_POST['fieira_9'])) {
                $fieira_9 =     $_POST['fieira_9'];
                if ($fieira_9 > 0)
                    $total_fieiras++;
            } else {
                $fieira_9 = 0;
            }


            if (isset($_POST['fieira_10'])) {
                $fieira_10 =     $_POST['fieira_10'];
                if ($fieira_10 > 0)
                    $total_fieiras++;
            } else {
                $fieira_10 = 0;
            }


            if (isset($_POST['fieira_11'])) {
                $fieira_11 =     $_POST['fieira_11'];
                if ($fieira_11 > 0)
                    $total_fieiras++;
            } else {
                $fieira_11 = 0;
            }


            if (isset($_POST['fieira_12'])) {
                $fieira_12 =     $_POST['fieira_12'];
                if ($fieira_12 > 0)
                    $total_fieiras++;
            } else {
                $fieira_12 = 0;
            }


            if (isset($_POST['fieira_13'])) {
                $fieira_13 =     $_POST['fieira_13'];
                if ($fieira_13 > 0)
                    $total_fieiras++;
            } else {
                $fieira_13 = 0;
            }


            if (isset($_POST['fieira_14'])) {
                $fieira_14 =     $_POST['fieira_14'];
                if ($fieira_14 > 0)
                    $total_fieiras++;
            } else {
                $fieira_14 = 0;
            }


            if (isset($_POST['fieira_15'])) {
                $fieira_15 =     $_POST['fieira_15'];
                if ($fieira_15 > 0)
                    $total_fieiras++;
            } else {
                $fieira_15 = 0;
            }

            //////////////////////////////////////////////////////
            //////////////////////////////////////////////////////

            if (isset($_POST['metros_paragem'])) {
                $metros_paragem =     $_POST['metros_paragem'];
            } else {
                $metros_paragem = 0;
            }




            if (isset($_POST['outros_parametros'])) {
                $outros_parametros =     $_POST['outros_parametros'];
            } else {
                $outros_parametros = '';
            }

            if (isset($_POST['text_observacoes'])) {
                $observacoes =     $_POST['text_observacoes'];
            } else {
                $observacoes = '';
            }



            $total_bobines  =  $nucleo + $camada_1 +  $camada_2 +  $camada_3 +  $camada_4 +  $camada_5;

            $total_metros   =  ($metros_nucleo * $nucleo) +
                ($metros_1 * $camada_1) +
                ($metros_2 * $camada_2) +
                ($metros_3 * $camada_3) +
                ($metros_4 * $camada_4) +
                ($metros_5 * $camada_5);




            //  verificar  condicionalidades do numero de bobines e respectivas máquinas

            if ($total_bobines > 7 && $destino == "CN 1 Bema") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 1 Bema suporta apenas 7 Bobines';
            }

            if ($total_bobines > 72 && $destino == "CI 4 Flynca Isolados") {
                $erro = true;
                $mensagem = ' <i class="fas fa-sad-tear h1"></i> &nbsp CI 4 Flynca isolados suporta apenas 36 Bobines ou 72 fios';
            }

            if ($total_bobines > 61 && $destino == "CN 5 Liga") {
                $erro = true;
                $mensagem = 'CN 5 Liga suporta apenas 61 Bobines';
            }

            if ($total_bobines > 61 && $destino == "CN 7 Liga") {
                $erro = true;
                $mensagem = 'CN 7 Liga suporta apenas 61 Bobines';
            }

            if ($total_bobines > 37 && $destino == "CN 6") {
                $erro = true;
                $mensagem = ' <i class="fas fa-sad-tear h1"></i> &nbsp CN 6 suporta apenas 37 Bobines';
            }
            if ($total_bobines > 19 && $destino == "CN 4 Caballé") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 4 Caballé suporta apenas 19 Bobines';
            }

            if ($total_bobines > 54 && $destino == "CN 8 Portier") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 8 Portier suporta apenas 54 Bobines';
            }

            if ($total_bobines > 7 && $destino == "CN 9 Aluminio e Cobre") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 9 Aluminio e Cobre suporta apenas 7 canecos';
            }

            if ($total_bobines > 91 && $destino == "CN 14 Flynca") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CN 14 Flynca suporta apenas 91 Bobines';
            }

            if ($total_bobines > 80 && $destino == "CI 3 Queeins") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 3 Queeins suporta apenas 80 Bobines';
            }

            if ($total_bobines > 32 && $destino == "CI 5 Brondel") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp CI 5 Brondel suporta apenas 32 Bobines';
            }




            if ($maquina == 'TR 1 DMC' && $material == "cobre") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 1 DMC não trefila cobre';
            }

            if ($maquina == 'TR 2 Samps' && $material == "cobre" || $maquina == 'TR 2 Samps' && $material == "liga") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 2 Samps só trefila Alumínio';
            }
            if ($maquina == 'TR 3 Samps' && $material == "cobre" || $maquina == 'TR 3 Samps' &&  $material == "liga") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 3 Samps só trefila Alumínio';
            }
            if ($maquina == 'TR 4 Samps' && $material == "cobre" || $maquina == 'TR 4 Samps' && $material == "liga") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 4 Samps só trefila Alumínio';
            }
            if ($maquina == 'TR 5 Liga' && $material == "cobre") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 5 Liga não trefila cobre';
            }
            if ($maquina == 'TR 8 Liga' && $material == "cobre") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 8 Liga não trefila cobre';
            }
            if ($maquina == 'TR 9 Aluminio' && $material == "cobre" || $maquina == 'TR 9 Aluminio' && $material == "liga") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 9 Aluminio só trefila Alumínio';
            }
            if ($maquina == 'TR 10 Aluminio' && $material == "cobre" || $maquina == 'TR 10 Aluminio' && $material == "liga") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 10 Aluminio só trefila Alumínio';
            }
            if ($maquina == 'TR 12 Liga' && $material == "cobre") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 12 Liga não trefila cobre';
            }







            if ($maquina == 'TR 6 Cobre' && $material == "aluminio") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 6 Cobre só trefila cobre';
            }

            if ($maquina == 'TR 7 Cobre' && $material == "aluminio") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 7 Cobre só trefila cobre';
            }

            if ($maquina == 'TR 11 Cobre' && $material == "aluminio") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 11 Cobre só trefila cobre';
            }

            if ($maquina == 'TR 13 Cobre' && $material == "aluminio") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 13 Cobre só trefila cobre';
            }


            if ($maquina == 'TR 6 Cobre' && $material == "liga") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 6 Cobre só trefila cobre';
            }

            if ($maquina == 'TR 7 Cobre' &&  $material == "liga") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 7 Cobre só trefila cobre';
            }

            if ($maquina == 'TR 11 Cobre' && $material == "liga") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 11 Cobre só trefila cobre';
            }

            if ($maquina == 'TR 13 Cobre' &&  $material == "liga") {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp TR 13 Cobre só trefila cobre';
            }







            if ($material == 'cobre') {
                $total_quilos  =  funcoes::calculaKilosMetrosCobre($diametro, $total_metros);

                if ($maquina == 'TR 13 Cobre') {
                    $total_quilos * 2;
                }
            }



            if ($material == 'aluminio') {
                $total_quilos  =  funcoes::calculaKilosMetrosAluminio($diametro, $total_metros);
            }

            if ($material == 'liga') {
                $total_quilos  =  funcoes::calculaKilosMetrosLiga($diametro, $total_metros);
            }

            $tempo_segundos  =    ($total_metros / $velocidade) + ($tempo_carga_tr * 60) + ($total_bobines * 60);





            //------------------------------------------------------
            // verifica os dados na base de dados

            //------------------------------------------------------
            // verfica se existe utilizador com nome igual
            $parametros = [ //defenir os parametros
                ':produto' => $produto,
                ':diametro' => $diametro,
                ':material' => $material,
                ':metros_pedidos' => $metros_pedidos,
                ':maquina' => $maquina
            ];

            $dtemp = $gestor->EXE_QUERY('SELECT  produto, diametro, material, metros_pedidos, maquina
                                         FROM soli_tr
                                         WHERE produto = :produto AND diametro = :diametro AND maquina = :maquina
                                         AND material = :material AND metros_pedidos = :metros_pedidos', $parametros);
            if (count($dtemp) != 0) {
                $erro = true;
                $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Já existe um registo com estes parâmetros. </span>
                   ';
            }




            //guardar na base de dados
            if (!$erro) {
                $parametros = [ //defenir os parametros id_utilizador não é preciso porque é auto_encremento


                    ':id_colaborador'          => $_SESSION['id_colaborador'],
                    ':produto'                 => $produto,
                    ':diametro'                => $diametro,
                    ':metros_pedidos'          => $metros_pedidos,
                    ':maquina'                 => $maquina,
                    ':duro'                    => $duro,
                    ':material'                => $material,
                    ':metros_nucleo'           => $metros_nucleo,
                    ':nucleo'                  => $nucleo,
                    ':camada_1'                => $camada_1,
                    ':metros_1'                => $metros_1,
                    ':camada_2'                => $camada_2,
                    ':metros_2'                => $metros_2,
                    ':camada_3'                => $camada_3,
                    ':metros_3'                => $metros_3,
                    ':camada_4'                => $camada_4,
                    ':metros_4'                => $metros_4,
                    ':camada_5'                => $camada_5,
                    ':metros_5'                => $metros_5,
                    ':total_bobines'           => $total_bobines,
                    ':tempo_segundos'          => $tempo_segundos,
                    ':tempo_carga_tr'          => $tempo_carga_tr,
                    ':total_quilos'            => $total_quilos,
                    ':fieira_final'            => $fieira_final,
                    ':fieira_1'                => $fieira_1,
                    ':fieira_2'                => $fieira_2,
                    ':fieira_3'                => $fieira_3,
                    ':fieira_4'                => $fieira_4,
                    ':fieira_5'                => $fieira_5,
                    ':fieira_6'                => $fieira_6,
                    ':fieira_7'                => $fieira_7,
                    ':fieira_8'                => $fieira_8,
                    ':fieira_9'                => $fieira_9,
                    ':fieira_10'               => $fieira_10,
                    ':fieira_11'               => $fieira_11,
                    ':fieira_12'               => $fieira_12,
                    ':fieira_13'               => $fieira_13,
                    ':fieira_14'               => $fieira_14,
                    ':fieira_15'               => $fieira_15,
                    ':total_fieiras'           => $total_fieiras,
                    ':metros_paragem'          => $metros_paragem,
                    ':velocidade'              => $velocidade,
                    ':bailarina'               => $bailarina,
                    ':destino'                 => $destino,
                    ':outros_parametros'       => $outros_parametros,
                    ':observacoes'             => $observacoes,
                    'atualizado_em'            => DATAS::DataHoraAtualBD(),
                    'efectuado_em'             => DATAS::DataHoraAtualBD()

                ];

                // print_r($parametros);
                // exit();


                //iserir os dados do novo utilizador na bd
                $gestor->EXE_NON_QUERY('  
                    INSERT INTO soli_tr
                        (id_colaborador, produto, diametro, metros_pedidos, maquina, duro, material, 
                        metros_nucleo, nucleo, camada_1, metros_1,
                        camada_2, metros_2, camada_3, metros_3,
                        camada_4, metros_4, camada_5, metros_5,
                        total_bobines, tempo_segundos, tempo_carga_tr, total_quilos,
                        fieira_final, fieira1, fieira2, fieira3,
                        fieira4, fieira5, fieira6, fieira7, fieira8,
                        fieira9, fieira10, fieira11, fieira12,
                        fieira13, fieira14, fieira15, total_fieiras, metros_paragem,
                        velocidade, bailarina, destino, outros_parametros, observacoes,
                        atualizado_em, efectuado_em)
                    VALUES
                        (:id_colaborador, :produto, :diametro, :metros_pedidos, :maquina, :duro, :material, 
                        :metros_nucleo, :nucleo, :camada_1, :metros_1,
                        :camada_2, :metros_2, :camada_3, :metros_3,
                        :camada_4, :metros_4, :camada_5, :metros_5,
                        :total_bobines, :tempo_segundos, :tempo_carga_tr, :total_quilos,
                        :fieira_final, :fieira_1, :fieira_2, :fieira_3,
                        :fieira_4, :fieira_5, :fieira_6, :fieira_7, :fieira_8,
                        :fieira_9, :fieira_10, :fieira_11, :fieira_12,
                        :fieira_13, :fieira_14, :fieira_15, :total_fieiras, :metros_paragem,
                        :velocidade, :bailarina, :destino, :outros_parametros, :observacoes,
                        :atualizado_em, :efectuado_em)
                    ', $parametros);





                // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
                funcoes::CriarLOG_cliente('O colaborador ' . $_SESSION['nome_colaborador'] . ' adicionou uma nova ordem: ' . $diametro . ' de '  . $material . '.', $_SESSION['nome_colaborador']);
                funcoes::CriarLOG('O colaborador ' . $_SESSION['nome_colaborador'] . ' adicionou uma nova ordem: ' . $diametro . ' de '  . $material . '.', $_SESSION['nome_colaborador']);

                $sucesso = true;
            } // fim de if !erro

            $area_expandida1 = 'show';
            $area_expandida2 = '';
        } // fim request method



        ?>




        <?php
        if (
            funcoes::Permissao(2) ||
            funcoes::Permissao(1) ||
            funcoes::Permissao(3) ||
            funcoes::Permissao(4) ||
            funcoes::Permissao(0)
        ) {
        ?>

            <div class="row">
                <div class="col-md-6 col-sm-12 col-xs-12">


                    <div class="card-header " id="headingOne">
                        <p class="mb-3">



                            <button class="btn btn-link btn-size-250  sombra_botao muda_cor rodar"
                                style="color:#9900cc;  background-color:#66ffff; font-size:12pt; border-radius: 35px; text-decoration: none"
                                type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true"
                                aria-controls="collapseOne">
                                <i class="fas fa-hand-point-up h1 text-success"></i><span class="h1 text-danger">&nbsp TR &nbsp </span>
                                <i class="fas fa-tachometer-alt h2"></i>
                                <br>
                                TREFILADORAS
                            </button>
                        </p>
                    </div>
                    <!--para mater aberto collapse show -->

                    <div id="collapseOne"
                        class="collapse  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST')  echo $area_expandida1   ?> "
                        aria-labelledby="headingOne" data-parent="#accordionExample">
                        <div class="card-body">


                            <!-- //================================================================================== -->


                            <div class="" style="background-color:aquamarine">
                                <div class="row justify-content-center">
                                    <div class="col-sm-12  pb-5 pt-5" style="background-color:aqua">
                                        <h4 class="text-center text-success">
                                            INSERIR ORDEM TR

                                        </h4>



                                        <?php

                                        if ($erro && $_SERVER['REQUEST_METHOD'] == 'POST' && !$sucesso) {

                                            echo '<div class="alert alert-danger text-center h6 sombra">' . $mensagem . '</div>  ';
                                        } elseif (!$erro && $_SERVER['REQUEST_METHOD'] == 'POST' && $sucesso) {

                                            //apresentar um alerta de sucesso
                                            echo '<div class="alert alert-success text-center sombra">
           <i class="fas fa-smile-wink h1"> </i>
            &nbsp <span class="h6"> Novo ITEM adicionado com sucesso.</span><br>

            <a href="?a=trefiladoras_listar"
            class="text-warning h5  ">
            <i class="fas fa-search h3 "></i> Ver tabela
           </a>
        </div>
    ';
                                        }


                                        ?>


                                        <hr>

                                        <!-- formulário para adicionar nova ordem -->
                                        <!-- action recarrega o mesmo ficheiro -->
                                        <form action="#collapseOne" method="post" name="form_adicionar" id="form_adicionar"
                                            style="color:#9900cc" class="h6 text-info font-weight-bold" onsubmit="return validarFormAdicionar()">



                                            <!-- designação  -->
                                            <div class="form-group">
                                                <p class="mt-2 h5">Produto</p>
                                                <input type="text" name="text_produto" id="text_produto"
                                                    class="form-control sombra" pattern=".{3,50}"
                                                    title="Insira o produto da ordem de fabrico." placeholder="Produto" required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $produto ?>"
                                                    required>
                                            </div>


                                            <div class="row">

                                                <div class="col-md-6 col-sm-12 col-xs-12">
                                                    <div class="text-center p-3">

                                                        <button type="button" class="btn btn-primary btn-size-200 sombra"
                                                            data-toggle="collapse" data-target="#caixa_permissoes">
                                                            <i class="fas fa-tachometer-alt h2"></i> &nbsp
                                                            <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione a Máquina</span></button>
                                                    </div>





                                                    <!-- //--------------------------------------------------------------------------------------------- -->
                                                    <!-- caixa de catedorias -->
                                                    <div class="collapse " id="caixa_permissoes">
                                                        <?php //colapse para caixa de abrir e fechar 
                                                        ?>
                                                        <div class="card p-3 caixa_permissoes"
                                                            style="background-color:#ff00ff">

                                                            <!-- //=================================================================== -->
                                                            <?php

                                                            $maquinas_TR = include('inc/cargos.php');



                                                            $id = 0;

                                                            foreach ($maquinas_TR as $maquina) {
                                                                if (substr($maquina['maquina'], 0, 2) == 'TR') {
                                                            ?>
                                                                    <!--interrupção do foreach  -->


                                                                    <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                                        <label for="check_maquina[<?php echo $id ?>]">


                                                                            <input type="radio" name="check_maquina"
                                                                                id="check_maquina[<?php echo $id ?>]"
                                                                                value="<?php echo $maquina['maquina'] ?>" <?php if (
                                                                                                                                $_SERVER['REQUEST_METHOD'] == 'POST'
                                                                                                                                && $erro && $_POST['check_maquina'] == $maquina['maquina']
                                                                                                                            ) {
                                                                                                                                echo 'checked';
                                                                                                                            } ?>>


                                                                            <span class="permissao-titulo">
                                                                                <?php echo $maquina['maquina']; ?>

                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                            <?php $id++;
                                                                } //fim de foreach
                                                            } //fim do if substr
                                                            ?>


                                                        </div>
                                                    </div>




                                                </div>
                                                <div class="col-md-6 col-sm-12 col-xs-12 ">



                                                    <!-- diametro  -->
                                                    <div class="form-group ">
                                                        <p class="mt-2 h5">Diâmetro fio</p>
                                                        <input type="number" name="text_diametro" id="text_diametro"
                                                            class="form-control sombra mt-3" pattern=".{3,10}"
                                                            title="Insira o diâmetro da ordem de fabrico" step="0.01" min="0"
                                                            placeholder="Diâmetro ex. 2,55" required
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo  $diametro; ?>">
                                                    </div>

                                                    <!-- metros pedidos  -->

                                                    <div class="form-group ">
                                                        <p class="mt-2 h5">Metros pedidos</p>
                                                        <input type="number" name="text_metros_pedidos" id="text_metros_pedidos"
                                                            class="form-control sombra mt-3" pattern=".{1,10}"
                                                            title="Insira os metros pedidos da ordem de fabrico" min="0"
                                                            placeholder="Metros pedidos" step="10" required
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_pedidos ?>">
                                                    </div>


                                                </div>
                                            </div>


                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->

                                            <hr style="border:solid 1px blueviolet">










                                            <div class="row">
                                                <div class="col-md-6 col-sm-12 col-xs-12 ">
                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend sombra">
                                                            <?php //  $armazem = ' ';
                                                            // $armazem_direita = str_pad($armazem, 20, ' ', STR_PAD_RIGHT);
                                                            ?>
                                                            <label class="input-group-text bg-info text-white " for="text_duro">Duro
                                                                <i class="fas fa-hand-point-up ml-2 h3"></i></label>
                                                        </div>
                                                        <!-- <span class="text-right mt-2 h4"> <label for="text_armazem"> &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp Inserir em armazem </label></span> -->
                                                        <input type="checkbox" name="text_duro" aria-label="First name"
                                                            class="form-control mt-2 " id="text_duro"
                                                            style="width: 30px;height: 40px; background:aquamarine;color:#9900cc"
                                                            <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro && isset($_POST['text_duro']) == 'on') echo 'checked';
                                                            else echo '' ?>>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 col-sm-12 col-xs-12 ">



                                                    <!-- Material -->
                                                    <label>Material:</label>
                                                    <select class="custom-select mb-3 sombra h6 text-info font-weight-bold "
                                                        name="text_material" id="text_material" required>
                                                        <option class="h6 text-info font-weight-bold"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material ?>"
                                                            selected>
                                                            <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material ?>
                                                        </option>
                                                        <option class="h6 text-info font-weight-bold" value="aluminio">Alumínio</option>
                                                        <option class="h6 text-info font-weight-bold" value="cobre">Cobre
                                                        </option>
                                                        <option class="h6 text-info font-weight-bold" value="liga">Liga
                                                        </option>

                                                    </select>



                                                </div>
                                            </div>











                                            <hr style="border:solid 1px orange">


                                            <div class="">
                                                <p class="font-weight-bold text-success text-center mt-2 h6">

                                                    <i class="fas fa-text-width h2 " style="color:blueviolet"></i> &nbsp
                                                    Cumprimento:
                                                </p>
                                            </div>



                                            <p>
                                                <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                                    href="#collapseExample" role="button" aria-expanded="false"
                                                    aria-controls="collapseExample">
                                                    <i class="fas fa-plus h3"></i> &nbsp Nº de camadas e metros
                                                </a>
                                            </p>

                                            <!-- abertura do collapse -->
                                            <div class="collapse" id="collapseExample">
                                                <div class="container-fluid">
                                                    <p class="text-danger h5">
                                                        <i class="fas fa-info h3 text-primary"></i> &nbsp Insira em ecrã <br>ou em núcleo e respectivas camadas
                                                    </p>

                                                    <hr style="border:solid 2px orange">


                                                    <p class="h3 mt-3">Ecrâ</p>


                                                    <div class="row font-weight-bold text-success mt-2 h6">



                                                        <div class="col text-left">
                                                            Nº Bobines
                                                        </div>
                                                        <div class="col text-right">
                                                            Metros
                                                        </div>
                                                    </div>










                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Ecrâ
                                                            </span>
                                                        </div>
                                                        <input type="number" name="bobines_nucleo" id="bobines_nucleo"
                                                            aria-label="First name" class="form-control"
                                                            placeholder="Nº bobines" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $nucleo;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="nucleo_metros" id="nucleo_metros"
                                                            aria-label="Last name" class="form-control" placeholder="0"
                                                            min="0" step="10" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_nucleo;
                                                                    else echo 0 ?>">
                                                    </div>

                                                    <hr style="border:solid 1px orange">


                                                    <p class="h3 mt-3">Núcleo</p>


                                                    <div class="row font-weight-bold text-success mt-2 h4">

                                                        <div class="col text-center">
                                                            Camadas
                                                        </div>
                                                    </div>


                                                    <div class="row font-weight-bold text-success mt-1 h6">



                                                        <div class="col text-left">
                                                            Nº Bobines
                                                        </div>
                                                        <div class="col text-right">
                                                            Metros
                                                        </div>
                                                    </div>



                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">1ª
                                                            </span>
                                                        </div>
                                                        <input type="number" name="bobines_camada_1" id="bobines_camada_1"
                                                            aria-label="First name" class="form-control"
                                                            placeholder="Nº bobines" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $camada_1;
                                                                    else echo 0 ?>">
                                                        <input type="number" name="camada_metros_1" id="camada_metros_1"
                                                            aria-label="Last name" class="form-control" placeholder="0"
                                                            min="0" step="10" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_1;
                                                                    else echo 0 ?>">
                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">
                                                                2ª</span>
                                                        </div>

                                                        <input type="number" name="bobines_camada_2" id="bobines_camada_2"
                                                            aria-label="First name" class="form-control"
                                                            placeholder="Nº bobines" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $camada_2;
                                                                    else echo 0 ?>">
                                                        <input type="number" name="camada_metros_2" id="camada_metros_2"
                                                            aria-label="Last name" class="form-control" placeholder="0"
                                                            min="0" step="10" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_2;
                                                                    else echo 0 ?>">
                                                    </div>


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">
                                                                3ª</span>
                                                        </div>

                                                        <input type="number" name="bobines_camada_3" id="bobines_camada_3"
                                                            aria-label="First name" class="form-control"
                                                            placeholder="Nº bobines" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $camada_3;
                                                                    else echo 0 ?>">
                                                        <input type="number" name="camada_metros_3" id="camada_metros_3"
                                                            aria-label="Last name" class="form-control" placeholder="0"
                                                            min="0" step="10" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_3;
                                                                    else echo 0 ?>">
                                                    </div>


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">
                                                                4ª</span>
                                                        </div>

                                                        <input type="number" name="bobines_camada_4" id="bobines_camada_4"
                                                            aria-label="First name" class="form-control"
                                                            placeholder="Nº bobines" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $camada_4;
                                                                    else echo 0 ?>">
                                                        <input type="number" name="camada_metros_4" id="camada_metros_4"
                                                            aria-label="Last name" class="form-control" placeholder="0"
                                                            min="0" step="10" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_4;
                                                                    else echo 0 ?>">
                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">
                                                                5ª</span>
                                                        </div>

                                                        <input type="number" name="bobines_camada_5" id="bobines_camada_5"
                                                            aria-label="First name" class="form-control"
                                                            placeholder="Nº bobines" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $camada_5;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="camada_metros_5" id="camada_metros_5"
                                                            aria-label="Last name" class="form-control" placeholder="0"
                                                            min="0" step="10" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_5;
                                                                    else echo 0 ?>">
                                                    </div>











                                                    <!-- fechamento do collapse -->
                                                </div>
                                            </div>

                                            <!-- Valores -->

                                            <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

                                            <!-- preco -->

                                            <div class="row m-2">


                                                <div class="col-md-12 col-sm-12 col-xs-12 text-center ">
                                                    <!-- quantidade total -->
                                                    <div class="h5 text-left mt-4 text-success text-center" id="valor_total_div">
                                                        <img src="../images/bobine_1.png" alt="bobine"><br>
                                                        Total Bobines:
                                                    </div>
                                                </div>




                                            </div>



                                            <hr style="border:solid 2px orange">



                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->


                                            <!-- fieiras -->
                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-info text-white h6">Fieira
                                                        final
                                                    </span>
                                                </div>

                                                <input type="number" name="fieira_final" id="fieira_final"
                                                    aria-label="Last name" class="form-control" placeholder="0.00" step="0.01"
                                                    min="0" step="0.01" required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_final; ?>">
                                            </div>



                                            <p>
                                                <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                                    href="#collapse_fieiras" role="button" aria-expanded="false"
                                                    aria-controls="collapse_fieiras">
                                                    <i class="fas fa-plus h3"></i> &nbsp Jogo de fieiras
                                                </a>
                                            </p>

                                            <!-- abertura do collapse -->
                                            <div class="collapse" id="collapse_fieiras">
                                                <div class="container-fluid">

                                                    <hr style="border:solid 1px orange">








                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 1
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_1" id="fieira_1"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_1;
                                                                    else echo 0 ?>">

                                                    </div>




                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 2
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_2" id="fieira_2"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_2;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 3
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_3" id="fieira_3"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_3;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 4
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_4" id="fieira_4"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_4;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 5
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_5" id="fieira_5"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_5;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 6
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_6" id="fieira_6"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_6;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 7
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_7" id="fieira_7"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_7;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 8
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_8" id="fieira_8"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_8;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 9
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_9" id="fieira_9"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_9;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 10
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_10" id="fieira_10"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_10;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 11
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_11" id="fieira_11"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_11;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 12
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_12" id="fieira_12"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_12;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 13
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_13" id="fieira_13"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_13;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 14
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_14" id="fieira_14"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_14;
                                                                    else echo 0 ?>">

                                                    </div>

                                                    <hr style="border:solid 2px orange">


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend">
                                                            <span class="input-group-text bg-info text-white h6">Fieira 15
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_15" id="fieira_15"
                                                            aria-label="First name" class="form-control" placeholder="0.00" step="0.001"
                                                            min="0" onblur="calcular()" onfocus="calcular()"
                                                            onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_15;
                                                                    else echo 0 ?>">

                                                    </div>









                                                    <!-- fechamento do collapse -->
                                                </div>
                                            </div>





                                            <hr style="border:solid 4px orange">



                                            <div class="input-group mb-2 mt-5">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        &nbsp
                                                        <i class="fas fa-stopwatch h3"></i> &nbsp
                                                        Tempo carga &nbsp <br> minutos &nbsp
                                                    </span>
                                                </div>

                                                <input type="number" name="tempo_carga_tr" id="tempo_carga_tr" title="Tempo médio de muda de alimentação"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                    step="1"
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tempo_carga_tr;
                                                            else echo 0 ?>">
                                            </div>


                                            <div class="input-group mb-2 ">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-info text-white h6">

                                                        <i class="fas fa-exchange-alt h3"></i> &nbsp
                                                        Metros <br> paragem/muda
                                                    </span>
                                                </div>

                                                <input type="number" name="metros_paragem" id="metros_paragem" title="Metros de paragem ou muda(quando esta é automática)"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                    step="10"
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_paragem;
                                                            else echo 0 ?>">
                                            </div>



                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        &nbsp
                                                        <i class="fas fa-tachometer-alt h3"></i>&nbsp
                                                        &nbsp &nbsp Velocidade <br> média M/s
                                                    </span>
                                                </div>

                                                <input type="number" name="velocidade" id="velocidade" title="velocidade média de metros por segundo"
                                                    aria-label="Last name" class="form-control" placeholder="0.00" min="0"
                                                    step="0.01" required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $velocidade; ?>">
                                            </div>


                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        &nbsp
                                                        <i class="fab fa-stumbleupon-circle h3"></i> &nbsp
                                                        Tensão <br> &nbsp &nbsp &nbsp bailarina &nbsp &nbsp
                                                </div>

                                                <input type="number" name="bailarina" id="bailarina" title="Tensão da bailarina"
                                                    aria-label="Last name" class="form-control" placeholder="0.00" min="0"
                                                    step="0.01"
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bailarina; ?>">
                                            </div>







                                            <hr style="border:solid 2px orange">




                                            <!-- ///////////////////////////////////////////////////////////////////////////// -->
                                            <!-- /////////////////////   Destino/////////////////////////////// -->



                                            <div class="">
                                                <div class="text-center p-3">
                                                    <button type="button" class="btn btn-primary btn-size-170 sombra"
                                                        data-toggle="collapse" data-target="#caixa_permissoes_destino">
                                                        <i class="fas fa-plane-departure h2"></i> &nbsp
                                                        <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione o Destino</span></button>
                                                </div>
                                                <!-- //--------------------------------------------------------------------------------------------- -->
                                                <!-- caixa de catedorias -->
                                                <div class="collapse " id="caixa_permissoes_destino">
                                                    <?php //colapse para caixa de abrir e fechar 
                                                    ?>
                                                    <div class="card p-3 caixa_permissoes"
                                                        style="background-color:#ff00ff">
                                                        <!-- //=================================================================== -->
                                                        <?php

                                                        $destinos = include('inc/cargos.php');



                                                        $id_destino = 0;

                                                        foreach ($destinos as $destino) {
                                                            if (substr($destino['maquina'], 0, 2) == 'CN' || substr($destino['maquina'], 0, 2) == 'CI' || substr($destino['maquina'], 0, 2) == 'LE') {
                                                        ?>
                                                                <!--interrupção do foreach  -->


                                                                <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                                    <label for="check_destino[<?php echo $id_destino ?>]">
                                                                        <input type="radio" name="destino"
                                                                            id="check_destino[<?php echo $id_destino ?>]"
                                                                            value="<?php echo $destino['maquina'] ?>" <?php if (
                                                                                                                            $_SERVER['REQUEST_METHOD'] == 'POST'
                                                                                                                            && $erro && $_POST['destino'] == $destino['maquina']
                                                                                                                        ) {
                                                                                                                            echo 'checked';
                                                                                                                        } ?>>
                                                                        <span class="permissao-titulo">
                                                                            <?php echo $destino['maquina']; ?>
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                        <?php $id_destino++;
                                                            } //fim de foreach
                                                        } //fim do if substr
                                                        ?>


                                                    </div>
                                                </div>




                                            </div>






                                            <!-- /////////////////////   fim   Destino/////////////////////////////// -->
                                            <!-- /////////////////////   /////////////////////////////// -->









                                            <!-- outros parametros -->
                                            <div class="form-group">
                                                <label class="h5">Outros parâmetros:</label>
                                                <textarea name="outros_parametros" class="form-control sombra" rows="7" cols="50"><?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $outros_parametros ?></textarea>
                                            </div>
                                            <!-- Observaçãoes -->
                                            <div class="form-group">
                                                <label class="h5">Observações:</label>
                                                <textarea name="text_observacoes" class="form-control sombra" rows="7" cols="50"><?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $observacoes ?></textarea>
                                            </div>
                                            <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <hr>
                                            <div class="text-center">
                                                <button class="btn btn-success btn-size-200 ml-3 button_anime"
                                                    onclick="return validarFormAdicionar()">
                                                    <i class="fas fa-check h2"></i> &nbsp Adicionar</button>
                                            </div>
                                        </form>



                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div> <!-- fim col -->






            <?php

        }
        // else{

        //     include('inc/sem_permissao.php');
        // }

            ?>






            <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->











































































            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////--> <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->

            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->



            <?php
            if (
                funcoes::Permissao(2) ||
                funcoes::Permissao(1) ||
                funcoes::Permissao(3) ||
                funcoes::Permissao(5) ||
                funcoes::Permissao(0)
            ) {
            ?>


                <div class="col-md-6 col-sm-12 col-xs-12">


                    <div class="card-header" id="headingOneTWO">
                        <h6 class="mb-3">

                            <button class="btn btn-link  btn-size-250  sombra_botao sombra_botao muda_cor rodar"
                                style="color:#9900cc; background-color:#66ffff; font-size:12pt; border-radius: 35px;"
                                type="button" data-toggle="collapse" data-target="#collapseOneTWO" aria-expanded="true"
                                aria-controls="collapseOneTWO" id="teste">
                                <i class="fas fa-hand-point-up h1 text-success"></i> <span class="h1 text-danger">&nbsp CN &nbsp </span>
                                <i class="fas fa-tachometer-alt h2"></i>
                                <br>
                                CABLEADORAS NÚCLEOS
                            </button>
                        </h6>
                    </div>
                    <!--para mater aberto collapse show -->

                    <div id="collapseOneTWO"
                        class="collapse  <?php echo $area_expandida2   ?> "
                        aria-labelledby="headingOneTWO" data-parent="#accordionExample">
                        <div class="card-body">

                            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
                            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
                            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->




                            <!-- //================================================================================== -->


                            <div class="" style="background-color:aquamarine">
                                <div class="row justify-content-center ">
                                    <div class="col-sm-12 pb-5 pt-5" style="background-color:aqua">
                                        <h4 class="text-center text-success">INSERIR ORDEM CN



                                        </h4>










                                        <!-- formulário para adicionar novo utilizador -->
                                        <!-- action recarrega o mesmo ficheiro -->
                                        <form action="?a=cableadoras_adicionar" method="post" name="form_cn" id="form_cn"
                                            style="color:#9900cc" class="h6 text-info font-weight-bold">

                                            <!-- onsubmit="return validarFormCableadoras() -->


                                            <div class="form-group">
                                                <p class="mt-2 h5">Produto</p>
                                                <input type="text" name="text_produto_cn" id="text_produto_cn"
                                                    class="form-control sombra" pattern=".{3,50}"
                                                    title="Insira o produto da ordem de fabrico." placeholder="Produto" required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $produto_cn ?>"
                                                    required>
                                            </div>


                                            <div class="row">

                                                <div class="col-md-6 col-sm-12 col-xs-12">
                                                    <div class="text-center p-3">

                                                        <button type="button" class="btn btn-primary btn-size-200 sombra"
                                                            data-toggle="collapse" data-target="#caixa_permissoes_cn">
                                                            <i class="fas fa-tachometer-alt h2"></i> &nbsp
                                                            <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione a Máquina</span></button>
                                                    </div>





                                                    <!-- //--------------------------------------------------------------------------------------------- -->
                                                    <!-- caixa de catedorias -->
                                                    <div class="collapse " id="caixa_permissoes_cn">
                                                        <?php //colapse para caixa de abrir e fechar 
                                                        ?>
                                                        <div class="card p-3 caixa_permissoes"
                                                            style="background-color:#ff00ff">

                                                            <!-- //=================================================================== -->
                                                            <?php

                                                            $maquinas_CN = include('inc/cargos.php');



                                                            $id__cn = 0;

                                                            foreach ($maquinas_CN as $maquina_cn) {
                                                                if (substr($maquina_cn['maquina'], 0, 2) == 'CN') {
                                                            ?>
                                                                    <!--interrupção do foreach  -->


                                                                    <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                                        <label for="check_maquina_cn[<?php echo $id__cn ?>]">


                                                                            <input type="radio" name="check_maquina_cn"
                                                                                id="check_maquina_cn[<?php echo $id__cn ?>]"
                                                                                value="<?php echo $maquina_cn['maquina'] ?>" <?php if (
                                                                                                                                    $_SERVER['REQUEST_METHOD'] == 'POST'
                                                                                                                                    && $erro && $_POST['check_maquina_cn'] == $maquina_cn['maquina']
                                                                                                                                ) {
                                                                                                                                    echo 'checked';
                                                                                                                                } ?>>


                                                                            <span class="permissao-titulo">
                                                                                <?php echo $maquina_cn['maquina']; ?>

                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                            <?php $id__cn++;
                                                                } //fim de foreach
                                                            } //fim do if substr
                                                            ?>


                                                        </div>
                                                    </div>




                                                </div>
                                                <div class="col-md-6 col-sm-12 col-xs-12 ">





                                                    <!-- metros pedidos  -->

                                                    <div class="form-group ">
                                                        <p class="mt-2 h5">Metros pedidos</p>
                                                        <input type="number" name="text_metros_pedidos_cn" id="text_metros_pedidos_cn"
                                                            class="form-control sombra mt-3" pattern=".{1,10}"
                                                            title="Insira os metros pedidos da ordem de fabrico" min="0"
                                                            placeholder="Metros pedidos" step="10" required
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_pedidos_cn ?>">
                                                    </div>


                                                </div>


                                            </div>



                                            <hr style="border:solid 3px blueviolet">



                                            <div class="">
                                                <p class="font-weight-bold text-success text-center mt-2 h4">

                                                    <i class="fas fa-unlink h1"></i><br>
                                                    Diâmetros
                                                </p>
                                            </div>

                                            <div class="input-group mb-5">
                                                <div class="input-group-prepend ">
                                                    <span class="input-group-text bg-info text-white h6"> Diâmetro de fio
                                                    </span>
                                                </div>
                                                <input type="number" name="diametro_fio_cn" id="diametro_fio_cn"
                                                    aria-label="First name" class="form-control sombra"
                                                    placeholder="Diâmetro fio" step="0.01" min="0" title="Diâmetro de fio da alimentação "

                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_fio_cn;
                                                            else echo 0 ?>">


                                            </div>



                                            <p>
                                                <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                                    href="#collapseExample_diametro_tr" role="button" aria-expanded="false"
                                                    aria-controls="collapseExample_diametro_tr">
                                                    <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp Diâmetro núcleo 360 &nbsp &nbsp
                                                </a>
                                            </p>

                                            <!-- abertura do collapse -->
                                            <div class="collapse" id="collapseExample_diametro_tr">
                                                <div class="container-fluid">


                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////   Diametro     ///////////////////////////////////////////////////////////////// -->







                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend ">
                                                            <span class="input-group-text bg-info text-white h6"> Diâmetro núcleo
                                                            </span>
                                                        </div>
                                                        <input type="number" name="text_diametro_cn" id="text_diametro_cn"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Diâmetro fieira B" step="0.01" min="0" title="Diâmetro de núcleo final"

                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_cn;
                                                                    else echo 0 ?>">


                                                    </div>




                                                </div>
                                            </div>






                                            <!-- //////////////////////////////////    fim diametro  //////////////////////////////////////////////////////////////////////////// -->



                                            <p>
                                                <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                                    href="#collapseExample_diametro_tri_tr" role="button" aria-expanded="false"
                                                    aria-controls="collapseExample_diametro_tri_tr">
                                                    <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp Diâmetro Triangular
                                                </a>
                                            </p>

                                            <!-- abertura do collapse -->
                                            <div class="collapse" id="collapseExample_diametro_tri_tr">
                                                <div class="container-fluid">


                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////   Diametro     ///////////////////////////////////////////////////////////////// -->







                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend ">
                                                            <span class="input-group-text bg-info text-white h6"> Largura
                                                            </span>
                                                        </div>
                                                        <input type="number" name="diametro_largura" id="diametro_largura"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="largura" step="0.01" min="0" title="Diâmetro triangular largura"

                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_largura;
                                                                    else echo 0 ?>">


                                                    </div>


                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend ">
                                                            <span class="input-group-text bg-info text-white h6"> Altura &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="diametro_altura" id="diametro_altura"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="altura" step="0.01" min="0" title="Diâmetro triangular Altura"

                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_altura;
                                                                    else echo 0 ?>">


                                                    </div>




                                                </div>
                                            </div>






                                            <!-- //////////////////////////////////    fim diametro  //////////////////////////////////////////////////////////////////////////// -->







                                            <hr style="border:solid 3px blueviolet">









                                            <div class="row">
                                                <div class="col-md-6 col-sm-12 col-xs-12 ">
                                                    <div class="input-group mb-2">


                                                        <div class="input-group-prepend sombra">
                                                            <?php //  $armazem = ' ';
                                                            // $armazem_direita = str_pad($armazem, 20, ' ', STR_PAD_RIGHT);
                                                            ?>
                                                            <label class="input-group-text bg-info text-white " for="text_duro_cn">
                                                                &nbsp <span class="h4"> Duro </span> &nbsp &nbsp
                                                                <i class="fas fa-hand-point-up ml-2 h3"></i></label>
                                                        </div>
                                                        <!-- <span class="text-right mt-2 h4"> <label for="text_armazem"> &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp Inserir em armazem </label></span> -->
                                                        <input type="checkbox" name="text_duro_cn" aria-label="First name"
                                                            class="form-control mt-2 " id="text_duro_cn"
                                                            style="width: 30px;height: 40px; background:aquamarine;color:#9900cc"
                                                            <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro && isset($_POST['text_duro_cn']) == 'on') echo 'checked';
                                                            else echo '' ?>>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend sombra">
                                                            <?php //  $armazem = ' ';
                                                            // $armazem_direita = str_pad($armazem, 20, ' ', STR_PAD_RIGHT);
                                                            ?>
                                                            <label class="input-group-text bg-info text-white h5 " for="bloqueado">Bloqueado
                                                                <i class="fas fa-hand-point-up ml-2 h3"></i></label>
                                                        </div>
                                                        <!-- <span class="text-right mt-2 h4"> <label for="text_armazem"> &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp Inserir em armazem </label></span> -->
                                                        <input type="checkbox" name="bloqueado" aria-label="First name"
                                                            class="form-control mt-2 " id="bloqueado"
                                                            style="width: 30px;height: 40px; background:aquamarine;color:#9900cc"
                                                            <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro && isset($_POST['bloqueado']) == 'on') echo 'checked';
                                                            else echo '' ?>>
                                                    </div>


                                                </div>

                                                <div class="col-md-6 col-sm-12 col-xs-12 ">



                                                    <!-- Material -->
                                                    <label>Material:</label>
                                                    <select class="custom-select mb-3 sombra h6 text-info font-weight-bold "
                                                        name="text_material_cn" id="text_material_cn" required>
                                                        <option class="h6 text-info font-weight-bold"
                                                            value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material_cn ?>"
                                                            selected>
                                                            <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material_cn ?>
                                                        </option>
                                                        <option class="h6 text-info font-weight-bold" value="aluminio">Alumínio</option>
                                                        <option class="h6 text-info font-weight-bold" value="cobre">Cobre
                                                        </option>
                                                        <option class="h6 text-info font-weight-bold" value="liga">Liga
                                                        </option>
                                                        <option class="h6 text-info font-weight-bold" value="aco">Aço
                                                        </option>

                                                    </select>



                                                </div>
                                            </div>









                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->







                                            <hr style="border:solid 3px orange">



                                            <div class="">
                                                <p class="font-weight-bold text-success text-center mt-2 h4">

                                                    <i class="fas fa-bullseye h1 " style="color:blueviolet"></i><br>
                                                    Camadas do Núcleo
                                                </p>
                                                <p class="text-center text-danger"><i class="fas fa-hand-point-up h3"></i> &nbsp
                                                    <a href="#collapseExample_cn" role="button" aria-expanded="false" data-toggle="collapse"
                                                        aria-controls="collapseExample_cn"> Clique para inserir dados das camadas </a>
                                                </p>
                                            </div>



                                            <p>
                                                <a class="btn btn-primary sombra h6" data-toggle="collapse"
                                                    href="#collapseExample_cn" role="button" aria-expanded="false"
                                                    aria-controls="collapseExample_cn">
                                                    <i class="fas fa-plus h3"></i> Inserir Parâmetros
                                                </a>
                                            </p>

                                            <!-- abertura do collapse -->
                                            <div class="collapse" id="collapseExample_cn">
                                                <div class="container-fluid">


                                                    <hr style="border:solid 2px orange">

                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////    Camada 1      ///////////////////////////////////////////////////////////////// -->

                                                    <div class="row font-weight-bold text-success mt-2 h4">

                                                        <div class="col text-center">
                                                            Camada 1
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">Nº de fios
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fios_camada_1" id="fios_camada_1"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Nº fios" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fios_camada_1;
                                                                    else echo 0 ?>">


                                                    </div>

                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp &nbsp Passo &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="paso_min_camada_1" id="paso_min_camada_1"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_min_camada_1;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="paso_max_camada_1" id="paso_max_camada_1"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_max_camada_1;
                                                                    else echo 0 ?>">


                                                    </div>


                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>


                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white" style="font-size: 10px;">Diâmetro &nbsp &nbsp <br> de camada
                                                            </span>
                                                        </div>
                                                        <input type="number" name="diametro_min_camada_1" id="diametro_min_camada_1"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="0.01" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_min_camada_1;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="diametro_max_camada_1" id="diametro_max_camada_1"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="0.01" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_max_camada_1;
                                                                    else echo 0 ?>">


                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                                                            </span>
                                                        </div>


                                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido desta camada"
                                                            name="sentido_camada_1" id="sentido_camada_1" aria-label="First name" class="form-control">
                                                            <option class="h6 text-info font-weight-bold"
                                                                value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_camada_1 ?>"
                                                                selected>
                                                                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_camada_1 ?>
                                                            </option>
                                                            <option class="h6 text-info font-weight-bold" value="s"> S </option>
                                                            <option class="h6 text-info font-weight-bold" value="z"> Z
                                                            </option>


                                                        </select>



                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">&nbsp Tensâo &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="tensao_camada_1" id="tensao_camada_1"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Tensão" step="1" min="0" title="Tensão usada nesta camada"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tensao_camada_1;
                                                                    else echo 0 ?>">


                                                    </div>





                                                    <p class="text-center text-info h4">Fieiras</p>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend size-input-proprend-form-compact">
                                                            <span class="input-group-text bg-info text-white h6">&nbsp &nbsp &nbsp Teórico &nbsp &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_formato_camada_1" id="fieira_formato_camada_1"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Formatação" step="0.01" min="0" title="Fieira de formatação"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_formato_camada_1;
                                                                    else echo 0 ?>">




                                                    </div>

                                                    <div class="input-group mb-4">

                                                        <div class="input-group-prepend size-input-proprend-form-compact">
                                                            <span class="input-group-text bg-info text-white h6">Compactação
                                                            </span>
                                                        </div>


                                                        <input type="number" name="fieira_compacto_camada_1" id="fieira_compacto_camada_1"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Compactação" step="0.01" min="0" title="Fieira de Compactação"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_compacto_camada_1;
                                                                    else echo 0 ?>">


                                                    </div>






                                                    <!-- //////////////////////////////////    fim camada 1  //////////////////////////////////////////////////////////////////////////// -->






                                                    <hr style="border:solid 2px orange">

                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////    Camada 2      ///////////////////////////////////////////////////////////////// -->

                                                    <div class="row font-weight-bold text-success mt-2 h4">

                                                        <div class="col text-center">
                                                            Camada 2
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">Nº de fios
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fios_camada_2" id="fios_camada_2"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Nº fios" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fios_camada_2;
                                                                    else echo 0 ?>">


                                                    </div>

                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp &nbsp Passo &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="paso_min_camada_2" id="paso_min_camada_2"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_min_camada_2;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="paso_max_camada_2" id="paso_max_camada_2"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_max_camada_2;
                                                                    else echo 0 ?>">


                                                    </div>


                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>


                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white" style="font-size: 10px;">Diâmetro &nbsp &nbsp <br> de camada
                                                            </span>
                                                        </div>
                                                        <input type="number" name="diametro_min_camada_2" id="diametro_min_camada_2"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="0.01" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_min_camada_2;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="diametro_max_camada_2" id="diametro_max_camada_2"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="0.01" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_max_camada_2;
                                                                    else echo 0 ?>">


                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                                                            </span>
                                                        </div>


                                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido desta camada"
                                                            name="sentido_camada_2" id="sentido_camada_2" aria-label="First name" class="form-control">
                                                            <option class="h6 text-info font-weight-bold"
                                                                value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_camada_2 ?>"
                                                                selected>
                                                                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_camada_2 ?>
                                                            </option>
                                                            <option class="h6 text-info font-weight-bold" value="s"> S </option>
                                                            <option class="h6 text-info font-weight-bold" value="z"> Z
                                                            </option>


                                                        </select>



                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">&nbsp Tensâo &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="tensao_camada_2" id="tensao_camada_2"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Tensão" step="1" min="0" title="Tensão usada nesta camada"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tensao_camada_2;
                                                                    else echo 0 ?>">


                                                    </div>



                                                    <p class="text-center text-info h4">Fieiras</p>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend size-input-proprend-form-compact">
                                                            <span class="input-group-text bg-info text-white h6">&nbsp &nbsp &nbspTeórico &nbsp &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_formato_camada_2" id="fieira_formato_camada_2"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Formatação" step="0.01" min="0" title="Fieira de formatação"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_formato_camada_2;
                                                                    else echo 0 ?>">




                                                    </div>

                                                    <div class="input-group mb-4">

                                                        <div class="input-group-prepend size-input-proprend-form-compact">
                                                            <span class="input-group-text bg-info text-white h6">Compactação
                                                            </span>
                                                        </div>


                                                        <input type="number" name="fieira_compacto_camada_2" id="fieira_compacto_camada_2"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Compactação" step="0.01" min="0" title="Fieira de Compactação"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_compacto_camada_2;
                                                                    else echo 0 ?>">


                                                    </div>


                                                    <hr style="border:solid 2px orange">



                                                    <!-- /////////////////////////////////////////          fim camada 2 ////////////////////////////////////////////////////////////////// -->




                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////    Camada 3      ///////////////////////////////////////////////////////////////// -->

                                                    <div class="row font-weight-bold text-success mt-2 h4">

                                                        <div class="col text-center">
                                                            Camada 3
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">Nº de fios
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fios_camada_3" id="fios_camada_3"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Nº fios" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fios_camada_3;
                                                                    else echo 0 ?>">


                                                    </div>

                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp &nbsp Passo &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="paso_min_camada_3" id="paso_min_camada_3"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_min_camada_3;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="paso_max_camada_3" id="paso_max_camada_3"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_max_camada_3;
                                                                    else echo 0 ?>">


                                                    </div>


                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>


                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white " style="font-size: 10px;">Diâmetro &nbsp &nbsp <br> de camada
                                                            </span>
                                                        </div>
                                                        <input type="number" name="diametro_min_camada_3" id="diametro_min_camada_3"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="0.01" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_min_camada_3;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="diametro_max_camada_3" id="diametro_max_camada_3"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="0.01" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_max_camada_3;
                                                                    else echo 0 ?>">


                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                                                            </span>
                                                        </div>


                                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido desta camada"
                                                            name="sentido_camada_3" id="sentido_camada_3" aria-label="First name" class="form-control">
                                                            <option class="h6 text-info font-weight-bold"
                                                                value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_camada_3 ?>"
                                                                selected>
                                                                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_camada_3 ?>
                                                            </option>
                                                            <option class="h6 text-info font-weight-bold" value="s"> S </option>
                                                            <option class="h6 text-info font-weight-bold" value="z"> Z
                                                            </option>


                                                        </select>



                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">&nbsp Tensâo &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="tensao_camada_3" id="tensao_camada_3"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Tensão" step="1" min="0" title="Tensão usada nesta camada"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tensao_camada_3;
                                                                    else echo 0 ?>">


                                                    </div>


                                                    <p class="text-center text-info h4">Fieiras</p>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend size-input-proprend-form-compact">
                                                            <span class="input-group-text bg-info text-white h6">&nbsp &nbsp &nbsp Teórico &nbsp &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_formato_camada_3" id="fieira_formato_camada_3"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Formatação" step="0.01" min="0" title="Fieira de formatação"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_formato_camada_3;
                                                                    else echo 0 ?>">




                                                    </div>

                                                    <div class="input-group mb-4">

                                                        <div class="input-group-prepend size-input-proprend-form-compact">
                                                            <span class="input-group-text bg-info text-white h6">Compactação
                                                            </span>
                                                        </div>


                                                        <input type="number" name="fieira_compacto_camada_3" id="fieira_compacto_camada_3"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Compactação" step="0.01" min="0" title="Fieira de Compactação"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_compacto_camada_3;
                                                                    else echo 0 ?>">


                                                    </div>


                                                    <hr style="border:solid 2px orange">



                                                    <!-- /////////////////////////////////////////          fim camada 3 ////////////////////////////////////////////////////////////////// -->




                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////    Camada 4     ///////////////////////////////////////////////////////////////// -->

                                                    <div class="row font-weight-bold text-success mt-2 h4">

                                                        <div class="col text-center">
                                                            Camada 4
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">Nº de fios
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fios_camada_4" id="fios_camada_4"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Nº fios" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fios_camada_4;
                                                                    else echo 0 ?>">


                                                    </div>

                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp &nbsp Passo &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="paso_min_camada_4" id="paso_min_camada_4"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_min_camada_4;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="paso_max_camada_4" id="paso_max_camada_4"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_max_camada_4;
                                                                    else echo 0 ?>">


                                                    </div>


                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>


                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white " style="font-size: 10px;">Diâmetro &nbsp &nbsp <br> de camada
                                                            </span>
                                                        </div>
                                                        <input type="number" name="diametro_min_camada_4" id="diametro_min_camada_4"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="0.01" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_min_camada_4;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="diametro_max_camada_4" id="diametro_max_camada_4"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="0.01" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_max_camada_4;
                                                                    else echo 0 ?>">


                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                                                            </span>
                                                        </div>


                                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido desta camada"
                                                            name="sentido_camada_4" id="sentido_camada_4" aria-label="First name" class="form-control">
                                                            <option class="h6 text-info font-weight-bold"
                                                                value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_camada_4 ?>"
                                                                selected>
                                                                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_camada_4 ?>
                                                            </option>
                                                            <option class="h6 text-info font-weight-bold" value="s"> S </option>
                                                            <option class="h6 text-info font-weight-bold" value="z"> Z
                                                            </option>


                                                        </select>



                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">&nbsp Tensâo &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="tensao_camada_4" id="tensao_camada_4"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Tensão" step="1" min="0" title="Tensão usada nesta camada"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tensao_camada_4;
                                                                    else echo 0 ?>">


                                                    </div>



                                                    <p class="text-center text-info h4">Fieiras</p>
                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend size-input-proprend-form-compact">
                                                            <span class="input-group-text bg-info text-white h6">&nbsp &nbsp &nbsp Teórico &nbsp &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_formato_camada_4" id="fieira_formato_camada_4"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Formatação" step="0.01" min="0" title="Fieira de formatação"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_formato_camada_4;
                                                                    else echo 0 ?>">




                                                    </div>

                                                    <div class="input-group mb-4">

                                                        <div class="input-group-prepend size-input-proprend-form-compact">
                                                            <span class="input-group-text bg-info text-white h6">Compactação
                                                            </span>
                                                        </div>


                                                        <input type="number" name="fieira_compacto_camada_4" id="fieira_compacto_camada_4"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Compactação" step="0.01" min="0" title="Fieira de Compactação"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_compacto_camada_4;
                                                                    else echo 0 ?>">


                                                    </div>


                                                    <hr style="border:solid 4px orange">



                                                    <!-- /////////////////////////////////////////          fim camada 4  ////////////////////////////////////////////////////////////////// -->







                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


                                                    <!-- fechamento do collapse -->
                                                </div>
                                            </div>

                                            <!-- Valores -->

                                            <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

                                            <!-- preco -->

                                            <div class="row m-2">


                                                <div class="col-md-12 col-sm-12 col-xs-12 text-center ">
                                                    <!-- quantidade total -->
                                                    <div class="h5 text-left mt-4 text-success text-center" id="valor_total_fios__div">
                                                        <img src="../images/bobine_1.png" alt="bobine"><br>
                                                        Bobines alimentação:
                                                    </div>
                                                </div>



                                                <!-- Total -->
                                                <!-- <div class="col-md-7 col-sm-12 col-xs-12 ">
        <div class="h5 text-left mt-4 text-success" id="valor_total_div">
            <i class="fas fa-weight h1 "></i> &nbsp Total
            Quilos:
        </div>
    </div> -->
                                            </div>



                                            <hr style="border:solid 2px orange">


                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->




                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        <i class="fas fa-weight h6"></i> &nbsp Massa linear <br> máximo
                                                    </span>
                                                </div>
                                                <input type="number" name="massa_linear_max" id="massa_linear_max" title="Massa linear máximo"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                    step="0.01"
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $massa_linear_max;
                                                            else echo 0 ?>">
                                            </div>


                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        <i class="fas fa-weight h6"></i></i> &nbsp Massa linear <br> mínimo
                                                    </span>
                                                </div>
                                                <input type="number" name="massa_linear_min" id="massa_linear_min" title="Massa linear mínimo"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                    step="0.01"
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $massa_linear_min;
                                                            else echo 0 ?>">
                                            </div>


                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        <i class="fas fa-hourglass-start h6"></i> &nbsp Tempo carga <br> em minutos
                                                    </span>
                                                </div>
                                                <input type="number" name="tempo_carga" id="tempo_carga" title="tempo estimado da demora de carga em minutos"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                    step="1" required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tempo_carga;
                                                            else echo 0 ?>">
                                            </div>

                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        <i class="fas fa-hourglass-start h6"></i> Tempo recolha <br> em minutos
                                                    </span>
                                                </div>
                                                <input type="number" name="tempo_recolha" id="tempo_recolha" title="tempo estimado da demora de bobine de recolha em minutos"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                    step="1" required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tempo_recolha;
                                                            else echo 0 ?>">
                                            </div>



                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">

                                                        <i class="fas fa-tachometer-alt h5"></i>&nbsp
                                                        Velocidade<br>M/Minuto
                                                    </span>
                                                </div><br>
                                                <input type="number" name="velocidade_cn" id="velocidade_cn" title="Velocidade média metros por minuto"
                                                    aria-label="Last name" class="form-control" placeholder="0.00" min="0"
                                                    step="0.01" required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $velocidade_cn; ?>">
                                            </div>

                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">

                                                        <i class="fab fa-creative-commons-sa h5"></i>&nbsp
                                                        Bobine &nbsp &nbsp &nbsp<br>recolha &nbsp &nbsp
                                                    </span>
                                                </div><br>
                                                <input type="text" name="bobine_recolha_cn" id="bobine_recolha_cn" title="tipo de Bobine de recolha"
                                                    aria-label="Last name" class="form-control" placeholder=""
                                                    required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bobine_recolha_cn; ?>">
                                            </div>

                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">

                                                        <i class="fas fa-history h5"></i> &nbsp
                                                        Passo &nbsp <br> bobinador &nbsp
                                                    </span>
                                                </div><br>
                                                <input type="number" name="passo_bobinador" id="passo_bobinador" title="Passo do bobinador"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"

                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $passo_bobinador; ?>">
                                            </div>

                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">

                                                        <i class="fab fa-centos h5"></i>
                                                        Caixa &nbsp <br>velocidades &nbsp &nbsp
                                                    </span>
                                                </div><br>
                                                <input type="text" name="cabeca" id="cabeca"
                                                    aria-label="Last name" class="form-control" placeholder="Caixa velocidades" title="Tipo de cabeça a usar"

                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $cabeca; ?>">
                                            </div>

                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">

                                                        <i class="fas fa-oil-can h5"></i>
                                                        Lubrificação &nbsp &nbsp &nbsp
                                                    </span>
                                                </div><br>
                                                <input type="text" name="lubrificacao" id="lubrificacao"
                                                    aria-label="Last name" class="form-control" placeholder="Lubrificação" title="Tipo de Lubrificação a usar"

                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $lubrificacao; ?>">
                                            </div>



                                            <hr style="border:solid 2px orange">

                                            <!-- ///////////////////////////////////////////////////////////////////////////// -->
                                            <!-- /////////////////////   Destino/////////////////////////////// -->



                                            <div class="">
                                                <div class="text-center p-3">
                                                    <button type="button" class="btn btn-primary btn-size-170 sombra"
                                                        data-toggle="collapse" data-target="#caixa_permissoes_destino_cn">
                                                        <i class="fas fa-plane-departure h2"></i> &nbsp
                                                        <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione o Destino</span></button>
                                                </div>
                                                <!-- //--------------------------------------------------------------------------------------------- -->
                                                <!-- caixa de catedorias -->
                                                <div class="collapse " id="caixa_permissoes_destino_cn">
                                                    <?php //colapse para caixa de abrir e fechar 
                                                    ?>
                                                    <div class="card p-3 caixa_permissoes"
                                                        style="background-color:#ff00ff">
                                                        <!-- //=================================================================== -->
                                                        <?php

                                                        $destinos_cn = include('inc/cargos.php');



                                                        $id_destino_cn = 0;

                                                        foreach ($destinos_cn as $destino_cn) {
                                                            if (
                                                                substr($destino_cn['maquina'], 0, 2) == 'CN'
                                                                || substr($destino_cn['maquina'], 0, 2) == 'CI'
                                                                || substr($destino_cn['maquina'], 0, 2) == 'LE'
                                                                || substr($destino_cn['maquina'], 0, 2) == 'LT'
                                                                || substr($destino_cn['maquina'], 0, 2) == 'CV'
                                                                || substr($destino_cn['maquina'], 0, 2) == 'CL'
                                                                || substr($destino_cn['maquina'], 0, 2) == 'LA'
                                                                || substr($destino_cn['maquina'], 0, 2) == 'OU'
                                                            ) {
                                                        ?>
                                                                <!--interrupção do foreach  -->


                                                                <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                                    <label for="check_destino_cn[<?php echo $id_destino_cn ?>]">
                                                                        <input type="radio" name="check_destino_cn" title="Selecione o destino do núcleo"
                                                                            id="check_destino_cn[<?php echo $id_destino_cn ?>]"
                                                                            value="<?php echo $destino_cn['maquina'] ?>" <?php if (
                                                                                                                                $_SERVER['REQUEST_METHOD'] == 'POST'
                                                                                                                                && $erro && $_POST['check_destino_cn'] == $destino_cn['maquina']
                                                                                                                            ) {
                                                                                                                                echo 'checked';
                                                                                                                            } ?>>
                                                                        <span class="permissao-titulo">
                                                                            <?php echo $destino_cn['maquina']; ?>
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                        <?php $id_destino_cn++;
                                                            } //fim de foreach
                                                        } //fim do if substr
                                                        ?>


                                                    </div>
                                                </div>
                                            </div>






                                            <!-- /////////////////////   fim   Destino/////////////////////////////// -->
                                            <!-- /////////////////////   /////////////////////////////// -->









                                            <!-- outros parametros -->
                                            <div class="form-group mt-2">
                                                <label class="h5">Outros parâmetros:</label>
                                                <textarea name="outros_parametros_cn" class="form-control sombra" rows="7" cols="50"><?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $outros_parametros_cn ?></textarea>
                                            </div>
                                            <!-- Observaçãoes -->
                                            <div class="form-group">
                                                <label class="h5">Observações:</label>
                                                <textarea name="observacoes_cn" class="form-control sombra" rows="7" cols="50"><?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $observacoes_cn ?></textarea>
                                            </div>
                                            <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <hr>
                                            <div class="text-center">
                                                <button class="btn btn-success btn-size-200 ml-3 button_anime" onclick="return validarFormAdicionar_CN()">
                                                    <i class="fas fa-check h2"></i> &nbsp Adicionar</button>
                                            </div>

                                            <!-- onclick="return validarFormAdicionar_CN()" -->



                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->








                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


















                                        </form>



                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div> <!-- fim col -->



            </div> <!-- fim row -->





        <?php

            }
            // else{

            //     include('inc/sem_permissao.php');
            // }

        ?>































        <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
        <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
        <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->


















        <?php
        if (
            funcoes::Permissao(2) ||
            funcoes::Permissao(1) ||
            funcoes::Permissao(3) ||
            funcoes::Permissao(6) ||
            funcoes::Permissao(0)
        ) {
        ?>






            <div class="row">


                <div class="col-md-6 col-sm-12 col-xs-12">

                    <div class="card-header" id="headingTwo">
                        <h6 class="mb-0">
                            <button class="btn btn-link  btn-size-250  sombra_botao sombra_botao muda_cor rodar"
                                style="color:#9900cc; background-color:#66ffff; font-size:11pt; border-radius: 35px;"
                                type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
                                aria-controls="collapseTwo">
                                <i class="fas fa-hand-point-up h1 text-success"> </i> <span class="h1 text-danger">&nbsp CI &nbsp </span>
                                <i class="fas fa-tachometer-alt h2"></i> <br> CABLEADORAS ISOLADOS
                            </button>
                        </h6>
                    </div>

                    <div id="collapseTwo"
                        class="collapse  <?php echo $area_expandida3 ?>"
                        aria-labelledby="headingTwo" data-parent="#accordionExample">
                        <div class="card-body">








                            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
                            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->
                            <!-- ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////////-->




                            <!-- //================================================================================== -->


                            <div class="" style="background-color:aquamarine">
                                <div class="row justify-content-center">
                                    <div class="col-sm-12  pb-5 pt-5" style="background-color:aqua">
                                        <h4 class="text-center text-success">INSERIR ORDEM CI



                                        </h4>



                                        <?php
                                        if ($erro_cableadoras_ci && $_SERVER['REQUEST_METHOD'] == 'POST' && !$sucesso_cableadoras_ci) {
                                            echo '<div class="alert alert-danger text-center h6 sombra">' . $mensagem . '</div>  ';
                                        } elseif (!$erro_cableadoras_ci && $_SERVER['REQUEST_METHOD'] == 'POST' && $sucesso_cableadoras_ci) {

                                            //apresentar um alerta de sucesso
                                            echo '<div class="alert alert-success text-center sombra">
           <i class="fas fa-smile-wink h1"> </i>
            &nbsp <span class="h6"> Nova ordem adicionado com sucesso.</span>
        </div>
    ';
                                        }


                                        ?>



                                        <!-- formulário para adicionar novo utilizador -->
                                        <!-- action recarrega o mesmo ficheiro -->
                                        <form action="?a=cableadoras_ci_adicionar" method="post" name="form_ci" id="form_ci"
                                            style="color:#9900cc" class="h6 text-info font-weight-bold">




                                            <div class="form-group">
                                                <p class="mt-2 h5">Produto</p>
                                                <input type="text" name="text_produto_ci" id="text_produto_ci"
                                                    class="form-control sombra" pattern=".{3,50}"
                                                    title="Insira o produto da ordem de fabrico." placeholder="Produto" required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $produto_ci ?>">
                                            </div>


                                            <div class="row">

                                                <div class="col-md-6 col-sm-12 col-xs-12">
                                                    <div class="text-center p-3">

                                                        <button type="button" class="btn btn-primary btn-size-200 sombra"
                                                            data-toggle="collapse" data-target="#caixa_permissoes_ci">
                                                            <i class="fas fa-tachometer-alt h2"></i> &nbsp
                                                            <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione a Máquina</span></button>
                                                    </div>





                                                    <!-- //--------------------------------------------------------------------------------------------- -->
                                                    <!-- caixa de catedorias -->
                                                    <div class="collapse " id="caixa_permissoes_ci">
                                                        <?php //colapse para caixa de abrir e fechar 
                                                        ?>
                                                        <div class="card p-3 caixa_permissoes"
                                                            style="background-color:#ff00ff">

                                                            <!-- //=================================================================== -->
                                                            <?php

                                                            $maquinas_CI = include('inc/cargos.php');



                                                            $id_cI = 0;

                                                            foreach ($maquinas_CI as $maquina_ci) {
                                                                if (
                                                                    substr($maquina_ci['maquina'], 0, 2) == 'CI'  ||
                                                                    substr($maquina_ci['maquina'], 0, 2) == 'LA'
                                                                ) {
                                                            ?>
                                                                    <!--interrupção do foreach  -->


                                                                    <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                                        <label for="check_maquina_ci[<?php echo $id_cI ?>]">


                                                                            <input type="radio" name="check_maquina_ci"
                                                                                id="check_maquina_ci[<?php echo $id_cI ?>]"
                                                                                value="<?php echo $maquina_ci['maquina'] ?>" <?php if (
                                                                                                                                    $_SERVER['REQUEST_METHOD'] == 'POST'
                                                                                                                                    && $erro && $_POST['check_maquina'] == $maquina_ci['maquina']
                                                                                                                                ) {
                                                                                                                                    echo 'checked';
                                                                                                                                } ?>>


                                                                            <span class="permissao-titulo">
                                                                                <?php echo $maquina_ci['maquina']; ?>

                                                                            </span>
                                                                        </label>
                                                                    </div>
                                                            <?php $id_cI++;
                                                                } //fim de foreach
                                                            } //fim do if substr
                                                            ?>


                                                        </div>
                                                    </div>




                                                </div>
                                                <div class="col-md-6 col-sm-12 col-xs-12 ">



                                                    <!-- diametro  -->
                                                    <div class="form-group ">
                                                        <p class="mt-2 h5">Diâmetro cabo</p>
                                                        <input type="number" name="text_diametro_ci" id="text_diametro_ci"
                                                            class="form-control sombra mt-3" pattern=".{3,10}"
                                                            title="Insira o diâmetro do cabo da alimentação" step="0.01" min="0"
                                                            placeholder="Diâmetro ex. 7,55" required
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo  $diametro_ci; ?>">
                                                    </div>

                                                    <!-- metros pedidos  -->

                                                    <div class="form-group ">
                                                        <p class="mt-2 h5">Metros pedidos</p>
                                                        <input type="number" name="text_metros_pedidos_ci" id="text_metros_pedidos_ci"
                                                            class="form-control sombra mt-3" pattern=".{1,10}"
                                                            title="Insira os metros pedidos da ordem de fabrico" min="0"
                                                            placeholder="Metros pedidos" step="10" required
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_pedidos_ci ?>">
                                                    </div>


                                                </div>
                                            </div>


                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->
















                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->






                                            <hr style="border:solid 3px orange">



                                            <div class="">
                                                <p class="font-weight-bold text-success text-center mt-2 h4">

                                                    <i class="fas fa-bullseye h1 " style="color:blueviolet"></i><br>
                                                    Camada do Ecrã
                                                </p>
                                            </div>



                                            <p>
                                                <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                                    href="#collapseExample_ci" role="button" aria-expanded="false"
                                                    aria-controls="collapseExample_ci">
                                                    <i class="fas fa-plus h3"></i> Inserir Parâmetros
                                                </a>
                                            </p>

                                            <!-- abertura do collapse -->
                                            <div class="collapse" id="collapseExample_ci">
                                                <div class="container-fluid">




                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////    ecrâ      ///////////////////////////////////////////////////////////////// -->

                                                    <div class="row font-weight-bold text-success mt-2 h4">

                                                        <div class="col text-center">
                                                            Fios
                                                        </div>
                                                    </div>




                                                    <!-- ////////////////////////////////  Material ////////////////////////////////////////////////////////////////// -->

                                                    <div class="col-md-12 col-sm-12 col-xs-12 ">



                                                        <!-- Material -->
                                                        <label>Material:</label>
                                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold "
                                                            name="text_material_fios_ci" id="text_material_fios_ci">
                                                            <option class="h6 text-info font-weight-bold"
                                                                value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material_fios_ci ?>"
                                                                selected>
                                                                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material_fios_ci ?>
                                                            </option>
                                                            <option class="h6 text-info font-weight-bold" value="aluminio">Alumínio</option>
                                                            <option class="h6 text-info font-weight-bold" value="cobre">Cobre</option>

                                                        </select>

                                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">Nº de fios
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fios_camada_ci" id="fios_camada_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Nº fios" step="1" min="0"
                                                            onblur="calcular()" onfocus="calcular()" onmouseout="calcular()"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fios_camada_ci;
                                                                    else echo 0 ?>">


                                                    </div>

                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Passo &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="paso_min_camada_ci" id="paso_min_camada_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_min_camada_ci;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="paso_max_camada_ci" id="paso_max_camada_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_max_camada_ci;
                                                                    else echo 0 ?>">


                                                    </div>



                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">Diâmetro
                                                            </span>
                                                        </div>
                                                        <input type="number" name="diametro_fios_ci" id="diametro_fios_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Diâmetro dos fios" step="0.01" min="0" title="Diâmetro dos fios"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_fios_ci;
                                                                    else echo 0 ?>">




                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                                                            </span>
                                                        </div>


                                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido dos fios"
                                                            name="sentido_fios_ci" id="sentido_fios_ci" aria-label="First name" class="form-control">
                                                            <option class="h6 text-info font-weight-bold"
                                                                value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_fios_ci ?>"
                                                                selected>
                                                                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_fios_ci ?>
                                                            </option>
                                                            <option class="h6 text-info font-weight-bold" value="s"> S </option>
                                                            <option class="h6 text-info font-weight-bold" value="z"> Z
                                                            </option>


                                                        </select>



                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6">&nbsp Tensâo &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="tensao_fios_ci" id="tensao_fios_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Tensão" step="0.1" min="0" title="Tensão usada para os fios"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tensao_fios_ci;
                                                                    else echo 0 ?>">


                                                    </div>



                                                    <div class="input-group mb-4">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> Fieira guia
                                                            </span>
                                                        </div>
                                                        <input type="number" name="fieira_ci" id="fieira_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="Fieira guia" step="0.01" min="0" title="Fieira guia ou formatação"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $fieira_ci;
                                                                    else echo 0 ?>">


                                                    </div>






                                                    <!-- //////////////////////////////////    fim ecrã fios //////////////////////////////////////////////////////////////////////////// -->

                                                    <hr style="border:solid 1px orange">
                                                    <div class="row m-2">


                                                        <div class="col-md-12 col-sm-12 col-xs-12 text-center ">
                                                            <!-- quantidade total -->
                                                            <div class="h5 text-left mt-4 text-success text-center" id="valor_total_fios_ci">
                                                                <img src="../images/bobine_1.png" alt="bobine"><br>
                                                                Bobines alimentação:
                                                            </div>
                                                        </div>

                                                    </div>



                                                    <hr style="border:solid 5px orange">

                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////     Fita Sobre ecrã    ///////////////////////////////////////////////////////////////// -->



                                                    <div class="row font-weight-bold text-success mt-2 h4">

                                                        <div class="col text-center">
                                                            Fita Sobre ecrã
                                                        </div>
                                                    </div>




                                                    <!-- ////////////////////////////////  Material ////////////////////////////////////////////////////////////////// -->

                                                    <div class="form-group">
                                                        <p class="mt-2 h5">Tipo de fita</p>
                                                        <input type="text" name="material_fita_sobre_ci" id="material_fita_sobre_ci"
                                                            class="form-control sombra" pattern=".{3,100}"
                                                            title="Insira o tipo de fita e material." placeholder="Tipo de fita"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material_fita_sobre_ci ?>">
                                                    </div>


                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Passo &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="paso_min_fita_sobre_ci" id="paso_min_fita_sobre_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_min_fita_sobre_ci;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="paso_max_fita_sobre_ci" id="paso_max_fita_sobre_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_max_fita_sobre_ci;
                                                                    else echo 0 ?>">


                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                                                            </span>
                                                        </div>


                                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido da fita sobre"
                                                            name="sentido_fita_sobre_ci" id="sentido_fita_sobre_ci" aria-label="First name" class="form-control">
                                                            <option class="h6 text-info font-weight-bold"
                                                                value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_fita_sobre_ci ?>"
                                                                selected>
                                                                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_fita_sobre_ci ?>
                                                            </option>
                                                            <option class="h6 text-info font-weight-bold" value="s"> S </option>
                                                            <option class="h6 text-info font-weight-bold" value="z"> Z
                                                            </option>


                                                        </select>



                                                    </div>


                                                    <!-- /////////////////////////////////////////          fim  Fita Sobre ecrã ////////////////////////////////////////////////////////////////// -->



                                                    <hr style="border:solid 2px orange">

                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////     Fita Sub ecrã    ///////////////////////////////////////////////////////////////// -->



                                                    <div class="row font-weight-bold text-success mt-2 h4">

                                                        <div class="col text-center">
                                                            Fita Sub ecrã
                                                        </div>
                                                    </div>




                                                    <!-- ////////////////////////////////  Material ////////////////////////////////////////////////////////////////// -->

                                                    <div class="form-group">
                                                        <p class="mt-2 h5">Tipo de fita</p>
                                                        <input type="text" name="material_fita_sub_ci" id="material_fita_sub_ci"
                                                            class="form-control sombra" pattern=".{3,100}"
                                                            title="Insira o tipo de fita e material." placeholder="Tipo de fita"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material_fita_sub_ci ?>">
                                                    </div>


                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Passo &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="paso_min_fita_sub_ci" id="paso_min_fita_sub_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_min_fita_sub_ci;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="paso_max_fita_sub_ci" id="paso_max_fita_sub_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_max_fita_sub_ci;
                                                                    else echo 0 ?>">


                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                                                            </span>
                                                        </div>


                                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido da fita sobre"
                                                            name="sentido_fita_sub_ci" id="sentido_fita_sub_ci" aria-label="First name" class="form-control">
                                                            <option class="h6 text-info font-weight-bold"
                                                                value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_fita_sub_ci ?>"
                                                                selected>
                                                                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_fita_sub_ci ?>
                                                            </option>
                                                            <option class="h6 text-info font-weight-bold" value="s"> S </option>
                                                            <option class="h6 text-info font-weight-bold" value="z"> Z
                                                            </option>


                                                        </select>



                                                    </div>


                                                    <!-- /////////////////////////////////////////          fim  Fita sub ecrã ////////////////////////////////////////////////////////////////// -->

                                                    <hr style="border:solid 2px orange">

                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////     Fita outra 1   ///////////////////////////////////////////////////////////////// -->



                                                    <div class="row font-weight-bold text-success mt-2 h4">

                                                        <div class="col text-center">
                                                            Outra Fita
                                                        </div>
                                                    </div>




                                                    <!-- ////////////////////////////////  Material ////////////////////////////////////////////////////////////////// -->

                                                    <div class="form-group">
                                                        <p class="mt-2 h5">Tipo de fita</p>
                                                        <input type="text" name="material_fita_outra_1" id="material_fita_outra_1"
                                                            class="form-control sombra" pattern=".{3,100}"
                                                            title="Insira o tipo de fita e material." placeholder="Tipo de fita"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material_fita_outra_1 ?>">
                                                    </div>


                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Passo &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="paso_min_fita_outra_1_ci" id="paso_min_fita_outra_1_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_min_fita_outra_1_ci;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="paso_max_fita_outra_1_ci" id="paso_max_fita_outra_1_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_max_fita_outra_1_ci;
                                                                    else echo 0 ?>">


                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                                                            </span>
                                                        </div>


                                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido da fita sobre"
                                                            name="sentido_fita_outra_1_ci" id="sentido_fita_outra_1_ci" aria-label="First name" class="form-control">
                                                            <option class="h6 text-info font-weight-bold"
                                                                value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_fita_outra_1_ci ?>"
                                                                selected>
                                                                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_fita_outra_1_ci ?>
                                                            </option>
                                                            <option class="h6 text-info font-weight-bold" value="s"> S </option>
                                                            <option class="h6 text-info font-weight-bold" value="z"> Z
                                                            </option>


                                                        </select>



                                                    </div>


                                                    <!-- /////////////////////////////////////////          fim  Fita outra 1 ////////////////////////////////////////////////////////////////// -->

                                                    <hr style="border:solid 2px orange">

                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                    <!-- //////////////////////////////////////////     Fita outra 2   ///////////////////////////////////////////////////////////////// -->



                                                    <div class="row font-weight-bold text-success mt-2 h4">

                                                        <div class="col text-center">
                                                            Outra Fita
                                                        </div>
                                                    </div>




                                                    <!-- ////////////////////////////////  Material ////////////////////////////////////////////////////////////////// -->

                                                    <div class="form-group">
                                                        <p class="mt-2 h5">Tipo de fita</p>
                                                        <input type="text" name="material_fita_outra_2" id="material_fita_outra_2"
                                                            class="form-control sombra" pattern=".{3,100}"
                                                            title="Insira o tipo de fita e material." placeholder="Tipo de fita"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material_fita_outra_2 ?>">
                                                    </div>


                                                    <div class="row">
                                                        <div class="col text-center ml-2">

                                                        </div>
                                                        <div class="col text-center ">
                                                            MIN
                                                        </div>
                                                        <div class="col text-right ">
                                                            MAX
                                                        </div>
                                                    </div>

                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Passo &nbsp &nbsp
                                                            </span>
                                                        </div>
                                                        <input type="number" name="paso_min_fita_outra_2_ci" id="paso_min_fita_outra_2_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MIN" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_min_fita_outra_2_ci;
                                                                    else echo 0 ?>">

                                                        <input type="number" name="paso_max_fita_outra_2_ci" id="paso_max_fita_outra_2_ci"
                                                            aria-label="First name" class="form-control sombra"
                                                            placeholder="MAX" step="1" min="0"
                                                            value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $paso_max_fita_outra_2_ci;
                                                                    else echo 0 ?>">


                                                    </div>




                                                    <div class="input-group mb-2">
                                                        <div class="input-group-prepend size-input-proprend">
                                                            <span class="input-group-text bg-info text-white h6"> &nbsp Sentido
                                                            </span>
                                                        </div>


                                                        <select class="custom-select mb-3 sombra h6 text-info font-weight-bold " title="Sentido da fita sobre"
                                                            name="sentido_fita_outra_2_ci" id="sentido_fita_outra_2_ci" aria-label="First name" class="form-control">
                                                            <option class="h6 text-info font-weight-bold"
                                                                value="  <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_fita_outra_2_ci ?>"
                                                                selected>
                                                                <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $sentido_fita_outra_2_ci ?>
                                                            </option>
                                                            <option class="h6 text-info font-weight-bold" value="s"> S </option>
                                                            <option class="h6 text-info font-weight-bold" value="z"> Z
                                                            </option>


                                                        </select>



                                                    </div>


                                                    <!-- /////////////////////////////////////////          fim  Fita outra  ////////////////////////////////////////////////////////////////// -->



                                                    <hr style="border:solid 5px orange">































                                                    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


                                                    <!-- fechamento do collapse -->
                                                </div>
                                            </div>

                                            <!-- Valores -->

                                            <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->

                                            <!-- preco -->





                                            <hr style="border:solid 2px orange">


                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->




                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        &nbsp
                                                        <i class="fas fa-tachometer-alt h5"></i>&nbsp
                                                        Velocidade<br> Mts/Minuto
                                                    </span>
                                                </div><br>
                                                <input type="number" name="velocidade_ci" id="velocidade_ci" title="Velocidade média de metros por minuto"
                                                    aria-label="Last name" class="form-control" placeholder="0.00" min="0"
                                                    step="0.01" required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $velocidade_ci; ?>">
                                            </div>

                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        &nbsp
                                                        <i class="fab fa-creative-commons-sa h5"></i>&nbsp
                                                        Bobine &nbsp<br>Alimentação &nbsp
                                                    </span>
                                                </div><br>
                                                <input type="text" name="bobine_alimentacao_ci" id="bobine_alimentacao_ci" title="Bobine de Alimentação"
                                                    aria-label="Last name" class="form-control" placeholder=""
                                                    required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bobine_alimentacao_ci; ?>">
                                            </div>

                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        &nbsp
                                                        <i class="fab fa-creative-commons-sa h5"></i>&nbsp
                                                        Bobine <br> &nbsp recolha &nbsp &nbsp &nbsp
                                                    </span>
                                                </div><br>
                                                <input type="text" name="bobine_recolha_ci" id="bobine_recolha_ci" title="Bobine de recolha"
                                                    aria-label="Last name" class="form-control" placeholder=""
                                                    required
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bobine_recolha_ci; ?>">
                                            </div>

                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        &nbsp
                                                        <i class="fas fa-history h5"></i>
                                                        Passo &nbsp <br> bobinador &nbsp &nbsp &nbsp
                                                    </span>
                                                </div><br>
                                                <input type="number" name="passo_bobinador_ci" id="passo_bobinador_ci" title="Passo do bobinador"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"

                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $passo_bobinador_ci; ?>">
                                            </div>

                                            <hr style="border:solid 2px orange">

                                            <div class="text-center text-success">
                                                <i class="fas fa-hourglass-start h1 text-warning">
                                                    <h2>Tempos</h2>
                                                </i>
                                                <p>Tempos médios de carga, alimentação e recolha em minutos</p>
                                            </div>
                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        Tempo Carga <br> bobines minutos
                                                    </span>
                                                </div>
                                                <input type="number" name="tempo_carga_ci" id="tempo_carga_ci" title="tempo estimado da demora de carga em minutos"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                    step="1"
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tempo_carga_ci;
                                                            else echo 0 ?>">
                                            </div>

                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        Tempo Bobine<br> Alimentação &nbsp &nbsp
                                                    </span>
                                                </div>
                                                <input type="number" name="tempo_alimentacao_ci" id="tempo_alimentacao_ci" title="tempo estimado da demora de bobine de alimentação em minutos"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                    step="1"
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tempo_alimentacao_ci;
                                                            else echo 0 ?>">
                                            </div>

                                            <div class="input-group mb-2">
                                                <div class="input-group-prepend size-input-proprend_destino">
                                                    <span class="input-group-text bg-info text-white h6">
                                                        Tempo Bobine<br> &nbsp &nbsp &nbsp Recolha &nbsp &nbsp &nbsp
                                                    </span>
                                                </div>
                                                <input type="number" name="tempo_recolha_ci" id="tempo_recolha_ci" title="tempo estimado da demora de bobine de recolha em minutos"
                                                    aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                    step="1"
                                                    value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tempo_recolha_ci;
                                                            else echo 0 ?>">
                                            </div>







                                            <hr style="border:solid 2px orange">

                                            <!-- ///////////////////////////////////////////////////////////////////////////// -->
                                            <!-- /////////////////////   Destino/////////////////////////////// -->



                                            <div class="">
                                                <div class="text-center p-3">
                                                    <button type="button" class="btn btn-primary btn-size-170 sombra"
                                                        data-toggle="collapse" data-target="#caixa_permissoes_destino_ci">
                                                        <i class="fas fa-plane-departure h2"></i> &nbsp
                                                        <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione o Destino</span></button>
                                                </div>
                                                <!-- //--------------------------------------------------------------------------------------------- -->
                                                <!-- caixa de catedorias -->
                                                <div class="collapse " id="caixa_permissoes_destino_ci">
                                                    <?php //colapse para caixa de abrir e fechar 
                                                    ?>
                                                    <div class="card p-3 caixa_permissoes"
                                                        style="background-color:#ff00ff">
                                                        <!-- //=================================================================== -->
                                                        <?php

                                                        $destinos_ci = include('inc/cargos.php');



                                                        $id_destino_ci = 0;

                                                        foreach ($destinos_ci as $destino_ci) {
                                                            if (
                                                                substr($destino_ci['maquina'], 0, 2) == 'LE'
                                                                || substr($destino_ci['maquina'], 0, 2) == 'CV'
                                                                || substr($destino_ci['maquina'], 0, 2) == 'OU'
                                                            ) {
                                                        ?>
                                                                <!--interrupção do foreach  -->


                                                                <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                                    <label for="check_destino_ci[<?php echo $id_destino_ci ?>]">
                                                                        <input type="radio" name="check_destino_ci" title="Selecione o destino do Cabo"
                                                                            id="check_destino_ci[<?php echo $id_destino_ci ?>]"
                                                                            value="<?php echo $destino_ci['maquina'] ?>" <?php if (
                                                                                                                                $_SERVER['REQUEST_METHOD'] == 'POST'
                                                                                                                                && $erro && $_POST['check_destino_ci'] == $destino_ci['maquina']
                                                                                                                            ) {
                                                                                                                                echo 'checked';
                                                                                                                            } ?>>
                                                                        <span class="permissao-titulo">
                                                                            <?php echo $destino_ci['maquina']; ?>
                                                                        </span>
                                                                    </label>
                                                                </div>
                                                        <?php $id_destino_ci++;
                                                            } //fim de foreach
                                                        } //fim do if substr
                                                        ?>


                                                    </div>
                                                </div>




                                            </div>






                                            <!-- /////////////////////   fim   Destino/////////////////////////////// -->
                                            <!-- /////////////////////   /////////////////////////////// -->









                                            <!-- outros parametros -->
                                            <div class="form-group mt-2">
                                                <label class="h5">Outros parâmetros:</label>
                                                <textarea name="outros_parametros_ci" class="form-control sombra" rows="7" cols="50"><?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $outros_parametros_ci ?></textarea>
                                            </div>
                                            <!-- Observaçãoes -->
                                            <div class="form-group">
                                                <label class="h5">Observações:</label>
                                                <textarea name="observacoes_ci" class="form-control sombra" rows="7" cols="50"><?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $observacoes_ci ?></textarea>
                                            </div>
                                            <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <hr>
                                            <div class="text-center">
                                                <button class="btn btn-success btn-size-200 ml-3 button_anime"
                                                    onclick="return validarFormAdicionar_CI()">
                                                    <i class="fas fa-check h2"></i> &nbsp Adicionar</button>
                                            </div>

                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->













                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->









                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                            <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


















                                        </form>





                                    </div>




                                </div>
                            </div> <!-- fim col -->




                        <?php

                    }
                    // else{

                    //     include('inc/sem_permissao.php');
                    // }

                        ?>

















                        </div>
                    </div>
                </div> <!-- fim col -->

























































































            <?php
if (
    funcoes::Permissao(2) ||
    funcoes::Permissao(1) ||
    funcoes::Permissao(3) ||
    funcoes::Permissao(7) ||
    funcoes::Permissao(0)
) {
?>

<div class="col-md-6 col-sm-12 col-xs-12 ">
    <div class="card-header" id="headingThree">
        <h6 class="mb-0" style="color:#9900cc">
            <button class="btn btn-link  btn-size-250  sombra_botao sombra_botao muda_cor rodar"
                style="color:#9900cc; background-color:#66ffff; font-size:12pt; border-radius: 35px;"
                type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true"
                aria-controls="collapseThree">
                <i class="fas fa-hand-point-up h1 text-success"></i> <span class="h2 text-danger">&nbsp LE CV &nbsp </span>
                <i class="fas fa-tachometer-alt h2"></i> <br> LINHAS EXTRUSÂO
            </button>
        </h6>
    </div>

    <div id="collapseThree" class="collapse <?php echo $area_expandida ?>" aria-labelledby="headingThree" data-parent="#accordionExample">
        <div class="row justify-content-center">
            <div class=" card-body  p-3  text-center" style="background-color:aqua">
                <div style="background-color:aquamarine">
                    <div class="row justify-content-center">
                        <div class="col-sm-12 pb-5 pt-5" style="background-color:aqua">
                            <h4 class="text-center text-success mb-3">INSERIR ORDEM<br> LE ou CV </h4>

                            <form action="?a=isolados_adicionar" method="post" name="form_le" id="form_le"
                                style="color:#9900cc" class="h6 text-info font-weight-bold">

                                <div class="form-group mt-2">
                                    <p class="h4">Produto</p>
                                    <input type="text" name="text_produto_le" id="text_produto_le"
                                        class="form-control sombra" pattern=".{1,50}"
                                        title="Insira o produto da ordem de fabrico." placeholder="Produto" required
                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $produto_le ?>">
                                </div>
                                <hr style="border:solid 1px blueviolet">

                                <div class="row">
                                    <div class="col-md-6 col-sm-12 col-xs-12">
                                        <div class="text-center p-3">
                                            <button type="button" class="btn btn-primary btn-size-200 sombra"
                                                data-toggle="collapse" data-target="#caixa_permissoes_le">
                                                <i class="fas fa-tachometer-alt h2"></i> &nbsp
                                                <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione a Máquina</span></button>
                                        </div>

                                        <div class="collapse " id="caixa_permissoes_le">
                                            <div class="card p-3 caixa_permissoes" style="background-color:#ff00ff">
                                                <?php
                                                $maquinas_LE = include('inc/cargos.php');
                                                $id_le = 0;

                                                foreach ($maquinas_LE as $maquina_le) {
                                                    if (
                                                        substr($maquina_le['maquina'], 0, 2) == 'LE'
                                                        || substr($maquina_le['maquina'], 0, 2) == 'CV'
                                                    ) {
                                                ?>
                                                        <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                            <label for="check_maquina_le[<?php echo $id_le ?>]">
                                                                <input type="radio" name="check_maquina_le"
                                                                    id="check_maquina_le[<?php echo $id_le ?>]"
                                                                    value="<?php echo $maquina_le['maquina'] ?>" <?php if (
                                                                                                                        $_SERVER['REQUEST_METHOD'] == 'POST'
                                                                                                                        && $erro && $_POST['check_maquina_le'] == $maquina_le['maquina']
                                                                                                                    ) {
                                                                                                                        echo 'checked';
                                                                                                                    } ?>>
                                                                <span class="permissao-titulo">
                                                                    <?php echo $maquina_le['maquina']; ?>
                                                                </span>
                                                            </label>
                                                        </div>
                                                <?php $id_le++;
                                                    }
                                                }
                                                ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-sm-12 col-xs-12 ">
                                        <div class="form-group ">
                                            <p class="mt-2 h5">Metros pedidos</p>
                                            <input type="number" name="text_metros_pedidos_le" id="text_metros_pedidos_le"
                                                class="form-control sombra mt-3" pattern=".{1,20}"
                                                title="Insira os metros pedidos da ordem de fabrico" min="0"
                                                placeholder="Metros pedidos"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $metros_pedidos_le ?>">
                                        </div>
                                    </div>
                                </div>
                                <hr style="border:solid 2px blueviolet">

                                <div class="input-group mb-2">
                                    <div class="input-group-prepend size-input-proprend_destino">
                                        <span class="input-group-text bg-info text-white h6">
                                            Arrastador <br> Entrada
                                        </span>
                                    </div>
                                    <input type="text" name="arrastador_entrada" id="arrastador_entrada" title="Arrastador entrada"
                                        aria-label="Last name" class="form-control" placeholder="Arrastador entrada"
                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $arrastador_entrada;
                                                else echo '' ?>">
                                </div>

                                <div class="input-group mb-2">
                                    <div class="input-group-prepend size-input-proprend_destino">
                                        <span class="input-group-text bg-info text-white h6">
                                            Arrastador <br> Saída
                                        </span>
                                    </div>
                                    <input type="text" name="arrastador_saida" id="arrastador_saida" title="Arrastador Saída"
                                        aria-label="Last name" class="form-control" placeholder="Arrastador saída"
                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $arrastador_saida;
                                                else echo '' ?>">
                                </div>

                                <hr style="border:solid 3px blueviolet">

                                <!-- NOVOS DIÂMETROS -->
                                <div class="">
                                    <p class="font-weight-bold text-success text-center mt-2 h4">
                                        <i class="fas fa-unlink h1"></i><br>
                                        Diâmetro
                                    </p>
                                </div>

                                <p>
                                    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                        href="#collapseExample_diametro_le" role="button" aria-expanded="false"
                                        aria-controls="collapseExample_diametro_le">
                                        <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp Inserir Diâmetro
                                    </a>
                                </p>

                                <div class="collapse" id="collapseExample_diametro_le">
                                    <div class="container-fluid">
                                        <!-- NOVOS CAMPOS DE DIÂMETRO -->
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Bainha C/Fita
                                                </span>
                                            </div>
                                            <input type="number" name="bainha_com_fita" id="bainha_com_fita"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Bainha com fita" step="0.01" min="0" title="Bainha com fita"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bainha_com_fita;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Bainha S/Fita
                                                </span>
                                            </div>
                                            <input type="number" name="bainha_sem_fita" id="bainha_sem_fita"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Bainha sem fita" step="0.01" min="0" title="Bainha sem fita"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bainha_sem_fita;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Original
                                                </span>
                                            </div>
                                            <input type="number" name="diametro_original" id="diametro_original"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Diâmetro Original" step="0.01" min="0" title="Diâmetro Original"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_original;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Nominal
                                                </span>
                                            </div>
                                            <input type="number" name="diametro_nominal" id="diametro_nominal"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Diâmetro Nominal" step="0.01" min="0" title="Diâmetro Nominal"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_nominal;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Total
                                                </span>
                                            </div>
                                            <input type="number" name="diametro_total" id="diametro_total"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Diâmetro Total" step="0.01" min="0" title="Diâmetro Total"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_total;
                                                        else echo 0 ?>">
                                        </div>

                                        <!-- CAMPOS EXISTENTES DE DIÂMETRO -->
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6"> Isolamento
                                                </span>
                                            </div>
                                            <input type="number" name="diametro_isolamento" id="diametro_isolamento"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Diâmetro isolamento" step="0.01" min="0" title="Diâmetro isolamento"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_isolamento;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6"> Cone
                                                </span>
                                            </div>
                                            <input type="number" name="diametro_cone" id="diametro_cone"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Diâmetro cone" step="0.01" min="0" title="Diâmetro cone"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_cone;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6"> Fieira A
                                                </span>
                                            </div>
                                            <input type="number" name="diametro_fieira_a" id="diametro_fieira_a"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Diâmetro fieira A" step="0.01" min="0" title="Diâmetro Fieira A"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_fieira_a;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6"> Fieira B
                                                </span>
                                            </div>
                                            <input type="number" name="diametro_fieira_b" id="diametro_fieira_b"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Diâmetro fieira B" step="0.01" min="0" title="Diâmetro Fieira B"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_fieira_b;
                                                        else echo 0 ?>">
                                        </div>

                                        <!-- NOVA FIEIRA C -->
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6"> Fieira C
                                                </span>
                                            </div>
                                            <input type="number" name="diametro_fieira_c" id="diametro_fieira_c"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Diâmetro fieira C" step="0.01" min="0" title="Diâmetro Fieira C"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $diametro_fieira_c;
                                                        else echo 0 ?>">
                                        </div>
                                    </div>
                                </div>

                                <hr style="border:solid 3px blueviolet">

                                <!-- EXTRUSORAS -->
                                <div class="">
                                    <p class="font-weight-bold text-success text-center mt-2 h4">
                                        <i class="fas fa-american-sign-language-interpreting h1 text-warning"></i>
                                        Extrusoras
                                    </p>
                                </div>

                                <p>
                                    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                        href="#collapseExample_le" role="button" aria-expanded="false"
                                        aria-controls="collapseExample_le">
                                        &nbsp Extrusora principal
                                    </a>
                                </p>

                                <p>
                                    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                        href="#collapseExample_ex_1" role="button" aria-expanded="false"
                                        aria-controls="collapseExample_ex_1">
                                        &nbsp Extrusora auxiliar 1
                                    </a>
                                </p>

                                <p>
                                    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                        href="#collapseExample_ex_2" role="button" aria-expanded="false"
                                        aria-controls="collapseExample_ex_2">
                                        &nbsp Extrusora auxiliar 2
                                    </a>
                                </p>

                                <!-- NOVA EXTRUSORA COLA MALLIFER -->
                                <p>
                                    <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                        href="#collapseExample_ex_3" role="button" aria-expanded="false"
                                        aria-controls="collapseExample_ex_3">
                                        &nbsp Extrusora Cola | Mallifer
                                    </a>
                                </p>

                                <!-- EXTRUSORA PRINCIPAL -->
                                  <!-- abertura do collapse -->
                                        <div class="collapse" id="collapseExample_le">
                                            <div class="container-fluid">

                                                <p class="text-center text-primary h3">Extrusora principal</p>

                                                <div class="form-group mt-5">
                                                    <p class="h4">Matéria-prima</p>
                                                    <input type="text" name="ext_principal_material" id="ext_principal_material"
                                                        class="form-control sombra"
                                                        title="Insira a matéria-prima da extrusora principal." placeholder="Matéria-prima"
                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $ext_principal_material ?>">
                                                </div>

                                                <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                <!-- //////////////////////////////////////////   Temperatura      ///////////////////////////////////////////////////////////////// -->

                                                <div class="">
                                                    <p class="font-weight-bold text-success text-center mt-2 h4">
                                                        <i class="fab fa-hotjar text-danger h3"></i> &nbsp <i class="fas fa-temperature-high h3 text-warning"></i><br>
                                                        Temperatura
                                                    </p>
                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Adaptador
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_adaptador" id="temperatura_adaptador"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Adaptador" step="0.01" min="0" title="Temperatura Adaptador"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_adaptador;
                                                                else echo 0 ?>">


                                                </div>



                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6"> Fuso &nbsp &nbsp &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_fuso" id="temperatura_fuso"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura fuso"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_fuso;
                                                                else echo 0 ?>">


                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 1 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_1" id="temperatura_zona_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura zona 1"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_1;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 2 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_2" id="temperatura_zona_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 2" step="0.01" min="0" title="Temperatura zona 2"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_2;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 3 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_3" id="temperatura_zona_3"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 3" step="0.01" min="0" title="Temperatura zona 3"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_3;
                                                                else echo 0 ?>">


                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 4 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_4" id="temperatura_zona_4"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 4" step="0.01" min="0" title="Temperatura zona 4"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_4;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 5 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_5" id="temperatura_zona_5"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 5" step="0.01" min="0" title="Temperatura zona 5"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_5;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Grampo &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_grampo_principal" id="temperatura_grampo_principal"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Grampo" step="0.01" min="0" title="Temperatura Grampo extrusora principal"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_grampo_principal;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Colar &nbsp &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_colar_principal" id="temperatura_colar_principal"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Colar" step="0.01" min="0" title="Temperatura colar da extrusora principal"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_colar_principal;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Cabeça &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_cabeca_principal" id="temperatura_cabeca_principal"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Cabeça" step="0.01" min="0" title="Temperatura cabeça da extrusora principal"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_cabeca_principal;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Matriz &nbsp &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_matriz_principal" id="temperatura_matriz_principal"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Matriz" step="0.01" min="0" title="Temperatura Matriz da extrusora principal"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_matriz_principal;
                                                                else echo 0 ?>">


                                                </div>









                                                <!-- //////////////////////////////////    fim temperatura  //////////////////////////////////////////////////////////////////////////// -->










                                                <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


                                                <!-- fechamento do collapse -->
                                            </div>


                                            <hr style="border:solid 3px blueviolet">
                                        </div>



                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <!-- //////////////////////////////////////////  fim  Extrusora principal     ///////////////////////////////////////////////////////////////// -->













                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <!-- //////////////////////////////////////////   Extrusora auxiliar 1     ///////////////////////////////////////////////////////////////// -->




                                        <!-- abertura do collapse -->
                                        <div class="collapse" id="collapseExample_ex_1">
                                            <div class="container-fluid">

                                                <p class="text-center text-primary h3">Extrusora auxiliar 1</p>

                                                <div class="form-group mt-5">
                                                    <p class="h4">Matéria-prima</p>
                                                    <input type="text" name="ext_auxiliar_1_material" id="ext_auxiliar_1_material"
                                                        class="form-control sombra"
                                                        title="Insira a matéria-prima da extrusora auxiliar 1." placeholder="Matéria-prima"
                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $ext_auxiliar_1_material ?>">
                                                </div>

                                                <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                <!-- //////////////////////////////////////////   Temperatura      ///////////////////////////////////////////////////////////////// -->

                                                <div class="">
                                                    <p class="font-weight-bold text-success text-center mt-2 h4">
                                                        <i class="fab fa-hotjar text-danger h3"></i> &nbsp <i class="fas fa-temperature-high h3 text-warning"></i><br>
                                                        Temperatura
                                                    </p>
                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Adaptador
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_adaptador_aux_1" id="temperatura_adaptador_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Adaptador" step="0.01" min="0" title="Temperatura Adaptador "

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_adaptador_aux_1;
                                                                else echo 0 ?>">


                                                </div>



                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6"> Fuso &nbsp &nbsp &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_fuso_aux_1" id="temperatura_fuso_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura fuso"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_fuso_aux_1;
                                                                else echo 0 ?>">


                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 1 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_1_aux_1" id="temperatura_zona_1_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura zona 1"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_1_aux_1;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 2 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_2_aux_1" id="temperatura_zona_2_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 2" step="0.01" min="0" title="Temperatura zona 2"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_2_aux_1;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 3 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_3_aux_1" id="temperatura_zona_3_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 3" step="0.01" min="0" title="Temperatura zona 3"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_3_aux_1;
                                                                else echo 0 ?>">


                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 4 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_4_aux_1" id="temperatura_zona_4_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 4" step="0.01" min="0" title="Temperatura zona 4"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_4_aux_1;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 5 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_5_aux_1" id="temperatura_zona_5_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 5" step="0.01" min="0" title="Temperatura zona 5"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_5_aux_1;
                                                                else echo 0 ?>">


                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Grampo &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_grampo_aux_1" id="temperatura_grampo_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Grampo" step="0.01" min="0" title="Temperatura Grampo extrusora auxiliar 1"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_grampo_aux_1;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Colar &nbsp &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_colar_aux_1" id="temperatura_colar_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Colar" step="0.01" min="0" title="Temperatura colar da extrusora auxiliar 1"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_colar_aux_1;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Cabeça &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_cabeca_aux_1" id="temperatura_cabeca_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Cabeça" step="0.01" min="0" title="Temperatura cabeça da extrusora auxiliar 1"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_cabeca_aux_1;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Matriz &nbsp &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_matriz_aux_1" id="temperatura_matriz_aux_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Matriz" step="0.01" min="0" title="Temperatura Matriz da extrusora auxiliar 1"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_matriz_aux_1;
                                                                else echo 0 ?>">


                                                </div>









                                                <!-- //////////////////////////////////    fim temperatura  //////////////////////////////////////////////////////////////////////////// -->










                                                <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


                                                <!-- fechamento do collapse -->
                                            </div>
                                            <hr style="border:solid 3px blueviolet">

                                        </div>



                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <!-- //////////////////////////////////////////  fim  Extrusora auxiliar 1     ///////////////////////////////////////////////////////////////// -->







                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <!-- //////////////////////////////////////////   Extrusora auxiliar 2     ///////////////////////////////////////////////////////////////// -->




                                        <!-- abertura do collapse -->
                                        <div class="collapse" id="collapseExample_ex_2">
                                            <div class="container-fluid">

                                                <p class="text-center text-primary h3">Extrusora auxiliar 2</p>

                                                <div class="form-group mt-5">
                                                    <p class="h4">Matéria-prima</p>
                                                    <input type="text" name="material_aux_2" id="material_aux_2"
                                                        class="form-control sombra"
                                                        title="Insira a matéria-prima da extrusora principal." placeholder="Matéria-prima"
                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $material_aux_2 ?>">
                                                </div>

                                                <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                                <!-- //////////////////////////////////////////   Temperatura      ///////////////////////////////////////////////////////////////// -->

                                                <div class="">
                                                    <p class="font-weight-bold text-success text-center mt-2 h4">
                                                        <i class="fab fa-hotjar text-danger h3"></i> &nbsp <i class="fas fa-temperature-high h3 text-warning"></i><br>
                                                        Temperatura
                                                    </p>
                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Adaptador
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_adaptador_aux_2" id="temperatura_adaptador_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Adaptador" step="0.01" min="0" title="Temperatura Adaptador"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_adaptador_aux_2;
                                                                else echo 0 ?>">


                                                </div>



                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6"> Fuso &nbsp &nbsp &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_fuso_aux_2" id="temperatura_fuso_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura fuso"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_fuso_aux_2;
                                                                else echo 0 ?>">


                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 1 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_1_aux_2" id="temperatura_zona_1_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura zona 1"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_1_aux_2;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 2 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_2_aux_2" id="temperatura_zona_2_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 2" step="0.01" min="0" title="Temperatura zona 2"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_2_aux_2;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 3 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_3_aux_2" id="temperatura_zona_3_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 3" step="0.01" min="0" title="Temperatura zona 3"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_3_aux_2;
                                                                else echo 0 ?>">


                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 4 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_4_aux_2" id="temperatura_zona_4_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 4" step="0.01" min="0" title="Temperatura zona 4"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_4_aux_2;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Zona 5 &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_zona_5_aux_2" id="temperatura_zona_5_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Zona 5" step="0.01" min="0" title="Temperatura zona 5"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_5_aux_2;
                                                                else echo 0 ?>">


                                                </div>


                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Grampo &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_grampo_aux_2" id="temperatura_grampo_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Grampo" step="0.01" min="0" title="Temperatura Grampo extrusora auxiliar 2"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_grampo_aux_2;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Colar &nbsp &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_colar_aux_2" id="temperatura_colar_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Colar" step="0.01" min="0" title="Temperatura colar da extrusora auxiliar 2"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_colar_aux_2;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Cabeça &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_cabeca_aux_2" id="temperatura_cabeca_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Cabeça" step="0.01" min="0" title="Temperatura cabeça da extrusora auxiliar 2"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_cabeca_aux_2;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">Matriz &nbsp &nbsp &nbsp &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="temperatura_matriz_aux_2" id="temperatura_matriz_aux_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Temperatura Matriz" step="0.01" min="0" title="Temperatura Matriz da extrusora auxiliar 2"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_matriz_aux_2;
                                                                else echo 0 ?>">


                                                </div>








                                                <!-- //////////////////////////////////    fim temperatura  //////////////////////////////////////////////////////////////////////////// -->










                                                <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


                                        



                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <!-- //////////////////////////////////////////  fim  Extrusora auxiliar 2    ///////////////////////////////////////////////////////////////// -->


                                <!-- NOVA EXTRUSORA COLA MALLIFER -->
                                <div class="collapse" id="collapseExample_ex_3">
                                    <div class="container-fluid">
                                        <p class="text-center text-primary h3">Extrusora Cola Mallifer</p>
                                        <div class="form-group mt-5">
                                            <p class="h4">Matéria-prima</p>
                                            <input type="text" name="ext_auxiliar_3_material" id="ext_auxiliar_3_material"
                                                class="form-control sombra"
                                                title="Insira a matéria-prima da extrusora Cola Mallifer." placeholder="Matéria-prima"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $ext_auxiliar_3_material ?>">
                                        </div>

                                        <div class="">
                                            <p class="font-weight-bold text-success text-center mt-2 h4">
                                                <i class="fab fa-hotjar text-danger h3"></i> &nbsp <i class="fas fa-temperature-high h3 text-warning"></i><br>
                                                Temperatura
                                            </p>
                                        </div>

                                        <!-- CAMPOS DE TEMPERATURA DA NOVA EXTRUSORA COLA MALLIFER -->
                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Adaptador
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_adaptador_aux_3" id="temperatura_adaptador_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura Adaptador" step="0.01" min="0" title="Temperatura Adaptador"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_adaptador_aux_3;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6"> Fuso
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_fuso_aux_3" id="temperatura_fuso_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura fuso" step="0.01" min="0" title="Temperatura fuso"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_fuso_aux_3;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Zona 1
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_zona_1_aux_3" id="temperatura_zona_1_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura zona 1" step="0.01" min="0" title="Temperatura zona 1"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_1_aux_3;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Zona 2
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_zona_2_aux_3" id="temperatura_zona_2_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura Zona 2" step="0.01" min="0" title="Temperatura zona 2"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_2_aux_3;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Zona 3
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_zona_3_aux_3" id="temperatura_zona_3_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura Zona 3" step="0.01" min="0" title="Temperatura zona 3"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_3_aux_3;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Zona 4
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_zona_4_aux_3" id="temperatura_zona_4_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura Zona 4" step="0.01" min="0" title="Temperatura zona 4"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_4_aux_3;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Zona 5
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_zona_5_aux_3" id="temperatura_zona_5_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura Zona 5" step="0.01" min="0" title="Temperatura zona 5"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_zona_5_aux_3;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Grampo
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_grampo_aux_3" id="temperatura_grampo_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura Grampo" step="0.01" min="0" title="Temperatura Grampo"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_grampo_aux_3;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Colar
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_colar_aux_3" id="temperatura_colar_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura Colar" step="0.01" min="0" title="Temperatura colar"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_colar_aux_3;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Cabeça
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_cabeca_aux_3" id="temperatura_cabeca_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura Cabeça" step="0.01" min="0" title="Temperatura cabeça"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_cabeca_aux_3;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend ">
                                                <span class="input-group-text bg-info text-white h6">Matriz
                                                </span>
                                            </div>
                                            <input type="number" name="temperatura_matriz_aux_3" id="temperatura_matriz_aux_3"
                                                aria-label="First name" class="form-control sombra"
                                                placeholder="Temperatura Matriz" step="0.01" min="0" title="Temperatura Matriz"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $temperatura_matriz_aux_3;
                                                        else echo 0 ?>">
                                        </div>
                                    </div>
                                    <hr style="border:solid 3px blueviolet">
                                </div>

                                <!-- RESTANTE DO CÓDIGO (TENSÃO, BOBINADORES, DESTINO, ETC.) MANTIDO -->
                                
                                        <div class="">
                                            <p class="font-weight-bold text-success text-center mt-2 h4">

                                                <i class="fas fa-bezier-curve h1 text-warning"></i><br>
                                                Bobinadores
                                            </p>
                                        </div>



                                        <p>
                                            <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                                href="#collapseExample_bobinador_1" role="button" aria-expanded="false"
                                                aria-controls="collapseExample_bobinador_1">
                                                <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp Bobinador 1
                                            </a>
                                        </p>


                                        <p>
                                            <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                                href="#collapseExample_bobinador_2" role="button" aria-expanded="false"
                                                aria-controls="collapseExample_bobinador_2">
                                                <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp Bobinador 2
                                            </a>
                                        </p>

                                        <p>
                                            <a class="btn btn-primary sombra mt-2 h6" data-toggle="collapse"
                                                href="#collapseExample_bobinador_3" role="button" aria-expanded="false"
                                                aria-controls="collapseExample_bobinador_3">
                                                <i class="fas fa-mouse-pointer text-danger h3"></i> &nbsp Bobinador 3
                                            </a>
                                        </p>




                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <!-- //////////////////////////////////////////   bobinador 1     ///////////////////////////////////////////////////////////////// -->

                                        <!-- abertura do collapse -->
                                        <div class="collapse" id="collapseExample_bobinador_1">
                                            <div class="container-fluid">

                                                <p class="text-center text-primary h5">Bobinador 1</p>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">&nbsp caixa &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="text" name="bobinador_1_caixa" id="bobinador_1_caixa"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="caixa" title="Caixa bobinador 1"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bobinador_1_caixa;
                                                                else echo '' ?>">


                                                </div>



                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6"> &nbsp passo &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="passo_bobinador_1" id="passo_bobinador_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="passo" step="0.01" min="0" title="Passo do bobinador 1"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $passo_bobinador_1;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6"> &nbsp Tensão
                                                        </span>
                                                    </div>
                                                    <input type="number" name="tensao_bobinador_1" id="tensao_bobinador_1"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Tensão" step="0.01" min="0" title="Tensão Bobinador 1"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tensao_bobinador_1;
                                                                else echo 0 ?>">


                                                </div>




                                            </div>
                                        </div>
                                        <!-- ////////////////////////////////// fim   bobinador 1 //////////////////////////////////////////////////////////////////////////// -->





                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <!-- //////////////////////////////////////////   bobinador 2     ///////////////////////////////////////////////////////////////// -->

                                        <!-- abertura do collapse -->
                                        <div class="collapse" id="collapseExample_bobinador_2">
                                            <div class="container-fluid">

                                                <p class="text-center text-primary h5">Bobinador 2</p>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">&nbsp caixa &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="text" name="bobinador_2_caixa" id="bobinador_2_caixa"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="caixa" title="Caixa bobinador 2"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bobinador_2_caixa;
                                                                else echo '' ?>">


                                                </div>



                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6"> &nbsp passo &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="passo_bobinador_2" id="passo_bobinador_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="passo" step="0.01" min="0" title="Passo do bobinador 2"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $passo_bobinador_2;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6"> &nbsp Tensão
                                                        </span>
                                                    </div>
                                                    <input type="number" name="tensao_bobinador_2" id="tensao_bobinador_2"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Tensão" step="0.01" min="0" title="Tensão Bobinador 2"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tensao_bobinador_2;
                                                                else echo 0 ?>">


                                                </div>




                                            </div>
                                        </div>
                                        <!-- ////////////////////////////////// fim   bobinador 2 //////////////////////////////////////////////////////////////////////////// -->





                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <!-- //////////////////////////////////////////   bobinador 3    ///////////////////////////////////////////////////////////////// -->

                                        <!-- abertura do collapse -->
                                        <div class="collapse" id="collapseExample_bobinador_3">
                                            <div class="container-fluid">

                                                <p class="text-center text-primary h5">Bobinador 3</p>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6">&nbsp caixa &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="text" name="bobinador_3_caixa" id="bobinador_3_caixa"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="caixa" title="Caixa bobinador 3"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bobinador_3_caixa;
                                                                else echo '' ?>">


                                                </div>



                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6"> &nbsp passo &nbsp
                                                        </span>
                                                    </div>
                                                    <input type="number" name="passo_bobinador_3" id="passo_bobinador_3"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="passo" step="0.01" min="0" title="Passo do bobinador 3"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $passo_bobinador_3;
                                                                else echo 0 ?>">


                                                </div>

                                                <div class="input-group mb-2">
                                                    <div class="input-group-prepend ">
                                                        <span class="input-group-text bg-info text-white h6"> &nbsp Tensão
                                                        </span>
                                                    </div>
                                                    <input type="number" name="tensao_bobinador_3" id="tensao_bobinador_3"
                                                        aria-label="First name" class="form-control sombra"
                                                        placeholder="Tensão" step="0.01" min="0" title="Tensão Bobinador 3"

                                                        value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tensao_bobinador_3;
                                                                else echo 0 ?>">


                                                </div>




                                            </div>
                                        </div>
                                        <!-- ////////////////////////////////// fim   bobinador 3 //////////////////////////////////////////////////////////////////////////// -->





                                        <!-- ////////////////////////////////// fim   bobinadores //////////////////////////////////////////////////////////////////////////// -->




                                        <hr style="border:solid 4px orange">


                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend size-input-proprend_destino">
                                                <span class="input-group-text bg-info text-white h6">
                                                    <i class="fas fa-hourglass-start h5"></i> &nbsp Tempo carga <br> em minutos
                                                </span>
                                            </div>
                                            <input type="number" name="tempo_carga_le" id="tempo_carga_le" title="tempo estimado da preparação de arranque, mudanças de alimentação e recolha em minutos"
                                                aria-label="Last name" class="form-control" placeholder="0" min="0"
                                                step="1"
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $tempo_carga_le;
                                                        else echo 0 ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend size-input-proprend_destino">
                                                <span class="input-group-text bg-info text-white h6">
                                                    &nbsp
                                                    <i class="fas fa-tachometer-alt h5"></i>&nbsp
                                                    Velocidade<br>Mts/minuto
                                                </span>
                                            </div><br>
                                            <input type="number" name="velocidade_le" id="velocidade_le" title="Velocidade média em metros por minuto"
                                                aria-label="Last name" class="form-control" placeholder="0.00" min="0"
                                                step="0.01" required
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $velocidade_le; ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend size-input-proprend_destino">
                                                <span class="input-group-text bg-info text-white h6">
                                                    &nbsp
                                                    <i class="fab fa-creative-commons-sa h5"></i>&nbsp
                                                    Bobine &nbsp<br>Alimentação &nbsp
                                                </span>
                                            </div><br>
                                            <input type="text" name="bobine_alimentacao_le" id="bobine_alimentacao_le" title="Bobine de Alimentação"
                                                aria-label="Last name" class="form-control" placeholder="0 Minutos"
                                                required
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bobine_alimentacao_le; ?>">
                                        </div>

                                        <div class="input-group mb-2">
                                            <div class="input-group-prepend size-input-proprend_destino">
                                                <span class="input-group-text bg-info text-white h6">
                                                    &nbsp
                                                    <i class="fab fa-creative-commons-sa h5"></i>&nbsp
                                                    Bobine <br> &nbsp recolha &nbsp &nbsp &nbsp
                                                </span>
                                            </div><br>
                                            <input type="text" name="bobine_recolha_le" id="bobine_recolha_le" title="Bobine de recolha"
                                                aria-label="Last name" class="form-control" placeholder="0 Minutos"
                                                required
                                                value="<?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $bobine_recolha_le; ?>">
                                        </div>







                                        <hr style="border:solid 2px orange">

                                        <!-- ///////////////////////////////////////////////////////////////////////////// -->
                                        <!-- /////////////////////   Destino/////////////////////////////// -->



                                        <div class="">
                                            <div class="text-center p-3">
                                                <button type="button" class="btn btn-primary btn-size-170 sombra"
                                                    data-toggle="collapse" data-target="#caixa_permissoes_destino_le">
                                                    <i class="fas fa-plane-departure h2"></i> &nbsp
                                                    <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione o Destino</span></button>
                                            </div>
                                            <!-- //--------------------------------------------------------------------------------------------- -->
                                            <!-- caixa de catedorias -->
                                            <div class="collapse " id="caixa_permissoes_destino_le">
                                                <?php //colapse para caixa de abrir e fechar 
                                                ?>
                                                <div class="card p-3 caixa_permissoes"
                                                    style="background-color:#ff00ff">
                                                    <!-- //=================================================================== -->
                                                    <?php

                                                    $destinos_le = include('inc/cargos.php');



                                                    $id_destino_le = 0;

                                                    foreach ($destinos_le as $destino_le) {
                                                        if (
                                                            substr($destino_le['maquina'], 0, 2) == 'CI'
                                                            || substr($destino_le['maquina'], 0, 2) == 'LT'
                                                            || substr($destino_le['maquina'], 0, 2) == 'LA'
                                                            || substr($destino_le['maquina'], 0, 2) == 'CL'
                                                            || substr($destino_le['maquina'], 0, 2) == 'OU'
                                                        ) {
                                                    ?>
                                                            <!--interrupção do foreach  -->


                                                            <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
                                                                <label for="check_destino_le[<?php echo $id_destino_le ?>]">
                                                                    <input type="radio" name="check_destino_le" title="Selecione o destino do núcleo"
                                                                        id="check_destino_le[<?php echo $id_destino_le ?>]"
                                                                        value="<?php echo $destino_le['maquina'] ?>" <?php if (
                                                                                                                            $_SERVER['REQUEST_METHOD'] == 'POST'
                                                                                                                            && $erro && $_POST['check_destino_le'] == $destino_le['maquina']
                                                                                                                        ) {
                                                                                                                            echo 'checked';
                                                                                                                        } ?>>
                                                                    <span class="permissao-titulo">
                                                                        <?php echo $destino_le['maquina']; ?>
                                                                    </span>
                                                                </label>
                                                            </div>
                                                    <?php $id_destino_le++;
                                                        } //fim de foreach
                                                    } //fim do if substr
                                                    ?>


                                                </div>
                                            </div>




                                        </div>






                                        <!-- /////////////////////   fim   Destino/////////////////////////////// -->
                                        <!-- /////////////////////   /////////////////////////////// -->









                                        <!-- outros parametros -->
                                        <div class="form-group mt-2">
                                            <label class="h5 text-center">Outros parâmetros:</label>
                                            <textarea name="outros_parametros_le" class="form-control sombra" rows="7" cols="50">
               <?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $outros_parametros_le ?></textarea>
                                        </div>
                                        <!-- Observaçãoes -->
                                        <div class="form-group">
                                            <label class="h5 text-center">Observações:</label>
                                            <textarea name="observacoes_le" class="form-control sombra" rows="7" cols="50"><?php if ($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo $observacoes_le ?></textarea>
                                        </div>
                                        <!-- /////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
                                        <hr>

                                <div class="text-center h3">
                                    <button class="btn btn-success btn-size-200 ml-3 button_anime "
                                        onclick="return validarFormAdicionarIsolados()">
                                        <i class="fas fa-check h2"></i> &nbsp Adicionar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php } ?>


    <hr class="" style="border:solid 1px orange">
    <p class="text-center text-warning h1 mt-4">COBRE<br>
        <img src="../images/bobine_1.png" alt="bobine" srcset="">
    </p>
    <hr>
    <div class="row">


        <div class="col-md-6  col-sm-12 col-xs-12 align-self-center text-center" style="text-decoration:none">
            <a href="?a=bobines" class=" btn btn-link btn-size-350 mt-2 mb-2 p-1  text-light" style="background-color: #b87333;">
                <i class="fas fa-hand-point-up h4"></i> &nbsp Calcular restos das bobines<br>
            </a>

        </div>

        <div class="col-md-6  col-sm-12 col-xs-12 align-self-center text-center " style="text-decoration:none">
            <a href="?a=calculakilos" class=" btn btn-link btn-size-350 mt-2 mb-2 p-1 text-light" style="background-color: #b87333;">
                <i class="fas fa-hand-point-up h4"></i> &nbsp Calcular quilos para metros<br>

            </a>
        </div>

    </div>

    <hr class="" style="border:solid 3px orange">
   

    <?php
    /**************
     * Script...: Contador de visitas com arquivo de texto
     * Autor....: Grupo Fimdeprova .COM
     * Data.....: 11 de Agosto de 2004
     * Obs......: Um contador simples, com cookies e OO.
             O Script Pode ser alterado por qualquer pessoa
             E para qualquer finalidade.
             O Grupo Fimdeprova .COM N�o se responsabiliza pelo mal uso
             de seus scripts
     *********/

    // Iniciando a Classe
    class CONTADOR_FIMDEPROVA
    {


        var $Visitas; // Esta vari�vel em n�vel de classe servir� para
        //guardar o n�mero de visitas

        // Metodo construtor da classe
        //� executado no momento da cria��o
        //de uma inst�ncia em um objeto 
        // $var = new CONTADOR_FIMDEPROVA()
        function CONTADOR_FIMDEPROVA()
        {

            //A vari�vel $Arquivo guarda o caminho e o nome
            //do arquivo que armazenar� a quantidade de visitas do site.
            // Ex.: $Arquivo = 'caminho_do_arquivo/nome_do_arquivo';
            $Arquivo = 'contador.txt';

            // Verifica��o de exist�ncia do Arquivo
            if (! file_exists($Arquivo)):
                // Caso ele n�o exista o PHP tentar� cria-lo
                //com o modo de abertura 'x+'
                $ArquivoTemp = fopen($Arquivo, 'x+');
                // E cravar� no mesmo o valor 0
                fwrite($ArquivoTemp, '0');
                // Fechando o Arquivo
                fclose($ArquivoTemp);
            endif;

            // Esta vari�vel guarda o modo de Abertura para a fun��o 
            //'fopen' da PHP o valor 'w+' faz o PHP abrir o arquivo para
            // leitura e escrita, e caso o mesmo arquivo ainda n�o exista,
            // o PHP tenta cri�-lo, zera o tamanho do mesmo.
            // O valor 'r+' serve para o mesmo prop�sito mas
            // n�o zera o tamanho do arquivo.
            $ModoDeAbertura1 = 'r+';
            $ModoDeAbertura2 = 'w+';

            // Aqui o tal arquivo citado acima � aberto com o m�todo
            // citado acima tamb�m
            // A refer�ncia do arquivo que ser� aberto, ficar� na
            // vari�vel $ArquivoAberto
            // A abertura � feita com a fun��o 'fopen' da PHP
            $ArquivoAberto = fopen($Arquivo, $ModoDeAbertura1);

            // A fun��o 'fgets' foi escolhida aqui para ler o arquivo,
            // pois, omitindo-se o segundo argumento, ela faz com
            //que o PHP leia at� o fim da 1� linha.
            // O valor desta linha fica armazenado na var $Visitas.
            // (int) converte EXPLICITAMENTE a String para integer
            $Visitas = (int) fgets($ArquivoAberto);

            // O arquivo agora � fechado com a fun��o 'fclose'.
            fclose($ArquivoAberto);

            // Var com o Nome do Cookie, para a verifica��o
            $NomeDoCookie  = 'CookieContador';

            // Valor a ser verificado no cookie, e gravado no
            // mesmo caso n�o seja este o valor.
            $ValorDoCookie = TRUE;

            // Tempo de expira��o do cookie. A fun��o time,
            //retorna um timestamp da hora atual
            //e o n�mero 3600 � referente � uma hora em segundos.
            // Assim voc� pode mudar para por ex:
            //7200, referente � duas horas.
            $PrazoDoCookie = time() + 3600;

            // Neste momento acontece a verifica��o da visita.
            //Isto � feito para que as visitas
            //n�o aumentem a cada atualiza��o ou visita��o de p�gina.
            // Para isto grava-se um 'cookie' no micro do Usu�rio com
            //um prazo de 1 hora para expirar.
            // Caso n�o haja um cookie no micro do usu�rio,
            //ou, o valor do cookie seja diferente do definido por voc�,
            // ser� contada mais uma visita, caso contr�rio n�o.
            if (
                ! isset($_COOKIE["CookieContador"]) ||
                $_COOKIE["CookieContador"] != TRUE
            ):

                // Setando o valor e o prazo de expira��o do Cookie 
                //de acordo com as vari�veis setadas acima
                setcookie(
                    $NomeDoCookie,
                    $ValorDoCookie,
                    $PrazoDoCookie
                );

                // Voltando para a Vari�vel que guarda as visitas,
                // adicionando 1 no valor atual
                $Visitas++;

                // Abrindo novamente o Arquivo para poder gravar o 
                //n�mero de visitas
                //Para isto usa-se novamente a fun��o 'fopen' e o Modo
                // de Abertura setado l� em cima
                $ArquivoAberto = fopen($Arquivo, $ModoDeAbertura2);

                // Gravando o Valor da vari�vel Visitas dentro do 
                //arquivo, com a fun��o 'fwrite'
                //da PHP. Esta fun��o requer dois argumentos,
                //a refer�ncia de um arquivo aberto
                //e a string com o conte�do a ser gravado.
                fwrite($ArquivoAberto, $Visitas);

                // Mais uma vez fechando o arquivo com 'fclose'
                fclose($ArquivoAberto);

            endif; // Terminando o IF que verifica se o Cookie existe

            // Disponibilizando o valor do numero de visitas para todos
            // os m�todos da classe
            //$this->Visitas : Acess�vel � todos os M�todos
            //$Visitas: Acess�vel somente � este m�todo, foi criada neste.
            $this->Visitas = $Visitas;
        }



        // Este M�todo serve para mostrar o n�mero de visitas
        // Desta forma voc� consegue seguir melhor um dos Prop�sitos da OOP
        //(Programa��o Orientada a Objeto)
        //que � separar a programa��o da marca��o

        function MostrarNumeroDeVisitas()
        {
            //Mostrando o N�mero de Visitas
            echo ($this->Visitas);
        }
    }

    // Para colocar sua classe em teste basta instanciar um objeto
    // Assim:
    $obj = new CONTADOR_FIMDEPROVA();

    // E chamar o methodo que mostra o n�mero de visitas
    ?>
    <p class="text-center text-primary h6">
        <span class="text-center text-success h5">Visualizações: </span> <?php echo $obj->MostrarNumeroDeVisitas();    ?>
    </p>

