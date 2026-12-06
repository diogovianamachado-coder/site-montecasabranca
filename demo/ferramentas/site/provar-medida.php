<?php
// Prova do contador do site (site/inc/medida.php), sem servidor nem browser: visitas inventadas, com os totais conferidos um a um.
// Uso: php demo/ferramentas/site/provar-medida.php [endereço de uma app de ensaio que receba os totais]
// Monta uma cópia de site/inc numa pasta temporária com a sua própria configuração (a cache é dela: não toca em mais nada).
declare(strict_types=1);

$raiz = dirname(__DIR__, 3);
$tmp = sys_get_temp_dir() . '/provar-medida-' . getmypid();
@mkdir($tmp . '/inc', 0775, true); @mkdir($tmp . '/cache', 0775, true);
foreach (glob($raiz . '/site/inc/*.php') as $f) copy($f, $tmp . '/inc/' . basename($f));
$app = $argv[1] ?? 'http://127.0.0.1:9';      // por omissão uma porta fechada: a entrega tem de falhar depressa e sem estragar nada
file_put_contents($tmp . '/config.php', "<?php\nreturn ['SITE_URL' => 'https://novo.montecasabranca.pt', 'APP_URL' => " . var_export($app, true)
    . ", 'SITE_CHAVE' => 'chave-de-ensaio', 'OCUPACAO_EXEMPLO' => false, 'CACHE_DIR' => __DIR__ . '/cache', 'LINGUA' => 'pt'];\n");
require $tmp . '/inc/util.php';
require $tmp . '/inc/medida.php';

$n = 0; $falhas = [];
function certo(bool $ok, string $o_que, $visto = null): void
{
    global $n, $falhas; $n++;
    if (!$ok) $falhas[] = $o_que . ($visto !== null ? ' · visto: ' . json_encode($visto, JSON_UNESCAPED_UNICODE) : '');
}

$IPHONE = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.1 Mobile/15E148 Safari/604.1';
$INSTA  = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 Instagram 350.0.0.20.108 (iPhone15,3; iOS 18_1; pt_PT; pt; scale=3.00; 1290x2796; 600000000)';
$ANDROID = 'Mozilla/5.0 (Linux; Android 14; SM-S911B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Mobile Safari/537.36';
$TABLET = 'Mozilla/5.0 (Linux; Android 13; SM-X200) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';
$WINDOWS = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36 Edg/131.0.0.0';
$MAC = 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.1 Safari/605.1.15';
$FIREFOX = 'Mozilla/5.0 (X11; Linux x86_64; rv:133.0) Gecko/20100101 Firefox/133.0';
$CUBOT = 'Mozilla/5.0 (Linux; Android 12; CUBOT NOTE 30) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Mobile Safari/537.36';

// ---- 1. robôs
$robos = [
    ['Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.2; +https://openai.com/gptbot)', ['ia', 'GPTBot']],
    ['Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko); compatible; ChatGPT-User/1.0; +https://openai.com/bot', ['ia', 'ChatGPT-User']],
    ['Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; ClaudeBot/1.0; +claudebot@anthropic.com)', ['ia', 'ClaudeBot']],
    ['Mozilla/5.0 (compatible; PerplexityBot/1.0; +https://perplexity.ai/perplexitybot)', ['ia', 'PerplexityBot']],
    ['Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)', ['pesquisa', 'Googlebot']],
    ['Mozilla/5.0 (compatible; bingbot/2.0; +http://www.bing.com/bingbot.htm)', ['pesquisa', 'bingbot']],
    ['Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.4 Safari/605.1.15 (Applebot/0.1; +http://www.apple.com/go/applebot)', ['pesquisa', 'Applebot']],
    ['WhatsApp/2.23.20.0 A', ['partilhas', 'WhatsApp']],
    ['facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)', ['partilhas', 'facebookexternalhit']],
    ['curl/8.5.0', ['outros', 'outros']],
    ['Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/131.0.0.0 Safari/537.36', ['outros', 'outros']],
    ['python-requests/2.32.3', ['outros', 'outros']],
    ['', ['outros', 'sem nome']],
    ['AlgumaCoisa/1.0', ['outros', 'outros']],
];
foreach ($robos as [$ua, $esperado]) certo(Medida::robo($ua) === $esperado, 'robô: ' . substr($ua, 0, 50), Medida::robo($ua));
foreach ([$IPHONE, $INSTA, $ANDROID, $TABLET, $WINDOWS, $MAC, $FIREFOX, $CUBOT] as $ua) certo(Medida::robo($ua) === null, 'uma pessoa não é um robô: ' . substr($ua, 13, 40), Medida::robo($ua));

// ---- 2. aparelhos
$ap = [
    [$IPHONE, false, ['telemovel', 'iOS', 'Safari']], [$INSTA, false, ['telemovel', 'iOS', 'Instagram (app)']], [$ANDROID, false, ['telemovel', 'Android', 'Chrome']],
    [$TABLET, false, ['tablet', 'Android', 'Chrome']], [$WINDOWS, false, ['computador', 'Windows', 'Edge']], [$MAC, false, ['computador', 'macOS', 'Safari']],
    [$MAC, true, ['tablet', 'iPadOS', 'Safari']], [$FIREFOX, false, ['computador', 'Linux', 'Firefox']],
];
foreach ($ap as [$ua, $toque, $esperado]) certo(Medida::aparelho($ua, $toque) === $esperado, 'aparelho: ' . implode(' · ', $esperado), Medida::aparelho($ua, $toque));

// ---- 3. de onde vêm
$meu = ['novo.montecasabranca.pt'];
$or = [
    ['www.google.pt', [], 'Safari', ['pesquisa', 'Google']], ['google.com', [], 'Chrome', ['pesquisa', 'Google']], ['www.bing.com', [], 'Edge', ['pesquisa', 'Bing']],
    ['chatgpt.com', [], 'Chrome', ['ia', 'ChatGPT']], ['www.perplexity.ai', [], 'Chrome', ['ia', 'Perplexity']], ['gemini.google.com', [], 'Chrome', ['ia', 'Gemini']],
    ['copilot.microsoft.com', [], 'Edge', ['ia', 'Copilot']], ['claude.ai', [], 'Chrome', ['ia', 'Claude']],
    ['l.instagram.com', [], 'Safari', ['social', 'Instagram']], ['m.facebook.com', [], 'Chrome', ['social', 'Facebook']], ['linktr.ee', [], 'Safari', ['linktree', 'Linktree']],
    ['www.visitmontemornovo.com', [], 'Chrome', ['turismo', 'Visit Montemor-o-Novo']], ['mail.google.com', [], 'Chrome', ['email', 'Gmail']],
    ['www.airbnb.pt', [], 'Chrome', ['plataformas', 'Airbnb']], ['www.booking.com', [], 'Chrome', ['plataformas', 'Booking']],
    ['blogdeviagens.pt', [], 'Chrome', ['sites', 'blogdeviagens.pt']], ['www.blogdeviagens.pt', [], 'Chrome', ['sites', 'blogdeviagens.pt']],
    ['', [], 'Safari', ['direto', 'Direto']], ['', [], 'Instagram (app)', ['social', 'Instagram']], ['novo.montecasabranca.pt', [], 'Safari', ['direto', 'Direto']],
    ['', ['s' => 'instagram', 'm' => 'social', 'c' => 'bio'], 'Safari', ['social', 'Instagram']], ['', ['s' => 'google', 'm' => 'cpc'], 'Chrome', ['anuncios', 'Google']],
    ['', ['s' => 'newsletter', 'm' => 'email'], 'Chrome', ['email', 'newsletter']], ['', ['s' => 'cartao-de-visita'], 'Safari', ['campanha', 'cartao-de-visita']],
    ['www.google.pt', ['s' => 'linktree'], 'Safari', ['linktree', 'Linktree']],
];
foreach ($or as [$host, $utm, $br, $esperado]) certo(Medida::origem($host, $utm, $br, $meu) === $esperado, 'origem: ' . ($host ?: json_encode($utm)) . ' → ' . implode(' · ', $esperado), Medida::origem($host, $utm, $br, $meu));

// ---- 4. visitas inventadas (num dia fixo, para as horas e as sessões serem sempre as mesmas)
$dia = '2027-03-10';
$t0 = (new DateTimeImmutable($dia . ' 10:15:00', new DateTimeZone('Europe/Lisbon')))->getTimestamp();
$srv = fn(string $ip, string $ua) => ['HTTP_USER_AGENT' => $ua, 'REMOTE_ADDR' => $ip, 'HTTP_HOST' => 'novo.montecasabranca.pt'];
$A = $srv('1.1.1.1', $IPHONE); $B = $srv('2.2.2.2', $WINDOWS); $C = $srv('3.3.3.3', $INSTA);
// A: chega do Google à página portuguesa, lê, abre as datas, vê um valor e pede; três resumos, cada um com tudo até aí
$a1 = ['v' => 'aaaaaaaaaaaaaaaa', 'l' => 'pt', 'o' => 'www.google.pt', 'q' => [], 'z' => 'Europe/Lisbon', 'n' => 'pt-PT', 'w' => 390, 'tq' => 1];
certo(Medida::registar($a1 + ['d' => 5, 'r' => 10, 's' => ['inicio'], 'x' => 'inicio', 'e' => []], $A, $t0) === 'ok', 'A: primeiro resumo');
certo(Medida::registar($a1 + ['d' => 40, 'r' => 60, 's' => ['inicio', 'a-casa', 'por-fora'], 'x' => 'por-fora', 'e' => ['datas' => 1, 'preco' => 2], 'p' => ['m' => '2027-05', 'n' => 3, 'x' => 6]], $A, $t0 + 40) === 'ok', 'A: segundo resumo');
certo(Medida::registar($a1 + ['d' => 95, 'r' => 100, 's' => ['inicio', 'a-casa', 'por-fora', 'galeria', 'contactos'], 'x' => 'contactos', 'e' => ['datas' => 1, 'preco' => 2, 'pediu' => 1, 'foto' => 3], 'p' => ['m' => '2027-05', 'n' => 3, 'x' => 6]], $A, $t0 + 100) === 'ok', 'A: terceiro resumo');
// um resumo atrasado, mais pequeno do que o último: não pode fazer os totais andar para trás
certo(Medida::registar($a1 + ['d' => 20, 'r' => 30, 's' => ['inicio', 'a-casa'], 'x' => 'a-casa', 'e' => ['datas' => 1]], $A, $t0 + 101) === 'ok', 'A: resumo atrasado');
// A abre a página inglesa dois minutos depois (a mesma visita)
certo(Medida::registar(['v' => 'bbbbbbbbbbbbbbbb', 'l' => 'en', 'o' => '', 'z' => 'Europe/Lisbon', 'n' => 'pt-PT', 'tq' => 1, 'd' => 20, 'r' => 40, 's' => ['inicio', 'a-casa'], 'x' => 'a-casa', 'e' => ['lingua' => 1]], $A, $t0 + 220) === 'ok', 'A: página inglesa');
// B: entra direto, vê três segundos e sai (um «salto»)
certo(Medida::registar(['v' => 'cccccccccccccccc', 'l' => 'pt', 'o' => '', 'z' => 'Europe/Paris', 'n' => 'fr-FR', 'd' => 3, 'r' => 5, 's' => ['inicio'], 'x' => 'inicio', 'e' => []], $B, $t0 + 3600) === 'ok', 'B: um salto');
// C: vem do Instagram (a aplicação não diz de onde; o endereço traz a campanha), vê a casa e toca no WhatsApp
certo(Medida::registar(['v' => 'dddddddddddddddd', 'l' => 'pt', 'o' => '', 'q' => ['s' => 'Instagram', 'm' => 'Social', 'c' => 'Bio <script>'], 'z' => 'America/New_York', 'n' => 'en-US', 'tq' => 1, 'd' => 70, 'r' => 80,
    's' => ['inicio', 'a-casa', 'por-fora', 'sem-pressa', 'coisa-inventada'], 'x' => 'sem-pressa', 'e' => ['whatsapp' => 1, 'inventado' => 5, 'menu' => 2]], $C, $t0 + 7 * 3600) === 'ok', 'C: Instagram e WhatsApp');
// A volta três horas depois (outra visita, o mesmo visitante)
certo(Medida::registar(['v' => 'eeeeeeeeeeeeeeee', 'l' => 'pt', 'o' => '', 'z' => 'Europe/Lisbon', 'n' => 'pt-PT', 'tq' => 1, 'd' => 12, 'r' => 20, 's' => ['inicio'], 'x' => 'inicio', 'e' => ['datas' => 1]], $A, $t0 + 3 * 3600) === 'ok', 'A: volta três horas depois');
// o que não entra
certo(Medida::registar(['v' => 'ffffffffffffffff', 'l' => 'pt', 'd' => 50], ['HTTP_USER_AGENT' => 'Mozilla/5.0 (X11; Linux x86_64) HeadlessChrome/131.0.0.0 Safari/537.36', 'REMOTE_ADDR' => '9.9.9.9'], $t0) === 'robo', 'um robô que corre JavaScript não é uma visita');
certo(Medida::registar(['v' => 'não é um número', 'l' => 'pt'], $A, $t0) === 'recusado', 'um resumo sem número de página é recusado');
certo(Medida::registar([], $A, $t0) === 'recusado', 'um resumo vazio é recusado');

// os robôs e o pedido aceite escrevem no dia de hoje: para a prova, as linhas vão à mão para o dia inventado
$f = Medida::pasta() . "/$dia.jsonl";
foreach ([['ia', 'GPTBot'], ['ia', 'GPTBot'], ['ia', 'ClaudeBot'], ['pesquisa', 'Googlebot'], ['partilhas', 'WhatsApp'], ['outros', 'outros']] as [$g, $nome])
    file_put_contents($f, json_encode(['k' => 'r', 't' => $t0, 'g' => $g, 'n' => $nome, 'l' => 'pt']) . "\n", FILE_APPEND);
file_put_contents($f, json_encode(['k' => 'p', 't' => $t0 + 100, 'l' => 'pt']) . "\n", FILE_APPEND);
file_put_contents($f, "isto não é JSON\n", FILE_APPEND);

$T = Medida::agregar($dia);
$ver = function (string $caminho, $esperado) use ($T) {
    $x = $T; foreach (explode('.', $caminho) as $k) $x = is_array($x) && array_key_exists($k, $x) ? $x[$k] : null;
    certo($x === $esperado, "total «{$caminho}»: esperado " . json_encode($esperado, JSON_UNESCAPED_UNICODE), $x);
};
$ver('v', 1); $ver('dia', $dia);
$ver('visitas', 4); $ver('visitantes', 3); $ver('paginas', 5);
$ver('lingua', ['pt' => 4]);
$ver('canal', ['pesquisa' => 1, 'direto' => 2, 'social' => 1]);
$ver('origem', ['Direto' => 2, 'Google' => 1, 'Instagram' => 1]);
$ver('campanhas', ['Instagram / bio script' => 1]);
$ver('pais', ['PT' => 2, 'FR' => 1, 'US' => 1]);
$ver('aparelho', ['telemovel' => 3, 'computador' => 1]);
$ver('sistema', ['iOS' => 3, 'Windows' => 1]);
$ver('navegador', ['Safari' => 2, 'Edge' => 1, 'Instagram (app)' => 1]);
$ver('lingua_browser', ['pt' => 2, 'fr' => 1, 'en' => 1]);
$ver('horas.10', 1); $ver('horas.11', 1); $ver('horas.13', 1); $ver('horas.17', 1);
$ver('tempo.soma', 95 + 20 + 3 + 70 + 12); $ver('tempo.media', 50); $ver('tempo.mediana', 41);
$ver('tempo.faixas', ['ate10' => 1, 'ate30' => 1, 'ate60' => 0, 'ate180' => 2, 'mais' => 0]);
$ver('rolagem', ['25' => 2, '50' => 2, '75' => 2, '100' => 1]);
$ver('saltos', 1);
$ver('seccoes', ['inicio' => 4, 'a-casa' => 2, 'por-fora' => 2, 'galeria' => 1, 'contactos' => 1, 'sem-pressa' => 1]);
$ver('saida', ['a-casa' => 1, 'inicio' => 2, 'sem-pressa' => 1]);
$ver('funil', ['visitas' => 4, 'datas' => 2, 'preco' => 1, 'pediu' => 1]);
$ver('contactos', ['pediu' => 1, 'whatsapp' => 1]); $ver('com_contacto', 2);
$ver('acoes', ['foto' => 1, 'lingua' => 1, 'menu' => 1]);
$ver('procura', ['2027-05' => 1]); $ver('noites', ['soma' => 3, 'n' => 1]); $ver('pessoas', ['soma' => 6, 'n' => 1]);
$ver('pedidos', 1);
$ver('robos', ['ia' => ['GPTBot' => 2, 'ClaudeBot' => 1], 'pesquisa' => ['Googlebot' => 1], 'partilhas' => ['WhatsApp' => 1], 'outros' => 1]);

// ---- 5. o que fica escrito não identifica ninguém
$bruto = (string)file_get_contents($f);
foreach (['1.1.1.1', '2.2.2.2', '3.3.3.3', 'Mozilla', 'iPhone OS', 'Europe/Lisbon', 'America/New_York', 'google.pt', '<script>'] as $x) certo(!str_contains($bruto, $x), "o ficheiro do dia não pode ter «{$x}»");
$linha = json_decode(strtok($bruto, "\n"), true);
certo(is_array($linha) && preg_match('/^[0-9a-f]{12}$/', (string)($linha['u'] ?? '')) === 1, 'o visitante é um número de 12 letras e algarismos', $linha['u'] ?? null);
certo(array_keys($linha) === ['k', 't', 'v', 'u', 'l', 'c', 'o', 'p', 'a', 's', 'b', 'n', 'd', 'r', 'sec', 'x', 'e'], 'os campos de uma linha de visita são os esperados', array_keys($linha));
$sais = glob(Medida::pasta() . '/sal-*.txt');
certo(count($sais) === 1 && basename($sais[0]) === "sal-$dia.txt", 'há um só sal, o do dia', array_map('basename', $sais));
// o mesmo visitante noutro dia tem outro número (o sal muda e o de ontem apaga-se)
Medida::registar(['v' => '1111111111111111', 'l' => 'pt', 'd' => 1], $A, $t0 + 86400);
$outro = json_decode((string)file_get_contents(Medida::pasta() . '/2027-03-11.jsonl'), true);
certo(is_array($outro) && $outro['u'] !== $linha['u'], 'no dia seguinte o mesmo visitante tem outro número');
$sais = glob(Medida::pasta() . '/sal-*.txt');
certo(count($sais) === 1 && basename($sais[0]) === 'sal-2027-03-11.txt', 'o sal do dia anterior foi apagado', array_map('basename', $sais));
certo(is_file(dirname(Medida::pasta()) . '/.htaccess'), 'a pasta da cache tem o .htaccess que a fecha');
certo(Medida::sitio() === 'novo', 'o sítio é «novo» quando o endereço é o do ensaio', Medida::sitio());

// ---- 5b. o endereço de quem visita: o do pedido; por uma máquina intermédia do alojamento, o que ela acrescentou no fim
$ip = static fn(array $s): array => mcb_ip($s);
certo($ip(['REMOTE_ADDR' => '85.240.1.2']) === ['85.240.1.2', 'direta'], 'pedido direto: vale o endereço de quem pede', $ip(['REMOTE_ADDR' => '85.240.1.2']));
certo($ip(['REMOTE_ADDR' => '85.240.1.2', 'HTTP_X_FORWARDED_FOR' => '9.9.9.9']) === ['85.240.1.2', 'direta'], 'pedido direto: um X-Forwarded-For escrito pelo visitante não conta');
certo($ip(['REMOTE_ADDR' => '10.0.0.5', 'HTTP_X_FORWARDED_FOR' => '85.240.1.2']) === ['85.240.1.2', 'intermedia'], 'por uma máquina do alojamento: vale o endereço que ela acrescentou');
certo($ip(['REMOTE_ADDR' => '127.0.0.1', 'HTTP_X_FORWARDED_FOR' => '9.9.9.9, 85.240.1.2']) === ['85.240.1.2', 'intermedia'], 'vale o último da lista (o que o visitante escreveu fica antes e não conta)');
certo($ip(['REMOTE_ADDR' => '10.0.0.5', 'HTTP_X_FORWARDED_FOR' => '85.240.1.2, 10.0.0.9']) === ['85.240.1.2', 'intermedia'], 'duas máquinas do alojamento em fila: o último endereço público');
certo($ip(['REMOTE_ADDR' => '10.0.0.5', 'HTTP_X_FORWARDED_FOR' => 'lixo, <script>', 'HTTP_X_REAL_IP' => '2001:8a0:1::7']) === ['2001:8a0:1::7', 'intermedia'], 'sem lista válida: o X-Real-IP (também em IPv6)');
certo($ip(['REMOTE_ADDR' => '::1']) === ['::1', 'direta'], 'rede local sem mais nada: o próprio endereço');
certo($ip([]) === ['', 'sem-ip'], 'sem endereço nenhum');
// dois telemóveis iguais, atrás da mesma máquina do alojamento, são dois visitantes (e o mesmo telemóvel é sempre o mesmo)
$dia5b = '2027-03-12'; $t5b = strtotime('2027-03-12 10:00:00 Europe/Lisbon');
Medida::registar(['v' => 'aaaaaaaaaaaaaaa1', 'l' => 'pt', 'd' => 3], ['REMOTE_ADDR' => '10.0.0.5', 'HTTP_X_FORWARDED_FOR' => '85.240.1.2', 'HTTP_USER_AGENT' => $IPHONE], $t5b);
Medida::registar(['v' => 'aaaaaaaaaaaaaaa2', 'l' => 'pt', 'd' => 3], ['REMOTE_ADDR' => '10.0.0.5', 'HTTP_X_FORWARDED_FOR' => '85.240.7.7', 'HTTP_USER_AGENT' => $IPHONE], $t5b + 60);
Medida::registar(['v' => 'aaaaaaaaaaaaaaa3', 'l' => 'pt', 'd' => 3], ['REMOTE_ADDR' => '10.0.0.5', 'HTTP_X_FORWARDED_FOR' => '85.240.1.2', 'HTTP_USER_AGENT' => $IPHONE], $t5b + 120);
$T5b = Medida::agregar($dia5b);
certo(($T5b['visitantes'] ?? 0) === 2 && ($T5b['visitas'] ?? 0) === 2 && ($T5b['paginas'] ?? 0) === 3, 'atrás de uma máquina intermédia: dois telemóveis iguais são dois visitantes; o mesmo, um só', ['visitantes' => $T5b['visitantes'] ?? null, 'visitas' => $T5b['visitas'] ?? null, 'paginas' => $T5b['paginas'] ?? null]);
certo(!str_contains((string)file_get_contents(Medida::pasta() . "/$dia5b.jsonl"), '85.240.'), 'o endereço que veio no X-Forwarded-For também não fica escrito');

// ---- 6. a entrega à app
$r = Medida::entregar(true);
if ($app === 'http://127.0.0.1:9') {
    certo($r === 'falhou', 'sem app, a entrega falha sem estragar nada', $r);
    certo(Medida::entregar() === 'cedo', 'depois de falhar, só volta a tentar passados dez minutos', null);
    certo(is_file($f), 'os dias por entregar continuam guardados');
} else {
    certo($r === 'ok', 'com a app de ensaio, a entrega é aceite', $r);
    $e = json_decode((string)file_get_contents(Medida::pasta() . '/entregue.json'), true);
    certo(!empty($e['dias'][$dia]) && !empty($e['dias']['2027-03-11']), 'os dias fechados ficam marcados como entregues', $e);
    certo(Medida::entregar() === 'cedo', 'a entrega seguinte é só daqui a uma hora');
}

// arrumar
foreach (array_merge(glob($tmp . '/cache/medida/*') ?: [], glob($tmp . '/cache/.htaccess') ?: [], glob($tmp . '/cache/*') ?: [], glob($tmp . '/inc/*') ?: [], [$tmp . '/config.php']) as $x) if (is_file($x)) @unlink($x);
@rmdir($tmp . '/cache/medida'); @rmdir($tmp . '/cache'); @rmdir($tmp . '/inc'); @rmdir($tmp);

if ($falhas) { echo "FALHOU ({$n} verificações, " . count($falhas) . " erradas):\n  " . implode("\n  ", $falhas) . "\n"; exit(1); }
echo "contador do site: TUDO CERTO · {$n} verificações\n";
