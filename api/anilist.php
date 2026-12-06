
<?php

function ObterDados($nome = '') {

    $url = 'https://graphql.anilist.co';

    // Consulta GraphQL
    $query = '
        query ($nome: String, $pagina: Int) {
            Page(page: $pagina, perPage: 50) {
                media(search: $nome, sort: POPULARITY_DESC, type: ANIME,  format: TV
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
                    episodes
                    averageScore
                    status
                    relations {
                    edges {
                        relationType
                        node {
                            id
                            type
                        }

                    }
                }
                }
            }
        }
    ';

    // Parâmetros da consulta
    $variaveis = [
        'nome' => trim($nome) !== '' ? trim($nome) : null,
        'pagina' => 1
    ];

    // Monta o corpo da requisição
    $corpo = json_encode([
        'query' => $query,
        'variables' => $variaveis
    ]);

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $corpo,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Accept: application/json'
        ],
        CURLOPT_TIMEOUT => 20,
        CURLOPT_CONNECTTIMEOUT => 5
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

    if (isset($dados['errors'])) {
        return [
            'erro' => 'Erro na consulta GraphQL.',
            'status' => 502
        ];
    }

    // Organiza os resultados para o frontend
    $animes = $dados['data']['Page']['media'] ?? [];

    $resultado = [];

    foreach ($animes as $anime) {

        $continuacao=false;
        foreach ($anime['relations']['edges'] ?? [] as $relacao){
                    if ($relacao['relationType'] === 'PARENT') {
                        $continuacao = true;
                        break;
                    }
        }
        if ($continuacao){
                continue;
        }

        $resultado[] = [
            'mal_id' => $anime['id'],
            'title' => $anime['title']['english']
                ?? $anime['title']['romaji'],
            'score' => isset($anime['averageScore'])
                ? $anime['averageScore'] / 10
                : null,
            'episodes' => $anime['episodes'],
            'status' => $anime['status'],
            'images' => [
                'webp' => [
                    'image_url' => $anime['coverImage']['large']
                ]
            ],
            'synopsis' => $anime['description']
        ];
    }

    return [
        'data' => $resultado
    ];
}
function ObterDadosManga($nome = '') {

    $url = 'https://graphql.anilist.co';

    // Consulta GraphQL
    $query = '
        query ($nome: String, $pagina: Int) {
            Page(page: $pagina, perPage: 50) {
                media(search: $nome, sort: POPULARITY_DESC, type: MANGA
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
                    chapters
                    averageScore
                    status
                    relations {
                    edges {
                        relationType
                        node {
                            id
                            type
                        }

                    }
                }
                }
            }
        }
    ';

    // Parâmetros da consulta
    $variaveis = [
        'nome' => trim($nome) !== '' ? trim($nome) : null,
        'pagina' => 1
    ];

    // Monta o corpo da requisição
    $corpo = json_encode([
        'query' => $query,
        'variables' => $variaveis
    ]);

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => $url,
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

    if (isset($dados['errors'])) {
        return [
            'erro' => 'Erro na consulta GraphQL.',
            'status' => 502
        ];
    }

    // Organiza os resultados para o frontend
    $animes = $dados['data']['Page']['media'] ?? [];

    $resultado = [];

    foreach ($animes as $anime) {

        $continuacao=false;
        foreach ($anime['relations']['edges'] ?? [] as $relacao){
                    if ($relacao['relationType'] === 'PARENT') {
                        $continuacao = true;
                        break;
                    }
        }
        if ($continuacao){
                continue;
        }

        $resultado[] = [
            'mal_id' => $anime['id'],
            'title' => $anime['title']['english']
                ?? $anime['title']['romaji'],
            'score' => isset($anime['averageScore'])
                ? $anime['averageScore'] / 10
                : null,
            'episodes' => $anime['chapters'],
            'status' => $anime['status'],
            'images' => [
                'webp' => [
                    'image_url' => $anime['coverImage']['large']
                ]
            ],
            'synopsis' => $anime['description']
        ];
    }

    return [
        'data' => $resultado
    ];
}