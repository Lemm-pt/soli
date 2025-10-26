<?php 
    // ========================================
    // funções estáticas
    // ========================================

    // verificar a sessão
    if(!isset($_SESSION['a'])){
        exit();
    }

    // ===========================================================
    class funcoes
    {
        public static function mudaVirgulaParaPonto($valor)
        {
            if (!strpos($valor, ".")&&(strpos($valor, ","))) {
                $valor=substr_replace($valor, '.', strpos($valor, ","), 1);
            }
            return $valor;
        }
    
        // =======================================================
        public static function VerificarLogin()
        {
            //verifica se o utilizador tem sessão ativa
            $resultado = false;
            if (isset($_SESSION['id_utilizador'])) {
                $resultado = true;
            }
            return $resultado;
        }

        // =======================================================
        public static function VerificarLoginCliente()
        {
            //verifica se o cliente tem sessão ativa
            $resultado = false;
            if (isset($_SESSION['id_colaborador'])) {
                $resultado = true;
            }
            return $resultado;
        }

        // =======================================================
        public static function IniciarSessao($dados)
        {
            //iniciar a sessão
            $_SESSION['id_utilizador'] = $dados[0]['id_utilizador'];
            $_SESSION['nome'] = $dados[0]['nome'];
            $_SESSION['email'] = $dados[0]['email'];
            $_SESSION['permissoes'] = $dados[0]['permissoes'];
        }

        // =======================================================
        public static function IniciarSessaoCliente($dados)
        {
            //iniciar a sessão do colaborador
            $_SESSION['id_colaborador'] = $dados[0]['id_colaborador'];
            $_SESSION['nome_colaborador'] = $dados[0]['nome'];
            $_SESSION['email_colaborador'] = $dados[0]['email'];
            $_SESSION['numero'] = $dados[0]['numero'];
            $_SESSION['permissoes'] = $dados[0]['permissoes'];
            $_SESSION['cargo'] = $dados[0]['cargo'];
        }

        // =======================================================
        public static function DestroiSessao()
        {
            //destroi as variáveis da sessão
            unset($_SESSION['id_utilizador']);
            unset($_SESSION['nome']);
            unset($_SESSION['email']);
            unset($_SESSION['permissoes']);
        }

        // =======================================================
        public static function DestroiSessaoCliente()
        {
            //destroi as variáveis da sessão do colaborador
            unset($_SESSION['id_colaborador']);
            unset($_SESSION['nome_colaborador']);
            unset($_SESSION['email_colaborador']);
            unset($_SESSION['numero']);
            unset($_SESSION['permissoes']);
            unset($_SESSION['cargo']);
        }

        // =======================================================
        public static function CriarCodigoAlfanumerico($numChars)
        {
            //cria um código aleatório alfanumérico
            $codigo='';
            $caracteres = 'abcdefghijklmnoprstuvwxyzABCDEFGHIJKLMNOPRSTUVWXYZ0123456789!?()-%';
            for ($i = 0; $i < $numChars; $i++) {
                //acrescenta um caractere randomico em cada ciclo
                $codigo .= substr($caracteres, rand(0, strlen($caracteres)), 1);
            }
            return $codigo;
        }

        // =======================================================
        public static function CriarCodigoAlfanumericoSemSinais($numChars)
        {
            //cria um código aleatório alfanumérico
            $codigo='';
            $caracteres = 'abcdefghijklmnoprstuvwxyzABCDEFGHIJKLMNOPRSTUVWXYZ0123456789';
            for ($i = 0; $i < $numChars; $i++) {
                //acrescenta um caractere randomico em cada ciclo
                $codigo .= substr($caracteres, rand(0, strlen($caracteres)), 1);
            }
            return $codigo;
        }

        // =======================================================
        public static function CriarLOG($mensagem, $utilizador)
        {
            //cria um registo em LOGS
            $gestor = new cl_gestorBD();
            $data_hora = new DateTime();
            $parametros = [
                ':data_hora'        => $data_hora->format('Y-m-d H:i:s'),
                ':utilizador'       => $utilizador,
                ':mensagem'         => $mensagem
            ];
            $gestor->EXE_NON_QUERY(
                'INSERT INTO soli_logs(data_hora, utilizador, mensagem)
                 VALUES(:data_hora, :utilizador, :mensagem)',
                $parametros
            );
        }

        // =======================================================
        public static function CriarLOG_cliente($mensagem, $colaborador)
        {
            //cria um registo em LOGS
            $gestor = new cl_gestorBD();
            $data_hora = new DateTime();
            $parametros = [
                    ':data_hora'        => $data_hora->format('Y-m-d H:i:s'),
                    ':colaborador'      => $colaborador,
                    ':mensagem'         => $mensagem
                ];
            $gestor->EXE_NON_QUERY(
                'INSERT INTO soli_logs_colaboradores(data_hora, colaborador, mensagem)
                     VALUES(:data_hora, :colaborador, :mensagem)',
                $parametros
            );
        }

        // =======================================================
        public static function Permissao($index)
        {
            //verifica se o utilizador com sessão ativa, tem permissão para a funcionalidade
            if (substr($_SESSION['permissoes'], $index, 1) == 1) {
                return true;
            } else {
                return false;
            }
        }

        // =======================================================
        public static function cargo($index)
        {
            //verifica se o utilizador com sessão ativa, tem permissão para a funcionalidade
            if (substr($_SESSION['cargo'], $index, 1) == 1) {
                return true;
            } else {
                return false;
            }
        }


        public static function Paginacao($source, $pagina_atual, $itens_por_pagina, $total_itens)
        {// source é o link que irá aparecer na URL
            //criar e controlar o mecanismo de paginação e a respectiva navegação
            $max_paginas =  ceil($total_itens/$itens_por_pagina);
     
            echo '<div style="font-size:30px">';
     
            //pagina anterior
            if ($pagina_atual == 1) {
                echo ' <span style="font-size:38px;color:green"> « </span>';
            } else {
                echo '<a href="'.$source.'&p='.($pagina_atual-1).'"> 
                <span style="font-size:38px;color:green"> « </span>
                 </a>' ; //p de numero de pagina
            }
     
     
            echo ' <span style="font-size:18px;color:green"> &nbsp &nbsp </span>';
     
            //pagina seguinte
            if ($pagina_atual == $max_paginas) {
                echo '  <span style="font-size:38px;color:green"> » </span>  &nbsp  <span style="font-size:14px;color:green"> Total '.$total_itens  .'</span>' ;
            } else {
                echo '<a href="'.$source.'&p='.($pagina_atual+1).'"> 
                <span style="font-size:38px;color:green"> » </span>
                 </a> &nbsp  <span style="font-size:16px;color:green"> Total  '.$total_itens .'</span>' ;
            }
     
     
            echo '</div>';
        }



























        // calcular kilos para metros

        public static function calculaKilosMetrosCobre($diametro, $metros){
	
    $kilos = 0;
   if($diametro == 0.63){
   $kilos = $metros * 0.003001272;

   }elseif($diametro == 0.64){
       $kilos = $metros * 0.003001272;

   }elseif($diametro == 0.80){
       $kilos = $metros * 0.004;

    }elseif($diametro == 0.8){
        $kilos = $metros * 0.004;

      }elseif($diametro == 1.13){
       $kilos = $metros * 0.009009;	

   }elseif($diametro == 1.23){
       $kilos = $metros * 0.01030927835051546391752577319588;	

   }elseif($diametro == 1.38){
       $kilos = $metros * 0.012999506;	

   }elseif($diametro == 1.63){
       $kilos = $metros * 0.0190114068;

   }elseif($diametro == 1.70){
       $kilos = $metros * 0.02;

   }elseif($diametro == 1.80){
       $kilos = $metros * 0.0229985;

   }elseif($diametro == 1.85){
       $kilos = $metros * 0.0243593;

   }elseif($diametro == 1.97){
       $kilos = $metros * 0.027027027;	

   }elseif($diametro == 2.05){
       $kilos = $metros * 0.02900063;

   }elseif($diametro == 2.06){
       $kilos = $metros * 0.030000300;

   }elseif($diametro == 2.09){
       $kilos = $metros * 0.0030769230;		

   }elseif($diametro == 2.10){
       $kilos = $metros * 0.031005829;

   }elseif($diametro == 2.14){
       $kilos = $metros * 0.03195704;
       
   }elseif($diametro == 2.17){
       $kilos = $metros * 0.0032708599;
       
   }elseif($diametro == 2.18){
       $kilos = $metros * 0.03296739;

    }elseif($diametro == 2.25){
       $kilos = $metros * 0.03488574;

    }elseif($diametro == 2.46){
       $kilos = $metros * 0.042338795;	

    }elseif($diametro == 2.50){
       $kilos = $metros * 0.04413062;

    }elseif($diametro == 2.52){
       $kilos = $metros * 0.044759845;

    }elseif($diametro == 2.57){
       $kilos = $metros * 0.045993927;

    }elseif($diametro == 2.60){
       $kilos = $metros * 0.04699910;

   }elseif($diametro == 2.65){
       $kilos = $metros * 0.04877097;
       
   }elseif($diametro == 2.72){
       $kilos = $metros * 0.05149065;
       
   }elseif($diametro == 2.76){
       $kilos = $metros * 0.053183002;
       
   }elseif($diametro == 2.80){
       $kilos = $metros * 0.05499037;
    }elseif($diametro == 2.80){
        $kilos = $metros * 0.05499037;

   }elseif($diametro == 2.85){
       $kilos = $metros * 0.055555555;	

   }elseif($diametro == 2.90){
       $kilos = $metros * 0.0576934;	

   }elseif($diametro == 3.00){
       $kilos = $metros * 0.0625;

   }elseif($diametro == 3){
       $kilos = $metros * 0.0625;
       
   }elseif($diametro == 3.15){
       $kilos = $metros * 0.06939625;

   }elseif($diametro == 3.2){
       $kilos = $metros * 0.07204610;

   }elseif($diametro == 3.25){
       $kilos = $metros * 0.074349442;

   }elseif($diametro == 3.42){
       $kilos = $metros * 0.08535336;

   }elseif($diametro == 3.50){
       $kilos = $metros * 0.091743119;

   }elseif($diametro == 3.55){
       $kilos = $metros * 0.096246390;

   }elseif($diametro == 3.62){
       $kilos = $metros * 0.10334849;

   }elseif($diametro == 3.75){
       $kilos = $metros * 0.119760479;															
   }else{
       $kilos =  0;	
   }
   
   return number_format($kilos, 0, '.', '');
}



public static  function calculaKilosMetrosAluminio($diametro, $metros){
	
    $kilos = 0;
   if($diametro == 3.01){
   $kilos = $metros * 0.019;

   }elseif($diametro == 2.03){
       $kilos = $metros * 0.009;

   }elseif($diametro == 3.20){
       $kilos = $metros * 0.0220006006;

      }elseif($diametro == 3.11){
       $kilos = $metros * 0.019995;	

   }elseif($diametro == 2.55){
       $kilos = $metros * 0.014;	

   }elseif($diametro == 2.13){
       $kilos = $metros * 0.01;	

   }elseif($diametro == 1.70){
       $kilos = $metros * 0.006;

    }elseif($diametro == 1.80){
        $kilos = $metros * 0.007;

   }elseif($diametro == 2.93){
       $kilos = $metros * 0.018;

   }elseif($diametro == 2.99){
       $kilos = $metros * 0.019;


    }elseif($diametro == 2.50){
        $kilos = $metros * 0.0130515;

    }elseif($diametro == 3.11){
        $kilos = $metros * 0.019997;

    }elseif($diametro == 2.57){
        $kilos = $metros * 0.0219947;

    }elseif($diametro == 2.62){
        $kilos = $metros * 0.015;

    }elseif($diametro == 2.72){
        $kilos = $metros * 0.016;

    }elseif($diametro == 5.50){
        $kilos = $metros * 0.066;

    }elseif($diametro == 4.35){
        $kilos = $metros * 0.043;

    }elseif($diametro == 2.88){
        $kilos = $metros * 0.018;

    }elseif($diametro == 2.19){
        $kilos = $metros * 0.01;

    }elseif($diametro == 2.38){
        $kilos = $metros * 0.012;

    }elseif($diametro == 3.55){
        $kilos = $metros * 0.027;

    }elseif($diametro == 4.09){
        $kilos = $metros * 0.0360012;

    }elseif($diametro == 2.58){
        $kilos = $metros * 0.014;

    }elseif($diametro == 3.35){
        $kilos = $metros * 0.024064;

    }elseif($diametro == 3.00){
        $kilos = $metros * 0.0018987;

    }elseif($diametro == 4.00){
        $kilos = $metros * 0.034;

    }elseif($diametro == 3.18){
        $kilos = $metros * 0.020996;

    }elseif($diametro == 2.92){
        $kilos = $metros * 0.018;

    }elseif($diametro == 2.00){
        $kilos = $metros * 0.007970;

    }elseif($diametro == 4.61){
        $kilos = $metros * 0.04499;

    }elseif($diametro == 4.77){
        $kilos = $metros * 0.04799;

  														
   }else{
       $kilos =  0;	
   }
   
   return number_format($kilos, 0, '.', '');
}



public static function calculaKilosMetrosLiga($diametro, $metros){
	
    $kilos = 0;
   if($diametro == 2.32){
   $kilos = $metros * 0.011;

   }elseif($diametro == 2.80){
       $kilos = $metros * 0.0170034;

   }elseif($diametro == 2.50){
       $kilos = $metros * 0.0129957;

      }elseif($diametro == 3.15){
       $kilos = $metros * 0.0210050;	

   }elseif($diametro == 3.08){
       $kilos = $metros * 0.0200020;	

   }elseif($diametro == 2.10){
       $kilos = $metros * 0.00906;	


    }elseif($diametro == 2.00){
        $kilos = $metros * 0.00898978;

    }elseif($diametro == 2.15){
        $kilos = $metros * 0.01;

    }elseif($diametro == 2.87){
        $kilos = $metros * 0.01699907;

    }elseif($diametro == 2.25){
        $kilos = $metros * 0.01100743;

    }elseif($diametro == 3.45){
        $kilos = $metros * 0.025;

    }elseif($diametro == 3.50){
        $kilos = $metros * 0.026;

    }elseif($diametro == 2.79){
        $kilos = $metros * 0.017;

    }elseif($diametro == 4.00){
        $kilos = $metros * 0.034;

    }elseif($diametro == 3.00){
        $kilos = $metros * 0.018993;
  						
   }else{
       $kilos =  0;	
   }
   
   return number_format($kilos, 0, '.', '');
}





} // fim da classe de funções
        
  // calcular kilos para metros

function calculaKilosMetros($diametro, $kilos){
	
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
        echo'Diâmetro inválido';
   }
   
   return number_format($metros, 0, '.', '');
}

?>