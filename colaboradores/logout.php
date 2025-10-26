<?php
//===========================
//LOGOUT cliente
//=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------
//guardar o nome do cliente para ser apresentado na despedida antes de destruir a sessão
$nome = $_SESSION['nome_colaborador']; //passar o session nome para a variável para usar depois da sessão ser destruida





  funcoes::DestroiSessaoCliente();//função estatica da class funcoes de funcoes.php
?>

<div class="container">
    <div class="row"><!--tambem existe em vez de center o start e end-->
    <!-- coluna col-md-4  card é como o painel do bootstrap 3  m-3 e p-3 é margin e padding de uma escala de 1 a 5  -->
    <div class="col-sm-4 offset-sm-4 text-center card mt-3 mb-3 p-3 fundo sombra text-success h4">
     <p>Até à próxima visita, <br>
     <b><i class="fas fa-grin-hearts h1 text-warning mt-1"></i> &nbsp <?php echo $nome;   ?></b></p>

     <!-- // adicionar este evento logout à tabela logs função em funcoes.php -->
      <?php funcoes::CriarLOG_cliente('Colaborador '. $nome. ' fez logout.', $nome);
           funcoes::CriarLOG('Colaborador '.$nome.' Efectuou logout.', 'Colaborador: '. $nome);

      ?>
      


     <div class="text-center">
        <a href="?a=home" class="btn btn-primary btn-size-150 sombra">OK</a>
     </div>
        </div>        
    </div>
</div>