<?php

// ========================================
// GESTÃO DE Produtos editar produtos
// ========================================

// verificar a sessão por segurança impede a entrada através da URL
if(!isset($_SESSION['a'])){
    exit();
}

if(funcoes::Permissao(2) ||
    funcoes::Permissao(1) ||
    funcoes::Permissao(3) ||
    funcoes::Permissao(7) ||
    funcoes::Permissao(0) ){

    $id = 1;
    if(isset($_GET['id'])){
        $id = $_GET['id'];
    }

    $gestor = new cl_gestorBD();
    $erro = false;
    $sucesso = false;
    $mensagem = '';
    $numero =  $_SESSION['numero'];
    $id_colaborador =  $_SESSION['id_colaborador'];

    if($id != -1){//será concretamente um id válido
        $parametros = [ 
            ':id_ordem' => $id
        ];

        $dados = $gestor->EXE_QUERY('
            SELECT * FROM soli_le
            WHERE id_ordem = :id_ordem
        ', $parametros);

        $ordem = $dados[0];//transformar em array unidemensional
        
        if(count($dados) == 0){
            $erro = true;
            $mensagem = '<i class=" far fa-grin-tongue h1"></i> <br> Parâmetros inválidos';
        }         
    }

    if(!$erro){//erro defenido emcima
        //buscar todos os dados de utilizador
        $parametros = [':id_ordem' => $ordem['id_ordem']];
        $dados_ordem = $gestor->EXE_QUERY('SELECT * FROM soli_le
            WHERE id_ordem = :id_ordem', $parametros);
                
        //verifica se existem dados do produto  
        if(count($dados_ordem) == 0){//se se colocar o id atraves da url e não houver esse id a base de dados não lê (0 linhas)
            $erro = true;
            $mensagem = ' <br> Não foram encontrados produtos com estes parâmetros.';
        }          
    }

    $ordem = $dados_ordem[0];

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $produto_le = '';

        if (isset($_POST['text_produto_le'])) {
            $produto_le = $_POST['text_produto_le'];
        }else{
            $produto_le = $ordem['produto_le'];
        }

        $maquina_le  = '';

        if (isset($_POST['check_maquina_le'])) {
            $maquina_le = $_POST['check_maquina_le'];
        }else{
            $maquina_le = $ordem['maquina_le'];
        }

        $destino_le = '';

        if (isset($_POST['check_destino_le'])) {
            $destino_le = $_POST['check_destino_le'];
        }else{
            $destino_le = $ordem['destino_le'];
        }

        $metros_pedidos_le = 0;
        if (isset($_POST['text_metros_pedidos_le'])) {
            $metros_pedidos_le = $_POST['text_metros_pedidos_le'];
        }else{
            $metros_pedidos_le = $ordem['metros_pedidos_le'];
        }

        if (isset($_POST['arrastador_entrada'])) {
            $arrastador_entrada = $_POST['arrastador_entrada'];
        } else {
            $arrastador_entrada = $ordem['arrastador_entrada'];
        }

        if (isset($_POST['arrastador_saida'])) {
            $arrastador_saida = $_POST['arrastador_saida'];
        } else {
            $arrastador_saida = $ordem['arrastador_saida'];
        }

        // NOVAS VARIÁVEIS PARA DIÂMETRO - MODIFICADAS CONFORME SOLICITADO
        if (isset($_POST['bainha_com_fita'])) {
            $bainha_com_fita = $_POST['bainha_com_fita'];
        } else {
            $bainha_com_fita = $ordem['bainha_com_fita'];
        }

        if (isset($_POST['bainha_sem_fita'])) {
            $bainha_sem_fita = $_POST['bainha_sem_fita'];
        } else {
            $bainha_sem_fita = $ordem['bainha_sem_fita'];
        }

        if (isset($_POST['diametro_original'])) {
            $diametro_original = $_POST['diametro_original'];
        } else {
            $diametro_original = $ordem['diametro_original'];
        }

        if (isset($_POST['diametro_nominal'])) {
            $diametro_nominal = $_POST['diametro_nominal'];
        } else {
            $diametro_nominal = $ordem['diametro_nominal'];
        }

        if (isset($_POST['diametro_total'])) {
            $diametro_total = $_POST['diametro_total'];
        } else {
            $diametro_total = $ordem['diametro_total'];
        }

        // VARIÁVEIS EXISTENTES DE DIÂMETRO
        if (isset($_POST['diametro_bainha'])) {
            $diametro_bainha = $_POST['diametro_bainha'];
        } else {
            $diametro_bainha = $ordem['diametro_bainha'];
        }

        if (isset($_POST['diametro_isolamento'])) {
            $diametro_isolamento = $_POST['diametro_isolamento'];
        } else {
            $diametro_isolamento = $ordem['diametro_isolamento'];
        }

        if (isset($_POST['diametro_cone'])) {
            $diametro_cone = $_POST['diametro_cone'];
        } else {
            $diametro_cone = $ordem['diametro_cone'];
        }

        if (isset($_POST['diametro_fieira_a'])) {
            $diametro_fieira_a = $_POST['diametro_fieira_a'];
        } else {
            $diametro_fieira_a = $ordem['diametro_fieira_a'];
        }

        if (isset($_POST['diametro_fieira_b'])) {
            $diametro_fieira_b = $_POST['diametro_fieira_b'];
        } else {
            $diametro_fieira_b = $ordem['diametro_fieira_b'];
        }

        // NOVA VARIÁVEL FIEIRA C - DEPOIS DA FIEIRA B
        if (isset($_POST['diametro_fieira_c'])) {
            $diametro_fieira_c = $_POST['diametro_fieira_c'];
        } else {
            $diametro_fieira_c = $ordem['diametro_fieira_c'];
        }

        ///////////////////////////////////////////////////////////////////////
        // extrusora principal
        if (isset($_POST['ext_principal_material'])) {
            $ext_principal_material = $_POST['ext_principal_material'];
        } else {
            $ext_principal_material = $ordem['ext_principal_material'];
        }

        if (isset($_POST['temperatura_adaptador'])) {
            $temperatura_adaptador = $_POST['temperatura_adaptador'];
        } else {
            $temperatura_adaptador = $ordem['temperatura_adaptador'];
        }

        if (isset($_POST['temperatura_fuso'])) {
            $temperatura_fuso = $_POST['temperatura_fuso'];
        } else {
            $temperatura_fuso = $ordem['temperatura_fuso'];
        }

        if (isset($_POST['temperatura_zona_1'])) {
            $temperatura_zona_1 = $_POST['temperatura_zona_1'];
        } else {
            $temperatura_zona_1 = $ordem['temperatura_zona_1'];
        }

        if (isset($_POST['temperatura_zona_2'])) {
            $temperatura_zona_2 = $_POST['temperatura_zona_2'];
        } else {
            $temperatura_zona_2 = $ordem['temperatura_zona_2'];
        }

        if (isset($_POST['temperatura_zona_3'])) {
            $temperatura_zona_3 = $_POST['temperatura_zona_3'];
        } else {
            $temperatura_zona_3 = $ordem['temperatura_zona_3'];
        }

        if (isset($_POST['temperatura_zona_4'])) {
            $temperatura_zona_4 = $_POST['temperatura_zona_4'];
        } else {
            $temperatura_zona_4 = $ordem['temperatura_zona_4'];
        }

        if (isset($_POST['temperatura_zona_5'])) {
            $temperatura_zona_5 = $_POST['temperatura_zona_5'];
        } else {
            $temperatura_zona_5 = $ordem['temperatura_zona_5'];
        }

        if (isset($_POST['temperatura_grampo_principal'])) {
            $temperatura_grampo_principal = $_POST['temperatura_grampo_principal'];
        } else {
            $temperatura_grampo_principal = $ordem['temperatura_grampo_principal'];
        }

        if (isset($_POST['temperatura_colar_principal'])) {
            $temperatura_colar_principal = $_POST['temperatura_colar_principal'];
        } else {
            $temperatura_colar_principal = $ordem['temperatura_colar_principal'];
        }

        if (isset($_POST['temperatura_cabeca_principal'])) {
            $temperatura_cabeca_principal = $_POST['temperatura_cabeca_principal'];
        } else {
            $temperatura_cabeca_principal = $ordem['temperatura_cabeca_principal'];
        }

        if (isset($_POST['temperatura_matriz_principal'])) {
            $temperatura_matriz_principal = $_POST['temperatura_matriz_principal'];
        } else {
            $temperatura_matriz_principal = $ordem['temperatura_matriz_principal'];
        }

        ///////////     fin   extrusora principal    //////////////////

        ///////////////////////////////////////////////////////////////////////
        // extrusora auxiliar 1
        if (isset($_POST['ext_auxiliar_1_material'])) {
            $ext_auxiliar_1_material = $_POST['ext_auxiliar_1_material'];
        } else {
            $ext_auxiliar_1_material = $ordem['ext_auxiliar_1_material'];
        }

        if (isset($_POST['temperatura_adaptador_aux_1'])) {
            $temperatura_adaptador_aux_1 = $_POST['temperatura_adaptador_aux_1'];
        } else {
            $temperatura_adaptador_aux_1 = $ordem['temperatura_adaptador_aux_1'];
        }

        if (isset($_POST['temperatura_fuso_aux_1'])) {
            $temperatura_fuso_aux_1 = $_POST['temperatura_fuso_aux_1'];
        } else {
            $temperatura_fuso_aux_1 = $ordem['temperatura_fuso_aux_1'];
        }

        if (isset($_POST['temperatura_zona_1_aux_1'])) {
            $temperatura_zona_1_aux_1 = $_POST['temperatura_zona_1_aux_1'];
        } else {
            $temperatura_zona_1_aux_1 = $ordem['temperatura_zona_1_aux_1'];
        }

        if (isset($_POST['temperatura_zona_2_aux_1'])) {
            $temperatura_zona_2_aux_1 = $_POST['temperatura_zona_2_aux_1'];
        } else {
            $temperatura_zona_2_aux_1 = $ordem['temperatura_zona_2_aux_1'];
        }

        if (isset($_POST['temperatura_zona_3_aux_1'])) {
            $temperatura_zona_3_aux_1 = $_POST['temperatura_zona_3_aux_1'];
        } else {
            $temperatura_zona_3_aux_1 = $ordem['temperatura_zona_3_aux_1'];
        }

        if (isset($_POST['temperatura_zona_4_aux_1'])) {
            $temperatura_zona_4_aux_1 = $_POST['temperatura_zona_4_aux_1'];
        } else {
            $temperatura_zona_4_aux_1 = $ordem['temperatura_zona_4_aux_1'];
        }

        if (isset($_POST['temperatura_zona_5_aux_1'])) {
            $temperatura_zona_5_aux_1 = $_POST['temperatura_zona_5_aux_1'];
        } else {
            $temperatura_zona_5_aux_1 = $ordem['temperatura_zona_5_aux_1'];
        }

        if (isset($_POST['temperatura_grampo_aux_1'])) {
            $temperatura_grampo_aux_1 = $_POST['temperatura_grampo_aux_1'];
        } else {
            $temperatura_grampo_aux_1 = $ordem['temperatura_grampo_aux_1'];
        }

        if (isset($_POST['temperatura_colar_aux_1'])) {
            $temperatura_colar_aux_1 = $_POST['temperatura_colar_aux_1'];
        } else {
            $temperatura_colar_aux_1 = $ordem['temperatura_colar_aux_1'];
        }

        if (isset($_POST['temperatura_cabeca_aux_1'])) {
            $temperatura_cabeca_aux_1 = $_POST['temperatura_cabeca_aux_1'];
        } else {
            $temperatura_cabeca_aux_1 = $ordem['temperatura_cabeca_aux_1'];
        }

        if (isset($_POST['temperatura_matriz_aux_1'])) {
            $temperatura_matriz_aux_1 = $_POST['temperatura_matriz_aux_1'];
        } else {
            $temperatura_matriz_aux_1 = $ordem['temperatura_matriz_aux_1'];
        }

        ///////////     fin   extrusora auxiliar 1    ///////////////

        ///////////////////////////////////////////////////////////////////////
        // extrusora auxiliar 2
        if (isset($_POST['material_aux_2'])) {
            $material_aux_2 = $_POST['material_aux_2'];
        } else {
            $material_aux_2 = $ordem['material_aux_2'];
        }

        if (isset($_POST['temperatura_adaptador_aux_2'])) {
            $temperatura_adaptador_aux_2 = $_POST['temperatura_adaptador_aux_2'];
        } else {
            $temperatura_adaptador_aux_2 = $ordem['temperatura_adaptador_aux_2'];
        }

        if (isset($_POST['temperatura_fuso_aux_2'])) {
            $temperatura_fuso_aux_2 = $_POST['temperatura_fuso_aux_2'];
        } else {
            $temperatura_fuso_aux_2 = $ordem['temperatura_fuso_aux_2'];
        }

        if (isset($_POST['temperatura_zona_1_aux_2'])) {
            $temperatura_zona_1_aux_2 = $_POST['temperatura_zona_1_aux_2'];
        } else {
            $temperatura_zona_1_aux_2 = $ordem['temperatura_zona_1_aux_2'];
        }

        if (isset($_POST['temperatura_zona_2_aux_2'])) {
            $temperatura_zona_2_aux_2 = $_POST['temperatura_zona_2_aux_2'];
        } else {
            $temperatura_zona_2_aux_2 = $ordem['temperatura_zona_2_aux_2'];
        }

        if (isset($_POST['temperatura_zona_3_aux_2'])) {
            $temperatura_zona_3_aux_2 = $_POST['temperatura_zona_3_aux_2'];
        } else {
            $temperatura_zona_3_aux_2 = $ordem['temperatura_zona_3_aux_2'];
        }

        if (isset($_POST['temperatura_zona_4_aux_2'])) {
            $temperatura_zona_4_aux_2 = $_POST['temperatura_zona_4_aux_2'];
        } else {
            $temperatura_zona_4_aux_2 = $ordem['temperatura_zona_4_aux_2'];
        }

        if (isset($_POST['temperatura_zona_5_aux_2'])) {
            $temperatura_zona_5_aux_2 = $_POST['temperatura_zona_5_aux_2'];
        } else {
            $temperatura_zona_5_aux_2 = $ordem['temperatura_zona_5_aux_2'];
        }

        if (isset($_POST['temperatura_grampo_aux_2'])) {
            $temperatura_grampo_aux_2 = $_POST['temperatura_grampo_aux_2'];
        } else {
            $temperatura_grampo_aux_2 = $ordem['temperatura_grampo_aux_2'];
        }

        if (isset($_POST['temperatura_colar_aux_2'])) {
            $temperatura_colar_aux_2 = $_POST['temperatura_colar_aux_2'];
        } else {
            $temperatura_colar_aux_2 = $ordem['temperatura_colar_aux_2'];
        }

        if (isset($_POST['temperatura_cabeca_aux_2'])) {
            $temperatura_cabeca_aux_2 = $_POST['temperatura_cabeca_aux_2'];
        } else {
            $temperatura_cabeca_aux_2 = $ordem['temperatura_cabeca_aux_2'];
        }

        if (isset($_POST['temperatura_matriz_aux_2'])) {
            $temperatura_matriz_aux_2 = $_POST['temperatura_matriz_aux_2'];
        } else {
            $temperatura_matriz_aux_2 = $ordem['temperatura_matriz_aux_2'];
        }

        ///////////     fin   extrusora auxiliar 2   ///////////////

        ///////////////////////////////////////////////////////////////////////
        // NOVA EXTRUSORA COLA MALLIFER - ABAIXO DA EXTRUSORA AUXILIAR 2
        if (isset($_POST['ext_auxiliar_3_material'])) {
            $ext_auxiliar_3_material = $_POST['ext_auxiliar_3_material'];
        } else {
            $ext_auxiliar_3_material = $ordem['ext_auxiliar_3_material'];
        }

        if (isset($_POST['temperatura_adaptador_aux_3'])) {
            $temperatura_adaptador_aux_3 = $_POST['temperatura_adaptador_aux_3'];
        } else {
            $temperatura_adaptador_aux_3 = $ordem['temperatura_adaptador_aux_3'];
        }

        if (isset($_POST['temperatura_fuso_aux_3'])) {
            $temperatura_fuso_aux_3 = $_POST['temperatura_fuso_aux_3'];
        } else {
            $temperatura_fuso_aux_3 = $ordem['temperatura_fuso_aux_3'];
        }

        if (isset($_POST['temperatura_zona_1_aux_3'])) {
            $temperatura_zona_1_aux_3 = $_POST['temperatura_zona_1_aux_3'];
        } else {
            $temperatura_zona_1_aux_3 = $ordem['temperatura_zona_1_aux_3'];
        }

        if (isset($_POST['temperatura_zona_2_aux_3'])) {
            $temperatura_zona_2_aux_3 = $_POST['temperatura_zona_2_aux_3'];
        } else {
            $temperatura_zona_2_aux_3 = $ordem['temperatura_zona_2_aux_3'];
        }

        if (isset($_POST['temperatura_zona_3_aux_3'])) {
            $temperatura_zona_3_aux_3 = $_POST['temperatura_zona_3_aux_3'];
        } else {
            $temperatura_zona_3_aux_3 = $ordem['temperatura_zona_3_aux_3'];
        }

        if (isset($_POST['temperatura_zona_4_aux_3'])) {
            $temperatura_zona_4_aux_3 = $_POST['temperatura_zona_4_aux_3'];
        } else {
            $temperatura_zona_4_aux_3 = $ordem['temperatura_zona_4_aux_3'];
        }

        if (isset($_POST['temperatura_zona_5_aux_3'])) {
            $temperatura_zona_5_aux_3 = $_POST['temperatura_zona_5_aux_3'];
        } else {
            $temperatura_zona_5_aux_3 = $ordem['temperatura_zona_5_aux_3'];
        }

        if (isset($_POST['temperatura_grampo_aux_3'])) {
            $temperatura_grampo_aux_3 = $_POST['temperatura_grampo_aux_3'];
        } else {
            $temperatura_grampo_aux_3 = $ordem['temperatura_grampo_aux_3'];
        }

        if (isset($_POST['temperatura_colar_aux_3'])) {
            $temperatura_colar_aux_3 = $_POST['temperatura_colar_aux_3'];
        } else {
            $temperatura_colar_aux_3 = $ordem['temperatura_colar_aux_3'];
        }

        if (isset($_POST['temperatura_cabeca_aux_3'])) {
            $temperatura_cabeca_aux_3 = $_POST['temperatura_cabeca_aux_3'];
        } else {
            $temperatura_cabeca_aux_3 = $ordem['temperatura_cabeca_aux_3'];
        }

        if (isset($_POST['temperatura_matriz_aux_3'])) {
            $temperatura_matriz_aux_3 = $_POST['temperatura_matriz_aux_3'];
        } else {
            $temperatura_matriz_aux_3 = $ordem['temperatura_matriz_aux_3'];
        }

        ///////////     fin   extrusora auxiliar 3 (Cola Mallifer)    ///////////////

        ///////////////////////////////////////////////////////////////////////////////
        if (isset($_POST['tensao_acumulador'])) {
            $tensao_acumulador = $_POST['tensao_acumulador'];
        } else {
            $tensao_acumulador = $ordem['tensao_acumulador'];
        }

        if (isset($_POST['tensao_arrastador_entrada'])) {
            $tensao_arrastador_entrada = $_POST['tensao_arrastador_entrada'];
        } else {
            $tensao_arrastador_entrada = $ordem['tensao_arrastador_entrada'];
        }

        if (isset($_POST['tensao_arrastador_saida'])) {
            $tensao_arrastador_saida = $_POST['tensao_arrastador_saida'];
        } else {
            $tensao_arrastador_saida = $ordem['tensao_arrastador_saida'];
        }

        if (isset($_POST['tensao_arrastador_outro'])) {
            $tensao_arrastador_outro = $_POST['tensao_arrastador_outro'];
        } else {
            $tensao_arrastador_outro = $ordem['tensao_arrastador_outro'];
        }

        ///////7      bobinador 1
        if (isset($_POST['bobinador_1_caixa'])) {
            $bobinador_1_caixa = $_POST['bobinador_1_caixa'];
        } else {
            $bobinador_1_caixa = $ordem['bobinador_1_caixa'];
        }

        if (isset($_POST['passo_bobinador_1'])) {
            $passo_bobinador_1 = $_POST['passo_bobinador_1'];
        } else {
            $passo_bobinador_1 = $ordem['passo_bobinador_1'];
        }

        if (isset($_POST['tensao_bobinador_1'])) {
            $tensao_bobinador_1 = $_POST['tensao_bobinador_1'];
        } else {
            $tensao_bobinador_1 = $ordem['tensao_bobinador_1'];
        }

        ///////////////////////////////////////////////////////////////////////

        ///////7      bobinador 2
        if (isset($_POST['bobinador_2_caixa'])) {
            $bobinador_2_caixa = $_POST['bobinador_2_caixa'];
        } else {
            $bobinador_2_caixa = $ordem['bobinador_2_caixa'];
        }

        if (isset($_POST['passo_bobinador_2'])) {
            $passo_bobinador_2 = $_POST['passo_bobinador_2'];
        } else {
            $passo_bobinador_2 = $ordem['passo_bobinador_2'];
        }

        if (isset($_POST['tensao_bobinador_2'])) {
            $tensao_bobinador_2 = $_POST['tensao_bobinador_2'];
        } else {
            $tensao_bobinador_2 = $ordem['tensao_bobinador_2'];
        }

        ///////////////////////////////////////////////////////////////////////

        ///////7      bobinador 3
        if (isset($_POST['bobinador_3_caixa'])) {
            $bobinador_3_caixa = $_POST['bobinador_3_caixa'];
        } else {
            $bobinador_3_caixa = $ordem['bobinador_3_caixa'];
        }

        if (isset($_POST['passo_bobinador_3'])) {
            $passo_bobinador_3 = $_POST['passo_bobinador_3'];
        } else {
            $passo_bobinador_3 = $ordem['passo_bobinador_3'];
        }

        if (isset($_POST['tensao_bobinador_3'])) {
            $tensao_bobinador_3 = $_POST['tensao_bobinador_3'];
        } else {
            $tensao_bobinador_3 = $ordem['tensao_bobinador_3'];
        }

        ///////////////////////////////////////////////////////////////////////

        if (isset($_POST['tempo_carga_le'])) {
            $tempo_carga_le = $_POST['tempo_carga_le'];
        } else {
            $tempo_carga_le = $ordem['tempo_carga_le'];
        }

        if (isset($_POST['velocidade_le'])) {
            $velocidade_le = $_POST['velocidade_le'];
        } else {
            $velocidade_le = $ordem['velocidade_le'];
        }

        if (isset($_POST['bobine_alimentacao_le'])) {
            $bobine_alimentacao_le = $_POST['bobine_alimentacao_le'];
        } else {
            $bobine_alimentacao_le = $ordem['bobine_alimentacao_le'];
        }

        if (isset($_POST['bobine_recolha_le'])) {
            $bobine_recolha_le = $_POST['bobine_recolha_le'];
        } else {
            $bobine_recolha_le = $ordem['bobine_recolha_le'];
        }

        if (isset($_POST['outros_parametros_le'])) {
            $outros_parametros_le = $_POST['outros_parametros_le'];
        } else {
            $outros_parametros_le = $ordem['outros_parametros_le'];
        }

        if (isset($_POST['observacoes_le'])) {
            $observacoes_le = $_POST['observacoes_le'];
        } else {
            $observacoes_le = $ordem['observacoes_le'];
        }

        $tempo_minutos_le = ($metros_pedidos_le / $velocidade_le) + $tempo_carga_le;

        //guardar na base de dados
        if(!$erro){
            $parametros = [
                ':id_ordem' => $id,
                ':id_colaborador' => $ordem['id_colaborador'],
                ':produto_le' => $produto_le,
                ':maquina_le' => $maquina_le,
                ':destino_le' => $destino_le,
                ':metros_pedidos_le' => $metros_pedidos_le,
                ':arrastador_entrada' => $arrastador_entrada,
                ':arrastador_saida' => $arrastador_saida,
                // NOVOS PARÂMETROS DE DIÂMETRO
                ':bainha_com_fita' => $bainha_com_fita,
                ':bainha_sem_fita' => $bainha_sem_fita,
                ':diametro_original' => $diametro_original,
                ':diametro_nominal' => $diametro_nominal,
                ':diametro_total' => $diametro_total,
                // PARÂMETROS EXISTENTES DE DIÂMETRO
                ':diametro_bainha' => $diametro_bainha,
                ':diametro_isolamento' => $diametro_isolamento,
                ':diametro_cone' => $diametro_cone,
                ':diametro_fieira_a' => $diametro_fieira_a,
                ':diametro_fieira_b' => $diametro_fieira_b,
                // NOVO PARÂMETRO FIEIRA C - DEPOIS DA FIEIRA B
                ':diametro_fieira_c' => $diametro_fieira_c,
                ':ext_principal_material' => $ext_principal_material,
                ':temperatura_adaptador' => $temperatura_adaptador,
                ':temperatura_fuso' => $temperatura_fuso,
                ':temperatura_zona_1' => $temperatura_zona_1,
                ':temperatura_zona_2' => $temperatura_zona_2,
                ':temperatura_zona_3' => $temperatura_zona_3,
                ':temperatura_zona_4' => $temperatura_zona_4,
                ':temperatura_zona_5' => $temperatura_zona_5,
                ':temperatura_grampo_principal' => $temperatura_grampo_principal,
                ':temperatura_colar_principal' => $temperatura_colar_principal,
                ':temperatura_cabeca_principal' => $temperatura_cabeca_principal,
                ':temperatura_matriz_principal' => $temperatura_matriz_principal,
                ':ext_auxiliar_1_material' => $ext_auxiliar_1_material,
                ':temperatura_adaptador_aux_1' => $temperatura_adaptador_aux_1,
                ':temperatura_fuso_aux_1' => $temperatura_fuso_aux_1,
                ':temperatura_zona_1_aux_1' => $temperatura_zona_1_aux_1,
                ':temperatura_zona_2_aux_1' => $temperatura_zona_2_aux_1,
                ':temperatura_zona_3_aux_1' => $temperatura_zona_3_aux_1,
                ':temperatura_zona_4_aux_1' => $temperatura_zona_4_aux_1,
                ':temperatura_zona_5_aux_1' => $temperatura_zona_5_aux_1,
                ':temperatura_grampo_aux_1' => $temperatura_grampo_aux_1,
                ':temperatura_colar_aux_1' => $temperatura_colar_aux_1,
                ':temperatura_cabeca_aux_1' => $temperatura_cabeca_aux_1,
                ':temperatura_matriz_aux_1' => $temperatura_matriz_aux_1,
                ':material_aux_2' => $material_aux_2,
                ':temperatura_adaptador_aux_2' => $temperatura_adaptador_aux_2,
                ':temperatura_fuso_aux_2' => $temperatura_fuso_aux_2,
                ':temperatura_zona_1_aux_2' => $temperatura_zona_1_aux_2,
                ':temperatura_zona_2_aux_2' => $temperatura_zona_2_aux_2,
                ':temperatura_zona_3_aux_2' => $temperatura_zona_3_aux_2,
                ':temperatura_zona_4_aux_2' => $temperatura_zona_4_aux_2,
                ':temperatura_zona_5_aux_2' => $temperatura_zona_5_aux_2,
                ':temperatura_grampo_aux_2' => $temperatura_grampo_aux_2,
                ':temperatura_colar_aux_2' => $temperatura_colar_aux_2,
                ':temperatura_cabeca_aux_2' => $temperatura_cabeca_aux_2,
                ':temperatura_matriz_aux_2' => $temperatura_matriz_aux_2,
                // NOVA EXTRUSORA COLA MALLIFER
                ':ext_auxiliar_3_material' => $ext_auxiliar_3_material,
                ':temperatura_adaptador_aux_3' => $temperatura_adaptador_aux_3,
                ':temperatura_fuso_aux_3' => $temperatura_fuso_aux_3,
                ':temperatura_zona_1_aux_3' => $temperatura_zona_1_aux_3,
                ':temperatura_zona_2_aux_3' => $temperatura_zona_2_aux_3,
                ':temperatura_zona_3_aux_3' => $temperatura_zona_3_aux_3,
                ':temperatura_zona_4_aux_3' => $temperatura_zona_4_aux_3,
                ':temperatura_zona_5_aux_3' => $temperatura_zona_5_aux_3,
                ':temperatura_grampo_aux_3' => $temperatura_grampo_aux_3,
                ':temperatura_colar_aux_3' => $temperatura_colar_aux_3,
                ':temperatura_cabeca_aux_3' => $temperatura_cabeca_aux_3,
                ':temperatura_matriz_aux_3' => $temperatura_matriz_aux_3,
                ':tensao_acumulador' => $tensao_acumulador,
                ':tensao_arrastador_entrada' => $tensao_arrastador_entrada,
                ':tensao_arrastador_saida' => $tensao_arrastador_saida,
                ':tensao_arrastador_outro' => $tensao_arrastador_outro,
                ':bobinador_1_caixa' => $bobinador_1_caixa,
                ':passo_bobinador_1' => $passo_bobinador_1,
                ':tensao_bobinador_1' => $tensao_bobinador_1,
                ':bobinador_2_caixa' => $bobinador_2_caixa,
                ':passo_bobinador_2' => $passo_bobinador_2,
                ':tensao_bobinador_2' => $tensao_bobinador_2,
                ':bobinador_3_caixa' => $bobinador_3_caixa,
                ':passo_bobinador_3' => $passo_bobinador_3,
                ':tensao_bobinador_3' => $tensao_bobinador_3,
                ':tempo_carga_le' => $tempo_carga_le,
                ':velocidade_le' => $velocidade_le,
                ':bobine_alimentacao_le' => $bobine_alimentacao_le,
                ':bobine_recolha_le' => $bobine_recolha_le,
                ':tempo_minutos_le' => $tempo_minutos_le,
                ':outros_parametros_le' => $outros_parametros_le,
                ':observacoes_le' => $observacoes_le,
                ':atualizado_em' => DATAS::DataHoraAtualBD()
            ];

            // CORREÇÃO: havia um erro na variável temperatura_colar_principal
            $parametros[':temperatura_colar_principal'] = $temperatura_colar_principal;

            $gestor->EXE_NON_QUERY('  
                UPDATE soli_le SET 
                    id_colaborador = :id_colaborador,        
                    produto_le = :produto_le,             
                    maquina_le = :maquina_le,             
                    destino_le = :destino_le,                       
                    metros_pedidos_le = :metros_pedidos_le,            
                    arrastador_entrada = :arrastador_entrada,      
                    arrastador_saida = :arrastador_saida,         
                    bainha_com_fita = :bainha_com_fita,
                    bainha_sem_fita = :bainha_sem_fita,
                    diametro_original = :diametro_original,
                    diametro_nominal = :diametro_nominal,
                    diametro_total = :diametro_total,
                    diametro_bainha = :diametro_bainha,     
                    diametro_isolamento = :diametro_isolamento,     
                    diametro_cone = :diametro_cone,     
                    diametro_fieira_a = :diametro_fieira_a,       
                    diametro_fieira_b = :diametro_fieira_b,        
                    diametro_fieira_c = :diametro_fieira_c,
                    ext_principal_material = :ext_principal_material,         
                    temperatura_adaptador = :temperatura_adaptador, 
                    temperatura_fuso = :temperatura_fuso,
                    temperatura_zona_1 = :temperatura_zona_1, 
                    temperatura_zona_2 = :temperatura_zona_2, 
                    temperatura_zona_3 = :temperatura_zona_3,  
                    temperatura_zona_4 = :temperatura_zona_4,   
                    temperatura_zona_5 = :temperatura_zona_5,   
                    temperatura_grampo_principal = :temperatura_grampo_principal,   
                    temperatura_colar_principal = :temperatura_colar_principal,  
                    temperatura_cabeca_principal = :temperatura_cabeca_principal,
                    temperatura_matriz_principal = :temperatura_matriz_principal,
                    ext_auxiliar_1_material = :ext_auxiliar_1_material,
                    temperatura_adaptador_aux_1 = :temperatura_adaptador_aux_1,  
                    temperatura_fuso_aux_1 = :temperatura_fuso_aux_1,
                    temperatura_zona_1_aux_1 = :temperatura_zona_1_aux_1,
                    temperatura_zona_2_aux_1 = :temperatura_zona_2_aux_1,
                    temperatura_zona_3_aux_1 = :temperatura_zona_3_aux_1,
                    temperatura_zona_4_aux_1 = :temperatura_zona_4_aux_1,
                    temperatura_zona_5_aux_1 = :temperatura_zona_5_aux_1,
                    temperatura_grampo_aux_1 = :temperatura_grampo_aux_1,
                    temperatura_colar_aux_1 = :temperatura_colar_aux_1,         
                    temperatura_cabeca_aux_1 = :temperatura_cabeca_aux_1,         
                    temperatura_matriz_aux_1 = :temperatura_matriz_aux_1,         
                    material_aux_2 = :material_aux_2,          
                    temperatura_adaptador_aux_2 = :temperatura_adaptador_aux_2,  
                    temperatura_fuso_aux_2 = :temperatura_fuso_aux_2,      
                    temperatura_zona_1_aux_2 = :temperatura_zona_1_aux_2,      
                    temperatura_zona_2_aux_2 = :temperatura_zona_2_aux_2,      
                    temperatura_zona_3_aux_2 = :temperatura_zona_3_aux_2,      
                    temperatura_zona_4_aux_2 = :temperatura_zona_4_aux_2,      
                    temperatura_zona_5_aux_2 = :temperatura_zona_5_aux_2,      
                    temperatura_grampo_aux_2 = :temperatura_grampo_aux_2,      
                    temperatura_colar_aux_2 = :temperatura_colar_aux_2,  
                    temperatura_cabeca_aux_2 = :temperatura_cabeca_aux_2,         
                    temperatura_matriz_aux_2 = :temperatura_matriz_aux_2,
                    ext_auxiliar_3_material = :ext_auxiliar_3_material,
                    temperatura_adaptador_aux_3 = :temperatura_adaptador_aux_3,  
                    temperatura_fuso_aux_3 = :temperatura_fuso_aux_3,
                    temperatura_zona_1_aux_3 = :temperatura_zona_1_aux_3,
                    temperatura_zona_2_aux_3 = :temperatura_zona_2_aux_3,
                    temperatura_zona_3_aux_3 = :temperatura_zona_3_aux_3,
                    temperatura_zona_4_aux_3 = :temperatura_zona_4_aux_3,
                    temperatura_zona_5_aux_3 = :temperatura_zona_5_aux_3,
                    temperatura_grampo_aux_3 = :temperatura_grampo_aux_3,
                    temperatura_colar_aux_3 = :temperatura_colar_aux_3,         
                    temperatura_cabeca_aux_3 = :temperatura_cabeca_aux_3,         
                    temperatura_matriz_aux_3 = :temperatura_matriz_aux_3,
                    tensao_acumulador = :tensao_acumulador,
                    tensao_arrastador_entrada = :tensao_arrastador_entrada,
                    tensao_arrastador_saida = :tensao_arrastador_saida,
                    tensao_arrastador_outro = :tensao_arrastador_outro,
                    bobinador_1_caixa = :bobinador_1_caixa,
                    passo_bobinador_1 = :passo_bobinador_1,
                    tensao_bobinador_1 = :tensao_bobinador_1,
                    bobinador_2_caixa = :bobinador_2_caixa,
                    passo_bobinador_2 = :passo_bobinador_2,
                    tensao_bobinador_2 = :tensao_bobinador_2,
                    bobinador_3_caixa = :bobinador_3_caixa,
                    passo_bobinador_3 = :passo_bobinador_3,
                    tensao_bobinador_3 = :tensao_bobinador_3,
                    tempo_carga_le = :tempo_carga_le,
                    velocidade_le = :velocidade_le,
                    bobine_alimentacao_le = :bobine_alimentacao_le,
                    bobine_recolha_le = :bobine_recolha_le,
                    tempo_minutos_le = :tempo_minutos_le,
                    outros_parametros_le = :outros_parametros_le,
                    observacoes_le = :observacoes_le,
                    atualizado_em = :atualizado_em                 
                WHERE id_ordem = :id_ordem 
            ',$parametros);

            // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
            funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' Alterou uma nova ordem: ' .$produto_le. ' da máquina '  .$maquina_le. '.', $_SESSION['nome_colaborador']);
            funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' Alterou uma nova ordem: ' .$produto_le. ' da máquina '  .$maquina_le. '.', $_SESSION['nome_colaborador']);
                    
            $sucesso = true;

            //apresentar um alerta de sucesso
            echo '<div class="alert alert-success text-center sombra">
                <i class="fas fa-smile-wink h1"> </i>
                &nbsp <span class="h4"> Ordem atualizada com sucesso.</span><br>
                <a href="?a=inicio" class="btn btn-primary btn-size-150 shadow mt-2">
                <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>

                <hr>

                <a href="?a=isolados_listar"
                class="text-warning h5  ">
                <i class="fas fa-search h3 "></i> Ver tabela
                </a>

            </div>
            ';
                        
        }// fim de if !erro

        if ($erro) {
            echo '<div class="container">
                <div class="row justify-content-center">
                    <div class="col-sm-6 card m-3 p-3"><!--só col a coluna abrange toda a largura da pagina-->
                        <div class="text-center">  
                            <h1><i class="fa fa-exclamation-triangle" style="color:red" ></i></h1>
                            <p class="text-center text-danger h5">
                            '. $mensagem .'</p> 
                            <a href="?a=isolados_editar&id=' . $id . '" class="btn btn-primary btn-size-150 shadow">
                            <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
                        </div>
                    
                    </div>        
                </div>
            </div> ';
        }

        include('webgeral/maquinas/isolados/isolados_ver.php'); 
        exit();
    }// fim request method
}
?>

<!-- RESTANTE DO CÓDIGO HTML PERMANECE IGUAL, APENAS ADICIONAR OS NOVOS CAMPOS NO FORMULÁRIO -->