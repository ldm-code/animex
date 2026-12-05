async function validarAuth() {

    try {

        const resposta = await fetch(`model/auth.php`);

        if (!resposta.ok) {
            throw new Error('Erro ao validar autenticação.');
        }

        const dados = await resposta.json();

        if (dados.redirect) {
            window.location.href = `http://localhost/anime-api/${dados.redirect}`;

        }

    } catch (erro) {

        console.error(erro);

    }

}
validarAuth();