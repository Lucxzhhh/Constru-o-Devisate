// ==========================================================
// carrinho.js — carrinho de COMPRAS (fica no navegador, localStorage)
// O aluguel não usa carrinho: tem formulário próprio em alugar.php.
// O servidor NÃO confia nos preços daqui: em finalizar.php ele
// busca preço e estoque no banco de novo.
// ==========================================================

const CHAVE_CARRINHO = "devisate_carrinho";

const Carrinho = {
  lista() {
    try { return JSON.parse(localStorage.getItem(CHAVE_CARRINHO)) || []; }
    catch { return []; }
  },
  salvar(lista) {
    try { localStorage.setItem(CHAVE_CARRINHO, JSON.stringify(lista)); } catch {}
  },
  adicionar(item, qtd) {
    const lista = this.lista();
    const existente = lista.find((i) => i.id === item.id);
    if (existente) {
      existente.qtd = Math.min(existente.qtd + qtd, item.max);
    } else {
      lista.push({ ...item, qtd: Math.min(qtd, item.max) });
    }
    this.salvar(lista);
  },
  mudarQtd(id, delta) {
    const lista = this.lista();
    const item = lista.find((i) => i.id === id);
    if (item) item.qtd = Math.max(1, Math.min(item.qtd + delta, item.max));
    this.salvar(lista);
  },
  remover(id) { this.salvar(this.lista().filter((i) => i.id !== id)); },
  limpar() { this.salvar([]); },
  contar() { return this.lista().reduce((s, i) => s + i.qtd, 0); },
  total() { return this.lista().reduce((s, i) => s + i.preco * i.qtd, 0); },
};

const moeda = (v) => v.toLocaleString("pt-BR", { style: "currency", currency: "BRL" });
const escapar = (t) => String(t).replace(/[&<>"']/g, (c) => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));

function atualizarContador() {
  document.querySelectorAll(".cart-count").forEach((el) => (el.textContent = Carrinho.contar()));
}

function avisar(texto) {
  const t = document.createElement("div");
  t.className = "toast";
  t.textContent = texto;
  document.body.appendChild(t);
  setTimeout(() => t.remove(), 1800);
}

// ---------- Botões "Adicionar ao carrinho" (data-add) ----------
document.addEventListener("click", (evento) => {
  const botao = evento.target.closest("[data-add]");
  if (!botao) return;

  const campoQtd = document.getElementById("qtd");
  const qtd = campoQtd ? Math.max(1, parseInt(campoQtd.value) || 1) : 1;

  Carrinho.adicionar(
    {
      id: Number(botao.dataset.id),
      nome: botao.dataset.nome,
      preco: Number(botao.dataset.preco),
      imagem: botao.dataset.imagem || "",
      max: Number(botao.dataset.max),
    },
    qtd
  );
  atualizarContador();
  avisar("Adicionado ao carrinho!");
});

// ---------- Página do carrinho ----------
function renderizarCarrinho() {
  const area = document.getElementById("carrinho-lista");
  if (!area) return;

  const lista = Carrinho.lista();
  const form = document.getElementById("form-checkout");

  if (lista.length === 0) {
    area.innerHTML = `
      <div style="text-align:center;padding:30px 0">
        <p style="font-size:34px">🛒</p>
        <h3>Seu carrinho está vazio</h3>
        <p class="mut" style="margin:6px 0 16px">Adicione produtos do catálogo para continuar.</p>
        <a class="btn" href="catalogo.php">Ver catálogo</a>
      </div>`;
    if (form) form.style.display = "none";
    return;
  }

  if (form) form.style.display = "";
  area.innerHTML =
    lista.map((i) => `
      <div class="item-carrinho">
        <div class="ph ${i.imagem ? "com-foto" : ""}">${i.imagem ? `<img src="${escapar(i.imagem)}" alt="">` : ""}</div>
        <div>
          <h3>${escapar(i.nome)}</h3>
          <p class="mut pequeno">${moeda(i.preco)} cada</p>
          <div class="qty" style="margin-top:6px">
            <button type="button" data-menos="${i.id}">−</button>
            <span>${i.qtd}</span>
            <button type="button" data-mais="${i.id}">+</button>
          </div>
        </div>
        <div style="text-align:right">
          <b>${moeda(i.preco * i.qtd)}</b><br>
          <a class="remover" data-remover="${i.id}">remover</a>
        </div>
      </div>`).join("");

  document.getElementById("total-carrinho").textContent = moeda(Carrinho.total());
}

document.addEventListener("click", (evento) => {
  const alvo = evento.target;
  if (alvo.dataset.mais) Carrinho.mudarQtd(Number(alvo.dataset.mais), 1);
  else if (alvo.dataset.menos) Carrinho.mudarQtd(Number(alvo.dataset.menos), -1);
  else if (alvo.dataset.remover) Carrinho.remover(Number(alvo.dataset.remover));
  else return;
  renderizarCarrinho();
  atualizarContador();
});

// Antes de enviar o pedido, coloca no formulário só "id" e "qtd" de cada item
const formCheckout = document.getElementById("form-checkout");
if (formCheckout) {
  formCheckout.addEventListener("submit", (evento) => {
    const itens = Carrinho.lista().map((i) => ({ id: i.id, qtd: i.qtd }));
    if (itens.length === 0) {
      evento.preventDefault();
      return;
    }
    document.getElementById("campo-itens").value = JSON.stringify(itens);
  });
}

// Depois de um pedido concluído, esvazia o carrinho
if (document.body.dataset.limparCarrinho) Carrinho.limpar();

renderizarCarrinho();
atualizarContador();
