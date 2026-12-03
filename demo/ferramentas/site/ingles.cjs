// A página em inglês (/en/, versão 10, 3/12/2026), em qualquer motor: Chromium, WebKit (o motor do Safari) ou Firefox.
// Diogo, 3/12/2026: «Cria a versão em inglês para análise. Atenção a traduções de Monte Casa Branca etc. Manter o espírito próximo e
// fluido do website na tradução em inglês. Se for necessário, introduzir expressões próprias inglesas para ser capturado em LLM onde
// a busca é em inglês.» A página inglesa é a mesma página (o mesmo index.php, as mesmas fotografias) com as palavras de
// site/conteudo.en.php; este guião confere o que podia correr mal por ela viver numa pasta (/en/) e noutra língua:
//   1. abre sem erros de JavaScript e sem ficheiros em falta (as fotografias, a folha de estilos e as portas vêm de «../»);
//   2. diz que é inglesa (lang="en"), aponta para a portuguesa e a portuguesa para ela (hreflang, canónico), sem «noindex» a mais;
//   3. não rola na horizontal em nenhuma largura (o inglês tem palavras e botões de outro tamanho);
//   4. não ficou português à vista, nem nas descrições das fotografias, nem nos nomes para os leitores de ecrã (tirando os nomes
//      próprios, a morada legal e a linha «Ensaio · versão N», que é só nossa);
//   5. os nomes não foram traduzidos («Monte Casa Branca», «Montemor-o-Novo») e as expressões por que se procura em inglês estão lá;
//   6. o painel das datas fala inglês: meses, a conta («€1,170», «3 nights»), o tempo, o pedido sem pessoas e o pedido enviado; os
//      textos do WhatsApp e do email também;
//   7. os dados para os motores de busca e os assistentes (JSON-LD) estão em inglês;
//   8. as ligações de língua levam de uma à outra (PT ⇄ EN), na capa, no menu e no rodapé;
//   9. sem ligações para as plataformas, como na portuguesa.
// Uso: node ingles.cjs <base> <pasta-saída> [motor: chromium|webkit|firefox]      Sai com 1 se houver falhas.
// (Corre contra o servidor sem app: é o site a fazer a conta e a responder ao pedido, e as mensagens são as dele, em inglês.)
const pw = require('playwright');
const fs = require('fs');
const [base, out, motor = 'chromium'] = process.argv.slice(2);
if (!base || !out || !pw[motor]) { console.error('uso: node ingles.cjs <base> <pasta-saída> [chromium|webkit|firefox]'); process.exit(2); }
fs.mkdirSync(out, { recursive: true });

// Palavras portuguesas que não têm como aparecer num texto inglês (os nomes próprios da página não usam nenhuma delas).
const PORTUGUES = ['não', 'são', 'vossa', 'vosso', 'vossas', 'vossos', 'você', 'noite', 'noites', 'fotografia', 'fotografias', 'disponibilidade', 'pessoas', 'chegada', 'partida', 'limpeza', 'estadia', 'quartos', 'piscina', 'perguntas', 'avaliações', 'contactos', 'voltar', 'também', 'connosco', 'hóspedes', 'bem-vindos', 'podem', 'estão', 'têm', 'até', 'depois', 'antes', 'onde', 'casa inteira', 'falamos', 'pedido', 'pedir', 'enviar', 'fechar', 'abrir', 'janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro', 'segunda', 'sábado', 'domingo', 'tradução', 'opcional', 'telefone', 'mensagem', 'previsão', 'médias', 'sol', 'nublado', 'chuva', 'ocupado', 'livre'];
// As expressões por que se procura em inglês e os nomes que têm de ficar como são.
const TEM_DE_TER = ['Monte Casa Branca', 'Montemor-o-Novo', 'Alentejo', 'Évora', 'Lisbon', 'A whole house', 'private pool', 'Sleeps 8', '4 bedrooms', 'pet-friendly', 'self check-in', 'book direct', '1 hour from Lisbon', 'Outside', 'No rush', 'Inside', 'Walk around the Monte', 'Check availability', 'Registration no.'];
const NAO_PODE_TER = ['White House', 'Casa Branca Hill', 'Mount Casa Branca', 'New Montemor', 'Lisboa'];

(async () => {
  const browser = await pw[motor].launch(); const res = [], falhas = [];
  const telemovel = { ...pw.devices['iPhone 14'] }; if (motor === 'firefox') delete telemovel.isMobile;
  for (const [nome, opcoes] of [['telemovel', telemovel], ['computador', { viewport: { width: 1280, height: 800 } }]]) {
    const ctx = await browser.newContext({ ...opcoes, locale: 'en-GB' });
    const page = await ctx.newPage(); const erros = [], emFalta = [], portas = [];
    page.on('pageerror', (e) => erros.push('pageerror: ' + e.message));
    page.on('console', (m) => { if (m.type() === 'error') erros.push('consola: ' + m.text()); });
    page.on('response', (r) => { const u = r.url(); if (!u.startsWith(base)) return; if (r.status() >= 400) emFalta.push(r.status() + ' ' + u.replace(base, '')); if (u.includes('/api/')) portas.push(u.replace(base, '').slice(0, 90)); });
    const resposta = await page.goto(base + '/en/', { waitUntil: 'load' }); await page.waitForTimeout(1200);
    const q = `${motor} · inglês · ${nome}`;
    const r = { motor, nome, estado: resposta ? resposta.status() : 0 };

    // 2 · a cabeça da página
    r.cabeca = await page.evaluate(() => {
      const liga = (h) => { const l = document.querySelector('link[rel="alternate"][hreflang="' + h + '"]'); return l ? l.getAttribute('href') : null; };
      const ld = Array.from(document.querySelectorAll('script[type="application/ld+json"]')).map((s) => { try { return JSON.parse(s.textContent); } catch (e) { return { erro: e.message }; } });
      const casa = ld.find((x) => [].concat(x['@type'] || []).includes('VacationRental')) || {}, faq = ld.find((x) => x['@type'] === 'FAQPage') || {};
      return { lang: document.documentElement.lang, titulo: document.title, descricao: (document.querySelector('meta[name="description"]') || {}).content || '', canonico: (document.querySelector('link[rel="canonical"]') || {}).href || '',
        pt: liga('pt-PT'), en: liga('en'), omissao: liga('x-default'), og: (document.querySelector('meta[property="og:locale"]') || {}).content || '',
        casa: { lingua: casa.inLanguage || '', url: casa.url || '', descricao: casa.description || '', nome: casa.name || '' }, faq: { lingua: faq.inLanguage || '', perguntas: (faq.mainEntity || []).map((p) => p.name) } };
    });

    // 1 e 3 · percorrer a página (para as fotografias que só se pedem ao chegar) e medir a largura
    r.pagina = await page.evaluate(async () => {
      const esperar = (ms) => new Promise((ok) => setTimeout(ok, ms)); const passo = Math.floor(innerHeight * 0.7);
      for (let y = 0; y <= document.documentElement.scrollHeight; y += passo) { window.scrollTo(0, y); await esperar(140); }
      await esperar(900);
      const partidas = Array.from(document.querySelectorAll('img')).filter((i) => i.complete && i.naturalWidth === 0 && (i.currentSrc || i.src)).map((i) => (i.currentSrc || i.src).split('/').slice(-2).join('/'));
      window.scrollTo(0, 0);
      return { larguraPagina: document.documentElement.scrollWidth, larguraEcra: innerWidth, fotografias: document.querySelectorAll('img').length, partidas: Array.from(new Set(partidas)).slice(0, 6) };
    });

    // 4, 5 e 9 · as palavras: o texto todo da página (também o das camadas fechadas), as descrições e os nomes para leitores de ecrã
    r.palavras = await page.evaluate(([portugues, ter, naoTer]) => {
      const fora = '#versao-ensaio, script, style, noscript, .legal:not(.rodape-lingua)';     // a linha do ensaio e a morada legal ficam como são
      const textos = []; const w = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
      let n; while ((n = w.nextNode())) { const el = n.parentElement; if (!el || el.closest(fora) || !/\S/.test(n.nodeValue)) continue; if (el.closest('[lang]:not(html)')) continue; textos.push(n.nodeValue.trim()); }
      const atributos = []; document.querySelectorAll('[alt], [aria-label], [title], [placeholder]').forEach((el) => { if (el.closest(fora) || el.closest('[lang]:not(html)')) return; ['alt', 'aria-label', 'title', 'placeholder'].forEach((a) => { const v = el.getAttribute(a); if (v && /\S/.test(v)) atributos.push(v.trim()); }); });
      const tudo = textos.concat(atributos), junto = tudo.join('\n');
      const achar = (palavra) => { const re = new RegExp('(^|[^\\p{L}-])' + palavra.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '($|[^\\p{L}-])', 'iu'); const onde = tudo.find((t) => re.test(t)); return onde ? palavra + ' («' + onde.slice(0, 60) + '»)' : null; };
      const semDescricao = Array.from(document.querySelectorAll('.rolo-serie:not([aria-hidden]) img, .album img, .banda img, .n2-foto img, #hero-foto')).filter((i) => !(i.getAttribute('alt') || '').trim()).map((i) => (i.getAttribute('src') || '').split('/').slice(-2).join('/'));
      return { textos: textos.length, atributos: atributos.length, portugues: portugues.map(achar).filter(Boolean).slice(0, 12), falta: ter.filter((t) => !junto.toLowerCase().includes(t.toLowerCase())), traduzido: naoTer.filter((t) => junto.includes(t)),
        semDescricao: Array.from(new Set(semDescricao)).slice(0, 8),
        plataformas: Array.from(document.querySelectorAll('a[href]')).map((a) => a.getAttribute('href')).filter((h) => /^https?:\/\/[^/]*(airbnb|booking|vrbo)\./i.test(h)),
        h1: (document.querySelector('h1') || {}).innerText || '', cartaz: Array.from(document.querySelectorAll('#a-casa .cartaz-linhas .degrau')).map((e) => e.textContent.trim()), barra: (document.getElementById('abrir-disponibilidade') || {}).textContent || '',
        rodape: Array.from(document.querySelectorAll('#contactos .rodape-linha')).map((e) => e.textContent.trim()), noindex: !!document.querySelector('meta[name="robots"][content*="noindex"]'),
        aspas: (() => { const b = document.querySelector('.citacao blockquote'); return b ? [getComputedStyle(b, '::before').content, getComputedStyle(b, '::after').content].map((c) => c.replace(/^"|"$/g, '')) : null; })() };
    }, [PORTUGUES, TEM_DE_TER, NAO_PODE_TER]);
    await page.screenshot({ path: `${out}/en-${motor}-${nome}-capa.jpg`, type: 'jpeg', quality: 75 }).catch(() => {});

    // 6 · o painel das datas, em inglês
    await page.evaluate(() => window.scrollTo(0, Math.round(innerHeight * 1.6))); await page.waitForTimeout(900);
    await page.locator('#abrir-disponibilidade').click(); await page.waitForTimeout(1500);
    r.painel = await page.evaluate(() => ({ aberto: !document.getElementById('disponibilidade').hidden, meses: Array.from(document.querySelectorAll('#meses h3, #meses .mes-nome, #meses caption')).map((e) => e.textContent.trim()).slice(0, 3), dias: Array.from(document.querySelectorAll('#meses .dias-semana span, #meses th')).slice(0, 7).map((e) => e.textContent.trim()).join(''), nota: (document.getElementById('cal-nota') || {}).textContent || '', mesesTexto: (document.getElementById('meses') || {}).innerText || '' }));
    await page.evaluate(() => { const e = document.getElementById('entrada'), s = document.getElementById('saida'); e.value = '2027-05-14'; e.dispatchEvent(new Event('change', { bubbles: true })); s.value = '2027-05-17'; s.dispatchEvent(new Event('change', { bubbles: true })); });
    await page.waitForTimeout(1800);
    r.conta = await page.evaluate(() => ({ conta: (document.getElementById('conta') || {}).innerText.replace(/\s*\n\s*/g, ' | '), avisos: (document.getElementById('avisos') || {}).innerText.replace(/\s*\n\s*/g, ' | '), tempo: (document.getElementById('tempo-nota') || {}).textContent || '', dias: Array.from(document.querySelectorAll('#tempo-dias li')).slice(0, 2).map((li) => li.innerText.replace(/\s*\n\s*/g, ' ')), whatsapp: decodeURIComponent(((document.getElementById('pedido-whatsapp') || {}).getAttribute('href') || '').split('text=')[1] || ''), email: decodeURIComponent((document.getElementById('pedido-email') || {}).getAttribute('href') || '') }));
    await page.evaluate(() => document.getElementById('conta').scrollIntoView({ block: 'start' })); await page.waitForTimeout(300);
    await page.screenshot({ path: `${out}/en-${motor}-${nome}-conta.jpg`, type: 'jpeg', quality: 75 }).catch(() => {});
    r.pedido = { semPessoas: '', enviado: '' };
    if (!(await page.locator('#form-pedido').isHidden())) {
      await page.fill('#form-pedido input[name=nome]', 'Anna Martin'); await page.fill('#form-pedido input[name=email]', 'anna@example.com');
      await page.waitForTimeout(5200);                    // (o site não aceita um pedido preenchido em menos de 5 s: é a armadilha dos robôs)
      await page.evaluate(() => document.getElementById('enviar-pedido').scrollIntoView({ block: 'center' })); await page.locator('#enviar-pedido').click(); await page.waitForTimeout(600);
      r.pedido.semPessoas = await page.locator('#pedido-estado').innerText();
      await page.selectOption('#pax', '6'); await page.waitForTimeout(1500);
      r.conta.whatsappComPessoas = await page.evaluate(() => decodeURIComponent(((document.getElementById('pedido-whatsapp') || {}).getAttribute('href') || '').split('text=')[1] || ''));
      await page.locator('#enviar-pedido').click(); await page.waitForTimeout(1800);
      r.pedido.enviado = await page.locator('#pedido-estado').innerText();
      await page.screenshot({ path: `${out}/en-${motor}-${nome}-pedido.jpg`, type: 'jpeg', quality: 75 }).catch(() => {});
    }
    await page.keyboard.press('Escape').catch(() => {}); await page.waitForTimeout(400);
    r.portas = Array.from(new Set(portas));

    // 8 · as ligações de língua: da inglesa para a portuguesa e de volta
    r.linguas = await page.evaluate(() => Array.from(document.querySelectorAll('a.lingua')).map((a) => ({ texto: a.textContent.trim(), href: a.href, hreflang: a.getAttribute('hreflang'), onde: a.closest('#menu') ? 'menu' : (a.closest('#contactos') ? 'rodapé' : 'capa') })));
    const destino = r.linguas[0] ? r.linguas[0].href : null;
    if (destino) {
      await page.goto(destino, { waitUntil: 'load' }); await page.waitForTimeout(500);
      r.portuguesa = await page.evaluate(() => ({ lang: document.documentElement.lang, url: location.pathname, h1: (document.querySelector('h1') || {}).innerText || '', linguas: Array.from(document.querySelectorAll('a.lingua')).map((a) => ({ texto: a.textContent.trim(), href: a.href })),
        aspas: (() => { const b = document.querySelector('.citacao blockquote'); return b ? [getComputedStyle(b, '::before').content, getComputedStyle(b, '::after').content].map((c) => c.replace(/^"|"$/g, '')) : null; })() }));
      const volta = r.portuguesa.linguas[0] ? r.portuguesa.linguas[0].href : null;
      if (volta) { await page.goto(volta, { waitUntil: 'load' }); await page.waitForTimeout(400); r.deVolta = await page.evaluate(() => ({ lang: document.documentElement.lang, url: location.pathname })); }
    }
    r.erros = Array.from(new Set(erros)).slice(0, 6); r.emFalta = Array.from(new Set(emFalta)).slice(0, 8);
    res.push(r); await ctx.close();

    if (r.estado !== 200) falhas.push(`${q}: /en/ respondeu ${r.estado}`);
    if (r.erros.length) falhas.push(`${q}: erros de JavaScript: ${r.erros.join(' | ')}`);
    if (r.emFalta.length) falhas.push(`${q}: ficheiros em falta (o caminho «../» falhou?): ${r.emFalta.join(' · ')}`);
    if (r.pagina.partidas.length) falhas.push(`${q}: fotografias que não carregaram: ${r.pagina.partidas.join(', ')}`);
    if (r.pagina.larguraPagina > r.pagina.larguraEcra + 1) falhas.push(`${q}: a página rola na horizontal (${r.pagina.larguraPagina} > ${r.pagina.larguraEcra})`);
    const c = r.cabeca;
    if (c.lang !== 'en') falhas.push(`${q}: a página não diz que é inglesa (lang="${c.lang}")`);
    if (!/\/en\/$/.test(c.canonico) || !/\/en\/$/.test(c.en || '') || !c.pt || /\/en\/$/.test(c.pt) || !c.omissao) falhas.push(`${q}: o canónico ou as ligações entre línguas (hreflang) não estão certos (${JSON.stringify({ canonico: c.canonico, pt: c.pt, en: c.en, omissao: c.omissao })})`);
    if (c.og !== 'en_GB') falhas.push(`${q}: og:locale devia ser en_GB (está «${c.og}»)`);
    if (!/holiday home/i.test(c.titulo) || !/private pool/i.test(c.titulo + c.descricao) || !/Monte Casa Branca/.test(c.titulo)) falhas.push(`${q}: o título e a descrição da página não têm «Monte Casa Branca», «holiday home» e «private pool» («${c.titulo}»)`);
    if (c.casa.lingua !== 'en' || c.casa.nome !== 'Monte Casa Branca' || !/\/en\/$/.test(c.casa.url) || !/whole house|holiday home/i.test(c.casa.descricao)) falhas.push(`${q}: os dados da casa para os motores de busca (JSON-LD) não estão em inglês (${JSON.stringify(c.casa).slice(0, 220)})`);
    if (c.faq.lingua !== 'en' || c.faq.perguntas.length < 5 || !c.faq.perguntas.every((p) => /^(Is|How|Can|What|Where|Do|Are)\b/.test(p))) falhas.push(`${q}: as perguntas para os motores de busca (FAQPage) não estão em inglês (${c.faq.perguntas.slice(0, 3).join(' · ')})`);
    const p = r.palavras;
    if (p.portugues.length) falhas.push(`${q}: ficou português na página inglesa: ${p.portugues.join(' · ')}`);
    if (p.falta.length) falhas.push(`${q}: faltam nomes ou expressões que a página inglesa tem de ter: ${p.falta.join(' · ')}`);
    if (p.traduzido.length) falhas.push(`${q}: um nome próprio foi traduzido: ${p.traduzido.join(' · ')}`);
    if (p.semDescricao.length) falhas.push(`${q}: fotografias sem descrição em inglês: ${p.semDescricao.join(', ')}`);
    if (p.plataformas.length) falhas.push(`${q}: a página inglesa tem ligações para as plataformas: ${p.plataformas.join(' · ')}`);
    if (p.cartaz.join('|') !== 'Outside|No rush|Inside') falhas.push(`${q}: o cartaz não diz «Outside · No rush · Inside» (${p.cartaz.join(' · ')})`);
    if (p.rodape.length !== 2 || !/^Registration no\. \d+\/AL$/.test(p.rodape[1])) falhas.push(`${q}: o rodapé inglês não tem o registo numa linha só dele (${JSON.stringify(p.rodape)})`);
    if (!p.aspas || p.aspas[0] !== '\u201C' || p.aspas[1] !== '\u201D') falhas.push(`${q}: as frases dos hóspedes não têm as aspas inglesas (${JSON.stringify(p.aspas)})`);
    if (!r.painel.aberto || !/(January|February|March|April|May|June|July|August|September|October|November|December) 20\d\d/.test(r.painel.mesesTexto)) falhas.push(`${q}: o calendário não tem os meses em inglês («${r.painel.mesesTexto.slice(0, 60).replace(/\s+/g, ' ')}»)`);
    if (!/€1,170/.test(r.conta.conta) || !/3 nights/.test(r.conta.conta) || !/€330 per night/.test(r.conta.conta) || !/Total for the house/.test(r.conta.conta)) falhas.push(`${q}: a conta de 14 a 17 de maio de 2027 não está em inglês («€1,170», «3 nights · €330 per night») («${r.conta.conta}»)`);
    if (!/recent years|forecast/i.test(r.conta.tempo)) falhas.push(`${q}: a nota do tempo não está em inglês («${r.conta.tempo}»)`);
    if (!/^Hello Diogo, we would love to stay at Monte Casa Branca from 14 May 2027 to 17 May 2027 \(3 nights\)\. I saw the price of €1,170 on the website\.$/.test(r.conta.whatsapp)) falhas.push(`${q}: o texto para o WhatsApp não é o inglês esperado («${r.conta.whatsapp}»)`);
    if (r.conta.whatsappComPessoas !== undefined && !/\(3 nights, 6 guests\)/.test(r.conta.whatsappComPessoas)) falhas.push(`${q}: o texto para o WhatsApp, com as pessoas escolhidas, devia dizer «(3 nights, 6 guests)» («${r.conta.whatsappComPessoas}»)`);
    if (!/subject=Dates request · 14 May 2027 to 17 May 2027/.test(r.conta.email)) falhas.push(`${q}: o assunto do email não está em inglês («${r.conta.email.slice(0, 120)}»)`);
    if (!/how many of you/i.test(r.pedido.semPessoas)) falhas.push(`${q}: o pedido sem pessoas escolhidas não o pediu em inglês («${r.pedido.semPessoas}»)`);
    // (sem app, o site anota o pedido e di-lo: «We have noted your request for …»; com app, «Request received (no. N)»)
    if (!/Request received|We have (received|noted) your request for 14 May – 17 May 2027/i.test(r.pedido.enviado)) falhas.push(`${q}: o pedido enviado não respondeu em inglês («${r.pedido.enviado}»)`);
    if (!r.portas.some((u) => /\/api\/tarifa\.php\?.*lingua=en/.test(u)) || r.portas.some((u) => /\/en\/api\//.test(u))) falhas.push(`${q}: as portas não foram pedidas na raiz do site com lingua=en (${r.portas.join(' · ')})`);
    const l = r.linguas;
    if (l.length !== 3 || !l.every((x) => x.hreflang === 'pt-PT' && !/\/en\//.test(x.href)) || ['capa', 'menu', 'rodapé'].some((o) => !l.find((x) => x.onde === o))) falhas.push(`${q}: as três ligações para a página portuguesa (capa, menu e rodapé) não estão certas (${JSON.stringify(l)})`);
    if (!r.portuguesa || r.portuguesa.lang !== 'pt-PT' || /\/en\//.test(r.portuguesa.url) || !/Uma casa inteira/.test(r.portuguesa.h1)) falhas.push(`${q}: a ligação «PT» não levou à página portuguesa (${JSON.stringify(r.portuguesa)})`);
    if (r.portuguesa && (!r.portuguesa.aspas || r.portuguesa.aspas[0] !== '\u00AB' || r.portuguesa.aspas[1] !== '\u00BB')) falhas.push(`${q}: na página portuguesa as frases dos hóspedes deixaram de ter as aspas de sempre (${JSON.stringify(r.portuguesa.aspas)})`);
    if (!r.deVolta || r.deVolta.lang !== 'en' || !/\/en\/$/.test(r.deVolta.url)) falhas.push(`${q}: na página portuguesa, a ligação «EN» não levou à inglesa (${JSON.stringify(r.deVolta)})`);
  }

  // 3 (continuação) · sem rolagem horizontal em mais larguras (os botões e os menus ingleses têm outro tamanho)
  const larguras = [];
  for (const w of [320, 360, 414, 600, 768, 900, 1024, 1440, 1920]) {
    const ctx = await browser.newContext({ viewport: { width: w, height: 900 }, locale: 'en-GB' }); const page = await ctx.newPage();
    await page.goto(base + '/en/', { waitUntil: 'load' }); await page.waitForTimeout(400);
    const m = await page.evaluate(() => { const nav = document.querySelector('.hero-nav'); const linhas = nav && getComputedStyle(nav).display !== 'none' ? new Set(Array.from(nav.querySelectorAll('a')).map((a) => Math.round(a.getBoundingClientRect().top))).size : 0; const b = document.getElementById('abrir-disponibilidade'); return { pagina: document.documentElement.scrollWidth, ecra: innerWidth, linhasDoMenu: linhas, botaoLinhas: b ? Math.round(b.getBoundingClientRect().height) : 0 }; });
    larguras.push({ largura: w, ...m });
    if (m.pagina > m.ecra + 1) falhas.push(`${motor} · inglês · ${w} px: a página rola na horizontal (${m.pagina} > ${m.ecra})`);
    if (m.linhasDoMenu > 1) falhas.push(`${motor} · inglês · ${w} px: o menu de cima da capa partiu-se em ${m.linhasDoMenu} linhas`);
    await ctx.close();
  }
  res.push({ motor, nome: 'larguras', larguras });
  await browser.close();
  fs.writeFileSync(`${out}/ingles-${motor}.json`, JSON.stringify(res, null, 1));
  console.log(JSON.stringify(res, null, 1));
  if (falhas.length) { console.error(`INGLÊS FALHOU (${motor}):\n  ` + falhas.join('\n  ')); process.exit(1); }
  console.log(`inglês OK em ${motor}: /en/ sem erros nem ficheiros em falta, sem rolagem horizontal em onze larguras, sem português à vista, os nomes por traduzir e as expressões de procura no sítio, o painel, a conta, o tempo e o pedido em inglês, os dados para os motores de busca em inglês e as ligações entre as duas línguas a funcionar`);
})().catch((e) => { console.error(e); process.exit(1); });
