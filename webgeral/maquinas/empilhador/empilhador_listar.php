<?php

   // verificar a sessão por segurança impede a entrada através da URL
   if(!isset($_SESSION['a'])){
    exit();
}



$gestor = new cl_gestorBD();

$pedidos = $gestor->EXE_QUERY('SELECT * FROM soli_empilhador ORDER BY id_pedido DESC');

?>


<div class="row">

    <div class="col-sm-4 col-12 mt-2">
        <a href="?a=empilhador" class="btn btn-primary ml-3 text-center">
            <i class="fas fa-arrow-left" aria-hidden="true"></i> &nbsp Voltar
        </a>
    </div>

    <div class="col-sm-8 col-12 mt-2">
        <div class="text-center">
            <h2 class="mt-3 text-primary" id="tabela-inicio"> </h2>

            <i class="fas fa-search h3 text-success"></i> &nbsp <span class="h4 text-success"> Pesquisar...
            </span><br>
            <input class="mb-3 text-dark h4 pesquisa" style="background-color:aquamarine" size="20" height="10px"
                id="myInput" type="text" placeholder="">
            <br>
        </div>
    </div>
</div>


<div class="container text-primary" style="overflow-x:auto;">


    <!-- para tabela resposiva -->
    <!-- style="overflow-x:auto;" para o container
  style="border-collapse: collapse;border-spacing: 0;width: 100%;border: 1px solid ;"  para a tabela
   -->
    <table class="table table-bordered text-center align-middle" id="myTable">
        <thead class="p-1">
            <tr style="border:solid 3px green">
             
                <th class="align-middle text-dark bg-warning border border-info h5">Máquina</th>
                <th class="align-middle text-dark bg-warning border border-info h5" >Pedido</th>
                <th class="align-middle text-dark bg-warning border border-info h5">Pedido por:</th>
                <th class="align-middle text-dark bg-warning border border-info h5">Pedido em:</th>
               
              
                <th class="align-middle text-dark bg-warning border border-info h5" >Pedido para as:</th>


                <th class="align-middle text-dark bg-warning border border-info h5">Remover</th>
            </tr>
        </thead>
        <tbody class="" id="myTable">



            <!-- ============================================================================================================================== -->




            <?php 
          $total_pedidos = 0;
        
    
    
       
    
       foreach($pedidos as $pedido){ 
              $parametros = [ ':id_colaborador' => $pedido['id_colaborador'] ];
        $colaborador = $gestor->EXE_QUERY('SELECT nome FROM soli_colaboradores
                       WHERE  id_colaborador = :id_colaborador', $parametros);

?>

            <tr class="text-info font-weight-bold">
<?php
            if (substr($pedido['maquina'], 0, 2) != 'OU' &&
                substr($pedido['maquina'], 0, 2) != 'Em' &&
                substr($pedido['maquina'], 0, 2) != 'TR' &&
                substr($pedido['maquina'], 0, 2) != 'CN' &&
                substr($pedido['maquina'], 0, 2) != 'Fu' &&
                substr($pedido['maquina'], 0, 2) != 'MB' &&
                substr($pedido['maquina'], 0, 2) != 'Te' 
        ) {

?>



            <td class="text-light align-middle bg-<?php if($pedido['urgente'] == 1)  echo 'danger'; else echo 'success';
            
            ?>"><?php echo $pedido['maquina'] ?> </td>

    

            <td class="align-middle text-primary">
           
               <?php echo $pedido['pedido'] ?> 
           
            </td>
              
            

              

                <td class="text-primary h6 align-middle">
                    <a href="?a=colaboradores_dados&id=<?php echo $pedido['id_colaborador'] ?>">
                        <i class="fas fa-search "></i> &nbsp <?php echo $colaborador[0]['nome']?>
                    </a>
                </td>

                <td class="text-secondary align-middle"><?php echo $pedido['pedido_em'] ?></td>
                <td class="text-secondary align-middle"><?php echo $pedido['horas'] ?> horas</td>



                  <td class="align-middle">
                    <a href="?a=empilhador_eliminar&id=<?php echo $pedido['id_pedido'] ?>">
                        <i class="fas fa-trash-alt text-danger h5"></i>
                    </a></td>
  <?php    $total_pedidos++;  } // fim de if maquinas ?>
                
            </tr>
            <?php
                  



                   } //end foreach?>


        </tbody>
        <tfoot class="p-2">
            <tr style="border:solid 3px #996600">

                <td class="h6" style="color:chartreuse"></td>
                <td class="h5 align-middle" style="color:chartreuse">Total Pedidos: &nbsp <?php echo $total_pedidos ?></td>

                <td class="h5" style="color:chartreuse">  </td>
               
                  
              


                <td class="h5 text-danger " ></td>
                <td class="h5 text-danger align-middle " >Remover Tudo </td>





                <td class="align-middle">
                    <a href="?a=empilhador_eliminar_tudo" class="text-danger ">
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
            //             "sSearch": "Pesquisar",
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

  


    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->






    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->
    <!-- //////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////// -->



    <hr style="border:solid 4px orange">