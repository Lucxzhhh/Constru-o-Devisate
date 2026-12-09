<?php
require __DIR__ . '/../funcoes.php';
exigirLogin();

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$cliente = null;
if ($id) {
    $stmt = $pdo->prepare('SELECT * FROM cliente WHERE id_cliente = ?');
    $stmt->execute([$id]);
    $cliente = $stmt->fetch();
    if (!$cliente) {
        flash('Cliente não encontrado.', 'erro');
        redirecionar('admin/clientes.php');
    }
}

$erros = [];
$dados = $cliente ?: ['nome' => '', 'data_nascimento' => '', 'email' => '', 'telefone' => '', 'cep' => '', 'cidade' => '', 'estado' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    $dados = [
        'nome'            => trim($_POST['nome'] ?? ''),
        'data_nascimento' => trim($_POST['data_nascimento'] ?? ''),
        'email'           => trim($_POST['email'] ?? ''),
        'telefone'        => preg_replace('/\D/', '', $_POST['telefone'] ?? ''),
        'cep'             => preg_replace('/\D/', '', $_POST['cep'] ?? ''),
        'cidade'          => trim($_POST['cidade'] ?? ''),
        'estado'          => strtoupper(trim($_POST['estado'] ?? '')),
    ];

    $d = DateTime::createFromFormat('Y-m-d', $dados['data_nascimento']);
    if ($dados['nome'] === '' || mb_strlen($dados['nome']) > 120)  $erros[] = 'Nome é obrigatório (até 120 letras).';
    if (!$d || $d->format('Y-m-d') !== $dados['data_nascimento'])  $erros[] = 'Data de nascimento inválida.';
    if ($dados['email'] !== '' && !filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) $erros[] = 'E-mail inválido.';
    if (strlen($dados['telefone']) > 15)                           $erros[] = 'Telefone muito longo.';
    if (strlen($dados['cep']) !== 8)                               $erros[] = 'CEP deve ter 8 números.';
    if ($dados['cidade'] === '' || mb_strlen($dados['cidade']) > 35) $erros[] = 'Cidade é obrigatória (até 35 letras).';
    if (!preg_match('/^[A-Z]{2}$/', $dados['estado']))             $erros[] = 'Estado deve ter 2 letras (ex.: SP).';

    if (!$erros) {
        $v = array_values($dados);   // nome, nascimento, email, telefone, cep, cidade, estado
        if ($cliente) {              // UPDATE
            $pdo->prepare('UPDATE cliente SET nome=?, data_nascimento=?, email=?, telefone=?, cep=?, cidade=?, estado=? WHERE id_cliente=?')
                ->execute([...$v, $id]);
            flash('Cliente atualizado.');
        } else {                     // INSERT
            $pdo->prepare('INSERT INTO cliente (nome, data_nascimento, email, telefone, cep, cidade, estado) VALUES (?,?,?,?,?,?,?)')
                ->execute($v);
            flash('Cliente cadastrado.');
        }
        redirecionar('admin/clientes.php');
    }
}

$titulo = $cliente ? 'Editar cliente' : 'Novo cliente';
$pagina = 'clientes';
require __DIR__ . '/topo.php';
?>
<h2 class="titulo-pagina"><?= e($titulo) ?></h2>
<?php foreach ($erros as $erro): ?><div class="flash erro"><?= e($erro) ?></div><?php endforeach; ?>

<form class="card form-card" method="post">
    <?= campoCsrf() ?>
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="form-grid">
        <div class="full"><label>Nome *</label><input name="nome" value="<?= e($dados['nome']) ?>" required maxlength="120"></div>
        <div><label>Data de nascimento *</label><input type="date" name="data_nascimento" value="<?= e($dados['data_nascimento']) ?>" required></div>
        <div><label>Telefone</label><input name="telefone" value="<?= e($dados['telefone']) ?>" maxlength="15"></div>
        <div class="full"><label>E-mail</label><input type="email" name="email" value="<?= e($dados['email']) ?>" maxlength="255"></div>
        <div><label>CEP * (8 números)</label><input name="cep" value="<?= e($dados['cep']) ?>" required maxlength="9"></div>
        <div><label>Estado * (UF)</label><input name="estado" value="<?= e($dados['estado']) ?>" required maxlength="2" style="text-transform:uppercase"></div>
        <div class="full"><label>Cidade *</label><input name="cidade" value="<?= e($dados['cidade']) ?>" required maxlength="35"></div>
    </div>
    <div class="row" style="margin-top:18px">
        <button class="btn"><?= $cliente ? 'Salvar alterações' : 'Cadastrar' ?></button>
        <a class="btn fantasma" href="<?= url('admin/clientes.php') ?>">Cancelar</a>
    </div>
</form>
<?php require __DIR__ . '/rodape.php'; ?>
