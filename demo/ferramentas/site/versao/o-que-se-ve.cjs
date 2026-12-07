// O que se vê numa página do site, posto por escrito, para provar que uma versão NÃO mudou nada à vista face a outra.
//
// Nasceu com a versão 14 (7/12/2026). Diogo: «Queres alterar o site? Depois de meses atrás da versão final? Não vai acontecer. Deixa
// em off ou escondido os termos que precisam ser inseridos para serem encontrados pelo llm.» A versão 14 só mexe no que as máquinas
// leem (a cabeça do HTML e o llms.txt); este guião é a prova de que o corpo da página ficou igual, palavra a palavra.
//
// Uso:  node demo/ferramentas/site/versao/o-que-se-ve.cjs <endereço da página> <ficheiro de saída .json>
// Escreve, do <body> (a cabeça fica de fora): todos os textos (cada pedaço de texto da página, por ordem alfabética, porque as
// fotografias de algumas faixas mudam de ordem em cada visita), as descrições e os rótulos (alt, aria-label, title, placeholder),
// as fotografias e as ligações, os textos que o site.js usa (o bloco «textos») e o que se lê no ecrã a 390 e a 1280 de largura.
// Dois ficheiros destes comparam-se com comparar-o-que-se-ve.py.
const { chromium } = require('playwright');
const fs = require('fs');

(async () => {
  const [endereco, saida] = process.argv.slice(2);
  if (!endereco || !saida) { console.error('uso: node o-que-se-ve.cjs <endereço> <saída.json>'); process.exit(2); }
  const browser = await chromium.launch();
  const r = { endereco, larguras: {} };
  for (const largura of [390, 1280]) {
    const page = await browser.newPage({ viewport: { width: largura, height: largura === 390 ? 844 : 800 } });
    await page.goto(endereco, { waitUntil: 'load' });
    await page.waitForTimeout(800);
    r.larguras[largura] = await page.evaluate(() => {
      const limpo = (t) => t.replace(/\s+/g, ' ').trim();
      // 1 · os textos do corpo, pedaço a pedaço (sem scripts nem estilos)
      const textos = [];
      const anda = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, {
        acceptNode: (n) => (n.parentElement && ['SCRIPT', 'STYLE', 'NOSCRIPT'].includes(n.parentElement.tagName) ? NodeFilter.FILTER_REJECT : NodeFilter.FILTER_ACCEPT),
      });
      for (let n = anda.nextNode(); n; n = anda.nextNode()) { const t = limpo(n.nodeValue); if (t) textos.push(t); }
      // 2 · o que não é texto mas se lê ou se ouve: descrições das fotografias, rótulos, dicas, exemplos dos campos
      const rotulos = [];
      for (const el of document.body.querySelectorAll('*')) {
        for (const a of ['alt', 'aria-label', 'title', 'placeholder']) { const v = el.getAttribute(a); if (v) rotulos.push(a + ': ' + limpo(v)); }
      }
      // 3 · as fotografias e as ligações
      const fotos = [];
      for (const el of document.body.querySelectorAll('img, source')) {
        for (const a of ['src', 'srcset', 'data-src', 'data-srcset']) { const v = el.getAttribute(a); if (v) fotos.push(v.replace(/\?v=\d+/g, '')); }
      }
      const ligacoes = Array.from(document.body.querySelectorAll('a[href]')).map((a) => a.getAttribute('href'));
      // 4 · os textos que o site.js escreve (datas, conta, pedido, tempo) e as listas das fotografias em grande
      const doJs = (document.getElementById('textos') || {}).textContent || '';
      const galerias = Array.from(document.body.querySelectorAll('[data-galeria]')).map((e) => e.getAttribute('data-galeria'));
      // 5 · o que se lê no ecrã, tal como o browser o dá (com o que está escondido de fora)
      const noEcra = limpo(document.body.innerText).split(/(?<=[.!?»”])\s+/);
      return { textos: textos.sort(), rotulos: rotulos.sort(), fotos: fotos.sort(), ligacoes: ligacoes.sort(), doJs: limpo(doJs), galerias: galerias.sort(), noEcra: noEcra.sort(),
        elementos: document.body.querySelectorAll('*').length };
    });
    await page.close();
  }
  await browser.close();
  fs.writeFileSync(saida, JSON.stringify(r, null, 1));
  const a = r.larguras[390];
  console.log(`${endereco}: ${a.textos.length} textos, ${a.rotulos.length} rótulos e descrições, ${a.fotos.length} fotografias, ${a.ligacoes.length} ligações, ${a.elementos} elementos → ${saida}`);
})().catch((e) => { console.error(e); process.exit(1); });
