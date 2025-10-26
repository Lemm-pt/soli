<?php


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

    class emails{
        
        // =========================================================
        public function EnviarEmail($dados){//$dados array com os parametros mencionaddos embaixo
           //os 3 dados necessários para enviar o email
            // dados[0] = endereço de email do destinatário
            // dados[1] = assunto
            // dados[2] = mensagem
            require 'phpmailer/src/Exception.php';
            require 'phpmailer/src/PHPMailer.php';
            require 'phpmailer/src/SMTP.php';

            //configurações
           // $configs array existente em config.php que contém os valores das variáveis necessárias para o envio do email
           $configs = include('config.php');
		
            $mail = new PHPMailer();
            $mail->isSMTP();
            $mail->SMTPSecure = "ssl";
            $mail->SMTPOptions = array(
                    'ssl' => array(
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                    'allow_self_signed' => true
                    )
                );
            $mail->isHTML();//mensagem escrita em html
            $mail->SMTPDebug = $configs['MAIL_DEBUG'];
            $mail->Host = $configs['MAIL_HOST'];
            $mail->Port = $configs['MAIL_PORT'];
            $mail->SMTPAuth = true;
            $mail->Username = $configs['MAIL_USERNAME'];                        
            //$mail->Username = 'fsdfdsf';                        
            $mail->Password = $configs['MAIL_PASSWORD'];
            $mail->setFrom ($configs['MAIL_FROM'], 'SOLI');//
            $mail->addAddress($dados[0], $dados[0]);//$GERALSTOCK array que vem por parametro em recuperara-password é ($temp)
            $mail->CharSet = "UTF-8";
            $mail->True;
            $mail->WordWrap = 50;
            //assunto
            $mail->Subject = $dados[1];
            //mensagem
            $mail->Body =  $dados[2];               
            //envio da mensagem
            $enviada = false;
            if($mail->send()){ $enviada = true; }
            return $enviada;

            if(!$mail->Send()) // Envia o email
            { 
                echo "Erro no envio do email";
          } 
        }
                
        // =========================================================
        public function EnviarEmailCliente($dados){

            // dados[0] = endereço de email do cliente
            // dados[1] = assunto
            // dados[2] = mensagem
            require 'phpmailer/src/Exception.php';
            require 'phpmailer/src/PHPMailer.php';
            require 'phpmailer/src/SMTP.php';

            //configurações
            $configs = include('config.php');
		
            $mail = new PHPMailer();
            $mail->isSMTP();
            $mail->SMTPSecure = "ssl";
            $mail->SMTPOptions = array(
                    'ssl' => array(
                    'verify_peer' => true,
                    'verify_peer_name' => true,
                    'allow_self_signed' => true
                    )
                );
            $mail->isHTML();
            $mail->SMTPDebug = $configs['MAIL_DEBUG'];
            $mail->Host = $configs['MAIL_HOST'];
            $mail->Port = $configs['MAIL_PORT'];
            $mail->SMTPAuth = true;
            $mail->Username = $configs['MAIL_USERNAME'];                        
            //$mail->Username = 'fsdfdsf';                        
            $mail->Password = $configs['MAIL_PASSWORD'];
            $mail->setFrom ($configs['MAIL_FROM'], 'SOLI');
            $mail->addAddress($dados[0], $dados[0]);
            $mail->CharSet = "UTF-8";
            $mail->True;
            $mail->WordWrap = 50;
            //assunto
            $mail->Subject = $dados[1];
            //mensagem
            $mail->Body = $dados[2];               
            //envio da mensagem
            $enviada = false;
            if($mail->send()){ $enviada = true; }
            return $enviada;

            if(!$mail->Send()) // Envia o email
             { 
                 echo "Erro no envio do email";
           } 
        }
    }
?>