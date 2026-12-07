// O site em inglês ao lado do português, em Word, para se escrever por cima do inglês (pedido do Diogo, 6/12/2026:
// «Emite o teu pdf do inglês com um word para trabalho direto nessas mensagens»).
// Uso: php demo/ferramentas/site/ingles_lado_a_lado.php --json > linhas.json
//      node demo/ferramentas/site/ingles_word.cjs linhas.json docs/conteudos/AAAA-MM-DD_ingles_ao_lado_do_portugues.docx
// As linhas e os números vêm do mesmo gerador do PDF: «linha 23» é a mesma nos dois. O Word devolvido lê-se com
// demo/ferramentas/site/ingles_do_word.py, que diz o que mudou, linha a linha.
// Precisa do pacote «docx» (npm). A4 deitado, cinco colunas: n.º · onde · português · inglês (para escrever por cima) · notas.
const fs = require('fs');
const {
  Document, Packer, Paragraph, TextRun, Table, TableRow, TableCell, WidthType, HeadingLevel, AlignmentType, BorderStyle,
  ShadingType, PageOrientation, Footer, PageNumber, LevelFormat, TableLayoutType, VerticalAlign,
} = require('docx');

const [entrada, saida] = process.argv.slice(2);
if (!entrada || !saida) { console.error('uso: node ingles_word.cjs <linhas.json> <saída.docx>'); process.exit(2); }
const D = JSON.parse(fs.readFileSync(entrada, 'utf8'));

// Medidas em DXA (1440 = 1 polegada). A4 deitado com margens de 0,75": 16838 − 2 × 1080 = 14678 de largura útil.
const MARGEM = 1080, LARGURA = 16838 - 2 * MARGEM;
const COL = [560, 2000, 4759, 4759, 2600];           // n.º · onde · português · inglês · notas (somam 14678)
if (COL.reduce((a, b) => a + b, 0) !== LARGURA) throw new Error('as colunas não somam a largura da página');
const LETRA = 'Arial', TINTA = '2B211C', CINZA = '7A6A60', TERRA = 'A8522A', LINHA = 'D9CFC4', FUNDO = 'F3EEE6', FUNDO_EN = 'FBF6EC';

// As expressões por que se procura em inglês ficam a negrito (como no PDF): a mesma regra do gerador, sem partir palavras.
const escapar = (s) => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
function pedacos(texto) {
  const marca = new Array(texto.length).fill(false);
  for (const p of D.procura || []) {
    const re = new RegExp('(?<![\\p{L}])' + escapar(p) + '(?![\\p{L}])', 'giu');
    let m; while ((m = re.exec(texto)) !== null) { for (let i = m.index; i < m.index + m[0].length; i++) marca[i] = true; if (m[0].length === 0) re.lastIndex++; }
  }
  const saem = []; let i = 0;
  while (i < texto.length) { let j = i; while (j < texto.length && marca[j] === marca[i]) j++; saem.push({ texto: texto.slice(i, j), negrito: marca[i] }); i = j; }
  return saem;
}

const borda = { style: BorderStyle.SINGLE, size: 4, color: LINHA };
const bordas = { top: borda, bottom: borda, left: borda, right: borda };
const margens = { top: 70, bottom: 70, left: 110, right: 110 };
function celula(largura, filhos, extra = {}) {
  return new TableCell({ width: { size: largura, type: WidthType.DXA }, borders: bordas, margins: margens, verticalAlign: VerticalAlign.TOP, children: filhos, ...extra });
}
const par = (runs, extra = {}) => new Paragraph({ spacing: { before: 0, after: 0, line: 264 }, children: runs, ...extra });

function cabecalho() {
  const rotulos = ['N.º', 'Onde', 'Português', 'English · escreve aqui por cima', 'Notas'];
  return new TableRow({ tableHeader: true, cantSplit: true, children: rotulos.map((r, i) => celula(COL[i],
    [par([new TextRun({ text: r, bold: true, size: 17, color: CINZA, font: LETRA, language: { value: 'pt-PT' } })])],
    { shading: { type: ShadingType.CLEAR, fill: i === 3 ? 'F3E6DA' : FUNDO, color: 'auto' } })) });
}
function linha(l) {
  const en = pedacos(l.en).map((x) => new TextRun({ text: x.texto, bold: x.negrito, size: 20, color: TINTA, font: LETRA, language: { value: 'en-GB' } }));
  return new TableRow({ cantSplit: true, children: [
    celula(COL[0], [par([new TextRun({ text: String(l.n), size: 18, color: TERRA, font: LETRA })])]),
    celula(COL[1], [par([new TextRun({ text: l.onde, size: 17, color: CINZA, font: LETRA, language: { value: 'pt-PT' } })])]),
    celula(COL[2], [par([new TextRun({ text: l.pt, size: 20, color: TINTA, font: LETRA, language: { value: 'pt-PT' } })])]),
    celula(COL[3], [par(en.length ? en : [new TextRun({ text: '', size: 20, font: LETRA, language: { value: 'en-GB' } })])], { shading: { type: ShadingType.CLEAR, fill: FUNDO_EN, color: 'auto' } }),
    celula(COL[4], [par([new TextRun({ text: '', size: 18, color: TINTA, font: LETRA, language: { value: 'pt-PT' } })])]),
  ] });
}

// As secções, pela ordem em que aparecem
const seccoes = [];
for (const l of D.linhas) {
  let s = seccoes[seccoes.length - 1];
  if (!s || s.titulo !== l.seccao) { s = { titulo: l.seccao, nota: l.nota || '', linhas: [] }; seccoes.push(s); }
  s.linhas.push(l);
}

const corpo = [];
corpo.push(new Paragraph({ heading: HeadingLevel.TITLE, children: [new TextRun({ text: 'O site em inglês, ao lado do português' })] }));
corpo.push(new Paragraph({ spacing: { before: 0, after: 200 }, children: [new TextRun({ text: `Monte Casa Branca · versão ${D.versao} · ${D.data} · ${D.total} linhas · documento de trabalho`, size: 21, color: CINZA, font: LETRA })] }));
corpo.push(new Paragraph({ heading: HeadingLevel.HEADING_2, children: [new TextRun({ text: 'Como trabalhar neste documento' })] }));
const passos = [
  ['Escreve por cima do texto da coluna «English».', ' É para isso que este documento serve.'],
  ['Não mexas nos números da primeira coluna.', ' É por eles que eu sei onde pôr cada texto no site; são os mesmos do PDF.'],
  ['Para deixar um recado em vez do texto final', ' («mais curto», «tirar», «não gosto desta palavra»), usa a coluna «Notas».'],
  ['A negrito, no inglês,', ' estão as expressões por que se procura em inglês, no Google e nos assistentes. Convém ficarem, mas mandas tu.'],
  ['Se mexeres no português,', ' também o aplico: os dois textos mudam juntos.'],
  ['Quando acabares, devolve-me o ficheiro.', ' Eu vejo o que mudou, linha a linha, e mostro-te antes de publicar.'],
];
for (const [a, b] of passos) corpo.push(new Paragraph({ numbering: { reference: 'passos', level: 0 }, spacing: { before: 0, after: 80 }, children: [
  new TextRun({ text: a, bold: true, size: 22, font: LETRA, color: TINTA }), new TextRun({ text: b, size: 22, font: LETRA, color: TINTA })] }));
corpo.push(new Paragraph({ spacing: { before: 120, after: 0 }, children: [new TextRun({ text: `As linhas das descrições das fotografias (o anexo, no fim) não se veem na página: são lidas pelos motores de busca, pelos assistentes e pelos leitores de ecrã.`, size: 20, color: CINZA, font: LETRA })] }));
// O que entrou no site depois do primeiro documento (o gerador diz de que número a que número): os números antigos não mudam.
if (D.novas) corpo.push(new Paragraph({ spacing: { before: 120, after: 0 }, children: [new TextRun({ text: `As linhas ${D.novas.de} a ${D.novas.ate} (secções 14, 15 e 16) entraram no site depois do primeiro documento, de 6/12/2026. Os números das outras linhas são os mesmos de então.`, size: 20, color: CINZA, font: LETRA })] }));

for (const s of seccoes) {
  corpo.push(new Paragraph({ heading: HeadingLevel.HEADING_1, children: [new TextRun({ text: s.titulo })] }));
  if (s.nota) corpo.push(new Paragraph({ spacing: { before: 0, after: 120 }, keepNext: true, children: [new TextRun({ text: s.nota, italics: true, size: 19, color: CINZA, font: LETRA })] }));
  corpo.push(new Table({ width: { size: LARGURA, type: WidthType.DXA }, columnWidths: COL, layout: TableLayoutType.FIXED, rows: [cabecalho(), ...s.linhas.map(linha)] }));
}

const doc = new Document({
  creator: 'Monte Casa Branca', title: 'O site em inglês, ao lado do português', description: `Versão ${D.versao} · ${D.data} · ${D.total} linhas`,
  styles: {
    default: {
      document: { run: { font: LETRA, size: 22, color: TINTA, language: { value: 'pt-PT' } } },
      title: { run: { font: LETRA, size: 40, bold: true, color: TINTA }, paragraph: { spacing: { before: 0, after: 80 }, keepNext: true } },
      heading1: { run: { font: LETRA, size: 28, bold: true, color: TERRA }, paragraph: { spacing: { before: 360, after: 120 }, keepNext: true } },
      heading2: { run: { font: LETRA, size: 24, bold: true, color: TINTA }, paragraph: { spacing: { before: 200, after: 100 }, keepNext: true } },
    },
    // O rodapé tem estilo próprio: o número da página é um campo, e os campos tiram o tamanho do estilo do parágrafo.
    paragraphStyles: [{ id: 'Rodape', name: 'Rodapé da folha', basedOn: 'Normal', run: { font: LETRA, size: 16, color: CINZA }, paragraph: { spacing: { before: 0, after: 0 } } }],
  },
  numbering: { config: [{ reference: 'passos', levels: [{ level: 0, format: LevelFormat.DECIMAL, text: '%1.', alignment: AlignmentType.LEFT,
    style: { paragraph: { indent: { left: 460, hanging: 360 } }, run: { font: LETRA, size: 22, color: TERRA, bold: true } } }] }] },
  sections: [{
    properties: { page: { size: { width: 11906, height: 16838, orientation: PageOrientation.LANDSCAPE }, margin: { top: MARGEM, bottom: MARGEM, left: MARGEM, right: MARGEM } } },
    footers: { default: new Footer({ children: [new Paragraph({ style: 'Rodape', alignment: AlignmentType.CENTER, children: [
      new TextRun({ text: 'Monte Casa Branca · o site em inglês ao lado do português · página ' }),
      new TextRun({ children: [PageNumber.CURRENT] }),
      new TextRun({ text: ' de ' }),
      new TextRun({ children: [PageNumber.TOTAL_PAGES] })] })] }) },
    children: corpo,
  }],
});

Packer.toBuffer(doc).then((b) => { fs.writeFileSync(saida, b); console.log(`Word escrito em ${saida} (${D.total} linhas, ${seccoes.length} secções)`); })
  .catch((e) => { console.error(e); process.exit(1); });
