const formCad=document.getElementById("formCad");
async function cadastro(event){
           event.preventDefault();
           try {
                    const formulario=new FormData(formCad);
                    const resposta=await fetch('model/cadastro.php',{
                              method:'POST',
                              body: formulario
                    });
                    if (!resposta.ok) {
                               throw new Error('Erro ao realizar cadastro.');
                    }

                    const dados = await resposta.json();

                    if (dados.redirect) {
                               window.location.href = dados.redirect;
                    } else {
                                alert(dados.mensagem);
                    }
                                                            
           } catch (error) {
                    console.log(error)
           }
}



formCad.addEventListener('submit', cadastro);