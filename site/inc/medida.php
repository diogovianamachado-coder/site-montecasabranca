<?php
// Monte Casa Branca · o contador do site (versão 12, 6/12/2026).
// Pedido do Diogo (6/12/2026): «Colocar um contador de leads do site. Quem vê, de onde, por onde, tempo de permanência e outras KPI
// que usualmente os especialistas querem ver num site. E coloca na app um novo KPI para medir o site».
//
// Como é feito, e porquê assim:
// · sem cookies, sem nada guardado no aparelho de quem visita e sem serviços de fora (nem Google Analytics nem outro): não é
//   preciso pedir licença a ninguém com um aviso de cookies, e nada de quem visita sai do site;
// · o site.js (bloco «Medição») manda a esta casa (api/medir.php), de vez em quando, um resumo da visita: a língua da página, de
//   onde veio (só o nome do site de origem, nunca o endereço inteiro), por onde passou, quanto tempo esteve à frente da página e o
//   que fez (abrir as datas, ver um valor, pedir, tocar no WhatsApp…);
// · o servidor junta-lhe o que sabe sem identificar ninguém: o tipo de aparelho, o país (pelo fuso horário do browser, não pelo IP)
//   e um número de visitante que só vale nesse dia. Esse número é feito com um «sal» sorteado em cada dia e deitado fora no dia
//   seguinte: não dá para seguir alguém de um dia para o outro, nem para voltar do número ao IP;
// · o IP e a identificação do browser nunca ficam escritos;
// · um ficheiro por dia em cache/medida/ (pasta que o Apache não serve e que não vai para o GitHub); ao fim de 45 dias apaga-se;
// · os robôs (motores de busca, assistentes de IA, pré-visualizações de ligações partilhadas) não correm o JavaScript da página:
//   contam-se à parte, pela visita à página (index.php), só pelo nome;
// · de hora a hora, os TOTAIS de cada dia (só números) seguem para a app (porta site_medida.php, com a chave do site). É lá que o
//   Diogo os vê, em … → KPI → Site. Nenhuma linha de visita sai do site: só contagens.
// Nada aqui pode partir a página: tudo o que escreve está protegido e, se falhar, falha calado.
declare(strict_types=1);

final class Medida
{
    public const VERSAO = 1;
    private const DIAS_GUARDADOS = 45;        // os ficheiros do dia a dia apagam-se ao fim destes dias
    private const MAX_DIA = 4000000;          // bytes: acima disto o dia deixa de registar (protege o disco de um abuso)
    private const SESSAO = 1800;              // segundos: duas páginas do mesmo visitante com menos de meia hora entre elas são a mesma visita
    private const FUSO = 'Europe/Lisbon';

    /** As secções da página (os ids): só estas se aceitam no «por onde passou». */
    public const SECCOES = ['inicio', 'a-casa', 'por-fora', 'sem-pressa', 'por-dentro', 'fecho', 'montemor', 'nacional2', 'onde',
        'antes-de-chegar', 'avaliacoes', 'galeria', 'contactos'];

    /** O que se conta do que a pessoa faz. */
    public const ACOES = ['datas', 'preco', 'pediu', 'pedido_falhou', 'pedido_whatsapp', 'pedido_email', 'whatsapp', 'email', 'telefone',
        'instagram', 'mapa', 'menu', 'galeria', 'foto', 'lingua', 'sair'];

    /** O que conta como contacto (um «lead»): o pedido pelo formulário e os toques nos contactos. */
    public const CONTACTOS = ['pediu', 'pedido_whatsapp', 'pedido_email', 'whatsapp', 'email', 'telefone'];

    // ------------------------------------------------------------------------------------------------ onde se guarda

    /** A pasta dos ficheiros do contador (cache/medida), criada se faltar; a cache nunca é servida pelo Apache. */
    public static function pasta(): string
    {
        $d = rtrim((string)(mcb_config()['CACHE_DIR'] ?? (MCB_RAIZ . '/cache')), '/');
        if (!is_dir($d)) @mkdir($d, 0775, true);
        if (!is_file($d . '/.htaccess')) @file_put_contents($d . '/.htaccess', "Require all denied\n");
        $m = $d . '/medida';
        if (!is_dir($m)) @mkdir($m, 0775, true);
        return $m;
    }

    /** Agora, no fuso de Lisboa (o dia e a hora das contagens são os de cá, esteja o servidor em que fuso estiver). */
    public static function agora(?int $t = null): DateTimeImmutable
    {
        return (new DateTimeImmutable('@' . ($t ?? time())))->setTimezone(new DateTimeZone(self::FUSO));
    }

    public static function hoje(): string
    {
        return self::agora()->format('Y-m-d');
    }

    /** De que sítio são as contagens: o ensaio (novo.), o endereço a sério (raiz) ou uma máquina de testes. */
    public static function sitio(): string
    {
        $h = strtolower((string)(parse_url((string)(mcb_config()['SITE_URL'] ?? ''), PHP_URL_HOST) ?: ''));
        if (str_starts_with($h, 'novo.')) return 'novo';
        if ($h === '' || $h === 'localhost' || preg_match('/^[0-9.]+$/', $h)) return 'ensaio';
        return 'raiz';
    }

    /** O sal do dia: sorteado na primeira visita do dia; o dos outros dias é apagado. */
    private static function sal(string $dia): string
    {
        $f = self::pasta() . "/sal-$dia.txt";
        $s = is_file($f) ? trim((string)@file_get_contents($f)) : '';
        if (strlen($s) === 64) return $s;
        $s = bin2hex(random_bytes(32));
        $h = @fopen($f, 'x');                     // só cria se não existir: dois pedidos ao mesmo tempo ficam com o mesmo sal
        if ($h) { fwrite($h, $s); fclose($h); }
        else { $outro = trim((string)@file_get_contents($f)); if (strlen($outro) === 64) $s = $outro; }
        foreach (glob(self::pasta() . '/sal-*.txt') ?: [] as $v) if ($v !== $f) @unlink($v);
        return $s;
    }

    /** O número do visitante, que só vale neste dia. */
    private static function visitante(string $ip, string $ua, string $dia): string
    {
        return substr(hash('sha256', self::sal($dia) . '|' . $ip . '|' . $ua), 0, 12);
    }

    /** Junta uma linha ao ficheiro do dia. Devolve false se não conseguiu (ou se o dia já está cheio). */
    private static function escrever(string $dia, array $linha): bool
    {
        $f = self::pasta() . "/$dia.jsonl";
        if (is_file($f) && filesize($f) > self::MAX_DIA) return false;
        $j = json_encode($linha, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return is_string($j) && @file_put_contents($f, $j . "\n", FILE_APPEND | LOCK_EX) !== false;
    }

    // ------------------------------------------------------------------------------------------------ quem é

    /**
     * É um robô? Devolve [grupo, nome] ou null. Grupos: 'ia' (assistentes e os seus leitores), 'pesquisa' (motores de busca),
     * 'partilhas' (a pré-visualização que as aplicações de mensagens e as redes vão buscar quando alguém partilha a ligação) e
     * 'outros' (ferramentas, monitores, programas).
     */
    public static function robo(string $ua): ?array
    {
        if ($ua === '') return ['outros', 'sem nome'];
        static $lista = [
            // assistentes de IA: os que leem para treinar ou para responder, e os que vão buscar uma página a pedido de alguém
            'ia' => ['GPTBot', 'OAI-SearchBot', 'ChatGPT-User', 'ClaudeBot', 'Claude-SearchBot', 'Claude-User', 'anthropic-ai', 'PerplexityBot',
                'Perplexity-User', 'GoogleOther', 'Google-CloudVertexBot', 'Gemini-Deep-Research', 'Applebot-Extended', 'Bytespider', 'CCBot', 'Amazonbot',
                'meta-externalagent', 'Meta-ExternalFetcher', 'cohere-ai', 'cohere-training-data-crawler', 'Diffbot', 'YouBot', 'DuckAssistBot',
                'MistralAI-User', 'Timpibot', 'PetalBot', 'AI2Bot', 'Kangaroo Bot', 'ImagesiftBot', 'omgili', 'PanguBot', 'DeepSeekBot'],
            // motores de busca
            'pesquisa' => ['Googlebot', 'Google-InspectionTool', 'Storebot-Google', 'bingbot', 'BingPreview', 'DuckDuckBot', 'YandexBot', 'Baiduspider',
                'Slurp', 'Qwantbot', 'SeznamBot', 'Applebot', 'Sogou', 'Yeti', 'ecosia', 'MojeekBot', 'Bravebot'],
            // pré-visualizações de uma ligação partilhada
            'partilhas' => ['facebookexternalhit', 'Facebot', 'WhatsApp', 'Twitterbot', 'LinkedInBot', 'Slackbot', 'TelegramBot', 'Discordbot',
                'Pinterestbot', 'Pinterest/', 'SkypeUriPreview', 'Viber', 'Snapchat', 'redditbot', 'Iframely', 'vkShare', 'Mastodon', 'Bluesky'],
        ];
        foreach ($lista as $grupo => $nomes) {
            foreach ($nomes as $n) if (stripos($ua, $n) !== false) return [$grupo, rtrim($n, '/')];
        }
        // O resto dos programas: pelas palavras que as pessoas não têm no nome do browser. («Cubot» é uma marca de telemóveis, não um robô.)
        if (stripos($ua, 'cubot') === false && preg_match('/bot\b|bot\/|crawl|spider|slurp|monitor|preview|checker|curl|wget|python|java\/|go-http|headless|lighthouse|pingdom|uptime|libwww|httpclient|okhttp|axios|node-fetch|undici|scrapy|phantom|selenium|playwright|puppeteer|http_request|feedfetcher|feedly|validator|archive\.org/i', $ua)) {
            return ['outros', 'outros'];
        }
        if (!str_contains($ua, 'Mozilla/')) return ['outros', 'outros'];     // um browser a sério apresenta-se sempre assim
        return null;
    }

    /** O aparelho, o sistema e o browser, a partir da identificação do browser (que não fica guardada). $toque: o ecrã é de toque. */
    public static function aparelho(string $ua, bool $toque = false): array
    {
        $ap = 'computador'; $so = 'outro'; $br = 'outro';
        if (preg_match('/iPhone|iPod/', $ua)) { $ap = 'telemovel'; $so = 'iOS'; }
        elseif (preg_match('/iPad/', $ua) || (str_contains($ua, 'Macintosh') && $toque)) { $ap = 'tablet'; $so = 'iPadOS'; }
        elseif (str_contains($ua, 'Android')) { $ap = str_contains($ua, 'Mobile') ? 'telemovel' : 'tablet'; $so = 'Android'; }
        elseif (str_contains($ua, 'Windows')) $so = 'Windows';
        elseif (str_contains($ua, 'Macintosh') || str_contains($ua, 'Mac OS X')) $so = 'macOS';
        elseif (str_contains($ua, 'CrOS')) $so = 'ChromeOS';
        elseif (str_contains($ua, 'Linux')) $so = 'Linux';
        // As aplicações que abrem o site lá dentro vêm primeiro: dizem de onde a pessoa veio mesmo quando a origem não chega.
        if (str_contains($ua, 'Instagram')) $br = 'Instagram (app)';
        elseif (preg_match('/FBAN|FBAV|FB_IAB|FB4A/', $ua)) $br = 'Facebook (app)';
        elseif (preg_match('/TikTok|musical_ly|BytedanceWebview/', $ua)) $br = 'TikTok (app)';
        elseif (str_contains($ua, 'LinkedInApp')) $br = 'LinkedIn (app)';
        elseif (preg_match('#Edg(e|A|iOS)?/#', $ua)) $br = 'Edge';
        elseif (preg_match('#OPR/|Opera#', $ua)) $br = 'Opera';
        elseif (str_contains($ua, 'SamsungBrowser')) $br = 'Samsung Internet';
        elseif (preg_match('#Firefox/|FxiOS#', $ua)) $br = 'Firefox';
        elseif (preg_match('#DuckDuckGo/#', $ua)) $br = 'DuckDuckGo';
        elseif (preg_match('#CriOS|Chrome/|Chromium/#', $ua)) $br = 'Chrome';
        elseif (str_contains($ua, 'Safari/')) $br = 'Safari';
        return [$ap, $so, $br];
    }

    // ------------------------------------------------------------------------------------------------ de onde vem

    /**
     * De onde veio a visita: [canal, nome]. Canais: direto · pesquisa · ia · social · mensagens · email · linktree · plataformas ·
     * turismo · sites · campanha · anuncios. $host é só o nome do site de origem; $utm o que vier no endereço (utm_source, …).
     */
    public static function origem(string $host, array $utm, string $navegador, array $proprios = []): array
    {
        $host = strtolower(trim($host));
        foreach (['www.', 'm.', 'l.', 'lm.', 'mobile.', 'out.'] as $p) if (str_starts_with($host, $p) && substr_count($host, '.') >= 2) { $host = substr($host, strlen($p)); break; }
        $s = (string)($utm['s'] ?? ''); $m = (string)($utm['m'] ?? '');
        if ($s !== '') {
            // Uma campanha marcada no endereço (?utm_source=…): o nome é o que lá vier; o canal sai do «medium», ou do próprio nome.
            static $nomes = ['linktree' => ['linktree', 'Linktree'], 'ig' => ['social', 'Instagram'], 'insta' => ['social', 'Instagram'], 'fb' => ['social', 'Facebook'],
                'whatsapp' => ['mensagens', 'WhatsApp'], 'chatgpt' => ['ia', 'ChatGPT'], 'googlemaps' => ['pesquisa', 'Google Maps'], 'google-maps' => ['pesquisa', 'Google Maps'],
                'maps' => ['pesquisa', 'Google Maps'], 'gmb' => ['pesquisa', 'Google Maps'], 'google' => ['pesquisa', 'Google'], 'bing' => ['pesquisa', 'Bing']];
            [$canalNome, $nome] = $nomes[$s] ?? self::fonte($s) ?? self::fonte($s . '.com') ?? ['campanha', $s];
            $canal = match (true) {
                (bool)preg_match('/^(cpc|ppc|paid|pago|ads?|anuncio|anuncios)$/', $m) => 'anuncios',
                $m === 'social' => 'social',
                (bool)preg_match('/^(email|e-mail|newsletter)$/', $m) => 'email',
                $m === 'organic' => 'pesquisa',
                default => $canalNome,
            };
            return [$canal, $nome];
        }
        if ($host === '' || in_array($host, $proprios, true)) {
            // Sem origem: ou escreveram o endereço, ou vieram de uma aplicação que não a diz. Se o browser é o de dentro de uma rede, é de lá.
            if (str_contains($navegador, '(app)')) return ['social', trim(str_replace('(app)', '', $navegador))];
            return ['direto', 'Direto'];
        }
        return self::fonte($host) ?? ['sites', $host];
    }

    /** A que canal pertence um site de origem (pelo nome); null se não for conhecido. */
    private static function fonte(string $host): ?array
    {
        static $t = [
            // o mais específico primeiro
            ['gemini.google.com', 'ia', 'Gemini'], ['bard.google.com', 'ia', 'Gemini'], ['mail.google.com', 'email', 'Gmail'],
            ['chatgpt.com', 'ia', 'ChatGPT'], ['chat.openai.com', 'ia', 'ChatGPT'], ['openai.com', 'ia', 'ChatGPT'], ['perplexity.ai', 'ia', 'Perplexity'],
            ['copilot.microsoft.com', 'ia', 'Copilot'], ['copilot.com', 'ia', 'Copilot'], ['claude.ai', 'ia', 'Claude'], ['you.com', 'ia', 'You.com'],
            ['phind.com', 'ia', 'Phind'], ['meta.ai', 'ia', 'Meta AI'], ['deepseek.com', 'ia', 'DeepSeek'], ['mistral.ai', 'ia', 'Mistral'],
            ['grok.com', 'ia', 'Grok'], ['x.ai', 'ia', 'Grok'], ['poe.com', 'ia', 'Poe'],
            ['outlook.live.com', 'email', 'Outlook'], ['outlook.office.com', 'email', 'Outlook'], ['outlook.office365.com', 'email', 'Outlook'],
            ['mail.yahoo.com', 'email', 'Yahoo Mail'], ['mail.proton.me', 'email', 'Proton Mail'], ['mail.sapo.pt', 'email', 'Sapo Mail'],
            ['bing.com', 'pesquisa', 'Bing'], ['duckduckgo.com', 'pesquisa', 'DuckDuckGo'], ['ecosia.org', 'pesquisa', 'Ecosia'],
            ['search.brave.com', 'pesquisa', 'Brave'], ['qwant.com', 'pesquisa', 'Qwant'], ['startpage.com', 'pesquisa', 'Startpage'],
            ['baidu.com', 'pesquisa', 'Baidu'], ['kagi.com', 'pesquisa', 'Kagi'],
            ['instagram.com', 'social', 'Instagram'], ['facebook.com', 'social', 'Facebook'], ['fb.com', 'social', 'Facebook'], ['fb.me', 'social', 'Facebook'],
            ['messenger.com', 'mensagens', 'Messenger'], ['t.co', 'social', 'X (Twitter)'], ['twitter.com', 'social', 'X (Twitter)'], ['x.com', 'social', 'X (Twitter)'],
            ['linkedin.com', 'social', 'LinkedIn'], ['lnkd.in', 'social', 'LinkedIn'], ['tiktok.com', 'social', 'TikTok'], ['youtube.com', 'social', 'YouTube'],
            ['youtu.be', 'social', 'YouTube'], ['threads.net', 'social', 'Threads'], ['threads.com', 'social', 'Threads'], ['reddit.com', 'social', 'Reddit'],
            ['whatsapp.com', 'mensagens', 'WhatsApp'], ['wa.me', 'mensagens', 'WhatsApp'], ['t.me', 'mensagens', 'Telegram'], ['telegram.org', 'mensagens', 'Telegram'],
            ['linktr.ee', 'linktree', 'Linktree'],
            ['booking.com', 'plataformas', 'Booking'], ['vrbo.com', 'plataformas', 'Vrbo'], ['homeaway.pt', 'plataformas', 'Vrbo'],
            ['visitmontemornovo.com', 'turismo', 'Visit Montemor-o-Novo'], ['cm-montemornovo.pt', 'turismo', 'Câmara de Montemor-o-Novo'],
            ['rotan2.pt', 'turismo', 'Rota da N2'], ['visitalentejo.pt', 'turismo', 'Visit Alentejo'], ['visitportugal.com', 'turismo', 'Visit Portugal'],
            ['infraestruturasdeportugal.pt', 'turismo', 'Ecopista (IP)'],
        ];
        $host = strtolower($host);
        foreach ($t as [$nome, $canal, $rotulo]) if ($host === $nome || str_ends_with($host, '.' . $nome)) return [$canal, $rotulo];
        // As famílias com muitos endereços por país
        if (preg_match('/(^|\.)google\.[a-z.]{2,6}$/', $host)) return ['pesquisa', 'Google'];
        if (preg_match('/(^|\.)yahoo\.[a-z.]{2,6}$/', $host)) return ['pesquisa', 'Yahoo'];
        if (preg_match('/(^|\.)yandex\.[a-z.]{2,6}$/', $host)) return ['pesquisa', 'Yandex'];
        if (preg_match('/(^|\.)airbnb\.[a-z.]{2,6}$/', $host)) return ['plataformas', 'Airbnb'];
        if (preg_match('/(^|\.)tripadvisor\.[a-z.]{2,6}$/', $host)) return ['plataformas', 'Tripadvisor'];
        if (preg_match('/(^|\.)pinterest\.[a-z.]{2,6}$/', $host)) return ['social', 'Pinterest'];
        return null;
    }

    // ------------------------------------------------------------------------------------------------ registar

    /**
     * Regista o resumo de uma visita (o que o site.js manda). $srv é o $_SERVER do pedido. Tudo é conferido e reduzido ao que se
     * espera; o que não bate é deitado fora. Devolve 'ok', 'robo', 'recusado' ou 'cheio'.
     */
    public static function registar(array $in, array $srv, ?int $agora = null): string
    {
        try {
            $ua = substr((string)($srv['HTTP_USER_AGENT'] ?? ''), 0, 400);
            if (self::robo($ua) !== null) return 'robo';     // os robôs que correm JavaScript não são visitas (contam-se em index.php)
            $v = (string)($in['v'] ?? '');
            if (!preg_match('/^[0-9a-f]{16}$/', $v)) return 'recusado';
            $t = $agora ?? time(); $dia = self::agora($t)->format('Y-m-d');   // $agora só é dado pelos testes
            $proprio = strtolower((string)preg_replace('/:\d+$/', '', (string)($srv['HTTP_HOST'] ?? '')));
            $proprios = array_values(array_unique(array_filter([$proprio, (string)preg_replace('/^www\./', '', $proprio), 'www.' . $proprio])));
            $o = strtolower(trim((string)($in['o'] ?? '')));
            if (!preg_match('/^[a-z0-9.-]{1,80}$/', $o)) $o = '';
            $utm = [];
            foreach (['s', 'm', 'c'] as $k) {
                $x = strtolower(trim((string)(is_array($in['q'] ?? null) ? ($in['q'][$k] ?? '') : '')));
                $x = (string)preg_replace('/[^a-z0-9 ._-]+/', '', $x);
                if ($x !== '') $utm[$k] = substr($x, 0, 40);
            }
            [$ap, $so, $br] = self::aparelho($ua, !empty($in['tq']));
            [$canal, $nome] = self::origem($o, $utm, $br, $proprios);
            $pais = '?';
            $z = (string)($in['z'] ?? '');
            if ($z !== '' && preg_match('#^[A-Za-z_]+(/[A-Za-z0-9_+-]+){1,2}$#', $z)) {
                try { $loc = (new DateTimeZone($z))->getLocation(); $cc = (string)($loc['country_code'] ?? ''); if (preg_match('/^[A-Z]{2}$/', $cc)) $pais = $cc; } catch (Throwable $e) {}
            }
            $n = strtolower(substr((string)($in['n'] ?? ''), 0, 2));
            if (!preg_match('/^[a-z]{2}$/', $n)) $n = '?';
            $sec = [];
            foreach ((array)($in['s'] ?? []) as $s) if (is_string($s) && in_array($s, self::SECCOES, true) && !in_array($s, $sec, true)) $sec[] = $s;
            $x = (string)($in['x'] ?? ''); if (!in_array($x, self::SECCOES, true)) $x = $sec ? end($sec) : 'inicio';
            $ev = [];
            foreach ((array)($in['e'] ?? []) as $k => $q) if (is_string($k) && in_array($k, self::ACOES, true)) $ev[$k] = max(0, min(99, (int)$q));
            $linha = [
                'k' => 'v', 't' => $t, 'v' => $v, 'u' => self::visitante((string)($srv['REMOTE_ADDR'] ?? ''), $ua, $dia),
                'l' => (($in['l'] ?? 'pt') === 'en') ? 'en' : 'pt',
                'c' => $canal, 'o' => $nome, 'p' => $pais, 'a' => $ap, 's' => $so, 'b' => $br, 'n' => $n,
                'd' => max(0, min(14400, (int)($in['d'] ?? 0))), 'r' => max(0, min(100, (int)($in['r'] ?? 0))),
                'sec' => $sec, 'x' => $x, 'e' => $ev,
            ];
            if (isset($utm['c'])) $linha['q'] = $utm['c'];
            // A última estadia simulada: o mês da entrada, as noites e as pessoas (para saber que datas procuram). Nunca nomes nem contactos.
            $p = is_array($in['p'] ?? null) ? $in['p'] : [];
            if (preg_match('/^20\d{2}-(0[1-9]|1[0-2])$/', (string)($p['m'] ?? ''))) {
                $linha['pm'] = (string)$p['m']; $linha['pn'] = max(1, min(60, (int)($p['n'] ?? 1))); $linha['pp'] = max(0, min(20, (int)($p['x'] ?? 0)));
            }
            return self::escrever($dia, $linha) ? 'ok' : 'cheio';
        } catch (Throwable $e) {
            return 'recusado';
        }
    }

    /** A visita de um robô a uma página (chamado pelo index.php). Só o grupo e o nome; nunca o endereço de onde vem. */
    public static function roboNaPagina(string $ua, string $lingua): void
    {
        try {
            $r = self::robo(substr($ua, 0, 400));
            if ($r === null) return;
            self::escrever(self::hoje(), ['k' => 'r', 't' => time(), 'g' => $r[0], 'n' => $r[1], 'l' => $lingua === 'en' ? 'en' : 'pt']);
        } catch (Throwable $e) {}
    }

    /** Um pedido de datas que a app aceitou (chamado pelo api/prereserva.php): conta-se do lado do servidor, sem depender do browser. */
    public static function pedidoAceite(string $lingua): void
    {
        try { self::escrever(self::hoje(), ['k' => 'p', 't' => time(), 'l' => $lingua === 'en' ? 'en' : 'pt']); } catch (Throwable $e) {}
    }

    // ------------------------------------------------------------------------------------------------ os totais de um dia

    /** Soma 1 (ou $n) a uma chave de um quadro de contagens. */
    private static function mais(array &$q, string $k, int $n = 1): void
    {
        $q[$k] = ($q[$k] ?? 0) + $n;
    }

    /** Os $n maiores de um quadro, por ordem; o resto junta-se em «outros». */
    private static function maiores(array $q, int $n): array
    {
        arsort($q);
        if (count($q) <= $n) return $q;
        $cima = array_slice($q, 0, $n, true);
        $cima['outros'] = ($cima['outros'] ?? 0) + array_sum(array_slice($q, $n, null, true));
        return $cima;
    }

    /**
     * Os totais de um dia: só contagens (é isto, e só isto, que segue para a app). Uma «visita» é uma sessão: as páginas abertas pelo
     * mesmo visitante com menos de meia hora entre elas (abrir a página inglesa a seguir à portuguesa é a mesma visita).
     */
    public static function agregar(string $dia): array
    {
        $paginas = []; $robos = ['ia' => [], 'pesquisa' => [], 'partilhas' => [], 'outros' => 0]; $pedidos = 0;
        $f = self::pasta() . "/$dia.jsonl";
        $h = is_file($f) ? @fopen($f, 'r') : false;
        if ($h) {
            while (($l = fgets($h)) !== false) {
                $j = json_decode($l, true);
                if (!is_array($j)) continue;
                $k = $j['k'] ?? '';
                if ($k === 'r') {
                    $g = (string)($j['g'] ?? 'outros');
                    if ($g === 'outros' || !isset($robos[$g])) $robos['outros']++; else self::mais($robos[$g], (string)($j['n'] ?? '?'));
                } elseif ($k === 'p') {
                    $pedidos++;
                } elseif ($k === 'v' && isset($j['v'], $j['u'], $j['t'])) {
                    $id = (string)$j['v'];
                    if (!isset($paginas[$id])) { $j['t0'] = (int)$j['t']; $paginas[$id] = $j; continue; }
                    // O mesmo carregamento de página manda vários resumos, cada um com tudo até aí: fica o maior de cada coisa.
                    $a = &$paginas[$id];
                    $a['d'] = max((int)$a['d'], (int)($j['d'] ?? 0)); $a['r'] = max((int)$a['r'], (int)($j['r'] ?? 0));
                    if (count((array)($j['sec'] ?? [])) >= count((array)$a['sec'])) { $a['sec'] = (array)$j['sec']; $a['x'] = (string)($j['x'] ?? $a['x']); }
                    foreach ((array)($j['e'] ?? []) as $ek => $en) $a['e'][$ek] = max((int)($a['e'][$ek] ?? 0), (int)$en);
                    foreach (['pm', 'pn', 'pp'] as $pk) if (isset($j[$pk])) $a[$pk] = $j[$pk];
                    $a['t'] = max((int)$a['t'], (int)$j['t']);
                    unset($a);
                }
            }
            fclose($h);
        }

        // As visitas (sessões): por visitante, pela ordem em que abriu as páginas
        $porVisitante = [];
        foreach ($paginas as $p) $porVisitante[(string)$p['u']][] = $p;
        $visitas = [];
        foreach ($porVisitante as $lista) {
            usort($lista, fn($a, $b) => $a['t0'] <=> $b['t0']);
            $s = null;
            foreach ($lista as $p) {
                if ($s === null || $p['t0'] - $s['fim'] > self::SESSAO) {
                    if ($s !== null) $visitas[] = $s;
                    $s = ['t0' => (int)$p['t0'], 'fim' => (int)$p['t'], 'l' => $p['l'], 'c' => $p['c'], 'o' => $p['o'], 'q' => $p['q'] ?? '', 'p' => $p['p'], 'a' => $p['a'],
                        's' => $p['s'], 'b' => $p['b'], 'n' => $p['n'], 'd' => 0, 'r' => 0, 'sec' => [], 'x' => 'inicio', 'e' => [], 'pag' => 0, 'pm' => null, 'pn' => 0, 'pp' => 0];
                }
                $s['fim'] = max($s['fim'], (int)$p['t']); $s['pag']++;
                $s['d'] += (int)$p['d']; $s['r'] = max($s['r'], (int)$p['r']);
                foreach ((array)$p['sec'] as $x) if (!in_array($x, $s['sec'], true)) $s['sec'][] = $x;
                $s['x'] = (string)($p['x'] ?? $s['x']);
                foreach ((array)$p['e'] as $ek => $en) $s['e'][$ek] = ($s['e'][$ek] ?? 0) + (int)$en;
                if (isset($p['pm'])) { $s['pm'] = $p['pm']; $s['pn'] = (int)($p['pn'] ?? 0); $s['pp'] = (int)($p['pp'] ?? 0); }
            }
            if ($s !== null) $visitas[] = $s;
        }

        $T = ['v' => self::VERSAO, 'dia' => $dia, 'visitas' => count($visitas), 'visitantes' => count($porVisitante), 'paginas' => count($paginas),
            'lingua' => [], 'canal' => [], 'origem' => [], 'campanhas' => [], 'pais' => [], 'aparelho' => [], 'sistema' => [], 'navegador' => [],
            'lingua_browser' => [], 'horas' => array_fill(0, 24, 0),
            'tempo' => ['soma' => 0, 'media' => 0, 'mediana' => 0, 'faixas' => ['ate10' => 0, 'ate30' => 0, 'ate60' => 0, 'ate180' => 0, 'mais' => 0]],
            'rolagem' => ['25' => 0, '50' => 0, '75' => 0, '100' => 0], 'saltos' => 0, 'seccoes' => [], 'saida' => [],
            'funil' => ['visitas' => count($visitas), 'datas' => 0, 'preco' => 0, 'pediu' => 0], 'contactos' => [], 'com_contacto' => 0, 'acoes' => [],
            'procura' => [], 'noites' => ['soma' => 0, 'n' => 0], 'pessoas' => ['soma' => 0, 'n' => 0],
            'pedidos' => $pedidos, 'robos' => ['ia' => self::maiores($robos['ia'], 12), 'pesquisa' => self::maiores($robos['pesquisa'], 12),
                'partilhas' => self::maiores($robos['partilhas'], 12), 'outros' => $robos['outros']]];
        $duracoes = [];
        foreach ($visitas as $s) {
            self::mais($T['lingua'], (string)$s['l']); self::mais($T['canal'], (string)$s['c']); self::mais($T['origem'], (string)$s['o']);
            if ($s['q'] !== '') self::mais($T['campanhas'], (string)$s['o'] . ' / ' . (string)$s['q']);
            self::mais($T['pais'], (string)$s['p']); self::mais($T['aparelho'], (string)$s['a']); self::mais($T['sistema'], (string)$s['s']);
            self::mais($T['navegador'], (string)$s['b']); self::mais($T['lingua_browser'], (string)$s['n']);
            $T['horas'][(int)self::agora($s['t0'])->format('G')]++;
            $d = (int)$s['d']; $duracoes[] = $d; $T['tempo']['soma'] += $d;
            $T['tempo']['faixas'][$d < 10 ? 'ate10' : ($d < 30 ? 'ate30' : ($d < 60 ? 'ate60' : ($d < 180 ? 'ate180' : 'mais')))]++;
            foreach ([25, 50, 75, 100] as $marco) if ($s['r'] >= ($marco === 100 ? 97 : $marco)) $T['rolagem'][(string)$marco]++;
            foreach ($s['sec'] as $x) self::mais($T['seccoes'], (string)$x);
            self::mais($T['saida'], (string)$s['x']);
            $fez = array_filter($s['e'], fn($n) => $n > 0);
            if ($s['pag'] === 1 && $d < 10 && $s['r'] < 30 && !$fez) $T['saltos']++;
            foreach (['datas', 'preco', 'pediu'] as $passo) if (!empty($s['e'][$passo])) $T['funil'][$passo]++;
            $contacto = false;
            foreach (self::CONTACTOS as $c) if (!empty($s['e'][$c])) { self::mais($T['contactos'], $c); $contacto = true; }   // visitas que o fizeram, não toques
            if ($contacto) $T['com_contacto']++;
            foreach (['menu', 'galeria', 'foto', 'lingua', 'instagram', 'mapa', 'sair', 'pedido_falhou'] as $c) if (!empty($s['e'][$c])) self::mais($T['acoes'], $c);
            if ($s['pm'] !== null) {
                self::mais($T['procura'], (string)$s['pm']);
                $T['noites']['soma'] += (int)$s['pn']; $T['noites']['n']++;
                if ($s['pp'] > 0) { $T['pessoas']['soma'] += (int)$s['pp']; $T['pessoas']['n']++; }
            }
        }
        if ($duracoes) {
            sort($duracoes); $n = count($duracoes);
            $T['tempo']['media'] = (int)round($T['tempo']['soma'] / $n);
            $T['tempo']['mediana'] = (int)($n % 2 ? $duracoes[intdiv($n, 2)] : round(($duracoes[$n / 2 - 1] + $duracoes[$n / 2]) / 2));
        }
        $T['origem'] = self::maiores($T['origem'], 20); $T['campanhas'] = self::maiores($T['campanhas'], 12); $T['pais'] = self::maiores($T['pais'], 20);
        $T['navegador'] = self::maiores($T['navegador'], 10); $T['lingua_browser'] = self::maiores($T['lingua_browser'], 10);
        ksort($T['procura']);
        return $T;
    }

    // ------------------------------------------------------------------------------------------------ entregar à app

    /**
     * Entrega à app os totais dos dias que ela ainda não tem fechados (e os de hoje, até à hora). No máximo de hora a hora; se a
     * entrega falhar, tenta outra vez dez minutos depois. Sem a chave da app, não faz nada (os dias ficam guardados 45 dias e
     * seguem quando a chave existir). Devolve uma palavra sobre o que aconteceu (para os testes).
     */
    public static function entregar(bool $forcar = false): string
    {
        try {
            $cfg = mcb_config();
            if (empty($cfg['SITE_CHAVE']) || empty($cfg['APP_URL'])) return 'sem chave';
            $marca = self::pasta() . '/entregue.json';
            $e = json_decode((string)@file_get_contents($marca), true);
            if (!is_array($e)) $e = ['quando' => 0, 'dias' => []];
            if (!is_array($e['dias'] ?? null)) $e['dias'] = [];
            if (!$forcar && time() - (int)($e['quando'] ?? 0) < 3600) return 'cedo';
            $e['quando'] = time();                           // marca já: dois pedidos ao mesmo tempo não entregam os dois
            @file_put_contents($marca, json_encode($e), LOCK_EX);
            $hoje = self::hoje(); $dias = [];
            foreach (glob(self::pasta() . '/20??-??-??.jsonl') ?: [] as $f) {
                $d = basename($f, '.jsonl');
                if ($d !== $hoje && !empty($e['dias'][$d])) continue;       // dia fechado e já entregue depois de fechar
                $dias[] = ['dia' => $d, 'dados' => self::agregar($d)];
            }
            if (!$dias) { self::limpar($e); return 'nada'; }
            [$cod, $corpo] = http_json(rtrim((string)$cfg['APP_URL'], '/') . '/site_medida.php', ['sitio' => self::sitio(), 'versao' => self::VERSAO, 'dias' => $dias],
                ['X-Site-Chave: ' . $cfg['SITE_CHAVE']], 6);
            $j = json_decode($corpo, true);
            if ($cod === 200 && is_array($j) && !empty($j['ok'])) {
                foreach ($dias as $x) if ($x['dia'] !== $hoje) $e['dias'][$x['dia']] = 1;
                $e['ultima'] = date(DATE_ATOM); $e['resultado'] = 'ok · ' . count($dias) . ' dia(s)';
                @file_put_contents($marca, json_encode($e), LOCK_EX);
                self::limpar($e);
                return 'ok';
            }
            $e['quando'] = time() - 3000;                    // falhou: volta a tentar daqui a dez minutos
            $e['resultado'] = 'falhou · HTTP ' . $cod . ' · ' . date(DATE_ATOM);
            @file_put_contents($marca, json_encode($e), LOCK_EX);
            return 'falhou';
        } catch (Throwable $x) {
            return 'falhou';
        }
    }

    /** Apaga os ficheiros dos dias com mais de 45 dias (e esquece-os na marca das entregas). */
    private static function limpar(array $e): void
    {
        $limite = self::agora(time() - self::DIAS_GUARDADOS * 86400)->format('Y-m-d');
        foreach (glob(self::pasta() . '/20??-??-??.jsonl') ?: [] as $f) if (basename($f, '.jsonl') < $limite) @unlink($f);
        $antes = count($e['dias'] ?? []);
        foreach (array_keys($e['dias'] ?? []) as $d) if ($d < $limite) unset($e['dias'][$d]);
        if (count($e['dias'] ?? []) !== $antes) @file_put_contents(self::pasta() . '/entregue.json', json_encode($e), LOCK_EX);
    }
}
