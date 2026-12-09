<?php
require __DIR__ . '/funcoes.php';

// Segurança: só dá para criar usuário se ainda não existe nenhum, ou se já estiver logado.
$existem = (int) $pdo->query('SELECT COUNT(*) FROM usuario')->fetchColumn() > 0;
if ($existem && !estaLogado()) {
    flash('Cadastro fechado: peça a um administrador para criar seu usuário.', 'erro');
    redirecionar('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($senha) < 6) {
        flash('Informe nome, e-mail válido e senha com 6+ caracteres.', 'erro');
        redirecionar('cadastro.php');
    }
    try {
        $pdo->prepare('INSERT INTO usuario (nome, email, senha) VALUES (?, ?, ?)')
            ->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);   // nunca salvar senha pura
    } catch (PDOException $e) {
        flash('Esse e-mail já está cadastrado.', 'erro');
        redirecionar('cadastro.php');
    }
    flash('Usuário criado! Agora é só entrar.');
    redirecionar(estaLogado() ? 'admin/index.php' : 'login.php');
}

$titulo = 'Criar usuário';
$pagina = '';
require __DIR__ . '/topo.php';
?>
<div class="auth card">
    <h2>Criar <span class="ac">usuário</span></h2>
    <form method="post">
        <?= campoCsrf() ?>
        <label>Nome</label><input name="nome" required maxlength="100">
        <label>E-mail</label><input type="email" name="email" required maxlength="150">
        <label>Senha (mín. 6 caracteres)</label><input type="password" name="senha" required minlength="6">
        <button class="btn btn-bloco" style="margin-top:16px">Cadastrar</button>
    </form>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
