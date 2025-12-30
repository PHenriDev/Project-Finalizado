// ======== SERVIÇOS ========
const servicos = [
    {
        titulo: "Manutenção",
        descricao: "Manutenção preventiva e corretiva de painéis solares e instalações elétricas.",
        imagem: "../img/manutencaosolar.jpg"
    },
    {
        titulo: "Instalação de Painel Solar",
        descricao: "Instalação completa de painéis solares residenciais e comerciais.",
        imagem: "../img/instalacaosolar.jpg"
    },
    {
        titulo: "Orçamento",
        descricao: "Orçamento personalizado para seu projeto de energia solar.",
        imagem: "../img/orçamento.jpg"
    },
    {
        titulo: "Instalação Elétrica",
        descricao: "Serviços elétricos especializados para garantir eficiência e segurança.",
        imagem: "../img/instalacaoeletrica.jpg"
    }
];

const servicosGrid = document.getElementById('servicosGrid');

servicos.forEach(servico => {
    const card = document.createElement('div');
    card.classList.add('servico-card');
    card.innerHTML = `
        <img src="${servico.imagem}" alt="${servico.titulo}">
        <h3>${servico.titulo}</h3>
        <p>${servico.descricao}</p>
        <a href="${"https://wa.me/5581985106908?text=Olá,%20vim%20pelo%20seu%20site,gostaria de solicitar um orçamento.%20"}" class="btn-solicitar">
        <button style="cursor: pointer;">Solicitar</button></a>
    `;
    servicosGrid.appendChild(card);
});

// ======== AVALIAÇÕES ========
const avaliacoes = [
    {
        nome: "Cidelson Gomes",
        comentario: "Empresa de excelência! Atendimento profissional, toda equipe qualificada…Somos atendidos diretamente pelo dono, o Sr Gilson Sarinho é muito atencioso e profissional.",
        estrelas: 5,
        
    },
    {
        nome: "AZ LICITAÇÕES",
        comentario: "Contretei a Brasluz para colocar placas solares na minha casa. Gostei muito do trabalho, foram bastante atenciosos, rápidos e profissinais. Excelente trabalho.",
        estrelas: 5,
        
    },
    {
    
        nome: "Silvana Vasconcelos",
        comentario: "A Empresa juntamente com sua equipe fizeram um trabalho maravilhoso rápido e muito eficiente, superaram nossas expectativas, estão todos de parabéns.",
        estrelas: 5,
        
    },
     {
    
        nome: "Hugo Guedes",
        comentario: "A Empresa juntamente com sua equipe fizeram um trabalho maravilhoso rápido e muito eficiente, superaram nossas expectativas, estão todos de parabéns.",
        estrelas: 5,
    },
    {
    
        nome: "Samuel Sávio",
        comentario: "Trabalho de qualidade. Muito bom! Estou muito satisfeito! Recomendo.",
        estrelas: 5,
    },
     {
    
        nome: "Lucas Demétrio",
        comentario: "Atendimento e acompanhamento excelentes. Muito atenciosos.",
        estrelas: 5,
    },
];

const avaliacoesGrid = document.getElementById('avaliacoesGrid');

avaliacoes.forEach(avaliacao => {
    const card = document.createElement('div');
    card.classList.add('avaliacao-card');

    // Monta as estrelas
    let starsHtml = '';
    for(let i = 0; i < avaliacao.estrelas; i++) starsHtml += '★';
    for(let i = avaliacao.estrelas; i < 5; i++) starsHtml += '☆';

    card.innerHTML = `
        <h4>${avaliacao.nome}</h4>
        <div class="stars">${starsHtml}</div>
        <p>${avaliacao.comentario}</p>
    `;

    avaliacoesGrid.appendChild(card);
});
