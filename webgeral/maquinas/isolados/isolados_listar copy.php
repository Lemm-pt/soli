<?php

   // verificar a sessão por segurança impede a entrada através da URL
   if(!isset($_SESSION['a'])){
    exit();
}



$gestor = new cl_gestorBD();
if($_SERVER['REQUEST_METHOD'] == 'POST') : 

    $parametros = [ ':id_colaborador' => $_SESSION['id_colaborador'] ];
$ordens = $gestor->EXE_QUERY('SELECT * FROM soli_le
               WHERE  id_colaborador = :id_colaborador', $parametros);
  
else:

$ordens = $gestor->EXE_QUERY('SELECT * FROM soli_le ORDER BY id_ordem DESC');

endif;

?>


<div class="row">

    <div class="col-sm-4 col-12 mt-2 text-center">
        <a href="?a=inicio" class="btn btn-primary ml-3 text-center">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> &nbsp INÍCIO
        </a>
    </div>

    <?php if(funcoes::VerificarLoginCliente()) :   ?>
    <div class="col-sm-4 col-12 mt-2 text-center">

        <form action="?a=isolados_listar" method="post">
            <button class="btn btn-info btn-size-300 ml-3 bg-info m-2 button_anime ">
                <i class="fas fa-chart-line h1"></i> &nbsp <span class="h4"> Meus registos</span></button>
                <a href="?a=isolados_listar" class="btn btn-primary btn-size-300 ml-3 bg-primary m-2 button_anime">
                <i class="fab fa-staylinked h1"></i> &nbsp <span class="h4"> Todos </span></a>
        </form>
    </div>

    <?php endif; ?>
    
    <div class="col-sm-4 col-12 mt-2">
        <div class="text-center">
            <h2 class="mt-3 text-primary" id="tabela-inicio"> </h2>

            <i class="fas fa-search h4 text-success"></i> &nbsp <span class="h6 text-success"> Pesquisar por qualquer parâmetro
            </span><br>
            <input class="mb-3 text-dark h4 pesquisa" style="background-color:aquamarine" size="20" height="10px"
                id="myInput" type="text" placeholder="exp: le 4, , nome produto">
            <br>
        </div>
    </div>

   
</div>


<div class="container text-primary mt-4" style="overflow-x:auto;">


    <!-- para tabela resposiva -->
    <!-- style="overflow-x:auto;" para o container
  style="border-collapse: collapse;border-spacing: 0;width: 100%;border: 1px solid ;"  para a tabela
   -->
    <table class="table table-bordered text-center" id="myTable">
        <thead class="p-2 text-light h5">
            <tr>
                <th>Produto</th>
                <th>Máquina</th>
                <th>Destino</th>
                <th>Inserido por:</th>
                <th>Atualizado em:</th>
                <th class="text-success">Consultar</th>
                <th class="text-warning">Editar</th>


                <th class="text-danger">Remover</th>
            </tr>
        </thead>
        <tbody class="" id="myTable">



            <!-- ============================================================================================================================== -->




            <?php 
          $total_ordens = 0;
        
       
    
       foreach($ordens as $ordem){ 
              $parametros = [ ':id_colaborador' => $ordem['id_colaborador'] ];
        $colaborador = $gestor->EXE_QUERY('SELECT nome FROM soli_colaboradores
                       WHERE  id_colaborador = :id_colaborador', $parametros);


?>
            <tr class="text-info font-weight-bold">

            <td>
            <a href="?a=isolados_ver&id=<?php echo $ordem['id_ordem'] ?>">
               <?php echo $ordem['produto_le'] ?> 
            </a>
            </td>


                <td class="text-success">
                <a href="?a=isolados_ver&id=<?php echo $ordem['id_ordem'] ?>">
                <?php echo $ordem['maquina_le'] ?> </a>
               </td>

               
                <td>
                <a href="?a=isolados_ver&id=<?php echo $ordem['id_ordem'] ?>">
                <?php echo $ordem['destino_le'] ?> 
                 </a></td>

              

                <td class="text-primari h6">
                    <a href="?a=colaboradores_dados&id=<?php echo $ordem['id_colaborador'] ?>">
                        <i class="fas fa-search "></i> &nbsp <?php echo $colaborador[0]['nome']?>
                    </a>
                </td>

                <td class="text-secondary"><?php 
                 echo $ordem['atualizado_em']; 
                ?></td>



                <td>
                    <a href="?a=isolados_ver&id=<?php echo $ordem['id_ordem'] ?>">
                        <i class="fas fa-search h5 text-success"></i>
                </a></td>
                <td>
                    <a href="?a=isolados_editar&id=<?php echo $ordem['id_ordem'] ?>">
                        <i class="fas fa-pencil-alt text-warning h5"></i>
                    </a></td>
                 <td>
                    <a href="?a=isolados_eliminar&id=<?php echo $ordem['id_ordem'] ?>">
                        <i class="fas fa-trash-alt text-danger h5"></i>
                    </a></td>

                
            </tr>
            <?php
                     $total_ordens++;

                   } //end foreach?>


        </tbody>
        <tfoot class="p-2">
            <tr style="border:solid 3px #996600">

                <td class="h6" style="color:chartreuse"></td>
                <td class="h5" style="color:chartreuse">Total</td>

                <td class="h5" style="color:chartreuse"> Ordens:</td>
                <td class="h3" style="color:#9900cc">
                    <?php echo $total_ordens ?>
                </td>



                <td class="h6" style="color:chartreuse"></td>
                <td class="h5 text-danger " >Remover</td>
                <td class="h5 text-danger " >Tudo </td>





                <td>
                    <a href="?a=isolados_eliminar_tudo" class="text-danger ">
                        <i class="fas fa-trash-alt h2"></i>   
                    </a>
                </td>
            </tr>
        </tfoot>



    </table>



    <script>
            // <!-- datatables -->


            // $(document).ready(function() {
            //     $('#myTable').DataTable({

            //         searching: false,

            //         "language": {

            //             "sEmptyTable": "Nenhum registro encontrado",
            //             "sInfo": "Mostrando de _START_ até _END_ de _TOTAL_ registros",
            //             "sInfoEmpty": "Mostrando 0 até 0 de 0 registros",
            //             "sInfoFiltered": "(Filtrados de _MAX_ registros)",
            //             "sInfoPostFix": "",
            //             "sInfoThousands": ".",
            //             "sLengthMenu": "_MENU_ resultados por página",
            //             "sLoadingRecords": "Carregando...",
            //             "sProcessing": "Processando...",
            //             "sZeroRecords": "Nenhum registro encontrado",
            //             "sSearch": "Pesquisar por qualquer tipo de parâmetro",
            //             "oPaginate": {
            //                 "sNext": "Próximo",
            //                 "sPrevious": "Anterior",
            //                 "sFirst": "Primeiro",
            //                 "sLast": "Último"
            //             },
            //             "oAria": {
            //                 "sSortAscending": ": Ordenar colunas de forma ascendente",
            //                 "sSortDescending": ": Ordenar colunas de forma descendente"
            //             },
            //             "select": {
            //                 "rows": {
            //                     "_": "Selecionado %d linhas",
            //                     "0": "Nenhuma linha selecionada",
            //                     "1": "Selecionado 1 linha"
            //                 }
            //             }
            //         }
            //     });
            // });
            </script>


</div>

<!-- input de pesquisa -->
<script>
$(document).ready(function() {
    $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#myTable tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>


  <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->


    <!-- Barras de progresso de categorias -->

    <?php
  
  $numero_maquinas = $gestor->EXE_QUERY('
                SELECT * FROM soli_le '); 

 
 
$Maillifer_1          = 0;
$Maillifer_2          = 0;
$Francisshaw          = 0;
$Gaulder              = 0;
$Troester_1           = 0;
$Troester_2           = 0;






$percentagem_Maillifer_1  = 0;
$percentagem_Maillifer_2  = 0;
$percentagem_Francisshaw  = 0;
$percentagem_Gaulder      = 0;
$percentagem_Troester_1   = 0;
$percentagem_Troester_2   = 0;







                     
   foreach ($numero_maquinas as $maquina) {

 

     if($maquina['maquina_le'] == 'LE 1 Maillifer'){
      
        $Maillifer_1++;
     }

   

     if($maquina['maquina_le'] == 'LE 2 Maillifer'){
      
        $Maillifer_2++;
     }

     if($maquina['maquina_le'] == 'LE 4 Gaulder'){
      
        $Gaulder++;
     }

     if($maquina['maquina_le'] == 'CV 1 Troester'){
    
        $Troester_1++;
     }

     if($maquina['maquina_le'] == 'CV 2 Troester'){
     
        $Troester_2++;
     }

     if($maquina['maquina_le'] == 'LE 3 Francis shaw'){
     
        $Francisshaw++;
     }


     

   } // end foreach 
   


if ($Maillifer_1 != 0) {
    $percentagem_Maillifer_1 = ($Maillifer_1 / $total_ordens) * 100;
}else{$percentagem_Maillifer_1 = 0;
}


if ($Maillifer_2 != 0) {
    $percentagem_Maillifer_2 = ($Maillifer_2 / $total_ordens) * 100;
}else{$percentagem_Maillifer_2 = 0;
}

if ($Francisshaw != 0) {
    $percentagem_Francisshaw = ($Francisshaw / $total_ordens) * 100;
}else{$percentagem_Francisshaw = 0;
}

if ($Gaulder != 0) {
    $percentagem_Gaulder = ($Gaulder / $total_ordens) * 100;
}else{$percentagem_Gaulder = 0;
}

if ($Troester_1 != 0) {
    $percentagem_Troester_1 = ($Troester_1 / $total_ordens) * 100;
}else{$percentagem_Troester_1 = 0;
}

if ($Troester_2 != 0) {
    $percentagem_Troester_2 = ($Troester_2 / $total_ordens) * 100;
}else{$percentagem_Troester_2 = 0;
}





?>





    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
    <!-- Barras de progress -->

    <div class="container mt-5 text-center text-primary">

        <div class="text-center h3 mb-5" style="color:#9900cc">Progresso <br> Nº Ordens Máquina</div>

        <p class="h5 mt-3">LE 1 Maillifer</p>
        <div class="progress  mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_Maillifer_1.'%" aria-valuenow="'.$percentagem_Maillifer_1.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
        </div>

        <p class="h5">LE 2 Maillifer</p>
        <div class="progress mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-info progress-bar-striped" role="progressbar" style="width: '.$percentagem_Maillifer_2.'%" aria-valuenow="'.$percentagem_Maillifer_2.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
        </div>

        <p class="h5">LE 3 Francis shaw</p>
        <div class="progress mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-warning progress-bar-striped" role="progressbar" style="width: '.$percentagem_Francisshaw.'%" aria-valuenow="'.$percentagem_Francisshaw.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
        </div>

        <p class="h5">LE 4 Gaulder</p>
        <div class="progress mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-danger progress-bar-striped" role="progressbar" style="width:'.$percentagem_Gaulder.'%" aria-valuenow="'.$percentagem_Gaulder.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
        </div>

        <p class="h5">CV 1 Troester</p>
        <div class="progress mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" style="width:'.$percentagem_Troester_1.'%" aria-valuenow="'.$percentagem_Troester_1.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
        </div>

        <p class="h5">CV 2 Troester</p>
        <div class="progress mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" style="width:'.$percentagem_Troester_2.'%" aria-valuenow="'.$percentagem_Troester_2.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
        </div>

    

      


    </div>



    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->






    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->



    <hr style="border:solid 4px orange">