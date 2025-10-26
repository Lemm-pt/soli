<?php
    // =======================================================================================
    // gestor | gestor de BD MySQL PDO
    // =======================================================================================

class cl_gestorBD
{

    //==================================================================
    // Método para Ler informações da base de dados (LER)
    public function EXE_QUERY($query, $parametros = NULL, $fechar_ligacao = TRUE)
    {
        //executa a query à base de dados (SELECT)
        $resultados = NULL;

        $config = include('config.php');

        //abre a ligação à base de dados
        $ligacao = new PDO(
            'mysql:host='.$config['BD_HOST'].
            ';dbname='.$config['BD_DATABASE'].
            ';charset='.$config['BD_CHARSET'],
            $config['BD_USERNAME'],
            $config['BD_PASSWORD'],
            array(PDO::ATTR_PERSISTENT => TRUE));
        $ligacao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //executa a query
        if ($parametros != NULL) {
            $gestor = $ligacao->prepare($query);
            $gestor->execute($parametros);
            $resultados = $gestor->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $gestor = $ligacao->prepare($query);
            $gestor->execute();
            $resultados = $gestor->fetchAll(PDO::FETCH_ASSOC);
        }

        #fecha a ligação por defeito
        if ($fechar_ligacao) {
            $ligacao = NULL;
        }

        #retorna os resultados
        return $resultados;
    }

    //==================================================================
    //Método para  inserir editar apagar dados (ESCREVER)
    //1º parametro corresponde à query
    //2º parametro corresponde as parametros variáveis do filtro
    //3º fecha a ligação praticamente não é utilizado
    public function EXE_NON_QUERY($query, $parametros = NULL, $fechar_ligacao = TRUE)
    {
        //executa uma query com ou sem parâmetros (INSERT, UPDATE, DELETE)

        $config = include('config.php');

        //abre a ligação à base de dados
        $ligacao = new PDO(
            'mysql:host='.$config['BD_HOST'].
            ';dbname='.$config['BD_DATABASE'].
            ';charset='.$config['BD_CHARSET'],
            $config['BD_USERNAME'],
            $config['BD_PASSWORD'],
            array(PDO::ATTR_PERSISTENT => TRUE));
        $ligacao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //executa a query
        $ligacao->beginTransaction();//inicia uma comunicação
        try {
            if ($parametros != NULL) {
                $gestor = $ligacao->prepare($query);
                $gestor->execute($parametros);
            } else {
                $gestor = $ligacao->prepare($query);
                $gestor->execute();
            }
            $ligacao->commit();//se for bem sucedida finaliza a comunicação 
        } catch (PDOException $e) {//caso contrário faz um rollBack volta atrás
            echo '<p>' . $e . '</p>';
            $ligacao->rollBack();
        }

        #fecha a ligacao por defeito
        if ($fechar_ligacao) {
            $ligacao = NULL;
        }
    }

    //==================================================================
    //Método para zerar os auto_incremento quando se fizer truncate das tabelas
    public function RESET_AUTO_INCREMENT($tabela){
        
        //faz reset ao auto_increment de uma determinada tabela ($tabela)

        $config = include('config.php');

        //abre a ligação à base de dados
        $ligacao = new PDO(
            'mysql:host='.$config['BD_HOST'].
            ';dbname='.$config['BD_DATABASE'].
            ';charset='.$config['BD_CHARSET'],
            $config['BD_USERNAME'],
            $config['BD_PASSWORD'],
            array(PDO::ATTR_PERSISTENT => TRUE));
        $ligacao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        //reset ao auto_increment
        $ligacao->exec('ALTER TABLE '.$tabela.' AUTO_INCREMENT = 1');

        //fecha a ligacao
        $ligacao = NULL;
    }    
}
?>