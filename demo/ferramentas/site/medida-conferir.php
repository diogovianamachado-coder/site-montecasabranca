<?php
// Lê os totais de hoje do contador de um site montado (com o seu config.php) e, se pedido, entrega-os à app desse site.
// Uso: php demo/ferramentas/site/medida-conferir.php <pasta do site montado> [entregar]      (usado pelo medida.cjs)
declare(strict_types=1);
$site = rtrim((string)($argv[1] ?? ''), '/');
if ($site === '' || !is_file($site . '/inc/medida.php')) { fwrite(STDERR, "uso: php medida-conferir.php <pasta do site montado> [entregar]\n"); exit(2); }
require $site . '/inc/util.php';
require $site . '/inc/medida.php';
$r = ['hoje' => Medida::hoje(), 'sitio' => Medida::sitio(), 'pasta' => Medida::pasta(), 'totais' => Medida::agregar(Medida::hoje())];
if (($argv[2] ?? '') === 'entregar') $r['entrega'] = Medida::entregar(true);
echo json_encode($r, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), "\n";
