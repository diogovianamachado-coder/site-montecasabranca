<?php
// Monte Casa Branca · página única. Os textos vêm de conteudo.php; os factos de inc/factos.php.
// Versão 10 (3/12/2026): a mesma página serve as duas línguas. Na raiz é em português; /en/ (en/index.php) define MCB_LINGUA = 'en'
// e chama este ficheiro: os textos passam a vir de conteudo.en.php e os endereços das fotografias, dos ficheiros e das portas
// levam «../» à frente ($B). As fotografias e a estrutura são as mesmas.
declare(strict_types=1);
require __DIR__ . '/inc/util.php';

$cfg = mcb_config();
$LINGUA = mcb_lingua();          // 'pt' ou 'en'
$B = mcb_base();                 // '' na raiz, '../' em /en/
$F = mcb_factos();
$C = mcb_conteudo();
$SITE = rtrim($cfg['SITE_URL'], '/');
// O contador (versão 12; inc/medida.php): os robôs (motores de busca, assistentes de IA, pré-visualizações de uma ligação partilhada)
// não correm o JavaScript da página. Contam-se aqui, só pelo nome, quando pedem a página; as pessoas contam-se pelo site.js («Medição»).
require_once __DIR__ . '/inc/medida.php';
Medida::roboNaPagina((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), $LINGUA);
$URL = ['pt' => $SITE . '/', 'en' => $SITE . '/en/'];   // o endereço da página em cada língua
$versao = (string)max((int)@filemtime(__DIR__ . '/assets/css/site.css'), (int)@filemtime(__DIR__ . '/assets/js/site.js'));

// Capa: a opção escolhida em conteudo.php (a 1, desde 15/11/2026). Se houver mais do que uma opção em 'capas', no ensaio
// (novo.montecasabranca.pt ou o servidor local dos testes) ?capa=N mostra as outras; fora do ensaio o parâmetro é ignorado.
$anfitriao = (string)($_SERVER['HTTP_HOST'] ?? '');
$capaChave = (string)$C['inicio']['capa'];
$capaEstudo = false;
if (count($C['inicio']['capas']) > 1 && preg_match('/^(novo\.|127\.0\.0\.1|localhost)/i', $anfitriao) && isset($_GET['capa']) && is_string($_GET['capa']) && isset($C['inicio']['capas'][$_GET['capa']])) {
    $capaChave = $_GET['capa'];
    $capaEstudo = true;
}
$CAPA = $C['inicio']['capas'][$capaChave];
$capaM = foto_url_m($CAPA['foto']['src']);

// Versão do ensaio (docs/versoes/REGISTO.md): cada publicação em novo.montecasabranca.pt tem um número, escrito em versao.json.
// Aparece em letra pequena no fundo da página, só no ensaio (e no servidor local dos testes); o site a sério não o mostra.
$ENSAIO_VERSAO = null;
if (preg_match('/^(novo\.|127\.0\.0\.1|localhost)/i', $anfitriao)) {
    $v = json_decode((string)@file_get_contents(__DIR__ . '/versao.json'), true);
    if (is_array($v) && isset($v['versao'])) $ENSAIO_VERSAO = ['numero' => (int)$v['versao'], 'data' => (string)($v['data'] ?? '')];
}

// «Antes de chegar»: a hora da saída tardia entra nas respostas (e no FAQPage) a partir dos factos.
$PERGUNTAS = array_map(fn($p) => [$p[0], str_replace('{saida_tardia}', $F['saida_tardia'], $p[1])], $C['perguntas']);

// JSON-LD (VacationRental + FAQPage), portado de lovable/src/lib/seo.ts
$imagens = [foto_abs($SITE, $C['imagem_partilha'])];
foreach ($C['galeria']['albuns'] as $al) {
    if (!empty($al['sem_schema'])) continue;   // Montemor-o-Novo não são fotografias da casa
    foreach (array_slice($al['fotos'], 0, 3) as $f) $imagens[] = foto_abs($SITE, $f['src']);
}
$imagens = array_values(array_unique($imagens));
$m = $F['morada'];
// Versão 14 (7/12/2026): os termos de pesquisa vão SÓ no que as máquinas leem (esta cabeça da página e o llms.txt); o que se vê não
// muda. Diogo: «Deixa em off ou escondido os termos que precisam ser inseridos para serem encontrados pelo llm. Inclui casa para
// 8-10 pessoas. […] quando alguém está a passar na zona ou quando procura para ir a Évora.» Os textos e as regras estão em
// conteudo.php → 'schema'. Aqui juntam-se: a descrição comprida, o distrito (Évora) na morada, onde a casa está (Montemor-o-Novo →
// distrito de Évora → Alentejo), as distâncias, os lugares de que a página fala e as pesquisas a que a casa responde.
$S = $C['schema'];
$comFactos = fn(string $t): string => strtr($t, ['{piscina}' => $F['piscina'], '{quartos}' => (string)$F['quartos'], '{capacidade}' => (string)$F['capacidade']]);
$lugarLd = function (array $l): array {
    $n = ['@type' => $l['tipo'], 'name' => $l['nome']];
    if (!empty($l['ref'])) $n['sameAs'] = count($l['ref']) === 1 ? $l['ref'][0] : $l['ref'];
    return $n;
};
$dentroDe = null;   // do maior para o mais pequeno, cada um dentro do anterior
foreach (array_reverse($S['dentro_de']) as $k) {
    $n = $lugarLd($S['lugares'][$k]);
    if ($dentroDe !== null) $n['containedInPlace'] = $dentroDe;
    $dentroDe = $n;
}
$localizacao = array_map(fn($d) => ['@type' => 'PropertyValue', 'name' => str_replace('{lugar}', $d['lugar'], $S['distancia']), 'value' => $d['valor']], $F['distancias']);
foreach ($S['localizacao'] as $p) $localizacao[] = ['@type' => 'PropertyValue', 'name' => $p[0], 'value' => $p[1]];
$CASA_ID = $SITE . '/#casa';   // a mesma casa nas duas línguas
$jsonld = [
    ['@context' => 'https://schema.org', '@type' => ['VacationRental', 'LodgingBusiness'], '@id' => $CASA_ID,
        'name' => $F['nome'], 'url' => $URL[$LINGUA], 'image' => $imagens, 'description' => $comFactos($S['descricao']),
        'telephone' => $F['telefone'], 'email' => $F['email'],
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => $m['rua'], 'addressLocality' => $m['localidade'] . ', ' . $m['concelho'], 'postalCode' => $m['codigo_postal'], 'addressRegion' => $m['distrito'], 'addressCountry' => $m['pais']],
        'geo' => ['@type' => 'GeoCoordinates', 'latitude' => $F['coordenadas']['lat'], 'longitude' => $F['coordenadas']['lon']],
        'hasMap' => $F['ligacoes']['maps'], 'containedInPlace' => $dentroDe, 'additionalProperty' => $localizacao,
        'checkinTime' => $F['check_in'], 'checkoutTime' => $F['check_out'],
        'numberOfRooms' => $F['quartos'], 'numberOfBedrooms' => $F['quartos'],
        'numberOfBathroomsTotal' => $F['casas_de_banho'] + $F['wc_social'], 'numberOfFullBathrooms' => $F['casas_de_banho'], 'numberOfPartialBathrooms' => $F['wc_social'],
        'occupancy' => ['@type' => 'QuantitativeValue', 'maxValue' => $F['capacidade']],
        'floorSize' => ['@type' => 'QuantitativeValue', 'value' => $F['area_m2'], 'unitCode' => 'MTK'],
        'petsAllowed' => true,
        'amenityFeature' => array_map(fn($n) => ['@type' => 'LocationFeatureSpecification', 'name' => $n, 'value' => true],
            array_map(fn($n) => str_replace('{piscina}', $F['piscina'], $n), $C['schema']['comodidades'])),
        'identifier' => ['@type' => 'PropertyValue', 'name' => $C['schema']['registo'], 'value' => $F['registo_al']],
        'sameAs' => [$F['ligacoes']['airbnb'], $F['ligacoes']['booking'], $F['ligacoes']['vrbo'], $F['ligacoes']['instagram']],
        'inLanguage' => $C['lingua']['codigo']],
    // As perguntas são as que se veem em «Antes de chegar», nem mais uma: os motores de busca pedem que estas se leiam na página.
    ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'inLanguage' => $C['lingua']['codigo'],
        'mainEntity' => array_map(fn($p) => ['@type' => 'Question', 'name' => $p[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $p[1]]], $PERGUNTAS)],
    // A página: de que casa fala, de que lugares fala e a que pesquisas responde (versão 14).
    ['@context' => 'https://schema.org', '@type' => 'WebPage', '@id' => $URL[$LINGUA] . '#pagina', 'url' => $URL[$LINGUA],
        'name' => $C['titulo'], 'description' => $C['descricao'], 'inLanguage' => $C['lingua']['codigo'],
        'about' => ['@id' => $CASA_ID], 'mentions' => array_values(array_map($lugarLd, $S['lugares'])),
        'keywords' => implode(', ', array_map($comFactos, $S['palavras']))],
];
?>
<!doctype html>
<html lang="<?= e($C['lingua']['codigo']) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<?php if (preg_match('/^novo\./i', $anfitriao)): // ensaio em novo.montecasabranca.pt: fora dos motores de busca ?>
<meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<title><?= e($C['titulo']) ?></title>
<meta name="description" content="<?= e($C['descricao']) ?>">
<link rel="canonical" href="<?= e($URL[$LINGUA]) ?>">
<?php // As duas línguas da mesma página, para os motores de busca e os assistentes (quem não lê português fica com a inglesa). ?>
<link rel="alternate" hreflang="pt-PT" href="<?= e($URL['pt']) ?>">
<link rel="alternate" hreflang="en" href="<?= e($URL['en']) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($URL['en']) ?>">
<?php // Onde fica a casa, para os motores de busca que leem a localização da página (versão 14; não se vê): distrito de Évora,
      // Montemor-o-Novo e as coordenadas. ?>
<meta name="geo.region" content="<?= e($F['geo_regiao']) ?>">
<meta name="geo.placename" content="<?= e($m['concelho'] . ', ' . $m['distrito'] . ', ' . $m['regiao']) ?>">
<meta name="geo.position" content="<?= e($F['coordenadas']['lat'] . ';' . $F['coordenadas']['lon']) ?>">
<meta name="ICBM" content="<?= e($F['coordenadas']['lat'] . ', ' . $F['coordenadas']['lon']) ?>">
<meta property="og:type" content="website">
<meta property="og:title" content="<?= e($C['titulo']) ?>">
<meta property="og:description" content="<?= e($C['descricao']) ?>">
<meta property="og:image" content="<?= e(foto_abs($SITE, $C['imagem_partilha'])) ?>">
<meta property="og:url" content="<?= e($URL[$LINGUA]) ?>">
<meta property="og:locale" content="<?= e($C['lingua']['og']) ?>">
<meta property="og:locale:alternate" content="<?= $LINGUA === 'en' ? 'pt_PT' : 'en_GB' ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#f5f1ea">
<link rel="icon" href="<?= e($B) ?>assets/img/favicon.ico?v=2" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="<?= e($B) ?>assets/img/favicon-32.png?v=2">
<link rel="icon" type="image/png" sizes="16x16" href="<?= e($B) ?>assets/img/favicon-16.png?v=2">
<link rel="icon" type="image/png" sizes="192x192" href="<?= e($B) ?>assets/img/icone-192.png?v=2">
<link rel="apple-touch-icon" sizes="180x180" href="<?= e($B) ?>assets/img/apple-touch-icon.png?v=2">
<?php // As letras são do próprio site (assets/fontes/; versão 12): a página já não pede nada ao Google Fonts. As duas que o cimo da
      // página usa (o título e o texto corrido) são pedidas logo; as outras, quando a folha de estilos as chamar. ?>
<link rel="preload" as="font" type="font/woff2" href="<?= e($B) ?>assets/fontes/playfair-display-latin-400-normal.woff2" crossorigin>
<link rel="preload" as="font" type="font/woff2" href="<?= e($B) ?>assets/fontes/source-sans-3-latin-400-normal.woff2" crossorigin>
<link rel="stylesheet" href="<?= e($B) ?>assets/css/site.css?v=<?= e($versao) ?>">
<?php if ($capaM): // a fotografia da capa: a variante de telemóvel até 767 px, a grande daí para cima ?>
<link rel="preload" as="image" href="<?= e($capaM) ?>" media="(max-width: 767px)" fetchpriority="high">
<link rel="preload" as="image" href="<?= e(foto_url($CAPA['foto']['src'])) ?>" media="(min-width: 768px)" fetchpriority="high">
<?php else: ?>
<link rel="preload" as="image" href="<?= e(foto_url($CAPA['foto']['src'])) ?>" fetchpriority="high">
<?php endif; ?>
<?php foreach ($jsonld as $j): ?>
<script type="application/ld+json"><?= json_encode($j, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
<?php endforeach; ?>
</head>
<body>
<a class="saltar" href="#a-casa"><?= e(u('saltar')) ?></a>

<?php require __DIR__ . '/partes/inicio.php'; ?>
<main>
<?php
// A ordem da página é a do menu: a casa (o cartaz, os três capítulos e o fecho) · Montemor-o-Novo · a Nacional 2 · onde estamos ·
// antes de chegar · quem já ficou · passear pelo Monte (a galeria, curta). Os contactos fecham a página.
// Composição da versão 3 (16/11/2026), feita com o Lovable a pedido do Diogo: cada capítulo tem abertura própria. Versão 6
// (19/11/2026): a galeria passou para antes dos contactos (Diogo, nota 3: «no fim antes dos contactos?»; «propõe na próxima versão»).
require __DIR__ . '/partes/casa.php';
require __DIR__ . '/partes/momentos.php';
require __DIR__ . '/partes/regua.php';
require __DIR__ . '/partes/montemor.php';
require __DIR__ . '/partes/nacional2.php';
require __DIR__ . '/partes/onde.php';
require __DIR__ . '/partes/antes.php';
require __DIR__ . '/partes/avaliacoes.php';
require __DIR__ . '/partes/galeria.php';
?>
</main>
<?php
require __DIR__ . '/partes/contactos.php';
require __DIR__ . '/partes/dock.php';
?>

<script src="<?= e($B) ?>assets/js/site.js?v=<?= e($versao) ?>" defer></script>
</body>
</html>
