<?php
// Pedido de datas: o browser chama este ficheiro (mesmo domínio); este chama a porta #191 da app com a chave X-Site-Chave.
// A chave só existe em config.php, no servidor (o envio do site vai buscá-la à app, no próprio servidor). Sem app ou sem chave, o
// pedido não se perde: fica em cache/pedidos.log, segue por email para o Diogo e o visitante recebe a indicação de contactar por
// WhatsApp/email. Na app, um pedido não é uma reserva nem segura datas: fica em Avisos → «Pedidos do site» até o Diogo decidir.
declare(strict_types=1);
require_once __DIR__ . '/../inc/util.php';
require_once __DIR__ . '/../inc/tarifas.php';
require_once __DIR__ . '/../inc/medida.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') json_saida(['ok' => false, 'erro' => 'metodo', 'mensagem' => 'Método não permitido.'], 405);

$cfg = mcb_config();
$in = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($in)) json_saida(['ok' => false, 'erro' => 'corpo', 'mensagem' => 'Pedido inválido.'], 400);

$limpa = fn($k, $max) => mb_substr(trim(strip_tags((string)($in[$k] ?? ''))), 0, $max);
// Os campos de uma linha só (tudo menos a mensagem) ficam sem quebras de linha nem outros caracteres de controlo.
$linha1 = fn($k, $max) => mb_substr(trim((string)preg_replace('/[\x00-\x1F\x7F]+/', ' ', strip_tags((string)($in[$k] ?? '')))), 0, $max);
$nome = $linha1('nome', 120); $email = $linha1('email', 160); $telefone = $linha1('telefone', 40); $mensagem = $limpa('mensagem', 1500);
$entrada = $linha1('entrada', 10); $saida = $linha1('saida', 10); $pax = max(1, min(20, (int)($in['pax'] ?? 0)));
$armadilha = (string)($in['armadilha'] ?? '');
$segundos = isset($in['segundos_a_preencher']) ? (int)$in['segundos_a_preencher'] : null;
$lingua = (string)($in['lingua'] ?? 'pt');
if (!in_array($lingua, ['pt', 'en'], true)) $lingua = 'pt';
// As respostas a quem pede, na língua da página (versão 10). O aviso por email ao Diogo é sempre em português.
Tarifas::lingua($lingua);
$T = [
    'faltam'   => ['Faltam dados: {campos}.', 'Missing: {campos}.'],
    'campos'   => ['nome' => ['nome', 'name'], 'email' => ['email', 'email'], 'datas' => ['datas', 'dates']],
    'recebido' => ['Recebemos o vosso pedido.', 'We have received your request.'],
    'recebido_para' => ['Recebemos o vosso pedido para {periodo}{codigo}. O Diogo responde em breve por WhatsApp ou email.', 'We have received your request for {periodo}{codigo}. Diogo will reply soon by WhatsApp or email.'],
    'codigo'   => [' (n.º {n})', ' (no. {n})'],
    'preco'    => ['O valor atualizado para estas datas é {valor}. Confirmam?', 'The updated price for these dates is {valor}. Do you confirm?'],
    'ocupado'  => ['Estas datas deixaram de estar livres. Experimentem outras ou falem connosco.', 'These dates are no longer free. Try others or get in touch.'],
    'limite'   => ['Recebemos vários pedidos deste endereço; tentem mais tarde ou falem connosco pelo WhatsApp.', 'We have received several requests from this address; try again later or talk to us on WhatsApp.'],
    'falhou'   => ['Não foi possível registar o pedido.', 'We could not register your request.'],
    'sem_app'  => ['Anotámos o pedido para {periodo}, mas não foi possível registá-lo na agenda.', 'We have noted your request for {periodo}, but could not add it to the calendar.'],
];
$t = function (string $k, array $v = []) use ($T, $lingua): string {
    $s = $T[$k][$lingua === 'en' ? 1 : 0];
    foreach ($v as $a => $b) $s = str_replace('{' . $a . '}', (string)$b, $s);
    return $s;
};
// G: o pedido_id só é aceite se for um UUID; senão gera-se aqui.
$pedidoId = (string)($in['pedido_id'] ?? '');
if (!preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $pedidoId)) $pedidoId = sprintf('%08x-%04x-4%03x-%04x-%012x', mt_rand(0, 0xffffffff), mt_rand(0, 0xffff), mt_rand(0, 0xfff), mt_rand(0x8000, 0xbfff), mt_rand(0, 0xffffffffffff));

$faltam = [];
if ($nome === '') $faltam[] = 'nome';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $faltam[] = 'email';
if (!Tarifas::isoValido($entrada) || !Tarifas::isoValido($saida) || $saida <= $entrada) $faltam[] = 'datas';
if ($faltam) json_saida(['ok' => false, 'erro' => 'campos', 'campos' => $faltam, 'mensagem' => $t('faltam', ['campos' => implode(', ', array_map(fn($c) => $T['campos'][$c][$lingua === 'en' ? 1 : 0], $faltam))])], 422);

// Robôs: campo escondido preenchido ou formulário submetido em menos de 5 s → resposta "ok" falsa, nada registado.
if ($armadilha !== '' || ($segundos !== null && $segundos < 5)) json_saida(['ok' => true, 'estado' => 'pedido recebido', 'mensagem' => $t('recebido')], 200);

$pedido = [
    'pedido_id' => $pedidoId,
    'nome' => $nome, 'email' => $email, 'telefone' => $telefone ?: null, 'entrada' => $entrada, 'saida' => $saida, 'pax' => $pax,
    'mensagem' => $mensagem ?: null, 'preco_mostrado' => isset($in['preco_mostrado']) ? round((float)$in['preco_mostrado'], 2) : null,
    'lingua' => $lingua,
    'origem' => preg_replace('/[^a-z_-]/', '', (string)($in['origem'] ?? 'site')) ?: 'site',
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '', 'segundos_a_preencher' => $segundos, 'armadilha' => '',
];
if (!empty($in['confirmo_preco'])) $pedido['confirmo_preco'] = true;

$periodoPt = (new DateTimeImmutable($entrada))->format('j/n') . '–' . (new DateTimeImmutable($saida))->format('j/n/Y');
$periodo = $lingua === 'en' ? (new DateTimeImmutable($entrada))->format('j M') . ' – ' . (new DateTimeImmutable($saida))->format('j M Y') : $periodoPt;

// A app (porta #191). Versão 12 (6/12/2026): a porta existe na app desde o #191. O pedido fica lá em «Pedidos do site», com aviso
// no telemóvel do Diogo. A app responde na língua do pedido: a mensagem dela é a que se mostra.
// Se a ligação falhar (o site sem a chave, a chave recusada, a app em baixo ou a responder com erro dela), o pedido NÃO se perde:
// fica em cache/pedidos.log e segue por email para o Diogo, com o motivo; quem pediu é convidado a falar por WhatsApp ou email.
$porque = 'o site não tem a chave da app (config.php → SITE_CHAVE)';
if (!empty($cfg['SITE_CHAVE'])) {
    [$cod, $corpo] = http_json(rtrim($cfg['APP_URL'], '/') . '/site_prereserva.php', $pedido, ['X-Site-Chave: ' . $cfg['SITE_CHAVE']], 12);
    $j = json_decode($corpo, true);
    if (is_array($j) && array_key_exists('ok', $j)) {
        if ($j['ok']) {
            // O contador: um pedido novo que a app aceitou (201; um repetido responde 200 e não conta outra vez). Conta-se aqui, no servidor.
            if ($cod === 201) Medida::pedidoAceite($lingua);
            json_saida(['ok' => true, 'codigo' => $j['codigo'] ?? null, 'estado' => $j['estado'] ?? 'pedido recebido', 'total' => $j['total'] ?? null,
                'mensagem' => (is_string($j['mensagem'] ?? null) && $j['mensagem'] !== '') ? $j['mensagem']
                    : $t('recebido_para', ['periodo' => $periodo, 'codigo' => isset($j['codigo']) ? $t('codigo', ['n' => $j['codigo']]) : ''])], 200);
        }
        $erro = (string)($j['erro'] ?? 'app');
        // O que é de quem pede (datas, valor, limite): responde-se logo, com a mensagem da app.
        if ($cod < 500 && !in_array($erro, ['chave', 'app', 'corpo', 'metodo'], true)) {
            $da_app = (is_string($j['mensagem'] ?? null) && $j['mensagem'] !== '') ? $j['mensagem'] : null;
            $msg = match ($erro) {
                'preco'   => $da_app ?? $t('preco', ['valor' => Tarifas::euros((float)($j['preco_app'] ?? 0))]),
                'ocupado' => $da_app ?? $t('ocupado'),
                'limite'  => $da_app ?? $t('limite'),
                default   => $da_app ?? $t('falhou'),
            };
            json_saida(['ok' => false, 'erro' => $erro, 'mensagem' => $msg, 'preco_app' => $j['preco_app'] ?? null, 'preco_mostrado' => $j['preco_mostrado'] ?? null], 200);
        }
        $porque = "a app respondeu «{$erro}» (HTTP {$cod})";
    } else {
        $porque = $cod === 0 ? 'a app não respondeu em 12 segundos' : "a app respondeu HTTP {$cod} sem JSON";
    }
}

// Sem app: guardar o pedido localmente (fora do GitHub; cache/ está no .gitignore) e pedir contacto direto.
$linha = json_encode(['quando' => date(DATE_ATOM), 'porque' => $porque, 'pedido' => $pedido], JSON_UNESCAPED_UNICODE) . "\n";
$dir = rtrim($cfg['CACHE_DIR'], '/');
if (!is_dir($dir)) @mkdir($dir, 0775, true);
if (!is_file($dir . '/.htaccess')) @file_put_contents($dir . '/.htaccess', "Require all denied\n");
@file_put_contents($dir . '/pedidos.log', $linha, FILE_APPEND | LOCK_EX);
// Avisar o anfitrião por email para o pedido não ficar esquecido (mail() da Amen; se falhar, fica só no log).
$para = mcb_factos()['email'] ?? 'geral@montecasabranca.pt';
$corpoMail = "Pedido pelo site que NÃO entrou na app ($porque)\n\nNome: $nome\nEmail: $email\nTelefone: $telefone\nDatas: $entrada → $saida ($pax pessoas)\nValor mostrado: " . ($pedido['preco_mostrado'] ?? '—') . "\nLíngua da página: $lingua\nMensagem: $mensagem\n";
// O remetente é sempre do domínio principal (sem «novo.» nem «www.»), e o assunto vai codificado (tem acentos).
$dominio = (string)preg_replace('/^(novo|www)\./i', '', (string)(parse_url($cfg['SITE_URL'], PHP_URL_HOST) ?: 'montecasabranca.pt'));
$assunto = "Pedido de datas · $periodoPt · $nome";
if (function_exists('mb_encode_mimeheader')) $assunto = mb_encode_mimeheader($assunto, 'UTF-8', 'B', "\r\n");
@mail($para, $assunto, $corpoMail, "From: site@{$dominio}\r\nReply-To: $email\r\nMIME-Version: 1.0\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit");
json_saida(['ok' => false, 'erro' => 'sem_app', 'mensagem' => $t('sem_app', ['periodo' => $periodo])], 200);
