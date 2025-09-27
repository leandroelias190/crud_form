<?php

    function conexao() 
    {
        $host = "localhost";
        $dbname = "crud_pdo";
        $username = "root";
        $password = "";

        try {
            $conexao = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8",$username,$password);
            $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $conexao;
        } catch (PDOException $e) {
            // die("Erro de conexão: ".$e->getMessage());
            return false;
        }
        
    }

    function cadastre($nome, $telefone, $cpf, $email)
    {
        try {

            $statement = conexao();
            $cadastro = $statement->prepare("INSERT into usuarios(nome, telefone, cpf, email) VALUES(?,?,?,?)");
            $cpf = $_POST['cpf'] ?? '';
            $cpfSomenteNumeros = preg_replace('/\D/', '', $cpf);

            if (strlen($cpfSomenteNumeros) !== 11)
            {
                return [
                    'sucesso' => true,
                    'mensagem' => "CPF inválido. Deve conter exatamente 11 números."
                ];
                exit;
            }

            $cadastro->execute([$nome, $telefone, $cpf, $email]);
            return [
                    'sucesso'=> true,
                    'mensagem'=> 'Usuário cadastrado com sucesso.'
                   ];
        } catch (PDOException $e) {

            if ($e -> getCode() == 23000) {
                return [
                    'sucesso'=>false,
                    'mensagem'=>'Este CPF já está cadastrado.'
                ];
            
            } else {
                return [
                    'sucesso' => false,
                    'mensagem' => 'Erro ao cadastrar o usuário.'
                ];
            }
        }   
        
    }

    function listeUsuarios()
    {
        try {
            $statement = conexao();
            $dados = $statement->query("SELECT * FROM usuarios"); // busca todos os dados da tabela usuários
            $resultados = $dados->fetchAll(PDO::FETCH_ASSOC);

            if (count($resultados) > 0) 
            {
                return [
                        'sucesso'=> true,
                        'usuarios'=> $resultados
                       ];
            } else {
                return [
                    'sucesso' => false,
                    'erro' => 'Não há usuários cadastrados.'
                ];
            }
            

        } catch (PDOException $e) {
            return[
                'sucesso' => false,
                'Erro'=> 'Falha ao listar usuários: '.$e->getMessage()
            ];
        }
    }

    function editeUsuario($id, $nome, $telefone, $cpf, $email)
    {
        try {
            $conexao = conexao();
            $statement = $conexao->prepare("UPDATE usuarios SET nome= ?, telefone = ?, cpf = ?, email = ? WHERE id = ?");
            $statement->execute([$nome, $telefone, $cpf, $email, $id]);
            return [
                'sucesso' => true,
                'mensagem' => 'Dados atualizados com sucesso.'
            ];
        } catch (PDOException $e) {
            return [
                'sucesso' => false,
                'msg: '.$e->getMessage()
            ];
        }
  
    }

    function busqueUsuario($id)
    {
        try {
            $conexao = conexao();
            $statement = $conexao->prepare("SELECT * FROM usuarios WHERE id= ?");
            $statement->execute([$id]);
            $usuario = $statement->fetch(PDO::FETCH_ASSOC);
            
            if ($usuario) 
            {
                return $usuario;
            } else {
                return [
                    'sucesso' => false,
                    'mensagem' => 'Usuário não localizado no banco de dados.'
                ];
            }
            
        } catch (PDOException $e) {
            return[
                'sucesso' => false,
                'mensagem' => 'Erro: '.$e->getMessage()
            ];
        }      
    }

    function excluirUsuario($id)
    {
        try {
            $conexao = conexao();
            $statement = $conexao->prepare('DELETE FROM usuarios WHERE id = ? ');
            $statement->execute([$id]);
            return [
                'sucesso' => true,
                'mensagem' => 'Dados excluídos com sucesso'
            ];
        } catch (PDOException $e) {
            return [
                'sucesso' => false,
                'mensagem' => 'Erro ao deletar:' .$e->getMessage()
            ];
        }
    }
