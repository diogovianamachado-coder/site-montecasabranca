#!/usr/bin/env python3
"""Monta a folha do guia «o site em português, com as fotografias» a partir das capturas do guia.cjs.

    python3 guia.py <pasta das capturas> <linhas.json> <pasta site/> <pasta de saída>

Escreve na pasta de saída: as imagens já cortadas ao tamanho de uma folha (JPEG), as miniaturas das fotografias do anexo e
guia.html, que o ingles_pdf.cjs passa a PDF. Cada imagem leva por baixo as linhas do documento do inglês que nela estão marcadas.
(Pedido do Diogo, 7/12/2026: «faz um pdf em português com o site com fotos para servir de guia».)
"""
import html
import json
import os
import sys

from PIL import Image, ImageStat

CAPTURAS, LINHAS, SITE, SAIDA = sys.argv[1:5]
os.makedirs(SAIDA, exist_ok=True)
G = json.load(open(os.path.join(CAPTURAS, 'guia.json'), encoding='utf-8'))
D = json.load(open(LINHAS, encoding='utf-8'))
POR_N = {l['n']: l for l in D['linhas']}

# Medidas da folha (A4 ao alto, margens do ingles_pdf.cjs: 14 mm em cima, 16 em baixo, 12 dos lados).
LARGURA_MM, ALTURA_MM = 186.0, 262.0
CABECA_MM = 17.0                      # o título da parte e a linha das marcas
MM_POR_PX = LARGURA_MM / 1000.0       # uma captura do computador (1000 px) ocupa a largura toda
LARGURA_JPG = 1500                    # as capturas vêm a 2000 px; para o PDF chegam 1500


def intervalos(ns):
    """[3,4,5,7,9,10] → «3 a 5, 7, 9 e 10»."""
    ns = sorted(set(ns))
    if not ns:
        return ''
    grupos, a = [], ns[0]
    for i, n in enumerate(ns):
        if i + 1 == len(ns) or ns[i + 1] != n + 1:
            if a == n:
                grupos.append(str(a))
            elif n == a + 1:
                grupos += [str(a), str(n)]          # dois seguidos dizem-se um a um («64, 65, 75 e 76»)
            else:
                grupos.append(f'{a} a {n}')
            if i + 1 < len(ns):
                a = ns[i + 1]
    return grupos[0] if len(grupos) == 1 else ', '.join(grupos[:-1]) + ' e ' + grupos[-1]


def linha_limpa(im, alvo, folga=170):
    """A linha de píxeis mais «lisa» perto de «alvo» (para cortar uma captura alta entre dois blocos, e não a meio de um texto)."""
    w, h = im.size
    melhor, nota = alvo, None
    for y in range(max(40, alvo - folga), min(h - 40, alvo + folga), 4):
        faixa = im.crop((0, y, w, y + 6)).convert('L')
        s = ImageStat.Stat(faixa).stddev[0] + abs(y - alvo) * 0.004
        if nota is None or s < nota:
            melhor, nota = y, s
    return melhor


def guardar(im, nome, largura=LARGURA_JPG, qualidade=80):
    w, h = im.size
    if w > largura:
        im = im.resize((largura, round(h * largura / w)), Image.LANCZOS)
    im.convert('RGB').save(os.path.join(SAIDA, nome), 'JPEG', quality=qualidade, optimize=True, progressive=True)
    return nome


def pedacos(c, limite_px, primeiro_px):
    """Corta uma captura em pedaços que cabem numa folha. Devolve [(ficheiro, largura css, altura css)]."""
    im = Image.open(os.path.join(CAPTURAS, c['ficheiro'])).convert('RGB')
    esc = im.size[0] / c['largura']                      # píxeis da imagem por píxel da página (2)
    alt = c['altura']
    base = c['ficheiro'].rsplit('.', 1)[0]
    # cabe numa folha (ou quase: até 22 % a mais encolhe-se a imagem em vez de a cortar)
    if alt <= primeiro_px * 1.22:
        return [(guardar(im, base + '.jpg'), c['largura'], alt)]
    saem, y0, n = [], 0, 1
    while y0 < alt:
        lim = primeiro_px if n == 1 else limite_px
        if alt - y0 <= lim * 1.12:
            y1 = alt
        else:
            y1 = round(linha_limpa(im, round((y0 + lim * 0.94) * esc)) / esc)
        saem.append((guardar(im.crop((0, round(y0 * esc), im.size[0], round(y1 * esc))), f'{base}-{n}.jpg'), c['largura'], y1 - y0))
        y0, n = y1, n + 1
    return saem


e = html.escape
blocos = []          # o HTML, bloco a bloco
indice = []          # para a folha de rosto: (título, linhas)


def legenda(c):
    marcadas = [m['n'] for m in c['marcas']]
    t = f'<b>Linhas marcadas:</b> {intervalos(marcadas)}.' if marcadas else ''
    return t


def figura(titulo, sub, imagens, classe=''):
    """Um bloco: título, linha das marcas e as imagens (já em <img> com a largura em mm)."""
    blocos.append(f'<section class="parte {classe}"><h2>{e(titulo)}</h2>' + (f'<p class="marcas">{sub}</p>' if sub else '') + imagens + '</section>')


# ----------------------------------------------------------------------------------------------- 1. as partes da página (computador)
POR_FICHEIRO = {c['parte']: c for c in G['capturas']}
SEM_IMAGEM = {}       # n → porquê (para a última folha)
for c in G['capturas']:
    if c['onde'] != 'computador' or c['parte'].startswith('20-'):
        continue
    ps = pedacos(c, round((ALTURA_MM - 6) / MM_POR_PX), round((ALTURA_MM - CABECA_MM) / MM_POR_PX))
    extra = ''
    if c['parte'].startswith('11-'):
        extra = ' As outras nove frases (linhas 66 a 74) aparecem uma de cada vez, neste mesmo sítio.'
    if c['parte'].startswith('12-'):
        extra = ' Os outros três álbuns abrem ao tocar no nome; «Ver todas as fotografias» abre o álbum inteiro por cima da página.'
    for i, (f, lw, lh) in enumerate(ps):
        cabe = (ALTURA_MM - (CABECA_MM if i == 0 else 6))
        larg_mm = LARGURA_MM if lh * MM_POR_PX <= cabe else LARGURA_MM * cabe / (lh * MM_POR_PX)
        img = f'<img src="{f}" style="width:{larg_mm:.1f}mm" alt="">'
        if i == 0:
            figura(c['titulo'], legenda(c) + extra, img)
        else:
            blocos.append(f'<section class="parte continua"><p class="marcas">{e(c["titulo"])} (continuação)</p>{img}</section>')
    indice.append((c['titulo'], [m['n'] for m in c['marcas']]))

# ----------------------------------------------------------------------------------------------- 2. o telemóvel
tel = [POR_FICHEIRO[k] for k in ('30-barra-de-baixo', '31-menu', '32-voltar') if k in POR_FICHEIRO]
if tel:
    imgs = '<div class="fila">' + ''.join(
        f'<figure><img src="{guardar(Image.open(os.path.join(CAPTURAS, c["ficheiro"])), c["parte"] + ".jpg", 780, 82)}" style="width:58mm" alt="">'
        f'<figcaption>{e(c["titulo"])}<br><span>{"linha" if len(c["marcas"]) == 1 else "linhas"} {intervalos([m["n"] for m in c["marcas"]])}</span></figcaption></figure>' for c in tel) + '</div>'
    figura('No telemóvel: a barra de baixo, o menu e o botão de voltar', '<b>Linhas marcadas:</b> ' + intervalos([m['n'] for c in tel for m in c['marcas']]) + '.', imgs, 'folha-nova')
    indice.append(('No telemóvel: a barra de baixo, o menu e o botão de voltar', [m['n'] for c in tel for m in c['marcas']]))

COL_MM = 88.0                                    # duas colunas por folha
for chave in ('33-painel-como-abre', '34-painel-com-datas'):
    c = POR_FICHEIRO.get(chave)
    if not c:
        continue
    im = Image.open(os.path.join(CAPTURAS, c['ficheiro'])).convert('RGB')
    esc = im.size[0] / c['largura']
    alt = im.size[1] / esc
    mm_px = COL_MM / c['largura']
    lim = round((ALTURA_MM - CABECA_MM - 4) / mm_px)
    cortes, y0 = [], 0
    while y0 < alt:
        y1 = alt if alt - y0 <= lim * 1.05 else linha_limpa(im, round((y0 + lim * 0.95) * esc), 120) / esc
        cortes.append((y0, y1)); y0 = y1
    nomes = [guardar(im.crop((0, round(a * esc), im.size[0], round(b * esc))), f'{chave}-{i + 1}.jpg', 780, 82) for i, (a, b) in enumerate(cortes)]
    for i in range(0, len(nomes), 2):
        par = ''.join(f'<img src="{n}" style="width:{COL_MM:.0f}mm" alt="">' for n in nomes[i:i + 2])
        if i == 0:
            figura(c['titulo'] + ' (no telemóvel)', legenda(c) + ' Lê-se de cima para baixo, primeiro a coluna da esquerda.', f'<div class="colunas">{par}</div>', 'folha-nova')
        else:
            blocos.append(f'<section class="parte continua folha-nova"><p class="marcas">{e(c["titulo"])} (continuação)</p><div class="colunas">{par}</div></section>')
    indice.append((c['titulo'], [m['n'] for m in c['marcas']]))

# ----------------------------------------------------------------------------------------------- 3. as fotografias (o anexo do documento)
anexo = [l for l in D['linhas'] if l['seccao'].startswith('Anexo')]
g = POR_FICHEIRO.get('20-fotografia-em-grande')
intro = ('<p class="texto">Cada fotografia do site tem uma descrição. Não se vê na página: é lida pelos motores de busca, pelos assistentes e pelos leitores de ecrã, '
         'e aparece por baixo da fotografia quando se abre em grande, como nesta imagem. No documento do inglês são as linhas '
         f'{anexo[0]["n"]} a {anexo[-1]["n"]} (o anexo). Nas folhas seguintes está cada fotografia com o número da sua linha e a descrição em português.</p>')
if g:
    f = guardar(Image.open(os.path.join(CAPTURAS, g['ficheiro'])), '20-fotografia-em-grande.jpg', 1300, 78)
    figura('As fotografias e as suas descrições', (f'<b>Linha marcada:</b> {intervalos([m["n"] for m in g["marcas"]])}.' if g['marcas'] else ''), intro + f'<img src="{f}" style="width:150mm" alt="">', 'folha-nova')
else:
    figura('As fotografias e as suas descrições', '', intro, 'folha-nova')

os.makedirs(os.path.join(SAIDA, 'fotos'), exist_ok=True)
celulas, faltam = [], []
for l in anexo:
    origem = None
    for cand in (l['onde'] + '-m.jpg', l['onde'] + '.jpg'):
        p = os.path.join(SITE, 'fotos', cand)
        if os.path.isfile(p):
            origem = p; break
    if not origem:
        faltam.append(l['n']); continue
    mini = 'fotos/' + l['onde'].replace('/', '_') + '.jpg'
    im = Image.open(origem).convert('RGB'); im.thumbnail((340, 340), Image.LANCZOS)
    im.save(os.path.join(SAIDA, mini), 'JPEG', quality=68, optimize=True)
    celulas.append(f'<figure class="foto"><div class="caixa"><img src="{mini}" alt=""></div><figcaption><b>{l["n"]}</b> {e(l["pt"])}</figcaption></figure>')
POR_FOLHA = 20
for i in range(0, len(celulas), POR_FOLHA):
    nums = [l['n'] for l in anexo if l['n'] not in faltam][i:i + POR_FOLHA]
    blocos.append(f'<section class="parte folha-nova grelha-folha"><p class="marcas">As fotografias do site · linhas {nums[0]} a {nums[-1]}</p><div class="grelha">' + ''.join(celulas[i:i + POR_FOLHA]) + '</div></section>')

# ----------------------------------------------------------------------------------------------- 4. o que não tem imagem
marcadas = set(m['n'] for c in G['capturas'] for m in c['marcas']) | set(l['n'] for l in anexo if l['n'] not in faltam)
sem = [l for l in D['linhas'] if l['n'] not in marcadas]


def grupo(titulo, texto, linhas):
    if not linhas:
        return ''
    return f'<div class="grupo"><h3>{e(titulo)} <span>· linhas {intervalos([l["n"] for l in linhas])}</span></h3><p>{texto}</p></div>'


def tem(l, *prefixos):
    return any(l['seccao'].startswith(p) for p in prefixos)


fim = '<section class="parte folha-nova"><h2>As linhas que não têm imagem</h2><p class="texto">Estas linhas existem no documento do inglês mas não aparecem marcadas neste guia. Leem-se e corrigem-se só pelo texto.</p>'
fim += grupo('O título e a descrição da página', 'Não se veem na página. São o texto que aparece no Google e nos outros motores de busca, por baixo do nome do site.', [l for l in sem if tem(l, 'Para os motores')])
fim += grupo('As outras frases de quem já ficou', 'Aparecem uma de cada vez, no sítio da linha 65, e trocam sozinhas de seis em seis segundos.', [l for l in sem if tem(l, '8 · ')])
fim += grupo('O painel das datas, noutras situações', 'Avisos e mensagens que só aparecem quando acontece alguma coisa: falta escolher o número de pessoas, as datas estão ocupadas, a conta falhou, o calendário não respondeu, a estadia tem previsão do tempo em vez de médias. A linha 92 aparece no lugar da 93 no site a sério (aqui o calendário é o de exemplo).', [l for l in sem if tem(l, '11 · ')])
fim += grupo('O que o site escreve sozinho', 'Textos montados pelo site com as datas e os valores de cada pedido: a conta por extenso, a mensagem que segue para o WhatsApp e para o email, os avisos das regras da estadia, as palavras do tempo.', [l for l in sem if tem(l, '12 · ')])
fim += grupo('Rótulos pequenos', 'Nomes de botões para quem usa leitor de ecrã. Não se veem.', [l for l in sem if tem(l, '13 · ')])
fim += grupo('Letra pequena', 'A ligação para o Livro de Reclamações está preparada e desligada: hoje não aparece.', [l for l in sem if tem(l, '14 · ')])
fim += grupo('O que só as máquinas leem', 'A descrição da casa, as pesquisas, os acessos e os lugares, escritos para os motores de busca e os assistentes. Não se veem na página.', [l for l in sem if tem(l, '15 · ')])
fim += grupo('O resumo para os assistentes', 'O ficheiro de texto (llms.txt) que os assistentes leem. Não se vê na página.', [l for l in sem if tem(l, '16 · ')])
outros = [l for l in sem if not tem(l, 'Para os motores', '8 · ', '11 · ', '12 · ', '13 · ', '14 · ', '15 · ', '16 · ')]
fim += grupo('Outras', 'Não ficaram marcadas nas imagens deste guia.', outros)
if faltam:
    fim += f'<div class="grupo"><h3>Fotografias sem miniatura <span>· linhas {intervalos(faltam)}</span></h3><p>O ficheiro não foi encontrado na pasta do site.</p></div>'
fim += '</section>'
blocos.append(fim)

# ----------------------------------------------------------------------------------------------- a folha de rosto e a folha inteira
linhas_indice = ''.join(f'<tr><td>{e(t)}</td><td>{intervalos(ns) or "—"}</td></tr>' for t, ns in indice)
linhas_indice += f'<tr><td>As fotografias do site, uma a uma</td><td>{anexo[0]["n"]} a {anexo[-1]["n"]}</td></tr>'
fontes = os.path.abspath(os.path.join(SITE, 'assets', 'fontes'))
rosto = f'''<section class="rosto">
<h1>O site em português, com as fotografias</h1>
<p class="sub">Guia para rever o inglês · Monte Casa Branca · versão {G["versao"]} · {e(G["data"])}</p>
<div class="como">
  <p><strong>Para que serve.</strong> Este guia mostra o site como os visitantes o veem, em português, parte a parte. Lê-se ao lado do PDF «O site em inglês, ao lado do português» e do Word onde se corrige o inglês.</p>
  <p><strong>Os números a laranja</strong> <span class="marca">15</span> são os números das linhas desses dois documentos. O texto que aqui tem um 15 ao lado é a linha 15 do PDF e do Word.</p>
  <p><strong>As fotografias</strong> estão no fim, uma a uma, com o número da linha que descreve cada uma (as linhas {anexo[0]["n"]} a {anexo[-1]["n"]}).</p>
  <p><strong>O que não tem imagem</strong> está na última folha: as linhas que só aparecem em certas situações (um aviso, um erro) e as que só os motores de busca e os assistentes leem.</p>
</div>
<h2 class="indice-titulo">Onde está cada linha</h2>
<table class="indice"><thead><tr><th>Parte do site</th><th>Linhas marcadas</th></tr></thead><tbody>{linhas_indice}</tbody></table>
<p class="nota">As imagens foram tiradas de uma cópia do site montada para o efeito: o calendário e o tempo são de exemplo; os textos e as fotografias são os do site.</p>
</section>'''

pagina = f'''<!doctype html>
<html lang="pt-PT"><head><meta charset="utf-8">
<title>Monte Casa Branca · o site em português, com as fotografias (guia)</title>
<style>
  @font-face {{ font-family: "Playfair Display"; src: url("file://{fontes}/playfair-display-latin-400-normal.woff2") format("woff2"); font-weight: 400; }}
  @font-face {{ font-family: "Source Sans 3"; src: url("file://{fontes}/source-sans-3-latin-400-normal.woff2") format("woff2"); font-weight: 400; }}
  @font-face {{ font-family: "Source Sans 3"; src: url("file://{fontes}/source-sans-3-latin-600-normal.woff2") format("woff2"); font-weight: 600; }}
  @page {{ size: A4; margin: 14mm 12mm 16mm; }}
  * {{ box-sizing: border-box; }}
  body {{ font-family: "Source Sans 3", "Liberation Sans", Arial, sans-serif; font-size: 10pt; line-height: 1.4; color: #2b211c; margin: 0; }}
  h1 {{ font-family: "Playfair Display", "Liberation Serif", Georgia, serif; font-weight: 400; font-size: 25pt; line-height: 1.15; margin: 8mm 0 2mm; }}
  h2 {{ font-family: "Playfair Display", "Liberation Serif", Georgia, serif; font-weight: 400; font-size: 14pt; margin: 0 0 1mm; color: #a8522a; }}
  h3 {{ font-size: 10.5pt; font-weight: 600; margin: 0 0 .6mm; }} h3 span {{ font-weight: 400; color: #7a6a60; }}
  .sub {{ color: #7a6a60; margin: 0 0 7mm; font-size: 11pt; }}
  .como {{ border: 1px solid #d9cfc4; background: #f7f3ec; padding: 4.5mm 5.5mm; margin: 0 0 8mm; }}
  .como p {{ margin: 0 0 2.2mm; }} .como p:last-child {{ margin: 0; }}
  .marca {{ display: inline-block; background: #c2410c; color: #fff; font: 700 8pt/1.5 Arial, sans-serif; padding: 0 1.6mm; border-radius: 1.2mm; }}
  .indice-titulo {{ margin: 0 0 2mm; }}
  table.indice {{ width: 100%; border-collapse: collapse; }}
  table.indice th {{ text-align: left; font-weight: 600; font-size: 7.6pt; letter-spacing: .08em; text-transform: uppercase; color: #7a6a60; border-bottom: 1px solid #2b211c; padding: 1mm 1.5mm; }}
  table.indice td {{ padding: 1.3mm 1.5mm; border-bottom: 1px solid #e6ddd2; vertical-align: top; }}
  table.indice td:last-child {{ width: 62mm; color: #a8522a; font-variant-numeric: tabular-nums; }}
  .nota {{ color: #7a6a60; font-size: 8.6pt; margin: 5mm 0 0; }}
  .rosto {{ break-after: page; }}
  .parte {{ break-inside: avoid; margin: 0 0 6mm; }}
  .parte.folha-nova {{ break-before: page; }}
  .parte img {{ display: block; margin: 0 auto; border: 1px solid #d9cfc4; }}
  .marcas {{ margin: 0 0 2mm; color: #5d4f47; font-size: 8.8pt; }}
  .continua .marcas {{ color: #a8522a; }}
  .texto {{ margin: 0 0 3mm; }}
  .fila {{ display: flex; gap: 6mm; justify-content: center; }}
  .fila figure {{ margin: 0; }} .fila figcaption {{ font-size: 8.4pt; margin-top: 1.5mm; max-width: 58mm; }} .fila figcaption span {{ color: #a8522a; }}
  .colunas {{ display: flex; gap: 8mm; justify-content: center; align-items: flex-start; }} .colunas img {{ margin: 0; }}
  .grelha {{ display: grid; grid-template-columns: repeat(4, 1fr); gap: 3.2mm 3.2mm; }}
  .foto {{ margin: 0; break-inside: avoid; }}
  .foto .caixa {{ height: 31mm; background: #f1ece4; display: flex; align-items: center; justify-content: center; }}
  .foto .caixa img {{ max-width: 100%; max-height: 31mm; border: 0; margin: 0; }}
  .foto figcaption {{ font-size: 7.4pt; line-height: 1.3; margin-top: 1mm; height: 13.5mm; overflow: hidden; }}
  .foto figcaption b {{ background: #c2410c; color: #fff; font: 700 7pt/1.45 Arial, sans-serif; padding: 0 1.2mm; border-radius: 1mm; margin-right: .8mm; }}
  .grupo {{ margin: 0 0 4mm; padding: 0 0 3mm; border-bottom: 1px solid #e6ddd2; }} .grupo p {{ margin: 0; color: #4a3d36; }}
</style></head><body>
{rosto}
{"".join(blocos)}
</body></html>'''
open(os.path.join(SAIDA, 'guia.html'), 'w', encoding='utf-8').write(pagina)
print(f'guia.html escrito em {SAIDA}: {len(blocos)} blocos, {len(celulas)} fotografias' + (f', {len(faltam)} sem ficheiro' if faltam else '') + f', {len(sem)} linhas sem imagem')
