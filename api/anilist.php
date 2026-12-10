
<?php

function ObterCatalogoAniList($nome, $tipo, $campoQuantidade) {
    $tempoCache = 300; // 5 minutos

    $cacheDir = __DIR__ . '/cache_anilist';

    // Cria a pasta caso ainda não exista
    if (!is_dir($cacheDir)) {
        mkdir($cacheDir, 0755, true);
    }

    // Gera uma identificação única para cada pesquisa
    $chaveCache = md5($tipo . '_' . strtolower(trim($nome)));

    $arquivoCache = $cacheDir . '/' . $chaveCache . '.json';

    // Verifica se existe um cache válido
    if (file_exists($arquivoCache)) {

        $idadeCache = time() - filemtime($arquivoCache);

        if ($idadeCache < $tempoCache) {

            $conteudoCache = file_get_contents($arquivoCache);

            $dadosCache = json_decode($conteudoCache, true);

            if (is_array($dadosCache) && isset($dadosCache['data'])) {
                return $dadosCache;
            }
        }
    }

    $url = 'https://graphql.anilist.co';
    $paginas = trim($nome) !== '' ? 1 : 4;

    // Filtro adicional somente para animes
    $formato = $tipo === 'ANIME' ? ', format: TV' : '';

    // Consulta GraphQL
    $query = "
        query (\$nome: String, \$pagina: Int) {
            Page(page: \$pagina, perPage: 50) {
                pageInfo {
                    currentPage
                    lastPage
                    hasNextPage
                }
                media(
                    search: \$nome,
                    sort: POPULARITY_DESC,
                    type: {$tipo}{$formato}
                ) {
                    id
                    title {
                        romaji
                        english
                    }
                    coverImage {
                        large
                    }
                    description
                    {$campoQuantidade}
                    averageScore
                    status
                    relations {
                        edges {
                            relationType
                        }
                    }
                }
            }
        }
    ";

    // Acumula os resultados de todas as páginas
    $resultado = [];

    for ($pagina = 1; $pagina <= $paginas; $pagina++) {
       
      
            // Parâmetros da consulta
            $variaveis = [
                'nome' => trim($nome) !== '' ? trim($nome) : null,
                'pagina' => $pagina
                ];
                

        // Monta o corpo da requisição
        $corpo = json_encode([
            'query' => $query,
            'variables' => $variaveis
        ]);

        if ($corpo === false) {
            return [
                'erro' => 'Erro ao montar a consulta.',
                'status' => 500
            ];
        }

        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_2TLS,
            CURLOPT_TCP_KEEPALIVE => 1,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $corpo,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Accept: application/json'
            ],
            CURLOPT_TIMEOUT => 20,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_ENCODING => ''
        ]);

        $resposta = curl_exec($curl);

        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($resposta === false) {

            curl_close($curl);

            return [
                'erro' => 'Falha ao conectar com a AniList.',
                'status' => 502
            ];
        }

        curl_close($curl);

        if ($status !== 200) {

            return [
                'erro' => 'Problemas ao consultar a AniList.',
                'status' => $status
            ];
        }

        $dados = json_decode($resposta, true);

        if (!is_array($dados) || isset($dados['errors'])) {

            return [
                'erro' => 'Erro na consulta GraphQL.',
                'status' => 502
            ];
        }

        // Recupera os resultados da página atual
        $animes = $dados['data']['Page']['media'] ?? [];
        
        // Percorre os registros recebidos
        foreach ($animes as $anime) {

                // Verifica se é uma continuação
            $continuacao = false;

            foreach ($anime['relations']['edges'] ?? [] as $relacao) {

                if ($relacao['relationType'] === 'PARENT') {

                    $continuacao = true;
                    break;
                }
            }

            // Ignora continuações
            if ($continuacao) {
                continue;
            }

            // Organiza os dados
            $resultado[] = [
                'mal_id' => $anime['id'],

                'title' => $anime['title']['english']
                    ?? $anime['title']['romaji'],

                'score' => isset($anime['averageScore'])
                    ? $anime['averageScore'] / 10
                    : null,

                'episodes' => $anime[$campoQuantidade],

                'status' => $anime['status'],

                'images' => [
                    'webp' => [
                        'image_url' => $anime['coverImage']['large']
                    ]
                ],

                'synopsis' => $anime['description']
            ];
        }
    }

    // Retorna depois de consultar todas as páginas
    $retorno= [
        'data' => $resultado
    ];

    file_put_contents(
        $arquivoCache,
        json_encode($retorno, JSON_UNESCAPED_UNICODE),
        LOCK_EX
    );

    return $retorno;
}


// Consulta de animes
function ObterDados($nome = '') {

    return ObterCatalogoAniList(
        $nome,
        'ANIME',
        'episodes'
    );
}


// Consulta de mangás
function ObterDadosManga($nome = '') {

    return ObterCatalogoAniList(
        $nome,
        'MANGA',
        'chapters'
    );
}

