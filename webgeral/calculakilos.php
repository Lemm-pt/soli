<?php
   // verificar a sessão
   if(!isset($_SESSION['a'])){
    exit();
}

$erro = false;
$sucesso = true;
$mensagem = '';


if ($_SERVER['REQUEST_METHOD']=='POST') {

  include_once 'inc/funcoes.php';

    if (isset($_POST['diametro']) && $_POST['diametro'] != '') {
        $diametro =     $_POST['diametro'];
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3"> Por favor, insira o diâmetro. 
     </span>';
    }

    if (isset($_POST['kilos']) && $_POST['kilos'] != '') {
        $kilos =     $_POST['kilos'];
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3"> Por favor, insira kilos. 
     </span>';
    }

    if (isset($_POST['bobines']) && $_POST['bobines'] != '') {
        $bobines =     $_POST['bobines'];
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3"> Por favor, insira o numero de bobines. 
     </span>';
    }

  


    $metros = 0;
    if($diametro == 0.63){
    $metros = $kilos * 333.192;
 
    }elseif($diametro == 0.64){
        $metros = $kilos * 333.192;
 
    }elseif($diametro == 0.80){
        $metros = $kilos * 250;
 
       }elseif($diametro == 1.13){
        $metros = $kilos * 111;	
 
    }elseif($diametro == 1.23){
        $metros = $kilos * 97;	
 
    }elseif($diametro == 1.38){
        $metros = $kilos * 76.925566343;	
 
    }elseif($diametro == 1.63){
        $metros = $kilos * 52.6;
 
    }elseif($diametro == 1.70){
        $metros = $kilos * 50;
 
    }elseif($diametro == 1.80){
        $metros = $kilos * 43.481;
 
    }elseif($diametro == 1.85){
        $metros = $kilos * 41.052;
 
    }elseif($diametro == 1.97){
        $metros = $kilos * 37;	
 
    }elseif($diametro == 2.05){
        $metros = $kilos * 34.482;
 
    }elseif($diametro == 2.06){
        $metros = $kilos * 33.333;
 
    }elseif($diametro == 2.09){
        $metros = $kilos * 32.500;		
 
    }elseif($diametro == 2.10){
        $metros = $kilos * 32.252;
 
    }elseif($diametro == 2.14){
        $metros = $kilos * 31.292;
        
    }elseif($diametro == 2.17){
        $metros = $kilos * 30.573;
        
    }elseif($diametro == 2.18){
        $metros = $kilos * 30.333;
 
     }elseif($diametro == 2.25){
        $metros = $kilos * 28.665;
 
     }elseif($diametro == 2.46){
        $metros = $kilos * 23.619;	
 
     }elseif($diametro == 2.50){
        $metros = $kilos * 22.660;
 
     }elseif($diametro == 2.52){
        $metros = $kilos * 22.882;
 
     }elseif($diametro == 2.57){
        $metros = $kilos * 21.742;
 
     }elseif($diametro == 2.60){
        $metros = $kilos * 21.277;
 
    }elseif($diametro == 2.65){
        $metros = $kilos * 20.504;
        
    }elseif($diametro == 2.72){
        $metros = $kilos * 19.421;
        
    }elseif($diametro == 2.76){
        $metros = $kilos * 18.803;
        
    }elseif($diametro == 2.80){
        $metros = $kilos * 18.185;
 
    }elseif($diametro == 2.85){
        $metros = $kilos * 18;	
 
    }elseif($diametro == 2.90){
        $metros = $kilos * 17.333;	
 
    }elseif($diametro == 3.00){
        $metros = $kilos * 16;
 
    }elseif($diametro == 3.00){
        $metros = $kilos * 16;
        
    }elseif($diametro == 3.15){
        $metros = $kilos * 14.410;
 
    }elseif($diametro == 3.20){
        $metros = $kilos * 13.880;
 
    }elseif($diametro == 3.25){
        $metros = $kilos * 13.450;
 
    }elseif($diametro == 3.42){
        $metros = $kilos * 11.716;
 
    }elseif($diametro == 3.50){
        $metros = $kilos * 10.900;
 
    }elseif($diametro == 3.55){
        $metros = $kilos * 10.390;
 
    }elseif($diametro == 3.62){
        $metros = $kilos * 9.676;
 
    }elseif($diametro == 3.75){
        $metros = $kilos * 8.350;															
    }else{
      $metros = 0;	
    }

$totalmetros = $metros/$bobines;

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

<form action="?a=calculakilos" method="post">
<div class=text-center>
<p class="text-center h2 text-warning" >Calcular de quilos para metros</p>

<label class="h4 text-primary" for="diametro">Selecione o diametro</label><br>
<select class="bg-secondary h4 text-warning p-3" name="diametro" id="diametro">
<option value="0.63">0.63</option>
         <option value="0.64">0.64</option>
         <option value="0.80">0.80</option>
         <option value="1.13">1.13</option>
         <option value="1.23">1.23</option>
         <option value="1.38">1.38</option>
         <option value="1.63">1.63</option>
         <option value="1.70">1.70</option>
         <option value="1.80">1.80</option>
         <option value="1.85">1.85</option>
         <option value="1.97">1.97</option>
         <option value="2.05">2.05</option>
         <option value="2.06">2.06</option>
         <option value="2.09">2.09</option>
         <option value="2.10">2.10</option>
         <option value="2.14">2.14</option>
         <option value="2.17">2.17</option>
         <option value="2.18">2.18</option>
         <option value="2.25">2.25</option>
         <option value="2.46">2.46</option>
         <option value="2.50">2.50</option>
         <option value="2.52">2.52</option>
         <option value="2.57">2.57</option>
         <option value="2.60">2.60</option>
         <option value="2.65">2.65</option>
         <option value="2.72">2.72</option>
         <option value="2.76">2.76</option>
         <option value="2.80">2.80</option>
         <option value="2.85">2.85</option>
         <option value="2.90">2.90</option>
         <option value="3.00">3.00</option>
         <option value="3.15">3.15</option>
         <option value="3.20">3.20</option>
         <option value="3.25">3.25</option>
         <option value="3.42">3.42</option>
         <option value="3.50">3.50</option>
         <option value="3.55">3.55</option>
         <option value="3.62">3.62</option>
         <option value="3.75">3.75</option>

</select>


<div class="input-group mb-2 container">
                     <div class="input-group-prepend">
                         <span class=" bg-info text-white h5 p-2">
                             &nbsp 
                             <i class="fas fa-undo h4"></i></i>&nbsp 
                             Insira<br>os Quilos
                         </span>
                     </div><br>
                     <input type="number" name="kilos" id="kilos" title="kilos "
                         aria-label="Last name" class="form-control h5" placeholder="0" min="0" 
                         step="1" required style="font-size: 26px; color:blueviolet; background-color:moccasin"
                         value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro ) echo $kilos;?>">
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
                         step="1" required style="font-size: 26px; color:blueviolet; background-color:moccasin"
                         value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro ) echo $bobines;?>">
                 </div>



<button  class="btn btn-primary h5 mr-2"> <i class="fas fa-search-plus h2"></i> &nbsp &nbsp Verificar</button>
<a href="?a=inicio" class="btn btn-danger h5"> <i class="fas fa-window-close h2"></i></i> &nbsp &nbsp Cancelar</a>


  </div>
  </form>