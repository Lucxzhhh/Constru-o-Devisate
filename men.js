
const buttonBuy = document.getElementById('buy');
const cartBuy = document.getElementById('cart');
const closeButtonBuy = document.getElementById('close');
const buttonAddCart = document.querySelectorAll('.addCart');
const AddItems = document.getElementById('items');
const ValueTotalPrice = document.getElementById('total');

let totalValue = 0;
let productCart = [];
let totalaccountantProduct = 0;

buttonBuy.addEventListener('click', () => {
    cartBuy.classList.remove('hiddenButtonBuy');
});

closeButtonBuy.addEventListener('click', () => {
    cartBuy.classList.add('hiddenButtonBuy');
});

buttonAddCart.forEach(addCartbutton => {
    addCartbutton.addEventListener('click', adicionarProduto);
});


function adicionarProduto(event) {
    const card = event.target.closest('.card');
    const idproduct = card.dataset.id;
    console.log("ID ENVIADO: ",idproduct);

    fetch('buscar.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'id=' + encodeURIComponent(idproduct)
    })
    .then(response => response.json())
    .then(dados => {
        console.log(dados)
        if( dados.erro){
            console.log("Deu B.O: ",dados.erro);
            return
        }
    
        console.log(dados.nome)
    produto = dados;

    let nome = dados.nome;
    let preco = dados.valor;
    let marca = dados.marca;
    let descricao = dados.descricao;
    let classe = dados.classe;
    

    let Value = parseFloat(preco);
   
        const productexisting = productCart.find(
        product => product.id === idproduct
    );

    if (productexisting){
        productexisting.quantidade++;

        productexisting.quantidadeElement.textContent =
        productexisting.quantidade;

    }else{
        
        const novoCard = document.createElement('div');
        novoCard.classList.add('card');

        const buttonRemoveProduct = document.createElement('button');
        buttonRemoveProduct.textContent = 'Remover';

        const titulo = document.createElement('h2');
        titulo.textContent = nome;

        const valor = document.createElement('p');
        valor.textContent = `R$ ${preco}`;

        const marcaElement = document.createElement('h3');
        marcaElement.textContent = marca;

        const numberquantidade = document.createElement('span');
        numberquantidade.textContent = 1;

        const textquantidade = document.createElement('p');
        textquantidade.textContent = 'Quantidade: ';
        textquantidade.appendChild(numberquantidade);

        const foto = document.createElement('img');
        foto.src = dados.imagem;
        
        novoCard.appendChild(titulo);
        novoCard.appendChild(valor);
        novoCard.appendChild(foto);
        novoCard.appendChild(buttonRemoveProduct);
        novoCard.appendChild(textquantidade);
        novoCard.appendChild(marcaElement);

        AddItems.appendChild(novoCard);

        productCart.push({
            id: idproduct,
            quantidade: 1,
            quantidadeElement: numberquantidade,
            card: novoCard,
            valor: Value
        });
        

        buttonRemoveProduct.addEventListener('click', () => {

            const product = productCart.find(
                item => item.id === idproduct
            );

            if(!product) return;

            product.quantidade--;
            totalaccountantProduct--;
            totalValue -= product.valor;

            if (product.quantidade === 0){
                product.card.remove();

                productCart = productCart.filter(
                    item => item.id !== idproduct
                );
            }else{
                product.quantidadeElement.textContent = product.quantidade;
            }

            atualizaCart();
        });
    }
    totalaccountantProduct++;
    totalValue += Value;

    atualizaCart();

})
    .catch(erro => {
        console.log("Ocorreu um erro: ",erro)
});
}

function atualizaCart () {
    document.getElementById('contador').textContent = totalaccountantProduct;

    ValueTotalPrice.textContent = `Total: R$ ${totalValue.toFixed(2)}`;
}
