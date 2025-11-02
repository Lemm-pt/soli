<?php
if(!isset($_SESSION['a'])){
    exit();
}

$erro = false;
$mensagem = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $codigo = $_POST['codigo'];
    
    $gestor = new cl_gestorBD();
    $parametros = [':numero' => $codigo];
    
    $dados = $gestor->EXE_QUERY('
        SELECT * FROM soli_colaboradores 
        WHERE numero = :numero', $parametros);
    
    if(count($dados) == 0){
        $erro = true;
        $mensagem = 'Código inválido';
    } else {
        if($dados[0]['validada'] == 0){
            $erro = true;
            $mensagem = 'Conta não validada';
        } else {
            // Login bem-sucedido
            funcoes::IniciarSessaoCliente($dados);
            echo json_encode(['success' => true, 'message' => 'Login realizado com sucesso!']);
            exit();
        }
    }
}

if($erro){
    echo json_encode(['success' => false, 'message' => $mensagem]);
    exit();
}
?>