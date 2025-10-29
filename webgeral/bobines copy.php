
<?php

// verificar a sessão
if(!isset($_SESSION['a'])){
    exit();
}

$erro = false;
$sucesso = true;
$mensagem = '';
$metros = 0;

if ($_SERVER['REQUEST_METHOD']=='POST') {

    if (isset($_POST['bobine']) && $_POST['bobine'] != '') {
        $bobine =     $_POST['bobine'];
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3"> Por favor, insira a bobine. 
       </span>';
    }

    if (isset($_POST['diametro']) && $_POST['diametro'] != '') {
        $diametro =     $_POST['diametro'];
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3"> Por favor, insira o diametro de fio. 
       </span>';
    }

    if (isset($_POST['perimetro']) && $_POST['perimetro'] != '') {
        $perimetro =     $_POST['perimetro'];
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3"> Por favor, insira o perimetro. 
       </span>';
    }


    switch ($diametro) {


        // =========================================================================================================
        // ======================================== 0.64 ===============================================================

        case '0.64':

          switch ($bobine) {

              case 'flynca':
                $erro = true;
                $sucesso = false;
                $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                 Ainda não existem dados com este diametro.  </span>';
                  break;
              
              case 'brondel':
                $erro = true;
                $sucesso = false;
                $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                 Ainda não existem dados com este diametro.  </span>';             
                   break;

              case 'verdes':
                    if($perimetro >= 52.5 && $perimetro < 53 ) $metros = 550;
                    if($perimetro >= 53 && $perimetro < 54 ) $metros = 750;
                    if($perimetro >= 54 && $perimetro < 55 ) $metros = 1000;
                    if($perimetro >= 55 && $perimetro < 56 ) $metros = 1500;
                    if($perimetro >= 56 && $perimetro < 57 ) $metros = 2000;
                    if($perimetro >= 57 && $perimetro < 58 ) $metros = 2500;
                    if($perimetro >= 58 && $perimetro < 59 ) $metros = 3000;
                    if($perimetro >= 59 && $perimetro < 60 ) $metros = 3400;
                    if($perimetro >= 60 && $perimetro < 61 ) $metros = 3900;
                    if($perimetro >= 61 && $perimetro < 62 ) $metros = 4600;
                    if($perimetro >= 62 && $perimetro < 63 ) $metros = 5000;
                    if($perimetro >= 63 && $perimetro < 64 ) $metros = 5500;
                    if($perimetro >= 64 && $perimetro < 65 ) $metros = 6000;
                    if($perimetro >= 65 && $perimetro < 66 ) $metros = 6800;
                    if($perimetro >= 66 && $perimetro < 67 ) $metros = 7000;
                    if($perimetro >= 67 && $perimetro < 68 ) $metros = 7200;
                    if($perimetro >= 68 && $perimetro <= 69 ) $metros = 7500;

                    if($perimetro < 51.5){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                         Medida de perimetro inferior ao da bobine vazia.  </span>';  
                       }

                       if($perimetro > 69){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este perimetro.  </span>';  
                       }
                break;


               

                case 'redondas':
                    $erro = true;
                    $sucesso = false;
                    $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                     Ainda não existem dados com este diametro.  </span>';             
                       break;

                case 'finas':
                 $erro = true;
                 $sucesso = false;
                 $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                  Ainda não existem dados com este diametro.  </span>';             
                    break;

              case 'estrela':
                  $erro = true;
                  $sucesso = false;
                  $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                   Ainda não existem dados com este diametro.  </span>';             
                     break;

              default :

              $erro = true;
              $sucesso = false;
              $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
               Ainda não existem dados com este diametro.  </span>';             
               


              break;

             
          }
          

            break;// break de case 0.64

    // =========================================================================================================
        // ======================================== 0.80 ===============================================================



        case '0.80':
           
            



            switch ($bobine) {

                case 'flynca':
                  $erro = true;
                  $sucesso = false;
                  $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                   Ainda não existem dados com este diametro.  </span>';
                    break;
                
                case 'brondel':

                    if($perimetro >= 59 && $perimetro < 59.5 ) $metros = 550;
                    if($perimetro >= 59.5 && $perimetro < 60 ) $metros = 750;
                    if($perimetro >= 60 && $perimetro < 60.5 ) $metros = 900;
                    if($perimetro >= 60.5 && $perimetro < 61 ) $metros = 1000;
                    if($perimetro >= 61 && $perimetro < 61.5 ) $metros = 1200;
                    if($perimetro >= 61.5 && $perimetro < 62 ) $metros = 1350;
                    if($perimetro >= 62 && $perimetro < 62.5 ) $metros = 1500;
                    if($perimetro >= 62.5 && $perimetro < 63.5 ) $metros = 1800;
                    if($perimetro >= 64 && $perimetro < 64.5 ) $metros = 2000;
                    if($perimetro >= 64.5 && $perimetro < 65 ) $metros = 2200;
                    if($perimetro >= 65 && $perimetro < 65.5 ) $metros = 2300;
                    if($perimetro >= 65.5 && $perimetro < 66 ) $metros = 2500;
                    if($perimetro >= 66 && $perimetro < 67 ) $metros = 2800;
                    if($perimetro >= 67 && $perimetro < 68 ) $metros = 3000;
                    if($perimetro >= 68 && $perimetro < 69 ) $metros = 3400;
                    if($perimetro >= 69 && $perimetro < 70 ) $metros = 3500;
                    if($perimetro >= 70 && $perimetro <= 72 ) $metros = 3800;
                    if($perimetro >= 72 && $perimetro <= 74 ) $metros = 4200;
                    if($perimetro >= 74 && $perimetro <= 76 ) $metros = 4600;
                    if($perimetro >= 76 && $perimetro <= 78 ) $metros = 4900;
                    if($perimetro >= 78 && $perimetro <= 80 ) $metros = 5200;
                    if($perimetro >= 80 && $perimetro <= 82 ) $metros = 5500;
                    if($perimetro >= 82 && $perimetro <= 84 ) $metros = 6000;
                    if($perimetro >= 84 && $perimetro <= 86 ) $metros = 6200;
                    if($perimetro >= 86 && $perimetro <= 88 ) $metros = 7200;
                    if($perimetro >= 88 && $perimetro <= 90 ) $metros = 8200;
                    if($perimetro >= 92 && $perimetro <= 94 ) $metros = 9500;
                    if($perimetro >= 94 && $perimetro <= 96 ) $metros = 11000;
                    if($perimetro >= 96 && $perimetro <= 98 ) $metros = 12000;
                    if($perimetro >= 98 && $perimetro <= 100 ) $metros = 13000;
                    if($perimetro >= 100 && $perimetro <= 102 ) $metros = 14000;
                    if($perimetro >= 102 && $perimetro <= 105 ) $metros = 15200;
                    if($perimetro >= 105 && $perimetro <= 106 ) $metros = 16800;

                    if($perimetro < 57){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                         Medida de perimetro inferior ao da bobine vazia.  </span>';  
                       }

                       if($perimetro > 106){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este perimetro.  </span>';  
                       }
                    
                    
                     break;

                
  
                case 'verdes':
                      if($perimetro >= 52.5 && $perimetro < 53 ) $metros = 550;
                      if($perimetro >= 53 && $perimetro < 54 ) $metros = 750;
                      if($perimetro >= 54 && $perimetro < 55 ) $metros = 1000;
                      if($perimetro >= 55 && $perimetro < 56 ) $metros = 1200;
                      if($perimetro >= 56 && $perimetro < 57 ) $metros = 1300;
                      if($perimetro >= 57 && $perimetro < 58 ) $metros = 1600;
                      if($perimetro >= 58 && $perimetro < 59 ) $metros = 1800;
                      if($perimetro >= 59 && $perimetro < 60 ) $metros = 2200;
                      if($perimetro >= 60 && $perimetro < 61 ) $metros = 2500;
                      if($perimetro >= 61 && $perimetro < 62 ) $metros = 3000;
                      if($perimetro >= 62 && $perimetro < 63 ) $metros = 3300;
                      if($perimetro >= 63 && $perimetro < 64 ) $metros = 3600;
                      if($perimetro >= 64 && $perimetro < 65 ) $metros = 3900;
                      if($perimetro >= 65 && $perimetro < 66 ) $metros = 4100;
                      if($perimetro >= 66 && $perimetro < 67 ) $metros = 4400;
                      if($perimetro >= 67 && $perimetro < 68 ) $metros = 4800;
                      if($perimetro >= 68 && $perimetro <= 69 ) $metros = 5300;
                      if($perimetro >= 69 && $perimetro <= 70 ) $metros = 6000;
                      if($perimetro >= 70 && $perimetro <= 71 ) $metros = 6400;
                      if($perimetro >= 71 && $perimetro <= 72 ) $metros = 6600;
                      if($perimetro >= 72 && $perimetro <= 73 ) $metros = 6800;
                      if($perimetro >= 73 && $perimetro <= 74 ) $metros = 7000;
                      if($perimetro >= 74 && $perimetro <= 75 ) $metros = 7200;
                      if($perimetro >= 75 && $perimetro <= 76 ) $metros = 7400;
                      if($perimetro >= 76 && $perimetro <= 77 ) $metros = 7700;
                      if($perimetro >= 77 && $perimetro <= 78 ) $metros = 8000;
  
                      if($perimetro < 51.5){
                          $erro = true;
                          $sucesso = false;
                          $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                           Medida de perimetro inferior ao da bobine vazia.  </span>';  
                         }
  
                         if($perimetro > 78){
                          $erro = true;
                          $sucesso = false;
                          $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                          Ainda não existem dados com este perimetro.  </span>';  
                         }
                  break;

                
  
                  case 'redondas':
                    if($perimetro >= 51.5 && $perimetro < 52.5 ) $metros = 500;
                    if($perimetro >= 52.5 && $perimetro < 53 ) $metros = 800;
                    if($perimetro >= 53 && $perimetro < 54 ) $metros = 1400;
                    if($perimetro >= 54 && $perimetro < 55 ) $metros = 1800;
                    if($perimetro >= 55 && $perimetro < 56 ) $metros = 2000;
                    if($perimetro >= 56 && $perimetro < 57 ) $metros = 2300;
                    if($perimetro >= 57 && $perimetro < 58 ) $metros = 2400;
                    if($perimetro >= 58 && $perimetro < 59 ) $metros = 2700;
                    if($perimetro >= 59 && $perimetro < 60 ) $metros = 3000;
                    if($perimetro >= 60 && $perimetro < 61 ) $metros = 3300;
                    if($perimetro >= 61 && $perimetro < 62 ) $metros = 3700;
                    if($perimetro >= 62 && $perimetro < 63 ) $metros = 4000;
                    if($perimetro >= 63 && $perimetro < 64 ) $metros = 4300;
                    if($perimetro >= 64 && $perimetro < 65 ) $metros = 4700;
                    if($perimetro >= 65 && $perimetro < 66 ) $metros = 5000;
                    if($perimetro >= 66 && $perimetro < 67 ) $metros = 5300;
                    if($perimetro >= 67 && $perimetro < 68 ) $metros = 5600;
                    if($perimetro >= 68 && $perimetro <= 69 ) $metros = 6000;
                    if($perimetro >= 69 && $perimetro <= 70 ) $metros = 6400;
                    if($perimetro >= 70 && $perimetro <= 71 ) $metros = 6800;
                    if($perimetro >= 71 && $perimetro <= 72 ) $metros = 7200;
                

                    if($perimetro < 49){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                         Medida de perimetro inferior ao da bobine vazia.  </span>';  
                       }

                       if($perimetro > 71){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este perimetro.  </span>';  
                       }      
                         break;

                      
  
                  case 'finas':
                    if($perimetro >= 51.5 && $perimetro < 52.5 ) $metros = 1000;
                    if($perimetro >= 52.5 && $perimetro < 53 ) $metros = 1200;
                    if($perimetro >= 53 && $perimetro < 54 ) $metros = 1400;
                    if($perimetro >= 54 && $perimetro < 55 ) $metros = 1600;
                    if($perimetro >= 55 && $perimetro < 56 ) $metros = 1900;
                    if($perimetro >= 56 && $perimetro < 57 ) $metros = 2200;
                    if($perimetro >= 57 && $perimetro < 58 ) $metros = 2500;
                    if($perimetro >= 58 && $perimetro < 59 ) $metros = 2800;
                    if($perimetro >= 59 && $perimetro < 60 ) $metros = 3000;
                    if($perimetro >= 60 && $perimetro < 61 ) $metros = 3300;
                    if($perimetro >= 61 && $perimetro < 62 ) $metros = 3700;
                    if($perimetro >= 62 && $perimetro < 63 ) $metros = 4100;
                    if($perimetro >= 63 && $perimetro < 64 ) $metros = 4600;
                    if($perimetro >= 64 && $perimetro < 65 ) $metros = 4800;
                    if($perimetro >= 65 && $perimetro < 66 ) $metros = 5000;
                    if($perimetro >= 66 && $perimetro < 67 ) $metros = 5300;
                    if($perimetro >= 67 && $perimetro < 68 ) $metros = 5600;
                    if($perimetro >= 68 && $perimetro <= 69 ) $metros = 6000;
                    if($perimetro >= 69 && $perimetro <= 70 ) $metros = 6400;
                    if($perimetro >= 70 && $perimetro <= 71 ) $metros = 6800;
                    if($perimetro >= 71 && $perimetro <= 72 ) $metros = 7200;
                

                    if($perimetro < 49){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                         Medida de perimetro inferior ao da bobine vazia.  </span>';  
                       }

                       if($perimetro > 71){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este perimetro.  </span>';  
                       }              
                      break;

                    
  
                case 'estrela':
                 
                    if($perimetro >= 64 && $perimetro < 65 ) $metros = 500;
                    if($perimetro >= 65.5 && $perimetro < 66 ) $metros = 800;
                    if($perimetro >= 65 && $perimetro < 66 ) $metros = 1000;
                    if($perimetro >= 66 && $perimetro < 67 ) $metros = 1100;
                    if($perimetro >= 67 && $perimetro < 68 ) $metros = 1600;
                    if($perimetro >= 68 && $perimetro <= 69 ) $metros = 1800;
                    if($perimetro >= 69 && $perimetro <= 70 ) $metros = 2100;
                    if($perimetro >= 70 && $perimetro <= 71 ) $metros = 2300;
                    if($perimetro >= 71 && $perimetro <= 72 ) $metros = 2400;
                    if($perimetro >= 72 && $perimetro <= 73 ) $metros = 2900;
                    if($perimetro >= 73 && $perimetro <= 74 ) $metros = 3400;
                    if($perimetro >= 74 && $perimetro <= 75 ) $metros = 3700;
                    if($perimetro >= 75 && $perimetro <= 76 ) $metros = 4000;
                    if($perimetro >= 76 && $perimetro <= 77 ) $metros = 4300;
                    if($perimetro >= 77 && $perimetro <= 78 ) $metros = 4600;
                    if($perimetro >= 78 && $perimetro <= 79 ) $metros = 4900;
                    if($perimetro >= 79 && $perimetro <= 80 ) $metros = 5400;
                    if($perimetro >= 80 && $perimetro <= 81 ) $metros = 5900;
                    if($perimetro >= 81 && $perimetro <= 82 ) $metros = 6400;
                    if($perimetro >= 82 && $perimetro <= 83 ) $metros = 6900;
                    if($perimetro >= 83 && $perimetro <= 84 ) $metros = 7400;
                    if($perimetro >= 84 && $perimetro <= 85 ) $metros = 8000;
                

                    if($perimetro < 62){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                         Medida de perimetro inferior ao da bobine vazia.  </span>';  
                       }

                       if($perimetro > 85){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este perimetro.  </span>';  
                       }             
                       break;

                       default :

                       $erro = true;
                       $sucesso = false;
                       $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este diametro.  </span>';             
                        
         
         
                         break;
  
               
            }





            break;// break de case 0.80

             // =========================================================================================================
        // ======================================== 1.13 ===============================================================
        case '1.13':
           



            switch ($bobine) {

                case 'flynca':

                    if($perimetro >= 79.5 && $perimetro < 81 ) $metros = 300;
                    if($perimetro >= 81 && $perimetro < 82 ) $metros = 750;
                    if($perimetro >= 82 && $perimetro < 82.5 ) $metros = 900;
                    if($perimetro >= 82.5 && $perimetro < 83 ) $metros = 1100;
                    if($perimetro >= 83 && $perimetro < 83.5 ) $metros = 1200;
                    if($perimetro >= 83.5 && $perimetro <= 84 ) $metros = 1400;
                    if($perimetro > 84 && $perimetro < 85 ) $metros = 1600;
                    if($perimetro >= 85 && $perimetro < 85.5 ) $metros = 1900;
                    if($perimetro >= 85.5 && $perimetro < 86 ) $metros = 2100;
                    if($perimetro >= 86 && $perimetro < 87 ) $metros = 2400;
                    if($perimetro >= 87 && $perimetro < 88 ) $metros = 2800;
                    if($perimetro >= 88 && $perimetro < 89 ) $metros = 3100;
                    if($perimetro >= 89 && $perimetro < 90 ) $metros = 3600;
                    if($perimetro >= 90 && $perimetro < 91 ) $metros = 4100;
                    if($perimetro >= 91 && $perimetro < 92 ) $metros = 4500;
                    if($perimetro >= 92 && $perimetro < 93 ) $metros = 5100;
                    if($perimetro >= 93 && $perimetro < 94 ) $metros = 5700;
                    if($perimetro >= 94 && $perimetro < 95 ) $metros = 6300;
                   

                    if($perimetro < 79.5){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                         Medida de perimetro inferior ao da bobine vazia.  </span>';  
                       }

                       if($perimetro > 95){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este perimetro.  </span>';  
                       }
                    
                    
                     break;
                
                case 'brondel':

                  
                    if($perimetro >= 60 && $perimetro < 60.5 ) $metros = 100;
                    if($perimetro >= 60.5 && $perimetro < 61 ) $metros = 300;
                    if($perimetro >= 61 && $perimetro < 61.5 ) $metros = 400;
                    if($perimetro >= 61.5 && $perimetro < 62 ) $metros =  450;
                    if($perimetro >= 62 && $perimetro < 62.5 ) $metros =  600;
                    if($perimetro >= 62.5 && $perimetro < 63.5 ) $metros = 800;
                    if($perimetro >= 64 && $perimetro < 64.5 ) $metros = 1000;
                    if($perimetro >= 64.5 && $perimetro < 65 ) $metros = 1050;
                    if($perimetro >= 65 && $perimetro < 65.5 ) $metros = 1100;
                    if($perimetro >= 65.5 && $perimetro < 66 ) $metros = 1200;
                    if($perimetro >= 66 && $perimetro < 67 ) $metros = 1300;
                    if($perimetro >= 67 && $perimetro < 68 ) $metros = 1500;
                    if($perimetro >= 68 && $perimetro < 69 ) $metros = 1650;
                    if($perimetro >= 69 && $perimetro < 70 ) $metros = 1800;
                    if($perimetro >= 70 && $perimetro <= 72 ) $metros = 2100;
                    if($perimetro >= 72 && $perimetro <= 74 ) $metros = 2500;
                   

                    if($perimetro < 57){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                         Medida de perimetro inferior ao da bobine vazia.  </span>';  
                       }

                       if($perimetro > 74){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este perimetro.  </span>';  
                       }
                    
                    
                     break;
  
                case 'verdes':
                      if($perimetro >= 52.5 && $perimetro < 53 ) $metros = 200;
                      if($perimetro >= 53 && $perimetro < 54 ) $metros = 400;
                      if($perimetro >= 54 && $perimetro < 55 ) $metros = 500;
                      if($perimetro >= 55 && $perimetro < 56 ) $metros = 600;
                      if($perimetro >= 56 && $perimetro < 57 ) $metros = 700;
                      if($perimetro >= 57 && $perimetro < 58 ) $metros = 800;
                      if($perimetro >= 58 && $perimetro < 59 ) $metros = 1100;
                      if($perimetro >= 59 && $perimetro < 60 ) $metros = 1300;
                      if($perimetro >= 60 && $perimetro < 61 ) $metros = 1500;
                      if($perimetro >= 61 && $perimetro < 62 ) $metros = 1650;
                      if($perimetro >= 62 && $perimetro < 63 ) $metros = 1750;
                      if($perimetro >= 63 && $perimetro < 64 ) $metros = 1900;
                      if($perimetro >= 64 && $perimetro < 65 ) $metros = 2100;
                      if($perimetro >= 65 && $perimetro < 66 ) $metros = 2300;
                      if($perimetro >= 66 && $perimetro < 67 ) $metros = 2500;
                      if($perimetro >= 67 && $perimetro < 68 ) $metros = 2750;
                      if($perimetro >= 68 && $perimetro <= 69 ) $metros = 3000;
                      if($perimetro >= 69 && $perimetro <= 70 ) $metros = 3150;
                      if($perimetro >= 70 && $perimetro <= 71 ) $metros = 3300;
                      if($perimetro >= 71 && $perimetro <= 72 ) $metros = 3450;
                      if($perimetro >= 72 && $perimetro <= 73 ) $metros = 3600;
                      if($perimetro >= 73 && $perimetro <= 74 ) $metros = 3750;
                      if($perimetro >= 74 && $perimetro <= 75 ) $metros = 3850;
                      if($perimetro >= 75 && $perimetro <= 76 ) $metros = 4000;
                      if($perimetro >= 76 && $perimetro <= 77 ) $metros = 4250;
                      if($perimetro >= 77 && $perimetro <= 78 ) $metros = 4500;
                      if($perimetro >= 78 && $perimetro <= 79 ) $metros = 4750;
                      if($perimetro >= 79 && $perimetro <= 80 ) $metros = 5000;
                      if($perimetro == 82  ) $metros = 5300;
                      if($perimetro == 84.5  ) $metros = 5600;
                      if($perimetro == 87.5  ) $metros = 6500;
                      if($perimetro == 86  ) $metros = 6800;
                      if($perimetro == 86  ) $metros = 6800;
  
                      if($perimetro < 51.5){
                          $erro = true;
                          $sucesso = false;
                          $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                           Medida de perimetro inferior ao da bobine vazia.  </span>';  
                         }
  
                         if($perimetro > 86){
                          $erro = true;
                          $sucesso = false;
                          $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                          Ainda não existem dados com este perimetro.  </span>';  
                         }
                  break;
  
                  case 'redondas':
                    if($perimetro >= 51.5 && $perimetro < 52.5 ) $metros = 500;
                    if($perimetro >= 52.5 && $perimetro < 53 ) $metros = 600;
                    if($perimetro >= 53 && $perimetro < 54 ) $metros = 700;
                    if($perimetro >= 54 && $perimetro < 55 ) $metros = 800;
                    if($perimetro >= 55 && $perimetro < 56 ) $metros = 900;
                    if($perimetro >= 56 && $perimetro < 57 ) $metros = 1100;
                    if($perimetro >= 57 && $perimetro < 58 ) $metros = 1300;
                    if($perimetro >= 58 && $perimetro < 59 ) $metros = 1500;
                    if($perimetro >= 59 && $perimetro < 60 ) $metros = 1700;
                    if($perimetro >= 60 && $perimetro < 61 ) $metros = 1900;
                    if($perimetro >= 61 && $perimetro < 62 ) $metros = 2100;
                    if($perimetro >= 62 && $perimetro < 63 ) $metros = 2200;
                    if($perimetro >= 63 && $perimetro < 64 ) $metros = 2350;
                    if($perimetro >= 64 && $perimetro < 65 ) $metros = 2500;
                    if($perimetro >= 65 && $perimetro < 66 ) $metros = 2650;
                    if($perimetro >= 66 && $perimetro < 67 ) $metros = 2800;
                    if($perimetro >= 67 && $perimetro < 68 ) $metros = 3000;
                    if($perimetro >= 68 && $perimetro <= 69 ) $metros = 3250;
                    if($perimetro >= 69 && $perimetro <= 70 ) $metros = 3500;
                    if($perimetro >= 70 && $perimetro <= 71 ) $metros = 3800;
                    if($perimetro >= 71 && $perimetro <= 72 ) $metros = 4200;
                    if($perimetro >= 72 && $perimetro <= 73 ) $metros = 4350;
                    if($perimetro >= 73 && $perimetro <= 74 ) $metros = 4500;
                    if($perimetro >= 74 && $perimetro <= 75 ) $metros = 4650;
                    if($perimetro >= 75 && $perimetro <= 76 ) $metros = 4800;
                    if($perimetro >= 76 && $perimetro <= 77 ) $metros = 5000;
                

                    if($perimetro < 49){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                         Medida de perimetro inferior ao da bobine vazia.  </span>';  
                       }

                       if($perimetro > 77){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este perimetro.  </span>';  
                       }      
                         break;
  
                  case 'finas':
                    if($perimetro >= 51.5 && $perimetro < 52.5 ) $metros = 400;
                    if($perimetro >= 52.5 && $perimetro < 53 ) $metros = 500;
                    if($perimetro >= 53 && $perimetro < 54 ) $metros = 600;
                    if($perimetro >= 54 && $perimetro < 55 ) $metros = 750;
                    if($perimetro >= 55 && $perimetro < 56 ) $metros = 900;
                    if($perimetro >= 56 && $perimetro < 57 ) $metros = 1050;
                    if($perimetro >= 57 && $perimetro < 58 ) $metros = 1200;
                    if($perimetro >= 58 && $perimetro < 59 ) $metros = 1350;
                    if($perimetro >= 59 && $perimetro < 60 ) $metros = 1500;
                    if($perimetro >= 60 && $perimetro < 61 ) $metros = 1650;
                    if($perimetro >= 61 && $perimetro < 62 ) $metros = 1900;
                    if($perimetro >= 62 && $perimetro < 63 ) $metros = 2000;
                    if($perimetro >= 63 && $perimetro < 64 ) $metros = 2200;
                    if($perimetro >= 64 && $perimetro < 65 ) $metros = 2400;
                    if($perimetro >= 65 && $perimetro < 66 ) $metros = 2600;
                    if($perimetro >= 66 && $perimetro < 67 ) $metros = 2800;
                    if($perimetro >= 67 && $perimetro < 68 ) $metros = 3000;
                    if($perimetro >= 68 && $perimetro <= 69 ) $metros = 3250;
                    if($perimetro >= 69 && $perimetro <= 70 ) $metros = 3500;
                    if($perimetro >= 70 && $perimetro <= 71 ) $metros = 3650;
                    if($perimetro >= 71 && $perimetro <= 72 ) $metros = 3900;
                    if($perimetro >= 72 && $perimetro <= 73 ) $metros = 4050;
                    if($perimetro >= 73 && $perimetro <= 74 ) $metros = 4200;
                    if($perimetro >= 74 && $perimetro <= 75 ) $metros = 4350;
                    if($perimetro >= 75 && $perimetro <= 76 ) $metros = 4500;
                    if($perimetro >= 76 && $perimetro <= 77 ) $metros = 4600;
                

                    if($perimetro < 49){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                         Medida de perimetro inferior ao da bobine vazia.  </span>';  
                       }

                       if($perimetro > 77){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este perimetro.  </span>';  
                       }              
                      break;
  
                case 'estrela':
                 
                    if($perimetro >= 64 && $perimetro < 65 ) $metros = 100;
                    if($perimetro >= 65.5 && $perimetro < 66 ) $metros = 200;
                    if($perimetro >= 65 && $perimetro < 66 ) $metros = 400;
                    if($perimetro >= 66 && $perimetro < 67 ) $metros = 600;
                    if($perimetro >= 67 && $perimetro < 68 ) $metros = 800;
                    if($perimetro >= 68 && $perimetro <= 69 ) $metros = 1000;
                    if($perimetro >= 69 && $perimetro <= 70 ) $metros = 1100;
                    if($perimetro >= 70 && $perimetro <= 71 ) $metros = 1300;
                    if($perimetro >= 71 && $perimetro <= 72 ) $metros = 1450;
                    if($perimetro >= 72 && $perimetro <= 73 ) $metros = 1600;
                    if($perimetro >= 73 && $perimetro <= 74 ) $metros = 1800;
                    if($perimetro >= 74 && $perimetro <= 75 ) $metros = 2000;
                    if($perimetro >= 75 && $perimetro <= 76 ) $metros = 2200;
                    if($perimetro >= 76 && $perimetro <= 77 ) $metros = 2300;
                    if($perimetro >= 77 && $perimetro <= 78 ) $metros = 2500;
                    if($perimetro >= 78 && $perimetro <= 79 ) $metros = 2800;
                    if($perimetro >= 79 && $perimetro <= 80 ) $metros = 3000;
                    if($perimetro >= 80 && $perimetro <= 81 ) $metros = 3200;
                    if($perimetro >= 81 && $perimetro <= 82 ) $metros = 3400;
                    if($perimetro >= 82 && $perimetro <= 83 ) $metros = 3600;
                    if($perimetro >= 83 && $perimetro <= 84 ) $metros = 3800;
                    if($perimetro >= 84 && $perimetro <= 85 ) $metros = 4000;
                

                    if($perimetro < 62){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                         Medida de perimetro inferior ao da bobine vazia.  </span>';  
                       }

                       if($perimetro > 85){
                        $erro = true;
                        $sucesso = false;
                        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                        Ainda não existem dados com este perimetro.  </span>';  
                       }             
                   break;

                   default :

                   $erro = true;
                   $sucesso = false;
                   $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
                    Ainda não existem dados com este diametro.  </span>';             
     
                    break;
  
               
            }






            break;// break de case 1.13

            default :

            $erro = true;
            $sucesso = false;
            $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3">
             Ainda não existem dados com este diametro.  </span>';             
             

          break;

             // =========================================================================================================
        // ======================================== 1.23 ===============================================================
       
            
    }
   


if($erro == true && $sucesso == false){

    
    echo '<div class="alert alert-danger container text-center sombra">'.$mensagem.'</div>  ';
  
  
   }else{
       echo '<div class="container alert alert-success text-center sombra">
  <i class="fas fa-smile-wink h1"> </i>
  <p class=" h3 text-warning"> Bobine: '. $bobine .' com fio de Diametro: <span class="text-primary"> '. $diametro  . '</span> </p>
   &nbsp <span class="h4"> Com o perimetro de ' .$perimetro . ' centimetros, tem aproximadamente '. $metros . ' metros<br>
  </span>
  
  </div>
  ' ;
   }//fim erro
  
  }//fim do request
  
    
  
  
  ?>


<form action="?a=bobines" method="post" class="p-4 border rounded-3 shadow-lg bg-light">

    <div class="text-center mb-5">
        <h2 class="text-primary fw-bold">Calcular Restos de Cobre</h2>
        <img src="../images/bobine_1.png" alt="Imagem de uma bobine" class="img-fluid my-3" style="max-height: 150px; border-radius: 8px;">
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <label for="bobine" class="form-label text-secondary fw-semibold">Bobine:</label>
            <select class="form-select form-select-lg" name="bobine" id="bobine" aria-label="Seleção do tipo de bobine">
                <option value="flynca">Flynca</option>
                <option value="brondel">Brondel</option>
                <option value="verdes">Verdes e pretas queeins</option>
                <option value="redondas">Borda redonda queeins</option>
                <option value="finas">Pretas mais finas queeins</option>
                <option value="estrela">Estrela queeins</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="diametro" class="form-label text-secondary fw-semibold">Diâmetro de fio:</label>
            <select class="form-select form-select-lg" name="diametro" id="diametro" aria-label="Seleção do diâmetro de fio">
                <option value="0.64">0.64</option>
                <option value="0.80">0.80</option>
                <option value="1.13">1.13</option>
            </select>
        </div>

        <div class="col-md-4">
            <label for="perimetro" class="form-label text-secondary fw-semibold">Perímetro em centímetros:</label>
            <div class="input-group input-group-lg">
                <span class="input-group-text bg-info text-white">
                    <i class="fas fa-undo me-2"></i> Perímetro
                </span>
                <input type="number" name="perimetro" id="perimetro" title="Perimetro em centímetros"
                       class="form-control" placeholder="0.0" min="0" step="0.1" required
                       value="<?php if($_SERVER['REQUEST_METHOD'] == 'POST' && $erro) echo htmlspecialchars($perimetro); ?>">
            </div>
            <div class="form-text">Insira o valor em centímetros (ex: 15.5)</div>
        </div>

    </div>

    <hr class="my-5">

    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
        <button type="submit" class="btn btn-success btn-lg px-5">
            <i class="fas fa-search-plus me-2"></i> Verificar
        </button>
        <a href="?a=inicio" class="btn btn-secondary btn-lg px-5">
            <i class="fas fa-window-close me-2"></i> Cancelar
        </a>
    </div>

</form>