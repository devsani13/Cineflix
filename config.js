// Funções para manipular cookies
function setCookie(name, value, days) {
    let expires = "";
    if (days) {
        const date = new Date();
        date.setTime(date.getTime() + (days*24*60*60*1000));
        expires = "; expires=" + date.toUTCString();
    }
    document.cookie = name + "=" + (value || "")  + expires + "; path=/";
}

function getCookie(name) {
    const nameEQ = name + "=";
    const ca = document.cookie.split(';');
    for(let i=0;i < ca.length;i++) {
        let c = ca[i];
        while (c.charAt(0)==' ') c = c.substring(1,c.length);
        if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
    }
    return null;
}

// Configura os botões de gostei/não gostei para filmes e séries
document.querySelectorAll('.rodape').forEach(rodapeDiv => {
    // Seleciona os botões e pega o id do filme ou série
    const likeBtn = rodapeDiv.querySelector('.bgostei');
    const dislikeBtn = rodapeDiv.querySelector('.bngostei');
    const filmeId = likeBtn.getAttribute('data-filme-id');
    const serieId = likeBtn.getAttribute('data-serie-id');

    // Define o estado inicial dos botões com base nos cookies
    let voto;
    if (filmeId) { voto = getCookie('voto_filme_' + filmeId); }
    else if (serieId) { voto = getCookie('voto_serie_' + serieId); }
    likeBtn.clicked = voto === 'like';
    dislikeBtn.clicked = voto === 'dislike';

    // Atualiza visual dos botões conforme o estado
    likeBtn.style.backgroundImage = likeBtn.clicked ? "url('imagens/likem.png')" : "url('imagens/like.png')";
    dislikeBtn.style.backgroundImage = dislikeBtn.clicked ? "url('imagens/dislikem.png')" : "url('imagens/dislike.png')";

    // Evento de clique no botão de gostei
    likeBtn.addEventListener('click', () => {
        if (!likeBtn.clicked) {
            // Marca gostei, desmarca não gostei, salva cookie
            likeBtn.clicked = true;
            dislikeBtn.clicked = false;
            if (filmeId) setCookie('voto_filme_' + filmeId, 'like', 365);
            if (serieId) setCookie('voto_serie_' + serieId, 'like', 365);

            // Atualiza visual
            likeBtn.style.backgroundImage = "url('imagens/likem.png')";
            dislikeBtn.style.backgroundImage = "url('imagens/dislike.png')";

            // Envia voto via AJAX para o PHP
            fetch('index.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: filmeId ? `filme_id=${filmeId}&voto=like` : `serie_id=${serieId}&voto=like`
            })
            .then(response => response.json())
            .then(data => {
                // Atualiza contadores individuais e gerais
                rodapeDiv.querySelector('.gostei-count').textContent = data.gostei;
                rodapeDiv.querySelector('.naogostei-count').textContent = data.naoGostei;
                if (data.totalGosteiFilmes !== undefined) {
                    document.getElementById('contagemGosteiFilmes').textContent = "Total de 'Gostei' em Filmes: " + data.totalGosteiFilmes;
                }
                if (data.totalNaoGosteiFilmes !== undefined) {
                    document.getElementById('contagemNaoGosteiFilmes').textContent = "Total de 'Não Gostei' em Filmes: " + data.totalNaoGosteiFilmes;
                }
                if (data.totalGosteiSeries !== undefined) {
                    document.getElementById('contagemGosteiSeries').textContent = "Total de 'Gostei' em Séries: " + data.totalGosteiSeries;
                }
                if (data.totalNaoGosteiSeries !== undefined) {
                    document.getElementById('contagemNaoGosteiSeries').textContent = "Total de 'Não Gostei' em Séries: " + data.totalNaoGosteiSeries;
                }
            });
        }
    });

    // Evento de clique no botão de não gostei (parecido com o de gostei)
    dislikeBtn.addEventListener('click', () => {
        if (!dislikeBtn.clicked) {
            dislikeBtn.clicked = true;
            likeBtn.clicked = false;
            if (filmeId) setCookie('voto_filme_' + filmeId, 'dislike', 365);
            if (serieId) setCookie('voto_serie_' + serieId, 'dislike', 365);

            dislikeBtn.style.backgroundImage = "url('imagens/dislikem.png')";
            likeBtn.style.backgroundImage = "url('imagens/like.png')";

            fetch('index.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: filmeId ? `filme_id=${filmeId}&voto=dislike` : `serie_id=${serieId}&voto=dislike`
            })
            .then(response => response.json())
            .then(data => {
                rodapeDiv.querySelector('.gostei-count').textContent = data.gostei;
                rodapeDiv.querySelector('.naogostei-count').textContent = data.naoGostei;
                if (data.totalGosteiFilmes !== undefined) {
                    document.getElementById('contagemGosteiFilmes').textContent = "Total de 'Gostei' em Filmes: " + data.totalGosteiFilmes;
                }
                if (data.totalNaoGosteiFilmes !== undefined) {
                    document.getElementById('contagemNaoGosteiFilmes').textContent = "Total de 'Não Gostei' em Filmes: " + data.totalNaoGosteiFilmes;
                }
                if (data.totalGosteiSeries !== undefined) {
                    document.getElementById('contagemGosteiSeries').textContent = "Total de 'Gostei' em Séries: " + data.totalGosteiSeries;
                }
                if (data.totalNaoGosteiSeries !== undefined) {
                    document.getElementById('contagemNaoGosteiSeries').textContent = "Total de 'Não Gostei' em Séries: " + data.totalNaoGosteiSeries;
                }
            });
        }
    });

    // Efeitos de hover nos botões
    likeBtn.addEventListener('mouseenter', () => {
        likeBtn.style.backgroundImage = likeBtn.clicked ? "url('imagens/like.png')" : "url('imagens/likem.png')";
    });
    likeBtn.addEventListener('mouseleave', () => {
        likeBtn.style.backgroundImage = likeBtn.clicked ? "url('imagens/likem.png')" : "url('imagens/like.png')";
    });
    dislikeBtn.addEventListener('mouseenter', () => {
        dislikeBtn.style.backgroundImage = dislikeBtn.clicked ? "url('imagens/dislike.png')" : "url('imagens/dislikem.png')";
    });
    dislikeBtn.addEventListener('mouseleave', () => {
        dislikeBtn.style.backgroundImage = dislikeBtn.clicked ? "url('imagens/dislikem.png')" : "url('imagens/dislike.png')";
    });
});

// Controla qual aba está ativa (filmes ou séries)
let sectionAtual = 'filmes';

// Alterna entre aba de filmes e séries
document.getElementById('menufilmes').addEventListener('click', function() {
    sectionAtual = 'filmes';
    document.getElementById('filmes').style.display = 'flex';
    document.getElementById('series').style.display = 'none';
    document.getElementById('contadoresFilmes').style.display = 'flex';
    document.getElementById('contadoresSeries').style.display = 'none';
});
document.getElementById('menuseries').addEventListener('click', function() {
    sectionAtual = 'series';
    document.getElementById('filmes').style.display = 'none';
    document.getElementById('series').style.display = 'flex';
    document.getElementById('contadoresFilmes').style.display = 'none';
    document.getElementById('contadoresSeries').style.display = 'flex';
});

// Botão de adicionar e pop-up
const btnAdicionar = document.getElementById('btnAdicionar');
const popupAdicionar = document.getElementById('popupAdicionar');
const fecharPopup = document.getElementById('fecharPopup');
const tituloPopup = document.getElementById('tituloPopup');
const formAdicionar = document.getElementById('formAdicionar');

// Abre o pop-up ao clicar no botão de adicionar
btnAdicionar.addEventListener('click', () => {
    popupAdicionar.style.display = 'flex';
    tituloPopup.textContent = sectionAtual === 'filmes' ? 'Adicionar Filme' : 'Adicionar Série';
});

// Fecha o pop-up ao clicar no X
fecharPopup.addEventListener('click', () => {
    popupAdicionar.style.display = 'none';
});

// Fecha o pop-up ao clicar fora do conteúdo
popupAdicionar.addEventListener('click', (e) => {
    if (e.target === popupAdicionar) {
        popupAdicionar.style.display = 'none';
    }
});

// Envia o formulário de adição via AJAX e recarrega a página ao adicionar
formAdicionar.addEventListener('submit', function(e) {
    e.preventDefault();
    const dados = new FormData(formAdicionar);
    dados.append('tipo', sectionAtual);

    fetch('index.php', {
        method: 'POST',
        body: dados
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        popupAdicionar.style.display = 'none';
        formAdicionar.reset();
        location.reload(); // Recarrega a página para mostrar o novo item
    });
});