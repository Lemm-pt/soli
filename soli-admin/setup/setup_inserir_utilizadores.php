<?php
//===========================SETUP INSERIR UTILIZADORES=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}


//inserir utilizador admin
$gestor = new cl_gestorBD();//vai buscar a class de gestão da base de dados em gestorBD.php

// 1º parametros------->Para evitar sql injection funciona como um filtro
// 2º  query
// 3º  inserir o utilizador

//limpar os dados dos utilizadores para quando inserir utilizadores não inserir 
//os que já existem para não ficar repetidos
$gestor->EXE_NON_QUERY('DELETE FROM soli_utilizadores');
//resumir o valor de auto_encrement ao valor inicial para começar o contador do 0
$gestor->EXE_NON_QUERY('ALTER TABLE soli_utilizadores AUTO_INCREMENT = 1');


//variavel para depois converter em string nos parametros assim $data->format('Y-m-d H:i:s'),
$data = new DateTime();//para ser compativel com o sql

//-----------------------------------------------------------------------------------
//utilizador 1 - admin
//defenição dos parametros
$parametros = [//array associativo com os indices e os valores
    //id_utilizador não é necessário porque está como auto_emcremente
         ':nome'            => 'admin',
         ':palavra_passe'   => md5('123'),
         ':email'           => 'lemm.pt@gmail.com',
         ':permissoes'      =>  str_repeat('1', 100), //string que repet num 1 100 vezes
         ':criado_em'       => $data->format('Y-m-d H:i:s'),
         ':atualizado_em'   => $data->format('Y-m-d H:i:s')
];

//------------------------------------------------------------------------------------
//inserir o utilizador
$gestor->EXE_NON_QUERY(
       'INSERT INTO soli_utilizadores(nome, palavra_passe, email, permissoes, criado_em, atualizado_em )
        VALUES(:nome, :palavra_passe, :email, :permissoes, :criado_em, :atualizado_em)', $parametros);
   //os indices tem que ter a mesma quantidade e $parametros corresponde aos valores 
//-----------------------------------------------------------------------------------


//-----------------------------------------------------------------------------------
//utilizador 2 - ana
//defenição dos parametros
$parametros = [//array associativo com os indices e os valores
    //id_utilizador não é necessário porque está como auto_emcremente
         ':nome'            => 'Convidado',
         ':palavra_passe'   => md5('123'),
         ':email'           => 'convidado@teste.com',
         ':permissoes'      =>  str_repeat('1', 100), //string que começa em 0 e é concatenado com repet num 1 99 vezes
         ':criado_em'       => $data->format('Y-m-d H:i:s'),
         ':atualizado_em'   => $data->format('Y-m-d H:i:s')
];

//------------------------------------------------------------------------------------
//inserir o utilizador
$gestor->EXE_NON_QUERY(
       'INSERT INTO soli_utilizadores(nome, palavra_passe, email, permissoes, criado_em, atualizado_em )
        VALUES(:nome, :palavra_passe, :email, :permissoes, :criado_em, :atualizado_em)', $parametros);
   //os indices tem que ter a mesma quantidade e $parametros corresponde aos valores 
//-----------------------------------------------------------------------------------

//utilizador 3 - Luciano
//defenição dos parametros
$parametros = [//array associativo com os indices e os valores
    //id_utilizador não é necessário porque está como auto_emcremente
         ':nome'            => 'luciano',
         ':palavra_passe'   => md5('123'),
         ':email'           => 'lemm777@gmail.com',
         ':permissoes'      =>  '0' . str_repeat('1', 99), //string que começa em 0 e é concatenado com repet num 1 99 vezes
         ':criado_em'       => $data->format('Y-m-d H:i:s'),
         ':atualizado_em'   => $data->format('Y-m-d H:i:s')
];

//------------------------------------------------------------------------------------
//inserir o utilizador
$gestor->EXE_NON_QUERY(
       'INSERT INTO soli_utilizadores(nome, palavra_passe, email, permissoes, criado_em, atualizado_em )
        VALUES(:nome, :palavra_passe, :email, :permissoes, :criado_em, :atualizado_em)', $parametros);
   //os indices tem que ter a mesma quantidade e $parametros corresponde aos valores 
//-----------------------------------------------------------------------------------

//utilizador 4 - Lemm.pt
//defenição dos parametros
$parametros = [//array associativo com os indices e os valores
    //id_utilizador não é necessário porque está como auto_emcremente
         ':nome'            => 'lemm.pt',
         ':palavra_passe'   => md5('123'),
         ':email'           => 'lubiomarona@gmail.com',
         ':permissoes'      =>  str_repeat('1', 100), //string que repet num 1 100 vezes
         ':criado_em'       => $data->format('Y-m-d H:i:s'),
         ':atualizado_em'   => $data->format('Y-m-d H:i:s')
];

//------------------------------------------------------------------------------------
//inserir o utilizador
$gestor->EXE_NON_QUERY(
       'INSERT INTO soli_utilizadores(nome, palavra_passe, email, permissoes, criado_em, atualizado_em )
        VALUES(:nome, :palavra_passe, :email, :permissoes, :criado_em, :atualizado_em)', $parametros);
   //os indices tem que ter a mesma quantidade e $parametros corresponde aos valores 
//-----------------------------------------------------------------------------------
?>

<div class="alert alert-success text-center mr-5 ml-5 h6">
<i class="fas fa-check h3"> </i> &nbsp Utilizadores inseridos com sucesso.</div>