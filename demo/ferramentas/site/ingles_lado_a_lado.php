<?php
// O site em inglês ao lado do português, linha a linha, para o Diogo analisar a tradução (versão 10, 3/12/2026).
// Uso: php demo/ferramentas/site/ingles_lado_a_lado.php > folha.html
//      node demo/ferramentas/site/ingles_pdf.cjs folha.html docs/conteudos/AAAA-MM-DD_ingles_ao_lado_do_portugues.pdf
// O mesmo em Word, para se escrever por cima do inglês (pedido do Diogo, 6/12/2026: «um word para trabalho direto nessas mensagens»):
//      php demo/ferramentas/site/ingles_lado_a_lado.php --json > linhas.json
//      node demo/ferramentas/site/ingles_word.cjs linhas.json docs/conteudos/AAAA-MM-DD_ingles_ao_lado_do_portugues.docx
//      python3 demo/ferramentas/site/ingles_do_word.py <o Word devolvido> linhas.json     (diz o que mudou, linha a linha)
// Os números das linhas são os mesmos no PDF, no Word e no --json: saem todos daqui.
// O guia que acompanha estes documentos (o site em português, fotografado parte a parte, com o número de cada linha ao lado do
// texto, e as fotografias do anexo uma a uma): bash demo/ferramentas/site/guia/guia.sh
// Lê os textos como a página os lê (site/conteudo.php e site/conteudo.en.php, pelas funções de site/inc/util.php): se um texto
// mudar num dos ficheiros, volta-se a correr e o documento fica certo. Cada linha tem um número, para se poder dizer «linha 23: …».
// A negrito, na coluna inglesa, as expressões por que se procura em inglês (para os motores de busca e os assistentes).
declare(strict_types=1);

$raiz = dirname(__DIR__, 3) . '/site';
require $raiz . '/inc/util.php';
require $raiz . '/inc/tarifas.php';
$PT = mcb_conteudo('pt'); $EN = mcb_conteudo('en');
$FP = mcb_factos('pt'); $FE = mcb_factos('en');
$versao = json_decode((string)file_get_contents($raiz . '/versao.json'), true);

$procura = ['whole house', 'private pool', 'sleeps 8', 'holiday home', 'pet-friendly', 'self check-in', 'book direct', '1 hour from Lisbon', '25 minutes from Évora', 'Évora is 25 minutes away', '4 bedrooms', 'four bedrooms', 'air conditioning', 'fireplace', 'N2'];
$h = fn(string $s): string => htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$negrito = function (string $s) use ($procura, $h): string {
    $s = $h($s);
    foreach ($procura as $p) $s = preg_replace('/(?<![\p{L}>])(' . preg_quote($h($p), '/') . ')(?![\p{L}<])/iu', '<b>$1</b>', $s);
    return $s;
};
$ver = function (array $a, string $caminho) {
    foreach (explode('.', $caminho) as $k) { if (!is_array($a) || !array_key_exists($k, $a)) return null; $a = $a[$k]; }
    return $a;
};
$troca = fn(string $s, array $v): string => str_replace(array_map(fn($k) => '{' . $k . '}', array_keys($v)), array_values($v), $s);

$n = 0; $html = '';
$linhas = []; $seccaoAtual = ['titulo' => '', 'nota' => ''];   // para o --json: cada linha com a sua secção
$marcas = [];                                                   // onde começa cada secção em $html (para as pôr pela ordem de leitura, no fim)
$seccao = function (string $titulo, string $nota = '') use (&$html, $h, &$seccaoAtual, &$marcas): void {
    $seccaoAtual = ['titulo' => $titulo, 'nota' => $nota];
    $marcas[] = ['titulo' => $titulo, 'inicio' => strlen($html)];
    $html .= '</tbody></table><h2>' . $h($titulo) . '</h2>' . ($nota !== '' ? '<p class="nota">' . $h($nota) . '</p>' : '') . '<table><thead><tr><th class="n">n.º</th><th class="o">Onde</th><th>Português</th><th>English</th></tr></thead><tbody>';
};
$linha = function (string $onde, ?string $pt, ?string $en, ?string $chave = null) use (&$html, &$n, $h, $negrito, &$linhas, &$seccaoAtual): void {
    if (($pt === null || $pt === '') && ($en === null || $en === '')) return;
    $n++;
    // «chave» é o caminho do texto em conteudo.php e conteudo.en.php, quando a linha é um texto só (ajuda a aplicar o que voltar do Word)
    $linhas[] = ['n' => $n, 'seccao' => $seccaoAtual['titulo'], 'nota' => $seccaoAtual['nota'], 'onde' => $onde, 'pt' => (string)$pt, 'en' => (string)$en, 'chave' => $chave];
    $html .= '<tr><td class="n">' . $n . '</td><td class="o">' . $h($onde) . '</td><td>' . $h((string)$pt) . '</td><td' . (($en === null || $en === '') ? ' class="falta">(falta)' : '>' . $negrito($en)) . '</td></tr>';
};
// Uma linha por um caminho igual nos dois conteúdos
$par = function (string $onde, string $caminho) use ($linha, $ver, $PT, $EN): void {
    $a = $ver($PT, $caminho); $b = $ver($EN, $caminho);
    $linha($onde, is_string($a) ? $a : null, is_string($b) ? $b : null, $caminho);
};

// ---------------------------------------------------------------------------------------------------------------------
$seccao('Para os motores de busca e os assistentes', 'O que o Google e os assistentes (ChatGPT, Claude, Copilot) leem primeiro. Não se vê na página.');
$par('Título da página', 'titulo');
$par('Descrição', 'descricao');

$seccao('1 · Capa');
$par('Título, linha 1', 'inicio.titulo.0');
$par('Título, linha 2', 'inicio.titulo.1');
$par('Por baixo do título', 'inicio.subtitulo');
foreach ($PT['inicio']['etiquetas'] as $i => $e) $par('Etiqueta ' . ($i + 1), "inicio.etiquetas.$i.1");
$par('Botão', 'inicio.botao.0');
$linha('Menu de cima', implode(' · ', array_column($PT['menu_topo'], 0)), implode(' · ', array_column($EN['menu_topo'], 0)));

$seccao('2 · A casa (o cartaz)');
$par('Sobretítulo', 'casa.eyebrow');
$linha('As três palavras', implode(' · ', array_column($PT['casa']['titulo'], 0)), implode(' · ', array_column($EN['casa']['titulo'], 0)));
$par('Texto', 'casa.texto');

$seccao('3 · Os três capítulos');
foreach ($PT['momentos'] as $i => $m) {
    foreach (['palavra' => 'a palavra', 'frase' => 'a frase', 'texto' => 'o texto', 'nota' => 'a nota'] as $k => $r) $par($m['palavra'] . ': ' . $r, "momentos.$i.$k");
}

$seccao('4 · O fecho e a régua');
$par('A frase', 'fecho');
$par('Título da régua', 'regua.titulo');
$par('Ligação', 'regua.ligacao.0');

$seccao('5 · Montemor-o-Novo, a ecopista e a N2');
foreach (['eyebrow' => 'Sobretítulo', 'titulo' => 'Título', 'texto' => 'Texto'] as $k => $r) $par("Montemor: $r", "montemor.$k");
$par('Montemor: ligação', 'montemor.ligacao.0');
$par('Ecopista: título', 'montemor.ecopista.titulo');
$par('Ecopista: texto', 'montemor.ecopista.texto');
$par('Ecopista: ligação', 'montemor.ecopista.ligacao.0');
foreach (['eyebrow' => 'Sobretítulo', 'titulo' => 'Título', 'texto' => 'Texto'] as $k => $r) $par("N2: $r", "n2.$k");
foreach ($PT['n2']['programa'] as $i => $d) $linha('N2: programa, ' . mb_strtolower($d[0]), $d[0] . ': ' . $d[1], $EN['n2']['programa'][$i][0] . ': ' . $EN['n2']['programa'][$i][1]);
$par('N2: nota', 'n2.nota');
$par('N2: ligação', 'n2.ligacao.0');
$par('Onde estamos: título', 'onde.titulo');
$linha('Onde estamos: distâncias', implode(' · ', array_map(fn($d) => $d['lugar'] . ' ' . $d['valor'], $FP['distancias'])), implode(' · ', array_map(fn($d) => $d['lugar'] . ' ' . $d['valor'], $FE['distancias'])));
$par('Onde estamos: botão', 'onde.botao_mapa');

$seccao('6 · A galeria');
$par('Título', 'galeria.titulo');
$linha('Os álbuns', implode(' · ', array_column($PT['galeria']['albuns'], 'nome')), implode(' · ', array_column($EN['galeria']['albuns'], 'nome')));
$par('Botão', 'galeria.ver_todas');

$seccao('7 · Antes de chegar', 'As respostas vão também, tal e qual, para os dados que os motores de busca e os assistentes leem.');
$par('Sobretítulo', 'antes.eyebrow');
$par('Título', 'antes.titulo');
foreach ($PT['perguntas'] as $i => $p) {
    $e = $EN['perguntas'][$i] ?? ['', ''];
    $linha('Pergunta ' . ($i + 1), $p[0], $e[0]);
    $linha('Resposta ' . ($i + 1), str_replace('{saida_tardia}', $FP['saida_tardia'], $p[1]), str_replace('{saida_tardia}', $FE['saida_tardia'], $e[1]));
}

// A nota conta as frases marcadas no inglês, para nunca ficar desatualizada.
$marcadas = count(array_filter($EN['avaliacoes']['citacoes'], fn($c) => !empty($c[3]))); $todas = count($EN['avaliacoes']['citacoes']);
$seccao('8 · Quem já ficou', 'Em inglês, ' . $marcadas . ' das ' . $todas . ' frases vão marcadas «translated»; sem marca, só o que o hóspede escreveu em inglês. As que te chegaram do Airbnb já traduzidas (no português dizem «tradução») ficavam melhor com o original, se o tiveres.');
$par('Sobretítulo', 'avaliacoes.eyebrow');
foreach ($PT['avaliacoes']['citacoes'] as $i => $c) {
    $e = $EN['avaliacoes']['citacoes'][$i] ?? ['', '', '', false];
    $linha('Frase ' . ($i + 1), '«' . $c[0] . '» · ' . $c[1] . ' · ' . $c[2] . (!empty($c[3]) ? ' · ' . $PT['ui']['traducao'] : ''), "\u{201C}" . $e[0] . "\u{201D} · " . $e[1] . ' · ' . $e[2] . (!empty($e[3]) ? ' · ' . $EN['ui']['traducao'] : ''));
}
$linha('As três notas', implode(' · ', array_map(fn($x) => $x['plataforma'] . ' ' . $x['nota'] . ' ' . str_replace('{escala}', $x['escala'], $PT['avaliacoes']['nota_escala']), $FP['notas']['lista'])), implode(' · ', array_map(fn($x) => $x['plataforma'] . ' ' . $x['nota'] . ' ' . str_replace('{escala}', $x['escala'], $EN['avaliacoes']['nota_escala']), $FE['notas']['lista'])));
$par('Por baixo das notas', 'avaliacoes.rodape');

$seccao('9 · Contactos e rodapé');
foreach (['eyebrow' => 'Sobretítulo', 'titulo' => 'Título', 'texto' => 'Texto', 'rodape' => 'Rodapé, linha 1'] as $k => $r) $par($r, "contactos.$k");
$linha('Rodapé, linha 2', str_replace('{registo}', $FP['registo_al'], $PT['contactos']['rodape_registo']), str_replace('{registo}', $FE['registo_al'], $EN['contactos']['rodape_registo']));

$seccao('10 · O menu e a barra de baixo');
$menu = fn(array $m): string => implode(' · ', array_map(fn($x) => $x[0] . (!empty($x['sub']) ? ' (' . implode(', ', array_column($x['sub'], 0)) . ')' : ''), $m));
$linha('Menu completo', $menu($PT['menu']), $menu($EN['menu']));
$linha('Barra de baixo', implode(' · ', $PT['dock']), implode(' · ', $EN['dock']));
$par('Botão de voltar', 'voltar');
$linha('Ligação para a outra língua', $PT['lingua']['outra'][0] . ' · ' . $PT['lingua']['outra'][1], $EN['lingua']['outra'][0] . ' · ' . $EN['lingua']['outra'][1]);

$seccao('11 · O painel das datas');
$rot = ['eyebrow' => 'Sobretítulo', 'titulo' => 'Título', 'texto' => 'Texto', 'legenda_livre' => 'Legenda: livre', 'legenda_ocupado' => 'Legenda: ocupado', 'legenda_escolhido' => 'Legenda: escolhido',
    'nota_calendario' => 'Nota do calendário', 'nota_exemplo' => 'Nota (calendário de exemplo)', 'nota_sem_calendario' => 'Nota (sem calendário)', 'simular' => 'Título das contas', 'chegada' => 'Campo', 'partida' => 'Campo',
    'pessoas' => 'Campo', 'falta_pessoas' => 'Se faltar o número', 'nota_casa' => 'Por baixo dos campos', 'conta_vazia' => 'Antes de escolher as datas', 'conta_calcular' => 'Enquanto calcula', 'conta_falha' => 'Se a conta falhar',
    'conta_ocupado' => 'Se as datas estiverem ocupadas', 'linha_estadia' => 'Conta: linha 1', 'linha_limpeza' => 'Conta: linha 2', 'linha_limpeza_nota' => 'Conta: nota da limpeza', 'linha_total' => 'Conta: total',
    'depois_conta' => 'Por baixo do total', 'estimativa' => 'Aviso do valor', 'pedir_titulo' => 'Pedido: título', 'pedir' => 'Pedido: botão', 'mais_campos' => 'Pedido: abrir mais campos',
    'nota_preco' => 'Nota do fim', 'tempo' => 'Tempo: título', 'tempo_proximos' => 'Tempo: sem datas', 'tempo_estadia' => 'Tempo: com previsão', 'tempo_medias' => 'Tempo: só médias', 'tempo_misto' => 'Tempo: previsão e médias', 'fonte_tempo' => 'Tempo: fonte'];
foreach ($rot as $k => $r) $par($r, "disponibilidade.$k");
$linha('Saída tardia', str_replace('{hora}', $FP['saida_tardia'], $PT['disponibilidade']['saida_tardia']), str_replace('{hora}', $FE['saida_tardia'], $EN['disponibilidade']['saida_tardia']));
$linha('Campos do pedido', implode(' · ', [$PT['ui']['nome'], $PT['ui']['email'], $PT['ui']['telefone'] . ' ' . $PT['ui']['opcional'], $PT['ui']['mensagem'] . ' ' . $PT['ui']['opcional']]), implode(' · ', [$EN['ui']['nome'], $EN['ui']['email'], $EN['ui']['telefone'] . ' ' . $EN['ui']['opcional'], $EN['ui']['mensagem'] . ' ' . $EN['ui']['opcional']]));

$seccao('12 · O que o site escreve sozinho', 'Com um exemplo: de 14 a 17 de maio de 2027, 6 pessoas.');
$ex = function (array $C, string $l) use ($troca): array {
    $j = $C['js']; $mes = $j['meses'][4]; if (!empty($j['mes_minusculas'])) $mes = mb_strtolower($mes);
    $de = $troca($j['formato_data'], ['dia' => 14, 'mes' => $mes, 'ano' => 2027]); $ate = $troca($j['formato_data'], ['dia' => 17, 'mes' => $mes, 'ano' => 2027]);
    Tarifas::lingua($l); $eur = fn(float $v) => Tarifas::euros($v);
    $pedido = $troca($j['pedido_texto'], ['de' => $de, 'ate' => $ate, 'noites' => '3 ' . $j['noites'], 'pessoas' => ', 6 ' . $j['pessoas']]) . $troca($j['pedido_valor'], ['valor' => $eur(1170)]) . $troca($j['pedido_nome'], ['nome' => 'Ana']);
    return ['mes' => $troca($j['formato_mes'], ['mes' => $j['meses'][4], 'ano' => 2027]) . ' · ' . implode(' ', $j['dias_curtos']), 'conta' => '3 ' . $j['noites'] . ' · ' . $troca($j['por_noite'], ['valor' => $eur(330)]) . ' · ' . $eur(990) . ' + ' . $eur(180) . ' = ' . $eur(1170),
        'pedido' => $pedido, 'assunto' => $troca($j['pedido_assunto'], ['de' => $de, 'ate' => $ate]), 'recebido' => $troca($j['pedido_recebido'], ['codigo' => '']), 'falta' => $j['falta_nome_email'], 'atualizado' => $troca($j['valor_atualizado'], ['valor' => $eur(1170)]),
        'falhou' => $j['pedido_falhou'] . $j['pedido_falhou_mais'], 'envio' => $j['envio_falhou'], 'impossiveis' => $j['datas_impossiveis'], 'tempo' => implode(' · ', $j['tempo_nomes']),
        'regras' => Tarifas::t('regra_entrada') . ' · ' . Tarifas::t('regra_saida'), 'min' => Tarifas::t('min', ['n' => 2]), 'verao' => Tarifas::t('verao'), 'mensal' => Tarifas::t('mensal', ['valor' => $eur(4000), 'noites' => 28]), 'pax' => Tarifas::t('pax', ['n' => 8]), 'passado' => Tarifas::t('passado')];
};
$a = $ex($PT, 'pt'); $b = $ex($EN, 'en');
foreach (['mes' => 'Calendário: mês e dias', 'conta' => 'A conta', 'pedido' => 'Texto para o WhatsApp e o email', 'assunto' => 'Assunto do email', 'recebido' => 'Pedido recebido', 'falta' => 'Falta o nome ou o email', 'atualizado' => 'Se o valor mudou',
    'falhou' => 'Se o pedido falhar', 'envio' => 'Se o envio falhar', 'impossiveis' => 'Datas impossíveis', 'regras' => 'Regras da estadia', 'min' => 'Mínimo de noites', 'verao' => 'Regra do verão', 'mensal' => 'Estadia longa', 'pax' => 'Pessoas a mais', 'passado' => 'Data passada',
    'tempo' => 'Palavras do tempo'] as $k => $r) $linha($r, $a[$k], $b[$k]);

$seccao('13 · Rótulos pequenos', 'Nomes de botões e descrições para quem usa leitor de ecrã. Quase nunca se veem.');
foreach (['saltar', 'pilula_descer', 'pilula_topo', 'abrir_menu', 'fechar_menu', 'falar_whatsapp', 'fechar', 'meses_antes', 'meses_depois', 'fotografia', 'foto_anterior', 'foto_seguinte', 'albuns', 'seccoes'] as $k) $par('Rótulo', "ui.$k");
$par('Notas: título', 'avaliacoes.notas_titulo');
$par('Frases: seta', 'avaliacoes.anterior');
$par('Frases: seta', 'avaliacoes.seguinte');
$linha('Comodidades (dados para os motores de busca)', implode(' · ', array_map(fn($x) => str_replace('{piscina}', $FP['piscina'] ?? '10 × 5 m', $x), $PT['schema']['comodidades'])), implode(' · ', array_map(fn($x) => str_replace('{piscina}', $FE['piscina'] ?? '10 × 5 m', $x), $EN['schema']['comodidades'])));

// As descrições das fotografias: uma por fotografia, pela ordem em que aparecem
$seccao('Anexo · As descrições das fotografias', 'Não se veem na página: são lidas pelos motores de busca, pelos assistentes e pelos leitores de ecrã, e aparecem por baixo da fotografia aberta em grande.');
$vistas = [];
$andar = function ($pt, $en) use (&$andar, &$vistas, $linha): void {
    if (!is_array($pt)) return;
    if (isset($pt['src']) && is_string($pt['src'])) {
        if (isset($vistas[$pt['src']])) return; $vistas[$pt['src']] = true;
        $linha(preg_replace('/\.jpg$/', '', $pt['src']), (string)($pt['alt'] ?? '') . (isset($pt['legenda']) ? ' — ' . $pt['legenda'] : ''), (string)($en['alt'] ?? '') . (isset($en['legenda']) ? ' — ' . $en['legenda'] : ''));
        return;
    }
    foreach ($pt as $k => $v) if (is_array($v)) $andar($v, is_array($en) ? ($en[$k] ?? null) : null);
};
foreach (['inicio', 'momentos', 'regua', 'montemor', 'n2', 'galeria'] as $k) $andar($PT[$k], $EN[$k]);

// ---------------------------------------------------------------------------------------------------------------------
// O que entrou no site depois do primeiro documento (versões 12 a 14). Estas linhas são feitas DEPOIS de todas as outras, para os
// números de 1 a $nAntes ficarem os de sempre (o Word e o PDF de 6/12/2026 usavam-nos); na folha aparecem antes do anexo das
// fotografias (a ordem de leitura acerta-se mais abaixo).
$nAntes = $n;
$comFactos = fn(string $t, array $F): string => strtr($t, ['{piscina}' => (string)($F['piscina'] ?? '10 × 5 m'), '{quartos}' => (string)($F['quartos'] ?? ''), '{capacidade}' => (string)($F['capacidade'] ?? '')]);

$seccao('14 · Letra pequena (entrou na versão 12)', 'Vê-se na página: a identificação da firma no fundo do rodapé e a linha por baixo dos botões do pedido de datas.');
$legal = fn(array $C, array $F, bool $en): string => $F['firma'] . ' · ' . str_replace('{nif}', (string)$F['nif'], $C['contactos']['nif']) . ' · ' . $F['morada']['rua'] . ', ' . $F['morada']['localidade'] . ', '
    . $F['morada']['codigo_postal'] . ' ' . $F['morada']['concelho'] . ($en ? ', Portugal' : '');
$linha('Rodapé, letra pequena (firma, NIF e morada)', $legal($PT, $FP, false), $legal($EN, $FE, true));
$par('Painel das datas: por baixo dos botões do pedido', 'disponibilidade.nota_privacidade');
$par('Rodapé: Livro de Reclamações (preparada e desligada: hoje não aparece)', 'contactos.livro_reclamacoes');

$seccao('15 · O que só as máquinas leem (entrou na versão 14)', 'Não se vê na página. Está na parte do site que os motores de busca e os assistentes leem, para a casa ser encontrada por Évora, por Montemor-o-Novo e por grupos.');
$linha('A casa, descrita para as máquinas', $comFactos((string)$PT['schema']['descricao'], $FP), $comFactos((string)$EN['schema']['descricao'], $FE), 'schema.descricao');
$linha('As pesquisas a que a casa responde', implode(' · ', array_map(fn($x) => $comFactos($x, $FP), $PT['schema']['palavras'])), implode(' · ', array_map(fn($x) => $comFactos($x, $FE), $EN['schema']['palavras'])));
$par('Rótulo de cada distância ({lugar} é o sítio)', 'schema.distancia');
foreach ($PT['schema']['localizacao'] as $i => $p) $linha('Acessos ' . ($i + 1), $p[0] . ': ' . $p[1], ($EN['schema']['localizacao'][$i][0] ?? '') . ': ' . ($EN['schema']['localizacao'][$i][1] ?? ''));
$linha('Os lugares a que a casa fica ligada', implode(' · ', array_column($PT['schema']['lugares'], 'nome')), implode(' · ', array_column($EN['schema']['lugares'], 'nome')));

// O llms.txt: o resumo da casa que os assistentes leem. Tem o português em cima e o inglês por baixo de «## English», com as
// mesmas partes pela mesma ordem (o inglês tem a mais, no princípio, a linha sobre o nome).
$seccao('16 · O resumo para os assistentes (ficheiro llms.txt)', 'Não se vê na página. É um ficheiro de texto que os assistentes (ChatGPT, Claude, Copilot) leem para saber o que é a casa.');
$partesLlms = function (string $t): array {
    $r = ['resumo' => '', 'geral' => [], 'procura' => [], 'fecho' => '']; $onde = 'geral';
    foreach (preg_split('/\R/u', $t) as $l) {
        $l = trim($l);
        if ($l === '' || preg_match('/^#\s/u', $l)) continue;
        if (preg_match('/^#{2,3}\s+(Para quem procura|If you are looking for)/u', $l)) { $onde = 'procura'; continue; }
        if (preg_match('/^#{2,3}\s/u', $l)) continue;
        if (str_starts_with($l, '> ')) { $r['resumo'] = substr($l, 2); continue; }
        if (str_starts_with($l, '- ')) { $r[$onde][] = substr($l, 2); continue; }
        $r['fecho'] = $l;
    }
    return $r;
};
$llms = (string)file_get_contents($raiz . '/llms.txt');
$corte = preg_split('/^## English\s*$/mu', $llms, 2);
$lp = $partesLlms($corte[0] ?? ''); $le = $partesLlms($corte[1] ?? '');
$linha('Resumo', $lp['resumo'], $le['resumo']);
$aMais = max(0, count($le['geral']) - count($lp['geral']));          // linhas que só existem em inglês (a do nome), no princípio
for ($i = 0; $i < $aMais; $i++) $linha('Só em inglês: sobre o nome', '(não existe em português)', $le['geral'][$i]);
$rotulos = ['Site', 'Contacto', 'Entrada e saída', 'Quartos', 'Animais e estadia mínima', 'À volta', 'Reservas'];
foreach ($lp['geral'] as $i => $t) $linha(count($lp['geral']) === count($rotulos) ? $rotulos[$i] : 'Linha ' . ($i + 1), $t, $le['geral'][$i + $aMais] ?? null);
foreach ($lp['procura'] as $i => $t) $linha('Para quem procura, ' . ($i + 1), $t, $le['procura'][$i] ?? null);
$linha('Última linha', $lp['fecho'], $le['fecho']);
$novas = $n > $nAntes ? ['de' => $nAntes + 1, 'ate' => $n] : null;

// A ordem de leitura: o anexo das fotografias fica sempre no fim, mesmo tendo números mais baixos do que as secções novas.
$eAnexo = fn(string $t): int => str_starts_with($t, 'Anexo') ? 1 : 0;
$pedacos = [];
foreach ($marcas as $i => $m) $pedacos[] = ['titulo' => $m['titulo'], 'html' => substr($html, $m['inicio'], ($marcas[$i + 1]['inicio'] ?? strlen($html)) - $m['inicio'])];
usort($pedacos, fn($a, $b) => $eAnexo($a['titulo']) <=> $eAnexo($b['titulo']));      // o usort do PHP 8 mantém a ordem dos iguais
$html = implode('', array_column($pedacos, 'html'));
usort($linhas, fn($a, $b) => $eAnexo($a['seccao']) <=> $eAnexo($b['seccao']));

$html = preg_replace('#^</tbody></table>#', '', $html) . '</tbody></table>';
$data = DateTimeImmutable::createFromFormat('!Y-m-d', (string)($versao['data'] ?? '')) ?: new DateTimeImmutable();
if (in_array('--json', $argv ?? [], true)) {
    echo json_encode(['versao' => (int)($versao['versao'] ?? 0), 'data' => $data->format('d/m/Y'), 'total' => $n, 'novas' => $novas, 'procura' => $procura, 'linhas' => $linhas],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT), "\n";
    exit;
}
?>
<!doctype html>
<html lang="pt-PT">
<head>
<meta charset="utf-8">
<title>Monte Casa Branca · o site em inglês ao lado do português</title>
<style>
  @page { size: A4; margin: 14mm 12mm 14mm; }
  * { box-sizing: border-box; }
  body { font-family: "Source Sans 3", "Liberation Sans", "Helvetica Neue", Arial, sans-serif; font-size: 9.2pt; line-height: 1.38; color: #2b211c; margin: 0; }
  h1 { font-family: "Playfair Display", "Liberation Serif", Georgia, serif; font-weight: 400; font-size: 21pt; margin: 0 0 2mm; }
  .sub { color: #7a6a60; margin: 0 0 5mm; font-size: 10pt; }
  .como { border: 1px solid #d9cfc4; background: #f7f3ec; padding: 3.5mm 4.5mm; margin: 0 0 5mm; }
  .como p { margin: 0 0 1.6mm; } .como p:last-child { margin: 0; }
  h2 { font-family: "Playfair Display", "Liberation Serif", Georgia, serif; font-weight: 400; font-size: 13pt; margin: 6mm 0 1.5mm; break-after: avoid; color: #a8522a; }
  .nota { margin: 0 0 1.5mm; color: #7a6a60; font-size: 8.6pt; break-after: avoid; }
  table { width: 100%; border-collapse: collapse; table-layout: fixed; }
  th { text-align: left; font-weight: 600; font-size: 7.6pt; letter-spacing: .08em; text-transform: uppercase; color: #7a6a60; border-bottom: 1px solid #2b211c; padding: 1mm 1.5mm; }
  td { vertical-align: top; padding: 1.25mm 1.5mm; border-bottom: 1px solid #e6ddd2; overflow-wrap: anywhere; }
  tr { break-inside: avoid; }
  .n { width: 9mm; color: #a8522a; font-variant-numeric: tabular-nums; }
  .o { width: 33mm; color: #7a6a60; font-size: 8.2pt; }
  td b { font-weight: 600; background: #f3e6da; padding: 0 .6mm; }
  .falta { color: #b00020; }
</style>
</head>
<body>
<h1>O site em inglês, ao lado do português</h1>
<p class="sub">Monte Casa Branca · versão <?= (int)($versao['versao'] ?? 0) ?> · <?= $h($data->format('d/m/Y')) ?> · para a análise do Diogo · <?= $n ?> linhas</p>
<div class="como">
  <p><strong>Como ler.</strong> À esquerda o que o site diz em português; à direita o que diz em inglês, no mesmo sítio. Cada linha tem um número: para mudar, basta dizeres «linha 23: …».</p>
  <p><strong>Como foi escrito.</strong> Não é tradução à letra: frases curtas, no tom do site, em inglês britânico. Os nomes ficam como são (Monte Casa Branca, Montemor-o-Novo, Alentejo, Évora, Ecopista do Montado); «o Monte» é «the Monte» e a Nacional 2 é «the N2». Só Lisboa passa a Lisbon.</p>
  <p><strong>A negrito, na coluna inglesa:</strong> as expressões por que se procura em inglês (no Google e nos assistentes), postas onde cabem com naturalidade.</p>
<?php if ($novas): ?>
  <p><strong>O que é novo.</strong> As linhas <?= (int)$novas['de'] ?> a <?= (int)$novas['ate'] ?> (secções 14, 15 e 16) entraram no site depois do primeiro documento, de 6/12/2026. Os números das outras linhas são os mesmos de então.</p>
<?php endif; ?>
</div>
<?= $html ?>
</body>
</html>
