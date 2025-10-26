<?php 
    // ========================================
    // SEM PERMISSÂO
    // ========================================

    // verificar a sessão
    if(!isset($_SESSION['a'])){
        exit();
    }

?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-6 card m-3 p-3"><!--só col a coluna abrange toda a largura da pagina-->
           <div class="text-center">  
              <h1><i class="fa fa-exclamation-triangle" style="color:red" ></i></h1>
              <p class="text-center text-danger h5"> <i class="far fa-sad-tear h2 text-warning font-weight-bold"></i> Desculpe<br>
                Mas, ou não tem permissão para esta funcionalidade, ou terá que fazer login acima, ou registar-se.</p> 

               <a href="?a=inicio" class="btn btn-primary btn-size-150 shadow">
               <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
            </div>
        
        </div>        
    </div>
</div>
