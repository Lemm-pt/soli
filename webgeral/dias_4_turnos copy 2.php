<?php
// Verificar a sessão
if(!isset($_SESSION['a'])){
    exit();
}

// Inicializar variáveis
$erro = false;
$sucesso = true;
$mensagem = '';
$data_inserida = '';
$turno = '';

// Validação dos dados
if (isset($_POST['data']) && $_POST['data'] != '') {
    $data_inserida = $_POST['data'];
} else {
    $erro = true;
    $sucesso = false;
    $mensagem = '<i class="fas fa-calendar-times fa-2x mb-3"></i><br><span class="h4">Por favor, selecione uma data.</span>';
}

if (isset($_POST['turnos']) && $_POST['turnos'] != '') {
    $turno = $_POST['turnos'];
} else {
    $erro = true;
    $sucesso = false;
    $mensagem = '<i class="fas fa-clipboard-list fa-2x mb-3"></i><br><span class="h4">Turno não selecionado.</span>';
}

// Lógica de cálculo (mantida igual)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // ... (todo o código de cálculo permanece igual)
    // Apenas copie e cole a lógica existente aqui



        $dia_1 = 1 * 86400;
      $dia_2 = 2 * 86400;
      $dia_3 = 3 * 86400;
      $dia_4 = 4 * 86400;
      $dia_5 = 5 * 86400;

  $total_3_turnos = 2073600;
 
   $b_inicio   = 1593907200;
   $a_inicio   = 1595462400;
   $c_inicio   = 1594425600;
   $d_inicio   = 1594944000;

   $timestamp = strtotime($data_inserida);


$inicio_folga_tarde_b = $b_inicio + 518400;
$inicio_turno_manha_b = $b_inicio + 691200;
$inicio_folga_manha_b = $b_inicio + 1209600;
$inicio_turno_noite_b = $b_inicio + 1382400;
$inicio_folga_noite_b = $b_inicio + 1900800 ;

$inicio_folga_tarde_c = $c_inicio + 518400;
$inicio_turno_manha_c = $c_inicio + 691200;
$inicio_folga_manha_c = $c_inicio + 1209600;
$inicio_turno_noite_c = $c_inicio + 1382400;
$inicio_folga_noite_c = $c_inicio + 1900800;

$inicio_folga_tarde_d = $d_inicio + 518400;
$inicio_turno_manha_d = $d_inicio + 691200;
$inicio_folga_manha_d = $d_inicio + 1209600;
$inicio_turno_noite_d = $d_inicio + 1382400;
$inicio_folga_noite_d = $d_inicio + 1900800;

$inicio_folga_tarde_a = $a_inicio + 518400;
$inicio_turno_manha_a = $a_inicio + 691200;
$inicio_folga_manha_a = $a_inicio + 1209600;
$inicio_turno_noite_a = $a_inicio + 1382400;
$inicio_folga_noite_a = $a_inicio + 1900800;

$folga = 0;
$trabalho = 0;

for ($i=0; $i < 200; $i++) { 

      //   ================================================= b       ===================================================================================


      if ($timestamp >= $b_inicio && $timestamp < $inicio_folga_tarde_b  && $turno == 'b' ) {

              if($timestamp >= $b_inicio && $timestamp < $b_inicio + $dia_1 ){
                $dia = 1;
                $trabalho = 1;
               
              }

              if($timestamp >= $b_inicio + $dia_1 && $timestamp < $b_inicio + $dia_2 ){
                $dia = 2;
                $trabalho = 2;
               
              }

              if($timestamp >= $b_inicio  + $dia_2 && $timestamp < $b_inicio + $dia_3 ){
                $dia = 3;
                $trabalho = 3;
              
              }

              if($timestamp >= $b_inicio  + $dia_3 && $timestamp < $b_inicio + $dia_4 ){
                $dia = 4;
                $trabalho = 4;
              
              }

              if($timestamp >= $b_inicio  + $dia_4 && $timestamp < $b_inicio + $dia_5 ){
                $dia = 5;
                $trabalho = 5;
               
              }

              if($timestamp >= $b_inicio + $dia_5 && $timestamp < $inicio_folga_tarde_b){
                $dia = 6;
                $trabalho = 6;
               
              }


         
        $rotacao = ' Tarde';
      
      }

      if ($timestamp >= $inicio_folga_tarde_b   && $timestamp < $inicio_turno_manha_b  && $turno == 'b' ) {


        if($timestamp >= $inicio_folga_tarde_b && $timestamp < $inicio_folga_tarde_b + $dia_1 ){
          $dia = 1;
         
          $folga = 1;
        }

        if($timestamp >= $inicio_folga_tarde_b + $dia_1 && $timestamp < $inicio_folga_tarde_b + $dia_2 ){
          $dia = 2;
          $folga = 2;
        }
         
        $rotacao = ' Folga depois de fazer Tarde';
       
      }

      if ($timestamp >= $inicio_turno_manha_b  && $timestamp < $inicio_folga_manha_b && $turno == 'b' ) {


        if($timestamp >= $inicio_turno_manha_b && $timestamp < $inicio_turno_manha_b + $dia_1 ){
          $dia = 1;
          $trabalho = 1;
         
        }

        if($timestamp >= $inicio_turno_manha_b + $dia_1 && $timestamp < $inicio_turno_manha_b + $dia_2 ){
          $dia = 2;
          $trabalho = 2;
         
        }

        if($timestamp >= $inicio_turno_manha_b  + $dia_2 && $timestamp < $inicio_turno_manha_b + $dia_3 ){
          $dia = 3;
          $trabalho = 3;
        
        }

        if($timestamp >= $inicio_turno_manha_b  + $dia_3 && $timestamp < $inicio_turno_manha_b + $dia_4 ){
          $dia = 4;
          $trabalho = 4;
       
        }

        if($timestamp >= $inicio_turno_manha_b  + $dia_4 && $timestamp < $inicio_turno_manha_b + $dia_5 ){
          $dia = 5;
          $trabalho = 5;
        
        }

        if($timestamp >= $inicio_turno_manha_b + $dia_5 && $timestamp < $inicio_folga_manha_b ){
          $dia = 6;
          $trabalho = 6;
         
        }
         
        $rotacao = ' Manhã';
      }

      if ($timestamp >= $inicio_folga_manha_b  && $timestamp < $inicio_turno_noite_b && $turno == 'b' ) {

        if($timestamp >= $inicio_folga_manha_b && $timestamp < $inicio_folga_manha_b + $dia_1 ){
          $dia = 1;
          $folga = 1;
        }

        if($timestamp >= $inicio_folga_manha_b + $dia_1 && $timestamp < $inicio_folga_manha_b + $dia_2 ){
          $dia = 2;
          $folga = 2;
        }
         
        $rotacao = ' Folga depois de fazer Manhã';
      }

      if ($timestamp >= $inicio_turno_noite_b  && $timestamp < $inicio_folga_noite_b  && $turno == 'b' ) {


        if($timestamp >= $inicio_turno_noite_b && $timestamp < $inicio_turno_noite_b + $dia_1 ){
          $dia = 1;
          $trabalho = 1;
         
        }

        if($timestamp >= $inicio_turno_noite_b + $dia_1 && $timestamp < $inicio_turno_noite_b + $dia_2 ){
          $dia = 2;
          $trabalho = 2;
         
        }

        if($timestamp >= $inicio_turno_noite_b  + $dia_2 && $timestamp < $inicio_turno_noite_b + $dia_3 ){
          $dia = 3;
          $trabalho = 3;
         
        }

        if($timestamp >= $inicio_turno_noite_b  + $dia_3 && $timestamp < $inicio_turno_noite_b + $dia_4 ){
          $dia = 4;
          $trabalho = 4;
         
        }

        if($timestamp >= $inicio_turno_noite_b  + $dia_4 && $timestamp < $inicio_turno_noite_b + $dia_5 ){
          $dia = 5;
          $trabalho = 5;
         
        }

        if($timestamp >= $inicio_turno_noite_b + $dia_5 && $timestamp < $inicio_folga_noite_b ){
          $dia = 6;
          $trabalho = 6;
          
        }
         
        $rotacao = ' Noite';
      }

      if ($timestamp >= $inicio_folga_noite_b  && $timestamp <  $inicio_folga_noite_b + 172800 && $turno == 'b' ) {

        if($timestamp >= $inicio_folga_noite_b && $timestamp < $inicio_folga_noite_b + $dia_1 ){
          $dia = 1;
          $folga = 1;
        }

        if($timestamp >= $inicio_folga_noite_b + $dia_1 && $timestamp < $inicio_folga_noite_b + $dia_2 ){
          $dia = 2;
          $folga = 2;
         
        }
         
        $rotacao = ' Folga depois de fazer Noite';
      }

     //   ================================================= C       ===================================================================================


     if ($timestamp >= $c_inicio && $timestamp < $inicio_folga_tarde_c && $turno == 'c' ) {

      if($timestamp >= $c_inicio && $timestamp < $c_inicio + $dia_1 ){
        $dia = 1;
        $trabalho = 1;
      }

      if($timestamp >= $c_inicio + $dia_1 && $timestamp < $c_inicio + $dia_2 ){
        $dia = 2;
        $trabalho = 2;
      }

      if($timestamp >= $c_inicio  + $dia_2 && $timestamp < $c_inicio + $dia_3 ){
        $dia = 3;
        $trabalho = 3;
      }

      if($timestamp >= $c_inicio  + $dia_3 && $timestamp < $c_inicio + $dia_4 ){
        $dia = 4;
        $trabalho = 4;
      }

      if($timestamp >= $c_inicio  + $dia_4 && $timestamp < $c_inicio + $dia_5 ){
        $dia = 5;
        $trabalho = 5;
      }

      if($timestamp >= $c_inicio + $dia_5 && $timestamp < $inicio_folga_tarde_c){
        $dia = 6;
        $trabalho = 6;
      }
         
      $rotacao = ' Tarde';
    }

    if ($timestamp >= $inicio_folga_tarde_c   && $timestamp < $inicio_turno_manha_c  && $turno == 'c' ) {

      if($timestamp >= $inicio_folga_tarde_c && $timestamp < $inicio_folga_tarde_c + $dia_1 ){
        $dia = 1;
        $folga = 1;
      }

      if($timestamp >= $inicio_folga_tarde_c + $dia_1 && $timestamp < $inicio_folga_tarde_c + $dia_2 ){
        $dia = 2;
        $folga = 2;
      }
       
      $rotacao = ' Folga depois de fazer Tarde';
    }

    if ($timestamp >= $inicio_turno_manha_c  && $timestamp < $inicio_folga_manha_c && $turno == 'c' ) {



        if($timestamp >= $inicio_turno_manha_c && $timestamp < $inicio_turno_manha_c + $dia_1 ){
          $dia = 1;
          $trabalho = 1;
        }

        if($timestamp >= $inicio_turno_manha_c + $dia_1 && $timestamp < $inicio_turno_manha_c + $dia_2 ){
          $dia = 2;
          $trabalho = 2;
        }

        if($timestamp >= $inicio_turno_manha_c  + $dia_2 && $timestamp < $inicio_turno_manha_c + $dia_3 ){
          $dia = 3;
          $trabalho = 3; 
        }

        if($timestamp >= $inicio_turno_manha_c  + $dia_3 && $timestamp < $inicio_turno_manha_c + $dia_4 ){
          $dia = 4;
          $trabalho = 4;
        }

        if($timestamp >= $inicio_turno_manha_c  + $dia_4 && $timestamp < $inicio_turno_manha_c + $dia_5 ){
          $dia = 5;
          $trabalho = 5;
        }

        if($timestamp >= $inicio_turno_manha_c + $dia_5 && $timestamp < $inicio_folga_manha_c){
          $dia = 6;
          $trabalho = 6;
        }
       

      $rotacao = ' Manhã';
    }

    if ($timestamp >= $inicio_folga_manha_c  && $timestamp < $inicio_turno_noite_c && $turno == 'c' ) {


      if($timestamp >= $inicio_folga_manha_c && $timestamp < $inicio_folga_manha_c + $dia_1 ){
        $dia = 1;
        $folga = 1;
      }

      if($timestamp >= $inicio_folga_manha_c + $dia_1 && $timestamp < $inicio_folga_manha_c + $dia_2 ){
        $dia = 2;
        $folga = 2;
      }
       
      $rotacao = ' Folga depois de fazer Manhã';
    }

    if ($timestamp >= $inicio_turno_noite_c  && $timestamp < $inicio_folga_noite_c  && $turno == 'c' ) {


      if($timestamp >= $inicio_turno_noite_c && $timestamp < $inicio_turno_noite_c + $dia_1 ){
        $dia = 1;
        $trabalho = 1;
      }

      if($timestamp >= $inicio_turno_noite_c + $dia_1 && $timestamp < $inicio_turno_noite_c + $dia_2 ){
        $dia = 2;
        $trabalho = 2;
      }

      if($timestamp >= $inicio_turno_noite_c  + $dia_2 && $timestamp < $inicio_turno_noite_c + $dia_3 ){
        $dia = 3;
        $trabalho = 3;
      }

      if($timestamp >= $inicio_turno_noite_c  + $dia_3 && $timestamp < $inicio_turno_noite_c + $dia_4 ){
        $dia = 4;
        $trabalho = 4;
      }

      if($timestamp >= $inicio_turno_noite_c  + $dia_4 && $timestamp < $inicio_turno_noite_c + $dia_5 ){
        $dia = 5;
        $trabalho = 5;
      }

      if($timestamp >= $inicio_turno_noite_c + $dia_5 && $timestamp < $inicio_folga_noite_c ){
        $dia = 6;
        $trabalho = 6;
      }


       
      $rotacao = ' Noite';
    }

    if ($timestamp >= $inicio_folga_noite_c  && $timestamp <  $inicio_folga_noite_c + 172800 && $turno == 'c' ) {


      if($timestamp >= $inicio_folga_noite_c && $timestamp < $inicio_folga_noite_c + $dia_1 ){
        $dia = 1;
        $folga = 1;
      }

      if($timestamp >= $inicio_folga_noite_c + $dia_1 && $timestamp < $inicio_folga_noite_c + $dia_2 ){
        $dia = 2;
        $folga = 2;
      }
       
      $rotacao = ' Folga depois de fazer Noite';
    }


         //   ================================================= d       ===================================================================================


         if ($timestamp >= $d_inicio && $timestamp < $inicio_folga_tarde_d && $turno == 'd' ) {

          if($timestamp >= $d_inicio && $timestamp < $d_inicio + $dia_1 ){
            $dia = 1;
            $trabalho = 1;
          }

          if($timestamp >= $d_inicio + $dia_1 && $timestamp < $d_inicio + $dia_2 ){
            $dia = 2;
            $trabalho = 2;
          }

          if($timestamp >= $d_inicio  + $dia_2 && $timestamp < $d_inicio + $dia_3 ){
            $dia = 3;
            $trabalho = 3;
          }

          if($timestamp >= $d_inicio  + $dia_3 && $timestamp < $d_inicio + $dia_4 ){
            $dia = 4;
            $trabalho = 4;
          }

          if($timestamp >= $d_inicio  + $dia_4 && $timestamp < $d_inicio + $dia_5 ){
            $dia = 5;
            $trabalho = 5;
          }

          if($timestamp >= $d_inicio + $dia_5 && $timestamp < $inicio_folga_tarde_d){
            $dia = 6;
            $trabalho = 6;
          }
         
          $rotacao = ' Tarde';
        }
    
        if ($timestamp >= $inicio_folga_tarde_d   && $timestamp < $inicio_turno_manha_d  && $turno == 'd' ) {

          if($timestamp >= $inicio_folga_tarde_d && $timestamp < $inicio_folga_tarde_d + $dia_1 ){
            $dia = 1;
            $folga = 1;
          }
  
          if($timestamp >= $inicio_folga_tarde_d + $dia_1 && $timestamp < $inicio_folga_tarde_d + $dia_2 ){
            $dia = 2;
            $folga = 2;
          }
           
          $rotacao = ' Folga depois de fazer Tarde';
        }
    
        if ($timestamp >= $inicio_turno_manha_d  && $timestamp < $inicio_folga_manha_d && $turno == 'd' ) {

          
        if($timestamp >= $inicio_turno_manha_d && $timestamp < $inicio_turno_manha_d + $dia_1 ){
          $dia = 1;
          $trabalho = 1;
        }

        if($timestamp >= $inicio_turno_manha_d + $dia_1 && $timestamp < $inicio_turno_manha_d + $dia_2 ){
          $dia = 2;
          $trabalho = 2;
        }

        if($timestamp >= $inicio_turno_manha_d  + $dia_2 && $timestamp < $inicio_turno_manha_d + $dia_3 ){
          $dia = 3;
          $trabalho = 3;
        }

        if($timestamp >= $inicio_turno_manha_d  + $dia_3 && $timestamp < $inicio_turno_manha_d + $dia_4 ){
          $dia = 4;
          $trabalho = 4;
        }

        if($timestamp >= $inicio_turno_manha_d  + $dia_4 && $timestamp < $inicio_turno_manha_d + $dia_5 ){
          $dia = 5;
          $trabalho = 5;
        }

        if($timestamp >= $inicio_turno_manha_d + $dia_5 && $timestamp < $inicio_folga_manha_d){
          $dia = 6;
          $trabalho = 6;
        }

           
          $rotacao = ' Manhã';
        }
    
        if ($timestamp >= $inicio_folga_manha_d  && $timestamp < $inicio_turno_noite_d && $turno == 'd' ) {

          if($timestamp >= $inicio_folga_manha_d && $timestamp < $inicio_folga_manha_d + $dia_1 ){
            $dia = 1;
            $folga = 1;
          }
  
          if($timestamp >= $inicio_folga_manha_d + $dia_1 && $timestamp < $inicio_folga_manha_d + $dia_2 ){
            $dia = 2;
            $folga = 2;
          }

           
          $rotacao = ' Folga depois de fazer Manhã';
        }
    
        if ($timestamp >= $inicio_turno_noite_d  && $timestamp < $inicio_folga_noite_d  && $turno == 'd' ) {


          if($timestamp >= $inicio_turno_noite_d && $timestamp < $inicio_turno_noite_d + $dia_1 ){
            $dia = 1;
            $trabalho = 1;
          }
    
          if($timestamp >= $inicio_turno_noite_d + $dia_1 && $timestamp < $inicio_turno_noite_d + $dia_2 ){
            $dia = 2;
            $trabalho = 2;
          }
    
          if($timestamp >= $inicio_turno_noite_d  + $dia_2 && $timestamp < $inicio_turno_noite_d + $dia_3 ){
            $dia = 3;
            $trabalho = 3;
          }
    
          if($timestamp >= $inicio_turno_noite_d  + $dia_3 && $timestamp < $inicio_turno_noite_d + $dia_4 ){
            $dia = 4;
            $trabalho = 4;
          }
    
          if($timestamp >= $inicio_turno_noite_d  + $dia_4 && $timestamp < $inicio_turno_noite_d + $dia_5 ){
            $dia = 5;
            $trabalho = 5;
          }
    
          if($timestamp >= $inicio_turno_noite_d + $dia_5 && $timestamp < $inicio_folga_noite_d ){
            $dia = 6;
            $trabalho = 6;
          }


           
          $rotacao = ' Noite';
        }
    
        if ($timestamp >= $inicio_folga_noite_d  && $timestamp <  $inicio_folga_noite_d + 172800 && $turno == 'd' ) {



          if($timestamp >= $inicio_folga_noite_d && $timestamp < $inicio_folga_noite_d + $dia_1 ){
            $dia = 1;
            $folga = 1;
          }
  
          if($timestamp >= $inicio_folga_noite_d + $dia_1 && $timestamp < $inicio_folga_noite_d + $dia_2 ){
            $dia = 2;
            $folga = 2;
          }
           
          $rotacao = ' Folga depois de fazer Noite';
        }


            //   =================================================  a      ===================================================================================


            if ($timestamp >= $a_inicio && $timestamp < $inicio_folga_tarde_a && $turno == 'a' ) {


              if($timestamp >= $a_inicio && $timestamp < $a_inicio + $dia_1 ){
                $dia = 1;
                $trabalho = 1;
              }

              if($timestamp >= $a_inicio + $dia_1 && $timestamp < $a_inicio + $dia_2 ){
                $dia = 2;
                $trabalho = 2;
              }

              if($timestamp >= $a_inicio  + $dia_2 && $timestamp < $a_inicio + $dia_3 ){
                $dia = 3;
                $trabalho = 3;
              }

              if($timestamp >= $a_inicio  + $dia_3 && $timestamp < $a_inicio + $dia_4 ){
                $dia = 4;
                $trabalho = 4;
              }

              if($timestamp >= $a_inicio  + $dia_4 && $timestamp < $a_inicio + $dia_5 ){
                $dia = 5;
                $trabalho = 5;
              }

              if($timestamp >= $a_inicio + $dia_5 && $timestamp < $inicio_folga_tarde_a){
                $dia = 6;
                $trabalho = 6;
              }
         
              $rotacao = ' Tarde';
            }
        
            if ($timestamp >= $inicio_folga_tarde_a   && $timestamp < $inicio_turno_manha_a  && $turno == 'a' ) {

              if($timestamp >= $inicio_folga_tarde_a && $timestamp < $inicio_folga_tarde_a + $dia_1 ){
                $dia = 1;
                $folga = 1;
              }
      
              if($timestamp >= $inicio_folga_tarde_a + $dia_1 && $timestamp < $inicio_folga_tarde_a + $dia_2 ){
                $dia = 2;
                $folga = 2;
              }
               
              $rotacao = ' Folga depois de fazer Tarde';
           
            }
        
            if ($timestamp >= $inicio_turno_manha_a  && $timestamp < $inicio_folga_manha_a && $turno == 'a' ) {


              if($timestamp >= $inicio_turno_manha_a && $timestamp < $inicio_turno_manha_a + $dia_1 ){
                $dia = 1;
                $trabalho = 1;
              }
      
              if($timestamp >= $inicio_turno_manha_a + $dia_1 && $timestamp < $inicio_turno_manha_a + $dia_2 ){
                $dia = 2;
                $trabalho = 2;
              }
      
              if($timestamp >= $inicio_turno_manha_a  + $dia_2 && $timestamp < $inicio_turno_manha_a + $dia_3 ){
                $dia = 3;
                $trabalho = 3;
              }
      
              if($timestamp >= $inicio_turno_manha_a  + $dia_3 && $timestamp < $inicio_turno_manha_a + $dia_4 ){
                $dia = 4;
                $trabalho = 4;
              }
      
              if($timestamp >= $inicio_turno_manha_a  + $dia_4 && $timestamp < $inicio_turno_manha_a + $dia_5 ){
                $dia = 5;
                $trabalho = 5;
              }
      
              if($timestamp >= $inicio_turno_manha_a + $dia_5 && $timestamp < $inicio_folga_manha_a){
                $dia = 6;
                $trabalho = 6;
              }
               
              $rotacao = ' Manhã';
            }
        
            if ($timestamp >= $inicio_folga_manha_a  && $timestamp < $inicio_turno_noite_a && $turno == 'a' ) {


              if($timestamp >= $inicio_folga_manha_a && $timestamp < $inicio_folga_manha_a + $dia_1 ){
                $dia = 1;
                $folga = 1;
              }
      
              if($timestamp >= $inicio_folga_manha_a + $dia_1 && $timestamp < $inicio_folga_manha_a + $dia_2 ){
                $dia = 2;
                $folga = 2;
              }
               
              $rotacao = ' Folga depois de fazer Manhã';
            
            }
        
            if ($timestamp >= $inicio_turno_noite_a  && $timestamp < $inicio_folga_noite_a  && $turno == 'a' ) {



              if($timestamp >= $inicio_turno_noite_a && $timestamp < $inicio_turno_noite_a + $dia_1 ){
                $dia = 1;
                $trabalho = 1;
              }
        
              if($timestamp >= $inicio_turno_noite_a + $dia_1 && $timestamp < $inicio_turno_noite_a + $dia_2 ){
                $dia = 2;
                $trabalho = 2;
              }
        
              if($timestamp >= $inicio_turno_noite_a  + $dia_2 && $timestamp < $inicio_turno_noite_a + $dia_3 ){
                $dia = 3;
                $trabalho = 3;
              }
        
              if($timestamp >= $inicio_turno_noite_a  + $dia_3 && $timestamp < $inicio_turno_noite_a + $dia_4 ){
                $dia = 4;
                $trabalho = 4;
              }
        
              if($timestamp >= $inicio_turno_noite_a  + $dia_4 && $timestamp < $inicio_turno_noite_a + $dia_5 ){
                $dia = 5;
                $trabalho = 5;
              }
        
              if($timestamp >= $inicio_turno_noite_a + $dia_5 && $timestamp < $inicio_folga_noite_a ){
                $dia = 6;
                $trabalho = 6;
              }


               
              $rotacao = ' Noite';
            }
        
            if ($timestamp >= $inicio_folga_noite_a  && $timestamp < $inicio_folga_noite_a + 172800 && $turno == 'a' ) {


              if($timestamp >= $inicio_folga_noite_a && $timestamp < $inicio_folga_noite_a + $dia_1 ){
                $dia = 1;
                $folga = 1;
              }
      
              if($timestamp >= $inicio_folga_noite_a + $dia_1 && $timestamp < $inicio_folga_noite_a + $dia_2 ){
                $dia = 2;
                $folga = 2;
              }
               
              $rotacao = ' Folga depois de fazer Noite';
            
            }
    

    $b_inicio += $total_3_turnos;
    $a_inicio += $total_3_turnos;
    $c_inicio += $total_3_turnos;
    $d_inicio += $total_3_turnos;


$inicio_folga_tarde_b += $total_3_turnos;
$inicio_turno_manha_b += $total_3_turnos;
$inicio_folga_manha_b += $total_3_turnos;
$inicio_turno_noite_b += $total_3_turnos;
$inicio_folga_noite_b += $total_3_turnos;

$inicio_folga_tarde_c += $total_3_turnos;
$inicio_turno_manha_c += $total_3_turnos;
$inicio_folga_manha_c += $total_3_turnos;
$inicio_turno_noite_c += $total_3_turnos;
$inicio_folga_noite_c += $total_3_turnos;

$inicio_folga_tarde_d += $total_3_turnos;
$inicio_turno_manha_d += $total_3_turnos;
$inicio_folga_manha_d += $total_3_turnos;
$inicio_turno_noite_d += $total_3_turnos;
$inicio_folga_noite_d += $total_3_turnos;

$inicio_folga_tarde_a += $total_3_turnos;
$inicio_turno_manha_a += $total_3_turnos;
$inicio_folga_manha_a += $total_3_turnos;
$inicio_turno_noite_a += $total_3_turnos;
$inicio_folga_noite_a += $total_3_turnos;


}

if($erro == true && $sucesso == false){
    
  echo '<div class="alert alert-danger container text-center sombra">'.$mensagem.'</div>  ';


 }else{
     echo '<div class="container alert alert-success text-center sombra">';

     if ($rotacao == ' Manhã') {
         echo '<i class="fas fa-sad-cry h1"></i>';
     }
     if ($rotacao == ' Noite') {
      echo '<i class="fas fa-grimace h1"></i>';
  }
  if ($rotacao == ' Tarde') {
    echo '<i class="fas fa-angry h1"></i>';
 }
 if ($rotacao == ' Folga depois de fazer Manhã'  ||
     $rotacao == ' Folga depois de fazer Tarde'  ||
     $rotacao == ' Folga depois de fazer Noite'  
 ) {
  echo '<i class="fas fa-grin-stars h1"></i>';
}



echo '
<p class=" h3 text-primary"> '. $data_inserida .' &nbsp Turno: <span class="text-warning h2">'. strtoupper($turno ) .' </span> </p>
 &nbsp <span class="h4"> Neste dia está no ' .$dia . 'º dia de  '. $rotacao . '<br>
</span><br>

 <a href="?a=inicio"
 class="text-danger h3  ">
 <i class="fas fa-undo-alt h2"></i> &nbsp Voltar
</a>
</div>
' ;

?>

<div class="row">
  


</div>


<?php





  $month_name1  = '';

 

switch (substr($data_inserida, 5, 2)) {

  case '01':
    $month_name1 = 'Janeiro';
    break;

    case '02':
      $month_name1 = 'Fevereiro';
      break;

      case '03':
        $month_name1 = 'Março';
        break;

        case '04':
          $month_name1 = 'Abril';
          break;

          case '05':
            $month_name1 = 'Maio';
            break;

            case '06':
              $month_name1 = 'Junho';
              break;

              case '07':
                $month_name1 = 'Julho';
                break;

                case '08':
                  $month_name1 = 'Agosto';
                  break;

                  case '09':
                    $month_name1 = 'Setembro';
                    break;

                    case '10':
                      $month_name1 = 'Outubro';
                      break;

                      case '11':
                        $month_name1 = 'Novembro';
                        break;

                        case '12':
                          $month_name1 = 'Dezembro';
                          break;

  

}

 
 $month = "";
  if ($month == "" || $year == "") { $this_month =  substr($data_inserida, 5, 2); $month_name = $month_name1; $this_year = substr($data_inserida, 0, 4); } 
  else { $this_month = substr($data_inserida, 5, 2); $month_name = $month_name1; $this_year = substr($data_inserida, 0, 4); }  $last_month = $this_month - 1; $next_month = $this_month + 1; 
   if ($last_month == 12) $last_year = $this_year - 1; else $last_year = $this_year; 
   if ($next_month == 1) $next_year = $this_year + 1; 
   else $next_year = $this_year;
    echo " <p class=\"text-primary text-center mt-3 h3\"><B> $month_name1  $this_year</b></p><BR>\n" . " 

  <div class=\"text-center h6\">
        <span style=\" border: 2px solid #00f; font-size: 12px\" class=\"bg-danger pt-3 pb-3 pl-2 pr-2  \" width=\"50\">Dia </span>
        <span style=\" border: 2px solid #00f; font-size: 12px\" class=\"bg-success text-danger pt-3 pb-3 pl-1 pr-2 \">Folga </span>
        <span style=\" border: 2px solid #00f; font-size: 12px\" class=\"bg-warning pt-3  pb-3 pl-1 pr-1 text-dark \">Manhã </span>
        <span style=\" border: 2px solid #00f; font-size: 12px\" class=\"bg-primary pt-3 pb-3 pl-1 pr-2 text-dark \">Tarde </span>
        <span style=\" border: 2px solid #00f; font-size: 12px\" class=\"bg-secondary pt-3 pb-3 pl-1 pr-2 text-dark\">Noite </span>
  </div>
<br>

    <TABLE class=\"text-dark text-center h5 \" align=\"center\" border=\"2\" bordercolor=\"#0000ff\" cellpadding=\"5\" cellspacing=\"0\">\n" . 

    "<TR bgcolor=\"aquamarine\">\n" . "<TH width=\"50\">Dom</th>\n" . "<TH width=\"50\">Seg</th>\n" . 
    "<TH width=\"50\">Ter</th>\n" . "<TH width=\"50\">Qua</th>\n" . "<TH width=\"50\">Qui</th>\n" . 
    "<TH width=\"50\">Sex</th>\n" . "<TH width=\"50\">Sab</th>\n" . "</tr>\n"; 

     $first_day = date("w", mktime(0, 0, 0, $this_month, 1, $this_year)); 
     $total_days = date("t", mktime(0, 0, 0, $this_month, 1, $this_year)); 
      $week_num = 1; $day_num = 1;  
      
      while ($week_num <= 6) {
        
        echo "<TR>\n"; 

     for ( $i = 0; $i <= 6; $i++ ) { 

      if ($week_num == 1) { 
       if ($i < $first_day) $the_day = " "; 
        else if ($i == $first_day) { $the_day = 1; } } 
        else { 
         if ($the_day > $total_days){
          $the_day = " ";
          $bg = '';
         }  
        } 
     
        $cor = 'primary';


           if($the_day == substr($data_inserida, 8, 2)){
            $cor = 'light';
            $bg = 'danger';


            //////////////////////////////////////  folga //////////////////////////////////////////////////////

          }elseif($the_day == substr($data_inserida, 8, 2) + 1 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 8 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 9 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) - 8 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) - 7 && $folga == 1 ||

                  $the_day == substr($data_inserida, 8, 2)- 15 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 16 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 16 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 17 && $folga == 1 ||

                  $the_day == substr($data_inserida, 8, 2)+ 25 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 24 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 23 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 24 && $folga == 1 
                
                  ){

                    $cor = 'danger';
                    $bg = 'success';

                  }elseif($the_day == substr($data_inserida, 8, 2) - 1 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) - 2 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) - 3 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) - 4 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) - 5 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) - 6 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 18 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 19 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 20 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 21 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 22 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 23 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 25 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 26 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 27 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 28 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 29 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 30 && $folga == 1 
                
                  ){

                    if($rotacao == ' Folga depois de fazer Noite'){
                      $cor = 'dark'; 
                      $bg = 'secondary'; 
                    }elseif($rotacao == ' Folga depois de fazer Tarde'){
                      $cor = 'dark';
                      $bg = 'primary';  
                    }elseif($rotacao == ' Folga depois de fazer Manhã'){
                      $cor = 'dark';
                      $bg = 'warning';  
                    }


                  }elseif($the_day == substr($data_inserida, 8, 2) + 7 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 2 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 3 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 4 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 5 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 6 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 26 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 27 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 28 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 29 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 30 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 17 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 18 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 19 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 20 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 21 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 22 && $folga == 1 
                   
                
                  ){

                    if($rotacao == ' Folga depois de fazer Noite'){
                      $cor = 'dark'; 
                      $bg = 'primary'; 
                    }elseif($rotacao == ' Folga depois de fazer Tarde'){
                      $cor = 'dark';
                      $bg = 'warning';  
                    }elseif($rotacao == ' Folga depois de fazer Manhã'){
                      $cor = 'dark';
                      $bg = 'secondary';  
                    }


                  }elseif($the_day == substr($data_inserida, 8, 2) - 9 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) -10 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) -11 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) -12 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) -13 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2) -14 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 10 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 11 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 12 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 13 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 14 && $folga == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 15 && $folga == 1 
                 
                
                  ){

                    if($rotacao == ' Folga depois de fazer Noite'){
                      $cor = 'dark'; 
                      $bg = 'warning'; 
                    }elseif($rotacao == ' Folga depois de fazer Tarde'){
                      $cor = 'dark';
                      $bg = 'secondary';  
                    }elseif($rotacao == ' Folga depois de fazer Manhã'){
                      $cor = 'dark';
                      $bg = 'primary';  
                    }



// /////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// /////////////////////////////////////    trabalho = 1 //////////////////////////////////////////////////////////////////////


                  }elseif($the_day == substr($data_inserida, 8, 2) -1 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) - 2 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 6 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 7 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) - 9 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 10 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 17 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 18 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 14 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 15 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 22 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 23 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 25 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)- 26 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)+ 30 && $trabalho == 1 
                
                  ){

                    $cor = 'danger';
                    $bg = 'success';

                  }elseif($the_day == substr($data_inserida, 8, 2) + 1 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 2 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2) + 3 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2) + 4 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2) + 5 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)+ 24 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)+ 25 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)+ 26 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)+ 27 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)+ 28 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)+ 29 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)- 19 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)- 20 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)- 21 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)- 22 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)- 23 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)- 24 && $trabalho == 1  
                
                  ){
                    if($rotacao == ' Noite'){
                      $cor = 'dark'; 
                      $bg = 'secondary'; 
                    }elseif($rotacao == ' Tarde'){
                      $cor = 'dark';
                      $bg = 'primary';  
                    }elseif($rotacao == ' Manhã'){
                      $cor = 'dark';
                      $bg = 'warning';  
                    }
                  


                  }elseif($the_day == substr($data_inserida, 8, 2) + 8 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 9 && $trabalho == 1   ||
                  $the_day == substr($data_inserida, 8, 2) + 10 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2) + 11 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2) + 12 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2) + 13 && $trabalho == 1  ||
                  $the_day == substr($data_inserida, 8, 2)- 11 && $trabalho == 1   ||
                  $the_day == substr($data_inserida, 8, 2)- 12 && $trabalho == 1   ||
                  $the_day == substr($data_inserida, 8, 2)- 13 && $trabalho == 1   ||
                  $the_day == substr($data_inserida, 8, 2)- 14 && $trabalho == 1   ||
                  $the_day == substr($data_inserida, 8, 2)- 15 && $trabalho == 1   ||
                  $the_day == substr($data_inserida, 8, 2)- 16 && $trabalho == 1   
                
                  ){
                    if($rotacao == ' Noite'){

                      $cor = 'dark';
                      $bg = 'primary'; 
                     
                    }elseif($rotacao == ' Tarde'){
                      $cor = 'dark';
                      $bg = 'warning';   
                    }elseif($rotacao == ' Manhã'){
                      $cor = 'dark'; 
                      $bg = 'secondary'; 
                    } 
                  
                   


                  }elseif($the_day == substr($data_inserida, 8, 2) + 16 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 17 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 18 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 19 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 20 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2) + 21 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)  - 3 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)  - 4 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)  - 5 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)  - 6 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)  - 7 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)  - 8 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)  - 27 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)  - 28 && $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)  - 29 & $trabalho == 1 ||
                  $the_day == substr($data_inserida, 8, 2)  - 30 && $trabalho == 1 
                
                  ){

                    if($rotacao == ' Noite'){
                      $cor = 'dark';
                      $bg = 'warning';  
                    }elseif($rotacao == ' Tarde'){
                      $cor = 'dark'; 
                      $bg = 'secondary';    
                    }elseif($rotacao == ' Manhã'){
                    
                      $cor = 'dark';
                      $bg = 'primary'; 
                    }

               




/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////   fim trabalho = 1 //////////////////////////////////////////////////////////////////////





/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////    trabalho = 2 //////////////////////////////////////////////////////////////////////


}elseif($the_day == substr($data_inserida, 8, 2) -2 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) - 3 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 5 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 6 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 10 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 11 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 18 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 19 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 13 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 14 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 21 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 22 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 26 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 27 && $trabalho == 2 

){

  $cor = 'danger';
  $bg = 'success';

}elseif($the_day == substr($data_inserida, 8, 2) + 1 && $trabalho == 2  ||
$the_day == substr($data_inserida, 8, 2) - 1 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 2 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 3 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 4 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 23 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 24 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 25 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 26 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 27 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 28 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 20 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 21 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 22 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 23 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 25 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 24 && $trabalho == 2 

){

  if($rotacao == ' Noite'){
    $cor = 'dark'; 
    $bg = 'secondary'; 
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark';
    $bg = 'primary';  
  }elseif($rotacao == ' Manhã'){
    $cor = 'dark';
    $bg = 'warning';  
  }


}elseif($the_day == substr($data_inserida, 8, 2) + 7 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 8 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 9 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 10 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 11 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)+ 12 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 12 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 13 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 14 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 15 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 17 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)- 16 && $trabalho == 2 

){
  if($rotacao == ' Noite'){

    $cor = 'dark';
    $bg = 'primary'; 
   
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark';
    $bg = 'warning';   
  }elseif($rotacao == ' Manhã'){
    $cor = 'dark'; 
    $bg = 'secondary'; 
  } 


}elseif($the_day == substr($data_inserida, 8, 2) + 15 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 16 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 17 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 18 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 19 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2) + 20 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)  - 4 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)  - 5 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)  - 6 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)  - 7 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)  - 8 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)  - 9 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)  -28 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)  -29 && $trabalho == 2 ||
$the_day == substr($data_inserida, 8, 2)  -30 && $trabalho == 2 

){
  if($rotacao == ' Noite'){
    $cor = 'dark';
    $bg = 'warning';  
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark'; 
    $bg = 'secondary';    
  }elseif($rotacao == ' Manhã'){
  
    $cor = 'dark';
    $bg = 'primary'; 
  }




/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////   fim trabalho = 2 //////////////////////////////////////////////////////////////////////





/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////    trabalho = 3 //////////////////////////////////////////////////////////////////////


}elseif($the_day == substr($data_inserida, 8, 2) - 4 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2) - 3 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2) + 5 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2) + 4 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 12 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 11 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 20 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 19 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 13 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 12 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 21 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 20 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 27 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 28 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 28 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 29 && $trabalho == 3 


){

  $cor = 'danger';
  $bg = 'success';

}elseif($the_day == substr($data_inserida, 8, 2) + 1 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2) - 1 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2) - 2 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2) + 2 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2) + 3 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 22 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 23 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 24 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 25 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 26 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 27 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 26 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 21 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 22 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 23 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 25 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 24 && $trabalho == 3 

){

  if($rotacao == ' Noite'){
    $cor = 'dark'; 
    $bg = 'secondary'; 
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark';
    $bg = 'primary';  
  }elseif($rotacao == ' Manhã'){
    $cor = 'dark';
    $bg = 'warning';  
  }


}elseif($the_day == substr($data_inserida, 8, 2) + 7 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2) + 8 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+  9 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 10 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 11 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 6  && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)+ 30 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 18 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 13 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 14 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 15 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 17 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2)- 16 && $trabalho == 3 

){
  if($rotacao == ' Noite'){

    $cor = 'dark';
    $bg = 'primary'; 
   
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark';
    $bg = 'warning';   
  }elseif($rotacao == ' Manhã'){
    $cor = 'dark'; 
    $bg = 'secondary'; 
  } 


}elseif($the_day == substr($data_inserida, 8, 2) + 15 && $trabalho == 3 ||
$the_day == substr($data_inserida, 8, 2) + 16 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2) + 17 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2) + 18 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2) + 19 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2) + 14 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2) - 10 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2)  - 5 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2)  - 6 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2)  - 7 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2)  - 8 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2)  - 9 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2) - 29 && $trabalho == 3  ||
$the_day == substr($data_inserida, 8, 2) - 30 && $trabalho == 3  


){
  //manhã

  if($rotacao == ' Noite'){
    $cor = 'dark';
    $bg = 'warning';  
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark'; 
    $bg = 'secondary';    
  }elseif($rotacao == ' Manhã'){
  
    $cor = 'dark';
    $bg = 'primary'; 
  }  




/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////   fim trabalho = 3 //////////////////////////////////////////////////////////////////////




/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////    trabalho = 4 //////////////////////////////////////////////////////////////////////


}elseif($the_day == substr($data_inserida, 8, 2) - 4 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2) - 5 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2) + 3 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2) + 4 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 12 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 13 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 20 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 21 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 11 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 12 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 19 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 20 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 29 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 28 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 28 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 27 && $trabalho == 4 


){

  $cor = 'danger';
  $bg = 'success';

}elseif($the_day == substr($data_inserida, 8, 2) + 1 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2) - 1 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2) - 2 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2) + 2 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2) - 3 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 22 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 23 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 24 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 25 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 26 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 21 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 26 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 27 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 22 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 23 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 25 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 24 && $trabalho == 4 

){

  if($rotacao == ' Noite'){
    $cor = 'dark'; 
    $bg = 'secondary'; 
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark';
    $bg = 'primary';  
  }elseif($rotacao == ' Manhã'){
    $cor = 'dark';
    $bg = 'warning';  
  }


}elseif($the_day == substr($data_inserida, 8, 2) + 7 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2) + 8 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+  9 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 10 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 5  && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 6  && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 29 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)+ 30 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 18 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 19 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 14 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 15 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 17 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2)- 16 && $trabalho == 4 

){
  if($rotacao == ' Noite'){

    $cor = 'dark';
    $bg = 'primary'; 
   
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark';
    $bg = 'warning';   
  }elseif($rotacao == ' Manhã'){
    $cor = 'dark'; 
    $bg = 'secondary'; 
  } 


}elseif($the_day == substr($data_inserida, 8, 2) + 15 && $trabalho == 4 ||
$the_day == substr($data_inserida, 8, 2) + 16 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2) + 17 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2) + 18 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2) + 13 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2) + 14 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2) - 10 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2)  -11 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2)  - 6 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2)  - 7 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2)  - 8 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2)  - 9 && $trabalho == 4  ||
$the_day == substr($data_inserida, 8, 2) - 30 && $trabalho == 4  
  

){
  //manhã

  if($rotacao == ' Noite'){
    $cor = 'dark';
    $bg = 'warning';  
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark'; 
    $bg = 'secondary';    
  }elseif($rotacao == ' Manhã'){
  
    $cor = 'dark';
    $bg = 'primary'; 
  }  




/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////   fim trabalho = 4 //////////////////////////////////////////////////////////////////////





/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////    trabalho = 5 //////////////////////////////////////////////////////////////////////


}elseif($the_day == substr($data_inserida, 8, 2) - 6 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2) - 5 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2) + 3 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2) + 2 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 14 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 13 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 22 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 21 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 11 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 10 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 18 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 19 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 29 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 30 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 26 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 27 && $trabalho == 5 


){

  $cor = 'danger';
  $bg = 'success';

}elseif($the_day == substr($data_inserida, 8, 2) + 1 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2) - 1 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2) - 2 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2) - 3 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2) - 4 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 22 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 23 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 24 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 25 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 20 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 21 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 26 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 27 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 28 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 23 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 25 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 24 && $trabalho == 5 

){

  if($rotacao == ' Noite'){
    $cor = 'dark'; 
    $bg = 'secondary'; 
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark';
    $bg = 'primary';  
  }elseif($rotacao == ' Manhã'){
    $cor = 'dark';
    $bg = 'warning';  
  }


}elseif($the_day == substr($data_inserida, 8, 2) + 7 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2) + 8 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+  9 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 4  && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 5  && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 6  && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 29 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)+ 28 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 18 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 19 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 20 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 15 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 17 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2)- 16 && $trabalho == 5 

){
  if($rotacao == ' Noite'){

    $cor = 'dark';
    $bg = 'primary'; 
   
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark';
    $bg = 'warning';   
  }elseif($rotacao == ' Manhã'){
    $cor = 'dark'; 
    $bg = 'secondary'; 
  } 


}elseif($the_day == substr($data_inserida, 8, 2) + 15 && $trabalho == 5 ||
$the_day == substr($data_inserida, 8, 2) + 16 && $trabalho == 5  ||
$the_day == substr($data_inserida, 8, 2) + 17 && $trabalho == 5  ||
$the_day == substr($data_inserida, 8, 2) + 12 && $trabalho == 5  ||
$the_day == substr($data_inserida, 8, 2) + 13 && $trabalho == 5  ||
$the_day == substr($data_inserida, 8, 2) + 14 && $trabalho == 5  ||
$the_day == substr($data_inserida, 8, 2) - 10 && $trabalho == 5  ||
$the_day == substr($data_inserida, 8, 2)  -11 && $trabalho == 5  ||
$the_day == substr($data_inserida, 8, 2)  -12 && $trabalho == 5  ||
$the_day == substr($data_inserida, 8, 2)  - 7 && $trabalho == 5  ||
$the_day == substr($data_inserida, 8, 2)  - 8 && $trabalho == 5  ||
$the_day == substr($data_inserida, 8, 2)  - 9 && $trabalho == 5  

 
  

){
  //manhã

  if($rotacao == ' Noite'){
    $cor = 'dark';
    $bg = 'warning';  
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark'; 
    $bg = 'secondary';    
  }elseif($rotacao == ' Manhã'){
  
    $cor = 'dark';
    $bg = 'primary'; 
  }  




/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////   fim trabalho = 5 //////////////////////////////////////////////////////////////////////







/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////    trabalho = 6 //////////////////////////////////////////////////////////////////////


}elseif($the_day == substr($data_inserida, 8, 2) - 6 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) - 7 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) + 1 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) + 2 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 14 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 15 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 22 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 23 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 9  && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 10 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 18 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 17 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 30 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 26 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 25 && $trabalho == 6 


){

  $cor = 'danger';
  $bg = 'success';

}elseif($the_day == substr($data_inserida, 8, 2) -5 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) - 1 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) - 2 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) - 3 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) - 4 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 22 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 23 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 24 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 19 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 20 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 21 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 26 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 27 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 28 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 29 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 25 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 24 && $trabalho == 6 

){

  if($rotacao == ' Noite'){
    $cor = 'dark'; 
    $bg = 'secondary'; 
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark';
    $bg = 'primary';  
  }elseif($rotacao == ' Manhã'){
    $cor = 'dark';
    $bg = 'warning';  
  }


}elseif($the_day == substr($data_inserida, 8, 2) + 7 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) + 8 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) + 3 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) + 4 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) + 5 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) + 6 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 29 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 28 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 27 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)+ 30 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 18 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 19 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 20 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 21 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 17 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2)- 16 && $trabalho == 6 

){
  if($rotacao == ' Noite'){

    $cor = 'dark';
    $bg = 'primary'; 
   
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark';
    $bg = 'warning';   
  }elseif($rotacao == ' Manhã'){
    $cor = 'dark'; 
    $bg = 'secondary'; 
  } 


}elseif($the_day == substr($data_inserida, 8, 2) + 15 && $trabalho == 6 ||
$the_day == substr($data_inserida, 8, 2) + 16 && $trabalho == 6  ||
$the_day == substr($data_inserida, 8, 2) + 11 && $trabalho == 6  ||
$the_day == substr($data_inserida, 8, 2) + 12 && $trabalho == 6  ||
$the_day == substr($data_inserida, 8, 2) + 13 && $trabalho == 6  ||
$the_day == substr($data_inserida, 8, 2) + 14 && $trabalho == 6  ||
$the_day == substr($data_inserida, 8, 2) - 10 && $trabalho == 6  ||
$the_day == substr($data_inserida, 8, 2)  -11 && $trabalho == 6  ||
$the_day == substr($data_inserida, 8, 2)  -12 && $trabalho == 6  ||
$the_day == substr($data_inserida, 8, 2)  -13 && $trabalho == 6  ||
$the_day == substr($data_inserida, 8, 2)  - 8 && $trabalho == 6  ||
$the_day == substr($data_inserida, 8, 2)  - 9 && $trabalho == 6  

 
  

){
  //manhã

  if($rotacao == ' Noite'){
    $cor = 'dark';
    $bg = 'warning';  
  }elseif($rotacao == ' Tarde'){
    $cor = 'dark'; 
    $bg = 'secondary';    
  }elseif($rotacao == ' Manhã'){
  
    $cor = 'dark';
    $bg = 'primary'; 
  }  




/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
/////////////////////////////////////   fim trabalho = 6 //////////////////////////////////////////////////////////////////////







  //////////////////////////////////////  folga //////////////////////////////////////////////////////


          
             }elseif($the_day == substr($data_inserida, 8, 2) - 1 && $folga == 2 ||
                  $the_day == substr($data_inserida, 8, 2) - 8 && $folga == 2 ||
                  $the_day == substr($data_inserida, 8, 2) - 9 && $folga == 2 ||
                  $the_day == substr($data_inserida, 8, 2) + 8 && $folga == 2 ||
                  $the_day == substr($data_inserida, 8, 2) + 7 && $folga == 2 ||

                  $the_day == substr($data_inserida, 8, 2)+ 15 && $folga == 2 ||
                  $the_day == substr($data_inserida, 8, 2)+ 16 && $folga == 2 ||
                  $the_day == substr($data_inserida, 8, 2)- 16 && $folga == 2 ||
                  $the_day == substr($data_inserida, 8, 2)- 17 && $folga == 2 ||

                  $the_day == substr($data_inserida, 8, 2)- 25 && $folga == 2 ||
                  $the_day == substr($data_inserida, 8, 2)- 24 && $folga == 2 ||
                  $the_day == substr($data_inserida, 8, 2)+ 23 && $folga == 2 ||
                  $the_day == substr($data_inserida, 8, 2)+ 24 && $folga == 2 
                
          
             ){

              $cor = 'danger';
              $bg = 'success';


            }elseif($the_day == substr($data_inserida, 8, 2) - 7 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) - 2 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) - 3 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) - 4 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) - 5 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) - 6 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 18 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 19 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 20 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 21 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 22 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 17 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 26 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 27 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 28 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 29 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 30 && $folga == 2 
          
            ){

              if($rotacao == ' Folga depois de fazer Noite'){
                $cor = 'dark'; 
                $bg = 'secondary'; 
              }elseif($rotacao == ' Folga depois de fazer Tarde'){
                $cor = 'dark';
                $bg = 'primary';  
              }elseif($rotacao == ' Folga depois de fazer Manhã'){
                $cor = 'dark';
                $bg = 'warning';  
              }


            }elseif($the_day == substr($data_inserida, 8, 2) + 1 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) + 2 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) + 3 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) + 4 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) + 5 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) + 6 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 25 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 26 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 27 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 28 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 29 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 30 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 23 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 18 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 19 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 20 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 21 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)- 22 && $folga == 2 
             
          
            ){

              if($rotacao == ' Folga depois de fazer Noite'){
                $cor = 'dark'; 
                $bg = 'primary'; 
              }elseif($rotacao == ' Folga depois de fazer Tarde'){
                $cor = 'dark';
                $bg = 'warning';  
              }elseif($rotacao == ' Folga depois de fazer Manhã'){
                $cor = 'dark';
                $bg = 'secondary';  
              }


            }elseif($the_day == substr($data_inserida, 8, 2) - 15 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) -10 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) -11 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) -12 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) -13 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2) -14 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 10 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 11 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 12 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 13 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 14 && $folga == 2 ||
            $the_day == substr($data_inserida, 8, 2)+ 9  && $folga == 2 
           
          
            ){

              if($rotacao == ' Folga depois de fazer Noite'){
                $cor = 'dark'; 
                $bg = 'warning'; 
              }elseif($rotacao == ' Folga depois de fazer Tarde'){
                $cor = 'dark';
                $bg = 'secondary';  
              }elseif($rotacao == ' Folga depois de fazer Manhã'){
                $cor = 'dark';
                $bg = 'primary';  
              }

          
          }
          $feriado = "<br>";
          $header = "h5";



           $feriado = "<br>";
           $header = "h5";
 
           if ($the_day == 1 && $month_name1 == "Janeiro"){
             
            
             $feriado = '<br> <i class="fas fa-glass-cheers h5"></i>';
             $header = "h6";
            
             $cor = "light";
            }  
 
            if ($the_day == 16 && $month_name1 == "Fevereiro" && $this_year == 2021){
             
            
             $feriado = '<br> <i class="fas fa-theater-masks h5"></i>';
             $header = "h6";
            
             $cor = "light";
            }  
 
            if ($the_day == 2 && $month_name1 == "Abril" && $this_year == 2021){
             
            
             $feriado = '<br><i class="fas fa-cross h5"></i>';
             $header = "h6";
            
             $cor = "light";
            }  
 
            if ($the_day == 4 && $month_name1 == "Abril" && $this_year == 2021){
             
           
             $feriado = '<br> <span class=" h5">P</span>';
             $header = "h6";
            
             $cor = "light";
            } 
            
            if ($the_day == 25 && $month_name1 == "Abril"){
             
            
             $feriado = '<br> <i class="fas fa-dove h5"></i>';
             $header = "h6";
            
             $cor = "light";
            }  

            if ($the_day == 1 && $month_name1 == "Maio"){
             
            
              $feriado = '<br> <i class="fas fa-bullhorn h5"></i>';
              $header = "h6";
             
              $cor = "light";
             }  

             if ($the_day == 3 && $month_name1 == "Junho" && $this_year == 2021){
             
            
              $feriado = '<br> <i class="fas fa-bible h5"></i>';
              $header = "h6";
             
              $cor = "light";
             }  

             if ($the_day == 10 && $month_name1 == "Junho"){
             
            
              $feriado = '<br> <i class="fas fa-flag h5"></i>';
              $header = "h6";
             
              $cor = "light";
             }  

             if ($the_day == 15 && $month_name1 == "Agosto"){
             
            
              $feriado = '<br> <i class="fas fa-church h5"></i>';
              $header = "h6";
             
              $cor = "light";
             }  

             
             if ($the_day == 19 && $month_name1 == "Agosto"){
             
            
              $feriado = '<br> <i class="fas fa-university h5"></i>';
              $header = "h6";
             
              $cor = "light";
             }

             if ($the_day == 5 && $month_name1 == "Outubro"){
             
            
              $feriado = '<br> <i class="fas fa-crown h5"></i>';
              $header = "h6";
             
              $cor = "light";
             }

             if ($the_day == 1 && $month_name1 == "Novembro"){
             
            
              $feriado = '<br> <i class="fas fa-cross h5"></i>';
              $header = "h6";
             
              $cor = "light";
             }

             if ($the_day == 1 && $month_name1 == "Dezembro"){
             
            
              $feriado = '<br> <i class="fas fa-flag h5"></i>';
              $header = "h6";
             
              $cor = "light";
             }

             if ($the_day == 8 && $month_name1 == "Dezembro"){
             
            
              $feriado = '<br> <i class="fas fa-church h5"></i>';
              $header = "h6";
             
              $cor = "light";
             }
 
 
 
 
 
            if ($the_day == 25 && $month_name1 == "Dezembro"){
             
             
             $feriado = '<br> <i class="fas fa-air-freshener h5"></i>';
             $header = "h6";
            
             $cor = "light";
            } 

           if ($the_day == " "){
            
            $bg = '';
           }  



           


          echo "<TD class=\"bg-$bg $header text-center align-middle \" 
          height=\"50\" width=\"50\" valign=\"top\">";

         
          
     echo "    <span class=\"  text-$cor\"> $the_day $feriado </span>
          
          
          </td>\n"; 
         
         
         
          if ($the_day != " ") {
        

              $the_day++;
          }
        
      } // fim for
      
      echo "</tr>\n";  $week_num++;
    
    } //fim while

    




echo '</table><br><br><br>';

 }//fim erro


 
}

// CSS moderno
?>
<style>
.calendar-modern {
    background: white;
    border-radius: 15px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.1);
    overflow: hidden;
}

.calendar-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 20px;
}

.calendar-day {
    transition: all 0.3s ease;
    border: 1px solid #e9ecef;
}

.calendar-day:hover {
    transform: scale(1.05);
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
}

.day-current {
    background: #dc3545 !important;
    color: white !important;
    font-weight: bold;
}

.day-folga {
    background: #28a745 !important;
    color: white !important;
}

.day-manha {
    background: #ffc107 !important;
    color: black !important;
}

.day-tarde {
    background: #007bff !important;
    color: white !important;
}

.day-noite {
    background: #6c757d !important;
    color: white !important;
}

.legend-item {
    padding: 8px 15px;
    border-radius: 8px;
    font-weight: 500;
}

.result-card {
    background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
    border: none;
    border-radius: 15px;
}

.icon-turno {
    font-size: 3rem;
    margin-bottom: 1rem;
}
</style>

<?php if($erro): ?>
    <div class="alert alert-danger text-center shadow-lg rounded-3 p-4 mx-auto" style="max-width: 500px;">
        <?= $mensagem ?>
    </div>
<?php else: ?>
    <!-- Resultado Principal -->
    <div class="card result-card text-white text-center shadow-lg border-0 mb-5">
        <div class="card-body py-5">
            <?php
            $icones = [
                ' Manhã' => 'fa-sun',
                ' Tarde' => 'fa-cloud-sun',
                ' Noite' => 'fa-moon',
                ' Folga depois de fazer Manhã' => 'fa-umbrella-beach',
                ' Folga depois de fazer Tarde' => 'fa-umbrella-beach',
                ' Folga depois de fazer Noite' => 'fa-umbrella-beach'
            ];
            $icone = $icones[$rotacao] ?? 'fa-calendar-check';
            ?>
            
            <i class="fas <?= $icone ?> icon-turno"></i>
            
            <h2 class="card-title mb-3"><?= $data_inserida ?></h2>
            <h3 class="mb-3">
                Turno: <span class="badge bg-warning text-dark fs-2"><?= strtoupper($turno) ?></span>
            </h3>
            <p class="h4 mb-4">
                <?= $dia ?>º dia de <?= $rotacao ?>
            </p>
            
            <a href="?a=inicio" class="btn btn-light btn-lg rounded-pill px-4">
                <i class="fas fa-arrow-left me-2"></i>Voltar
            </a>
        </div>
    </div>

    <!-- Legenda Simplificada -->
    <div class="row justify-content-center mb-4">
        <div class="col-12">
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <span class="legend-item bg-danger text-white">Dia Atual</span>
                <span class="legend-item bg-success text-white">Folga</span>
                <span class="legend-item bg-warning text-dark">Manhã</span>
                <span class="legend-item bg-primary text-white">Tarde</span>
                <span class="legend-item bg-secondary text-white">Noite</span>
            </div>
        </div>
    </div>

    <!-- Calendário Moderno -->
    <div class="calendar-modern mx-auto" style="max-width: 800px;">
        <div class="calendar-header text-center">
            <h3 class="mb-0">
                <i class="far fa-calendar-alt me-2"></i>
                <?= $month_name1 ?> <?= $this_year ?>
            </h3>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-center p-3">Dom</th>
                        <th class="text-center p-3">Seg</th>
                        <th class="text-center p-3">Ter</th>
                        <th class="text-center p-3">Qua</th>
                        <th class="text-center p-3">Qui</th>
                        <th class="text-center p-3">Sex</th>
                        <th class="text-center p-3">Sab</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Lógica do calendário (mantida igual)
                    // Apenas copie e cole a parte do while/for do calendário aqui
                    // Substitua as classes CSS pelas novas

                
// Configuração do mês e ano
$this_month = substr($data_inserida, 5, 2);
$this_year = substr($data_inserida, 0, 4);
$month_name = $month_name1;

// Cálculo dos dias
$first_day = date("w", mktime(0, 0, 0, $this_month, 1, $this_year)); 
$total_days = date("t", mktime(0, 0, 0, $this_month, 1, $this_year));
?>

<!-- Cabeçalho do Calendário -->
<div class="calendar-modern mx-auto" style="max-width: 800px;">
    <div class="calendar-header text-center">
        <h3 class="mb-0">
            <i class="far fa-calendar-alt me-2"></i>
            <?= $month_name1 ?> <?= $this_year ?>
        </h3>
    </div>
    
    <!-- Legenda -->
    <div class="p-3 bg-light">
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <span class="badge bg-danger p-2">Dia Atual</span>
            <span class="badge bg-success p-2">Folga</span>
            <span class="badge bg-warning text-dark p-2">Manhã</span>
            <span class="badge bg-primary p-2">Tarde</span>
            <span class="badge bg-secondary p-2">Noite</span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered mb-0">
            <thead class="table-light">
                <tr>
                    <th class="text-center p-3">Dom</th>
                    <th class="text-center p-3">Seg</th>
                    <th class="text-center p-3">Ter</th>
                    <th class="text-center p-3">Qua</th>
                    <th class="text-center p-3">Qui</th>
                    <th class="text-center p-3">Sex</th>
                    <th class="text-center p-3">Sab</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $week_num = 1;
                $the_day = 1;
                
                while ($week_num <= 6) {
                    echo '<tr>';
                    
                    for ($i = 0; $i <= 6; $i++) {
                        // Determinar qual dia mostrar
                        if ($week_num == 1) {
                            if ($i < $first_day) {
                                $display_day = " ";
                                $css_class = "";
                            } else {
                                $display_day = $the_day;
                                $the_day++;
                            }
                        } else {
                            if ($the_day > $total_days) {
                                $display_day = " ";
                                $css_class = "";
                            } else {
                                $display_day = $the_day;
                                $the_day++;
                            }
                        }
                        
                        // Aplicar estilos baseado na lógica existente
                        $css_class = "calendar-day";
                        $day_content = $display_day;
                        
                        if ($display_day != " ") {
                            // Aqui você aplica toda a lógica complexa de cores
                            // que estava nos seus if/elseif anteriores
                            $bg_class = "";
                            $text_class = "text-dark";
                            
                            // Dia atual
                            if($display_day == substr($data_inserida, 8, 2)){
                                $bg_class = "day-current";
                                $text_class = "text-white";
                            }
                            // Folgas
                            elseif($display_day == substr($data_inserida, 8, 2) + 1 && $folga == 1 ||
                                    $display_day == substr($data_inserida, 8, 2) + 8 && $folga == 1) {
                                $bg_class = "day-folga";
                                $text_class = "text-white";
                            }
                            // Manhã
                            elseif($display_day == substr($data_inserida, 8, 2) + 1 && $trabalho == 1) {
                                $bg_class = "day-manha";
                                $text_class = "text-dark";
                            }
                            // Tarde
                            elseif($display_day == substr($data_inserida, 8, 2) + 2 && $trabalho == 1) {
                                $bg_class = "day-tarde";
                                $text_class = "text-white";
                            }
                            // Noite
                            elseif($display_day == substr($data_inserida, 8, 2) + 3 && $trabalho == 1) {
                                $bg_class = "day-noite";
                                $text_class = "text-white";
                            }
                            
                            // Continue com toda a sua lógica existente aqui...
                            // Apenas substitua $the_day por $display_day
                            // e use as novas classes CSS
                            
                            echo "<td class='{$css_class} {$bg_class} {$text_class} text-center align-middle p-3'>";
                            echo "<span class='fw-bold'>{$display_day}</span>";
                            echo "</td>";
                        } else {
                            // Célula vazia
                            echo "<td class='calendar-day bg-light'></td>";
                        }
                    }
                    
                    echo '</tr>';
                    $week_num++;
                    
                    // Parar se já mostrou todos os dias
                    if ($the_day > $total_days) {
                        break;
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
</div>




                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<!-- Formulário Simplificado -->
<form action="?a=dias_4_turnos" method="post" class="card shadow-lg border-0 mx-auto mt-5" style="max-width: 400px;">
    <div class="card-body p-4">
        <h4 class="card-title text-center text-primary mb-4">
            <i class="fas fa-calendar-alt me-2"></i>Consulta de Turnos
        </h4>
        
        <div class="mb-3">
            <label class="form-label fw-semibold">Turno:</label>
            <select class="form-select" name="turnos" required>
                <option value="">Selecione...</option>
                <option value="a">Turno A</option>
                <option value="b">Turno B</option>
                <option value="c">Turno C</option>
                <option value="d">Turno D</option>
            </select>
        </div>
        
        <div class="mb-4">
            <label class="form-label fw-semibold">Data:</label>
            <input type="date" class="form-control" name="data" required>
        </div>
        
        <button type="submit" class="btn btn-primary w-100 py-2">
            <i class="fas fa-search me-2"></i>Consultar
        </button>
    </div>
</form>