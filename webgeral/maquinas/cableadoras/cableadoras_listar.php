<?php

   // verificar a sessão por segurança impede a entrada através da URL
   if(!isset($_SESSION['a'])){
    exit();
}



$gestor = new cl_gestorBD();

if($_SERVER['REQUEST_METHOD'] == 'POST') : 

    $parametros = [ ':id_colaborador' => $_SESSION['id_colaborador'] ];
$ordens = $gestor->EXE_QUERY('SELECT * FROM soli_cn
               WHERE  id_colaborador = :id_colaborador', $parametros);
  
else:

$ordens = $gestor->EXE_QUERY('SELECT * FROM soli_cn ORDER BY id_ordem DESC');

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

        <form action="?a=cableadoras_listar" method="post">
            <button class="btn btn-info btn-size-300 ml-3 bg-info m-2 button_anime ">
                <i class="fas fa-chart-line h1"></i> &nbsp <span class="h4"> Meus registos</span></button>
                <a href="?a=cableadoras_listar" class="btn btn-primary btn-size-300 ml-3 bg-primary m-2 button_anime">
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
                id="myInput" type="text" placeholder="exp: cn 5, cobre, 2.55">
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
            <a href="?a=cableadoras_ver&id=<?php echo $ordem['id_ordem'] ?>">
               <?php echo $ordem['produto_cn'] ?> 
            </a>
            </td>
                <td class="text-success">
                <a href="?a=cableadoras_ver&id=<?php echo $ordem['id_ordem'] ?>">
                <?php echo $ordem['maquina_cn'] ?> 
            </a></td>




                <td>

                <?php if($ordem['diametro_cn'] != 0 && $ordem['diametro_largura'] == 0): ?>
                <a href="?a=cableadoras_ver&id=<?php echo $ordem['id_ordem'] ?>">
                <?php echo $ordem['diametro_cn'] ?>
               </a>
               <?php endif; ?>
               <?php if($ordem['diametro_largura'] != 0 || $ordem['diametro_altura'] != 0 && $ordem['diametro_cn'] == 0): ?>
                <a href="?a=cableadoras_ver&id=<?php echo $ordem['id_ordem'] ?>">
                <i style="color:green"><strong><span class="text-primary"> LARG: &nbsp </span> <?php echo $ordem['diametro_largura']  ?> &nbsp &nbsp
                                             <span class="text-primary"> ALT:  &nbsp </span> <?php echo $ordem['diametro_altura']  ?> 
                                    </strong></i>
               </a>
               <?php endif; ?>
               
               
                </td>

                <td style="color:chartreuse">
                    <?php echo $ordem['material_cn'];?>

                </td>
                <td><?php echo $ordem['total_bobines_alimentacao_cn'] ?></td>


                <td class="text-primari h6">
                    <a href="?a=colaboradores_dados&id=<?php echo $ordem['id_colaborador'] ?>">
                        <i class="fas fa-search "></i> &nbsp <?php echo $colaborador[0]['nome']?>
                    </a>
                </td>

                <td class="text-secondary"><?php
               
                 echo $ordem['atualizado_em']; 
               ?></td>



                <td>
                    <a href="?a=cableadoras_ver&id=<?php echo $ordem['id_ordem'] ?>">
                        <i class="fas fa-search h5 text-success"></i>
                </a></td>
                <td>
                    <a href="?a=cableadoras_editar&id=<?php echo $ordem['id_ordem'] ?>">
                        <i class="fas fa-pencil-alt text-warning h5"></i>
                    </a></td>
                 <td>
                    <a href="?a=cableadoras_eliminar&id=<?php echo $ordem['id_ordem'] ?>">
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
                <td class="h6" style="color:chartreuse"></td>
                <td class="h6" style="color:chartreuse"></td>
                <td class="h5 text-danger " >Remover</td>
                <td class="h5 text-danger " >Tudo </td>





                <td>
                    <a href="?a=cableadoras_eliminar_tudo" class="text-danger ">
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
                SELECT * FROM soli_cn '); 

 
 
$cn1_bema       = 0;
$caballe        = 0;
$cn5_liga       = 0;
$cn6            = 0;
$cn7_liga       = 0;
$cn8_portier    = 0;
$cn9_cobre      = 0;
$cn14_flynca    = 0;
$cn_15          = 0;
$cn_20          = 0;




$percentagem_cn1_bema     = 0;
$percentagem_caballe      = 0;
$percentagem_cn5_liga     = 0;
$percentagem_cn6          = 0;
$percentagem_cn7_liga     = 0;
$percentagem_cn8_portier  = 0;
$percentagem_cn9_cobre    = 0;
$percentagem_cn14_flynca  = 0;
$percentagem_cn_15        = 0;
$percentagem_cn_20        = 0;






                     
   foreach ($numero_maquinas as $maquina) {

 

     if($maquina['maquina_cn'] == 'CN 1 Bema'){
      
        $cn1_bema++;
     }

        if($maquina['maquina_cn'] == 'CN 2 Caballé' 
        || $maquina['maquina_cn'] == 'CN 3 Caballé'
        || $maquina['maquina_cn'] == 'CN 4 Caballé'
        
        ){
        $caballe++;
     }

     if($maquina['maquina_cn'] == 'CN 5 Liga'){
      
        $cn5_liga++;
     }

     if($maquina['maquina_cn'] == 'CN 6'){
      
        $cn6++;
     }

     if($maquina['maquina_cn'] == 'CN 7 Liga'){
    
        $cn7_liga++;
     }

     if($maquina['maquina_cn'] == 'CN 8 Portier'){
     
        $cn8_portier++;
     }

     if($maquina['maquina_cn'] == 'CN 9 Aluminio e Cobre'){

        $cn9_cobre++;
     }

     if($maquina['maquina_cn'] == 'CN 14 Flynca'){
      
        $cn14_flynca++;
     }


     if($maquina['maquina_cn'] == 'CN 15'){
       
        $cn_15++;
     }

     if($maquina['maquina_cn'] == 'CN 20'){
     
        $cn_20++;
     }

   } // end foreach 
   


if ($cn1_bema != 0) {
    $percentagem_cn1_bema = ($cn1_bema / $total_ordens) * 100;
}else{$percentagem_cn1_bema = 0;
}


if ($caballe != 0) {
    $percentagem_caballe = ($caballe / $total_ordens) * 100;
}else{$percentagem_caballe = 0;
}

if ($cn5_liga != 0) {
    $percentagem_cn5_liga = ($cn5_liga / $total_ordens) * 100;
}else{$percentagem_cn5_liga = 0;
}

if ($cn6 != 0) {
    $percentagem_cn6 = ($cn6 / $total_ordens) * 100;
}else{$percentagem_cn6 = 0;
}

if ($cn7_liga != 0) {
    $percentagem_cn7_liga = ($cn7_liga / $total_ordens) * 100;
}else{$percentagem_cn7_liga = 0;
}

if ($cn8_portier != 0) {
    $percentagem_cn8_portier = ($cn8_portier / $total_ordens) * 100;
}else{$percentagem_cn8_portier = 0;
}

if ($cn9_cobre != 0) {
    $percentagem_cn9_cobre = ($cn9_cobre / $total_ordens) * 100;
}else{$percentagem_cn9_cobre = 0;
}

if ($cn14_flynca != 0) {
    $percentagem_cn14_flynca = ($cn14_flynca / $total_ordens) * 100;
}else{$percentagem_cn14_flynca = 0;
}

if ($cn_15 != 0) {
    $percentagem_cn_15 = ($cn_15 / $total_ordens) * 100;
}else{$percentagem_cn_15 = 0;
}

if ($cn_20 != 0) {
    $percentagem_cn_20 = ($cn_20 / $total_ordens) * 100;
}else{$percentagem_cn_20 = 0;
}



?>





    <!-- ================================================================================================= -->
    <!-- ================================================================================================= -->
    <!-- Barras de progress -->

    <div class="container mt-5 text-center text-primary">

        <div class="text-center h3 mb-5" style="color:#9900cc">Progresso <br> Nº Ordens Máquina</div>

        <p class="h5 mt-3">CN 1 Bema</p>
        <div class="progress  mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_cn1_bema.'%" aria-valuenow="'.$percentagem_cn1_bema.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
        </div>

        <p class="h5">Caballé</p>
        <div class="progress mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-info progress-bar-striped" role="progressbar" style="width: '.$percentagem_caballe.'%" aria-valuenow="'.$percentagem_caballe.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
        </div>

        <p class="h5">CN 5 Liga</p>
        <div class="progress mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-warning progress-bar-striped" role="progressbar" style="width: '.$percentagem_cn5_liga.'%" aria-valuenow="'.$percentagem_cn5_liga.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
        </div>

        <p class="h5">CN 6</p>
        <div class="progress mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-danger progress-bar-striped" role="progressbar" style="width:'.$percentagem_cn6.'%" aria-valuenow="'.$percentagem_cn6.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
        </div>

        <p class="h5">CN 7 Liga</p>
        <div class="progress mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-primary progress-bar-striped" role="progressbar" style="width:'.$percentagem_cn7_liga.'%" aria-valuenow="'.$percentagem_cn7_liga.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
        </div>

        <p class="h5">CN 8 Portier</p>
        <div class="progress mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-secondary progress-bar-striped" role="progressbar" style="width:'.$percentagem_cn8_portier.'%" aria-valuenow="'.$percentagem_cn8_portier.'" aria-valuemin="0" aria-valuemax="100"></div>
  '
  ?>
        </div>


        <p class="h5">CN 9 Aluminio e Cobre</p>
        <div class="progress  mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_cn9_cobre.'%" aria-valuenow="'.$percentagem_cn9_cobre.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
        </div>

        <p class="h5">CN 14 Flynca</p>
        <div class="progress  mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_cn14_flynca.'%" aria-valuenow="'.$percentagem_cn14_flynca.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
        </div>

        <p class="h5">CN 15 </p>
        <div class="progress  mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_cn_15.'%" aria-valuenow="'.$percentagem_cn_15.'" aria-valuemin="0" aria-valuemax="100"></div>
   '
?>
        </div>

        <p class="h5 ">CN 20</p>
        <div class="progress  mb-3" style=" height: 30px;">
            <?php
  echo '
  <div class="progress-bar bg-success progress-bar-striped" role="progressbar" style="width:'.$percentagem_cn_20.'%" aria-valuenow="'.$percentagem_cn_20.'" aria-valuemin="0" aria-valuemax="100"></div>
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