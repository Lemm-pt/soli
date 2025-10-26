<?php
    // ========================================
    // dados de um clientes específico (via ID)
    // ========================================

    // verificar a sessão
    if(!isset($_SESSION['a'])){
        exit();
    }


 
    $id=-1;
    if(isset($_GET['id'])){
        $id = $_GET['id'];
    }


    $gestor= new cl_gestorBD();
   
    
         //vamos buscar os dados do utilizador e torná-lo em 1 array associativo com indice 0
         $parametros = [':id_colaborador'  =>  $id];

         $dados_colaborador = $gestor->EXE_QUERY('SELECT * FROM soli_colaboradores
                                   WHERE id_colaborador = :id_colaborador', $parametros);

        $colaborador = $dados_colaborador[0] ;                          
?>

<div class="container">

<?php if($id!=-1) :?>
    <!-- apresenta os dados do cliente -->



    <div class="row mt-2">


<div class="col-md-3 col-sm-12 col-xs-12" style="text-decoration:none;">
       <a href="?a=inicio" class="text-danger h5  text-left " >
                <i class="fas fa-undo h3"></i> &nbsp Voltar &nbsp &nbsp</a> 
                
 </div>

    
   <div class="col-md-4 col-sm-12 col-xs-12 text-primary">
         <h5 class="p-1 m-2 text-center"> Iserido Em:<br>
         <span class="text-success"> <?php echo $colaborador['criado_em']  ?></span></h5>
   </div>  

   <div class="col-md-5 col-sm-12 col-xs-12 text-primary">
         <h5 class="p-1 m-2 text-center"> Cargos atualizados Em: <br>
         <span class="text-success"><?php echo $colaborador['atualizado_em']  ?></span></h5>
   </div>  

 </div> <!-- fim row--> 



    <div class="text-primary mt-5 mb-3">
         <h4 class="p-1 m-2 text-center"> Nome: &nbsp <span class="text-success"> <?php echo $colaborador['nome']  ?> </span></h4>
   </div>  



   <div class="text-warning mt-5 mb-3">
         <h4 class="p-1 m-2 text-center"> CARGOS E COMPETÊNCIAS </h3>

         <hr style="border:solid 2px aquamarine">
   </div>  






<?php




   $cargos = include('inc/cargos.php');
   $item = 0;



$id_cargo = 0;//para contar o indice
//===========================================================================================
foreach($cargos as $cargo){ 



?>

<div class="text-center text-success">


<label for="check_cargo<?php echo $id_cargo  ?>"><!--check_permissao[] array para defenir as checkboxes-->
<?php // value vai escrever o indice do titulo da permissão dentro de check_permissao[]  ?>
<?php
  //vamos buscar o valor da permissão dos dados  do utilizador na bd
  // substr() retorna um
   $ptemp = substr($colaborador['cargos'], $id_cargo, 1)  ;//a parte da string parametros: 1º qual a string 2º onde começa 3º durante quantos caracteres
//ptemp permissao temporaria
 
?>


<?php if($ptemp == '1') : 

    $item++

    ?>

<!--indexes do array em admin/permissoes.php vai mostrar os valores destes indexes-->
<span class="permissao-titulo h5"><?php   echo $cargo['maquina'] ?> </span>
</label>
<p class="permissao-sumario"><span class="text-secondary"><?php   echo $cargo['pavilhao'] ?></span></p>
<hr style="border:solid 1px aqua">




<?php 

// $total_cargos += $item;

endif;

$id_cargo++; 



} ?>  <!-- //incrementar o indice e fechamento do foreach  -->

<div class="text-primary mt-5 mb-3">
         <h4 class="p-1 m-2 text-center"> TOTAL: &nbsp <span class="text-success"> <?php echo $item ?> 
        &nbsp cargos  </span></h4>

        
   </div>  

   <?php
      $percentagem = ($item / $id_cargo) * 100;

?>





<p class="h5 mt-3 text-warning">Polivalência</p>
<span><?php echo number_format($percentagem, 2, ',', ' '); ?> %</span>
        <div class="progress  mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem.'%" aria-valuenow="'.$percentagem.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
        </div>

</div>
</div>



  


    
<?php else :?>
    <!-- erro -->
    <div class="text-center p-3">
        <p class="alert alert-danger p-2">
            Não existe o colaborador pretendido!
        </p>
        <a href="?a=inicio" class="btn btn-primary">Voltar</a>
    </div>
<?php endif; ?>


