<?php
// Monte Casa Branca · utilitários partilhados pelas páginas e pelas APIs.
declare(strict_types=1);

const MCB_RAIZ = __DIR__ . '/..';

/** Configuração: config.php se existir, senão config.exemplo.php. */
function mcb_config(): array
{
    static $cfg = null;
    if ($cfg === null) {
        $f = MCB_RAIZ . '/config.php';
        $cfg = require(is_file($f) ? $f : MCB_RAIZ . '/config.exemplo.php');
    }
    return $cfg;
}

/**
 * A língua da página (versão 10, 3/12/2026): 'pt' na raiz, 'en' em /en/ (en/index.php define MCB_LINGUA antes de chamar o
 * index.php). As portas (api/*.php) recebem a língua no pedido e passam-na às funções que a aceitam.
 */
function mcb_lingua(): string
{
    return (defined('MCB_LINGUA') && MCB_LINGUA === 'en') ? 'en' : 'pt';
}

/** O caminho da raiz do site visto da página: '' na raiz, '../' em /en/. Vai à frente das fotografias, dos ficheiros e das portas. */
function mcb_base(): string
{
    return mcb_lingua() === 'en' ? '../' : '';
}

/** O que há em inglês (conteudo.en.php): 'textos', 'momentos', 'albuns', 'fotos' e 'factos'. */
function mcb_ingles(): array
{
    static $en = null;
    return $en ??= require MCB_RAIZ . '/conteudo.en.php';
}

/** Os factos (inc/factos.php). Em inglês mudam só as palavras (os nomes dos lugares, a hora da saída, a vírgula das notas). */
function mcb_factos(?string $lingua = null): array
{
    static $f = [];
    $lingua ??= mcb_lingua();
    if (!isset($f[$lingua])) {
        $pt = require MCB_RAIZ . '/inc/factos.php';
        $f[$lingua] = $lingua === 'en' ? mcb_fundir($pt, mcb_ingles()['factos'] ?? []) : $pt;
    }
    return $f[$lingua];
}

/** O conteúdo da página (conteudo.php) na língua pedida. */
function mcb_conteudo(?string $lingua = null): array
{
    static $c = [];
    $lingua ??= mcb_lingua();
    if (!isset($c[$lingua])) {
        $pt = require MCB_RAIZ . '/conteudo.php';
        $c[$lingua] = $lingua === 'en' ? mcb_traduzir($pt, mcb_ingles()) : $pt;
    }
    return $c[$lingua];
}

/** Junta $b a $a, chave a chave; uma lista (chaves 0, 1, 2…) em $b substitui a de $a inteira. */
function mcb_fundir(array $a, array $b): array
{
    foreach ($b as $k => $v) {
        if (is_array($v) && isset($a[$k]) && is_array($a[$k]) && !array_is_list($v)) $a[$k] = mcb_fundir($a[$k], $v);
        else $a[$k] = $v;
    }
    return $a;
}

/**
 * O conteúdo em inglês. A estrutura e as fotografias são as do conteudo.php (uma fotografia que entra ou sai lá, entra ou sai
 * nas duas línguas); de conteudo.en.php vêm só as palavras:
 * · 'textos': os textos, com as mesmas chaves do conteudo.php (uma lista, como um menu ou as perguntas, vem inteira);
 * · 'momentos': os três capítulos da casa, pelo 'id' de cada um · 'albuns': o nome de cada álbum, pelo nome em português;
 * · 'fotos': a descrição de cada fotografia, pelo nome do ficheiro (e a legenda, nos sítios onde o conteudo.php a tem).
 * Uma fotografia sem descrição em inglês fica com a descrição vazia: o conferir-fotos.php falha e diz qual é.
 */
function mcb_traduzir(array $pt, array $en): array
{
    $c = mcb_fundir($pt, $en['textos'] ?? []);
    foreach ($c['momentos'] ?? [] as $i => $m) {
        $t = $en['momentos'][$m['id'] ?? ''] ?? null;
        if (is_array($t)) $c['momentos'][$i] = array_merge($m, $t);
    }
    foreach ($c['galeria']['albuns'] ?? [] as $i => $al) {
        $c['galeria']['albuns'][$i]['nome_pt'] = $al['nome'];
        if (isset($en['albuns'][$al['nome']])) $c['galeria']['albuns'][$i]['nome'] = (string)$en['albuns'][$al['nome']];
    }
    $fotos = $en['fotos'] ?? [];
    $andar = function (array $a) use (&$andar, $fotos): array {
        if (isset($a['src']) && is_string($a['src'])) {
            $t = $fotos[$a['src']] ?? [];
            if (is_string($t)) $t = ['alt' => $t];
            $a['alt'] = (string)($t['alt'] ?? '');
            if (isset($a['legenda'])) { if (isset($t['legenda'])) $a['legenda'] = (string)$t['legenda']; else unset($a['legenda']); }
            return $a;
        }
        foreach ($a as $k => $v) if (is_array($v)) $a[$k] = $andar($v);
        return $a;
    };
    return $andar($c);
}

/** Um texto pequeno da página (rótulos de botões, nomes para leitores de ecrã): conteudo.php → 'ui'. {nome} troca-se por $nome. */
function u(string $chave, string $nome = ''): string
{
    return str_replace('{nome}', $nome, (string)(mcb_conteudo()['ui'][$chave] ?? ''));
}

/** Escapar para HTML. */
function e(?string $s): string
{
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Caminho público de uma fotografia, visto da página (fotos/<álbum>/<ficheiro>; em /en/, ../fotos/…). */
function foto_url(string $src): string
{
    return mcb_base() . 'fotos/' . ltrim($src, '/');
}

/** A variante -m (telemóvel), se existir no disco. */
function foto_url_m(string $src): ?string
{
    $m = preg_replace('/\.(jpe?g|png|webp)$/i', '-m.$1', $src);
    return ($m !== $src && is_file(MCB_RAIZ . '/fotos/' . $m)) ? mcb_base() . 'fotos/' . $m : null;
}

/** O endereço completo de uma fotografia (para os dados estruturados e a imagem de partilha): sempre a partir da raiz do site. */
function foto_abs(string $site, string $src): string
{
    return rtrim($site, '/') . '/fotos/' . ltrim($src, '/');
}

/**
 * Uma <img> ou <picture> com lazy loading, foco ('pos' = object-position; 'pos_m' = o mesmo, só no telemóvel) e variante móvel.
 * $attrs: atributos extra para a <img> (class, fetchpriority, …).
 */
function foto_img(array $foto, array $attrs = [], bool $lazy = true, bool $soGrande = false, bool $soPequena = false): string
{
    $src = foto_url($foto['src']);
    $m = foto_url_m($foto['src']);
    // $soPequena: a variante de 1 000 px em todos os ecrãs. É para as faixas de fotografias pequenas (o fecho da casa, Montemor, a
    // ecopista), onde a caixa nunca passa de 380 px de largura: a de 1 600 px só pesava (versão 9; a fotografia aberta em grande
    // continua a ser a de 1 600).
    if ($soPequena && $m) { $src = $m; $m = null; }
    $a = ['src' => $src, 'alt' => $foto['alt'] ?? '', 'decoding' => 'async'];
    if ($lazy) $a['loading'] = 'lazy';
    // O foco vai em variáveis CSS (--pos; --pos-m para o telemóvel): a folha de estilos aplica-as (site.css, «Foco das fotografias»).
    $style = isset($foto['pos']) ? '--pos:' . $foto['pos'] : '';
    if (isset($foto['pos_m'])) $style = trim($style . ';--pos-m:' . $foto['pos_m'], ';');
    foreach ($attrs as $k => $v) {
        if ($k === 'style') $style = trim($style . ';' . $v, ';');
        else $a[$k] = $v;
    }
    if ($style !== '') $a['style'] = $style;
    $html = '<img';
    foreach ($a as $k => $v) $html .= ' ' . $k . '="' . e((string)$v) . '"';
    $html .= '>';
    // $soGrande: sem a versão de telemóvel (1 000 px). As fotografias grandes que abrem os capítulos mostram-se no telemóvel mais
    // largas do que o ecrã (num ecrã de densidade 3, cerca de 1 500 píxeis): com a de 1 000 px ficavam pouco nítidas (versão 7).
    if ($m && !$soGrande) {
        return '<picture><source media="(max-width: 767px)" srcset="' . e($m) . '">' . $html . '</picture>';
    }
    return $html;
}

/**
 * Dados de uma lista de fotografias para a galeria (JSON no atributo data-galeria).
 * Vai UMA vez por conjunto, no elemento que envolve as fotografias; cada botão .abrir-galeria só leva data-inicio (a posição).
 */
function galeria_json(string $nome, array $fotos): string
{
    $lista = array_map(fn($f) => ['src' => foto_url($f['src']), 'alt' => $f['legenda'] ?? $f['alt'] ?? ''], $fotos);
    return e(json_encode(['nome' => $nome, 'fotos' => $lista], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}

/** Largura e altura de uma fotografia (lidas do ficheiro, uma vez por pedido). Sem ficheiro: 3 × 2. */
function foto_dim(string $src): array
{
    static $cache = [];
    if (!isset($cache[$src])) {
        $t = @getimagesize(MCB_RAIZ . '/fotos/' . ltrim($src, '/'));
        $cache[$src] = ($t && $t[0] > 0 && $t[1] > 0) ? [$t[0], $t[1]] : [3, 2];
    }
    return $cache[$src];
}

/** O interior de uma caixa de fotografia: a imagem e, se houver, a legenda escrita sobre ela, em baixo. */
function foto_caixa(array $f, bool $legenda = false, bool $lazy = true, bool $pequena = false): string
{
    $h = foto_img($f, ['draggable' => 'false'], $lazy, false, $pequena);
    if ($legenda && !empty($f['legenda'])) $h .= '<span class="foto-legenda">' . e($f['legenda']) . '</span>';
    return $h;
}

/**
 * Um «rolo»: uma faixa de fotografias que desliza sozinha, devagar e sem parar, da direita para a esquerda (versão 4, 17/11/2026).
 * Nota 8 do Diogo (15/11/2026): «uma foto principal e 2/3 fotos atrás a rolar devagar, onde os clientes podem, com o dedo no mobile
 * ou o rato, acelerar ou parar. Não precisa de dizer que tem fotos. A dinâmica do site mostra essa parte.» E a 17/11, com a versão 3
 * no iPhone: «As fotos estão estáticas … A régua das fotos não anda. As fotos não estão a andar sozinhas no movimento lento como já
 * tinha sido decidido.» (Na versão 3 davam um passo de 5 em 5 segundos e só com a página parada: para quem desce a página, é um
 * site parado.)
 * Como é feito, para andar em qualquer telemóvel:
 * · o movimento é uma animação que o browser corre sozinho (a pista desloca-se com transform): a da folha de estilos (site.css,
 *   «Rolos»), que anda sem JavaScript, ou uma igual criada pelo site.js, que o dedo e o rato conseguem parar e levar. Sem
 *   temporizadores e sem depender de a página estar parada: anda logo que a página abre;
 * · as fotografias vão duas vezes na pista (a segunda série é a cópia da primeira, escondida dos leitores de ecrã): quando a primeira
 *   série acaba de sair, a segunda está exatamente no sítio onde a primeira começou, e a volta não tem costura;
 * · a duração vai escrita aqui (segundos por fotografia × número de fotografias): com poucas fotografias, cerca de 29 px por
 *   segundo no telemóvel e 40 no computador (a versão 1 andava a 25); com muitas, mais depressa (versão 9, mais abaixo);
 * · o JavaScript só acrescenta o que a pessoa faz (site.js, «Rolos»): o dedo ou o rato param a faixa enquanto lhe tocam e levam-na
 *   para um lado ou para o outro (com o balanço do gesto); um toque abre a fotografia em grande.
 * Sem contagens e sem setas. Cada caixa tem largura e altura escritas na folha de estilos: nada depende do tamanho da fotografia.
 * Numa faixa todas as caixas têm o mesmo tamanho (Diogo, 17/11/2026: «há uma foto que tem dimensão diferente; tens de enquadrar
 * essa foto no mosaico que estamos a passar»): uma fotografia ao alto é recortada na caixa, com o ponto de foco de 'pos'.
 * $op: 'tipo' => 'seq' (as fotografias grandes de um capítulo; até à versão 4 com a legenda escrita sobre cada uma, que saiu na
 * versão 5 e ficou só como descrição), 'fila' (as mais pequenas do fecho da casa e da vila de Montemor) ou 'mini' (a régua pequena da
 * ecopista, versão 6: «uma régua de fotos não tão grande»); 'acaso' => true baralha a ordem em cada visita (aqui, no servidor: a
 * lista da fotografia em grande segue a mesma ordem); 'minimo' => N repete as fotografias na pista até haver N, para uma faixa com
 * poucas (a ecopista tinha três) encher um ecrã largo; a fotografia em grande continua a mostrar só as verdadeiras.
 * Versão 9 (1/12/2026): com a escolha do Diogo as faixas passaram de 4 ou 5 fotografias para 11 a 14, e a do fecho de 18 para 36.
 * Para o peso não crescer na mesma medida:
 * · a segunda série só leva as primeiras fotografias (as que chegam a ver-se quando a volta acaba: o ecrã mais largo, 3000 px, mostra
 *   quatro das grandes, oito das do fecho e dez das da ecopista); as outras posições são caixas vazias, do mesmo tamanho, para a pista
 *   continuar a medir duas séries e a volta ser exatamente meia pista. Numa faixa de 36 são 45 fotografias desenhadas e não 72;
 * · as faixas pequenas ('fila' e 'mini') usam a variante de 1 000 px em todos os ecrãs;
 * · o site.js pede as fotografias de cada faixa por ordem, oito de cada vez, e não todas no mesmo instante.
 * E a velocidade (Diogo, 2/12/2026: «Em faixas com muitas fotos tens de avaliar aumentar a velocidade para que consigam ver algumas
 * em pouco tempo»): até seis fotografias a faixa anda como sempre; daí para cima, cada fotografia a mais acelera-a 10 %, até 75 %
 * mais depressa ($pressa). Com 13, o capítulo «Por fora» mostra uma fotografia nova de 7 em 7 segundos no telemóvel (eram 12); a
 * fila do fecho, com 36, uma de 6 em 6 (eram 10,5). Continua a ser devagar: menos de um centímetro por segundo no ecrã do telemóvel.
 * Quem pede «reduzir movimento» ao aparelho fica com a velocidade calma de sempre, tenha a faixa as fotografias que tiver.
 * Versão 10 (Diogo, 3/12/2026, sobre a faixa de «Por fora»: «Manter sempre as fotos da piscina na frente. As restantes podem ser
 * random e vêm depois»): 'frente' => N deixa as primeiras N sempre à frente, pela ordem do conteudo.php, e baralha as outras em
 * cada visita (aqui, no servidor, como no 'acaso': a lista da fotografia em grande segue a mesma ordem). Vale também para a faixa
 * do fecho (ele, no mesmo dia: «Sim também»): com 'frente', o 'acaso' só baralha as que vêm depois.
 */
function rolo(string $nome, array $fotos, array $op = []): string
{
    $fotos = array_values($fotos);
    $frente = (int)($op['frente'] ?? 0);
    if ($frente > 0 && $frente < count($fotos)) {            // as da frente ficam; só as outras se baralham (mesmo com 'acaso')
        $resto = array_slice($fotos, $frente);
        shuffle($resto);
        $fotos = array_merge(array_slice($fotos, 0, $frente), $resto);
    } elseif (!empty($op['acaso'])) shuffle($fotos);
    $tipo = in_array($op['tipo'] ?? 'seq', ['seq', 'fila', 'mini'], true) ? (string)($op['tipo'] ?? 'seq') : 'seq';
    $fila = $tipo !== 'seq';
    // Segundos que cada fotografia leva a passar numa faixa com poucas: [telemóvel, computador] (perto de 29 px por segundo no
    // telemóvel em todas). Para mudar a velocidade de todas as faixas de um tipo, é aqui (mais segundos = mais devagar).
    [$seg, $segLargo] = ['seq' => [12.0, 19.0], 'fila' => [10.5, 10.5], 'mini' => [8.3, 8.0]][$tipo];
    $n = count($fotos);
    // Quantas vezes mais depressa anda uma faixa com muitas fotografias: 1 até seis, mais 10 % por cada uma a mais, 1,75 no máximo.
    $pressa = max(1.0, min(1.75, 1.0 + 0.10 * ($n - 6)));
    $pista = $fotos;
    $minimo = (int)($op['minimo'] ?? 0);
    if ($n > 0 && $minimo > $n) { while (count($pista) < $minimo) $pista = array_merge($pista, $fotos); }
    $conta = (float)count($pista);
    $copias = ['seq' => 5, 'fila' => 9, 'mini' => 11][$tipo];   // quantas da segunda série são fotografias a sério (ver acima)
    $s = fn(float $x): string => rtrim(rtrim(number_format($x, 1, '.', ''), '0'), '.') . 's';
    $dur = '--dur:' . $s($conta * $seg / $pressa) . ';--dur-l:' . $s($conta * $segLargo / $pressa) . ';--dur-c:' . $s($conta * $seg * 1.7) . ';--dur-lc:' . $s($conta * $segLargo * 1.7);
    // data-frente: quantas ficam sempre à frente, pela ordem escrita (as outras vêm ao acaso em cada visita); só para os testes o lerem.
    $h = '<div class="rolo rolo-' . $tipo . '" data-rolo data-entra' . ($frente > 0 && $frente < $n ? ' data-frente="' . $frente . '"' : '') . ' data-galeria="' . galeria_json($nome, $fotos) . '" role="group" aria-label="' . e(u('rolo', $nome)) . '">';
    $h .= '<div class="rolo-pista" style="' . $dur . '">';
    foreach ([false, true] as $copia) {
        $h .= '<ul class="rolo-serie"' . ($copia ? ' aria-hidden="true"' : '') . '>';
        foreach ($pista as $i => $f) {
            if ($copia && $i >= $copias) { $h .= '<li class="rolo-item rolo-vazio"></li>'; continue; }   // nunca chega a ver-se
            $real = $n > 0 ? $i % $n : 0;
            $repetida = $copia || $i >= $n;       // a segunda série e as repetições: escondidas dos leitores de ecrã e do teclado
            $rotulo = ($fila ? ($f['alt'] ?? '') : ($f['legenda'] ?? $f['alt'] ?? '')) . u('abrir_foto');
            $h .= '<li class="rolo-item"' . (!$copia && $i >= $n ? ' aria-hidden="true"' : '') . '><button type="button" class="foto-botao abrir-galeria" data-inicio="' . $real . '"'
                . ($repetida ? ' tabindex="-1"' : ' aria-label="' . e($rotulo) . '"') . '>';
            // As duas primeiras são pedidas logo (são as que se vêem ao chegar); as outras quando o rolo se aproxima do ecrã.
            // Sem legenda escrita sobre a fotografia (versão 5; Diogo, 19/11/2026: «retirar as micro legendas das fotos»): a legenda
            // fica como descrição, no rótulo do botão e na fotografia aberta em grande.
            $h .= foto_caixa($repetida ? array_merge($f, ['alt' => '']) : $f, false, !(!$copia && $i < 2), $fila) . '</button></li>';
        }
        $h .= '</ul>';
    }
    return $h . '</div></div>';
}

/**
 * Uma fotografia grande, de lado a lado, a abrir um capítulo (versão 6, 19/11/2026: as «bandas» da versão 1; Diogo, 18/11: «havia umas
 * fotos que tinham vida na primeira versão … vê como incorporar essa parte também»). O sobretítulo e o título vão escritos por cima,
 * em baixo, sobre uma sombra; a fotografia entra a acender quando chega ao ecrã e passa devagar por trás enquanto se rola (site.js,
 * «Fotografias que passam devagar»); um toque abre-a em grande, com as outras do capítulo a seguir ($outras).
 * O título é o h2 do capítulo ($id). $classe: 'banda-media' para uma banda mais baixa (Montemor).
 * Versão 9 (Diogo, 1/12/2026, sobre a fotografia de «Por fora»: «possível de manter a mesma foto mas com menos zoom»): no telemóvel
 * a altura da banda segue a proporção da fotografia (--banda-m, em vw), para ela se ver de um lado ao outro. A caixa que a faz
 * passar devagar é 10 % mais alta do que a banda e tem exatamente a altura da fotografia: vê-se toda a largura e 91 % da altura.
 */
function banda(array $foto, string $eyebrow, string $titulo, string $id, string $nome, array $outras = [], string $classe = ''): string
{
    $medida = '';
    if ($classe === '') {
        [$lf, $af] = foto_dim((string)($foto['src'] ?? ''));
        $vw = max(52.0, min(78.0, round($af / $lf * 100 / 1.10, 1)));   // nem uma tira, nem mais alta do que era (78vw)
        $medida = ' style="--banda-m:' . rtrim(rtrim(number_format($vw, 1, '.', ''), '0'), '.') . 'vw"';
    }
    $h = '<div class="banda' . ($classe !== '' ? ' ' . $classe : '') . '"' . $medida . ' data-mexe data-entra data-galeria="' . galeria_json($nome, array_merge([$foto], array_values($outras))) . '">';
    $h .= '<button type="button" class="foto-botao abrir-galeria banda-foto" data-inicio="0" aria-label="' . e(($foto['alt'] ?? '') . u('abrir_foto')) . '">';
    $h .= '<span class="foto-mexe">' . foto_img($foto, ['draggable' => 'false'], true, true) . '</span></button>';
    $h .= '<span class="banda-sombra" aria-hidden="true"></span>';
    $h .= '<div class="banda-texto contentor"><div class="reveal"><p class="eyebrow eyebrow-foto">' . e($eyebrow) . '</p><h2 id="' . e($id) . '" class="banda-titulo">' . e($titulo) . '</h2></div></div>';
    return $h . '</div>';
}

/** As fotografias de uma faixa sem a fotografia grande do capítulo: se a escolhida para a grande também estiver na lista da faixa,
 * sai sozinha da faixa e nunca aparece duas vezes seguidas (versão 7; para a escolha das fotografias ser só uma linha). */
function sem_a_grande(array $fotos, array $grande): array
{
    $g = (string)($grande['src'] ?? '');
    return array_values(array_filter($fotos, fn($f) => (string)($f['src'] ?? '') !== $g));
}

/** As fotografias de um capítulo (as grandes; a legenda é a descrição de cada uma, não se escreve sobre ela): um rolo.
 * $frente: quantas ficam sempre à frente, por ordem (as outras baralham-se em cada visita; versão 10). */
function sequencia(string $nome, array $fotos, int $frente = 0): string
{
    return rolo($nome, $fotos, ['tipo' => 'seq', 'frente' => $frente]);
}

/** As fotografias mais pequenas do fecho da casa («as fotos em régua … a rolar random», nota 8 do Diogo) e da vila de Montemor: um rolo,
 * com $op['acaso']. Com $op['frente'] => N (versão 10: a piscina à frente também na faixa do fecho), as primeiras N ficam sempre à
 * frente, por ordem, e só as outras se baralham. */
function fila(string $nome, array $fotos, array $op = []): string
{
    return rolo($nome, $fotos, ['tipo' => 'fila', 'acaso' => !empty($op['acaso']), 'frente' => (int)($op['frente'] ?? 0)]);
}

/** A régua pequena de uma parte de apoio (a ecopista; versão 6): fotografias mais pequenas, repetidas na pista se forem poucas. */
function regua_pequena(string $nome, array $fotos): string
{
    return rolo($nome, $fotos, ['tipo' => 'mini', 'minimo' => 8]);
}

/** Ícones SVG (traço, estilo lucide), por nome. */
function icone(string $nome, string $class = 'ico'): string
{
    $p = [
        'pessoas' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'cama' => '<path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M12 4v6"/><path d="M2 18h20"/>',
        'ondas' => '<path d="M2 6c.6.5 1.2 1 2.5 1C7 7 7 5 9.5 5c2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M2 12c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/><path d="M2 18c.6.5 1.2 1 2.5 1 2.5 0 2.5-2 5-2 2.6 0 2.4 2 5 2 2.5 0 2.5-2 5-2 1.3 0 1.9.5 2.5 1"/>',
        'baixo' => '<path d="m6 9 6 6 6-6"/>',
        'cima' => '<path d="m5 12 7-7 7 7"/><path d="M12 19V5"/>',
        'esq' => '<path d="m15 18-6-6 6-6"/>',
        'dir' => '<path d="m9 18 6-6-6-6"/>',
        'fechar' => '<path d="M18 6 6 18"/><path d="m6 6 12 12"/>',
        'menu' => '<path d="M4 6h16"/><path d="M4 12h16"/><path d="M4 18h16"/>',
        'whatsapp' => '<path d="M2.992 16.342a2 2 0 0 1 .094 1.167l-1.065 3.29a1 1 0 0 0 1.236 1.168l3.413-.998a2 2 0 0 1 1.099.092 10 10 0 1 0-4.777-4.719"/>',
        'email' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"/>',
        'instagram' => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
        'mapa' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'mais' => '<path d="M5 12h14"/><path d="M12 5v14"/>',
        'fora' => '<path d="M7 7h10v10"/><path d="M7 17 17 7"/>',
    ];
    return '<svg class="' . e($class) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($p[$nome] ?? '') . '</svg>';
}

/**
 * O endereço de quem visita (versão 12). Serve para o número de visitante do dia do contador (que não guarda o endereço) e para os
 * limites da porta dos pedidos da app. Normalmente é o REMOTE_ADDR. Se o pedido chegou por uma máquina intermédia do próprio
 * alojamento (o REMOTE_ADDR é um endereço privado ou reservado), vale o endereço que essa máquina acrescentou ao fim do
 * X-Forwarded-For (o que um visitante escrever nesse cabeçalho fica sempre antes, e não conta), ou o X-Real-IP.
 * Devolve [endereço, 'direta' | 'intermedia' | 'sem-ip'].
 */
function mcb_ip(array $srv): array
{
    $ra = trim((string)($srv['REMOTE_ADDR'] ?? ''));
    $valido = static fn(string $ip): bool => filter_var($ip, FILTER_VALIDATE_IP) !== false;
    $publico = static fn(string $ip): bool => filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
    if ($ra !== '' && $publico($ra)) return [$ra, 'direta'];
    $lista = array_reverse(array_values(array_filter(array_map('trim', explode(',', substr((string)($srv['HTTP_X_FORWARDED_FOR'] ?? ''), 0, 400))), $valido)));
    foreach ($lista as $ip) if ($publico($ip)) return [$ip, 'intermedia'];        // do fim para o princípio: o primeiro endereço público
    $xr = trim((string)($srv['HTTP_X_REAL_IP'] ?? ''));
    if ($xr !== '' && $publico($xr)) return [$xr, 'intermedia'];
    if ($ra !== '' && $valido($ra)) return [$ra, 'direta'];                       // sem nada melhor: o próprio (rede local, testes)
    return ['', 'sem-ip'];
}

/** Resposta JSON das APIs. */
function json_saida(array $dados, int $codigo = 200, int $cache = 0): never
{
    http_response_code($codigo);
    header('Content-Type: application/json; charset=utf-8');
    header($cache > 0 ? "Cache-Control: public, max-age=$cache" : 'Cache-Control: no-store');
    echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/** GET/POST JSON a um URL (cURL se existir, senão file_get_contents). Devolve [código, corpo-string]. */
function http_json(string $url, ?array $corpo = null, array $cabecalhos = [], int $timeout = 8): array
{
    $cab = array_merge(['Accept: application/json'], $cabecalhos);
    if ($corpo !== null) $cab[] = 'Content-Type: application/json';
    $dados = $corpo !== null ? json_encode($corpo, JSON_UNESCAPED_UNICODE) : null;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => $timeout, CURLOPT_HTTPHEADER => $cab, CURLOPT_FOLLOWLOCATION => true]);
        if ($dados !== null) { curl_setopt($ch, CURLOPT_POST, true); curl_setopt($ch, CURLOPT_POSTFIELDS, $dados); }
        $r = curl_exec($ch);
        $c = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        curl_close($ch);
        return [$r === false ? 0 : $c, is_string($r) ? $r : ''];
    }
    $ctx = stream_context_create(['http' => ['method' => $dados !== null ? 'POST' : 'GET', 'header' => implode("\r\n", $cab), 'content' => $dados ?? '', 'timeout' => $timeout, 'ignore_errors' => true]]);
    $r = @file_get_contents($url, false, $ctx);
    $c = 0;
    foreach ($http_response_header ?? [] as $h) if (preg_match('#^HTTP/\S+\s+(\d{3})#', $h, $m)) $c = (int)$m[1];
    return [$r === false ? 0 : $c, is_string($r) ? $r : ''];
}

/** Cache simples em ficheiro. */
function cache_ler(string $chave, int $maxIdade): ?string
{
    $f = rtrim(mcb_config()['CACHE_DIR'], '/') . '/' . preg_replace('/[^a-z0-9_-]/i', '_', $chave) . '.json';
    if (is_file($f) && time() - filemtime($f) < $maxIdade) return (string)file_get_contents($f);
    return null;
}

function cache_gravar(string $chave, string $valor): void
{
    $d = rtrim(mcb_config()['CACHE_DIR'], '/');
    if (!is_dir($d)) @mkdir($d, 0775, true);
    @file_put_contents($d . '/' . preg_replace('/[^a-z0-9_-]/i', '_', $chave) . '.json', $valor, LOCK_EX);
}
