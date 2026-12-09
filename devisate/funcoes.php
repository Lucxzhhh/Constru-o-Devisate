<?php
// ============================================================
// funcoes.php — tudo o que as páginas usam em comum:
//   1) conexão com o banco   2) funções de ajuda   3) peças de HTML
//   4) cliente   5) aluguel
// Todas as páginas começam com:  require __DIR__ . '/funcoes.php';
// ============================================================

// ---------- 1) Conexão com o banco ----------
// Se o seu MySQL for diferente do padrão do XAMPP, mude só estas 5 linhas.
$DB_HOST = '127.0.0.1';
$DB_PORT = '3306';
$DB_NAME = 'equipamentosDB';
$DB_USER = 'root';
$DB_PASS = '26052010';

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;port=$DB_PORT;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Não foi possível conectar ao banco. Confira se o MySQL está ligado e se o banco '
        . 'equipamentosDB foi criado (veja o LEIA-ME.txt).');
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Caminho da pasta do projeto dentro do servidor (ex.: "/devisate" ou "")
$raiz = realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: '';
$base = str_replace('\\', '/', substr(realpath(__DIR__), strlen($raiz)));
define('BASE', rtrim($base, '/'));

// Caso a extensão mbstring esteja desligada no PHP, usamos uma versão simples
if (!function_exists('mb_strlen')) {
    function mb_strlen(string $texto): int
    {
        return (int) preg_match_all('/./us', $texto);
    }
}

// ---------- 2) Funções de ajuda ----------

/** Escapa texto para HTML (proteção contra XSS). */
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

/** Monta uma URL a partir da raiz do projeto. */
function url(string $caminho = ''): string
{
    return BASE . '/' . ltrim($caminho, '/');
}

function redirecionar(string $caminho): void
{
    header('Location: ' . url($caminho));
    exit;
}

function dinheiro($valor): string
{
    return 'R$ ' . number_format((float) $valor, 2, ',', '.');
}

/** Converte "1.234,56" ou "12,5" ou "12.50" em número. */
function decimal($texto): float
{
    $texto = trim((string) $texto);
    if (str_contains($texto, ',')) {
        $texto = str_replace('.', '', $texto);
        $texto = str_replace(',', '.', $texto);
    }
    return (float) $texto;
}

/** Confere se o texto é uma data real no formato AAAA-MM-DD. */
function dataValida(string $texto): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $texto);
    return $d && $d->format('Y-m-d') === $texto;
}

// ---------- Mensagens (flash) ----------
function flash(string $mensagem, string $tipo = 'ok'): void
{
    $_SESSION['flash'] = [$mensagem, $tipo];
}

function mostrarFlash(): void
{
    if (!empty($_SESSION['flash'])) {
        [$mensagem, $tipo] = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="flash ' . e($tipo) . '">' . e($mensagem) . '</div>';
    }
}

// ---------- CSRF (impede envio de formulários por sites de terceiros) ----------
function tokenCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}

function campoCsrf(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(tokenCsrf()) . '">';
}

function verificarCsrf(): void
{
    $enviado = $_POST['_csrf'] ?? '';
    if (!hash_equals(tokenCsrf(), $enviado)) {
        http_response_code(400);
        exit('Requisição inválida (token expirado). Volte e tente novamente.');
    }
}

// ---------- Login do painel administrativo ----------
function estaLogado(): bool
{
    return isset($_SESSION['id_usuario']);
}

function exigirLogin(): void
{
    if (!estaLogado()) {
        redirecionar('login.php');
    }
}

// ---------- Imagens dos equipamentos (pasta /imagens) ----------
/**
 * Salva a imagem enviada em /imagens e devolve o caminho relativo.
 * Devolve null se nenhum arquivo foi enviado ou se deu erro ($erro explica).
 */
function salvarImagem(array $arquivo, ?string &$erro = null): ?string
{
    if (($arquivo['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($arquivo['error'] !== UPLOAD_ERR_OK) {
        $erro = 'Falha no upload da imagem.';
        return null;
    }
    if ($arquivo['size'] > 3 * 1024 * 1024) {
        $erro = 'A imagem deve ter no máximo 3 MB.';
        return null;
    }

    $tipos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
    $mime  = (new finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);
    if (!isset($tipos[$mime])) {
        $erro = 'Formato de imagem inválido (use JPG, PNG, WEBP ou GIF).';
        return null;
    }

    $pasta = __DIR__ . '/imagens';
    if (!is_dir($pasta)) {
        mkdir($pasta, 0755, true);
    }
    $nome = bin2hex(random_bytes(8)) . '.' . $tipos[$mime];   // nome aleatório e seguro

    if (!move_uploaded_file($arquivo['tmp_name'], "$pasta/$nome")) {
        $erro = 'Não foi possível salvar a imagem no servidor.';
        return null;
    }
    return "imagens/$nome";
}

function apagarImagem(?string $caminho): void
{
    if ($caminho && str_starts_with($caminho, 'imagens/')) {
        $arquivo = __DIR__ . '/' . $caminho;
        if (is_file($arquivo)) {
            unlink($arquivo);
        }
    }
}

// ---------- 3) Peças de HTML ----------

/** Imagem do produto (foto cadastrada ou um quadrado cinza "Sem foto"). */
function htmlImagem(array $p, string $extra = ''): string
{
    if (!empty($p['imagem'])) {
        return '<div class="ph com-foto ' . $extra . '"><img src="' . e(url($p['imagem'])) . '" alt="' . e($p['nome']) . '" loading="lazy"></div>';
    }
    return '<div class="ph ' . $extra . '"><span class="sem-foto">Sem foto</span></div>';
}

/** Este equipamento é para alugar (e não para vender)? */
function eAluguel(array $p): bool
{
    return ($p['tipo'] ?? 'venda') === 'aluguel';
}

/** Card de produto usado na home e no catálogo. */
function cardProduto(array $p): string
{
    $id      = (int) $p['id_equipamento'];
    $aluguel = eAluguel($p);
    $semNada = (int) $p['quantidade'] <= 0;

    if ($semNada) {
        $selo = '<span class="tag esgotado">' . ($aluguel ? 'INDISPONÍVEL' : 'ESGOTADO') . '</span>';
    } else {
        $selo = $aluguel ? '<span class="tag">ALUGUEL</span>' : '';
    }
    $preco = $aluguel ? dinheiro($p['valor']) . ' <small>por dia</small>' : dinheiro($p['valor']);
    $botao = $aluguel ? 'Ver e alugar' : 'Ver detalhes';

    return '
    <a href="' . url("produto.php?id=$id") . '" class="card pc">
        <div class="img-wrap">' . htmlImagem($p) . $selo . '</div>
        <div class="b">
            <span class="cat">' . e($p['classe']) . '</span>
            <h3>' . e($p['nome']) . '</h3>
            <p class="mut pequeno">' . e($p['marca']) . '</p>
            <div class="pr">' . $preco . '</div>
            <div class="btn o s btn-bloco">' . $botao . '</div>
        </div>
    </a>';
}

// ---------- 4) Cliente (usado no carrinho e no aluguel) ----------

/**
 * Lê e valida os dados do cliente vindos de um formulário.
 * Os problemas encontrados são acrescentados em $erros.
 */
function lerCliente(array $post, array &$erros): array
{
    $c = [
        'nome'            => trim($post['nome'] ?? ''),
        'data_nascimento' => trim($post['data_nascimento'] ?? ''),
        'email'           => trim($post['email'] ?? ''),
        'telefone'        => preg_replace('/\D/', '', $post['telefone'] ?? ''),
        'cep'             => preg_replace('/\D/', '', $post['cep'] ?? ''),
        'cidade'          => trim($post['cidade'] ?? ''),
        'estado'          => strtoupper(trim($post['estado'] ?? '')),
    ];

    if ($c['nome'] === '' || mb_strlen($c['nome']) > 120)            $erros[] = 'Informe o nome (até 120 letras).';
    if (!dataValida($c['data_nascimento']))                          $erros[] = 'Data de nascimento inválida.';
    if (!filter_var($c['email'], FILTER_VALIDATE_EMAIL))             $erros[] = 'E-mail inválido.';
    if (strlen($c['telefone']) > 15)                                 $erros[] = 'Telefone muito longo.';
    if (strlen($c['cep']) !== 8)                                     $erros[] = 'CEP deve ter 8 números.';
    if ($c['cidade'] === '' || mb_strlen($c['cidade']) > 35)         $erros[] = 'Informe a cidade (até 35 letras).';
    if (!preg_match('/^[A-Z]{2}$/', $c['estado']))                   $erros[] = 'Estado deve ter 2 letras (ex.: SP).';
    return $c;
}

/** Grava o cliente (se o e-mail já existe, só atualiza) e devolve o id dele. */
function salvarCliente(PDO $pdo, array $c): int
{
    $stmt = $pdo->prepare('SELECT id_cliente FROM cliente WHERE email = ? LIMIT 1');
    $stmt->execute([$c['email']]);
    $id = $stmt->fetchColumn();

    if ($id) {
        $pdo->prepare('UPDATE cliente SET nome=?, data_nascimento=?, telefone=?, cep=?, cidade=?, estado=? WHERE id_cliente=?')
            ->execute([$c['nome'], $c['data_nascimento'], $c['telefone'], $c['cep'], $c['cidade'], $c['estado'], $id]);
        return (int) $id;
    }
    $pdo->prepare('INSERT INTO cliente (nome, data_nascimento, email, telefone, cep, cidade, estado) VALUES (?,?,?,?,?,?,?)')
        ->execute([$c['nome'], $c['data_nascimento'], $c['email'], $c['telefone'], $c['cep'], $c['cidade'], $c['estado']]);
    return (int) $pdo->lastInsertId();
}

// ---------- 5) Aluguel ----------

const ALUGUEL_MAX_DIAS = 30;   // limite de dias por aluguel

/** Nomes bonitos para os status do aluguel (a chave é o que fica no banco). */
function statusAluguel(): array
{
    return [
        'reservado' => 'Reservado',
        'em_uso'    => 'Retirado (em uso)',
        'devolvido' => 'Devolvido',
        'cancelado' => 'Cancelado',
    ];
}

/** Quantos dias vale o aluguel (o primeiro e o último dia contam). */
function diasAluguel(string $inicio, string $fim): int
{
    return (new DateTime($inicio))->diff(new DateTime($fim))->days + 1;
}

/**
 * Quantas unidades do equipamento estão livres em TODOS os dias do período.
 * Olha cada dia e subtrai o que já está reservado ou em uso naquele dia.
 */
function unidadesLivres(PDO $pdo, array $equip, string $inicio, string $fim): int
{
    $stmt = $pdo->prepare(
        "SELECT quantidade, data_inicio, data_fim FROM aluguel
          WHERE id_equipamento = ? AND status IN ('reservado','em_uso')
            AND data_inicio <= ? AND data_fim >= ?"
    );
    $stmt->execute([$equip['id_equipamento'], $fim, $inicio]);
    $reservas = $stmt->fetchAll();

    $total = (int) $equip['quantidade'];
    $livres = $total;
    $dia = new DateTime($inicio);
    $ultimo = new DateTime($fim);

    for (; $dia <= $ultimo; $dia->modify('+1 day')) {
        $d = $dia->format('Y-m-d');
        $ocupadas = 0;
        foreach ($reservas as $r) {
            if ($r['data_inicio'] <= $d && $r['data_fim'] >= $d) {
                $ocupadas += (int) $r['quantidade'];
            }
        }
        $livres = min($livres, $total - $ocupadas);
    }
    return max(0, $livres);
}
