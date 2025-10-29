
<?php

    // verificar a sessão
    if(!isset($_SESSION['a'])){
        exit();
    }


  
    $erro = false;
    $sucesso = true;
    $mensagem = '';



    $data_inserida = '';
    $turno = '';

    if (isset($_POST['data']) && $_POST['data'] != '') {
        $data_inserida =     $_POST['data'];
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i></i><br><span class="h3"> Por favor, digite a data. 
       </span>';
    }

    if (isset($_POST['turnos']) && $_POST['turnos'] != '') {
        $turno =     $_POST['turnos'];
    } else {
        $erro = true;
        $sucesso = false;
        $mensagem = '<i class="fas fa-meh-rolling-eyes h1"></i> <br> <span class="h3"> Turno não selecionado. 
      </span>';
    }


    if ($_SERVER['REQUEST_METHOD']=='POST') {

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













echo '<h3 class=" container text-center bg-light text-danger p-3"> Feriados 2021 do Turno <span class="h1 text-warning"> ' . $turno . '</span><br>
 </h3>';



if($turno == 'b'){
  echo '

  <span class="h5 text-primary"> Total 15 feriados<br>
                               3 Folga<br>
                               6 Manhã<br>
                               2 Noite<br>
                               4 Tarde<br>
 </span>
  
  <table class="table table-striped text-primary">
  <thead>
    <tr>
      <th class="text-success" scope="col">Feriado</th>
      <th class="text-success" scope="col">Data</th>
      <th class="text-success" scope="col">Dia</th>
      <th class="text-success" scope="col">Turno</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Ano-Novo</th>
      <td>1-1</td>
      <td>Sex</td>
      <td>Manhã</td>
    </tr>
    <tr>
      <th scope="row">Carnaval</th>
      <td>16-2</td>
      <td>Ter</td>
      <td>Manhã</td>
    </tr>
    <tr>
      <th scope="row">Sexta-Feira Santa</th>
      <td>2-4</td>
      <td>Sex</td>
      <td>Folga</td>
    </tr>
    <tr>
    <th scope="row">Páscoa</th>
    <td>4-4</td>
    <td>Dom</td>
    <td>Manhã</td>
  </tr>
  <tr>
  <th scope="row">Dia da Liberdade</th>
  <td>25-4</td>
  <td>Dom</td>
  <td>Folga</td>
</tr>
<tr>
<th scope="row">Dia do Trabalhador</th>
<td>1-5</td>
<td>Sab</td>
<td>Manhã</td>
</tr>
<tr>
<th scope="row">Corpo de Deus</th>
<td>3-6</td>
<td>Qui</td>
<td>Noite</td>
</tr>
<tr>
<th scope="row">Dia de Portugal</th>
<td>10-6</td>
<td>Qui</td>
<td>Tarde</td>
</tr>
<tr>
<th scope="row">Assunção de Nossa Senhora</th>
<td>15-8</td>
<td>Dom</td>
<td>Folga</td>
</tr>
<tr>
<th scope="row">Dia da cidade Esposende</th>
<td>19-8</td>
<td>Qui</td>
<td>Tarde</td>
</tr>
<tr>
<th scope="row">Implantação da República</th>
<td>5-10</td>
<td>Ter</td>
<td>Tarde</td>
</tr>
<tr>
<th scope="row">Dia de Todos os Santos</th>
<td>1-11</td>
<td>Seg</td>
<td>Tarde</td>
</tr>
<tr>
<th scope="row">Restauração da Independência</th>
<td>1-12</td>
<td>Qua</td>
<td>Manhã</td>
</tr>
<tr>
<th scope="row">Dia da Imaculada Conceição</th>
<td>8-12</td>
<td>Qua</td>
<td>Noite</td>
</tr>
<tr>
<th scope="row">Natal</th>
<td>25-12</td>
<td>Sab</td>
<td>Manhã</td>
</tr>
  </tbody>
</table>
  
  
  
  
  ';
 
}


if($turno == 'c'){
  echo '

  <span class="h5 text-primary"> Total 15 feriados<br>
                               5 Folga<br>
                               1 Manhã<br>
                               3 Noite<br>
                               6 Tarde<br>
 </span>
  
  <table class="table table-striped text-primary">
  <thead>
    <tr>
      <th class="text-success" scope="col">Feriado</th>
      <th class="text-success" scope="col">Data</th>
      <th class="text-success" scope="col">Dia</th>
      <th class="text-success" scope="col">Turno</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Ano-Novo</th>
      <td>1-1</td>
      <td>Sex</td>
      <td>Folga</td>
    </tr>
    <tr>
      <th scope="row">Carnaval</th>
      <td>16-2</td>
      <td>Ter</td>
      <td>Tarde</td>
    </tr>
    <tr>
      <th scope="row">Sexta-Feira Santa</th>
      <td>2-4</td>
      <td>Sex</td>
      <td>Tarde</td>
    </tr>
    <tr>
    <th scope="row">Páscoa</th>
    <td>4-4</td>
    <td>Dom</td>
    <td>Tarde</td>
  </tr>
  <tr>
  <th scope="row">Dia da Liberdade</th>
  <td>25-4</td>
  <td>Dom</td>
  <td>Tarde</td>
</tr>
<tr>
<th scope="row">Dia do Trabalhador</th>
<td>1-5</td>
<td>Sab</td>
<td>Folga</td>
</tr>
<tr>
<th scope="row">Corpo de Deus</th>
<td>3-6</td>
<td>Qui</td>
<td>Folga</td>
</tr>
<tr>
<th scope="row">Dia de Portugal</th>
<td>10-6</td>
<td>Qui</td>
<td>Folga</td>
</tr>
<tr>
<th scope="row">Assunção de Nossa Senhora</th>
<td>15-8</td>
<td>Dom</td>
<td>Noite</td>
</tr>
<tr>
<th scope="row">Dia da cidade Esposende</th>
<td>19-8</td>
<td>Qui</td>
<td>Noite</td>
</tr>
<tr>
<th scope="row">Implantação da República</th>
<td>5-10</td>
<td>Ter</td>
<td>Noite</td>
</tr>
<tr>
<th scope="row">Dia de Todos os Santos</th>
<td>1-11</td>
<td>Seg</td>
<td>Folga</td>
</tr>
<tr>
<th scope="row">Restauração da Independência</th>
<td>1-12</td>
<td>Qua</td>
<td>Tarde</td>
</tr>
<tr>
<th scope="row">Dia da Imaculada Conceição</th>
<td>8-12</td>
<td>Qua</td>
<td>Manhã</td>
</tr>
<tr>
<th scope="row">Natal</th>
<td>25-12</td>
<td>Sab</td>
<td>Tarde</td>
</tr>
  </tbody>
</table>
  
  
  
  
  ';
 
}


if($turno == 'd'){
  echo '

  <span class="h5 text-primary"> Total 15 feriados<br>
                               4 Folga<br>
                               3 Manhã<br>
                               5 Noite<br>
                               3 Tarde<br>
 </span>
  
  <table class="table table-striped text-primary">
  <thead>
    <tr>
      <th class="text-success" scope="col">Feriado</th>
      <th class="text-success" scope="col">Data</th>
      <th class="text-success" scope="col">Dia</th>
      <th class="text-success" scope="col">Turno</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Ano-Novo</th>
      <td>1-1</td>
      <td>Sex</td>
      <td>Tarde</td>
    </tr>
    <tr>
      <th scope="row">Carnaval</th>
      <td>16-2</td>
      <td>Ter</td>
      <td>Folga</td>
    </tr>
    <tr>
      <th scope="row">Sexta-Feira Santa</th>
      <td>2-4</td>
      <td>Sex</td>
      <td>Noite</td>
    </tr>
    <tr>
    <th scope="row">Páscoa</th>
    <td>4-4</td>
    <td>Dom</td>
    <td>Noite</td>
  </tr>
  <tr>
  <th scope="row">Dia da Liberdade</th>
  <td>25-4</td>
  <td>Dom</td>
  <td>Noite</td>
</tr>
<tr>
<th scope="row">Dia do Trabalhador</th>
<td>1-5</td>
<td>Sab</td>
<td>Tarde</td>
</tr>
<tr>
<th scope="row">Corpo de Deus</th>
<td>3-6</td>
<td>Qui</td>
<td>Manhã</td>
</tr>
<tr>
<th scope="row">Dia de Portugal</th>
<td>10-6</td>
<td>Qui</td>
<td>Noite</td>
</tr>
<tr>
<th scope="row">Assunção de Nossa Senhora</th>
<td>15-8</td>
<td>Dom</td>
<td>Manhã</td>
</tr>
<tr>
<th scope="row">Dia da cidade Esposende</th>
<td>19-8</td>
<td>Qui</td>
<td>Folga</td>
</tr>
<tr>
<th scope="row">Implantação da República</th>
<td>5-10</td>
<td>Ter</td>
<td>Manhã</td>
</tr>
<tr>
<th scope="row">Dia de Todos os Santos</th>
<td>1-11</td>
<td>Seg</td>
<td>Noite</td>
</tr>
<tr>
<th scope="row">Restauração da Independência</th>
<td>1-12</td>
<td>Qua</td>
<td>Folga</td>
</tr>
<tr>
<th scope="row">Dia da Imaculada Conceição</th>
<td>8-12</td>
<td>Qua</td>
<td>Tarde</td>
</tr>
<tr>
<th scope="row">Natal</th>
<td>25-12</td>
<td>Sab</td>
<td>Folga</td>
</tr>
  </tbody>
</table>
  
  
  
  
  ';
 
}

if($turno == 'a'){
  echo '

  <span class="h5 text-primary"> Total 15 feriados<br>
                               3 Folga<br>
                               5 Manhã<br>
                               5 Noite<br>
                               2 Tarde<br>
 </span>
  
  <table class="table table-striped text-primary">
  <thead>
    <tr>
      <th class="text-success" scope="col">Feriado</th>
      <th class="text-success" scope="col">Data</th>
      <th class="text-success" scope="col">Dia</th>
      <th class="text-success" scope="col">Turno</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Ano-Novo</th>
      <td>1-1</td>
      <td>Sex</td>
      <td>Noite</td>
    </tr>
    <tr>
      <th scope="row">Carnaval</th>
      <td>16-2</td>
      <td>Ter</td>
      <td>Noite</td>
    </tr>
    <tr>
      <th scope="row">Sexta-Feira Santa</th>
      <td>2-4</td>
      <td>Sex</td>
      <td>Manhã</td>
    </tr>
    <tr>
    <th scope="row">Páscoa</th>
    <td>4-4</td>
    <td>Dom</td>
    <td>Folga</td>
  </tr>
  <tr>
  <th scope="row">Dia da Liberdade</th>
  <td>25-4</td>
  <td>Dom</td>
  <td>Manhã</td>
</tr>
<tr>
<th scope="row">Dia do Trabalhador</th>
<td>1-5</td>
<td>Sab</td>
<td>Noite</td>
</tr>
<tr>
<th scope="row">Corpo de Deus</th>
<td>3-6</td>
<td>Qui</td>
<td>Tarde</td>
</tr>
<tr>
<th scope="row">Dia de Portugal</th>
<td>10-6</td>
<td>Qui</td>
<td>Manhã</td>
</tr>
<tr>
<th scope="row">Assunção de Nossa Senhora</th>
<td>15-8</td>
<td>Dom</td>
<td>Tarde</td>
</tr>
<tr>
<th scope="row">Dia da cidade Esposende</th>
<td>19-8</td>
<td>Qui</td>
<td>Manhã</td>
</tr>
<tr>
<th scope="row">Implantação da República</th>
<td>5-10</td>
<td>Ter</td>
<td>Folga</td>
</tr>
<tr>
<th scope="row">Dia de Todos os Santos</th>
<td>1-11</td>
<td>Seg</td>
<td>Manhã</td>
</tr>
<tr>
<th scope="row">Restauração da Independência</th>
<td>1-12</td>
<td>Qua</td>
<td>Noite</td>
</tr>
<tr>
<th scope="row">Dia da Imaculada Conceição</th>
<td>8-12</td>
<td>Qua</td>
<td>Folga</td>
</tr>
<tr>
<th scope="row">Natal</th>
<td>25-12</td>
<td>Sab</td>
<td>Noite</td>
</tr>
  </tbody>
</table>
  
  
  
  
  ';
 
}
















 }//fim erro



 }//fim do request ?>















<form action="?a=calendario_antigo" method="post">
<div class=text-center>
    <p class="text-center h2 text-warning" >Calendário 4 turnos</p>

    <label class="h3 text-primary" for="turnos">Turno: &nbsp</label>
  <select class="bg-secondary h3 text-warning" name="turnos" id="turnos">
    <option value="a">A</option>
    <option value="b">B</option>
    <option value="c">C</option>
    <option value="d">D</option>
  
  </select>
<br><br>
<label class=" h5 text-primary" for="data">Selecione o dia</label><br>

<input  class="bg-secondary h3 text-warning" type="date" id="data" name="data" min="2020-08-01" max="2030-12-31"><br><br>

<button  class="btn btn-primary h5 mr-2"> <i class="fas fa-search-plus h2"></i> &nbsp &nbsp Verificar</button>
<a href="?a=inicio" class="btn btn-danger h5"> <i class="fas fa-window-close h2"></i></i> &nbsp &nbsp Cancelar</a>

</div>
</form>

















