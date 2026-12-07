<?php
// O que só as máquinas leem (versão 14, 7/12/2026): confere que os termos de pesquisa estão na cabeça da página e no llms.txt, que
// dizem a verdade, e que NÃO estão no que se vê.
//
// Diogo, 7/12/2026: «Queres alterar o site? Depois de meses atrás da versão final? Não vai acontecer. Deixa em off ou escondido os
// termos que precisam ser inseridos para serem encontrados pelo llm. Inclui casa para 8-10 pessoas. […] Preciso que a casa entre em
// pesquisas ou por localização, ou seja quando alguém está a passar na zona ou quando procura para ir a Évora.»
//
// Uso:  php demo/ferramentas/site/conferir-maquinas.php <endereço do servidor de ensaio>     (corre no testar-site.sh)
// Falha (sai com 1) se:
// · faltar na cabeça da página, numa das duas línguas, a casa ligada a Évora e a Montemor-o-Novo (distrito na morada, onde a casa
//   está, distâncias, lugares, pesquisas a que responde, localização da página);
// · a lotação deixar de ser a de inc/factos.php, ou «8 a 10 pessoas» aparecer sem «camas para 8» ao lado (ninguém pode chegar a
//   contar com dez camas), ou alguma frase prometer 9 ou 10 pessoas;
// · as perguntas dadas aos motores de busca (FAQPage) não forem exatamente as que se leem em «Antes de chegar»;
// · um dos termos novos aparecer no corpo da página (o que se vê não muda), ou houver texto escondido dentro da página.
declare(strict_types=1);

$base = rtrim($argv[1] ?? '', '/');
if ($base === '') { fwrite(STDERR, "uso: php conferir-maquinas.php <endereço>\n"); exit(2); }
$raiz = dirname(__DIR__, 3);
$F = require $raiz . '/site/inc/factos.php';
$cap = (int)$F['capacidade'];
$falhas = [];
$falha = function (string $t) use (&$falhas) { $falhas[] = $t; };

function buscar(string $url): string
{
    // como o endereço a sério (fora do ensaio não há «noindex» nem a linha da versão)
    $ctx = stream_context_create(['http' => ['header' => "Host: montecasabranca.pt\r\n", 'timeout' => 20]]);
    $r = @file_get_contents($url, false, $ctx);
    return is_string($r) ? $r : '';
}
/** Todas as frases (textos) de um bloco de dados, por mais fundo que estejam. */
function frases(mixed $d, array &$saida): void
{
    if (is_string($d)) { $saida[] = $d; return; }
    if (is_array($d)) foreach ($d as $v) frases($v, $saida);
}

$linguas = [
    'pt' => ['caminho' => '/', 'nome' => 'português',
        'oito_dez' => '/8 a 10/u', 'camas' => "camas para {$cap}", 'promessa' => '/\b(?:9|nove|10|dez) (?:pessoas|hóspedes|camas)/iu', 'aceite' => '/8 a 10 pessoas/u',
        'descricao' => ['distrito de Évora', '25 minutos de Évora', '1 hora de Lisboa', 'Montemor-o-Novo', 'Estrada Nacional 2', 'A6', "camas para {$cap}", '8 a 10 pessoas', 'animais'],
        'palavras' => ['perto de Évora', 'Montemor-o-Novo', 'entre Lisboa e Évora', 'Estrada Nacional 2', 'Alentejo', "camas para {$cap}"],
        'dentro' => ['Montemor-o-Novo', 'Distrito de Évora', 'Alentejo'], 'lugares' => ['Évora', 'Montemor-o-Novo', 'Lisboa', 'Ecopista do Montado'],
        'so_maquinas' => ['/8 a 10/u', '/distrito de Évora/u', '/\bA6\b/u', '/berço/u', '/autoestrada/u'],
        'llms' => ['## Para quem procura', 'Casa perto de Évora', 'Casa para 8 a 10 pessoas no Alentejo', 'Onde ficar em Montemor-o-Novo', 'entre Lisboa e Évora', 'Estrada Nacional 2 (N2)']],
    'en' => ['caminho' => '/en/', 'nome' => 'inglês',
        'oito_dez' => '/8 to 10/u', 'camas' => "beds for {$cap}", 'promessa' => '/\b(?:sleeps|for|up to) (?:9|nine|10|ten)\b|\b(?:9|nine|10|ten) (?:people|guests|beds)/iu', 'aceite' => '/8 to 10 people/u',
        'descricao' => ['Évora district', '25 minutes from Évora', '1 hour from Lisbon', 'Montemor-o-Novo', 'N2', 'A6', "beds for {$cap}", '8 to 10 people', 'holiday home', 'pets'],
        'palavras' => ['near Évora', 'Montemor-o-Novo', 'between Lisbon and Évora', 'N2', 'Alentejo', "beds for {$cap}"],
        'dentro' => ['Montemor-o-Novo', 'Évora district', 'Alentejo'], 'lugares' => ['Évora', 'Montemor-o-Novo', 'Lisbon', 'Ecopista do Montado'],
        'so_maquinas' => ['/8 to 10/u', '/Évora district/u', '/\bA6\b/u', '/\bcot\b/u', '/motorway/u', '/\bvilla\b/u'],
        'llms' => ['### If you are looking for', 'A holiday home near Évora', 'A house for 8 to 10 people in the Alentejo', 'Where to stay in Montemor-o-Novo', 'between Lisbon and Évora', 'N2 road trip']],
];

foreach ($linguas as $L) {
    $q = $L['nome'];
    $html = buscar($base . $L['caminho']);
    if ($html === '' || !str_contains($html, '</head>')) { $falha("$q: a página não respondeu"); continue; }
    [$cabeca, $corpo] = explode('</head>', $html, 2);
    $corpoSemScripts = preg_replace('~<script\b.*?</script>~su', '', $corpo);

    // 1 · os dados estruturados da cabeça
    preg_match_all('~<script type="application/ld\+json">(.*?)</script>~su', $cabeca, $m);
    $casa = $pagina = $faq = null;
    foreach ($m[1] as $bloco) {
        $d = json_decode($bloco, true);
        if (!is_array($d)) { $falha("$q: um bloco de dados estruturados não se lê"); continue; }
        $t = (array)($d['@type'] ?? []);
        if (in_array('VacationRental', $t, true)) $casa = $d;
        elseif (in_array('WebPage', $t, true)) $pagina = $d;
        elseif (in_array('FAQPage', $t, true)) $faq = $d;
    }
    if (!$casa || !$pagina || !$faq) { $falha("$q: faltam dados estruturados (casa, página ou perguntas)"); continue; }

    // a casa: a lotação é a dos factos; a morada diz o distrito; está em Montemor-o-Novo → distrito de Évora → Alentejo
    if (($casa['occupancy']['maxValue'] ?? null) !== $cap) $falha("$q: a lotação nos dados estruturados não é a de inc/factos.php ($cap)");
    if (($casa['address']['addressRegion'] ?? '') !== 'Évora') $falha("$q: a morada dos dados estruturados não diz o distrito (Évora)");
    if (!str_ends_with((string)($casa['@id'] ?? ''), '/#casa') || ($pagina['about']['@id'] ?? '') !== ($casa['@id'] ?? null)) $falha("$q: a página não diz de que casa fala (about → #casa)");
    $cadeia = []; for ($n = $casa['containedInPlace'] ?? null; is_array($n); $n = $n['containedInPlace'] ?? null) $cadeia[] = (string)($n['name'] ?? '');
    if ($cadeia !== $L['dentro']) $falha("$q: onde a casa está devia ser " . implode(' → ', $L['dentro']) . ' (está ' . implode(' → ', $cadeia) . ')');
    foreach ($L['descricao'] as $t) if (!str_contains((string)($casa['description'] ?? ''), $t)) $falha("$q: a descrição da casa para as máquinas não diz «{$t}»");
    $props = array_map(fn($p) => ($p['name'] ?? '') . ' → ' . ($p['value'] ?? ''), $casa['additionalProperty'] ?? []);
    if (count($props) < count($F['distancias']) + 2) $falha("$q: faltam as distâncias e os acessos nos dados estruturados (" . count($props) . ')');
    foreach ($F['distancias'] as $d) if (!array_filter($props, fn($p) => str_ends_with($p, ' → ' . $d['valor']))) $falha("$q: falta a distância «{$d['valor']}» nos dados estruturados");
    if (!is_string($casa['hasMap'] ?? null) || !str_starts_with($casa['hasMap'], 'https://www.google.com/maps/')) $falha("$q: falta o mapa nos dados estruturados");

    // a página: os lugares de que fala e as pesquisas a que responde
    $nomes = array_map(fn($l) => (string)($l['name'] ?? ''), $pagina['mentions'] ?? []);
    foreach ($L['lugares'] as $t) if (!in_array($t, $nomes, true)) $falha("$q: a página não diz às máquinas que fala de «{$t}»");
    foreach ($pagina['mentions'] ?? [] as $l) foreach ((array)($l['sameAs'] ?? []) as $ref) {
        if (!preg_match('~^https://(pt|en)\.wikipedia\.org/wiki/[^\s"<>]+$~', (string)$ref)) $falha("$q: a referência de «{$l['name']}» não é uma página da Wikipédia ($ref)");
    }
    foreach ($L['palavras'] as $t) if (!str_contains((string)($pagina['keywords'] ?? ''), $t)) $falha("$q: as pesquisas a que a casa responde não têm «{$t}»");

    // 2 · «8 a 10 pessoas» é um termo de pesquisa, nunca uma promessa: vai sempre com «camas para 8», e nada promete 9 ou 10
    // (as pesquisas vêm numa só linha, separadas por vírgulas: cada uma conta por si; o resto lê-se frase a frase)
    $pesquisas = explode(', ', (string)($pagina['keywords'] ?? '')); $semPesquisas = $pagina; unset($semPesquisas['keywords']);
    $todas = []; frases($casa, $todas); frases($semPesquisas, $todas); frases($faq, $todas);
    $pedacos = $pesquisas;
    foreach ($todas as $t) foreach (preg_split('~(?<=[.!?])\s+~u', $t) as $frase) $pedacos[] = $frase;
    $comOitoDez = 0;
    {
        foreach ($pedacos as $pedaco) {
            if (preg_match($L['oito_dez'], $pedaco)) {
                $comOitoDez++;
                if (!str_contains($pedaco, $L['camas'])) $falha("$q: «" . mb_substr($pedaco, 0, 90) . "» fala de 8 a 10 pessoas sem dizer «{$L['camas']}»");
            }
            $semAceite = preg_replace($L['aceite'], '', $pedaco);
            if (preg_match($L['promessa'], (string)$semAceite)) $falha("$q: «" . mb_substr($pedaco, 0, 90) . '» promete mais pessoas do que a casa leva');
        }
    }
    if ($comOitoDez < 2) $falha("$q: «8 a 10 pessoas» devia estar na descrição da casa e nas pesquisas (está em $comOitoDez sítio(s))");

    // 3 · as perguntas para os motores de busca são as que se leem na página, nem mais uma
    preg_match_all('~<summary><span>(.*?)</span>~su', $corpo, $v);
    $visiveis = array_map(fn($t) => html_entity_decode(trim($t), ENT_QUOTES | ENT_HTML5), $v[1]);
    $dadas = array_map(fn($p) => (string)($p['name'] ?? ''), $faq['mainEntity'] ?? []);
    if ($dadas !== $visiveis) $falha("$q: as perguntas dadas aos motores de busca (" . count($dadas) . ') não são as que se leem em «Antes de chegar» (' . count($visiveis) . ')');

    // 4 · a localização da página (não se vê)
    foreach (['geo.region' => $F['geo_regiao'], 'geo.placename' => 'Montemor-o-Novo, Évora, Alentejo', 'geo.position' => $F['coordenadas']['lat'] . ';' . $F['coordenadas']['lon'], 'ICBM' => $F['coordenadas']['lat'] . ', ' . $F['coordenadas']['lon']] as $n => $valor) {
        if (!str_contains($cabeca, '<meta name="' . $n . '" content="' . $valor . '">')) $falha("$q: falta na cabeça da página a localização «{$n}» = «{$valor}»");
    }
    if (preg_match('~<meta name="keywords"~i', $cabeca)) $falha("$q: apareceu a etiqueta «keywords» antiga na cabeça (os motores de busca ignoram-na ou desconfiam dela)");

    // 5 · o que se vê não muda: nenhum dos termos novos está no corpo da página, e não há texto escondido dentro dela
    foreach ($L['so_maquinas'] as $re) if (preg_match($re, (string)$corpoSemScripts, $mm)) $falha("$q: «{$mm[0]}» apareceu no corpo da página (estes termos são só para as máquinas; a página que se vê não muda)");
    if (preg_match('~style="[^"]*(?:display:\s*none|visibility:\s*hidden|font-size:\s*0|text-indent:\s*-\d{3,}|left:\s*-\d{3,})[^"]*"[^>]*>\s*[^<\s][^<]{30,}~iu', (string)$corpoSemScripts)) $falha("$q: há texto escondido dentro da página (não se faz: os motores de busca castigam-no)");
}

// 6 · o llms.txt (o ficheiro que só os assistentes leem): as pesquisas a que a casa responde, nas duas línguas, com a mesma regra
$llms = (string)@file_get_contents($raiz . '/site/llms.txt');
foreach ($linguas as $L) {
    foreach ($L['llms'] as $t) if (!str_contains($llms, $t)) $falha("llms.txt ({$L['nome']}): falta «{$t}»");
}
foreach (preg_split('/\R/u', $llms) as $linha) {
    foreach ($linguas as $L) {
        if (preg_match($L['oito_dez'], $linha) && !str_contains($linha, 'camas para ' . $cap) && !str_contains($linha, 'beds for ' . $cap)) $falha('llms.txt: «' . mb_substr($linha, 0, 80) . '» fala de 8 a 10 pessoas sem dizer as camas que há');
        if (preg_match($L['promessa'], (string)preg_replace($L['aceite'], '', $linha))) $falha('llms.txt: «' . mb_substr($linha, 0, 80) . '» promete mais pessoas do que a casa leva');
    }
}
if (!preg_match('/até ' . $cap . ' pessoas/u', $llms) || !preg_match('/sleeps ' . $cap . '\b/u', $llms)) $falha("llms.txt: deixou de dizer a lotação ($cap) no resumo");

if ($falhas) { foreach ($falhas as $f) echo "FALHOU: $f\n"; exit(1); }
echo "o que só as máquinas leem OK: a casa ligada a Évora e a Montemor-o-Novo nas duas línguas · lotação {$cap}, «8 a 10» sempre com as camas que há · perguntas iguais às da página · termos novos fora do que se vê · llms.txt com as pesquisas\n";
