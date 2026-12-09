</main>
<footer>
    <div class="w">
        <div class="g">
            <div>
                <div class="logo">DEVISATE CONSTRUÇÕES</div>
                <p class="mut texto-rodape">Ferramentas e materiais profissionais para quem constrói com seriedade. Há 28 anos no mercado.</p>
            </div>
            <div>
                <h4>Navegação</h4>
                <a href="<?= url('catalogo.php?tipo=venda') ?>">Comprar</a>
                <a href="<?= url('catalogo.php?tipo=aluguel') ?>">Alugar máquinas</a>
                <a href="<?= url('sobre.php') ?>">Sobre Nós</a>
                <a href="<?= url('blog.php') ?>">Blog</a>
                <a href="<?= url('contato.php') ?>">Contato</a>
            </div>
            <div>
                <h4>Categorias</h4>
                <?php foreach ($pdo->query("SELECT DISTINCT classe FROM equipamento WHERE classe <> '' ORDER BY classe LIMIT 4") as $c): ?>
                    <a href="<?= url('catalogo.php?classe=' . urlencode($c['classe'])) ?>"><?= e($c['classe']) ?></a>
                <?php endforeach; ?>
            </div>
            <div>
                <h4>Acesso</h4>
                <?php if (estaLogado()): ?>
                    <a href="<?= url('admin/index.php') ?>">Painel administrativo</a>
                    <a href="<?= url('logout.php') ?>">Sair</a>
                <?php else: ?>
                    <a href="<?= url('login.php') ?>">Área administrativa</a>
                <?php endif; ?>
            </div>
        </div>
        <p class="mut copyright">© 2026 Devisate Construções. Todos os direitos reservados.</p>
    </div>
</footer>
<script src="<?= url('carrinho.js') ?>"></script>
</body>
</html>
