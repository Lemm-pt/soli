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
                        SELECT * FROM soli_tr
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
       <a href="?a=trefiladoras_listar#tabela" class="text-danger h5  text-left " >
                <i class="fas fa-undo h3"></i> &nbsp Voltar &nbsp &nbsp</a> 
                
                <a href="?a=trefiladoras_editar&id=<?php echo $ordem['id_ordem'] ?>" class="text-warning h5  text-right ">
                        <i class="fas fa-pencil-alt "></i>  Editar
                    </a>

 </div>

    <div class="col-md-3 col-sm-12 col-xs-12">
         <h4 class="p-1 m-2 text-center"><?php echo $ordem['produto']  ?></h4>
    </div>
    <div class="col-md-3 col-sm-12 col-xs-12">
         <h5 class="p-1 m-2 text-center"> Inserido por <?php if(isset($colaborador[0]['nome'])){ echo $colaborador[0]['nome']; }else{ echo '' ;}?></h5>
   </div> 
   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class="p-1 m-2 text-center"> Em: <?php
       
          echo $ordem['efectuado_em']; 
        ?></h6>
   </div>      
 </div> <!-- fim row--> 


 <hr class="container" style="border:solid 2px orange">
    <!-- ================================================================================================= -->

<div class="row">
    <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Diâmetro<br>
            <i style="color:green"><strong><?php echo $ordem['diametro']  ?></strong></i>
         </h6>
    </div>

    <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Velocidade<br>
            <i style="color:green"><strong><?php echo $ordem['velocidade']  ?> metros segundo</strong></i>
         </h6>
    </div>


   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Máquina<br>
            <i style="color:green"><strong><?php echo $ordem['maquina']  ?></strong></i>
         </h6>
   </div> 
   
 

   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Metros pedidos <br>
            <i style="color:green"><strong><?php echo $ordem['metros_pedidos']  ?></strong></i>
         </h6>
   </div>  


      
 </div> <!-- fim row--> 
 <hr class="container" style="border:solid 2px orange">
    <!-- ================================================================================================= -->


    <!-- ================================================================================================= -->

<div class="row">

<div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Material<br>
            <i style="color:green"><strong><?php 
              echo $ordem['material'];  
              if($ordem['duro'] == 'on'){
                  echo ' Duro<br>';
                if( $ordem['diametro'] <= 2 && $ordem['material'] == 'aluminio'){
                  echo '<span class="text-danger">Tensão ruptura = 100-105</span>';
                }
                if( $ordem['diametro'] > 2  && $ordem['diametro'] <= 2.60 && $ordem['material'] == 'aluminio'){
                  echo '<span class="text-danger">Tensão ruptura = 105-110</span>';
                }
                if( $ordem['diametro'] > 2.60  && $ordem['diametro'] <= 3 && $ordem['material'] == 'aluminio'){
                  echo '<span class="text-danger">Tensão ruptura = 110-115</span>';
                }
                if( $ordem['diametro'] > 3 && $ordem['diametro'] <= 4 && $ordem['material'] == 'aluminio'){
                  echo '<span class="text-danger">Tensão ruptura = 115-120</span>';
                }
                if( $ordem['diametro'] > 4 && $ordem['material'] == 'aluminio'){
                  echo '<span class="text-danger">Tensão ruptura = 120-125</span>';
                }

              }
              ?>
          </strong></i>
         
         </h6>
   </div> 


  

   

   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Tempo estimado<br>
            <i style="color:green"><strong><?php 
           $minutos_total = ($ordem['tempo_segundos']/60) ;
           $horas = $minutos_total / 60;
           $minutos = $minutos_total % 60;
           echo intval($horas) .' horas e ' . $minutos . ' minutos';

              //echo number_format($horas, 1, ',', ' ') .' horas'; ?>
          </strong></i>
         
         </h6>
   </div> 


   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Destino<br>
            <i style="color:green"><strong><?php echo $ordem['destino']  ?></strong></i>
         </h6>
   </div> 


   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Total quilos<br>
       <?php  if($ordem['maquina'] == 'TR 13 Cobre'){ ?>
            <i style="color:green"><strong><?php echo $ordem['total_quilos'] * 2  ?></strong></i>
            <?php   }else{ ?>
            <i style="color:green"><strong><?php echo  $ordem['total_quilos']  ?></strong></i>
         <?php   }  ?>
         </h6>
   </div>  
 
   

      
 </div> <!-- fim row--> 
 <hr class="container" style="border:solid 2px orange">
    <!-- ================================================================================================= -->
    <!-- ===================================  Nucleo ========================================================== -->

    <?php if($ordem['nucleo'] != 0) {  ?>
    
    <h2 class="mt-4 text-center text-warning">Ecrâ </h2> <br>

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Número de bobines: &nbsp
           <span style="color:green "><strong><?php echo $ordem['nucleo']  ?></strong></span>
        </h6>
        
   </div> 

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Metros por bobine: &nbsp
           <span style="color:green "><strong><?php echo $ordem['metros_nucleo']  ?></strong></span>
        </h6>
   </div> 
</div> 

    <?php } ?>
  
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->

        <!-- ================================================================================================= -->
    <!-- ===================================  camada 1 ========================================================== -->

    <?php if($ordem['camada_1'] != 0) {  ?>

      <h3 class="mt-4 text-center text-warning">Núcleo </h3> 
    
    <h5 class="mt-4 text-center">Camada 1 </h5> <br> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Número de bobines: &nbsp
           <span style="color:green "><strong><?php echo $ordem['camada_1']  ?></strong></span>
        </h6>
        
   </div> 

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Metros por bobine: &nbsp
           <span style="color:green "><strong><?php echo $ordem['metros_1']  ?></strong></span>
        </h6>
   </div> 
</div> 
<hr class="container" style="border:solid 2px orange">
    <?php } ?>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
   

    <!-- ================================================================================================= -->
    <!-- ===================================  camada 2 ========================================================== -->

    <?php if($ordem['camada_2'] != 0) {  ?>
    
    <h4 class="mt-4 text-center">Camada 2 </h4> <br> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Número de bobines: &nbsp
           <span style="color:green "><strong><?php echo $ordem['camada_2']  ?></strong></span>
        </h6>
        
   </div> 

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Metros por bobine: &nbsp
           <span style="color:green "><strong><?php echo $ordem['metros_2']  ?></strong></span>
        </h6>
   </div> 
</div> 

<hr class="container" style="border:solid 2px orange">

    <?php } ?>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
  
        <!-- ================================================================================================= -->
    <!-- ===================================  camada 3 ========================================================== -->

    <?php if($ordem['camada_3'] != 0) {  ?>
    
    <h4 class="mt-4 text-center">Camada 3 </h4> <br> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Número de bobines: &nbsp
           <span style="color:green "><strong><?php echo $ordem['camada_3']  ?></strong></span>
        </h6>
        
   </div> 

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Metros por bobine: &nbsp
           <span style="color:green "><strong><?php echo $ordem['metros_3']  ?></strong></span>
        </h6>
   </div> 
</div> 
<hr class="container" style="border:solid 2px orange">
    <?php } ?>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
 
        <!-- ================================================================================================= -->
    <!-- ===================================  camada 4 ========================================================== -->

    <?php if($ordem['camada_4'] != 0) {  ?>
    
    <h4 class="mt-4 text-center">Camada 4 </h4> <br> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Número de bobines: &nbsp
           <span style="color:green "><strong><?php echo $ordem['camada_4']  ?></strong></span>
        </h6>
        
   </div> 

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Metros por bobine: &nbsp
           <span style="color:green "><strong><?php echo $ordem['metros_4']  ?></strong></span>
        </h6>
   </div> 
</div> 
<hr class="container" style="border:solid 2px orange">

    <?php } ?>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
  
        <!-- ================================================================================================= -->
    <!-- ===================================  camada 5 ========================================================== -->

    <?php if($ordem['camada_5'] != 0) {  ?>
    
    <h4 class="mt-4 text-center">Camada 5 </h4> <br> 

<div class="row border border-warning">

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
         <h6 class=" text-center p-1 h6">Número de bobines: &nbsp
           <span style="color:green "><strong><?php echo $ordem['camada_5']  ?></strong></span>
        </h6>
        
   </div> 

   <div class="col-md-6 col-sm-12 col-xs-12 border border-warning">
   <h6 class=" text-center p-1 h6">Metros por bobine: &nbsp
           <span style="color:green "><strong><?php echo $ordem['metros_5']  ?></strong></span>
        </h6>
   </div> 
</div> 
<hr class="container" style="border:solid 2px orange">
    <?php } ?>
    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->

   

    <div class="row mt-5">

    <div class="col-md-2 col-sm-12 col-xs-12">
         <h6 class=" text-center">Total bobines<br>
            <i style="color:green"><strong><?php echo $ordem['total_bobines']  ?></strong></i>
         </h6>
    </div>

    <div class="col-md-2 col-sm-12 col-xs-12">
         <h6 class=" text-center">Tempo de carga <br>
            <i style="color:green"><strong><?php echo $ordem['tempo_carga_tr']  ?> Minutos</strong></i>
         </h6>
   </div> 

  


    <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Metros paragem/muda <br>
            <i style="color:green"><strong><?php echo $ordem['metros_paragem']  ?></strong></i>
         </h6>
   </div> 




  


   <div class="col-md-2 col-sm-12 col-xs-12">
         <h6 class=" text-center">Fieira final <br>
            <i style="color:green"><strong><?php echo $ordem['fieira_final']  ?></strong></i>
         </h6>
   </div>  

   <div class="col-md-3 col-sm-12 col-xs-12">
         <h6 class=" text-center">Tensão bailarina <br>
            <i style="color:green"><strong><?php echo $ordem['bailarina']  ?></strong></i>
         </h6>
   </div> 
   
   <hr class="container" style="border:solid 1px orange">

 </div> <!-- fim row--> 


 <div class="row mt-5">

 <div class="col-md-12 col-sm-12 col-xs-12">
         <h6 class=" text-center">Atualizado em:<br>
            <i style="color:green"><strong><?php 
                echo $ordem['atualizado_em']; 
            
               ?>
          </strong></i>
         
         </h6>
   </div> 


 </div> <!-- fim row--> 


  <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
    <hr class="container" style="border:solid 2px orange">




                     <h5 class="mt-4 text-center">Jogo de fieiras </h5> <br> 

                  

                     <h6 class=" text-center">Total fieiras
            <span style="color:green"><strong><?php echo $ordem['total_fieiras']  ?></strong></span>
         </h6><br>

 <div class="row border border-warning">


 <?php if($ordem['fieira1'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 1ª 
            <i style="color:green"><strong><?php echo $ordem['fieira1']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira2'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 2ª 
            <i style="color:green"><strong><?php echo $ordem['fieira2']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira3'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 3ª 
            <i style="color:green"><strong><?php echo $ordem['fieira3']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira4'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 4ª 
            <i style="color:green"><strong><?php echo $ordem['fieira4']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>
 <?php if($ordem['fieira5'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 5ª 
            <i style="color:green"><strong><?php echo $ordem['fieira5']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira6'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 6ª 
            <i style="color:green"><strong><?php echo $ordem['fieira6']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira7'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 7ª 
            <i style="color:green"><strong><?php echo $ordem['fieira7']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira8'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 8ª 
            <i style="color:green"><strong><?php echo $ordem['fieira8']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira9'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 9ª 
            <i style="color:green"><strong><?php echo $ordem['fieira9']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira10'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 10ª 
            <i style="color:green"><strong><?php echo $ordem['fieira10']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira11'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 11ª 
            <i style="color:green"><strong><?php echo $ordem['fieira11']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira12'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 12ª 
            <i style="color:green"><strong><?php echo $ordem['fieira12']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira13'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 13ª 
            <i style="color:green"><strong><?php echo $ordem['fieira13']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>

 <?php if($ordem['fieira14'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 14ª 
            <i style="color:green"><strong><?php echo $ordem['fieira14']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>
    

 <?php if($ordem['fieira15'] != 0) {  ?>
    <div class="col-md-1 col-sm-4 col-xs-12 border border-warning">
          <h6 class=" text-center p-1"> 15ª 
            <i style="color:green"><strong><?php echo $ordem['fieira15']  ?></strong></i>
         </h6>
    </div> 
 <?php }  ?>
    




  

</div>

 <!-- ================================================================================================= -->
 <?php if($ordem['outros_parametros'] != '') {  ?>
    <h5 class="mt-4 text-center">Outros Parâmetros </h5> 
    <div class="h6 text-center mb-5">
         <i style="color:white"><strong> <pre class=" text-white"><?php echo $ordem['outros_parametros']  ?></pre></strong></i>
    </div>
    <?php }  ?>

    <!-- ================================================================================================= -->

    <!-- ================================================================================================= -->
    <?php if($ordem['observacoes'] != '') {  ?>
    <h5 class="mt-4 text-center">Observações </h5> 
    <div class="h6 text-center mb-5">
         <i style="color:white"><strong><pre class=" text-white"> <?php echo $ordem['observacoes']  ?><pre></strong></i>
    </div>
    <?php }  ?>

    <!-- ================================================================================================= -->



                
         <?php else :   ?>
         <!-- erro -->
         <div class="alert alert-danger text-center">
            <p class="p-1"><i class="fas fa-exclamation-triangle"></i> Ainda não existe Ordens</p>
         </div>
         <div class="text-center p-1 mb-2">
            <a href="?a=inicio" class="btn btn-primary sombra">Voltar</a>
         </div>

         <?php endif;   ?>

         <hr style="border:solid 4px orange">

    </div>

