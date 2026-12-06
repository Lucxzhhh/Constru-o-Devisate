const buttonBuy = document.getElementById('buy');
const cartBuy = document.getElementById('cart');
const closeButtonBuy = document.getElementById('close');
const buttonAddCart = document.querySelectorAll('.addCart');
const AddItems = document.getElementById('items');
const ValueTotalPrice = document.getElementById('total');


let totalValue = 0;


buttonBuy.addEventListener('click', () => {
    cartBuy.classList.remove('hiddenButtonBuy');
});

closeButtonBuy.addEventListener('click', () => {
    cartBuy.classList.add('hiddenButtonBuy');
});

buttonAddCart.forEach(addCartbutton => {
    addCartbutton.addEventListener("click", adicionarProduto);
});


function adicionarProduto(event) {
    const card = event.target.closest('.card');
    card.classList.remove('hidden');

    const nome = card.querySelector('h2').textContent;
    const preco = card.querySelector('p').textContent;
    const Image = card.querySelector('img').src;
    const buttonRemoveProduct = document.createElement('button');
    buttonRemoveProduct.textContent = 'Remover';

    const novoCard = document.createElement('div');
    novoCard.classList.add('card');

    const titulo = document.createElement('h2');
    titulo.textContent = nome;

    const valor = document.createElement('p');
    valor.textContent = preco;

    const foto = document.createElement('img')
    foto.src = Image;

    let Value = parseFloat(preco.replace('R$', '').trim().replace(',','.'));
    totalValue += Value;
    ValueTotalPrice.textContent = `Total: R$ ${totalValue.toFixed(2)}`;
    
    novoCard.appendChild(titulo);
    novoCard.appendChild(valor);
    novoCard.appendChild(foto);
    novoCard.appendChild(buttonRemoveProduct);

    AddItems.appendChild(novoCard);

   buttonRemoveProduct.addEventListener('click', () =>{
    novoCard.remove();
    totalValue -=Value;
    ValueTotalPrice.textContent = `Total: R${totalValue.toFixed(2)}`;
   });
}


