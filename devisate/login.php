<?php
require __DIR__ . '/funcoes.php';

if (estaLogado()) {
    redirecionar('admin/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM usuario WHERE email = ?');
    $stmt->execute([$email]);
    $usuario = $stmt->fetch();

    // password_verify compara a senha digitada com o hash salvo no banco
    if ($usuario && password_verify($senha, $usuario['senha'])) {
        session_regenerate_id(true);
        $_SESSION['id_usuario']   = $usuario['id_usuario'];
        $_SESSION['nome_usuario'] = $usuario['nome'];
        redirecionar('admin/index.php');
    }
    flash('E-mail ou senha incorretos.', 'erro');
    redirecionar('login.php');
}

$titulo = 'Entrar';
$pagina = '';
require __DIR__ . '/topo.php';
?>
<div class="auth card">
    <h2>Área <span class="ac">administrativa</span></h2>
    <form method="post">
        <?= campoCsrf() ?>
        <label>E-mail</label><input type="email" name="email" required autofocus>
        <label>Senha</label><input type="password" name="senha" required>
        <button class="btn btn-bloco" style="margin-top:16px">Entrar</button>
    </form>
    <p class="mut pequeno" style="margin-top:14px">
        Primeiro acesso? <a class="ac" href="<?= url('cadastro.php') ?>">Criar usuário administrador</a>
    </p>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
