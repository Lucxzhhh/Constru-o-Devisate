<?php
require __DIR__ . '/funcoes.php';
$titulo = 'Contato';
$pagina = 'contato';

// OBS: o banco não tem tabela de mensagens, então o formulário só valida e confirma.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verificarCsrf();
    if (trim($_POST['nome'] ?? '') !== '' && filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL) && trim($_POST['mensagem'] ?? '') !== '') {
        flash('Mensagem recebida! Nossa equipe responde em breve.');
    } else {
        flash('Preencha nome, e-mail válido e mensagem.', 'erro');
    }
    redirecionar('contato.php');
}

$info = [
    ['Endereço', 'Av. Industrial, 1.000 — Galpão 7, Guarulhos — SP'],
    ['Telefone', '(11) 3344-5566 (Comercial)<br>(11) 98001-2345 (WhatsApp)'],
    ['E-mail', 'vendas@devisateconstrucoes.com.br<br>suporte@devisateconstrucoes.com.br'],
    ['Horário de Atendimento', 'Seg–Sex: 08h às 18h<br>Sáb: 08h às 12h'],
];
$faq = [
    ['Qual o prazo de entrega?', 'São Paulo (capital): 1–2 dias úteis. Demais estados: 3–7 dias úteis.'],
    ['Vocês fazem orçamento para construtoras?', 'Sim! Temos equipe comercial dedicada ao atendimento B2B.'],
    ['Como funciona a garantia dos produtos?', 'Todos os produtos têm garantia do fabricante, contada da nota fiscal.'],
    ['É possível retirar na loja?', 'Sim, em até 2 horas após a confirmação do pagamento.'],
];
require __DIR__ . '/topo.php';
?>
<div class="w sec" style="padding-top:34px">
    <p class="ac pequeno">Atendimento</p>
    <h1 style="font-size:clamp(30px,5vw,44px)">Fale com a <span class="ac">Devisate Construções.</span></h1>

    <div class="g split" style="grid-template-columns:2fr 1fr;gap:30px;margin-top:24px">
        <form method="post">
            <?= campoCsrf() ?>
            <div class="form-grid">
                <div><label>Nome completo *</label><input name="nome" required></div>
                <div><label>E-mail *</label><input type="email" name="email" required></div>
                <div><label>Telefone</label><input name="telefone"></div>
                <div><label>Assunto</label>
                    <select name="assunto"><option>Orçamento</option><option>Dúvida</option><option>Suporte</option></select>
                </div>
            </div>
            <label>Mensagem *</label>
            <textarea name="mensagem" rows="6" required></textarea>
            <button class="btn" style="margin-top:14px">Enviar mensagem</button>
        </form>
        <div class="g">
            <?php foreach ($info as [$t, $d]): ?>
                <div class="card"><h3><?= e($t) ?></h3><p class="mut pequeno"><?= $d ?></p></div>
            <?php endforeach; ?>
        </div>
    </div>

    <h2 style="margin:50px 0 16px;font-size:22px">Perguntas frequentes</h2>
    <div class="g g2">
        <?php foreach ($faq as [$q, $r]): ?>
            <div class="card"><h3 class="ac pergunta"><?= e($q) ?></h3><p class="mut pequeno"><?= e($r) ?></p></div>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/rodape.php'; ?>
