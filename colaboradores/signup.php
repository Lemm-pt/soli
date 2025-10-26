<?php
//=========================== signup=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url
if(!isset($_SESSION['a'])){
    exit();
}

//==========================================================================

$erro = false;
$sucesso = false;
$mensagem = '';
$gestor = new cl_gestorBD(); //chamada do gestor

//dados de cliente defenição de variáveis para permanecer no form quando houver um erro
// ao actualizar mostra estas variáveis que estão defenidas nos values
$nome = '';
$email = '';
$numero = '';
$codigo_validacao = '';


?>

<!-- API recaptcha -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>


<?php 

//=========================== permissoes====================================

$total_permissoes = (count(include('inc/permissoes_clientes.php')));
$permissoes = [];//array de permissões //para testes var_dump($permissoes);

 //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
$permissoes_finais = '';//para verificar se as caixas de permissao foram checkadas
for ($i=0; $i < 100; $i++) { 
    if($i<$total_permissoes){//se ainda estiver a analisar dentro do universo das permissões
        
    } else {
        $permissoes_finais.='0';
    } 
} 

//========================================================================0


//=========================== cargo====================================

$total_cargos = (count(include('inc/cargos.php')));
$cargos = [];//array de permissões //para testes var_dump($permissoes);

 //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
$cargos_finais = '';//para verificar se as caixas de permissao foram checkadas
for ($i=0; $i < 100; $i++) { 
    if($i<$total_cargos){//se ainda estiver a analisar dentro do universo das permissões
        
    } else {
        $cargos_finais.='0';
    } 
} 

//========================================================================0

//verifica se foi feito um posto
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

   //recolha dos dados de cliente
    $nome       = $_POST['text_nome'];
    $email      = $_POST['text_email'];
    $numero     = $_POST['text_numero'];
    $senha1     = $_POST['text_senha_1'];
    $senha2     = $_POST['text_senha_2'];
    $permissoes = $permissoes_finais;
    $cargos     = $cargos_finais;








        //cargos
        //contar total de cargos em admin permissoes.php e carregar o array
        $total_cargos = (count(include('inc/cargos.php')));
        $cargos = [];//array de cargos //para testes var_dump($permissoes);
        //aqui não precisa de colocar os [] como no formulário (check_permissoes[] ) 
        if(isset($_POST['check_cargo'])){
            $cargos = $_POST['check_cargo'];//verificar se foi alguma check selecionada
        }
         //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
        $cargos_finais = '';//para verificar se as caixas de permissao foram checkadas
        for ($j=0; $j < 100; $j++) { 
            if($j<$total_cargos){//se ainda estiver a analisar dentro do universo das permissões
                if(in_array($j, $cargos)){//se $i existir dentro do array das permissoes
                    $cargos_finais.='1'; //as permissoes serão igual a 1 na sring       
                } else {// se existe valor defenido será igual a 1 senão a 0
                    $cargos_finais.='0';
                }
            } else {
                $cargos_finais.='1';
            } 
        }   
        //para teste echo $permissoes_finais;//mostra a string com zeros e uns defenidos





              //permissoes
        //contar total de permissoes em admin permissoes.php e carregar o array
        $total_permissoes = (count(include('inc/permissoes_clientes.php')));
        $permissoes = [];//array de permissões //para testes var_dump($permissoes);
        //aqui não precisa de colocar os [] como no formulário (check_permissoes[] ) 
        if(isset($_POST['check_permissao'])){
            $permissoes = $_POST['check_permissao'];//verificar se foi alguma check selecionada
        }
         //ciclo para todas as permissões possíveis no campo permissoes de zeros e uns
        $permissoes_finais = '';//para verificar se as caixas de permissao foram checkadas
        for ($i=0; $i < 100; $i++) { 
            if($i<$total_permissoes){//se ainda estiver a analisar dentro do universo das permissões
                if(in_array($i, $permissoes)){//se $i existir dentro do array das permissoes
                    $permissoes_finais.='1'; //as permissoes serão igual a 1 na sring       
                } else {// se existe valor defenido será igual a 1 senão a 0
                    $permissoes_finais.='0';
                }
            } else {
               
              if($cargos_finais[3] == 1  || 
                 $cargos_finais[4] == 1  ||
                 $cargos_finais[5] == 1  ||
                 $cargos_finais[6] == 1  ||
                 $cargos_finais[7] == 1  ||
                 $cargos_finais[8] == 1  ||
                 $cargos_finais[9] == 1  ||
                 $cargos_finais[10] == 1  ||
                 $cargos_finais[11] == 1  ||
                 $cargos_finais[12] == 1  ||
                 $cargos_finais[13] == 1  ||
                 $cargos_finais[14] == 1  ||
                 $cargos_finais[15] == 1 ) {

                $permissoes_finais[4] = 1;
              }

              if($cargos_finais[16] == 1  || 
              $cargos_finais[17] == 1  ||
              $cargos_finais[18] == 1  ||
              $cargos_finais[19] == 1  ||
              $cargos_finais[20] == 1  ||
              $cargos_finais[21] == 1  ||
              $cargos_finais[22] == 1  ||
              $cargos_finais[23] == 1  ||
              $cargos_finais[24] == 1  ||
              $cargos_finais[25] == 1  ||
              $cargos_finais[26] == 1  ||
              $cargos_finais[27] == 1
              ) {

             $permissoes_finais[5] = 1;
           }


           if($cargos_finais[29] == 1  || 
           $cargos_finais[30] == 1  ||
           $cargos_finais[31] == 1  ||
           $cargos_finais[32] == 1  ||
           $cargos_finais[33] == 1
           ) {

          $permissoes_finais[6] = 1;
        }

        if($cargos_finais[34] == 1  || 
        $cargos_finais[35] == 1  ||
        $cargos_finais[36] == 1  ||
        $cargos_finais[37] == 1  ||
        $cargos_finais[38] == 1  ||
        $cargos_finais[39] == 1
        ) {

       $permissoes_finais[7] = 1;
     }

     if($cargos_finais[0] == 1  || 
        $cargos_finais[1] == 1 
     ) {

    $permissoes_finais[9] = 1;
  }

  if(
    $cargos_finais[3] == 1 &&
    $cargos_finais[4] == 1 &&
    $cargos_finais[5] == 1 &&
    $cargos_finais[6] == 1 &&
    $cargos_finais[7] == 1 &&
    $cargos_finais[8] == 1 &&
    $cargos_finais[9] == 1 &&
    $cargos_finais[10] == 1 &&
    $cargos_finais[11] == 1 &&
    $cargos_finais[12] == 1 &&
    $cargos_finais[13] == 1 &&
    $cargos_finais[14] == 1 &&
    $cargos_finais[15] == 1 &&
    $cargos_finais[16] == 1  &&
    $cargos_finais[16] == 1  &&
    $cargos_finais[16] == 1  &&
    $cargos_finais[16] == 1  &&
    $cargos_finais[16] == 1  &&
    $cargos_finais[16] == 1  &&
    $cargos_finais[16] == 1  &&
    $cargos_finais[17] == 1 &&
    $cargos_finais[18] == 1 &&
    $cargos_finais[19] == 1 &&
    $cargos_finais[20] == 1 &&
    $cargos_finais[21] == 1 &&
    $cargos_finais[22] == 1 &&
    $cargos_finais[23] == 1 &&
    $cargos_finais[24] == 1 &&
    $cargos_finais[25] == 1 &&
    $cargos_finais[26] == 1 &&
    $cargos_finais[27] == 1  &&
    $cargos_finais[29] == 1  &&
    $cargos_finais[30] == 1 &&
    $cargos_finais[31] == 1 &&
    $cargos_finais[32] == 1 &&
    $cargos_finais[33] == 1 &&
    $cargos_finais[34] == 1  &&
    $cargos_finais[35] == 1 &&
    $cargos_finais[36] == 1 &&
    $cargos_finais[37] == 1 &&
    $cargos_finais[38] == 1 &&
    $cargos_finais[39] == 1

  ) {
  
  $permissoes_finais[2] = 1;
  $permissoes_finais[3] = 1;
  }


  } // fim else
  } // fim for  




//  print_r($cargos_finais[3]);



   

    //verifica se as senhas são iguais
    if ($senha1 != $senha2) {
        $erro = true;
        $mensagem = ' As senhas não coincidem.';
    }
   
    //verificar se já existe um cliente com os mesmos dados
    if (!$erro) {
        $parametros = [
         ':nome'     => $nome,
        
      ];

        $dados = $gestor->EXE_QUERY('
                        SELECT * FROM soli_colaboradores WHERE
                        nome          = :nome 
                        ', $parametros);
        //se exister algum resultado(linha) dá erro
        if (count($dados) != 0) {
            $erro = true;
            $mensagem = ' Já existe um colaborador com este nome';
        }
    }

    //verificar se já existe um colaborador com o mesmo numero
    if (!$erro) {
      $parametros = [
          ':numero'  => $numero
       ];
 
      $dados = $gestor->EXE_QUERY('
                         SELECT * FROM soli_colaboradores WHERE
                         numero         = :numero 
                         ', $parametros);
      //se exister algum resultado(linha) dá erro
      if (count($dados) != 0) {
          $erro = true;
          $mensagem = ' &nbsp Já existe um colaborador com este numero';
      }
  }

    //verificar se já existe um cliente com os mesmos dados
    if (!$erro) {
        $parametros = [
            ':email'  => $email
         ];
   
        $dados = $gestor->EXE_QUERY('
                           SELECT * FROM soli_colaboradores WHERE
                           email         = :email 
                           ', $parametros);
        //se exister algum resultado(linha) dá erro
        if (count($dados) != 0) {
            $erro = true;
            $mensagem = ' Já existe um colaborador com este email';
        }
    }

   if($erro){
      echo '<div class=" container alert alert-danger text-center h5 sombra">
      <i class="fas fa-sad-tear h1"></i> &nbsp ' . $mensagem . '</div>';
  
      }  
 

    
    if (!$erro) {
        $codigo_validacao = funcoes::CriarCodigoAlfanumericoSemSinais(15);
        $data = new DateTime();

        $parametros = [
         ':nome'             => $nome,
         ':palavra_passe'    => md5($senha1),
         ':email'            => $email,
         ':numero'           => $numero,
         ':permissoes'       => $permissoes_finais,
         ':cargos'           => $cargos_finais,
         ':codigo_validacao' => $codigo_validacao,
         ':validada'         => 1,
         ':criado_em'        => $data->format('Y-m-d H:i:s'),
         ':atualizado_em'    => $data->format('Y-m-d H:i:s')
      ];

        //regista o cliente na BD
        $gestor->EXE_NON_QUERY('
             INSERT INTO 
             soli_colaboradores
      (nome,  palavra_passe, email, numero, permissoes, cargos, codigo_validacao, validada, criado_em, atualizado_em) 
             VALUES
      (:nome, :palavra_passe, :email, :numero, :permissoes, :cargos, :codigo_validacao, :validada, :criado_em, :atualizado_em) 
       ', $parametros);
      
        //criar log
        funcoes::CriarLOG_cliente('colaborador '. $nome. '  Aderiu à plataforma(ainda sem validação).', 'Utilizador: '. $nome);
        funcoes::CriarLOG('colaborador '.$nome.' Aderiu à plataforma(ainda sem validação).', 'Utilizador: '. $nome);
        
        $sucesso = true;
        $mensagem = 'Registo efectuado com sucesso<br>
                        Poderá agora entrar';

       
            
          
        //==========================================================================================
  


        //========================================================
        //========================================================
        //========================================================
        // envio de email para o utilizador
        $email_a_enviar = new emails();

        //criar o link de ativação
        $config = include('inc/config.php');
        $link = $config['BASE_URL'].'?a=validar&v='.$parametros[':codigo_validacao'];


        // // preparação dos dados do email
        // //$temp array que vai com os parametros para a função EnviarEmail da class emails
        $temp = [
        $email,
        'SOLI APP',
        '<h3 style="color: #ff9900; font-weight: bold; margin-left: 30px;"> 
          Activação da conta de Colaborador
        </h3>


        <h4 style="color: blue; font-weight: bold; margin-left: 30px;">
        Clique ou copie e cole na URL o link seguinte para validar a sua conta de Colaborador:<br><br>
         <span style="color: #660033;">
         <a href="'.$link.'">' .$link. '</a> </span>
        </h4>'
    ];

//  desativei o envio de email para validação de conta, valida direto
      //  $mensagem_enviada = $email_a_enviar->EnviarEmailCliente($temp);


       



   } 
//    if(!$mensagem_enviada) {
//       //aconteceu um erro
//       $erro = true;
//       $mensagem = 'ATENÇÃO: O email não foi enviado com sucesso. Tente novamente.';
//     }

    
  
}

?>

<!-- ======================  ERRO  ========================== -->
<?php if($erro){
    echo '<div class=" container alert alert-danger text-center h5 sombra">
    <i class="fas fa-sad-tear h1"></i> &nbsp ' . $mensagem . '</div>';

    }  
?>

<?php if($sucesso && $erro == false){
    echo '<div class="container alert alert-success text-center h5 sombra">
    <i class="fas fa-smile-wink h1 "></i>  &nbsp ' . $mensagem . '</div>';

    }  
?>



<div class="container signup mt-4 borda fundo" >
    <div class="text-center text-success">
 <h3 class="mt-2 p-2  texto-sombra">  <i class="fas fa-address-card h1 mt-2"></i> &nbsp Registo do colaborador 
       <br>
       
 <!-- =============================================================================================================== -->
        <!-- =============================================================================================================== -->
        <!-- botao para modal info -->
<button type="button" class="btn btn-outline-warning bg-info mt-2"  data-toggle="modal" data-target="#exampleModalCenter">
         <i class="fas fa-info h1 text-light "></i>
</button>

<!-- Modal -->
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title text-success" id="exampleModalLongTitle"><i class="fas fa-user-secret h1"></i> &nbsp Informação</h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body text-info">
    <h5> É soicitado o email do colaborador para uma melhor dinâmica da aplicação<br>
    (Para recuperar a palavra-passe quando se esquecer dela por exemplo)<br>
    Embora a aplicação exerce mecanismos de encriptação para as palavras-passe, recomenda-se que não use as mesmas que usa para os outros sistemas<br>
    Será asegurada a proteção de dados pessoais(para mais informações clique embaixo no link de política de privacidade)
    </h5>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
       
      </div>
    </div>
  </div>
</div>

                       <!-- fim botao para modal info -->
   <!-- =============================================================================================================== -->
        <!-- =============================================================================================================== -->
</h3>   
       
       
       
     
    </div>
   <div class="row ">
       <div class="col-sm-6 offset-sm-3 ">
  <!-- ~----------------------------------------------------------- -->
           <form action="" method="post">

               <!-- Nome  -->
              <div class="form-group mt-2">
                 <input type="text"
                        class="form-control sombra"
                        name="text_nome"
                        placeholder="Nome "
                        value="<?php echo $nome  ?>"
                        required
                        pattern=".{3,20}"
                        title="Digite entre 3 e 20 caracteres" >
              </div>

                 <!-- Email  -->
                 <div class="form-group">
                 <input type="email"
                        class="form-control sombra"
                        name="text_email"
                        placeholder="Email"
                        value="<?php echo $email  ?>"
                        required >
              </div>

               <!-- numero  -->
               <div class="form-group">
                 <input type="text"
                        class="form-control sombra"
                        name="text_numero"
                        placeholder="Número"
                        value="<?php echo $numero  ?>"
                        required 
                        pattern=".{5,5}"
                        title="Requer 5 dígitos ">
              </div>


               <!-- Password 1  -->
               <div class="form-group">
                 <input type="password"
                        class="form-control sombra mt-4"
                        name="text_senha_1"
                        placeholder="palavra-passe"
                        required >
              </div>

               <!-- Password 2 verificação-->
               <div class="form-group">
                 <input type="password"
                        class="form-control sombra"
                        name="text_senha_2"
                        placeholder="Repetir a palavra-passe"
                        required >
              </div>


              

























<!-- 
              <p class="text-center">
    <a class="btn btn-primary sombra mt-2 h5" data-toggle="collapse"
        href="#collapseExample_cargos" role="button" aria-expanded="false"
        aria-controls="collapseExample_cargos">
        <i class="fas fa-mouse-pointer text-danger h2"></i> &nbsp <span class="h5 text-warning"> Cargo ou competência </span> 
    </a>
</p> -->

<div class="collapse" id="collapseExample_cargos">
    <div class="container-fluid text-center">


<div class="caixa_permissoes ">
             <!-- Todas | nenhuma -->
             <div class="mb-3 h5 text-success">

             <a href="#" onclick="checks(false); return false;">  Nenhuma </a>  <br><br><hr>

             <a href="#" class="text-success " onclick="checks(true); return false;">   <input type="checkbox" disabled> Superior hierárquico</a> <br><hr>
               
             </div>
             <?php
             //existe apenas 3 tipos de permissão que se destacam no inicio da string
            // neste caso escolhi só a 1ª a de administrador
            //    string: 1001111111111111111111111111111111111111111111111111111111
             $cargos = include('inc/cargos.php');
             $id = 0;//para contar o indice
//===========================================================================================
foreach($cargos as $cargo){  ?> <!--interrupção do foreach  -->
                       

         <div class="checkbox">
            <label for="check_cargo<?php echo $id  ?>"><!--check_permissao[] array para defenir as checkboxes-->
            <?php // value vai escrever o indice do titulo da permissão dentro de check_permissao[]  ?>
            <?php
               //vamos buscar o valor da permissão dos dados  do utilizador na bd
               // substr() retorna um
                $ptemp = substr($dados_colaborador[0]['cargos'], $id, 1)  ;//a parte da string parametros: 1º qual a string 2º onde começa 3º durante quantos caracteres
             //ptemp permissao temporaria
              
            ?>
            
            
            <?php if($ptemp == 1) : ?>
            <input type="checkbox" name="check_cargo[]" id="check_cargo<?php echo $id  ?>"  value="<?php echo $id  ?>" checked>
            <?php else : ?>
            <input type="checkbox" name="check_cargo[]" id="check_cargo<?php echo $id  ?>"  value="<?php echo $id  ?>" >
            <?php endif; ?>
            <?php //outra  forma mais simples de verificar os checks ?>        
            <?php // $checked = $ptemp == '1' ? 'checked' : ''; ?> 
            <!-- <input type="checkbox" name="check_permissao[]" id="check_permissao"  value="<?php //echo $id  ?>" <?php echo $checked  ?> > -->
       



           <!--indexes do array em admin/permissoes.php vai mostrar os valores destes indexes-->
            <span class="permissao-titulo h5"><?php   echo $cargo['maquina'] ?> </span>
            </label>
            <p class="permissao-sumario"><?php   echo $cargo['pavilhao'] ?></p>
            <hr>
          </div>
<?php  $id++; } ?>  <!-- //incrementar o indice e fechamento do foreach  -->
    </div>

















    </div>
 </div>






























           



 <div class="row mt-3">


   <div class="col-md-12 col-sm-12 col-xs-12">
      <div class=" text-center">
       <!-- recaptcha -->
       <!-- original  <div class="g-recaptcha" data-sitekey="6LeCpKkUAAAAABC_oMhyj8r0VhzET85p2N6UonBB"></div> -->
       <!-- testes  <div class="g-recaptcha" data-sitekey="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI"></div> -->
         <div class="d-inline-flex">
           <div class="g-recaptcha" data-sitekey="6LcEBN4UAAAAAI4CpItjzqHGegUg9Vwe8MDS9OBY"></div>
           <div class="alert alert-danger" id="recaptcha-erro" style="display:none" >Selecione o recaptcha</div>
         </div>
      </div>



   </div>
     <div class="col-md-12 col-sm-12 col-xs-12">

              <!-- aceitação dos termos de utilização -->

              <div class=" form  text-center">
                 <label for="check_termos"> 
                   <input type="checkbox" 
                   name="check_termos" 
                   id="check_termos" 
                   class=" "
                   required 
                   checked>
                   Li e aceito os <a class="text-success" href="#" data-toggle="modal" data-target="#modal-condicoes">
                                      Termos e condições</a>.
                 </label>
              </div>



  <!-- =================================================================================================================================== -->
  <!-- =================================================================================================================================== -->

 <!-- Modal -->
 <div class="modal fade" id="modal-condicoes" tabindex="-1" role="dialog">
  <div class="modal-dialog modal-lg  modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-center">
        <h5 class="modal-title text-center text-white h4" id="exampleModalCenterTitle">Política de privacidade</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>  <?php // faz aparecer o x para fechar ?>
        </button>
      </div>
      <div class="modal-body">
     
        <!-- Mensagem das condições -->
  <div class="modal-condicoes text-dark">
        <p> <h3  class="text-center "><strong>POLÍTICA DE PRIVACIDADE</strong></h3></p> <br /> 
        
   <h4  class="text-center "><strong>PRIVACIDADE E PROTEÇÃO DE DADOS</strong></h4><br /> <br />
 
   <h5  class="text-center "><strong>A aplicação SOLI
 pede dados pessoais?</strong></h5><br /> 







<h6  class="text-center ">
Sim. Através da aplicação SOLI solicita-se o nome, endereço de correio electrónico 
 quando um Utilizador pretende efectuar um registo, entrar na área de login ou submeter o link "comunicação de um erro". 
 Podemos também pedir outro tipo de informações enquadradas em eventos específicos a realizar na aplicação.  </h6>
 <br>
<br>
<h5  class="text-center "><strong>Qual a utilização que a aplicação SOLI dá aos seus dados pessoais?</strong></h5><br /> 

<h6 class="text-center ">
A finalidade da aplicação SOLI
 ao recolher informação pessoal é a de proporcionar aos Utilizadores uma experiência na Internet
 o mais personalizada possível e permitir para estaremos em condições
 de lhe proporcionar um melhor serviço.</h6><br> <br> 

<h5  class="text-center "><strong>A aplicação SOLI pode revelar os seus dados pessoais?</strong></h5><br /> 


 <h6  class="text-center" >
Não. Não obstante, a aplicação SOLI pode revelar à entidade superior competente os Dados Pessoais e qualquer outra informação que esteja
 em seu poder ou seja acessível através dos seus sistemas e que seja requerida de conformidade com as disposições legais 
 e regulamentares aplicáveis ao caso. Todas estas circunstâncias serão prévia e devidamente informadas aos Utilizadores
 pela aplicação SOLI nos casos e na forma em que tal seja legalmente exigível.</h6>
<br> 
<br> 



<h5   class="text-center ">
<strong>Os Utilizadores têm direitos reconhecidos e poderão exercitar esses direitos de acesso,
 cancelamento, rectificação e oposição?<strong> </h5><br>

 <h6 class="text-center">
  Os dados pessoais recolhidos não circularão na rede sem condições de segurança, 
 não serão visualizados e/ou utilizados por terceiros não autorizados para o efeito, são 
 tomadas medidas de segurança apropriadas contra a destruição, acidental ou não autorizada, a perda acidental e também
 contra o acesso, a modificação ou a difusão não autorizados.<p> Os Utilizadores garantem e respondem, em qualquer caso, 
 pela veracidade, exactidão, vigência e autenticidade dos Dados Pessoais fornecidos e comprometem-se a mantê-los devidamente
 actualizados.</p></h6>
<br> <br>


 
<h5  class="text-center "><br> <strong>A aplicação SOLI pode usar os meus dados pessoais para correio directo? </strong> </h5><br> 

<h6  class="text-center "> Sim, nos casos em que os Utilizadores dão o seu consentimento,
 particularmente no caso do item "Esquece-se da palavra-passe", mas também no item “comunicar um erro”. </h6><br> <br>


<h5  class="text-center" ><br><strong>A aplicação SOLI usa cookies? </strong></h5><br>

<h6  class="text-center ">Usamos cookies para lhe permitir uma experiência de navegação agradável e enriquecedora, 
de modo a podermos proporcionar-lhe um serviço personalizado. 
Os cookies são também utilizados como opções técnicas para a navegação na aplicação.
 Nota: Permitir que uma aplicação crie um cookie não confere acesso ao resto do seu computador, 
 quer por parte desse ou de qualquer outra aplicação. Apenas a aplicação que criou o cookie poderá ler o mesmo.</h6><br> 
<br> 



        </div>

      </div>
      <div class="modal-footer bg-success">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Fechar</button>
        <!-- <button type="button" class="btn btn-primary">Save changes</button> -->
      </div>
    </div>
  </div>
</div>
<!-- ============================================================================================ -->   
<!-- ============================================================================================ -->   
  <!-- =================================================================================================================================== -->
  <!-- =================================================================================================================================== -->


              <!-- submeter -->
              <div class=" text-center mb-5 " >
                 <button 
                         class="btn btn-success pl-2 pr-2 sombra">
                         <i class="fas fa-user-plus h3"></i>  &nbsp Registar</button>
              </div>

           </form>
        <!-- ------------------------------------------------------------ -->
     
      </div>
     </div>
   </div>
   </div>
</div>



 

