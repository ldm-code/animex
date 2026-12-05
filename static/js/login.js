const formLogin = document.getElementById('formLogin');

async function login(event) {

    event.preventDefault();

    try {

        const formulario = new FormData(formLogin);

        const resposta = await fetch('model/login.php', {
            method: 'POST',
            body: formulario
        });

        if (!resposta.ok) {
            throw new Error('Erro ao realizar login.');
        }

        const texto = await resposta.text();
        const dados = JSON.parse(texto);

        if (dados.redirect) {

            window.location.href = dados.redirect;

        } else {

            alert(dados.mensagem);

        }

    } catch (error) {

        console.error(error);

    }

}

formLogin.addEventListener('submit', login);