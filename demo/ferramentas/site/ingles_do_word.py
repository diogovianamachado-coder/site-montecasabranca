#!/usr/bin/env python3
"""O Word do inglês, devolvido: o que mudou, linha a linha.

O Diogo (ou quem ele quiser) escreve por cima da coluna «English» do Word feito por ingles_word.cjs e devolve o ficheiro.
Este guião lê as tabelas do Word devolvido e compara-as, pelo número de cada linha, com as linhas com que o Word foi feito:

    python3 demo/ferramentas/site/ingles_do_word.py <devolvido.docx> <linhas.json> [--json mudancas.json]

<linhas.json> é o ficheiro guardado ao lado do Word (docs/conteudos/…_ingles_ao_lado_do_portugues.linhas.json): as linhas tal
como saíram nesse dia. Diz, por esta ordem: o inglês que mudou, o português que mudou, as notas escritas, e o que não bate
(linhas em falta, números repetidos ou desconhecidos). Não escreve nada no site: aplicar é à mão, em site/conteudo.en.php
(e em site/conteudo.php, se o português mudar), com a «chave» que cada linha traz quando é um texto só.

O Word vem de fora: lê-se só o word/document.xml, sem o desempacotar para o disco, e recusa-se um ficheiro com DOCTYPE.
Alterações registadas (o «registar alterações» do Word): conta o texto como fica depois de aceites (o inserido entra, o apagado sai).
"""
import io
import json
import re
import sys
import zipfile
import xml.etree.ElementTree as ET

W = '{http://schemas.openxmlformats.org/wordprocessingml/2006/main}'
FORA = {W + 'del', W + 'moveFrom'}          # o que foi apagado (ou mudado de sítio) com as alterações registadas não conta


def texto_de(no):
    """O texto de um parágrafo (ou de outro nó), sem o que está apagado em alterações registadas."""
    partes = []

    def andar(x):
        if x.tag in FORA:
            return
        if x.tag == W + 't':
            partes.append(x.text or '')
        elif x.tag == W + 'tab':
            partes.append('\t')
        elif x.tag in (W + 'br', W + 'cr'):
            partes.append('\n')
        elif x.tag == W + 'noBreakHyphen':
            partes.append('-')
        for f in x:
            andar(f)

    andar(no)
    return ''.join(partes)


def celula(tc):
    """Os parágrafos de uma célula, um por linha (as tabelas dentro de uma célula não contam)."""
    return '\n'.join(texto_de(p) for p in tc.findall(W + 'p'))


def arrumar(s):
    """Para comparar: espaços a mais, quebras de linha e espaços que não partem contam como um espaço."""
    return re.sub(r'\s+', ' ', (s or '').replace(' ', ' ')).strip()


def ler_word(caminho):
    with zipfile.ZipFile(caminho) as z:
        info = z.getinfo('word/document.xml')
        if info.file_size > 60 * 1024 * 1024:
            sys.exit('o documento é grande de mais para ser este Word')
        xml = z.read('word/document.xml')
    if b'<!DOCTYPE' in xml[:4096] or b'<!ENTITY' in xml:
        sys.exit('o Word traz um DOCTYPE, que um documento do Word nunca tem: não o leio')
    raiz = ET.fromstring(xml)
    linhas, repetidas, sem_numero = {}, [], 0
    for tabela in raiz.iter(W + 'tbl'):
        for tr in tabela.findall(W + 'tr'):
            cs = [celula(tc) for tc in tr.findall(W + 'tc')]
            if len(cs) < 4:
                continue
            n = arrumar(cs[0])
            if not n.isdigit():
                if n and n.lower() not in ('n.º', 'nº', 'n.o'):
                    sem_numero += 1
                continue
            n = int(n)
            if n in linhas:
                repetidas.append(n)
                continue
            linhas[n] = {'onde': cs[1], 'pt': cs[2], 'en': cs[3], 'notas': cs[4] if len(cs) > 4 else ''}
    return linhas, repetidas, sem_numero


def main():
    args = [a for a in sys.argv[1:] if not a.startswith('--')]
    if len(args) < 2:
        sys.exit(__doc__)
    saida_json = sys.argv[sys.argv.index('--json') + 1] if '--json' in sys.argv and sys.argv.index('--json') + 1 < len(sys.argv) else None
    if saida_json in args:
        args.remove(saida_json)
    word, base_caminho = args[0], args[1]
    base = json.load(io.open(base_caminho, encoding='utf-8'))
    originais = {l['n']: l for l in base['linhas']}
    lidas, repetidas, sem_numero = ler_word(word)

    ingles, portugues, notas = [], [], []
    for n in sorted(originais):
        o, d = originais[n], lidas.get(n)
        if d is None:
            continue
        if arrumar(d['en']) != arrumar(o['en']):
            ingles.append({'n': n, 'onde': o['onde'], 'seccao': o['seccao'], 'chave': o.get('chave'), 'antes': o['en'], 'depois': arrumar(d['en'])})
        if arrumar(d['pt']) != arrumar(o['pt']):
            portugues.append({'n': n, 'onde': o['onde'], 'seccao': o['seccao'], 'chave': o.get('chave'), 'antes': o['pt'], 'depois': arrumar(d['pt'])})
        if arrumar(d['notas']):
            notas.append({'n': n, 'onde': o['onde'], 'seccao': o['seccao'], 'nota': arrumar(d['notas']), 'en': arrumar(d['en'])})
    em_falta = [n for n in sorted(originais) if n not in lidas]
    a_mais = [n for n in sorted(lidas) if n not in originais]

    print('O Word tem %d linhas com número; o original tinha %d (versão %s, %s).' % (len(lidas), len(originais), base.get('versao'), base.get('data')))

    def mostrar(titulo, lista, campos):
        print('\n== %s: %d' % (titulo, len(lista)))
        for x in lista:
            print('\nlinha %d · %s · %s%s' % (x['n'], x['seccao'], x['onde'], (' · chave: ' + x['chave']) if x.get('chave') else ''))
            for rotulo, k in campos:
                print('  %s %s' % (rotulo, x[k] if x[k] != '' else '(vazio)'))

    mostrar('Inglês que mudou', ingles, [('antes: ', 'antes'), ('depois:', 'depois')])
    mostrar('Português que mudou', portugues, [('antes: ', 'antes'), ('depois:', 'depois')])
    mostrar('Notas', notas, [('nota:  ', 'nota'), ('inglês:', 'en')])

    print('\n== O que não bate')
    print('  linhas do original que não estão no Word: %s' % (', '.join(map(str, em_falta)) or 'nenhuma'))
    print('  números no Word que o original não tem: %s' % (', '.join(map(str, a_mais)) or 'nenhum'))
    print('  números repetidos no Word (ficou a primeira): %s' % (', '.join(map(str, repetidas)) or 'nenhum'))
    if sem_numero:
        print('  linhas de tabela com a primeira coluna alterada (sem número): %d — confere-as à mão' % sem_numero)

    if saida_json:
        json.dump({'ingles': ingles, 'portugues': portugues, 'notas': notas, 'em_falta': em_falta, 'a_mais': a_mais, 'repetidas': repetidas},
                  io.open(saida_json, 'w', encoding='utf-8'), ensure_ascii=False, indent=1)
        print('\nmudanças escritas em ' + saida_json)
    return 0


if __name__ == '__main__':
    sys.exit(main())
