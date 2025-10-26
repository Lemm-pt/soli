<?php
//===========================
//Perfil menu inicial
//permissao com indice = 4
//=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------

$erro = false;
$mensagem = "";
//verifica se tem permissão para aceder ao seu perfil
if(!funcoes::Permissao(5)){//indice 5 corresponde à permissão de acesso ao perfil em inc/permissoes.php
    $erro = true;
    $mensagem = '<i class="fas fa-exclamation-triangle"></i> Não tem permissão para ver o seu perfil';
}

//=================================================================
//vai buscar todas as informações do utilizador
$gestor = new cl_gestorBD();
$parametros = [
    ':id_utilizador'   =>  $_SESSION['id_utilizador']
];

$dados = $gestor->EXE_QUERY('SELECT * FROM soli_utilizadores 
WHERE id_utilizador = :id_utilizador', $parametros);


 
//============================================================================
//poderia ser assim sem os parametros mas não evita o sql injection e as concatenações
//atrapalham quando faz falta fazer outros comandos de sql como and
// $dados = $gestor->EXE_QUERY('SELECT * FROM utilizadores 
// WHERE id_utilizador ='. $_SESSION['id_utilizador']);
//============================================================================

?>

<?php if($erro) :   ?>

   <h6 class=" alert alert-danger text-center"><?php echo $mensagem   ?></h6>

    <div class="text-center">
       <!-- Voltar -->
       <a href="?a=inicio" class="btn btn-primary btn-size-150 m-3">
       <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
    </div>

<?php else :  ?>
<div class="container">
    <div class="row justify-content-center">
        <div class="col card m-3 p-3 text-center"><!--só col a coluna abrange toda a largura da pagina-->
          <h4 class="text-center text-success"> PERFIL DE UTILIZADOR</h4>

        <!--Dados do utilizador  -->
        <!-- dados de 0 contem todas as informações da base de dados -->
         <p><i class="fa fa-user text-info"></i> 
         <span class="text-dark font-weight-bold"><?php echo $dados[0]['nome'] ?></span></p>
         <p><i class="fa fa-envelope text-info"></i> 
         <span class="text-dark font-weight-bold"><?php echo 'Email: ' .$dados[0]['email'] ?></span></p>
         <p><i class="fa fa-calendar text-info"></i> 
         <span class="text-dark font-weight-bold"><?php echo ' Activo desde '. $dados[0]['criado_em'] ?></span></p>
        
         <p class="text-info"><strong> Tem permissão de:  <i class="fa fa-arrow-down"></i> </strong></p>

         <!-- //==============================================================================================================^ -->

      
         <?php
         $permissoes = include('inc/permissoes.php');
             $id = 0;//para contar o indice
//===========================================================================================
foreach($permissoes as $permissao){  ?> <!--interrupção do foreach  -->
                       

         <div class="checkbox">
          
            <?php // value vai escrever o indice do titulo da permissão dentro de check_permissao[]  ?>
            <?php
               //vamos buscar o valor da permissão dos dados  do utilizador na bd
               // substr() retorna uma parte da string parametros: 1º qual a string 2º onde começa 3º durante quantos caracteres
               $ptemp = substr($dados[0]['permissoes'], $id, 1);//ptemp permissao temporaria
              
            ?>
            
            
            <?php if($ptemp == 1) : ?>
               <span style="color:green" class="permissao-titulo"><?php   echo $permissao['permissao'] ?> </span>  
            <?php endif; ?>
           
       
          </div>
<?php  $id++; } ?>  <!-- //incrementar o indice e fechamento do foreach  -->



     <div class="text-center">
       <!-- Voltar -->
       <a href="?a=inicio" class="btn btn-primary btn-size-150 m-3">
       <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
    </div>
  <?php endif; ?>
    </div>
  </div>
</div>

