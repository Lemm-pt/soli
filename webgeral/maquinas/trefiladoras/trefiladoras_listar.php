<?php

   // verificar a sessão por segurança impede a entrada através da URL
   if(!isset($_SESSION['a'])){
    exit();
}



$gestor = new cl_gestorBD();

if($_SERVER['REQUEST_METHOD'] == 'POST') : 

    $parametros = [ ':id_colaborador' => $_SESSION['id_colaborador'] ];
$ordens = $gestor->EXE_QUERY('SELECT * FROM soli_tr
               WHERE  id_colaborador = :id_colaborador', $parametros);
  
else:

$ordens = $gestor->EXE_QUERY('SELECT * FROM soli_tr ORDER BY id_ordem DESC');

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

        <form action="?a=trefiladoras_listar" method="post">
            <button class="btn btn-info btn-size-300 ml-3 bg-info m-2 button_anime ">
                <i class="fas fa-chart-line h1"></i> &nbsp <span class="h4"> Meus registos</span></button>
                <a href="?a=trefiladoras_listar" class="btn btn-primary btn-size-300 ml-3 bg-primary m-2 button_anime">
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
                id="myInput" type="text" placeholder="exp: tr 12, cobre, 2.55">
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
                <th>Diâmetro</th>
                <th>Material</th>
                <th>Bobines</th>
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
                    <a href="?a=trefiladoras_ver&id=<?php echo $ordem['id_ordem'] ?>">
                        <?php echo $ordem['produto'] ?>
                    </a>
                </td>


                <td class="text-success">
                    <a href="?a=trefiladoras_ver&id=<?php echo $ordem['id_ordem'] ?>">
                        <?php echo $ordem['maquina'] ?>
                    </a>
                </td>

                <td>
                    <a href="?a=trefiladoras_ver&id=<?php echo $ordem['id_ordem'] ?>">
                        <?php echo $ordem['diametro'] ?>
                    </a>
                </td>

                <td style="color:chartreuse">
                    <?php echo $ordem['material'];?>

                </td>

                <td><?php echo $ordem['total_bobines'] ?></td>


                <td class="text-primari h6">
                    <a href="?a=colaboradores_dados&id=<?php echo $ordem['id_colaborador'] ?>">
                        <i class="fas fa-search "></i> &nbsp <?php echo $colaborador[0]['nome']?>
                    </a>
                </td>

                <td class="text-secondary"><?php 
                  echo $ordem['atualizado_em']; ; 
                ?></td>



                <td>
                    <a href="?a=trefiladoras_ver&id=<?php echo $ordem['id_ordem'] ?>">
                        <i class="fas fa-search h5 text-success"></i>
                    </a>
                </td>
                <td>
                    <a href="?a=trefiladoras_editar&id=<?php echo $ordem['id_ordem'] ?>">
                        <i class="fas fa-pencil-alt text-warning h5"></i>
                    </a>
                </td>
                <td>
                    <a href="?a=trefiladoras_eliminar&id=<?php echo $ordem['id_ordem'] ?>">
                        <i class="fas fa-trash-alt text-danger h5"></i>
                    </a>
                </td>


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
                <td class="h6" style="color:chartreuse"></td>
                <td class="h6" style="color:chartreuse"></td>
                <td class="h5 text-danger ">Remover</td>
                <td class="h5 text-danger ">Tudo </td>





                <td>
                    <a href="?a=trefiladoras_eliminar_tudo" class="text-danger ">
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

    //         searching: true,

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
    //             "sSearch": "Pesquisar por qualquer tipo de parâmetro<br>Exemplo(tr 7, 2.55, aluminio)",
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
    // 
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
                       SELECT * FROM soli_tr '); 
    

 
$dmc1       = 0;
$samp2      = 0;
$samp3      = 0;
$samp4      = 0;
$liga5      = 0;
$liga8      = 0;
$liga12     = 0;
$cobre6     = 0;
$cobre7     = 0;
$cobre11    = 0;
$cobre13    = 0;
$tr9_10       = 0;



$percentagem_dmc1    = 0;
$percentagem_samp2   = 0;
$percentagem_samp3   = 0;
$percentagem_samp4   = 0;
$percentagem_liga5   = 0;
$percentagem_liga8   = 0;
$percentagem_liga12  = 0;
$percentagem_cobre6  = 0;
$percentagem_cobre7  = 0;
$percentagem_cobre11 = 0;
$percentagem_cobre13 = 0;
$percentagem_tr9_10    = 0; 





                     
   foreach ($numero_maquinas as $maquina) {

 

     if($maquina['maquina'] == 'TR 1 DMC'){
        //$ferramenta = $produto_categoria['categoria'];
        $dmc1++;
     }

     if($maquina['maquina'] == 'TR 2 Samps'){
        //$ferramenta = $produto_categoria['categoria'];
        $samp2++;
     }

     if($maquina['maquina'] == 'TR 3 Samps'){
        //$ferramenta = $produto_categoria['categoria'];
        $samp3++;
     }

     if($maquina['maquina'] == 'TR 4 Samps'){
        //$ferramenta = $produto_categoria['categoria'];
        $samp4++;
     }

     if($maquina['maquina'] == 'TR 5 Liga'){
        //$ferramenta = $produto_categoria['categoria'];
        $liga5++;
     }

     if($maquina['maquina'] == 'TR 6 Cobre'){
        //$ferramenta = $produto_categoria['categoria'];
        $cobre6++;
     }

     if($maquina['maquina'] == 'TR 7 Cobre'){
        //$ferramenta = $produto_categoria['categoria'];
        $cobre7++;
     }

     if($maquina['maquina'] == 'TR 8 Liga'){
        //$ferramenta = $produto_categoria['categoria'];
        $liga8++;
     }

     if($maquina['maquina'] == 'TR 9 Aluminio' || $maquina['maquina'] == 'TR 10 Aluminio'){
        //$ferramenta = $produto_categoria['categoria'];
        $tr9_10++;
     }

     if($maquina['maquina'] == 'TR 11 Cobre'){
        //$ferramenta = $produto_categoria['categoria'];
        $cobre11++;
     }

     if($maquina['maquina'] == 'TR 12 Liga'){
        //$ferramenta = $produto_categoria['categoria'];
        $liga12++;
     }

     if($maquina['maquina'] == 'TR 13 Cobre'){
        //$ferramenta = $produto_categoria['categoria'];
        $cobre13++;
     }

   } // end foreach 
   


if ($dmc1 != 0) {
    $percentagem_dmc1 = ($dmc1 / $total_ordens) * 100;
}else{$percentagem_dmc1 = 0;
}


if ($samp2 != 0) {
    $percentagem_samp2 = ($samp2 / $total_ordens) * 100;
}else{$percentagem_samp2 = 0;
}

if ($samp3 != 0) {
    $percentagem_samp3 = ($samp3 / $total_ordens) * 100;
}else{$percentagem_samp3 = 0;
}

if ($samp4 != 0) {
    $percentagem_samp4 = ($samp4 / $total_ordens) * 100;
}else{$percentagem_samp4 = 0;
}

if ($liga5 != 0) {
    $percentagem_liga5 = ($liga5 / $total_ordens) * 100;
}else{$percentagem_liga5 = 0;
}

if ($cobre6 != 0) {
    $percentagem_cobre6 = ($cobre6 / $total_ordens) * 100;
}else{$percentagem_cobre6 = 0;
}

if ($cobre7 != 0) {
    $percentagem_cobre7 = ($cobre7 / $total_ordens) * 100;
}else{$percentagem_cobre7 = 0;
}

if ($liga8 != 0) {
    $percentagem_liga8 = ($liga8 / $total_ordens) * 100;
}else{$percentagem_liga8 = 0;
}

if ($tr9_10 != 0) {
    $percentagem_tr9_10 = ($tr9_10 / $total_ordens) * 100;
}else{$percentagem_tr9_10 = 0;
}

if ($cobre11 != 0) {
    $percentagem_cobre11 = ($cobre11 / $total_ordens) * 100;
}else{$percentagem_cobre11 = 0;
}

if ($liga12 != 0) {
    $percentagem_liga12 = ($liga12 / $total_ordens) * 100;
}else{$percentagem_liga12 = 0;
}

if ($cobre13 != 0) {
    $percentagem_cobre13 = ($cobre13 / $total_ordens) * 100;
}else{$percentagem_cobre13 = 0;
}

?>





<!-- ================================================================================================= -->
<!-- ================================================================================================= -->
<!-- Barras de progress -->

<div class="container mt-5 text-center text-primary">

    <div class="text-center h3 mb-5" style="color:#9900cc">Progresso <br> Nº Ordens Máquina</div>

    <p class="h5 mt-3">TR 1 DMC</p>
    <div class="progress  mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_dmc1.'%" aria-valuenow="'.$percentagem_dmc1.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
    </div>

    <p class="h5">TR 2 Samps</p>
    <div class="progress mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-info progress-bar-striped" role="progressbar" style="width: '.$percentagem_samp2.'%" aria-valuenow="'.$percentagem_samp2.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
    </div>

    <p class="h5">TR 3 Samps</p>
    <div class="progress mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-warning progress-bar-striped" role="progressbar" style="width: '.$percentagem_samp3.'%" aria-valuenow="'.$percentagem_samp3.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
    </div>

    <p class="h5">TR 4 Samps</p>
    <div class="progress mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-danger progress-bar-striped" role="progressbar" style="width:'.$percentagem_samp4.'%" aria-valuenow="'.$percentagem_samp4.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
    </div>

    <p class="h5">TR 5 Liga</p>
    <div class="progress mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" style="width:'.$percentagem_liga5.'%" aria-valuenow="'.$percentagem_liga5.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
    </div>

    <p class="h5">TR 6 Cobre</p>
    <div class="progress mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-secondary progress-bar-striped" role="progressbar" style="width:'.$percentagem_cobre6.'%" aria-valuenow="'.$percentagem_cobre6.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
    </div>


    <p class="h5">TR 7 Cobre</p>
    <div class="progress  mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_cobre7.'%" aria-valuenow="'.$percentagem_cobre7.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
    </div>

    <p class="h5">TR 8 Liga</p>
    <div class="progress  mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_liga8.'%" aria-valuenow="'.$percentagem_liga8.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
    </div>

    <p class="h5">TR 9 e TR 10 Aluminio </p>
    <div class="progress  mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_tr9_10.'%" aria-valuenow="'.$percentagem_tr9_10.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
    </div>

    <p class="h5 ">TR 11 Cobre</p>
    <div class="progress  mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_cobre11.'%" aria-valuenow="'.$percentagem_cobre11.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
    </div>

    <p class="h5">TR 12 Liga</p>
    <div class="progress  mb-3" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_liga12.'%" aria-valuenow="'.$percentagem_liga12.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
    </div>

    <p class="h5">TR 13 Cobre</p>
    <div class="progress  mb-5" style=" height: 30px;">
        <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_cobre13.'%" aria-valuenow="'.$percentagem_cobre13.'" aria-valuemin="0" aria-valuemax="100"></div>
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