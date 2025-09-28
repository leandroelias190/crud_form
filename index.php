<?php
$msg = '';
$tipo = '';

require "utilites.php";
if (isset($_GET['id_editar'])) {
  $id = $_GET['id_editar'] ?? '';
  $dados = busqueUsuario($id);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  if (!empty($_POST['id'])) {
    // Edição
    $id_up = $_POST['id'] ?? '';
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $email = $_POST['email'] ?? '';
    $cadastro = editeUsuario($id_up, $nome, $telefone, $cpf, $email);
  } else {
    // Cadastro
    $nome = $_POST['nome'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $cpf = $_POST['cpf'] ?? '';
    $email = $_POST['email'] ?? '';

    $cep = $_POST['cep'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $rua = $_POST['rua'] ?? '';
    $numero = $_POST['numero'] ?? '';

    $cadastro = cadastre($nome, $telefone, $cpf, $email);
    $endereco = cadastreEndereco($cadastro['id_usuario'], $cep, $cidade, $rua, $numero );
  }
}


?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Formulário de Usuário</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

  <div class="container mt-5">
    <div class="row justify-content-center">
      <div class="col-md-6">

        <?php if (isset($cadastro)): ?>
          <div class="alert <?= $cadastro['sucesso'] ? 'alert-success' : 'alert-danger' ?> alert-dismissible fade show" role="alert">
            <?= $cadastro['mensagem'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
        <?php endif; ?>


        <div class="card shadow">
          <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Cadastro de Usuário</h4>
          </div>
          <div class="card-body">

            <form method="POST" action="index.php">
              <input type="hidden" name="id" value="<?= $dados['id'] ?? '' ?>">
              <!-- Nome -->
              <div class="mb-3">
                <label for="nome" class="form-label">Nome de Usuário</label>
                <input type="text" class="form-control" id="nome" name="nome" value="<?= $dados['nome'] ?? '' ?>" placeholder="Informe seu nome" required>
              </div>

              <!-- Telefone -->
              <div class="mb-3">
                <label for="telefone" class="form-label">Telefone</label>
                <input type="tel" class="form-control" id="telefone" name="telefone" value="<?= $dados['telefone'] ?? '' ?>" placeholder="(99) 99999-9999" required>
              </div>

              <!-- CPF -->
              <div class="mb-3">
                <label for="cpf" class="form-label">CPF</label>
                <input type="text" class="form-control" id="cpf" name="cpf" value="<?= $dados['cpf'] ?? '' ?>" placeholder="000.000.000-00" min="11" maxlength="11">
              </div>

              <!-- Email -->
              <div class="mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" value="<?= $dados['email'] ?? '' ?>" placeholder="exemplo@email.com" required>
              </div>

              <div class="mb-3">
                <label for="cep" class="form-label">CEP</label>
                <input type="text" class="form-control" id="cep" name="cep" placeholder="CEP">
              </div>

              <div>
                <label for="cidade" class="form-label">Cidade</label>
                <input type="text" class="form-control" name="cidade" placeholder="Cidade">      
              </div>
              <div class="mb-3">
                <label for="rua" class="form-label">Rua</label>
                <input type="text" class="form-control" name="rua" placeholder="Rua">
              </div>

              <div class="mb-3">
                <label for="numero" class="form-label">Numero</label>
                <input type="text" class="form-control" name="numero" placeholder="numero">
              </div>

              <!-- Botão -->
              <div class="d-grid">
                <button type="submit" class="btn btn-success" name="cadastrar"><?= isset($_GET['id_editar']) ? 'Atualizar' : 'Cadastrar' ?></button>
              </div>

            </form>
            <!-- Botão de ver lista -->
            <div class="d-grid mt-2">
              <a href="lista_usuarios.php" class="btn btn-primary">Ver Lista</a>
            </div>

          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Bootstrap JS (opcional, se precisar de validações ou componentes dinâmicos) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>