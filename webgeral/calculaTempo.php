<!-- <?php
   // verificar a sessão
   if(!isset($_SESSION['a'])){
    exit();
}

$erro = false;
$sucesso = true;
$mensagem = '';

$tempo = 0;

if ($_SERVER['REQUEST_METHOD']=='POST') {

  include_once 'inc/funcoes.php';

    if (isset($_POST['cumprimento']) && $_POST['cumprimento'] != '') {
        $cumprimento =     $_POST['cumprimento'];
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3"> Por favor, insira o cumprimento. 
     </span>';
    }

    if (isset($_POST['velocidade']) && $_POST['velocidade'] != '') {
        $velocidade =     $_POST['velocidade'];
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3"> Por favor, insira a velocidade. 
     </span>';
    }

  $tempo =  $cumprimento 
  

?>
  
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

   

    if($erro == true && $sucesso == false){

    

      echo '<div class="alert alert-danger container text-center sombra">'.$mensagem.'</div>  ';
    
    
     }else{

    
         echo '<div class="container alert alert-success text-center sombra">
    <i class="fas fa-smile-wink h1"> </i>
    <p class=" h3 text-warning">  '.  $kilos .' quilos de cobre com fio de Diametro: <span class="text-primary"> '. $diametro  . '</span> </p>
     &nbsp <span class="h4"> Para ' . $bobines . ' bobines, tem aproximadamente ' . number_format($totalmetros, 0, '.', ''). ' metros cada bobine<br>
    </span><br>
    
     <a href="?a=inicio"
     class="text-warning h1  ">
          Voltar
    </a>
    </div>
    ' ;
     }//fim erro
    
    }//fim do request
?>

<form action="?a=calculaTempo" method="post">
<div class=text-center>
<p class="text-center h2 text-warning" >Calcular tempo estimado de ordem</p>



<div class="input-group mb-2 container">
                     <div class="input-group-prepend">
                         <span class=" bg-info text-white h5 p-2">
                             &nbsp 
                             <i class="fas fa-undo h4"></i></i>&nbsp 
                             Insira<br>cumprimento
                         </span>
                     </div><br>
                     <input type="number" name="cumprimento" id="cumprimento" title="Cumprimento de fio ou cabo"
                         aria-label="Last name" class="form-control h5" placeholder="0" min="0" 
                         step="1" required style="font-size: 26px; color:blueviolet; background-color:moccasin"
                         value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro ) echo $cumprimento;?>">
                 </div>


                 <div class="input-group mb-2 container">
                     <div class="input-group-prepend">
                         <span class=" bg-info text-white h5 p-2">
                             &nbsp 
                             <i class="fas fa-undo h4"></i></i>&nbsp 
                             Insira<br>Velocidade
                         </span>
                     </div><br>
                     <input type="number" name="Velocidade" id="Velocidade" title="Velocidade "
                         aria-label="Last name" class="form-control h5" placeholder="0" min="0" 
                         step="0.01" required style="font-size: 26px; color:blueviolet; background-color:moccasin"
                         value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro ) echo $Velocidade;?>">
                 </div>



                 <div class="input-group mb-2 container">
                     <div class="input-group-prepend">
                         <span class=" bg-info text-white h5 p-2">
                             &nbsp 
                             <i class="fas fa-undo h4"></i></i>&nbsp 
                             Insira<br>Nº Bobines 
                         </span>
                     </div><br>
                     <input type="number" name="bobines" id="bobines" title="bobines "
                         aria-label="Last name" class="form-control h5" placeholder="0" min="0" 
                         step="1" style="font-size: 26px; color:blueviolet; background-color:moccasin"
                         value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro ) echo $bobines;?>">
                 </div>



<button  class="btn btn-primary h5 mr-2"> <i class="fas fa-search-plus h2"></i> &nbsp &nbsp Verificar</button>
<a href="?a=inicio" class="btn btn-danger h5"> <i class="fas fa-window-close h2"></i></i> &nbsp &nbsp Cancelar</a>


  </div>
  </form> -->