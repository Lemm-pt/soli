<?php
//===========================
//Perfil alterar password
//=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------
//define o erro para a condição dos ifs(variáveis de bandeira)
$erro = false;
$sucesso = false;
$mensagem = "";


//verifica se foi feito um post porque o form embaixo tem a action para este mesmo script
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    
    //busca os valores inseridos nos inputs
     // a pass atual depois nos $parametros tem que ser já encriptada para comparar com a da BD
    $password_atual = $_POST['text_password_atual'];
    //as duas seguintes apenas precisam ser comparadas entre si e pode ser em texto literal
    //só depois quando fôr para  BD é que será encriptada
    $password_nova_1 = $_POST['text_password_nova_1'];
    $password_nova_2 = $_POST['text_password_nova_2'];

    $gestor = new cl_gestorBD();//tranformar a class no $gestor para as querys

    /*
    1. A password atual tem que ser igual à da BD
    2. A password nova 1 tem que ser igual à nova password 2
    3. alterar password na BD
    NOTA: cuidado com o md5!!!
    */ 

    //==============================================================
    //verificações

    //verifica se a password atual está correta
    $parametros = [
        ':id_utilizador'       =>  $_SESSION['id_utilizador'],
         // a pass atual tem que ser já encriptada para comparar com a da BD
        ':palavra_passe'       =>  md5($password_atual)
         ];

      $dados = $gestor->EXE_QUERY('SELECT id_utilizador, palavra_passe FROM soli_utilizadores
                        WHERE id_utilizador = :id_utilizador
                        AND palavra_passe = :palavra_passe', $parametros);      
           //verificar se se obtive dados nesta query
           if(count($dados) == 0){
               //password atual errada
               $erro = true;
               $mensagem = 'A password atual não está correcta.';
           }

           if(!$erro){
               //verificar se as duas passwords novas coincidem
               if($password_nova_1 != $password_nova_2){
                $erro = true;
                $mensagem = 'A nova password e a sua repetição não correspondem.';
               }
            }

       //finalmente aqui pode se alterar ou actualizar a password na BD porque não tem erros
       if(!$erro){

        $data_atualizacao = new DateTime();//variável para defenir a data de actualização

          $parametros = [
              ':id_utilizador'       =>  $_SESSION['id_utilizador'],
               // encriptar a palavra_passe nova ou 1 ou a 2 é igual
              ':palavra_passe'       =>  md5($password_nova_1),
              ':atualizado_em'       =>  $data_atualizacao->format('Y-m-d H:i:s')
               ];
         
         //agora actualizar na BD, $gestor não precisa de ser = $dados porque não vai buscar dados apenas actualiza a base de dados
        //assim actualizava todos os utilizadores com a nova palavra passe
         //  $gestor->EXE_NON_QUERY('UPDATE utilizadores SET
        //             id_utilizador = :id_utilizador,
        //             palavra_passe = :palavra_passe,
        //             atualizado_em = :atualizado_em
        //             ', $parametros); 

           
         //agora actualizar na BD, $gestor não precisa de ser = $dados porque não vai buscar dados apenas actualiza a base de dados
          $gestor->EXE_NON_QUERY('UPDATE soli_utilizadores SET
                    palavra_passe = :palavra_passe,
                    atualizado_em = :atualizado_em
                    WHERE id_utilizador = :id_utilizador
                    ', $parametros); 

          $sucesso = true;
          $mensagem = 'Password atualizada com sucesso.';

          //--------------------------LOG-----------------------------------
            funcoes::CriarLOG('Utilizador '.$_SESSION['nome']. ' alterou a sua password.', $_SESSION['nome']);
          //________________________________________________________________
        }

}// fecho do if($_SERVER['REQUEST_METHOD'] == 'POST')

?>
    <!-- //==============================================================
    //============================================================== -->

    <!-- // controlar os erros -->
<?php if($erro) :   ?>

<div class="alert alert-danger text-center shadow">
    <?php echo $mensagem  ?>   <!--aqui divulgará a mensagem de erro a qual será atribuida    -->
</div>

<?php endif;  ?>


<?php if($sucesso) :   ?>

<div class="alert alert-success text-center shadow">
    <?php echo $mensagem  ?>   <!--aqui divulgará a mensagem de erro a qual será atribuida    -->
</div>

<?php endif;  ?>

<!-- //==============================================================
    //============================================================== -->

<div class="container">
    <div class="row justify-content-center">
        <div class="col card m-3 p-3"><!--só col a coluna abrange toda a largura da pagina-->
          <h4 class="text-center text-success"> ALTERAR PASSWORD</h4><HR>

          <!--FORMULÁRIO-->
<form action="?a=perfil_alterar_password" method="post"><!--é executado no mesmo script-->

<div class="col-sm-4 offset-sm-4 justify-content-center">
    <div class="form-group">
        <label><i class="fab fa-keycdn text-info h4"></i> Password atual:</label>
        <input type="text" 
               class="form-control" 
               name="text_password_atual"
               required 
               title="No mínimo 3 e no máximo 20 caracteres."
               pattern=".{3,20}"
               > <!-- pattern=".{3,}" assim minimo 3 e maximo infinito-->
    </div>
</div>

<div class="col-sm-4 offset-sm-4 justify-content-center">
    <div class="form-group">
        <label> <i class="fas fa-key text-info h4"></i> Nova password:</label>
        <input type="text" 
               class="form-control" 
               name="text_password_nova_1"
               required 
               title="No mínimo 3 e no máximo 20 caracteres."
               pattern=".{3,20}"
               > <!-- pattern=".{3,}" assim minimo 3 e maximo infinito-->
    </div>
</div>

<div class="col-sm-4 offset-sm-4 justify-content-center">
    <div class="form-group">
        <label> <i class="fas fa-key text-info h4"></i> Repetir a nova password:</label>
        <input type="text" 
               class="form-control" 
               name="text_password_nova_2"
               required 
               title="No mínimo 3 e no máximo 20 caracteres."
               pattern=".{3,20}" 
               > <!-- pattern=".{3,}" assim minimo 3 e maximo infinito-->
    </div>
</div>

<div class="text-center">
    <a href="?a=perfil" class="btn btn-primary btn-size-150 shadow">
    <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
    <button role="submit" class="btn btn-primary btn-size-150 shadow">Alterar</button>                    
</div>

</form>
          

       </div>        
    </div>
</div>
