


<?php
 
    // verificar a sessão por segurança impede a entrada através da URL
    if(!isset($_SESSION['a'])){
        exit();
    }

  
    
    $gestor = new cl_gestorBD();//class para ter acesso à bd em gestorBD.php
    $erro = false;
    $sucesso = false;
    $mensagem = '';
    $id_colaborador =  $_SESSION['id_colaborador'];


   if($_SERVER['REQUEST_METHOD'] == 'POST'){

     //   vai buscar os valores do formulário
        $numero =           $_POST['numero'];
        $pedido  =          $_POST['pedido'];
      
        
        if (isset($_POST['check_maquina'])) {
          $maquina =     $_POST['check_maquina'];
      }else{
          $erro = true; 
          $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Selecione uma opção em máquina .</span>';
      }

      if (isset($_POST['horas'])) {
        $horas =     $_POST['horas'];
    }elseif($horas == ''){
        $erro = true; 
        $mensagem = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h6"> Selecione uma opção em hora .</span>';
    }

    if (isset($_POST['urgente'])) {
      $urgente = 1;
  }else{
    $urgente = 0;
  }
     
        


        //------------------------------------------------------
        //verifica se existe outro utilizador com o mesmo email
        // if(!$erro){//se não hover erros anteriormente
        //     $parametros = [//defenir os parametros
        //         ':id_colaborador' => $id_colaborador
        //     ];

        //     $dtemp = $gestor->EXE_QUERY('SELECT numero 
        //                                  FROM soli_colaboradores
        //                                  WHERE id_colaborador = :id_colaborador', $parametros);
        //     if($dtemp[0]!=$numero){
        //         $erro = true; //é porque existe um utilizador com o mesmo email
        //         $mensagem = ' <i class="fas fa-exclamation-triangle h2"></i> &nbsp <span class="h4"> Não é este o seu número</span>';
        //     }                          
        // }


   $amarelo = 0;
   $laranja = 0;
   $data = new DateTime();
   $agora = $data->format('H');
  
   $dia == $data->format('d');
   $diferenca =  $horas - $agora;

   if($diferenca == 1 && $dia == $data->format('d')){
    $laranja = 1;
   }

   if($diferenca == 2 && $dia == $data->format('d')){
    $amarelo = 1;
   }
   
//    echo  $diferenca.'<br>';
//    echo  $dia.'<br>';
//    echo  $agora;
        
        include_once('inc/cl_datas.php'); //foi incluida no index
        //------------------------------------------------------
        //guardar na base de dados
        if(!$erro){
            $parametros = [
                'id_colaborador'    =>  $_SESSION['id_colaborador'],
                ':maquina'          => $maquina,
                ':pedido'           => $pedido,
                ':horas'            => $horas,
                ':urgente'          => $urgente,
                ':amarelo'          => $amarelo,
                ':laranja'          => $laranja,
                ':operador'         => '',
                ':pedido_em'        => DATAS::DataHoraAtualBD()
             
            ];

  //  // echo DATAS::DataHoraAtualBD();//para testes os dois pontos :: usa se porque é uma função estatica


             //iserir os dados do novo utilizador na bd
            $gestor->EXE_NON_QUERY('  
                INSERT INTO soli_empilhador
                    (id_colaborador, maquina, pedido, horas, urgente, amarelo, laranja, operador, pedido_em)
                VALUES
                    (:id_colaborador, :maquina, :pedido, :horas, :urgente, :amarelo, :laranja, :operador, :pedido_em)',$parametros);
            



            //apresentar um alerta de sucesso
            echo '<div class="alert alert-success text-center sombra container mt-3">
                     <i class="fas fa-check h2"></i> 
                      &nbsp <span class="h4"> Novo pedido solicitado com sucesso.</span>
                

           
             </div>'  
         ;
              // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
              funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' solicitou um pedido ao empilhador: ' .$pedido. '.', $_SESSION['nome_colaborador']);
              funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' solicitou um pedido ao empilhador: ' .$pedido. '.', $_SESSION['nome_colaborador']);
        }
        
    }
   
//     //==================================================================================
// ?>
 <!-- apresenta o erro no caso de existir -->
 <?php 
//     if($erro){
//         echo '<div class="alert alert-danger text-center sombra container mt-3">'.$mensagem.'</div>';
//     }
// ?>





<div class="col-md-12 col-sm-12 col-xs-12 mt-3">

<a href="?a=inicio" class="btn btn-success btn-size-150   sombra">
                 <i class="fas fa-arrow-alt-circle-left h2"></i> &nbsp Voltar </a>
 </div>




 </div>




    <div class="row justify-content-center" >
        <div class="col-sm-8 card m-3 p-3 " style="background-color:aqua">
        <h4 class="text-center text-success">SOLICITAR UM PEDIDO AO EMPILHADOR</h4>


        <hr>
 

        <?php if(!funcoes::VerificarLoginCliente()) :   ?>


        <!-- ========================================================================================================== -->
        <!-- ========================================================================================================== -->
        <!-- ========================================================================================================== -->
  <div class="row">



<!-- 1ª coluna -->
<div class="col-md-12 col-sm-12 col-xs-12">



    <!-- ============================================================================================= -->
    <div class="container-fluid pt-2 pb-2 mt-1 text-center">
        <p class=" h4 text-justify text-primary ">Para solicitar um pedido ao empilhador, registe-se ou entre.

        </p>

        <!-- =============================================================================================================== -->
        <!-- botao para modal info -->
        <button type="button" class="btn btn-outline-info" data-toggle="modal" data-target="#exampleModalCenter">
            <i class="fas fa-info h1  "></i>
        </button>

        <!-- Modal -->
        <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title text-success" id="exampleModalLongTitle"><i
                                class="fas fa-user-secret h1"></i> &nbsp Informação</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-info">
                        <h6>
                            Depois de se registar e entrar, consoante o seu
                            cargo, terá permissão para efectuar pedidos de
                            cargas ao empilhadorista.
                        </h6>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>

                    </div>
                </div>
            </div>
        </div>

        <!-- fim botao para modal info -->
        <!-- =============================================================================================================== -->
        <!-- =============================================================================================================== -->







    </div>

    <div class=" mt-2">

        <div class="row">

            <div class="col-4 text-center">
                <img class="img-responsive foto_move_login  mb-5" src="images/megafone.gif" width="110px"
                    alt="Constock">
            </div>

            <div class="col-8 text-left">
                <div class="dropdown d-inline"><?php   //d-inline mantem o login e signup na mesma linha ?>
                    <!-- interruptor -->

                    <a style="font-size:27px" href="" class="text-success" id="dropdownMenuButton" data-toggle="dropdown"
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
                <a style="font-size:27px" href="?a=signup" class="text-success"> <i class="fas fa-user-plus"></i> &nbsp Registe-se
                    &nbsp</a>

                <!-- =============================================================================================================== -->

            </div>
        </div>
    </div>
</div>
</div>



<!-- fim 1ª coluna -->
<!-- ///////////////////////////////////////////////////////////////////////////////////// -->































        <!-- ========================================================================================================== -->
        <!-- ========================================================================================================== -->
        <!-- ========================================================================================================== -->



        <?php else:  ?>
        <!-- formulário para adicionar novo utilizador -->  <!-- action recarrega o mesmo ficheiro -->


        <form action="?a=empilhador" method="post">

           
           
        
            


     <div class="row">
         <div class="col-md-12 col-sm-12 col-xs-12 text-center">
             <div class="text-center p-3">
                 <button type="button" class="btn btn-primary btn-size-200 sombra"
                     data-toggle="collapse" data-target="#caixa_permissoes">
                     <i class="fas fa-tachometer-alt h2"></i> &nbsp
                     <i class="fas fa-hand-point-up h2"></i><br> &nbsp <span class="h6">Selecione a Máquina</span></button>
             </div>
             <!-- //--------------------------------------------------------------------------------------------- -->
             <!-- caixa de catedorias -->
             <div class="collapse text-secondary font-weight-bold h5" id="caixa_permissoes">
                 <?php //colapse para caixa de abrir e fechar ?>
                 <div class="card p-3 caixa_permissoes"
                     style="background-color:#ff00ff">
                     <!-- //=================================================================== -->
                     <?php
 
  $maquinas = include('inc/cargos.php');

  
  
      $id = 0;

      foreach ($maquinas as $maquina) {
        if (substr($maquina['maquina'], 0, 2) != 'OU' &&
            substr($maquina['maquina'], 0, 2) != 'Em' &&
            substr($maquina['maquina'], 0, 2) != 'CL' &&
            substr($maquina['maquina'], 0, 2) != 'Te' 
        ) {

          
      
          ?>
           
                                                 


       <div class="checkbox p-2 mt-2" style="background-color:#ffffcc">
           <label for="check_maquina[<?php echo $id ?>]">
               <input type="radio" name="check_maquina"
                   id="check_maquina[<?php echo $id ?>]" 
                   value="<?php echo $maquina['maquina'] .'<br>'. $maquina['pavilhao']  ?>" <?php if ($_SERVER['REQUEST_METHOD'] == 'POST'
                             && $erro && $_POST['check_maquina'] == $maquina['maquina']  .'<br>'. $maquina['pavilhao']) {
                               echo 'checked';
                           } ?>>
               <span class="permissao-titulo">
                   <?php   echo $maquina['maquina']  .'<br>'. $maquina['pavilhao']; ?>
               </span>
           </label>
       </div>
       <?php $id++;
          } //fim de foreach
          } //fim de if
    
      ?>


              </div>
          </div>
      </div>
   </div>
  
  
      
  <!-- //////////////////////////////////////////////////////////////////////////////////////////////// -->

  <hr style="border:solid 1px blueviolet">




            
             <div class="row">
                <div class="col-md-6 col-sm-12 col-xs-12 text-center">
              <div class="input-group mb-2">
                  <div class="input-group-prepend sombra">
                      <?php //  $armazem = ' ';
                          // $armazem_direita = str_pad($armazem, 20, ' ', STR_PAD_RIGHT);?>
                      <label class="input-group-text bg-danger text-white " for="urgente">Urgente
                          <i class="fas fa-hand-point-up ml-2 h3"></i></label>
                  </div>
                  <!-- <span class="text-right mt-2 h4"> <label for="text_armazem"> &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp &nbsp Inserir em armazem </label></span> -->
                  <input type="checkbox" name="urgente" aria-label="First name"
                      class="form-control mt-2 " id="urgente"
                      style="width: 30px;height: 40px; background:aquamarine;color:#9900cc"
                      <?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro && isset($_POST['urgente']) == 'on') echo 'checked'; else echo'' ?>>
              </div>
            </div>
           
             <div class="col-md-6 col-sm-12 col-xs-12 text-center">


                                                
            <!-- Material -->
            <label class="h6 text-success font-weight-bold">NÃO É URGENTE, PARA QUE HORAS?</label>
            <select class="custom-select mb-3 sombra h6 text-info font-weight-bold "
                name="horas"  id="horas">
                <option class="h6 text-info font-weight-bold"
                    value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro ) echo $horas ?>"
                    selected>
                    <?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro ) echo $horas ?>
                </option>
                <option class="h6 text-info font-weight-bold" value="00">00:00</option>
                <option class="h6 text-info font-weight-bold" value="01">01:00</option>
                <option class="h6 text-info font-weight-bold" value="02">02:00</option>
                <option class="h6 text-info font-weight-bold" value="03">03:00</option>
                <option class="h6 text-info font-weight-bold" value="04">04:00</option>
                <option class="h6 text-info font-weight-bold" value="05">05:00</option>
                <option class="h6 text-info font-weight-bold" value="06">06:00</option>
                <option class="h6 text-info font-weight-bold" value="07">07:00</option>
                <option class="h6 text-info font-weight-bold" value="08">08:00</option>
                <option class="h6 text-info font-weight-bold" value="09">09:00</option>
                <option class="h6 text-info font-weight-bold" value="10">10:00</option>
                <option class="h6 text-info font-weight-bold" value="11">11:00</option>
                <option class="h6 text-info font-weight-bold" value="12">12:00</option>
                <option class="h6 text-info font-weight-bold" value="13">13:00</option>
                <option class="h6 text-info font-weight-bold" value="14">14:00</option>
                <option class="h6 text-info font-weight-bold" value="15">15:00</option>
                <option class="h6 text-info font-weight-bold" value="16">16:00</option>
                <option class="h6 text-info font-weight-bold" value="17">17:00</option>
                <option class="h6 text-info font-weight-bold" value="18">18:00</option>
                <option class="h6 text-info font-weight-bold" value="19">19:00</option>
                <option class="h6 text-info font-weight-bold" value="20">20:00</option>
                <option class="h6 text-info font-weight-bold" value="21">21:00</option>
                <option class="h6 text-info font-weight-bold" value="22">22:00</option>
                <option class="h6 text-info font-weight-bold" value="23">23:00</option>
            </select>



            </div>
     </div>
     <!-- //--------------------------------------------------------------------------------------------- -->


     <hr style="border:solid 1px blueviolet">

     <div class="form-group text-center">
      <label class="h3 text-success ">PEDIDO:</label>
      <textarea name="pedido" class="form-control sombra"  rows="3" cols="33" required
          placeholder=""><?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro ) echo $pedido ?></textarea>
  </div>
     <hr style="border:solid 1px blueviolet">


 

 <div class="text-center h5">
               <a href="?a=inicio" class="btn btn-warning btn-size-150 m-3 sombra">
               <i class="fa fa-window-close"></i> &nbsp Cancelar</a>
               <button type="submit" class="btn btn-success btn-size-150 m-3 sombra ">
               <i class="fas fa-fighter-jet h2"></i><span class="h5"> &nbsp Pedir </span></button>
 </div>

    </form>
     
             
           
       </div>        
    </div>

    <div class="row text-center ">

   


<div class="col-md-6 col-sm-12 col-xs-12  mt-3">

<a href="?a=empilhador_listar" class="btn btn-warning btn-size-250   sombra">
<i class="fas fa-eye h1"></i> &nbsp <span class="h5 text-danger">Pedidos isolados</span> </a>
 </div>

 <div class="col-md-6 col-sm-12 col-xs-12  mt-3">

<a href="?a=empilhador_listar_nus" class="btn btn-warning btn-size-250  sombra">
<i class="fas fa-eye h1"></i> &nbsp <span class="h5 text-danger"> Pedidos nus</span> </a>

 </div>
 </div>

        <?php   endif;

// }else{

//     include('inc/sem_permissao.php');
// }

?>
