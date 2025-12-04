<?php

// verificar a sessão por segurança impede a entrada através da URL
if(!isset($_SESSION['a'])){
    exit();
}

if(funcoes::Permissao(2) ||
    funcoes::Permissao(1) ||
    funcoes::Permissao(3) ||
    funcoes::Permissao(7) ||
    funcoes::Permissao(0) ){

    $gestor = new cl_gestorBD();
    $erro_cableadoras_le = false;
    $sucesso_cableadoras_le = false;
    $mensagem_cableadoras_le = '';
    $numero =  $_SESSION['numero'];
    $id_colaborador =  $_SESSION['id_colaborador'];

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $produto_le = '';

        if (isset($_POST['text_produto_le'])) {
            $produto_le = $_POST['text_produto_le'];
        }else{
            $erro_cableadoras_le = true; 
            $mensagem_cableadoras_le = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Preencha o campo Produto.</span>';
        }

        $maquina_le  = '';

        if (isset($_POST['check_maquina_le'])) {
            $maquina_le = $_POST['check_maquina_le'];
        }else{
            $erro_cableadoras_le = true; 
            $mensagem_cableadoras_le = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Selecione uma opção em máquina .</span>';
        }

        $destino_le = '';

        if (isset($_POST['check_destino_le'])) {
            $destino_le = $_POST['check_destino_le'];
        }else{
            $erro_cableadoras_le = true; 
            $mensagem_cableadoras_le = '<i class="fas fa-sad-tear h1"></i> &nbsp <span class="h5"> Selecione uma opção em Destino .</span>';
        }

        $metros_pedidos_le  = 0;
        if (isset($_POST['text_metros_pedidos_le'])) {
            $metros_pedidos_le = $_POST['text_metros_pedidos_le'];
        }

        if (isset($_POST['arrastador_entrada'])) {
            $arrastador_entrada = $_POST['arrastador_entrada'];
        } else {
            $arrastador_entrada = '';
        }

        if (isset($_POST['arrastador_saida'])) {
            $arrastador_saida = $_POST['arrastador_saida'];
        } else {
            $arrastador_saida = '';
        }

        // NOVAS VARIÁVEIS PARA DIÂMETRO - MODIFICADAS CONFORME SOLICITADO
        if (isset($_POST['bainha_com_fita'])) {
            $bainha_com_fita = $_POST['bainha_com_fita'];
        } else {
            $bainha_com_fita = 0;
        }

        if (isset($_POST['bainha_sem_fita'])) {
            $bainha_sem_fita = $_POST['bainha_sem_fita'];
        } else {
            $bainha_sem_fita = 0;
        }

        if (isset($_POST['diametro_original'])) {
            $diametro_original = $_POST['diametro_original'];
        } else {
            $diametro_original = 0;
        }

        if (isset($_POST['diametro_nominal'])) {
            $diametro_nominal = $_POST['diametro_nominal'];
        } else {
            $diametro_nominal = 0;
        }

        if (isset($_POST['diametro_total'])) {
            $diametro_total = $_POST['diametro_total'];
        } else {
            $diametro_total = 0;
        }

        // VARIÁVEIS EXISTENTES DE DIÂMETRO
        if (isset($_POST['diametro_isolamento'])) {
            $diametro_isolamento = $_POST['diametro_isolamento'];
        } else {
            $diametro_isolamento = 0;
        }

        if (isset($_POST['diametro_cone'])) {
            $diametro_cone = $_POST['diametro_cone'];
        } else {
            $diametro_cone = 0;
        }

        if (isset($_POST['diametro_fieira_a'])) {
            $diametro_fieira_a = $_POST['diametro_fieira_a'];
        } else {
            $diametro_fieira_a = 0;
        }

        if (isset($_POST['diametro_fieira_b'])) {
            $diametro_fieira_b = $_POST['diametro_fieira_b'];
        } else {
            $diametro_fieira_b = 0;
        }

        // NOVA VARIÁVEL FIEIRA C - DEPOIS DA FIEIRA B
        if (isset($_POST['diametro_fieira_c'])) {
            $diametro_fieira_c = $_POST['diametro_fieira_c'];
        } else {
            $diametro_fieira_c = 0;
        }

        ///////////////////////////////////////////////////////////////////////
        // extrusora principal
        if (isset($_POST['ext_principal_material'])) {
            $ext_principal_material = $_POST['ext_principal_material'];
        } else {
            $ext_principal_material = '';
        }

        if (isset($_POST['temperatura_adaptador'])) {
            $temperatura_adaptador = $_POST['temperatura_adaptador'];
        } else {
            $temperatura_adaptador = 0;
        }

        if (isset($_POST['temperatura_fuso'])) {
            $temperatura_fuso = $_POST['temperatura_fuso'];
        } else {
            $temperatura_fuso = 0;
        }

        if (isset($_POST['temperatura_zona_1'])) {
            $temperatura_zona_1 = $_POST['temperatura_zona_1'];
        } else {
            $temperatura_zona_1 = 0;
        }

        if (isset($_POST['temperatura_zona_2'])) {
            $temperatura_zona_2 = $_POST['temperatura_zona_2'];
        } else {
            $temperatura_zona_2 = 0;
        }

        if (isset($_POST['temperatura_zona_3'])) {
            $temperatura_zona_3 = $_POST['temperatura_zona_3'];
        } else {
            $temperatura_zona_3 = 0;
        }

        if (isset($_POST['temperatura_zona_4'])) {
            $temperatura_zona_4 = $_POST['temperatura_zona_4'];
        } else {
            $temperatura_zona_4 = 0;
        }

        if (isset($_POST['temperatura_zona_5'])) {
            $temperatura_zona_5 = $_POST['temperatura_zona_5'];
        } else {
            $temperatura_zona_5 = 0;
        }

        if (isset($_POST['temperatura_grampo_principal'])) {
            $temperatura_grampo_principal = $_POST['temperatura_grampo_principal'];
        } else {
            $temperatura_grampo_principal = 0;
        }

        if (isset($_POST['temperatura_colar_principal'])) {
            $temperatura_colar_principal = $_POST['temperatura_colar_principal'];
        } else {
            $temperatura_colar_principal = 0;
        }

        if (isset($_POST['temperatura_cabeca_principal'])) {
            $temperatura_cabeca_principal = $_POST['temperatura_cabeca_principal'];
        } else {
            $temperatura_cabeca_principal = 0;
        }

        if (isset($_POST['temperatura_matriz_principal'])) {
            $temperatura_matriz_principal = $_POST['temperatura_matriz_principal'];
        } else {
            $temperatura_matriz_principal = 0;
        }

        ///////////     fin   extrusora principal    //////////////////

        ///////////////////////////////////////////////////////////////////////
        // extrusora auxiliar 1
        if (isset($_POST['ext_auxiliar_1_material'])) {
            $ext_auxiliar_1_material = $_POST['ext_auxiliar_1_material'];
        } else {
            $ext_auxiliar_1_material = '';
        }

        if (isset($_POST['temperatura_adaptador_aux_1'])) {
            $temperatura_adaptador_aux_1 = $_POST['temperatura_adaptador_aux_1'];
        } else {
            $temperatura_adaptador_aux_1 = 0;
        }

        if (isset($_POST['temperatura_fuso_aux_1'])) {
            $temperatura_fuso_aux_1 = $_POST['temperatura_fuso_aux_1'];
        } else {
            $temperatura_fuso_aux_1 = 0;
        }

        if (isset($_POST['temperatura_zona_1_aux_1'])) {
            $temperatura_zona_1_aux_1 = $_POST['temperatura_zona_1_aux_1'];
        } else {
            $temperatura_zona_1_aux_1 = 0;
        }

        if (isset($_POST['temperatura_zona_2_aux_1'])) {
            $temperatura_zona_2_aux_1 = $_POST['temperatura_zona_2_aux_1'];
        } else {
            $temperatura_zona_2_aux_1 = 0;
        }

        if (isset($_POST['temperatura_zona_3_aux_1'])) {
            $temperatura_zona_3_aux_1 = $_POST['temperatura_zona_3_aux_1'];
        } else {
            $temperatura_zona_3_aux_1 = 0;
        }

        if (isset($_POST['temperatura_zona_4_aux_1'])) {
            $temperatura_zona_4_aux_1 = $_POST['temperatura_zona_4_aux_1'];
        } else {
            $temperatura_zona_4_aux_1 = 0;
        }

        if (isset($_POST['temperatura_zona_5_aux_1'])) {
            $temperatura_zona_5_aux_1 = $_POST['temperatura_zona_5_aux_1'];
        } else {
            $temperatura_zona_5_aux_1 = 0;
        }

        if (isset($_POST['temperatura_grampo_aux_1'])) {
            $temperatura_grampo_aux_1 = $_POST['temperatura_grampo_aux_1'];
        } else {
            $temperatura_grampo_aux_1 = 0;
        }

        if (isset($_POST['temperatura_colar_aux_1'])) {
            $temperatura_colar_aux_1 = $_POST['temperatura_colar_aux_1'];
        } else {
            $temperatura_colar_aux_1 = 0;
        }

        if (isset($_POST['temperatura_cabeca_aux_1'])) {
            $temperatura_cabeca_aux_1 = $_POST['temperatura_cabeca_aux_1'];
        } else {
            $temperatura_cabeca_aux_1 = 0;
        }

        if (isset($_POST['temperatura_matriz_aux_1'])) {
            $temperatura_matriz_aux_1 = $_POST['temperatura_matriz_aux_1'];
        } else {
            $temperatura_matriz_aux_1 = 0;
        }

        ///////////     fin   extrusora auxiliar 1    ///////////////

        ///////////////////////////////////////////////////////////////////////
        // extrusora auxiliar 2
        if (isset($_POST['material_aux_2'])) {
            $material_aux_2 = $_POST['material_aux_2'];
        } else {
            $material_aux_2 = '';
        }

        if (isset($_POST['temperatura_adaptador_aux_2'])) {
            $temperatura_adaptador_aux_2 = $_POST['temperatura_adaptador_aux_2'];
        } else {
            $temperatura_adaptador_aux_2 = 0;
        }

        if (isset($_POST['temperatura_fuso_aux_2'])) {
            $temperatura_fuso_aux_2 = $_POST['temperatura_fuso_aux_2'];
        } else {
            $temperatura_fuso_aux_2 = 0;
        }

        if (isset($_POST['temperatura_zona_1_aux_2'])) {
            $temperatura_zona_1_aux_2 = $_POST['temperatura_zona_1_aux_2'];
        } else {
            $temperatura_zona_1_aux_2 = 0;
        }

        if (isset($_POST['temperatura_zona_2_aux_2'])) {
            $temperatura_zona_2_aux_2 = $_POST['temperatura_zona_2_aux_2'];
        } else {
            $temperatura_zona_2_aux_2 = 0;
        }

        if (isset($_POST['temperatura_zona_3_aux_2'])) {
            $temperatura_zona_3_aux_2 = $_POST['temperatura_zona_3_aux_2'];
        } else {
            $temperatura_zona_3_aux_2 = 0;
        }

        if (isset($_POST['temperatura_zona_4_aux_2'])) {
            $temperatura_zona_4_aux_2 = $_POST['temperatura_zona_4_aux_2'];
        } else {
            $temperatura_zona_4_aux_2 = 0;
        }

        if (isset($_POST['temperatura_zona_5_aux_2'])) {
            $temperatura_zona_5_aux_2 = $_POST['temperatura_zona_5_aux_2'];
        } else {
            $temperatura_zona_5_aux_2 = 0;
        }

        if (isset($_POST['temperatura_grampo_aux_2'])) {
            $temperatura_grampo_aux_2 = $_POST['temperatura_grampo_aux_2'];
        } else {
            $temperatura_grampo_aux_2 = 0;
        }

        if (isset($_POST['temperatura_colar_aux_2'])) {
            $temperatura_colar_aux_2 = $_POST['temperatura_colar_aux_2'];
        } else {
            $temperatura_colar_aux_2 = 0;
        }

        if (isset($_POST['temperatura_cabeca_aux_2'])) {
            $temperatura_cabeca_aux_2 = $_POST['temperatura_cabeca_aux_2'];
        } else {
            $temperatura_cabeca_aux_2 = 0;
        }

        if (isset($_POST['temperatura_matriz_aux_2'])) {
            $temperatura_matriz_aux_2 = $_POST['temperatura_matriz_aux_2'];
        } else {
            $temperatura_matriz_aux_2 = 0;
        }

        ///////////     fin   extrusora auxiliar 2    ///////////////

        ///////////////////////////////////////////////////////////////////////
        // NOVA EXTRUSORA COLA MALLIFER - ABAIXO DA EXTRUSORA AUXILIAR 2
        if (isset($_POST['ext_auxiliar_3_material'])) {
            $ext_auxiliar_3_material = $_POST['ext_auxiliar_3_material'];
        } else {
            $ext_auxiliar_3_material = '';
        }

        if (isset($_POST['temperatura_adaptador_aux_3'])) {
            $temperatura_adaptador_aux_3 = $_POST['temperatura_adaptador_aux_3'];
        } else {
            $temperatura_adaptador_aux_3 = 0;
        }

        if (isset($_POST['temperatura_fuso_aux_3'])) {
            $temperatura_fuso_aux_3 = $_POST['temperatura_fuso_aux_3'];
        } else {
            $temperatura_fuso_aux_3 = 0;
        }

        if (isset($_POST['temperatura_zona_1_aux_3'])) {
            $temperatura_zona_1_aux_3 = $_POST['temperatura_zona_1_aux_3'];
        } else {
            $temperatura_zona_1_aux_3 = 0;
        }

        if (isset($_POST['temperatura_zona_2_aux_3'])) {
            $temperatura_zona_2_aux_3 = $_POST['temperatura_zona_2_aux_3'];
        } else {
            $temperatura_zona_2_aux_3 = 0;
        }

        if (isset($_POST['temperatura_zona_3_aux_3'])) {
            $temperatura_zona_3_aux_3 = $_POST['temperatura_zona_3_aux_3'];
        } else {
            $temperatura_zona_3_aux_3 = 0;
        }

        if (isset($_POST['temperatura_zona_4_aux_3'])) {
            $temperatura_zona_4_aux_3 = $_POST['temperatura_zona_4_aux_3'];
        } else {
            $temperatura_zona_4_aux_3 = 0;
        }

        if (isset($_POST['temperatura_zona_5_aux_3'])) {
            $temperatura_zona_5_aux_3 = $_POST['temperatura_zona_5_aux_3'];
        } else {
            $temperatura_zona_5_aux_3 = 0;
        }

        if (isset($_POST['temperatura_grampo_aux_3'])) {
            $temperatura_grampo_aux_3 = $_POST['temperatura_grampo_aux_3'];
        } else {
            $temperatura_grampo_aux_3 = 0;
        }

        if (isset($_POST['temperatura_colar_aux_3'])) {
            $temperatura_colar_aux_3 = $_POST['temperatura_colar_aux_3'];
        } else {
            $temperatura_colar_aux_3 = 0;
        }

        if (isset($_POST['temperatura_cabeca_aux_3'])) {
            $temperatura_cabeca_aux_3 = $_POST['temperatura_cabeca_aux_3'];
        } else {
            $temperatura_cabeca_aux_3 = 0;
        }

        if (isset($_POST['temperatura_matriz_aux_3'])) {
            $temperatura_matriz_aux_3 = $_POST['temperatura_matriz_aux_3'];
        } else {
            $temperatura_matriz_aux_3 = 0;
        }

        ///////////     fin   extrusora auxiliar 3 (Cola Mallifer)    ///////////////

        ///////////////////////////////////////////////////////////////////////////////
        if (isset($_POST['tensao_acumulador'])) {
            $tensao_acumulador = $_POST['tensao_acumulador'];
        } else {
            $tensao_acumulador = 0;
        }

        if (isset($_POST['tensao_arrastador_entrada'])) {
            $tensao_arrastador_entrada = $_POST['tensao_arrastador_entrada'];
        } else {
            $tensao_arrastador_entrada = 0;
        }

        if (isset($_POST['tensao_arrastador_saida'])) {
            $tensao_arrastador_saida = $_POST['tensao_arrastador_saida'];
        } else {
            $tensao_arrastador_saida = 0;
        }

        if (isset($_POST['tensao_arrastador_outro'])) {
            $tensao_arrastador_outro = $_POST['tensao_arrastador_outro'];
        } else {
            $tensao_arrastador_outro = 0;
        }

        ///////7      bobinador 1
        if (isset($_POST['bobinador_1_caixa'])) {
            $bobinador_1_caixa = $_POST['bobinador_1_caixa'];
        } else {
            $bobinador_1_caixa = '';
        }

        if (isset($_POST['passo_bobinador_1'])) {
            $passo_bobinador_1 = $_POST['passo_bobinador_1'];
        } else {
            $passo_bobinador_1 = 0;
        }

        if (isset($_POST['tensao_bobinador_1'])) {
            $tensao_bobinador_1 = $_POST['tensao_bobinador_1'];
        } else {
            $tensao_bobinador_1 = 0;
        }

        ///////////////////////////////////////////////////////////////////////

        ///////7      bobinador 2
        if (isset($_POST['bobinador_2_caixa'])) {
            $bobinador_2_caixa = $_POST['bobinador_2_caixa'];
        } else {
            $bobinador_2_caixa = '';
        }

        if (isset($_POST['passo_bobinador_2'])) {
            $passo_bobinador_2 = $_POST['passo_bobinador_2'];
        } else {
            $passo_bobinador_2 = 0;
        }

        if (isset($_POST['tensao_bobinador_2'])) {
            $tensao_bobinador_2 = $_POST['tensao_bobinador_2'];
        } else {
            $tensao_bobinador_2 = 0;
        }

        ///////////////////////////////////////////////////////////////////////

        ///////7      bobinador 3
        if (isset($_POST['bobinador_3_caixa'])) {
            $bobinador_3_caixa = $_POST['bobinador_3_caixa'];
        } else {
            $bobinador_3_caixa = '';
        }

        if (isset($_POST['passo_bobinador_3'])) {
            $passo_bobinador_3 = $_POST['passo_bobinador_3'];
        } else {
            $passo_bobinador_3 = 0;
        }

        if (isset($_POST['tensao_bobinador_3'])) {
            $tensao_bobinador_3 = $_POST['tensao_bobinador_3'];
        } else {
            $tensao_bobinador_3 = 0;
        }

        ///////////////////////////////////////////////////////////////////////

        if (isset($_POST['tempo_carga_le'])) {
            $tempo_carga_le = $_POST['tempo_carga_le'];
        } else {
            $tempo_carga_le = 0;
        }

        if (isset($_POST['velocidade_le'])) {
            $velocidade_le = $_POST['velocidade_le'];
        } else {
            $velocidade_le = 0;
        }

        if (isset($_POST['bobine_alimentacao_le'])) {
            $bobine_alimentacao_le = $_POST['bobine_alimentacao_le'];
        } else {
            $bobine_alimentacao_le = '';
        }

        if (isset($_POST['bobine_recolha_le'])) {
            $bobine_recolha_le = $_POST['bobine_recolha_le'];
        } else {
            $bobine_recolha_le = '';
        }

        if (isset($_POST['outros_parametros_le'])) {
            $outros_parametros_le = $_POST['outros_parametros_le'];
        } else {
            $outros_parametros_le = '';
        }

        if (isset($_POST['observacoes_le'])) {
            $observacoes_le = $_POST['observacoes_le'];
        } else {
            $observacoes_le = '';
        }

        $tempo_minutos_le = ($metros_pedidos_le / $velocidade_le) + $tempo_carga_le;

        //guardar na base de dados
        if(!$erro_cableadoras_le){
            $parametros = [
                ':id_colaborador' => $_SESSION['id_colaborador'],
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
                ':atualizado_em' => DATAS::DataHoraAtualBD(),
                ':efectuado_em' => DATAS::DataHoraAtualBD()
            ];

            $gestor->EXE_NON_QUERY('  
                INSERT INTO soli_le
                    (id_colaborador, produto_le, maquina_le, destino_le, metros_pedidos_le,
                    arrastador_entrada, arrastador_saida, 
                    bainha_com_fita, bainha_sem_fita, diametro_original, diametro_nominal, diametro_total,
                    diametro_isolamento, diametro_cone, diametro_fieira_a, diametro_fieira_b, diametro_fieira_c,
                    ext_principal_material, temperatura_adaptador, temperatura_fuso, temperatura_zona_1,
                    temperatura_zona_2, temperatura_zona_3, temperatura_zona_4, temperatura_zona_5,
                    temperatura_grampo_principal, temperatura_colar_principal, temperatura_cabeca_principal,
                    temperatura_matriz_principal, ext_auxiliar_1_material, temperatura_adaptador_aux_1, temperatura_fuso_aux_1,
                    temperatura_zona_1_aux_1, temperatura_zona_2_aux_1, temperatura_zona_3_aux_1, temperatura_zona_4_aux_1,
                    temperatura_zona_5_aux_1, temperatura_grampo_aux_1, temperatura_colar_aux_1,
                    temperatura_cabeca_aux_1, temperatura_matriz_aux_1, material_aux_2,
                    temperatura_adaptador_aux_2, temperatura_fuso_aux_2, temperatura_zona_1_aux_2,
                    temperatura_zona_2_aux_2, temperatura_zona_3_aux_2, temperatura_zona_4_aux_2,
                    temperatura_zona_5_aux_2, temperatura_grampo_aux_2, temperatura_colar_aux_2,
                    temperatura_cabeca_aux_2, temperatura_matriz_aux_2,
                    ext_auxiliar_3_material, temperatura_adaptador_aux_3, temperatura_fuso_aux_3,
                    temperatura_zona_1_aux_3, temperatura_zona_2_aux_3, temperatura_zona_3_aux_3, temperatura_zona_4_aux_3,
                    temperatura_zona_5_aux_3, temperatura_grampo_aux_3, temperatura_colar_aux_3,
                    temperatura_cabeca_aux_3, temperatura_matriz_aux_3,
                    tensao_acumulador,
                    tensao_arrastador_entrada, tensao_arrastador_saida, tensao_arrastador_outro,
                    bobinador_1_caixa, passo_bobinador_1, tensao_bobinador_1,
                    bobinador_2_caixa, passo_bobinador_2, tensao_bobinador_2,
                    bobinador_3_caixa, passo_bobinador_3, tensao_bobinador_3,
                    tempo_carga_le,
                    velocidade_le, bobine_alimentacao_le, bobine_recolha_le, 
                    tempo_minutos_le, outros_parametros_le, observacoes_le, 
                    atualizado_em, efectuado_em)
                VALUES
                    (:id_colaborador, :produto_le, :maquina_le, :destino_le, :metros_pedidos_le,
                    :arrastador_entrada, :arrastador_saida, 
                    :bainha_com_fita, :bainha_sem_fita, :diametro_original, :diametro_nominal, :diametro_total,
                    :diametro_isolamento, :diametro_cone, :diametro_fieira_a, :diametro_fieira_b, :diametro_fieira_c,
                    :ext_principal_material, :temperatura_adaptador, :temperatura_fuso, :temperatura_zona_1,
                    :temperatura_zona_2, :temperatura_zona_3, :temperatura_zona_4, :temperatura_zona_5,
                    :temperatura_grampo_principal, :temperatura_colar_principal, :temperatura_cabeca_principal,
                    :temperatura_matriz_principal, :ext_auxiliar_1_material, :temperatura_adaptador_aux_1, :temperatura_fuso_aux_1,
                    :temperatura_zona_1_aux_1, :temperatura_zona_2_aux_1, :temperatura_zona_3_aux_1, :temperatura_zona_4_aux_1,
                    :temperatura_zona_5_aux_1, :temperatura_grampo_aux_1, :temperatura_colar_aux_1,
                    :temperatura_cabeca_aux_1, :temperatura_matriz_aux_1, :material_aux_2,
                    :temperatura_adaptador_aux_2, :temperatura_fuso_aux_2, :temperatura_zona_1_aux_2,
                    :temperatura_zona_2_aux_2, :temperatura_zona_3_aux_2, :temperatura_zona_4_aux_2,
                    :temperatura_zona_5_aux_2, :temperatura_grampo_aux_2, :temperatura_colar_aux_2,
                    :temperatura_cabeca_aux_2, :temperatura_matriz_aux_2,
                    :ext_auxiliar_3_material, :temperatura_adaptador_aux_3, :temperatura_fuso_aux_3,
                    :temperatura_zona_1_aux_3, :temperatura_zona_2_aux_3, :temperatura_zona_3_aux_3, :temperatura_zona_4_aux_3,
                    :temperatura_zona_5_aux_3, :temperatura_grampo_aux_3, :temperatura_colar_aux_3,
                    :temperatura_cabeca_aux_3, :temperatura_matriz_aux_3,
                    :tensao_acumulador,
                    :tensao_arrastador_entrada, :tensao_arrastador_saida, :tensao_arrastador_outro,
                    :bobinador_1_caixa, :passo_bobinador_1, :tensao_bobinador_1,
                    :bobinador_2_caixa, :passo_bobinador_2, :tensao_bobinador_2,
                    :bobinador_3_caixa, :passo_bobinador_3, :tensao_bobinador_3,
                    :tempo_carga_le,
                    :velocidade_le, :bobine_alimentacao_le, :bobine_recolha_le,
                    :tempo_minutos_le, :outros_parametros_le, :observacoes_le, 
                    :atualizado_em, :efectuado_em)
            ',$parametros);

            // adicionar este evento solicitação adicionar utilizadores à tabela logs função em funcoes.php
            funcoes::CriarLOG_cliente('O colaborador '.$_SESSION['nome_colaborador'].' adicionou uma nova ordem: ' .$produto_le. ' da máquina, '  .$maquina_le. '.', $_SESSION['nome_colaborador']);
            funcoes::CriarLOG('O colaborador '.$_SESSION['nome_colaborador'].' adicionou uma nova ordem: ' .$produto_le. ' da máquina, '  .$maquina_le. '.', $_SESSION['nome_colaborador']);

            $sucesso_le = true;

            //apresentar um alerta de sucesso
            echo '<div class="alert alert-success text-center sombra">
            <i class="fas fa-smile-wink h1"> </i>
             &nbsp <span class="h4"> Nova ordem adicionado com sucesso.</span><br>
             <a href="?a=inicio" class="btn btn-primary btn-size-150 shadow mt-2">
             <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>

             <hr>
             
             <a href="?a=isolados_listar"
             class="text-warning h5  ">
             <i class="fas fa-search h3 "></i> Ver tabela
            </a>

         </div>
       ' ;

        }// fim de if !erro

        if ($erro_cableadoras_le) {
            echo '<div class="container">
            <div class="row justify-content-center">
                <div class="col-sm-6 card m-3 p-3"><!--só col a coluna abrange toda a largura da pagina-->
                   <div class="text-center">  
                      <h1><i class="fa fa-exclamation-triangle" style="color:red" ></i></h1>
                      <p class="text-center text-danger h5">
                        '. $mensagem_cableadoras_le .'</p> 
                       <a href="?a=inicio#accordionExample" class="btn btn-primary btn-size-150 shadow">
                       <i class="fa fa-arrow-left"></i> &nbsp Voltar</a>
                    </div>
                
                </div>        
            </div>
        </div> ';
        }

    }// fim request method

    //==============================================================================================
} else{
    include('inc/sem_permissao.php');
}// fim permissão

?>