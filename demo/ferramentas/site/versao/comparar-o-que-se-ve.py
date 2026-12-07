#!/usr/bin/env python3
"""Compara dois ficheiros do o-que-se-ve.cjs (a mesma página em duas versões) e diz se o que se vê é igual.

Uso:  python3 demo/ferramentas/site/versao/comparar-o-que-se-ve.py <antes.json> <depois.json> [--versao A B]

Sai com 0 se tudo o que se vê for igual, com 1 se houver uma diferença (e mostra-a). «--versao 13 14» diz que a linha do ensaio
(«Ensaio · versão 13 · 07/12/2026») é a única que pode mudar, do número A para o número B e na data.
"""
import json
import re
import sys


def ler(caminho, versao):
    d = json.load(open(caminho, encoding='utf-8'))
    for largura in d['larguras'].values():
        for chave in ('textos', 'noEcra'):
            if versao:
                # a linha do ensaio: o número e a data da versão mudam de uma versão para a outra, e só isso
                largura[chave] = sorted(re.sub(r'(vers(?:ão|ion)) %s\b' % versao, r'\1 N', re.sub(r'\b\d{2}/\d{2}/\d{4}\b', 'DATA', t)) for t in largura[chave])
        # Algumas faixas mostram as fotografias por ordem diferente em cada visita (e repetem as primeiras para a volta não ter
        # costura): o que conta é QUE fotografias há e que descrição tem cada uma, não a ordem nem quantas vezes aparecem.
        largura['fotos'] = sorted(set(largura['fotos']))
        listas = []
        for g in largura['galerias']:
            try:
                j = json.loads(g)
                listas.append(json.dumps({'nome': j.get('nome'), 'fotos': sorted(json.dumps(f, ensure_ascii=False, sort_keys=True) for f in j.get('fotos', []))}, ensure_ascii=False))
            except (ValueError, AttributeError):
                listas.append(g)
        largura['galerias'] = sorted(listas)
    return d


def main():
    args = sys.argv[1:]
    va = vb = None
    if '--versao' in args:
        i = args.index('--versao')
        va, vb = args[i + 1], args[i + 2]
        del args[i:i + 3]
    if len(args) != 2:
        print(__doc__)
        return 2
    a, b = ler(args[0], va), ler(args[1], vb)
    diferencas = 0
    for largura in sorted(a['larguras'], key=int):
        la, lb = a['larguras'][largura], b['larguras'].get(largura)
        if lb is None:
            print(f'{largura} px: falta no segundo ficheiro')
            diferencas += 1
            continue
        for chave, nome in (('textos', 'textos'), ('rotulos', 'descrições e rótulos'), ('fotos', 'fotografias'), ('ligacoes', 'ligações'),
                            ('galerias', 'listas das fotografias em grande'), ('noEcra', 'o que se lê no ecrã')):
            sa, sb = list(la[chave]), list(lb[chave])
            if sa == sb:
                print(f'{largura} px · {nome}: iguais ({len(sa)})')
                continue
            diferencas += 1
            so_a = [x for x in sa if x not in sb]
            so_b = [x for x in sb if x not in sa]
            print(f'{largura} px · {nome}: DIFERENTES ({len(sa)} antes, {len(sb)} depois)')
            for x in so_a[:8]:
                print('   só antes:  ' + x[:200])
            for x in so_b[:8]:
                print('   só depois: ' + x[:200])
        for chave, nome in (('doJs', 'os textos que o site.js usa'), ('elementos', 'número de elementos da página')):
            if la[chave] == lb[chave]:
                print(f'{largura} px · {nome}: iguais')
            else:
                diferencas += 1
                print(f'{largura} px · {nome}: DIFERENTES')
    print('O QUE SE VÊ É IGUAL NAS DUAS VERSÕES' if diferencas == 0 else f'HÁ {diferencas} DIFERENÇA(S) NO QUE SE VÊ')
    return 0 if diferencas == 0 else 1


if __name__ == '__main__':
    sys.exit(main())
