<?php 
    // ========================================
    // routes da página web
    // ========================================

    // verificar a sessão
    if(!isset($_SESSION['a'])){
        exit();
    }

    $a = 'home';
    if(isset($_GET['a'])){
        $a = $_GET['a'];
    }    

    // ========================================
    // ROUTES
    // ========================================
    switch ($a) {

        // =====================================
        // home
        case 'home':                            include_once('webgeral/index.php'); break;                
        case 'inicio':                          include_once('webgeral/index.php'); break;                

        // =====================================
        // colaboradores

        // validar conta de cliente
        case 'validar':                         include_once('colaboradores/validar_cliente.php'); break;
        // login
        case 'login':                           include_once('colaboradores/login.php'); break;
        // signup
        case 'signup':                          include_once('colaboradores/signup.php'); break;
        // logout        
        case 'logout':                          include_once('colaboradores/logout.php'); break;

        // perfil 
        case 'perfil':                          include_once('colaboradores/perfil.php'); break;



       //=================================================================================================================





       case 'recuperar_password':              include_once('colaboradores/recuperar_password.php'); break;
       case 'colaboradores_dados':             include_once('webgeral/colaboradores_dados.php'); break;

       // =====================================
       //alterar password
       case 'perfil_alterar_password':         include_once('users/perfil/perfil_alterar_password.php'); break;
       //alterar email
       case 'perfil_alterar_email':            include_once('users/perfil/perfil_alterar_email.php'); break;
       
       // =====================================
       //opções do administrador
       case 'utilizadores_gerir':              include_once('colaboradores/admin/utilizadores_gerir.php'); break;
       //formulário para adicionar novo colaborador/
       case 'utilizadores_adicionar':          include_once('colaboradores/admin/utilizadores_adicionar.php'); break;
       //editar utilizador/
       case 'editar_utilizador':               include_once('colaboradores/admin/utilizadores_editar.php'); break;
       //editar permissões/
       case 'editar_permissoes':               include_once('colaboradores/admin/utilizadores_permissoes_editar.php'); break;
       //editar cargos/
       case 'editar_cargos':                   include_once('colaboradores/admin/utilizadores_cargos_editar.php'); break;
       //eliminar utilizador colaboradores/
       case 'eliminar_utilizador':             include_once('colaboradores/admin/utilizadores_eliminar.php'); break;


       case 'calendario_antigo':               include_once('webgeral/calendario_antigo.php'); break;
       case 'calendario':                      include_once('webgeral/calendario.php'); break;
       case 'turnos_3':                        include_once('webgeral/turnos_3.php'); break;
       case 'bobines':                         include_once('webgeral/bobines.php'); break;
       case 'calculakilos':                    include_once('webgeral/calculakilos.php'); break;
       case 'acidentes':                       include_once('webgeral/acidentes.php'); break;
       case 'metros_Tr_9_10':                  include_once('webgeral/metros_Tr_9_10.php'); break;
       case 'politica_privacidade':            include_once('webgeral/politica_privacidade_calendario.php'); break;
  


       //===================================
       //historico

       case 'historico_dados':                include_once('colaboradores/admin/historico_dados.php'); break;
       case 'historico_listagem':             include_once('colaboradores/admin/historico_listagem.php'); break;
       case 'historico_eliminar':             include_once('colaboradores/admin/historico_eliminar.php'); break;
       case 'historico_eliminar_tudo':        include_once('colaboradores/admin/historico_eliminar_tudo.php'); break;


       //maquinas adicionar
       case 'trefiladoras_adicionar':         include_once('webgeral/maquinas/trefiladoras/trefiladoras_adicionar.php'); break;
       case 'cableadoras_adicionar':          include_once('webgeral/maquinas/cableadoras/cableadoras_adicionar.php'); break;
       case 'cableadoras_ci_adicionar':       include_once('webgeral/maquinas/cableadoras_ci/cableadoras_ci_adicionar.php'); break;
       case 'isolados_adicionar':             include_once('webgeral/maquinas/isolados/isolados_adicionar.php'); break;
       case 'empilhador':                     include_once('webgeral/maquinas/empilhador/index.php'); break;
       case 'empilhador_listar':              include_once('webgeral/maquinas/empilhador/empilhador_listar.php'); break;
       case 'empilhador_listar_nus':          include_once('webgeral/maquinas/empilhador/empilhador_listar_nus.php'); break;
       case 'empilhador_eliminar':            include_once('webgeral/maquinas/empilhador/empilhador_eliminar.php'); break;
       case 'empilhador_eliminar_tudo':       include_once('webgeral/maquinas/empilhador/empilhador_eliminar_tudo.php'); break;
       case 'cadeado':                        include_once('webgeral/maquinas/empilhador/cadeado.php'); break;
       case 'login_simplificado':             include_once('webgeral/maquinas/empilhador/login_simplificado.php'); break;
    


        //maquinas listar
        case 'trefiladoras_listar':            include_once('webgeral/maquinas/trefiladoras/trefiladoras_listar.php'); break;
        case 'cableadoras_listar':             include_once('webgeral/maquinas/cableadoras/cableadoras_listar.php'); break;
        case 'cableadoras_ci_listar':          include_once('webgeral/maquinas/cableadoras_ci/cableadoras_ci_listar.php'); break;
        case 'isolados_listar':                include_once('webgeral/maquinas/isolados/isolados_listar.php'); break;
       
     
         //trefiladoras
        
        case 'trefiladoras_ver':               include_once('webgeral/maquinas/trefiladoras/trefiladoras_ver.php'); break;
        case 'trefiladoras_editar':            include_once('webgeral/maquinas/trefiladoras/trefiladoras_editar.php'); break;
        case 'trefiladoras_eliminar':          include_once('webgeral/maquinas/trefiladoras/trefiladoras_eliminar.php'); break;
        case 'trefiladoras_eliminar_tudo':     include_once('webgeral/maquinas/trefiladoras/trefiladoras_eliminar_tudo.php'); break;


           //cableadoras
        
           case 'cableadoras_ver':               include_once('webgeral/maquinas/cableadoras/cableadoras_ver.php'); break;
           case 'cableadoras_editar':            include_once('webgeral/maquinas/cableadoras/cableadoras_editar.php'); break;
           case 'cableadoras_eliminar':          include_once('webgeral/maquinas/cableadoras/cableadoras_eliminar.php'); break;
           case 'cableadoras_eliminar_tudo':     include_once('webgeral/maquinas/cableadoras/cableadoras_eliminar_tudo.php'); break;

           

            //cableadoras_ci
        
            case 'cableadoras_ci_ver':               include_once('webgeral/maquinas/cableadoras_ci/cableadoras_ci_ver.php'); break;
            case 'cableadoras_ci_editar':            include_once('webgeral/maquinas/cableadoras_ci/cableadoras_ci_editar.php'); break;
            case 'cableadoras_ci_eliminar':          include_once('webgeral/maquinas/cableadoras_ci/cableadoras_ci_eliminar.php'); break;
            case 'cableadoras_ci_eliminar_tudo':     include_once('webgeral/maquinas/cableadoras_ci/cableadoras_ci_eliminar_tudo.php'); break;


                //isolados
        
                case 'isolados_ver':               include_once('webgeral/maquinas/isolados/isolados_ver.php'); break;
                case 'isolados_editar':            include_once('webgeral/maquinas/isolados/isolados_editar.php'); break;
                case 'isolados_eliminar':          include_once('webgeral/maquinas/isolados/isolados_eliminar.php'); break;
                case 'isolados_eliminar_tudo':     include_once('webgeral/maquinas/isolados/isolados_eliminar_tudo.php'); break;
                case 'isolados_eliminar_tudo':     include_once('webgeral/maquinas/isolados/isolados_eliminar_tudo.php'); break;
    }
?>