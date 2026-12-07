<?php
// A chave da porta dos pedidos (#191), do lado do servidor: lê a chave que a APP criou e escreve-a no config.php do SITE.
// Corre NO SERVIDOR, mandado pelo workflow «Deploy do site» (ssh … "php -- <pasta do site> <pasta da app>" < este ficheiro).
// A chave nunca sai do servidor: não passa pelo GitHub, não aparece em nenhum registo e este guião nunca a escreve no ecrã.
// Onde a app a tem: config.php → 'site_chave' (se alguém a pôs à mão) ou privado/site_chave.php (criada pela app na primeira
// visita do site ao calendário). Sem chave na app, o site fica como está (os pedidos seguem por email, como antes).
// Sai com 0 e uma frase a dizer o que fez; só sai com 1 se ia deixar o config.php do site estragado (e nesse caso não lhe toca).
// Com o endereço da app (3.º argumento), confere no fim que a app aceita a chave E que já consegue guardar pedidos: faz-lhe um
// pedido que nunca pode ser aceite (datas de 2020). Com a chave errada a app recusa-o logo (401); com a chave certa procura-o na
// tabela dos pedidos e só depois o recusa por ser no passado (409 «passado»): se a tabela ainda não existir (falta aplicar o SQL em
// … → Dados técnicos → Versão → «Aplicar»), responde 503. Não fica nenhum pedido guardado; no caso do 503 a app escreve uma linha
// no registo de erros dela, e mais nada. (Até 7/12/2026 a conferência era um pedido vazio, que a app recusava por falta de campos
// antes de tocar na tabela: dizia «a postos» mesmo com o SQL por aplicar.)
declare(strict_types=1);

$site = rtrim((string)($argv[1] ?? ''), '/');
$app = rtrim((string)($argv[2] ?? ''), '/');
$appUrl = rtrim((string)($argv[3] ?? ''), '/');

/** Pergunta à app se aceita a chave e se já guarda pedidos (um pedido com datas de 2020: 409 «passado» = tudo a postos). Nunca escreve a chave. */
function conferir_na_app(string $appUrl, string $chave): void
{
    if ($appUrl === '' || !preg_match('#^https?://#', $appUrl)) return;
    $corpo = json_encode(['pedido_id' => '00000000-0000-4000-8000-000000000000', 'nome' => 'Conferência do envio do site', 'email' => 'conferencia@montecasabranca.pt',
        'entrada' => '2020-01-06', 'saida' => '2020-01-08', 'pax' => 2, 'lingua' => 'pt', 'origem' => 'conferencia']);
    $ctx = stream_context_create(['http' => ['method' => 'POST', 'header' => "Content-Type: application/json\r\nX-Site-Chave: {$chave}\r\n", 'content' => $corpo, 'timeout' => 10, 'ignore_errors' => true]]);
    $r = @file_get_contents($appUrl . '/site_prereserva.php', false, $ctx);
    $cod = 0;
    foreach ($http_response_header ?? [] as $h) if (preg_match('#^HTTP/\S+\s+(\d{3})#', $h, $m)) $cod = (int)$m[1];
    $j = is_string($r) ? json_decode($r, true) : null;
    $erro = is_array($j) ? (string)($j['erro'] ?? '') : '';
    if ($cod === 409 && $erro === 'passado') echo "chave: a app aceita a chave do site e já guarda pedidos (porta dos pedidos a postos)\n";
    elseif ($cod === 401) echo "chave: ATENÇÃO, a app recusou a chave do site (HTTP 401)\n";
    elseif ($cod === 404) echo "chave: a app ainda não tem a porta dos pedidos (HTTP 404): falta o envio da app\n";
    elseif ($cod === 503) echo "chave: a app aceita a chave mas AINDA NÃO GUARDA PEDIDOS (HTTP 503): falta aplicar o SQL na app, em … → Dados técnicos → Versão → «Aplicar»; até lá os pedidos do site seguem por email\n";
    elseif ($cod === 429) echo "chave: a app aceita a chave e já guarda pedidos (respondeu com o limite de pedidos do dia, HTTP 429)\n";
    else echo "chave: a app respondeu HTTP {$cod}" . ($erro !== '' ? " ({$erro})" : '') . " ao pedido de conferência\n";
}
if ($site === '' || $app === '') { echo "chave: faltam as pastas (site e app)\n"; exit(1); }
$cfg = $site . '/config.php';
if (!is_file($cfg)) { echo "chave: o site ainda não tem config.php; fica para o próximo envio\n"; exit(0); }

$chave = '';
$daApp = is_file($app . '/config.php') ? (string)@file_get_contents($app . '/config.php') : '';
$daApp = (string)preg_replace('/^\s*(\/\/|#).*$/m', '', $daApp);          // as linhas comentadas não contam
if (preg_match("/['\"]site_chave['\"]\s*=>\s*['\"]([^'\"]{16,128})['\"]/", $daApp, $m)) $chave = $m[1];
if ($chave === '') {
    $f = $app . '/privado/site_chave.php';
    if (is_file($f) && preg_match("/'([0-9a-f]{64})'/", (string)@file_get_contents($f), $m)) $chave = $m[1];
}
if ($chave === '') { echo "chave: a app ainda não tem a chave da porta dos pedidos (as portas do site ainda não estão instaladas, ou o site ainda não pediu o calendário); o site fica sem chave\n"; exit(0); }
if (!preg_match('/^[A-Za-z0-9_.-]{16,128}$/', $chave)) { echo "chave: a chave da app tem caracteres que não se esperam; o site fica como está\n"; exit(0); }

$texto = (string)file_get_contents($cfg);
if (preg_match("/'SITE_CHAVE'\s*=>\s*'" . preg_quote($chave, '/') . "'/", $texto)) { echo "chave: o site já tem a chave da app\n"; conferir_na_app($appUrl, $chave); exit(0); }
$novo = preg_replace("/'SITE_CHAVE'\s*=>\s*'[^']*'/", "'SITE_CHAVE' => '" . $chave . "'", $texto, 1, $trocas);
if ($trocas !== 1 || !is_string($novo)) { echo "chave: o config.php do site não tem a linha 'SITE_CHAVE'; fica como está (volta a escrever a configuração com reescrever_config)\n"; exit(0); }

// Escreve ao lado, confere que é PHP válido e que devolve a configuração, e só então troca (se algo falhar, o config.php fica como estava).
// O ficheiro de passagem fica na cache do site, que o Apache nunca serve (a chave não pode estar à vista nem por um instante).
$pasta = $site . '/cache';
if (!is_dir($pasta)) @mkdir($pasta, 0775, true);
if (!is_file($pasta . '/.htaccess')) @file_put_contents($pasta . '/.htaccess', "Require all denied\n");
$tmp = $pasta . '/config.novo.' . getmypid() . '.php';
if (@file_put_contents($tmp, $novo, LOCK_EX) === false) { echo "chave: não consegui escrever ao lado do config.php\n"; exit(1); }
@chmod($tmp, 0640);
$ok = false;
try { $c = (static fn(string $f) => require $f)($tmp); $ok = is_array($c) && ($c['SITE_CHAVE'] ?? '') === $chave && !empty($c['SITE_URL']); } catch (Throwable $e) { $ok = false; }
if (!$ok) { @unlink($tmp); echo "chave: o config.php novo não ficou como devia; o do site fica como estava\n"; exit(1); }
if (!@rename($tmp, $cfg)) { @unlink($tmp); echo "chave: não consegui trocar o config.php do site\n"; exit(1); }
if (function_exists('opcache_invalidate')) @opcache_invalidate($cfg, true);
echo "chave: a chave da app ficou escrita no config.php do site (os pedidos de datas passam a entrar na app)\n";
conferir_na_app($appUrl, $chave);
exit(0);
