
const formPesquisa = document.getElementById('formPesquisa');
const campoPesquisa = document.getElementById('campoPesquisa');

const catalogo = document.getElementById('catalogoAnimes');
const mensagem = document.getElementById('mensagem');

async function obterAnimes(nome = '') {

    const span = document.createElement('span');
    span.classList.add('load');

    mensagem.innerHTML = '';
    mensagem.appendChild(span);

    catalogo.innerHTML = '';

    try {

        const parametros = new URLSearchParams();

        if (nome.trim() !== '') {
            parametros.append('q', nome.trim());
        }

        const resposta = await fetch(
            `model/catalogo_manga.php?${parametros.toString()}`
        );

        if (!resposta.ok) {
            throw new Error('Erro ao consultar o catálogo.');
        }

        const texto = await resposta.text();
        const dados = JSON.parse(texto);
        
        if (dados.erro) {
            throw new Error(dados.erro);
        }
        
        if (!dados.data || dados.data.length === 0) {
            alert('Nenhum anime encontrado.');
            return;
        }


        exibirAnimes(dados.data);

    } catch (erro) {

        console.log(erro.message);

    } finally {
         
        mensagem.innerHTML = '';
    

    }

}

// Monta os cards dos animes
function exibirAnimes(animes) {

    catalogo.innerHTML = '';
    const fragment=document.createDocumentFragment();

    animes.forEach(anime => {

        const card = document.createElement('article');
        card.classList.add('anime-card');

        const capa = anime.images?.webp?.image_url
            || anime.images?.jpg?.image_url
            || '';

        const titulo = anime.title_english || anime.title;
        const tituloSearch=anime.title_synonyms;
        const nota = anime.score ?? 'N/A';

        const episodios = anime.episodes ?? 'Não informado';

        const status = anime.status || 'Não informado';

        const imagem = document.createElement('img');

        imagem.src = capa;
        imagem.alt = `Capa de ${titulo}`;
        imagem.loading = 'lazy';

        imagem.onerror = () => {
            imagem.removeAttribute('src');
            imagem.alt = 'Imagem indisponível';
        };

        const conteudo = document.createElement('div');
        conteudo.classList.add('anime-info');

        const nomeAnime = document.createElement('h3');
        nomeAnime.textContent = titulo;

        const detalhes = document.createElement('div');
        detalhes.classList.add('anime-details');

        detalhes.innerHTML = `
            <span>★ ${nota}</span>
            <span>${episodios} capitulos</span>
        `;

        const situacao = document.createElement('p');
        situacao.classList.add('anime-status');
        situacao.textContent = status;

        conteudo.append(
            nomeAnime,
            detalhes,
            situacao
        );

        card.append(imagem, conteudo);

        fragment.appendChild(card);

        card.addEventListener("click",function(){
                                        
                    const nomeSearch = titulo
                    .toLowerCase()
                    .replace(/!/g, '')
                    .replace(/:/, '-')
                    .replace(/\s*\([^)]*\)/g, '')
                    .replace(/\./g, '')
                    .replace(/season.*/i,'')
                    .replace(/final.*/i,'')
                    .trim()
                    .replace(/\s+/g, '-');
                    const url=`https://mangasbrasuka.org/manga/${nomeSearch}`
                    window.open(url,'_blank','noopener,noreferrer')
          });
    });
    catalogo.appendChild(fragment);


}

// Evento de pesquisa
formPesquisa.addEventListener('submit', function(event) {

    event.preventDefault();

    obterAnimes(campoPesquisa.value);

});


// Carrega os populares ao abrir a página


obterAnimes();
