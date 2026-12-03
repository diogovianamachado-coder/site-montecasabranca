<?php
// Confere as fotografias do site (site/conteudo.php contra site/fotos/). Uso: php demo/ferramentas/site/conferir-fotos.php
// Falha (sai com 1) se: uma fotografia referida não existe · a mesma fotografia aparece duas vezes no mesmo álbum, na mesma sequência
// ou em dois sítios de destaque da página (fotografias grandes, capítulos, fila do fecho, Montemor, ecopista, Nacional 2), a não
// ser as que o Diogo mandou ficar em dois ($nasDuas, mais abaixo) · uma fotografia não tem descrição (alt) ·
// falta a variante de telemóvel (-m) de uma fotografia referida. (Até à versão 8 todas as fotografias das sequências tinham de ter
// legenda; desde a versão 5 a legenda já não se escreve sobre a fotografia e, na versão 9, com as fotografias escolhidas pelo Diogo,
// deixou de ser obrigatória: sem ela, a fotografia aberta em grande mostra a descrição, como nos álbuns.)
// Avisa (sem falhar) dos ficheiros que ninguém usa.
// Versão 10 (3/12/2026): confere também o inglês (site/conteudo.en.php). Falha se uma fotografia não tem descrição em inglês, se
// falta o nome de um álbum ou o texto de um capítulo, ou se um texto comprido ficou igual ao português (por traduzir); e confere o
// 'frente' dos capítulos (quantas fotografias ficam sempre à frente da faixa; as outras vêm ao acaso em cada visita).
declare(strict_types=1);

$raiz = dirname(__DIR__, 3) . '/site';
require $raiz . '/inc/util.php';
$C = require $raiz . '/conteudo.php';
$erros = [];
$avisos = [];

$referidas = [];
array_walk_recursive($C, function ($v, $k) use (&$referidas) {
    if ($k === 'src' || $k === 'imagem_partilha') $referidas[(string)$v] = true;
});
foreach (array_keys($referidas) as $src) {
    if (!is_file("$raiz/fotos/$src")) $erros[] = "fotografia referida que não existe: fotos/$src";
}

/** Um conjunto de fotografias (álbum, sequência ou fila): sem repetidas, todas com descrição; $legendas = todas com legenda. */
$conferir = function (string $nome, array $fotos, bool $legendas = false) use (&$erros): void {
    $vistas = [];
    foreach ($fotos as $f) {
        if (isset($vistas[$f['src']])) $erros[] = "«{$nome}»: {$f['src']} aparece duas vezes";
        $vistas[$f['src']] = true;
        if (trim((string)($f['alt'] ?? '')) === '') $erros[] = "«{$nome}»: {$f['src']} sem descrição (alt)";
        if ($legendas && trim((string)($f['legenda'] ?? '')) === '') $erros[] = "«{$nome}»: {$f['src']} sem legenda";
    }
    printf("  %-34s %3d\n", $nome, count($fotos));
};
foreach ($C['galeria']['albuns'] as $al) $conferir('álbum ' . $al['nome'], $al['fotos']);
foreach ($C['momentos'] as $m) $conferir('capítulo ' . $m['palavra'], $m['fotos']);
$conferir('fila do fecho', $C['regua']['fotos']);
$conferir('sequência de Montemor-o-Novo', $C['montemor']['fotos']);
$conferir('régua da ecopista', $C['montemor']['ecopista']['fotos'] ?? []);
// As fotografias grandes que abrem os capítulos e Montemor (versão 6): cada uma com descrição.
foreach ($C['momentos'] as $m) if (empty($m['banda']['src']) || trim((string)($m['banda']['alt'] ?? '')) === '') $erros[] = "capítulo {$m['palavra']}: falta a fotografia grande ou a sua descrição";
if (empty($C['montemor']['banda']['src']) || trim((string)($C['montemor']['banda']['alt'] ?? '')) === '') $erros[] = 'Montemor-o-Novo: falta a fotografia grande ou a sua descrição';
// A Nacional 2 tem duas fotografias desde a versão 9 (a vila e Évora, os dois dias do passeio), cada uma com descrição e legenda.
$n2 = array_values($C['n2']['fotos'] ?? []);
if (count($n2) !== 2) $erros[] = 'Nacional 2: esperava duas fotografias (a vila e Évora) e encontrei ' . count($n2);
foreach ($n2 as $f) {
    if (trim((string)($f['alt'] ?? '')) === '') $erros[] = "Nacional 2: {$f['src']} sem descrição (alt)";
    if (trim((string)($f['legenda'] ?? '')) === '') $erros[] = "Nacional 2: {$f['src']} sem legenda";
}
// Os sítios de destaque (fora da galeria): a mesma fotografia não aparece em dois.
// Só fica em dois sítios o que o Diogo mandou, por escrito:
//   · o baloiço do castelo, na faixa de Montemor e na Nacional 2 (2/12/2026: «o baloiço tinha escolhido para ficar também no passeio
//     de 2 dias a Évora e Montemor. Deixa ficar nas 2»).
$nasDuas = ['montemor/castelo-baloico.jpg' => ['Montemor-o-Novo', 'Nacional 2']];
$destaque = [];
$juntar = function (string $onde, array $fotos) use (&$destaque, &$erros, $nasDuas): void {
    foreach ($fotos as $f) {
        $antes = $destaque[$f['src']] ?? null;
        $combinado = $antes !== null && isset($nasDuas[$f['src']]) && [$antes, $onde] === $nasDuas[$f['src']];
        if ($antes !== null && !$combinado) $erros[] = "{$f['src']} aparece em dois sítios de destaque: $antes e $onde";
        $destaque[$f['src']] = $onde;
    }
};
// A fotografia grande sai sozinha da faixa do seu capítulo (inc/util.php, sem_a_grande, versão 7): conta-se como a página fica.
$semGrande = fn(array $fotos, array $g) => array_values(array_filter($fotos, fn($f) => (string)($f['src'] ?? '') !== (string)($g['src'] ?? '')));
foreach ($C['momentos'] as $m) { $juntar('fotografia grande de ' . $m['palavra'], [$m['banda']]); $juntar('capítulo ' . $m['palavra'], $semGrande($m['fotos'], $m['banda'])); }
$juntar('fila do fecho', $C['regua']['fotos']);
$juntar('fotografia grande de Montemor-o-Novo', [$C['montemor']['banda']]);
$juntar('Montemor-o-Novo', $semGrande($C['montemor']['fotos'], $C['montemor']['banda']));
$juntar('ecopista', $C['montemor']['ecopista']['fotos'] ?? []);
$juntar('Nacional 2', $n2);
foreach (array_keys($referidas) as $src) {
    $m = preg_replace('/\.(jpe?g|png|webp)$/i', '-m.$1', $src);
    if (is_file("$raiz/fotos/$src") && !is_file("$raiz/fotos/$m")) $erros[] = "falta a variante de telemóvel: fotos/$m";
}
foreach ($C['inicio']['capas'] as $k => $c) if (!is_file("$raiz/fotos/" . $c['foto']['src'])) $erros[] = "capa $k: falta fotos/{$c['foto']['src']}";

// 'frente' (versão 10; Diogo, 3/12/2026: «Manter sempre as fotos da piscina na frente. As restantes podem ser random e vêm depois»):
// tem de deixar pelo menos duas fotografias atrás, senão não há nada para baralhar.
foreach ($C['momentos'] as $m) {
    if (!isset($m['frente'])) continue;
    $n = count($semGrande($m['fotos'], $m['banda']));
    if (!is_int($m['frente']) || $m['frente'] < 1 || $m['frente'] > $n - 2) $erros[] = "capítulo {$m['palavra']}: 'frente' tem de ser um número entre 1 e " . ($n - 2) . " (a faixa tem $n fotografias)";
    else printf("  %-34s %3d à frente, %d ao acaso\n", 'capítulo ' . $m['palavra'], $m['frente'], $n - $m['frente']);
}
// A fila do fecho também (Diogo, 3/12/2026, à pergunta se a piscina ia à frente também aqui: «Sim também»).
if (isset($C['regua']['frente'])) {
    $n = count($C['regua']['fotos']); $f = $C['regua']['frente'];
    if (!is_int($f) || $f < 1 || $f > $n - 2) $erros[] = "fila do fecho: 'frente' tem de ser um número entre 1 e " . ($n - 2) . " (a fila tem $n fotografias)";
    else printf("  %-34s %3d à frente, %d ao acaso\n", 'fila do fecho', $f, $n - $f);
}

// O inglês (versão 10): as mesmas fotografias e a mesma estrutura, com as palavras de conteudo.en.php.
$EN = mcb_ingles();
$CE = mcb_conteudo('en');
$semEn = [];
// Textos que são mesmo iguais nas duas línguas: só nomes («Monte Casa Branca · Montemor-o-Novo · Alentejo») ou o nome interno da capa.
$iguais = ['contactos → rodape', 'inicio → capas → 1 → nome'];
$andar = function ($pt, $en, string $onde) use (&$andar, &$semEn, &$erros, $iguais): void {
    if (!is_array($pt)) return;
    if (isset($pt['src']) && is_string($pt['src'])) {
        if (trim((string)($pt['alt'] ?? '')) !== '' && trim((string)($en['alt'] ?? '')) === '') $semEn[$pt['src']] = true;
        if (trim((string)($pt['legenda'] ?? '')) !== '' && trim((string)($en['legenda'] ?? '')) === '') $erros[] = "inglês: {$pt['src']} tem legenda em português e não em inglês ($onde)";
        return;
    }
    foreach ($pt as $k => $v) {
        $e = is_array($en) ? ($en[$k] ?? null) : null;
        if (is_array($v)) { $andar($v, $e, $onde === '' ? (string)$k : "$onde → $k"); continue; }
        // Um texto comprido igual nas duas línguas ficou por traduzir (os nomes, os números e os endereços são curtos ou não têm espaços).
        if (is_string($v) && is_string($e) && $v === $e && str_word_count($v) >= 4 && !preg_match('#^(https?:|/|\+?\d)#', $v) && !in_array($k, ['src', 'firma', 'rua'], true) && !in_array(($onde === '' ? '' : "$onde → ") . $k, $iguais, true)) $erros[] = "inglês: «" . mb_substr($v, 0, 70) . "…» está igual ao português ($onde → $k)";
    }
};
$andar($C, $CE, '');
foreach (array_keys($semEn) as $src) $erros[] = "inglês: falta a descrição de fotos/$src em conteudo.en.php → 'fotos'";
foreach ($C['momentos'] as $m) { $t = $EN['momentos'][$m['id']] ?? []; foreach (['palavra', 'frase', 'texto'] as $k) if (trim((string)($t[$k] ?? '')) === '') $erros[] = "inglês: falta '$k' do capítulo {$m['id']} em conteudo.en.php → 'momentos'"; }
foreach ($C['galeria']['albuns'] as $al) if (trim((string)($EN['albuns'][$al['nome']] ?? '')) === '') $erros[] = "inglês: falta o nome do álbum «{$al['nome']}» em conteudo.en.php → 'albuns'";
foreach (array_keys($EN['fotos'] ?? []) as $src) if (!isset($referidas[$src])) $avisos[] = "conteudo.en.php descreve uma fotografia que a página já não usa: $src";
if (count($C['perguntas']) !== count($CE['perguntas'])) $erros[] = 'inglês: «Antes de chegar» tem ' . count($CE['perguntas']) . ' perguntas e o português tem ' . count($C['perguntas']);
if (count($C['avaliacoes']['frases'] ?? []) !== count($CE['avaliacoes']['frases'] ?? [])) $erros[] = 'inglês: «Quem já ficou» não tem as mesmas frases do português';
printf("  %-34s %3d descrições · %d textos\n", 'inglês (conteudo.en.php)', count($EN['fotos'] ?? []), count($EN['textos'] ?? [], COUNT_RECURSIVE));

$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$raiz/fotos", FilesystemIterator::SKIP_DOTS));
$ficheiros = 0;
foreach ($it as $f) {
    $rel = substr($f->getPathname(), strlen("$raiz/fotos/"));
    $ficheiros++;
    if (preg_match('/-m\.(jpe?g|png|webp)$/i', $rel)) {
        $base = preg_replace('/-m\.(jpe?g|png|webp)$/i', '.$1', $rel);
        if (!is_file("$raiz/fotos/$base")) $avisos[] = "variante de telemóvel sem fotografia grande: fotos/$rel";
        continue;
    }
    if (!isset($referidas[$rel])) $avisos[] = "ficheiro que nenhuma página usa: fotos/$rel";
}

echo count($referidas) . " fotografias referidas · $ficheiros ficheiros em site/fotos\n";
foreach ($avisos as $a) echo "aviso: $a\n";
foreach ($erros as $e) echo "ERRO: $e\n";
if ($erros) { echo "FALHOU: " . count($erros) . " problema(s) nas fotografias\n"; exit(1); }
echo "fotografias OK\n";
