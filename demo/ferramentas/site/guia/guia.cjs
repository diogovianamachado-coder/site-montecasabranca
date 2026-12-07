// O site em português, fotografado parte a parte, com o número de cada linha do documento «o inglês ao lado do português» posto
// ao lado do texto a que corresponde. Serve de guia a quem revê a tradução: a linha 15 do Word é o texto que aqui tem um 15.
// (Pedido do Diogo, 7/12/2026: «faz um pdf em português com o site com fotos para servir de guia».)
// Uso: node guia.cjs <base do site montado> <linhas.json> <pasta de saída>     (chamado por guia.sh)
// Escreve na pasta: uma imagem por parte (PNG) e guia.json, com as marcas postas (número e posição) e as linhas que ficaram sem
// marca. A montagem do PDF é do guia.py.
const { chromium } = require('playwright');
const fs = require('fs');
const [base, ficheiroLinhas, out] = process.argv.slice(2);
if (!base || !ficheiroLinhas || !out) { console.error('uso: node guia.cjs <base> <linhas.json> <pasta de saída>'); process.exit(2); }
fs.mkdirSync(out, { recursive: true });
const D = JSON.parse(fs.readFileSync(ficheiroLinhas, 'utf8'));
const LINHAS = D.linhas;
const daSeccao = (prefixo, onde) => LINHAS.filter((l) => l.seccao.startsWith(prefixo) && (!onde || onde.some((o) => l.onde.startsWith(o))));
const porNumero = (...ns) => LINHAS.filter((l) => ns.includes(l.n));

// Onde procurar cada linha quando o texto do documento não é, tal e qual, o que está escrito na página (listas juntas com « · »,
// «Sexta: …», as notas das plataformas). A chave é o rótulo «onde» da linha, que o gerador do documento não muda.
const PISTAS = {
  'As três notas': ['Booking'],
  'Menu completo': ['A casa'],
  'Barra de baixo': ['Menu'],
  'Campos do pedido': ['Nome'],
  'Regras da estadia': ['Entrada a partir das 16h'],
  'Ligação para a outra língua': ['EN', 'English'],
};
// Os textos a procurar por uma linha, do mais certo para o menos: o texto inteiro, depois os pedaços.
function candidatos(l) {
  // As frases de quem já ficou: só a frase. A plataforma e a data repetem-se noutros sítios da página e levavam a marca para lá.
  if (/^Frase \d+$/.test(l.onde)) { const m = l.pt.match(/«([^»]+)»/); return m ? [m[1].trim()] : []; }
  const c = [l.pt];
  for (const p of PISTAS[l.onde] || []) c.push(p);
  const semAspas = l.pt.replace(/[«»]/g, '');
  const pedacos = [];
  if (l.pt.includes(' · ')) for (const p of semAspas.split(' · ')) pedacos.push(p);
  if (l.pt.includes(': ')) { const i = l.pt.indexOf(': '); pedacos.push(l.pt.slice(i + 2)); pedacos.push(l.pt.slice(0, i)); }
  for (const p of pedacos) if (p.trim().length >= 4) c.push(p);       // pedaços muito curtos («N2», «EN») só entram por pista
  return Array.from(new Set(c.map((x) => x.trim()).filter((x) => x.length > 1)));
}
const itens = (linhas) => linhas.map((l) => ({ n: l.n, textos: candidatos(l) }));

// As partes da página, pela ordem em que o visitante as vê, e as linhas do documento que vivem em cada uma.
const PARTES = [
  { id: '01-capa', titulo: 'A capa', sel: '#inicio', linhas: [...daSeccao('1 · Capa'), ...porNumero(85)] },
  { id: '02-a-casa', titulo: 'A casa (o cartaz)', sel: '#a-casa', linhas: daSeccao('2 · A casa') },
  { id: '03-por-fora', titulo: 'Por fora', sel: '#por-fora', linhas: daSeccao('3 · ', ['Por fora']) },
  { id: '04-sem-pressa', titulo: 'Sem pressa', sel: '#sem-pressa', linhas: daSeccao('3 · ', ['Sem pressa']) },
  { id: '05-por-dentro', titulo: 'Por dentro', sel: '#por-dentro', linhas: daSeccao('3 · ', ['Por dentro']) },
  { id: '06-fecho', titulo: 'O fecho e a régua', sel: '#fecho', linhas: daSeccao('4 · ') },
  { id: '07-montemor', titulo: 'Montemor-o-Novo e a ecopista', sel: '#montemor', linhas: daSeccao('5 · ', ['Montemor', 'Ecopista']) },
  { id: '08-nacional2', titulo: 'A Nacional 2', sel: '#nacional2', linhas: daSeccao('5 · ', ['N2']) },
  { id: '09-onde', titulo: 'Onde estamos', sel: '#onde', linhas: daSeccao('5 · ', ['Onde estamos']) },
  { id: '10-antes-de-chegar', titulo: 'Antes de chegar (com as respostas abertas)', sel: '#antes-de-chegar', linhas: daSeccao('7 · ') },
  { id: '11-quem-ja-ficou', titulo: 'Quem já ficou', sel: '#avaliacoes', linhas: daSeccao('8 · ') },
  { id: '12-galeria', titulo: 'A galeria («Passear pelo Monte»)', sel: '#galeria', linhas: daSeccao('6 · ') },
  { id: '13-contactos', titulo: 'Contactos e rodapé', sel: '#contactos', linhas: [...daSeccao('9 · '), ...porNumero(314, 85)] },
];

// Corre dentro da página: procura cada texto dentro de «raiz», põe a marca com o número ao lado e devolve o que marcou.
// modo «pagina»: a marca fica presa à página, à esquerda do texto (para as capturas de uma secção inteira, no computador, onde há
// margem); modo «ecra»: o mesmo, presa ao ecrã (a fotografia em grande); modo «linha»: a marca entra na própria linha, antes do
// texto (para o telemóvel: o menu e o painel não têm margem onde a pôr sem tapar o texto de cima).
function marcarNaPagina({ raizSel, itens, modo, tirarAntes }) {
  if (tirarAntes) document.querySelectorAll('.guia-marca').forEach((e) => e.remove());
  const raiz = document.querySelector(raizSel); if (!raiz) return { erro: 'não existe ' + raizSel, marcas: [], semMarca: itens.map((i) => i.n) };
  const junto = (s) => (s || '').toLocaleLowerCase('pt').replace(/[\s «»“”"]/g, '');
  // todos os elementos da parte, com o texto «junto» (sem espaços, para um <span> colado a outro não estragar a comparação)
  // (entram também os bocados de texto soltos dentro de um elemento: «O Monte» num botão que leva ainda a contagem do álbum)
  const todos = [];
  const fora = /^(SCRIPT|STYLE|NOSCRIPT|TEMPLATE|SVG|PATH|OPTION)$/i;
  const w = document.createTreeWalker(raiz, NodeFilter.SHOW_ELEMENT | NodeFilter.SHOW_TEXT);
  for (let e = raiz; e; e = w.nextNode()) {
    if (e.nodeType === 3) { if (e.parentElement && !e.parentElement.closest('script,style,noscript,template,svg,option,.guia-marca')) { const t = junto(e.nodeValue); if (t) todos.push([e, t]); } continue; }
    if (fora.test(e.tagName) || e.closest('svg,.guia-marca')) continue;
    const t = junto(e.textContent); if (t) todos.push([e, t]);
  }
  const aVista = (e) => {
    for (let x = (e.nodeType === 3 ? e.parentElement : e); x && x.nodeType === 1; x = x.parentElement) {
      const cs = getComputedStyle(x);
      if (x.hidden || cs.display === 'none' || cs.visibility === 'hidden' || parseFloat(cs.opacity) < 0.3) return false;
      if (x.classList.contains('rolo-vazio') || x.getAttribute('aria-hidden') === 'true' && x.classList.contains('rolo-serie')) return false;
    }
    return true;
  };
  const caixaDoTexto = (e) => {
    const r = document.createRange(); r.selectNodeContents(e);
    for (const c of r.getClientRects()) if (c.width > 1 && c.height > 1) return c;
    if (e.nodeType === 3) return null;
    const b = e.getBoundingClientRect(); return (b.width > 1 && b.height > 1) ? b : null;
  };
  const limite = raiz.getBoundingClientRect();
  const postas = []; const marcas = []; const semMarca = []; const usados = new Set();
  for (const it of itens) {
    let feito = null;
    for (const texto of it.textos) {
      const alvo = junto(texto); if (!alvo) continue;
      let achados = todos.filter(([, t]) => t === alvo).map(([e]) => e);
      achados = achados.filter((e) => !achados.some((o) => o !== e && e.contains(o)));      // só os mais fundos
      // cada texto da página leva uma marca só: se duas linhas do documento têm o mesmo texto, a segunda fica na ocorrência seguinte
      for (const e of achados) {
        if (usados.has(e) || !aVista(e)) continue;
        const c = caixaDoTexto(e); if (!c) continue;
        feito = { c, texto, no: e }; break;
      }
      if (feito) break;
    }
    if (!feito) { semMarca.push(it.n); continue; }
    usados.add(feito.no);
    if (modo === 'linha') {
      const m = document.createElement('span'); m.className = 'guia-marca'; m.textContent = String(it.n);
      m.style.cssText = 'display:inline-block;vertical-align:middle;position:relative;top:-1px;margin:0 5px 0 0;padding:0 4px;min-width:9px;height:15px;'
        + 'background:#c2410c;color:#fff;font:700 10.5px/15px Arial,Helvetica,sans-serif;text-align:center;border-radius:4px;letter-spacing:0;'
        + 'text-transform:none;font-style:normal;text-decoration:none;white-space:nowrap;box-shadow:0 0 0 1px #fff;flex:none;';
      const no = feito.no;
      if (no.nodeType === 3) {
        // um texto solto dentro de uma caixa que arruma os filhos em fila (flex ou grelha): a marca e o texto ficam juntos num só filho
        const d = getComputedStyle(no.parentElement).display;
        if (/flex|grid/.test(d)) { const junta = document.createElement('span'); junta.className = 'guia-junta'; no.parentNode.replaceChild(junta, no); junta.appendChild(m); junta.appendChild(no); }
        else no.parentNode.insertBefore(m, no);
      } else no.insertBefore(m, no.firstChild);
      marcas.push({ n: it.n, x: Math.round(feito.c.left), y: Math.round(feito.c.top), com: feito.texto.slice(0, 60) });
      continue;
    }
    const larg = 13 + 8 * String(it.n).length, alt = 19;
    let x = feito.c.left - larg - 4, y = feito.c.top + (feito.c.height - alt) / 2;
    const pai = feito.no.nodeType === 3 ? feito.no.parentElement : feito.no;
    if (pai && pai.closest('blockquote')) x -= 24;                                                       // a frase abre com «, que é desenhada antes do texto
    if (x < Math.max(0, limite.left)) { x = Math.max(0, feito.c.left); y = feito.c.top - alt - 1; }      // sem espaço à esquerda: por cima do texto
    // duas marcas no mesmo sítio: a segunda vai para a direita da primeira
    for (let volta = 0; volta < 6; volta++) {
      const choque = postas.find((p) => Math.abs(p.y - y) < alt - 2 && x < p.x + p.larg + 1 && x + larg > p.x - 1);
      if (!choque) break; x = choque.x + choque.larg + 2;
    }
    postas.push({ x, y, larg });
    const m = document.createElement('div'); m.className = 'guia-marca'; m.textContent = String(it.n);
    const sx = modo === 'pagina' ? window.scrollX : 0, sy = modo === 'pagina' ? window.scrollY : 0;
    m.style.cssText = `position:${modo === 'pagina' ? 'absolute' : 'fixed'};left:${Math.round(x + sx)}px;top:${Math.round(y + sy)}px;width:${larg}px;height:${alt}px;`
      + 'z-index:2147483000;background:#c2410c;color:#fff;font:700 12.5px/19px Arial,Helvetica,sans-serif;text-align:center;border-radius:5px;'
      + 'box-shadow:0 0 0 1.5px #fff,0 1px 4px rgba(0,0,0,.45);pointer-events:none;letter-spacing:0;text-transform:none;';
    document.body.appendChild(m);
    marcas.push({ n: it.n, x: Math.round(x + sx), y: Math.round(y + sy), com: feito.texto.slice(0, 60) });
  }
  return { marcas, semMarca };
}

(async () => {
  const browser = await chromium.launch({ args: ['--lang=pt-PT'], env: Object.assign({}, process.env, { LANGUAGE: 'pt_PT', LC_ALL: 'pt_PT.UTF-8', LANG: 'pt_PT.UTF-8' }) });
  const guia = { versao: D.versao, data: D.data, total: D.total, capturas: [], erros: [] };
  const guardar = (c) => { guia.capturas.push(c); console.log(`  ${c.ficheiro}: ${c.marcas.length} marcas` + (c.semMarca.length ? ` · sem marca: ${c.semMarca.join(', ')}` : '')); };

  // ------------------------------------------------------------------ 1. A página, no computador (1000 px de largura)
  {
    const L = 1000;
    const ctx = await browser.newContext({ viewport: { width: L, height: 860 }, deviceScaleFactor: 2, locale: 'pt-PT', reducedMotion: 'no-preference' });
    const page = await ctx.newPage(); page.on('pageerror', (e) => guia.erros.push('computador: ' + e.message));
    await page.goto(base + '/', { waitUntil: 'networkidle' }); await page.waitForTimeout(1200);
    const altura = await page.evaluate(() => document.body.scrollHeight);
    for (let y = 0; y < altura; y += 600) { await page.evaluate((v) => window.scrollTo(0, v), y); await page.waitForTimeout(260); }   // as fotografias carregam ao passar
    await page.evaluate(() => { document.querySelectorAll('.reveal').forEach((e) => e.classList.add('is-in')); document.querySelectorAll('details').forEach((d) => { d.removeAttribute('name'); d.open = true; }); window.scrollTo(0, 0); });   // sem o «name», as respostas abrem todas (com ele, abrir uma fecha as outras)
    // Para a fotografia: o que é fixo sai (a barra de baixo, a pílula, o botão de voltar, a linha do ensaio), nada se mexe, e a
    // primeira frase de quem já ficou fica à vista (as outras rodam no mesmo sítio).
    await page.addStyleTag({ content: '.dock,.pilula,#voltar,#versao-ensaio{display:none!important}'
      + '.rolo-pista{animation-name:none!important}.hero-foto,.hero-fundo,.hero-texto,.album li{animation:none!important}'
      + '*{transition:none!important}.citacao{opacity:0!important;visibility:hidden!important}.citacao:first-child{opacity:1!important;visibility:visible!important}' });
    await page.evaluate(() => document.querySelectorAll('.rolo-pista').forEach((p) => (p.getAnimations ? p.getAnimations() : []).forEach((a) => { try { a.pause(); a.currentTime = 0; } catch (e) {} })));
    await page.waitForLoadState('networkidle'); await page.waitForTimeout(1800);
    for (const P of PARTES) {
      const r = await page.evaluate(marcarNaPagina, { raizSel: P.sel, itens: itens(P.linhas), modo: 'pagina', tirarAntes: false });
      if (r.erro) { guia.erros.push(P.id + ': ' + r.erro); continue; }
      P.resultado = r;
    }
    await page.waitForTimeout(300);
    for (const P of PARTES) {
      if (!P.resultado) continue;
      const el = await page.$(P.sel); await el.scrollIntoViewIfNeeded(); await page.waitForTimeout(700);
      const c = await el.evaluate((e) => { const b = e.getBoundingClientRect(); return { x: 0, y: Math.round(b.top + window.scrollY), width: document.documentElement.clientWidth, height: Math.round(b.height) }; });
      const inteira = c.height; if (P.alturaMax) c.height = Math.min(c.height, P.alturaMax);
      const ficheiro = P.id + '.png';
      await page.screenshot({ path: `${out}/${ficheiro}`, fullPage: true, clip: c });
      guardar({ ficheiro, parte: P.id, titulo: P.titulo, onde: 'computador', largura: c.width, altura: c.height, cortada: c.height < inteira,
        linhas: P.linhas.map((l) => l.n), marcas: P.resultado.marcas.filter((m) => m.y >= c.y - 20 && m.y <= c.y + c.height).map((m) => ({ n: m.n, x: m.x, y: m.y - c.y })),
        semMarca: P.linhas.map((l) => l.n).filter((n) => !P.resultado.marcas.some((m) => m.n === n && m.y >= c.y - 20 && m.y <= c.y + c.height)) });
    }
    // Uma fotografia aberta em grande: é aqui que se lê a descrição de cada fotografia (o anexo do documento).
    try {
      await page.evaluate(() => document.querySelectorAll('.guia-marca').forEach((e) => e.remove()));
      await page.evaluate(() => { const b = document.querySelector('#por-fora .rolo .foto-botao, #por-fora .foto-botao'); b.scrollIntoView({ block: 'center' }); }); await page.waitForTimeout(500);
      await page.evaluate(() => document.querySelector('#por-fora .rolo .foto-botao, #por-fora .foto-botao').click()); await page.waitForTimeout(1400);
      const legenda = await page.evaluate(() => (document.getElementById('galeria-legenda') || {}).textContent || '');
      const l = LINHAS.find((x) => x.seccao.startsWith('Anexo') && legenda && x.pt.replace(/\s+/g, ' ').trim() === legenda.replace(/\s+/g, ' ').trim());
      const r = l ? await page.evaluate(marcarNaPagina, { raizSel: '#galeria-ecra', itens: [{ n: l.n, textos: [l.pt] }], modo: 'ecra', tirarAntes: true }) : { marcas: [], semMarca: [] };
      await page.waitForTimeout(300);
      await page.screenshot({ path: `${out}/20-fotografia-em-grande.png` });
      guardar({ ficheiro: '20-fotografia-em-grande.png', parte: '20-fotografia-em-grande', titulo: 'Uma fotografia aberta em grande, com a descrição por baixo', onde: 'computador', largura: L, altura: 860, cortada: false,
        linhas: l ? [l.n] : [], marcas: r.marcas, semMarca: r.semMarca, legenda });
      await page.keyboard.press('Escape');
    } catch (e) { guia.erros.push('fotografia em grande: ' + e.message.split('\n')[0]); }
    await ctx.close();
  }

  // ------------------------------------------------------------------ 2. O telemóvel: a barra de baixo, o menu e o painel das datas
  {
    const ctx = await browser.newContext({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 2, locale: 'pt-PT', hasTouch: true, isMobile: true, reducedMotion: 'no-preference' });
    const page = await ctx.newPage(); page.on('pageerror', (e) => guia.erros.push('telemóvel: ' + e.message));
    await page.goto(base + '/', { waitUntil: 'networkidle' }); await page.waitForTimeout(1200);
    await page.addStyleTag({ content: '#versao-ensaio{display:none!important}.rolo-pista{animation-name:none!important}.hero-foto,.hero-fundo,.hero-texto{animation:none!important}' });
    const captura = async (ficheiro, titulo, raizSel, linhas, extra = {}, antesDaFoto = null) => {
      const r = await page.evaluate(marcarNaPagina, { raizSel, itens: itens(linhas), modo: 'linha', tirarAntes: true });
      await page.waitForTimeout(350);
      if (antesDaFoto) await antesDaFoto();          // as marcas ocupam lugar na linha: o painel volta a medir-se com elas
      const vp = page.viewportSize();
      await page.screenshot({ path: `${out}/${ficheiro}` });
      guardar(Object.assign({ ficheiro, parte: ficheiro.replace(/\.png$/, ''), titulo, onde: 'telemóvel', largura: vp.width, altura: vp.height, cortada: false, linhas: linhas.map((l) => l.n), marcas: r.marcas, semMarca: r.semMarca }, extra));
    };
    // a barra de baixo (aparece depois de se sair da capa)
    await page.evaluate(() => { document.querySelectorAll('.reveal').forEach((e) => e.classList.add('is-in')); window.scrollTo(0, Math.round(window.innerHeight * 1.15)); }); await page.waitForTimeout(1400);
    await captura('30-barra-de-baixo.png', 'A barra de baixo (no telemóvel)', '#dock', porNumero(83));
    // o menu completo
    try {
      await page.click('#abrir-menu', { timeout: 4000 }); await page.waitForTimeout(900);
      await captura('31-menu.png', 'O menu completo', '#menu', porNumero(82, 85));
      // «Voltar onde estava»: aparece depois de um salto grande por uma ligação do menu
      const saltou = await page.evaluate(() => { const a = Array.from(document.querySelectorAll('#menu a')).find((x) => /antes-de-chegar/.test(x.getAttribute('href') || '')); if (!a) return false; a.click(); return true; });
      await page.waitForTimeout(1600);
      if (saltou && await page.evaluate(() => { const v = document.getElementById('voltar'); return !!v && !v.hidden; })) await captura('32-voltar.png', 'O botão «Voltar onde estava» (depois de um salto pelo menu)', 'body', porNumero(84));
      else await page.keyboard.press('Escape');
    } catch (e) { guia.erros.push('menu: ' + e.message.split('\n')[0]); }
    // o painel das datas: primeiro como abre, depois com datas escolhidas e a conta feita. O ecrã fica muito alto para caber tudo
    // numa imagem só (no telemóvel a sério rola-se dentro do painel).
    try {
      const painel = [...daSeccao('11 · '), ...daSeccao('12 · '), ...porNumero(315)];
      await page.evaluate(() => { document.querySelectorAll('.guia-marca').forEach((e) => e.remove()); const v = document.getElementById('voltar'); if (v) v.hidden = true; });
      await page.evaluate(() => document.getElementById('abrir-disponibilidade').click()); await page.waitForTimeout(1800);
      await page.setViewportSize({ width: 390, height: 1500 }); await page.waitForTimeout(500);
      // o ecrã estica até o painel deixar de precisar de rolar por dentro (mede-se o que falta e volta-se a medir)
      const ajustar = async () => {
        for (let volta = 0; volta < 5; volta++) {
          const m = await page.evaluate(() => { const c = document.getElementById('painel-corpo'), p = document.querySelector('#disponibilidade .painel').getBoundingClientRect(); c.scrollTop = 0; return { falta: Math.ceil(c.scrollHeight - c.clientHeight), topo: Math.round(p.top), fundo: Math.round(p.bottom), ecra: window.innerHeight }; });
          if (m.falta <= 0 && m.fundo <= m.ecra) break;
          await page.setViewportSize({ width: 390, height: Math.min(5200, m.ecra + Math.max(m.falta, m.fundo - m.ecra, 0) + 140) }); await page.waitForTimeout(600);
        }
      };
      await ajustar(); await ajustar();
      await captura('33-painel-como-abre.png', 'O painel das datas, como abre', '#disponibilidade', painel, {}, async () => { await ajustar(); await ajustar(); });
      // escolher duas noites livres (sexta a domingo), uma semana de cada vez até a conta aparecer
      let conta = false;
      for (let semanas = 7; semanas <= 16 && !conta; semanas++) {
        await page.evaluate((s) => {
          const en = document.getElementById('entrada'), sa = document.getElementById('saida'), px = document.getElementById('pax');
          const d = new Date(); d.setDate(d.getDate() + 7 * s); while (d.getDay() !== 5) d.setDate(d.getDate() + 1);
          const iso = (x) => x.getFullYear() + '-' + String(x.getMonth() + 1).padStart(2, '0') + '-' + String(x.getDate()).padStart(2, '0');
          const f = new Date(d); f.setDate(f.getDate() + 2);
          if (px) { px.value = '6'; px.dispatchEvent(new Event('change', { bubbles: true })); }
          en.value = iso(d); en.dispatchEvent(new Event('change', { bubbles: true })); sa.value = iso(f); sa.dispatchEvent(new Event('change', { bubbles: true }));
          const fm = document.getElementById('form-simular'); if (fm) fm.dispatchEvent(new Event('submit', { bubbles: true, cancelable: true }));
        }, semanas);
        await page.waitForTimeout(2600);
        conta = await page.evaluate(() => { const f = document.getElementById('form-pedido'); return !!f && !f.hidden; });
      }
      if (conta) {
        await page.evaluate(() => { const d = document.getElementById('pedido-mais'); if (d) d.open = false; });      // como no telemóvel: o opcional recolhido
        await ajustar(); await ajustar();
        await captura('34-painel-com-datas.png', 'O painel das datas, com os dias escolhidos e a conta feita', '#disponibilidade', painel, {}, async () => { await ajustar(); await ajustar(); });
      } else guia.erros.push('painel: não consegui chegar à conta');
    } catch (e) { guia.erros.push('painel: ' + e.message.split('\n')[0]); }
    await ctx.close();
  }
  await browser.close();
  fs.writeFileSync(`${out}/guia.json`, JSON.stringify(guia, null, 1) + '\n');
  console.log(`${guia.capturas.length} capturas em ${out}` + (guia.erros.length ? ' · erros: ' + JSON.stringify(guia.erros) : ''));
})().catch((e) => { console.error(e); process.exit(1); });
