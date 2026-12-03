<?php
// Monte Casa Branca · tarifa privada 2026/2027 e a conta da estadia (a mesma regra da app, lib/motor.php → orcamento()).
// Portado de lovable/src/lib/tarifas.ts (Claude, 25/10/2026). Em produção a porta #190 (site_tarifa.php) é a fonte;
// esta conta serve quando a app não responde e como espelho para testes. Devolve a mesma forma da porta #190.
declare(strict_types=1);

final class Tarifas
{
    public const PAX_MAX = 8;
    public const REGRAS = ['Entrada a partir das 16h', 'Saída até às 11h'];
    public const MENSAL = ['valor' => 4000, 'noites' => 28, 'meses' => [11, 12, 1, 2, 3]];

    // As mensagens da conta nas duas línguas do site (versão 10): [português, inglês]. A língua vem do pedido (api/tarifa.php?lingua=en).
    private const TEXTOS = [
        'datas' => ['Escolham a data de entrada e a de saída.', 'Choose your arrival and departure dates.'],
        'ordem' => ['A saída tem de ser depois da entrada.', 'Departure has to be after arrival.'],
        'longa' => ['Para estadias com mais de 60 noites, falem connosco.', 'For stays of more than 60 nights, please get in touch.'],
        'passado' => ['A data de entrada já passou.', 'That arrival date has already passed.'],
        'pax' => ['A casa recebe até {n} pessoas.', 'The house sleeps up to {n}.'],
        'sem_tarifa' => ['Não temos tarifa para estas datas; falem connosco.', 'We have no rate for these dates yet; please get in touch.'],
        'verao' => ['No verão (18 de julho a 31 de agosto) as estadias são de sábado a sábado, 7 noites ou mais.', 'In summer (18 July to 31 August) stays run from Saturday to Saturday, 7 nights or more.'],
        'min' => ['Nesta época o mínimo são {n} noites.', 'At this time of year the minimum stay is {n} nights.'],
        'ano' => ['A tarifa de {ano} ainda não está publicada; a estimativa usa a de {usado}.', 'Rates for {ano} are not published yet; this estimate uses those for {usado}.'],
        'mensal' => ['Estadia longa: aplica-se o preço mensal ({valor} por {noites} noites) mais a limpeza.', 'Long stay: the monthly price applies ({valor} for {noites} nights), plus cleaning.'],
        'regra_entrada' => ['Entrada a partir das 16h', 'Check-in from 4 pm'],
        'regra_saida' => ['Saída até às 11h', 'Check-out by 11 am'],
    ];
    private static string $lingua = 'pt';

    /** A língua das mensagens: 'pt' (por omissão) ou 'en'. */
    public static function lingua(string $l): void
    {
        self::$lingua = $l === 'en' ? 'en' : 'pt';
    }

    public static function t(string $chave, array $valores = []): string
    {
        $s = self::TEXTOS[$chave][self::$lingua === 'en' ? 1 : 0];
        foreach ($valores as $k => $v) $s = str_replace('{' . $k . '}', (string)$v, $s);
        return $s;
    }

    private static function epocas(int $inicioVerao, int $verao, int $setembro): array
    {
        return [
            ['nome' => 'Inverno', 'ini' => [1, 1], 'fim' => [2, 29], 'noite' => 250, 'min' => 2],
            ['nome' => 'Primavera', 'ini' => [3, 1], 'fim' => [5, 1], 'noite' => 280, 'min' => 2],
            ['nome' => 'Maio', 'ini' => [5, 2], 'fim' => [5, 31], 'noite' => 330, 'min' => 2],
            ['nome' => 'Início do verão', 'ini' => [6, 1], 'fim' => [7, 17], 'noite' => $inicioVerao, 'min' => 2],
            ['nome' => 'Verão', 'ini' => [7, 18], 'fim' => [8, 31], 'noite' => $verao, 'min' => 7, 'sabado' => true],
            ['nome' => 'Setembro', 'ini' => [9, 1], 'fim' => [9, 30], 'noite' => $setembro, 'min' => 2],
            ['nome' => 'Outono', 'ini' => [10, 1], 'fim' => [11, 30], 'noite' => 250, 'min' => 2],
            ['nome' => 'Dezembro', 'ini' => [12, 1], 'fim' => [12, 31], 'noite' => 330, 'min' => 2],
        ];
    }

    /** Tarifa privada por ano (= a do site, a mais baixa de todos os canais). */
    public static function anos(): array
    {
        return [
            2026 => ['limpeza' => 170, 'epocas' => self::epocas(380, 405, 330)],
            2027 => ['limpeza' => 180, 'epocas' => self::epocas(390, 410, 340)],
        ];
    }

    public static function isoValido(string $s): bool
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $s, $m)) return false;
        return checkdate((int)$m[2], (int)$m[3], (int)$m[1]);
    }

    private static function dt(string $iso): DateTimeImmutable
    {
        return new DateTimeImmutable($iso . ' 12:00:00', new DateTimeZone('Europe/Lisbon'));
    }

    public static function epocaDe(string $iso): ?array
    {
        $d = self::dt($iso);
        $ano = (int)$d->format('Y');
        $anos = self::anos();
        $chaves = array_keys($anos);
        sort($chaves);
        $usado = $ano;
        $aviso = null;
        if (!isset($anos[$ano])) {
            $usado = $ano < $chaves[0] ? $chaves[0] : $chaves[count($chaves) - 1];
            $aviso = self::t('ano', ['ano' => $ano, 'usado' => $usado]);
        }
        $t = $anos[$usado];
        $md = (int)$d->format('n') * 100 + (int)$d->format('j');
        foreach ($t['epocas'] as $e) {
            $ini = $e['ini'][0] * 100 + $e['ini'][1];
            $fim = $e['fim'][0] * 100 + $e['fim'][1];
            if ($md >= $ini && $md <= $fim) {
                return ['nome' => $e['nome'], 'noite' => $e['noite'], 'min_noites' => $e['min'], 'sabado_a_sabado' => !empty($e['sabado']),
                    'ano_tarifa' => $usado, 'limpeza' => $t['limpeza'], 'aviso' => $aviso];
            }
        }
        return null;
    }

    private static function falha(array $R, string $erro, string $msg): array
    {
        $R['ok'] = false; $R['erro'] = $erro; $R['mensagem'] = $msg;
        return $R;
    }

    public static function euros(float $v): string
    {
        if (self::$lingua === 'en') return '€' . number_format($v, fmod($v, 1.0) ? 2 : 0, '.', ',');
        $s = number_format($v, fmod($v, 1.0) ? 2 : 0, ',', "\u{00A0}");
        return $s . "\u{00A0}€";
    }

    /** A conta do site: mesma forma da resposta da porta #190 (contrato_portas_v1.md §2). */
    public static function orcamento(string $entrada, string $saida, int $pax, ?DateTimeImmutable $hoje = null): array
    {
        $R = ['ok' => false, 'entrada' => $entrada, 'saida' => $saida, 'pax' => $pax, 'avisos' => [], 'regras' => [self::t('regra_entrada'), self::t('regra_saida')], 'fonte' => 'site'];
        if (!self::isoValido($entrada) || !self::isoValido($saida)) return self::falha($R, 'datas', self::t('datas'));
        $de = self::dt($entrada); $ate = self::dt($saida);
        $n = (int)$de->diff($ate)->format('%r%a');
        if ($n <= 0) return self::falha($R, 'datas', self::t('ordem'));
        if ($n > 60) return self::falha($R, 'datas', self::t('longa'));
        $hoje = $hoje ?? new DateTimeImmutable('today 12:00:00', new DateTimeZone('Europe/Lisbon'));
        if ($de < $hoje) return self::falha($R, 'passado', self::t('passado'));
        if ($pax < 1 || $pax > self::PAX_MAX) return self::falha($R, 'pax', self::t('pax', ['n' => self::PAX_MAX]));
        $R['noites'] = $n;
        $ep0 = self::epocaDe($entrada);
        if (!$ep0) return self::falha($R, 'sem_tarifa', self::t('sem_tarifa'));
        if ($ep0['aviso']) $R['avisos'][] = $ep0['aviso'];
        $dormidas = 0.0; $verao = false; $mensalPossivel = true; $detalhe = [];
        $dia = $de;
        for ($i = 0; $i < $n; $i++) {
            $ep = self::epocaDe($dia->format('Y-m-d')) ?? $ep0;
            $dormidas += $ep['noite'];
            $detalhe[] = ['dia' => $dia->format('Y-m-d'), 'epoca' => $ep['nome'], 'noite' => $ep['noite']];
            if ($ep['sabado_a_sabado']) $verao = true;
            if (!in_array((int)$dia->format('n'), self::MENSAL['meses'], true)) $mensalPossivel = false;
            $dia = $dia->modify('+1 day');
        }
        $R['epoca'] = $ep0['nome']; $R['noite'] = $ep0['noite']; $R['min_noites'] = $ep0['min_noites']; $R['detalhe'] = $detalhe;
        if ($verao) {
            $e = (int)$de->format('w'); $s = (int)$ate->format('w');
            if ($n < 7 || $e !== 6 || $s !== 6) {
                $R['min_noites'] = 7;
                return self::falha($R, 'verao_sabado', self::t('verao'));
            }
        } elseif ($n < $ep0['min_noites']) {
            return self::falha($R, 'min_noites', self::t('min', ['n' => $ep0['min_noites']]));
        }
        if ($n >= self::MENSAL['noites'] && $mensalPossivel) {
            $dormidas = round(self::MENSAL['valor'] / self::MENSAL['noites'] * $n, 2);
            $R['mensal'] = true;
            $R['avisos'][] = self::t('mensal', ['valor' => self::euros(self::MENSAL['valor']), 'noites' => self::MENSAL['noites']]);
        }
        $R['limpeza'] = $ep0['limpeza'];
        $R['dormidas'] = round($dormidas, 2);
        $R['total'] = round($R['dormidas'] + $R['limpeza'], 2);
        // A saída tardia (quando ninguém entra no dia da saída) é dita pelo painel do site, que conhece o calendário:
        // conteudo.php → 'disponibilidade' → 'saida_tardia', com a hora de inc/factos.php. Sem pôr do sol (Diogo, 15/11/2026).
        $R['ok'] = true;
        $R['calculado_em'] = (new DateTimeImmutable('now', new DateTimeZone('UTC')))->format(DATE_ATOM);
        return $R;
    }
}
