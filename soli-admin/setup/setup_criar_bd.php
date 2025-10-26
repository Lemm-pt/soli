<?php

if(!isset($_SESSION['a'])){
    exit();
}


//cria a base de dados

$gestor = new cl_gestorBD();

$configs = include('inc/config.php');

// //apagar a base de dados caso exista
// $gestor->EXE_NON_QUERY('DROP DATABASE IF EXISTS ' . $configs['BD_DATABASE']);

// //cria a nova base de dados de inicio
// $gestor->EXE_NON_QUERY('CREATE DATABASE '.$configs['BD_DATABASE'].' CHARACTER SET UTF8 COLLATE utf8_general_ci');

 $gestor->EXE_NON_QUERY('USE '.$configs['BD_DATABASE']);


//==================================================================================
//criação da tabelas
//==================================================================================

//-------------------------------------------
// //Tabela utilizadores
// $gestor->EXE_NON_QUERY(
//     'CREATE TABLE soli_utilizadores('.
//     'id_utilizador              INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT, '.
//     'nome                       NVARCHAR(50), '.
//     'palavra_passe              NVARCHAR(200), '.
//     'email                      NVARCHAR(50), '.
//     'permissoes                 NVARCHAR(100), '.
//     'criado_em                  DATETIME, '.
//     'atualizado_em              DATETIME)'
// );


// $gestor->EXE_NON_QUERY(
//     'CREATE TABLE soli_logs('.
//     'id_log                     BIGINT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT, '.
//     'data_hora                  DATETIME, '.
//     'utilizador                 NVARCHAR(50), '.
//     'mensagem                   NVARCHAR(200)
//     )'
  
// );




// $gestor->EXE_NON_QUERY(
//     'CREATE TABLE soli_logs_colaboradores('.
//     'id_log                     BIGINT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT, '.
//     'data_hora                  DATETIME, '.
//     'colaborador                NVARCHAR(50), '.
//     'numero                     INT, '.
//     'mensagem                   NVARCHAR(200)
//     )'
  
// );


// //Tabela colaboradores
// $gestor->EXE_NON_QUERY(
//     'CREATE TABLE soli_colaboradores('.
//     'id_colaborador             INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT, '.
//     'nome                       NVARCHAR(50), '.
//     'palavra_passe              NVARCHAR(200), '.
//     'email                      NVARCHAR(50), '.
//     'numero                     INT, '.
//     'permissoes                 NVARCHAR(100), '.
//     'cargos                     NVARCHAR(100), '.
//     'codigo_validacao           NVARCHAR(200), '. /* codigo funciona como password*/
//     'validada                   TINYINT, '.
//     'criado_em                  DATETIME, '.
//     'atualizado_em              DATETIME)'
// );



// $gestor->EXE_NON_QUERY(
//     'CREATE TABLE soli_tr('.
//     'id_ordem                  INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT, '.
//     'id_colaborador            INT UNSIGNED NOT NULL, '.
//     'produto                   NVARCHAR(100), '.
//     'diametro                  FLOAT, '.
//     'metros_pedidos            INT, '.
//     'maquina                   NVARCHAR(50), '.
//     'duro                      NVARCHAR(10), '.
//     'material                  NVARCHAR(100), '.
//     'metros_nucleo             INT, '.
//     'nucleo                    INT, '.
//     'camada_1                  INT, '.
//     'metros_1                  INT, '.
//     'camada_2                  INT, '.
//     'metros_2                  INT, '.
//     'camada_3                  INT, '.
//     'metros_3                  INT, '.
//     'camada_4                  INT, '.
//     'metros_4                  INT, '.
//     'camada_5                  INT, '.
//     'metros_5                  INT, '.
//     'total_bobines             INT, '.
//     'tempo_segundos            INT, '.
//     'total_quilos              FLOAT, '.
//     'fieira_final              FLOAT, '.
//     'fieira1                   FLOAT, '.
//     'fieira2                   FLOAT, '.
//     'fieira3                   FLOAT, '.
//     'fieira4                   FLOAT, '.
//     'fieira5                   FLOAT, '.
//     'fieira6                   FLOAT, '.
//     'fieira7                   FLOAT, '.
//     'fieira8                   FLOAT, '.
//     'fieira9                   FLOAT, '.
//     'fieira10                  FLOAT, '.
//     'fieira11                  FLOAT, '.
//     'fieira12                  FLOAT, '.
//     'fieira13                  FLOAT, '.
//     'fieira14                  FLOAT, '.
//     'fieira15                  FLOAT, '.
//     'total_fieiras             INT, '.
//     'metros_paragem            INT, '.
//     'velocidade                FLOAT, '.
//     'bailarina                 FLOAT, '.
//     'destino                   NVARCHAR(100), '.
//     'outros_parametros         NVARCHAR(250), '.
//     'observacoes               NVARCHAR(500),  '.
//     'atualizado_em             DATETIME, '.
//     'efectuado_em              DATETIME,
//      FOREIGN KEY(id_colaborador) REFERENCES soli_colaboradores(id_colaborador) ON DELETE CASCADE
//     )'
// );

// $gestor->EXE_NON_QUERY(
//     'CREATE TABLE soli_cn('.
//     'id_ordem                         INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT, '.
//     'id_colaborador                   INT UNSIGNED NOT NULL, '.
//     'produto_cn                       NVARCHAR(100), '.
//     'maquina_cn                       NVARCHAR(100), '.
//     'destino_cn                       NVARCHAR(100), '.
//     'diametro_cn                      FLOAT, '.
//     'diametro_largura                 FLOAT, '.
//     'diametro_altura                  FLOAT, '.
//     'metros_pedidos_cn                INT, '.
//     'material_cn                      NVARCHAR(50), '.
//     'duro_cn                          NVARCHAR(10), '.
//     'bloqueado                        NVARCHAR(10), '.
//     'fios_camada_1                    INT, '.
//     'paso_min_camada_1                INT, '.
//     'paso_max_camada_1                INT, '.
//     'diametro_min_camada_1            FLOAT, '.
//     'diametro_max_camada_1            FLOAT, '.
//     'sentido_camada_1                 NVARCHAR(1), '.
//     'tensao_camada_1                  INT, '.
//     'fieira_formato_camada_1          FLOAT, '.
//     'fieira_compacto_camada_1         FLOAT, '.
//     'fios_camada_2                    INT, '.
//     'paso_min_camada_2                INT, '.
//     'paso_max_camada_2                INT, '.
//     'diametro_min_camada_2            FLOAT, '.
//     'diametro_max_camada_2            FLOAT, '.
//     'sentido_camada_2                 NVARCHAR(1), '.
//     'tensao_camada_2                  INT, '.
//     'fieira_formato_camada_2          FLOAT, '.
//     'fieira_compacto_camada_2         FLOAT, '.
//     'fios_camada_3                    INT, '.
//     'paso_min_camada_3                INT, '.
//     'paso_max_camada_3                INT, '.
//     'diametro_min_camada_3            FLOAT, '.
//     'diametro_max_camada_3            FLOAT, '.
//     'sentido_camada_3                 NVARCHAR(1), '.
//     'tensao_camada_3                  INT, '.
//     'fieira_formato_camada_3          FLOAT, '.
//     'fieira_compacto_camada_3         FLOAT, '.
//     'fios_camada_4                    INT, '.
//     'paso_min_camada_4                INT, '.
//     'paso_max_camada_4                INT, '.
//     'diametro_min_camada_4            FLOAT, '.
//     'diametro_max_camada_4            FLOAT, '.
//     'sentido_camada_4                 NVARCHAR(1), '.
//     'tensao_camada_4                  INT, '.
//     'fieira_formato_camada_4          FLOAT, '.
//     'fieira_compacto_camada_4         FLOAT, '.
//     'massa_linear_max                 FLOAT, '.
//     'massa_linear_min                 FLOAT, '.
//     'tempo_carga                      INT, '.
//     'tempo_recolha                    INT, '.
//     'velocidade_cn                    FLOAT, '.
//     'bobine_recolha_cn                NVARCHAR(50), '.
//     'passo_bobinador                  FLOAT, '.
//     'cabeca                           NVARCHAR(50), '.
//     'lubrificacao                     NVARCHAR(50), '.
//     'total_bobines_alimentacao_cn     INT, '.
//     'tempo_minutos_cn                 FLOAT, '.
//     'outros_parametros_cn             NVARCHAR(200), '.
//     'observacoes_cn                   NVARCHAR(200), '.
//     'atualizado_em             DATETIME, '.
//     'efectuado_em              DATETIME, 
//     FOREIGN KEY(id_colaborador) REFERENCES soli_colaboradores(id_colaborador) ON DELETE CASCADE
//     )'
// );



// $gestor->EXE_NON_QUERY(
//     'CREATE TABLE soli_ci('.
//     'id_ordem                  INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT, '.
//     'id_colaborador            INT UNSIGNED NOT NULL, '.
//     'produto_ci                NVARCHAR(100), '.
//     'maquina_ci                NVARCHAR(50), '.
//     'destino_ci                NVARCHAR(50), '.
//     'diametro_ci               FLOAT, '.
//     'metros_pedidos_ci         INT, '.
//     'material_fios_ci          NVARCHAR(50), '.
//     'fios_camada_ci            INT, '.
//     'paso_min_camada_ci        INT, '.
//     'paso_max_camada_ci        INT, '.
//     'diametro_fios_ci          FLOAT, '.
//     'sentido_fios_ci           NVARCHAR(1), '.
//     'tensao_fios_ci            FLOAT, '.
//     'fieira_ci                 FLOAT, '.
//     'material_fita_sobre_ci    NVARCHAR(100), '.
//     'paso_min_fita_sobre_ci    INT, '.
//     'paso_max_fita_sobre_ci    INT, '.
//     'sentido_fita_sobre_ci     NVARCHAR(1), '.
//     'material_fita_sub_ci      NVARCHAR(100), '.
//     'paso_min_fita_sub_ci      INT, '.
//     'paso_max_fita_sub_ci      INT, '.
//     'sentido_fita_sub_ci       NVARCHAR(1), '.
//     'material_fita_outra_1     NVARCHAR(100), '.
//     'paso_min_fita_outra_1_ci  INT, '.
//     'paso_max_fita_outra_1_ci  INT, '.
//     'sentido_fita_outra_1_ci   NVARCHAR(1), '.
//     'material_fita_outra_2     NVARCHAR(100), '.
//     'paso_min_fita_outra_2_ci  INT, '.
//     'paso_max_fita_outra_2_ci  INT, '.
//     'sentido_fita_outra_2_ci   NVARCHAR(1), '.
//     'tempo_carga_ci            INT, '.
//     'tempo_recolha_ci          INT, '.
//     'tempo_alimentacao_ci      INT, '.
//     'velocidade_ci             FLOAT, '.
//     'bobine_alimentacao_ci     NVARCHAR(50), '.
//     'bobine_recolha_ci         NVARCHAR(50), '.
//     'passo_bobinador_ci        FLOAT, '.
//     'tempo_minutos_ci          FLOAT, '.
//     'outros_parametros_ci      NVARCHAR(250), '.
//     'observacoes_ci            NVARCHAR(500), '.
//     'atualizado_em             DATETIME, '.
//     'efectuado_em              DATETIME, 
//      FOREIGN KEY(id_colaborador) REFERENCES soli_colaboradores(id_colaborador) ON DELETE CASCADE
//     )'
// );



// $gestor->EXE_NON_QUERY(
//     'CREATE TABLE soli_le('.
//     'id_ordem                        INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT, '.
//     'id_colaborador                  INT UNSIGNED NOT NULL, '.
//     'produto_le                      NVARCHAR(100), '.
//     'maquina_le                      NVARCHAR(50), '.
//     'destino_le                      NVARCHAR(50), '.
//     'metros_pedidos_le               INT, '.
//     'arrastador_entrada              NVARCHAR(50), '.
//     'arrastador_saida                NVARCHAR(50), '.
//     'diametro_bainha                 FLOAT, '.
//     'diametro_isolamento             FLOAT, '.
//     'diametro_cone                   FLOAT, '.
//     'diametro_fieira_a               FLOAT, '.
//     'diametro_fieira_b               FLOAT, '.
//     'ext_principal_material          NVARCHAR(100), '.
//     'temperatura_adaptador           FLOAT, '.
//     'temperatura_fuso                FLOAT, '.
//     'temperatura_zona_1              FLOAT, '.
//     'temperatura_zona_2              FLOAT, '.
//     'temperatura_zona_3              FLOAT, '.
//     'temperatura_zona_4              FLOAT, '.
//     'temperatura_zona_5              FLOAT, '.
//     'temperatura_grampo_principal    FLOAT, '.
//     'temperatura_colar_principal     FLOAT, '.
//     'temperatura_cabeca_principal    FLOAT, '.
//     'temperatura_matriz_principal    FLOAT, '.
//     'ext_auxiliar_1_material         NVARCHAR(100), '.
//     'temperatura_adaptador_aux_1     FLOAT, '.
//     'temperatura_fuso_aux_1          FLOAT, '.
//     'temperatura_zona_1_aux_1        FLOAT, '.
//     'temperatura_zona_2_aux_1        FLOAT, '.
//     'temperatura_zona_3_aux_1        FLOAT, '.
//     'temperatura_zona_4_aux_1        FLOAT, '.
//     'temperatura_zona_5_aux_1        FLOAT, '.
//     'temperatura_grampo_aux_1        FLOAT, '.
//     'temperatura_colar_aux_1         FLOAT, '.
//     'temperatura_cabeca_aux_1        FLOAT, '.
//     'temperatura_matriz_aux_1        FLOAT, '.
//     'material_aux_2                  NVARCHAR(100), '.
//     'temperatura_adaptador_aux_2     FLOAT, '.
//     'temperatura_fuso_aux_2          FLOAT, '.
//     'temperatura_zona_1_aux_2        FLOAT, '.
//     'temperatura_zona_2_aux_2        FLOAT, '.
//     'temperatura_zona_3_aux_2        FLOAT, '.
//     'temperatura_zona_4_aux_2        FLOAT, '.
//     'temperatura_zona_5_aux_2        FLOAT, '.
//     'temperatura_grampo_aux_2        FLOAT, '.
//     'temperatura_colar_aux_2         FLOAT, '.
//     'temperatura_cabeca_aux_2        FLOAT, '.
//     'temperatura_matriz_aux_2        FLOAT, '.
//     'tensao_acumulador               FLOAT, '.
//     'tensao_arrastador_entrada       FLOAT, '.
//     'tensao_arrastador_saida         FLOAT, '.
//     'tensao_arrastador_outro         FLOAT, '.
//     'bobinador_1_caixa               NVARCHAR(100), '.
//     'passo_bobinador_1               INT, '.
//     'tensao_bobinador_1              FLOAT, '.
//     'bobinador_2_caixa               NVARCHAR(100), '.
//     'passo_bobinador_2               INT, '.
//     'tensao_bobinador_2              FLOAT, '.
//     'bobinador_3_caixa               NVARCHAR(100), '.
//     'passo_bobinador_3               INT, '.
//     'tensao_bobinador_3              FLOAT, '.
//     'tempo_carga_le                  INT, '.
//     'velocidade_le                   FLOAT, '.
//     'bobine_alimentacao_le           NVARCHAR(50), '.
//     'bobine_recolha_le               NVARCHAR(50), '.
//     'tempo_segundos_le               FLOAT, '.
//     'outros_parametros_le            NVARCHAR(250), '.
//     'observacoes_le                  NVARCHAR(500), '.
//     'atualizado_em                   DATETIME, '.
//     'efectuado_em                    DATETIME, 
//      FOREIGN KEY(id_colaborador) REFERENCES soli_colaboradores(id_colaborador) ON DELETE CASCADE
//     )'
// );

// // //Tabela empilhador
$gestor->EXE_NON_QUERY(
    'CREATE TABLE soli_empilhador('.
    'id_pedido                  INT UNSIGNED PRIMARY KEY NOT NULL AUTO_INCREMENT, '.
    'id_colaborador             INT UNSIGNED NOT NULL, '.
    'maquina                    NVARCHAR(10), '.
    'pedido                     NVARCHAR(200), '.
    'horas                      INT, '.
    'urgente                    TINYINT, '.
    'amarelo                    TINYINT, '.
    'laranja                    TINYINT, '.
    'operador                   NVARCHAR(100), '.
    'pedido_em                  DATETIME, 
     FOREIGN KEY(id_colaborador) REFERENCES soli_colaboradores(id_colaborador) ON DELETE CASCADE
    )'
);



?>


<div class="alert alert-success text-center mr-5 ml-5 h6"> 
<i class="fas fa-check h3"> </i> &nbsp Base de dados criada com sucesso.</div>