<?php

// ========================================
    // GESTÃO DE UTILIZADORES
    // ========================================

    // verificar a sessão por segurança impede a entrada através da URL
    if(!isset($_SESSION['a'])){
        exit();
    }


    $erro_permissao = false;
    //verificar permissão
    //Permissao(0) permissão que está associada ao administrador
    //se não tem permissão existe erro
    if(!funcoes::Permissao(1)){
        $erro_permissao = true;

    }

    ?>
<!-- //=========================================================================-->

<?php if($erro_permissao) :  ?>
<?php include('inc/sem_permissao.php') ?>
<?php else :  ?>

<div class="container" style="background-color:#ff00ff">
    <div class="row justify-content-center">
        <div class="col card m-3 p-3" style="background-color:aquamarine">
            <!--só col a coluna abrange toda a largura da pagina-->
            <h4 class="text-center text-success"> GESTÃO DE UTILIZADORES</h4>
            <div class="text-center">
                <a href="?a=inicio" class="btn btn-primary btn-size-150 shadow mb-2">
                    <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>

                <a href="?a=utilizadores_adicionar" class="btn btn-primary btn-size-200 shadow mb-2">
                    <i class="fa fa-user-plus"></i> &nbsp Novo utilizador...</a>
            </div>

            <!-- =================================================================================================================== -->
            <!-- Tabela dos utilizadores registados na base de dados -->
            <div class="row m-3 p-3 " style="background-color:#ff00ff">
                <?php //para centrar e não precisa do col-sx-8  ?>


                <table class="table" style="background-color:aqua">
                    <thead class="thead-dark text-center">

                        <th class="text-center">Editar</th>
                        <!-- <th>Utilizador</th> -->
                        <th>Nome </th>
                        <!-- <th>Email</th> -->
                        <th></th>
                    </thead>
                    <?php
                    $gestor = new cl_gestorBD();
                    $dados_utilizadores = $gestor->EXE_QUERY('
                               SELECT * FROM soli_utilizadores ORDER BY id_utilizador

                               ');
                  ?>
                    <?php foreach($dados_utilizadores as $utilizador ) :  ?>
                    <tr>


                        <td>

                            <!-- =========================================================================================      -->
                            <!-- //analisa o utilizador atual no ciclo -->
                            <?php //definição das variaveis para as condições das opções passadas atraves da url
               
               $id = $utilizador['id_utilizador'];
                //defenir se o dropdown irá aparecer
                $drop = true;
                if ($id == 1 || $id == $_SESSION['id_utilizador']){
                    $drop = false;
                }
                 ?>


                            <?php if($drop) :  ?>

                            <?php // dropdown para o icone de edição de utilizador ?>
                            <div class="dropdown text-center">
                                <i class="fa fa-cog text-primary font-weight-bold" id="d1" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false"> </i>
                                <div class="dropdown-menu" aria-labelledby="d1" style="background-color:#ff9999">
                                    <!-- analisar as opções -->

                                    <a class="dropdown-item" href="?a=editar_utilizador&id=<?php echo $id ?>">
                                        <i class="fa fa-edit"></i> Editar utilizador</a>
                                    <a class="dropdown-item" href="?a=editar_permissoes&id=<?php echo $id ?>">
                                        <i class="fa fa-list"></i> Editar permissões</a>
                                    <a class="dropdown-item" href="?a=eliminar_utilizador&id=<?php echo $id ?>">
                                        <i class="fa fa-trash"></i> Eliminar</a>


                                </div>

                                <?php else :  ?>
                                <div class="text-center">
                                    <i class="fa fa-cog text-muted "></i>
                                </div>
                                <?php endif;  ?>






                                <!-- ================================================================================================                    -->
                        </td>

                        <td class="text-center"> <?php echo $utilizador['nome']  ?></td>
                        <!-- <td  class="text-center">  <?php //echo $utilizador['email']  ?></td> -->


                        <!-- mostra o icone user nos loja_admins -->
                        <?php  //if(substr($_SESSION['permissoes'], $index, 1) == 1){na string o index 0 com 1 é de admin //copiado da função da permissões em funcoes.php?>
                        <?php  if(substr($utilizador['permissoes'], 0, 1) == 1) :   ?>
                        <td> <i class="fas fa-user-cog"></i></td>
                        <?php else :  ?>
                        <td> <i class="fas fa-user text-success"></i></td>
                        <?php endif;  ?>

                    </tr>
                    <?php endforeach;    ?>
                </table>
            </div>
        </div>
        <!-- ======================================================================================================= -->
    </div>
</div>
</div>

<?php endif  ?>