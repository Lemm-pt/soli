<?php
//==============Dados de um cliente especifio (via id)=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------



$erro = false;
$mensagem = '';



$id = 1;
if(isset($_GET['id'])){
    $id = $_GET['id'];
}

$gestor = new cl_gestorBD();
$dados = null;

if($id != -1){//será concretamente um id válido

    $parametros = [ 
    ':id_ordem'     => $id
              ];

    $dados = $gestor->EXE_QUERY('
                        SELECT * FROM soli_ci
                        WHERE id_ordem = :id_ordem
                      ', $parametros);

    $ordem = $dados[0];//transformar em array unidemensional
    
    if(count($dados) == 0){
        $erro = true;
        $mensagem = '<i class=" far fa-grin-tongue h1"></i> <br> Parâmetros inválidos';
    }         
}

$parametros = [ 
    ':id_colaborador'     => $ordem['id_colaborador']
              ];

    $colaborador = $gestor->EXE_QUERY('
                        SELECT nome FROM soli_colaboradores
                        WHERE id_colaborador = :id_colaborador
                      ', $parametros);
     if(count($colaborador) == 0){
          $erro = true;
         $mensagem = '<i class=" far fa-grin-tongue h1"></i> <br> Parâmetros inválidos';
     }                       

?>


<?php if($erro): ?>
<div class="container h5 alert alert-danger text-center p-2">
    <p><?php echo $mensagem ?></p>
</div>
<?php endif; ?>


<div style="color:blue" class="container">

    <?php // print_r($log); exit(); ?>

    <?php if($id != -1) :  ?>

    <!-- ================================================================================================= -->






    <div class="row mt-2">


        <div class="col-md-3 col-sm-12 col-xs-12" style="text-decoration:none;">
            <a href="?a=cableadoras_ci_listar#tabela" class="text-danger h5  text-left ">
                <i class="fas fa-undo h3"></i> &nbsp Voltar &nbsp &nbsp</a>

            <a href="?a=cableadoras_ci_editar&id=<?php echo $ordem['id_ordem'] ?>" class="text-warning h5  text-right ">
                <i class="fas fa-pencil-alt "></i> Editar
            </a>

        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h4 class="p-1 m-2 text-center"><?php echo $ordem['produto_ci']  ?></h4>
        </div>
        <div class="col-md-3 col-sm-12 col-xs-12">
            <h5 class="p-1 m-2 text-center"> Inserido por
                <?php if(isset($colaborador[0]['nome'])){ echo $colaborador[0]['nome']; }else{ echo '' ;}?></h5>
        </div>
        <div class="col-md-3 col-sm-12 col-xs-12">

            <h5 class="p-1 m-2 text-center"> Em: <?php
           
            echo $ordem['efectuado_em'];   ?></h5>
        </div>

        <hr class="container" style="border:solid 2px orange">
    </div> <!-- fim row-->


  
    <!-- ================================================================================================= -->

    <div class="row">
        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Bobine Alimentação<br>
                <i style="color:green"><strong><?php echo $ordem['bobine_alimentacao_ci']  ?></strong></i>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Velocidade média<br>
                <i style="color:green"><strong><?php echo $ordem['velocidade_ci']  ?> metros minuto</strong></i>
            </h6>
        </div>


        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Máquina<br>
                <i style="color:green"><strong><?php echo $ordem['maquina_ci']  ?></strong></i>
            </h6>
        </div>



        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Tempo estimado total<br>
                <i style="color:green"><strong><?php 
           $horas = $ordem['tempo_minutos_ci'] / 60;
           $minutos = $ordem['tempo_minutos_ci'] % 60;
           echo intval($horas) .' horas e ' . $minutos . ' minutos';

             //echo number_format($horas, 1, ',', ' ') .' horas'; ?>
                    </strong></i>

            </h6>
        </div>


        <hr class="container" style="border:solid 2px orange">
    </div> <!-- fim row-->
 
    <!-- ================================================================================================= -->


    <!-- ================================================================================================= -->

    <div class="row">

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Bobine Recolha<br>
            <i style="color:green"><strong><?php echo $ordem['bobine_recolha_ci']  ?></strong></i>
                  

            </h6>
        </div>








        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Metros pedidos <br>
                <i style="color:green"><strong><?php echo $ordem['metros_pedidos_ci']  ?></strong></i>
            </h6>
        </div>


        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Destino<br>
                <i style="color:green"><strong><?php echo $ordem['destino_ci']  ?></strong></i>
            </h6>
        </div>


<?php
  $horas = $ordem['tempo_carga_ci'] / 60;
  $minutos = $ordem['tempo_carga_ci'] % 60;
  


?>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Tempo estimado para carga<br>
                <i style="color:green"><strong><?php echo intval($horas) .' horas e ' . $minutos . ' minutos';  ?></strong></i>
            </h6>
        </div>

        


        <hr class="container" style="border:solid 2px orange">

    </div> <!-- fim row-->
  


    <!-- ================================================================================================= -->



    <!-- ================================================================================================= -->

    <div class="row">

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Diâmetro de cabo cabo<br>
                <i style="color:green"><strong><?php 
              echo $ordem['diametro_ci']; ?>
                    </strong></i>

            </h6>
        </div>



        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Passo do Bobinador <br>
                <i style="color:green"><strong><?php echo $ordem['passo_bobinador_ci']  ?></strong></i>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Fieira<br>
                <i style="color:green"><strong><?php echo $ordem['fieira_ci']  ?></strong></i>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Tensão <br>
                <i style="color:green"><strong><?php echo $ordem['tensao_fios_ci']  ?></strong></i>
            </h6>
        </div>



        <hr class="container" style="border:solid 2px orange">

    </div> <!-- fim row-->
   


    <!-- ================================================================================================= -->
    <!-- ===================================  camada fios ========================================================== -->


    <?php if($ordem['material_fios_ci'] != 0
           ||$ordem['fios_camada_ci'] != 0 
           ||$ordem['paso_min_camada_ci'] != 0 
           ||$ordem['paso_max_camada_ci'] != 0 
           ||$ordem['diametro_fios_ci'] != 0 
           ||$ordem['sentido_fios_ci'] != 0 
           ){  ?>

    <h4 class="mt-4 text-center text-info mt-3">FIOS </h4> <br>

    <div class="row border border-warning">

        <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Número de fios: &nbsp
                <span style="color:green "><strong><?php echo $ordem['fios_camada_ci']  ?></strong></span>
            </h6>

        </div>

        <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Diâmetro de fio: &nbsp
                <span style="color:green "><strong><?php echo $ordem['diametro_fios_ci']  ?></strong></span>
            </h6>

        </div>
  </div>


        <div class="row border border-warning">

            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Material: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['material_fios_ci']  ?></strong></span>
                </h6>
            </div>





            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Passo mínimo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['paso_min_camada_ci']  ?></strong></span>
                </h6>

            </div>


            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Passo máximo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['paso_max_camada_ci']  ?></strong></span>
                </h6>
            </div>




            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Sentido: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['sentido_fios_ci']  ?></strong></span>
                </h6>

            </div>

        

        </div>



    

        <?php } ?>
        <!-- ================================================================================================= -->
        <!-- ================================================================================================= -->


        <!-- ================================================================================================= -->
        <!-- ===================================  fita sobre ========================================================== -->

        <?php if($ordem['sentido_fita_sobre_ci'] != 0
           ||$ordem['material_fita_sobre_ci'] != 0 
           ||$ordem['paso_min_fita_sobre_ci'] != 0 
           ||$ordem['paso_max_fita_sobre_ci'] != 0 
          
           ){  ?>

        <h4 class="mt-4 text-center text-info">Fita sobre </h4> <br>

        <div class="row border border-warning">

            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Material: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['material_fita_sobre_ci']  ?></strong></span>
                </h6>

            </div>

            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Passo mínimo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['paso_min_fita_sobre_ci']  ?></strong></span>
                </h6>

            </div>


            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Passo máximo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['paso_max_fita_sobre_ci']  ?></strong></span>
                </h6>
            </div>

      


            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Sentido: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['sentido_fita_sobre_ci']  ?></strong></span>
                </h6>

            </div>

      
       
        </div>

      

        <?php } ?>
        <!-- ================================================================================================= -->
        <!-- ================================================================================================= -->

          <!-- ================================================================================================= -->
        <!-- ===================================  fita sub ========================================================== -->

        <?php if($ordem['material_fita_sub_ci'] != 0
           ||$ordem['paso_min_fita_sub_ci'] != 0 
           ||$ordem['paso_max_fita_sub_ci'] != 0 
           ||$ordem['sentido_fita_sub_ci'] != 0 
          
           ){  ?>

        <h4 class="mt-4 text-center text-info">Fita sub </h4> <br>

        <div class="row border border-warning">

            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Material: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['material_fita_sub_ci']  ?></strong></span>
                </h6>

            </div>

            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Passo mínimo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['paso_min_fita_sub_ci']  ?></strong></span>
                </h6>

            </div>


            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Passo máximo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['paso_max_fita_sub_ci']  ?></strong></span>
                </h6>
            </div>

      


            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Sentido: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['sentido_fita_sub_ci']  ?></strong></span>
                </h6>

            </div>

      
         
        </div>

      

        <?php } ?>
       

            <!-- ================================================================================================= -->
        <!-- ===================================  fita outra 1 ========================================================== -->

        <?php if($ordem['material_fita_outra_1'] != 0
           ||$ordem['paso_min_fita_outra_1_ci'] != 0 
           ||$ordem['paso_max_fita_outra_1_ci'] != 0 
           ||$ordem['sentido_fita_outra_1_ci'] != 0 
          
           ){  ?>

        <h4 class="mt-4 text-center text-info">Fita outra 1 </h4> <br>

        <div class="row border border-warning">

            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Material: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['material_fita_outra_1']  ?></strong></span>
                </h6>

            </div>

            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Passo mínimo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['paso_min_fita_outra_1_ci']  ?></strong></span>
                </h6>

            </div>


            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Passo máximo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['paso_max_fita_outra_1_ci']  ?></strong></span>
                </h6>
            </div>

      


            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Sentido: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['sentido_fita_outra_1_ci']  ?></strong></span>
                </h6>

            </div>

       

        </div>

      

        <?php } ?>
       

            <!-- ================================================================================================= -->
        <!-- ===================================  fita outra 2 ========================================================== -->

        <?php if($ordem['material_fita_outra_2'] != 0
           ||$ordem['paso_min_fita_outra_2_ci'] != 0 
           ||$ordem['paso_max_fita_outra_2_ci'] != 0 
           ||$ordem['sentido_fita_outra_2_ci'] != 0 
          
           ){  ?>

        <h4 class="mt-4 text-center text-info">Fita outra 2 </h4> <br>

        <div class="row border border-warning">

            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Material: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['material_fita_outra_2']  ?></strong></span>
                </h6>

            </div>

            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Passo mínimo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['paso_min_fita_outra_2_ci']  ?></strong></span>
                </h6>

            </div>


            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Passo máximo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['paso_max_fita_outra_2_ci']  ?></strong></span>
                </h6>
            </div>

      


            <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Sentido: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['sentido_fita_outra_2_ci']  ?></strong></span>
                </h6>

            </div>

        

        </div>

    

        <?php } ?>
        <!-- ================================================================================================= -->
        <!-- ================================================================================================= -->

     

     

        <div class="row mt-5">
       


            <div class="col-md-12 col-sm-12 col-xs-12">
                <h6 class=" text-center">Atualizado em: <br>
                    <i style="color:green"><strong><?php
                     
                      echo $ordem['atualizado_em']; 
                     ?></strong></i>
                </h6>
            </div>
            <hr class="container" style="border:solid 2px orange">
        </div> <!-- fim row-->


        <!-- ================================================================================================= -->
        <!-- ================================================================================================= -->
      








    </div>

    <!-- ================================================================================================= -->
    <?php if($ordem['outros_parametros_ci'] != '') {  ?>
    <h5 class="mt-4 text-center text-primary">Outros Parâmetros </h5>
    <div class="h6 text-center mb-5">
        <i style="color:white"><strong><pre class=" text-white"> <?php echo $ordem['outros_parametros_ci']  ?></pre></strong></i>
    </div>
    <?php }  ?>

    <!-- ================================================================================================= -->

    <!-- ================================================================================================= -->
    <?php if($ordem['observacoes_ci'] != '') {  ?>
    <h5 class="mt-4 text-center text-primary">Observações </h5>
    <div class="h6 text-center mb-5">
        <i style="color:white"><strong><pre class=" text-white"> <?php echo $ordem['observacoes_ci']  ?></pre></strong></i>
    </div>
    <?php }  ?>

    <!-- ================================================================================================= -->




    <?php else :   ?>
    <!-- erro -->
    <div class="alert alert-danger text-center">
        <p class="p-1"><i class="fas fa-exclamation-triangle"></i> Ainda não existe produtos</p>
    </div>
    <div class="text-center p-1 mb-2">
        <a href="?a=inicio" class="btn btn-primary sombra">Voltar</a>
    </div>

    <?php endif;   ?>

    <hr style="border:solid 4px orange">

</div>