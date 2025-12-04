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
                        SELECT * FROM soli_le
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
            <a href="?a=isolados_listar#tabela" class="text-danger h5  text-left ">
                <i class="fas fa-undo h3"></i> &nbsp Voltar &nbsp &nbsp</a>

            <a href="?a=isolados_editar&id=<?php echo $ordem['id_ordem'] ?>" class="text-warning h5  text-right ">
                <i class="fas fa-pencil-alt "></i> Editar
            </a>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h4 class="p-1 m-2 text-center"><?php echo $ordem['produto_le']  ?></h4>
        </div>
        <div class="col-md-3 col-sm-12 col-xs-12">
            <h5 class="p-1 m-2 text-center"> Inserido por
                <?php if(isset($colaborador[0]['nome'])){ echo $colaborador[0]['nome']; }else{ echo '' ;}?></h5>
        </div>
        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class="p-1 m-2 text-center"> Em: <?php 
             echo $ordem['efectuado_em']; 
              ?></h6>
        </div>

        <hr class="container" style="border:solid 2px orange">
    </div> <!-- fim row-->

    <!-- ================================================================================================= -->

    <div class="row">
        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Bobine Alimentação<br>
                <i style="color:green"><strong><?php echo $ordem['bobine_alimentacao_le']  ?></strong></i>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Velocidade média<br>
                <i style="color:green"><strong><?php echo $ordem['velocidade_le']  ?> metros minuto</strong></i>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Máquina<br>
                <i style="color:green"><strong><?php echo $ordem['maquina_le']  ?></strong></i>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Tempo estimado total<br>
                <i style="color:green"><strong><?php 
           $horas = $ordem['tempo_minutos_le'] / 60;
           $minutos = $ordem['tempo_minutos_le'] % 60;
           echo intval($horas) .' horas e ' . $minutos . ' minutos';
             ?></strong></i>
            </h6>
        </div>

        <hr class="container" style="border:solid 2px orange">
    </div> <!-- fim row-->
 
    <!-- ================================================================================================= -->

    <div class="row">
        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Bobine Recolha<br>
            <i style="color:green"><strong><?php echo $ordem['bobine_recolha_le']  ?></strong></i>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Metros pedidos <br>
                <i style="color:green"><strong><?php echo $ordem['metros_pedidos_le']  ?></strong></i>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Destino<br>
                <i style="color:green"><strong><?php echo $ordem['destino_le']  ?></strong></i>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12">
            <h6 class=" text-center">Tempo estimado para carga<br>
                <i style="color:green"><strong><?php echo $ordem['tempo_carga_le']  ?> minutos</strong></i>
            </h6>
        </div>

        <hr class="container" style="border:solid 2px orange">
    </div> <!-- fim row-->

    <!-- ================================================================================================= -->

    <div class="row">
    <?php if($ordem['arrastador_entrada'] != ''){  ?>
        <div class="col-md-6 col-sm-12 col-xs-12">
            <h6 class=" text-center">Arrastador de entrada<br>
                <i style="color:green"><strong><?php echo $ordem['arrastador_entrada']  ?></strong></i>
            </h6>
        </div>
    <?php  }?>
     
    <?php if($ordem['arrastador_saida'] != ''){  ?>     
        <div class="col-md-6 col-sm-12 col-xs-12">
            <h6 class=" text-center">Arrastador de saída <br>
                <i style="color:green"><strong><?php echo $ordem['arrastador_saida']  ?></strong></i>
            </h6>
        </div>
    <?php  }?>

        <hr class="container" style="border:solid 5px orange">
    </div> <!-- fim row-->

    <!-- ================================================================================================= -->
    <!-- ===================================  NOVOS DIÂMETROS ========================================================== -->

    <?php if($ordem['bainha_com_fita'] != 0
           || $ordem['bainha_sem_fita'] != 0
           || $ordem['diametro_original'] != 0
           || $ordem['diametro_nominal'] != 0
           || $ordem['diametro_total'] != 0
           || $ordem['diametro_isolamento'] != 0 
           || $ordem['diametro_cone'] != 0 
           || $ordem['diametro_fieira_a'] != 0 
           || $ordem['diametro_fieira_b'] != 0  
           || $ordem['diametro_fieira_c'] != 0  
           ){  ?>

    <h4 class="mt-4 text-center text-info mt-3">  <i class="fas fa-unlink h1 text-warning"></i> <br>  Diâmetros </h4>

    <div class="row border border-warning">

        <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Bainha C/Fita<br>
                <span style="color:green "><strong><?php echo $ordem['bainha_com_fita']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Bainha S/Fita<br>
                <span style="color:green "><strong><?php echo $ordem['bainha_sem_fita']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Original<br>
                <span style="color:green "><strong><?php echo $ordem['diametro_original']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Nominal<br>
                <span style="color:green "><strong><?php echo $ordem['diametro_nominal']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Total<br>
                <span style="color:green "><strong><?php echo $ordem['diametro_total']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Isolamento<br>
                <span style="color:green "><strong><?php echo $ordem['diametro_isolamento']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Cone<br>
                <span style="color:green "><strong><?php echo $ordem['diametro_cone']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Fieira A<br>
                <span style="color:green "><strong><?php echo $ordem['diametro_fieira_a']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Fieira B<br>
                <span style="color:green "><strong><?php echo $ordem['diametro_fieira_b']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Fieira C<br>
                <span style="color:green "><strong><?php echo $ordem['diametro_fieira_c']  ?></strong></span>
            </h6>
        </div>

        <hr class="container" style="border:solid 2px orange">
    </div>
    <?php } ?>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->

    <!-- ================================================================================================= -->
    <!-- ===================================  extrusora principal ========================================================== -->

    <?php if($ordem['ext_principal_material'] != ''
           ||$ordem['temperatura_adaptador'] != 0 
           ||$ordem['temperatura_fuso'] != 0 
           ||$ordem['temperatura_zona_2'] != 0 
           ||$ordem['temperatura_zona_1'] != 0 
           ||$ordem['temperatura_zona_3'] != 0 
           ||$ordem['temperatura_zona_4'] != 0 
           ||$ordem['temperatura_zona_5'] != 0 
           ||$ordem['temperatura_grampo_principal'] != 0 
           ||$ordem['temperatura_colar_principal'] != 0 
           ||$ordem['temperatura_cabeca_principal'] != 0 
           ||$ordem['temperatura_matriz_principal'] != 0 
           ){  ?>

<div style="border: 4px solid #66ffff; padding: 13px">
        <h3 class="mt-4 text-center text-info">Extrusora principal </h3> <br>

        <h4 class="mt-3 text-center text-info">Material<br>
            <span style="color:green "><strong><?php echo $ordem['ext_principal_material']  ?></strong></span> </h4> <br>

        <h4 class="mt-2 text-center text-info"> <i class="fas fa-temperature-high h1 text-warning"></i><br> Temperaturas </h4> <br>

      <div class="row border border-warning">
            <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Adaptador: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['temperatura_adaptador']  ?></strong></span>
                </h6>
            </div>

            <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Fuso: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['temperatura_fuso']  ?></strong></span>
                </h6>
            </div>

            <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
                <h6 class=" text-center p-1 h6">Grampo: &nbsp
                    <span style="color:green "><strong><?php echo $ordem['temperatura_grampo_principal']  ?></strong></span>
                </h6>
            </div>
   </div>

 <div class="row border border-warning">
    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Colar: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_colar_principal']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Cabeça: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_cabeca_principal']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Matriz: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_matriz_principal']  ?></strong></span>
        </h6>
    </div>
</div>

<div class="row border border-warning">
    <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 1: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_1']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 2: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_2']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 3: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_3']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 4: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_4']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 5: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_5']  ?></strong></span>
        </h6>
    </div>
</div>
</div>
<?php } ?>
<!-- ================================================================================================= -->
<!-- ===============================   fim extrusora principal========================================================== -->

<!-- ================================================================================================= -->
<!-- ===================================  extrusora auxiliar 1 ========================================================== -->

<?php if($ordem['ext_auxiliar_1_material'] != ''
       ||$ordem['temperatura_adaptador_aux_1'] != 0 
       ||$ordem['temperatura_zona_1_aux_1'] != 0 
       ||$ordem['temperatura_zona_2_aux_1'] != 0 
       ||$ordem['temperatura_zona_3_aux_1'] != 0 
       ||$ordem['temperatura_zona_4_aux_1'] != 0 
       ||$ordem['temperatura_zona_5_aux_1'] != 0 
       ||$ordem['temperatura_colar_aux_1'] != 0 
       ||$ordem['temperatura_grampo_aux_1'] != 0 
       ||$ordem['temperatura_cabeca_aux_1'] != 0 
       ||$ordem['temperatura_matriz_aux_1'] != 0 
       ||$ordem['temperatura_fuso_aux_1'] != 0 
       ){  ?>

<div style="border: 4px solid #66ffff; padding: 13px">
    <h3 class="mt-2 text-center text-info">Extrusora Auxiliar 1 </h3> <br>

    <h4 class="mt-4 text-center text-info">Material<br> 
        <span style="color:green "><strong><?php echo $ordem['ext_auxiliar_1_material']  ?></strong></span> </h4> <br>

    <h4 class="mt-2 text-center text-info"> <i class="fas fa-temperature-high h1 text-warning"></i><br> Temperaturas </h4> <br>

  <div class="row border border-warning">
        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Adaptador: &nbsp
                <span style="color:green "><strong><?php echo $ordem['temperatura_adaptador_aux_1']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Fuso: &nbsp
                <span style="color:green "><strong><?php echo $ordem['temperatura_fuso_aux_1']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Grampo: &nbsp
                <span style="color:green "><strong><?php echo $ordem['temperatura_grampo_aux_1']  ?></strong></span>
            </h6>
        </div>
   </div>

 <div class="row border border-warning">
    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Colar: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_colar_aux_1']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Cabeça: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_cabeca_aux_1']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Matriz: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_matriz_aux_1']  ?></strong></span>
        </h6>
    </div>
</div>

<div class="row border border-warning">
    <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 1: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_1_aux_1']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 2: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_2_aux_1']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 3: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_3_aux_1']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 4: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_4_aux_1']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 5: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_5_aux_1']  ?></strong></span>
        </h6>
    </div>
</div>
</div>     
<?php } ?>
<!-- ================================================================================================= -->
<!-- ===============================   fim extrusora auxiliar 1 ========================================================== -->

<!-- ================================================================================================= -->
<!-- ===================================  extrusora auxiliar 2 ========================================================== -->

<?php if($ordem['material_aux_2'] != ''
       ||$ordem['temperatura_adaptador_aux_2'] != 0 
       ||$ordem['temperatura_fuso_aux_2'] != 0 
       ||$ordem['temperatura_zona_1_aux_2'] != 0 
       ||$ordem['temperatura_zona_2_aux_2'] != 0 
       ||$ordem['temperatura_zona_3_aux_2'] != 0 
       ||$ordem['temperatura_zona_4_aux_2'] != 0 
       ||$ordem['temperatura_zona_5_aux_2'] != 0 
       ||$ordem['temperatura_grampo_aux_2'] != 0 
       ||$ordem['temperatura_colar_aux_2'] != 0 
       ||$ordem['temperatura_cabeca_aux_2'] != 0 
       ||$ordem['temperatura_matriz_aux_2'] != 0 
       ){  ?>

<div style="border: 4px solid #66ffff; padding: 13px">
    <h3 class="mt-2 text-center text-info">Extrusora Auxiliar 2 </h3> <br>

    <h4 class="mt-2 text-center text-info">Material<br>
        <span style="color:green "><strong><?php echo $ordem['material_aux_2']  ?></strong></span> </h4> <br>

    <h4 class="mt-4 text-center text-info"> <i class="fas fa-temperature-high h1 text-warning"></i><br> Temperaturas </h4> <br>

  <div class="row border border-warning">
        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Adaptador: &nbsp
                <span style="color:green "><strong><?php echo $ordem['temperatura_adaptador_aux_2']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Fuso: &nbsp
                <span style="color:green "><strong><?php echo $ordem['temperatura_fuso_aux_2']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Grampo: &nbsp
                <span style="color:green "><strong><?php echo $ordem['temperatura_grampo_aux_2']  ?></strong></span>
            </h6>
        </div>
   </div>

 <div class="row border border-warning">
    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Colar: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_colar_aux_2']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Cabeça: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_cabeca_aux_2']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Matriz: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_matriz_aux_2']  ?></strong></span>
        </h6>
    </div>
</div>

<div class="row border border-warning">
    <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 1: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_1_aux_2']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 2: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_2_aux_2']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 3: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_3_aux_2']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 4: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_4_aux_2']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 5: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_5_aux_2']  ?></strong></span>
        </h6>
    </div>
</div>
</div>
<?php } ?>
<!-- ================================================================================================= -->
<!-- ===============================   fim extrusora auxiliar 2 ========================================================== -->

<!-- ================================================================================================= -->
<!-- ===================================  NOVA EXTRUSORA COLA MALLIFER ========================================================== -->

<?php if($ordem['ext_auxiliar_3_material'] != ''
       ||$ordem['temperatura_adaptador_aux_3'] != 0 
       ||$ordem['temperatura_fuso_aux_3'] != 0 
       ||$ordem['temperatura_zona_1_aux_3'] != 0 
       ||$ordem['temperatura_zona_2_aux_3'] != 0 
       ||$ordem['temperatura_zona_3_aux_3'] != 0 
       ||$ordem['temperatura_zona_4_aux_3'] != 0 
       ||$ordem['temperatura_zona_5_aux_3'] != 0 
       ||$ordem['temperatura_grampo_aux_3'] != 0 
       ||$ordem['temperatura_colar_aux_3'] != 0 
       ||$ordem['temperatura_cabeca_aux_3'] != 0 
       ||$ordem['temperatura_matriz_aux_3'] != 0 
       ){  ?>

<div style="border: 4px solid #66ffff; padding: 13px">
    <h3 class="mt-2 text-center text-info">Extrusora Cola Mallifer </h3> <br>

    <h4 class="mt-2 text-center text-info">Material<br>
        <span style="color:green "><strong><?php echo $ordem['ext_auxiliar_3_material']  ?></strong></span> </h4> <br>

    <h4 class="mt-4 text-center text-info"> <i class="fas fa-temperature-high h1 text-warning"></i><br> Temperaturas </h4> <br>

  <div class="row border border-warning">
        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Adaptador: &nbsp
                <span style="color:green "><strong><?php echo $ordem['temperatura_adaptador_aux_3']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Fuso: &nbsp
                <span style="color:green "><strong><?php echo $ordem['temperatura_fuso_aux_3']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Grampo: &nbsp
                <span style="color:green "><strong><?php echo $ordem['temperatura_grampo_aux_3']  ?></strong></span>
            </h6>
        </div>
   </div>

 <div class="row border border-warning">
    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Colar: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_colar_aux_3']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Cabeça: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_cabeca_aux_3']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Matriz: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_matriz_aux_3']  ?></strong></span>
        </h6>
    </div>
</div>

<div class="row border border-warning">
    <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 1: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_1_aux_3']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 2: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_2_aux_3']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 3: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_3_aux_3']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 4: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_4_aux_3']  ?></strong></span>
        </h6>
    </div>

    <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
        <h6 class=" text-center p-1 h6">Zona 5: &nbsp
            <span style="color:green "><strong><?php echo $ordem['temperatura_zona_5_aux_3']  ?></strong></span>
        </h6>
    </div>
</div>
</div>
<?php } ?>
<!-- ================================================================================================= -->
<!-- ===============================   fim extrusora cola mallifer ========================================================== -->

<!-- ================================================================================================= -->
<!-- ===================================  Tensão ========================================================== -->

<?php if($ordem['tensao_acumulador'] != 0
       ||$ordem['tensao_arrastador_entrada'] != 0 
       ||$ordem['tensao_arrastador_saida'] != 0 
       ||$ordem['tensao_arrastador_outro'] != 0 
       ){  ?>

    <h4 class="mt-4 text-center text-info">  <i class="fas fa-bezier-curve h1 text-warning"></i><br> Tensão </h4> 

  <div class="row border border-warning">
        <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Acumulador: &nbsp
                <span style="color:green "><strong><?php echo $ordem['tensao_acumulador']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Arrastador entrada: &nbsp
                <span style="color:green "><strong><?php echo $ordem['tensao_arrastador_entrada']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Arrastador saída: &nbsp
                <span style="color:green "><strong><?php echo $ordem['tensao_arrastador_saida']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-3 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Arrastador outro: &nbsp
                <span style="color:green "><strong><?php echo $ordem['tensao_arrastador_outro']  ?></strong></span>
            </h6>
        </div>

        <hr class="container" style="border:solid 2px orange">
   </div>
<?php } ?>
<!-- ================================================================================================= -->
<!-- ===============================   fim tensão ========================================================== -->

<!-- ================================================================================================= -->
<!-- ===================================  bobinador 1 ========================================================== -->

<?php if($ordem['bobinador_1_caixa'] != 0
       ||$ordem['passo_bobinador_1'] != 0 
       ||$ordem['tensao_bobinador_1'] != 0 
       ){  ?>

    <h2 class="mt-4 text-center text-info">  Bobinador 1 </h2> 

  <div class="row border border-warning">
        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Caixa: &nbsp
                <span style="color:green "><strong><?php echo $ordem['bobinador_1_caixa']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Passo: &nbsp
                <span style="color:green "><strong><?php echo $ordem['passo_bobinador_1']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Tensão: &nbsp
                <span style="color:green "><strong><?php echo $ordem['tensao_bobinador_1']  ?></strong></span>
            </h6>
        </div>
   </div>
<?php } ?>
<!-- ================================================================================================= -->
<!-- ===============================   fim bobinador 1 ========================================================== -->

<!-- ================================================================================================= -->
<!-- ===================================  bobinador 2 ========================================================== -->

<?php if($ordem['bobinador_2_caixa'] != 0
       ||$ordem['passo_bobinador_2'] != 0 
       ||$ordem['tensao_bobinador_2'] != 0 
       ){  ?>

    <h2 class="mt-4 text-center text-info">  Bobinador 2 </h2> 

  <div class="row border border-warning">
        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Caixa: &nbsp
                <span style="color:green "><strong><?php echo $ordem['bobinador_2_caixa']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Passo: &nbsp
                <span style="color:green "><strong><?php echo $ordem['passo_bobinador_2']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Tensão: &nbsp
                <span style="color:green "><strong><?php echo $ordem['tensao_bobinador_2']  ?></strong></span>
            </h6>
        </div>
   </div>
<?php } ?>
<!-- ================================================================================================= -->
<!-- ===============================   fim bobinador 2 ========================================================== -->

<!-- ================================================================================================= -->
<!-- ===================================  bobinador 3 ========================================================== -->

<?php if($ordem['bobinador_3_caixa'] != 0
       ||$ordem['passo_bobinador_3'] != 0 
       ||$ordem['tensao_bobinador_3'] != 0 
       ){  ?>

    <h2 class="mt-4 text-center text-info">  Bobinador 3 </h2> 

  <div class="row border border-warning">
        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Caixa: &nbsp
                <span style="color:green "><strong><?php echo $ordem['bobinador_3_caixa']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Passo: &nbsp
                <span style="color:green "><strong><?php echo $ordem['passo_bobinador_3']  ?></strong></span>
            </h6>
        </div>

        <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
            <h6 class=" text-center p-1 h6">Tensão: &nbsp
                <span style="color:green "><strong><?php echo $ordem['tensao_bobinador_3']  ?></strong></span>
            </h6>
        </div>
   </div>
<?php } ?>
<!-- ================================================================================================= -->
<!-- ===============================   fim bobinador 3 ========================================================== -->

    <div class="row mt-5">
        <hr class="container" style="border:solid 1px orange">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <h6 class=" text-center">Atualizado em: <br>
                <i style="color:green"><strong><?php echo $ordem['atualizado_em']; ?></strong></i>
            </h6>
        </div>
    </div> <!-- fim row-->

    <!-- ================================================================================================= -->
    <?php if($ordem['outros_parametros_le'] != '') {  ?>
    <h5 class="mt-4 text-center text-primary">Outros Parâmetros </h5>
    <div class="h6 text-center mb-5">
        <i style="color:white"><strong><pre class=" text-white"> <?php echo $ordem['outros_parametros_le']  ?></pre></strong></i>
    </div>
    <?php }  ?>

    <!-- ================================================================================================= -->
    <?php if($ordem['observacoes_le'] != '') {  ?>
    <h5 class="mt-4 text-center text-primary">Observações </h5>
    <div class="h6 text-center mb-5">
        <i style="color:white"><strong><pre class=" text-white"> <?php echo $ordem['observacoes_le']  ?></pre></strong></i>
    </div>
    <?php }  ?>

    <?php else :   ?>
    <!-- erro -->
    <div class="alert alert-danger text-center">
        <p class="p-1"><i class="fas fa-exclamation-triangle"></i> Ainda não existe produtos</p>
    </div>
    <div class="text-center p-1 mb-2">
        <a href="?a=inicio" class="btn btn-primary sombra">Voltar</a>
    </div>
    <?php endif;   ?>
</div>