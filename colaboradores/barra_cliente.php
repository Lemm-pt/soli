




<?php
//===========================barra cliente=========================

//Verificar a sessão questões de segurança para evitar entrada directa através da url


if(!isset($_SESSION['a'])){
    exit();
}
//----------------------------------------------------------------


?>

<!-- barra cliente -->
<div class="container-fluid barra-cliente">
   <div class="text-right ">


    <!-- cliente logado -->

 <?php if(funcoes::VerificarLoginCliente()) :   ?>
       
  
 
        <!-- dropdown -->
   

   <div class="text-left mb-4" style=" display: flex;">
      <a href="?a=inicio"><img src="images/logo.png" class="logo ml-5" alt="logo" width="57px"></a> 

      <span class="text-center h5"  style="color:blue;
                               margin-left: 17px; 
                               margin-top: 17px; 
                               font-style: italic;
                               font-weight: bold;
                               font-size: 25px;
                               font-family: fantasy, Times, serif;
                               "> SOLI </span>
   </div>

   
<div style="text-align:right; margin-top: -10px">
   <div class="dropdown d-inline ">
          <button class="btn btn-primary ml-2 dropdown-toggle" type="button" id="d1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-cog " ></i> 
       
         </button>

        <div class="dropdown-menu drop fundo sombra text-white" aria-labelledby="d1">
            <a class="dropdown-item" href="?a=perfil"><i class="fas fa-users-cog h5"></i> perfil </a>
          
           
            
              <!-- opções disponíveis apenas para admin -->
          <?php if(funcoes::Permissao(0) || funcoes::Permissao(1) || funcoes::Permissao(2) ): ?>
            <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="?a=utilizadores_gerir"><i class="fas fa-users-cog"></i> Gerir Colaboradores</a>
            
          <?php endif; ?> 

          <?php if(funcoes::Permissao(0) || funcoes::Permissao(1) || funcoes::Permissao(2) ): ?>
            <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="?a=historico_listagem"><i class="fas fa-history"></i> Histórico</a>
            
          <?php endif; ?> 

            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="?a=logout"> <i class="fas fa-person-booth h5"></i> &nbsp Sair</a>
        </div>
   
    <?php //mostrar admin cadeado aberto para aceder sp-admin quando a session de cliente estiver ativada  ?>
    <!-- <div class="d-inline text-right">
            <a href="sp-admin/index.php" class="ml-3"> <i class="fas fa-lock-open"></i>  (Admin)</a> -->
   
   
     <a class="ml-4 mr-3"> <i class="fas fa-user mr-2 " ></i> <?php  echo $_SESSION['nome_colaborador'];  ?> </a> 
    
   </div>
 </div>
 </div>

 <?php else :   ?>
  
   <div class="text-left mb-4" style=" display: flex;">
      <a href="?a=inicio"><img src="images/logo.png" class="logo ml-5" alt="logo" width="57px"></a> 

      <span class="text-center h5"  style="color:blue;
                               margin-left: 17px; 
                               margin-top: 17px; 
                               font-style: italic;
                               font-weight: bold;
                               font-size: 25px;
                               font-family: fantasy, Times, serif;
                               "> SOLI</span>
   </div>
 <div style="text-align:right; margin-top: -10px">
    <div class="dropdown d-inline" style="display: flex; flex-direction: row-reverse;"><?php   //d-inline mantem o login e signup na mesma linha ?>
     <!-- interruptor -->
        <a href="" class=" mr-3" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"> 
        <i class="fas fa-sign-in-alt h4"></i>  ENTRAR</a> 
            <?php // ?a=  a query da url que está asoociada à sessão emcima  ?>
       <!-- caixa -->
       <div class="dropdown-menu" aria-labelledby="dropdownMenuButton" style="background-color:aqua">
        <div class="p-3">
          <form action="?a=login" method="post">

                <input type="text"
                class="form-control mt-1 sombra"
                name="text_numero"
                placeholder="Numero"
                required
                pattern=".{3,50}"
                title="Digite entre 3 e 50 caracteres">


             <input type="password"
                  class="form-control mt-3 sombra"
                  name="text_senha"
                  placeholder="Palvra-passe"
                  required
                  pattern=".{3,20}"
                  title="Digite entre 3 e 20 caracteres"
                  id="text-codigo">
                <button class="rounded-circle bg-success" type="button" id="btn-ver"><i class="fas fa-eye"></i></button>
         
            <div class="text-center mt-2"> 
                 
                  <a href="?a=recuperar_password" 
                     class="text-center text-danger">Esqueceu-se da palavra-passe &nbsp
                     <i class="fab fa-keycdn h3"></i></a>
           </div>
        <div class="text-center"> 
            
           <button class="btn-size-150 button_anime">
           <i class="fab fa-studiovinari h4"></i>&nbsp  Entrar</button>
        </div>
           
           
            


          </form>
        </div>
       </div>
    </div>


        <div class="d-inline mr-3" ><?php   //d-inline mantem o login e signup na mesma linha ?>
           <a href="?a=signup" class="ml-3"> <i class="fas fa-user-plus h4">  </i>  REGISTE-SE</a>
        </div>

        <?php //mostrar admin cadeado aberto para aceder sp-admin quando a session de cliente não estiver ativada  ?>
        <!-- <div class="d-inline text-right">
            <a href="sp-admin/index.php" class="ml-3"> <i class="fas fa-lock-open"></i>  (Admin)</a>
        </div> -->
<?php endif;  ?>



   </div>



   <hr style="border:solid 2px orange">
   </div>
   </div>