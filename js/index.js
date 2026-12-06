
const data = {
    labels: [
        'Notebook',
        'Mouse',
        'Teclado',
        'Monitor'
    ],

    datasets: [{
        label: 'Equipamentos',
        data: [10, 20, 15, 5],

        backgroundColor: [
            'rgb(255, 99, 132)',
            'rgb(54, 162, 235)',
            'rgb(255, 205, 86)',
            'rgb(75, 192, 192)'
        ],

        hoverOffset: 4
    }]
};

// Configurações do gráfico
const config = {
    type: 'pie',
    data: data
};

// Seleciona o canvas
const ctx = document.getElementById('myChart');

// Cria o gráfico
new Chart(ctx, config);
