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
                        SELECT * FROM soli_cn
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
       <a href="?a=cableadoras_listar#tabela" class="text-danger h5  text-left " >
                <i class="fas fa-undo h3"></i> &nbsp Voltar &nbsp &nbsp</a> 
                
                <a href="?a=cableadoras_editar&id=<?php echo $ordem['id_ordem'] ?>" class="text-warning h5  text-right ">
                        <i class="fas fa-pencil-alt "></i>  Editar
                    </a>

 </div>

    <div class="col-md-3 col-sm-12 col-xs-12">
         <h4 class="p-1 m-2 text-center"><?php echo $ordem['produto_cn']; ?>
           <?php if($ordem['bloqueado'] == 'on'){
               echo ' Bloqueado';
           }
         ?></h4>
    </div>
    <div class="col-md-3 col-sm-12 col-xs-12">
         <h5 class="p-1 m-2 text-center"> Inserido por <?php if(isset($colaborador[0]['nome'])){ echo $colaborador[0]['nome']; }else{ echo '' ;}?></h5>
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
         <h6 class=" text-center">Diâmetro<br>

         <?php if($ordem['diametro_cn'] != 0 && $ordem['diametro_largura'] == 0): ?>
              <i style="color:green"><strong><?php echo $ordem['diametro_cn']  ?></strong></i>
         <?php endif; ?>

         <?php if($ordem['diametro_largura'] != 0 || $ordem['diametro_altura'] != 0 && $ordem['diametro_cn'] == 0): ?>
              <i style="color:green"><strong><span class="text-primary"> LARG: &nbsp </span> <?php echo $ordem['diametro_largura']  ?> &nbsp &nbsp
                                             <span class="text-primary"> ALT:  &nbsp </span> <?php echo $ordem['diametro_altura']  ?> 
                                    </strong></i>
         <?php endif; ?>
        
         </h6>
    </div>

    <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Velocidade<br>
            <i style="color:green"><strong><?php echo $ordem['velocidade_cn']  ?> metros minuto</strong></i>
         </h6>
    </div>


   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Máquina<br>
            <i style="color:green"><strong><?php echo $ordem['maquina_cn']  ?></strong></i>
         </h6>
   </div> 
   
 

   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Tempo estimado<br>
            <i style="color:green"><strong><?php 
           $horas = $ordem['tempo_minutos_cn'] / 60;
           $minutos = $ordem['tempo_minutos_cn'] % 60;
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
         <h6 class=" text-center">Material<br>
            <i style="color:green"><strong><?php 
              echo $ordem['material_cn'];  if($ordem['duro_cn'] == 'on') echo ' Duro'?>
          </strong></i>
         
         </h6>
   </div> 


  

   



   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Metros pedidos <br>
            <i style="color:green"><strong><?php echo $ordem['metros_pedidos_cn']  ?></strong></i>
         </h6>
   </div>  


   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Destino<br>
            <i style="color:green"><strong><?php echo $ordem['destino_cn']  ?></strong></i>
         </h6>
   </div> 


   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Tempo estimado para carga<br>
            <i style="color:green"><strong><?php 
              $horas = $ordem['tempo_carga'] / 60;
              $minutos = $ordem['tempo_carga'] % 60;
              echo intval($horas) .' horas e ' . $minutos . ' minutos';
            
           ?></strong></i>
         </h6>
   </div>  
 
   

   <hr class="container" style="border:solid 2px orange">  
 </div> <!-- fim row--> 
 


        <!-- ================================================================================================= -->


          <!-- ================================================================================================= -->

          <div class="row">

<div class="col-md-5 col-sm-12 col-xs-12">
         <h6 class=" text-center">Massa Linear Máximo<br>
            <i style="color:green"><strong><?php 
              echo $ordem['massa_linear_max']; ?>
          </strong></i>
         
         </h6>
   </div> 



   <div class="col-md-4 col-sm-12 col-xs-12">
         <h6 class=" text-center">Massa Linear mínimo <br>
            <i style="color:green"><strong><?php echo $ordem['massa_linear_min']  ?></strong></i>
         </h6>
   </div>  



   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Tempo de muda de recolha<br>
            <i style="color:green"><strong><?php echo $ordem['tempo_recolha']  ?> &nbsp minutos</strong></i>
         </h6>
   </div>  
 
   <hr class="container" style="border:solid 2px orange">

      
 </div> <!-- fim row--> 






            <!-- ================================================================================================= -->

<div class="row">

<div class="col-md-2 col-sm-12 col-xs-12">
         <h6 class=" text-center">Bobine Recolha<br>
            <i style="color:green"><strong><?php 
              echo $ordem['bobine_recolha_cn']; ?>
          </strong></i>
         
         </h6>
   </div> 



   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Passo do Bobinador <br>
            <i style="color:green"><strong><?php echo $ordem['passo_bobinador']  ?></strong></i>
         </h6>
   </div>  


   <div class="col-md-2 col-sm-12 col-xs-12">
         <h6 class=" text-center">Caixa velocidades<br>
            <i style="color:green"><strong><?php echo $ordem['cabeca']  ?></strong></i>
         </h6>
   </div> 


   <div class="col-md-2 col-sm-12 col-xs-12">
         <h6 class=" text-center">Lubrificação<br>
            <i style="color:green"><strong><?php echo $ordem['lubrificacao']  ?></strong></i>
         </h6>
   </div>  

   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Diâmetro de fio<br>
            <i style="color:green"><strong><?php echo $ordem['diametro_fio_cn']  ?></strong></i>
         </h6>
   </div>  
 
   <hr class="container" style="border:solid 2px orange">

      
 </div> <!-- fim row--> 
 


        <!-- ================================================================================================= -->
    <!-- ===================================  camada 1 ========================================================== -->

    <?php if($ordem['fios_camada_1'] != 0
           ||$ordem['tensao_camada_1'] != 0 
           ||$ordem['sentido_camada_1'] != 0 
           ||$ordem['paso_min_camada_1'] != 0 
           ||$ordem['paso_max_camada_1'] != 0 
           ||$ordem['diametro_min_camada_1'] != 0 
           ||$ordem['diametro_max_camada_1'] != 0 
           ||$ordem['fieira_formato_camada_1'] != 0 
           ||$ordem['fieira_compacto_camada_1'] != 0 
           ){  ?>
    
    <h4 class="mt-4 text-center text-info mt-3">Camada 1 </h4> <br> 

<div class="row border border-warning">

   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Número de fios: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fios_camada_1']  ?></strong></span>
        </h6>
        
   </div> 

   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Tensão: &nbsp
           <span style="color:green "><strong><?php echo $ordem['tensao_camada_1']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Sentido: &nbsp
           <span style="color:green "><strong><?php echo $ordem['sentido_camada_1']  ?></strong></span>
        </h6>
   </div> 
</div> 


<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Passo mínimo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['paso_min_camada_1']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Passo máximo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['paso_max_camada_1']  ?></strong></span>
        </h6>
   </div> 

</div> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Diâmetro mínimo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['diametro_min_camada_1']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Diâmetro máximo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['diametro_max_camada_1']  ?></strong></span>
        </h6>
   </div> 
   
</div> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Fieira Teórico: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fieira_formato_camada_1']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Fieira de compactação: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fieira_compacto_camada_1']  ?></strong></span>
        </h6>
   </div> 
   
</div> 



    <?php } ?>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
    

       <!-- ================================================================================================= -->
    <!-- ===================================  camada 2 ========================================================== -->

    <?php if($ordem['fios_camada_2'] != 0
           ||$ordem['tensao_camada_2'] != 0 
           ||$ordem['sentido_camada_2'] != 0 
           ||$ordem['paso_min_camada_2'] != 0 
           ||$ordem['paso_max_camada_2'] != 0 
           ||$ordem['diametro_min_camada_2'] != 0 
           ||$ordem['diametro_max_camada_2'] != 0 
           ||$ordem['fieira_formato_camada_2'] != 0 
           ||$ordem['fieira_compacto_camada_2'] != 0 
           ){  ?>
    
    <h4 class="mt-4 text-center text-info">Camada 2 </h4> <br> 

<div class="row border border-warning">

   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Número de fios: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fios_camada_2']  ?></strong></span>
        </h6>
        
   </div> 

   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Tensão: &nbsp
           <span style="color:green "><strong><?php echo $ordem['tensao_camada_2']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Sentido: &nbsp
           <span style="color:green "><strong><?php echo $ordem['sentido_camada_2']  ?></strong></span>
        </h6>
   </div> 
</div> 


<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Passo mínimo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['paso_min_camada_2']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Passo máximo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['paso_max_camada_2']  ?></strong></span>
        </h6>
   </div> 

</div> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Diâmetro mínimo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['diametro_min_camada_2']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Diâmetro máximo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['diametro_max_camada_2']  ?></strong></span>
        </h6>
   </div> 
   
</div> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Fieira Teórico: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fieira_formato_camada_2']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Fieira de compactação: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fieira_compacto_camada_2']  ?></strong></span>
        </h6>
   </div> 
   
</div> 



    <?php } ?>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
    
        <!-- ================================================================================================= -->
    <!-- ===================================  camada 3 ========================================================== -->

    <?php if($ordem['fios_camada_3'] != 0
           ||$ordem['tensao_camada_3'] != 0 
           ||$ordem['sentido_camada_3'] != 0 
           ||$ordem['paso_min_camada_3'] != 0 
           ||$ordem['paso_max_camada_3'] != 0 
           ||$ordem['diametro_min_camada_3'] != 0 
           ||$ordem['diametro_max_camada_3'] != 0 
           ||$ordem['fieira_formato_camada_3'] != 0 
           ||$ordem['fieira_compacto_camada_3'] != 0 
           ){  ?>
    
    <h4 class="mt-4 text-center text-info">Camada 3 </h4> <br> 

<div class="row border border-warning">

   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Número de fios: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fios_camada_3']  ?></strong></span>
        </h6>
        
   </div> 

   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Tensão: &nbsp
           <span style="color:green "><strong><?php echo $ordem['tensao_camada_3']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Sentido: &nbsp
           <span style="color:green "><strong><?php echo $ordem['sentido_camada_3']  ?></strong></span>
        </h6>
   </div> 
</div> 


<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Passo mínimo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['paso_min_camada_3']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Passo máximo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['paso_max_camada_3']  ?></strong></span>
        </h6>
   </div> 

</div> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Diâmetro mínimo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['diametro_min_camada_3']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Diâmetro máximo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['diametro_max_camada_3']  ?></strong></span>
        </h6>
   </div> 
   
</div> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Fieira Teórico: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fieira_formato_camada_3']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Fieira de compactação: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fieira_compacto_camada_3']  ?></strong></span>
        </h6>
   </div> 
   
</div> 



    <?php } ?>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
         <!-- ================================================================================================= -->
    <!-- ===================================  camada 4 ========================================================== -->

    <?php if($ordem['fios_camada_4'] != 0
           ||$ordem['tensao_camada_4'] != 0 
           ||$ordem['sentido_camada_4'] != 0 
           ||$ordem['paso_min_camada_4'] != 0 
           ||$ordem['paso_max_camada_4'] != 0 
           ||$ordem['diametro_min_camada_4'] != 0 
           ||$ordem['diametro_max_camada_4'] != 0 
           ||$ordem['fieira_formato_camada_4'] != 0 
           ||$ordem['fieira_compacto_camada_4'] != 0 
           ){  ?>
    
    <h4 class="mt-4 text-center text-info">Camada 4 </h4> <br> 

<div class="row border border-warning">

   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Número de fios: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fios_camada_4']  ?></strong></span>
        </h6>
        
   </div> 

   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Tensão: &nbsp
           <span style="color:green "><strong><?php echo $ordem['tensao_camada_4']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-4 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Sentido: &nbsp
           <span style="color:green "><strong><?php echo $ordem['sentido_camada_4']  ?></strong></span>
        </h6>
   </div> 
</div> 


<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Passo mínimo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['paso_min_camada_4']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Passo máximo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['paso_max_camada_4']  ?></strong></span>
        </h6>
   </div> 

</div> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Diâmetro mínimo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['diametro_min_camada_4']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Diâmetro máximo: &nbsp
           <span style="color:green "><strong><?php echo $ordem['diametro_max_camada_4']  ?></strong></span>
        </h6>
   </div> 
   
</div> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Fieira Teórico: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fieira_formato_camada_4']  ?></strong></span>
        </h6>
        
   </div> 


   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Fieira de compactação: &nbsp
           <span style="color:green "><strong><?php echo $ordem['fieira_compacto_camada_4']  ?></strong></span>
        </h6>
   </div> 
   
</div> 



    <?php } ?>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
    
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->

  

  <div class="row mt-5">
    <div class="col-md-6 col-sm-12 col-xs-12">
         <h6 class=" text-center">Total bobines da alimentação<br>
            <i style="color:green"><strong><?php echo $ordem['total_bobines_alimentacao_cn']  ?></strong></i>
         </h6>
    </div>


  


    <div class="col-md-6 col-sm-12 col-xs-12">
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
 <?php if($ordem['outros_parametros_cn'] != '' || $ordem['outros_parametros_cn'] != NULL) {  ?>
    <h5 class="mt-4 text-center text-primary">Outros Parâmetros </h5> 
    <div class="h6 text-center mb-5">
         <i style="color:white"><strong><pre class="text-white"> <?php echo $ordem['outros_parametros_cn']  ?></pre></strong></i>
    </div>
    <?php }  ?>

    <!-- ================================================================================================= -->

    <!-- ================================================================================================= -->
    <?php if($ordem['observacoes_cn'] != '' || $ordem['observacoes_cn'] != NULL) {  ?>
    <h5 class="mt-4 text-center text-primary">Observações </h5> 
    <div class="h6 text-center mb-5">
         <i style="color:white"><strong><pre class="text-white"> <?php echo $ordem['observacoes_cn']  ?></pre></strong></i>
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

