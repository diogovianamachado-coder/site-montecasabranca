<?php
// O contador do site (versão 12): recebe o resumo de uma visita, mandado pelo site.js (bloco «Medição»), e guarda-o no ficheiro do
// dia (inc/medida.php). Sem cookies; o IP e a identificação do browser não ficam escritos. Responde logo, sem conteúdo: quem visita
// nunca espera por isto. De hora a hora, aproveita um destes pedidos para entregar à app os totais dos dias (só contagens).
declare(strict_types=1);
require_once __DIR__ . '/../inc/util.php';
require_once __DIR__ . '/../inc/medida.php';

// Um GET não conta nada (405). Diz só, num cabeçalho, como o servidor está a ver quem visita: «direta» (o endereço de quem pede) ou
// «intermedia» (o pedido chegou por uma máquina do alojamento e o endereço veio no X-Forwarded-For). Nunca o endereço em si.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') { http_response_code(405); header('Allow: POST'); header('X-Mcb-Rede: ' . mcb_ip($_SERVER)[1]); exit; }

$bruto = (string)file_get_contents('php://input', false, null, 0, 4096);

// Só se aceita o que vem da própria página: um pedido de outro site (ou sem a marca de «mesma origem», quando o browser a manda) é ignorado.
$anfitriao = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
$aceitar = true;
$sitio = strtolower((string)($_SERVER['HTTP_SEC_FETCH_SITE'] ?? ''));
if ($sitio !== '' && $sitio !== 'same-origin') $aceitar = false;
$origem = (string)($_SERVER['HTTP_ORIGIN'] ?? '');
if ($origem !== '' && strtolower((string)parse_url($origem, PHP_URL_HOST) . (parse_url($origem, PHP_URL_PORT) ? ':' . parse_url($origem, PHP_URL_PORT) : '')) !== $anfitriao) $aceitar = false;

// A resposta primeiro (204, sem conteúdo); o trabalho faz-se depois de ela ter saído.
http_response_code(204);
header('Cache-Control: no-store');
if (function_exists('fastcgi_finish_request')) { fastcgi_finish_request(); }
elseif (function_exists('litespeed_finish_request')) { litespeed_finish_request(); }
else { header('Content-Length: 0'); header('Connection: close'); while (ob_get_level() > 0) @ob_end_flush(); @flush(); }
ignore_user_abort(true);

if ($aceitar) {
    $in = json_decode($bruto, true);
    if (is_array($in)) Medida::registar($in, $_SERVER);
}
Medida::entregar();
