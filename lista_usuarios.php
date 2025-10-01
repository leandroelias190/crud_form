<?php
require "utilites.php";
$resultados = listeUsuarios();

if (isset($_GET['id_excluir'])) {
  $id = $_GET['id_excluir'];
  $exclusao = excluirUsuario($id);
  header('Location:lista_usuarios.php');
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tabela de Usuários</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-10">
        <?php if (isset($exclusao)): ?>
          <div class="alert <?= $exclusao['sucesso'] ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show" role="alert">
            <?= $exclusao['mensagem'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endif; ?>

        <div class="card shadow">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Lista de Usuários</h4>
          </div>
          <?php if (!empty($resultados['usuarios']) && is_array($resultados['usuarios'])): ?>
            <?php
            foreach ($resultados['usuarios'] as $usuario): ?>
              <div class="card-body">

                <div class="table-responsive">
                  <table class="table table-bordered table-striped table-hover align-middle text-center">
                    <thead class="table-dark">
                      <tr>
                        <th>Nome</th>
                        <th>Telefone</th>
                        <th>CPF</th>
                        <th>Email</th>
                        <th>Ações</th>
                      </tr>
                    </thead>
                    <tbody>
                      <!-- Exemplo de linha -->

                      <tr>
                        <td><?= $usuario['nome'] ?></td>
                        <td><?= $usuario['telefone'] ?></td>
                        <td><?= $usuario['cpf'] ?></td>
                        <td><?= $usuario['email'] ?></td>
                        <td>
                          <a href="index.php?id_editar=<?= $usuario['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                          <a href="lista_usuarios.php?id_excluir=<?= $usuario['id'] ?>" class="btn btn-danger btn-sm">Excluir</a>
                        </td>
                      </tr>

                      <!-- Subtabela endereços -->
                      <tr>
                        <td colspan="5">
                          <table class="table table-bordered table-striped table-hover align-middle text-center">
                            <thead class="table-dark">
                              <tr>
                                <th>CEP</th>
                                <th>Cidade</th>
                                <th>Rua</th>
                                <th>Número</th>
                                <th>Referência</th>
                              </tr>
                            </thead>
                            <tbody>
                              <tr>
                                <td><?= $usuario['cep'] ?? '-' ?></td>
                                <td><?= $usuario['cidade'] ?? '-' ?></td>
                                <td><?= $usuario['rua'] ?? '-' ?></td>
                                <td><?= $usuario['numero'] ?? '-' ?></td>
                                <td><?= $usuario['referencia'] ?? '-' ?></td>
                              </tr>
                            </tbody>
                          </table>
                        </td>

                      <?php endforeach; ?>
                    <?php else: ?>
                      <tr>
                        <td colspan="5" class="text-center">Nenhum usuário encontrado</td>
                      </tr>
                    <?php endif; ?>
                    </tbody>

                  </table>
                  <!-- Botão de ver lista -->
                  <div class="d-grid mt-2">
                    <a href="index.php" class="btn btn-primary">Voltar</a>
                  </div>
                </div>

              </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>