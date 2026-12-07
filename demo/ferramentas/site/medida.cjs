// Versão 12 (6/12/2026) na página a correr, em qualquer motor: o que mudou para o site poder ir para o endereço a sério.
// Respostas do Diogo de 6/12/2026: «NIF sim. Linha da privacidade sim. … livro de reclamações online deixa preparado mas não vamos
// colocar» e «Colocar um contador de leads do site. Quem vê, de onde, por onde, tempo de permanência e outras KPI que usualmente os
// especialistas querem ver num site».
//   1. a página não pede nada a outro sítio: as letras são do próprio site (assets/fontes/) e chegam;
//   2. o rodapé tem o NIF; a página não anuncia o contador (versão 13: é uma peça escondida); o Livro de Reclamações não aparece
//      (está preparado e desligado);
//      o pedido de datas tem a linha da privacidade, à vista, sem sair do ecrã;
//   3. uma visita normal não deixa nada no aparelho: nem cookies, nem nada guardado;
//   4. o contador: um browser comandado por um programa não é contado; com ?medir=ensaio é, e o que fica registado bate com o que
//      se fez (de onde veio, por onde passou, abrir as datas, ver um valor, pedir, tocar no WhatsApp); o que fica escrito no servidor
//      não tem o IP nem a identificação do browser;
//   5. quem pediu para não ser seguido (Global Privacy Control) não é contado; ?medir=nao tira um aparelho da contagem, ?medir=sim repõe;
//   6. um robô que pede a página é contado pelo nome, à parte;
//   7. os totais do dia saem do site para a app (aqui, a app de ensaio) só como contagens.
// Uso: node medida.cjs <base (servidor com app)> <pasta-saída> <motor> <pasta do site montado desse servidor>     Sai com 1 se houver falhas.
const pw = require('playwright');
const fs = require('fs');
const path = require('path');
const { execFileSync } = require('child_process');
const [base, out, motor = 'chromium', sitio] = process.argv.slice(2);
if (!base || !out || !pw[motor] || !sitio) { console.error('uso: node medida.cjs <base> <pasta-saída> <chromium|webkit|firefox> <pasta do site montado>'); process.exit(2); }
fs.mkdirSync(out, { recursive: true });
const conferir = (entregar) => JSON.parse(execFileSync('php', [path.join(__dirname, 'medida-conferir.php'), sitio].concat(entregar ? ['entregar'] : []), { encoding: 'utf8' }));
const espera = (ms) => new Promise((ok) => setTimeout(ok, ms));
// Espera até a página ter recebido pelo menos n respostas do contador (ou até passar o prazo): num computador lento, ou com o servidor
// de ensaio ocupado a servir fotografias, a resposta a um resumo pode demorar mais do que um intervalo fixo.
const esperarResumos = async (p, n, prazo = 9000) => { const fim = Date.now() + prazo; while (p.medir.length < n && Date.now() < fim) await espera(120); return p.medir.length >= n; };

(async () => {
  const browser = await pw[motor].launch(); const falhas = [], r = { motor };
  const telemovel = { ...pw.devices['iPhone 14'] }; if (motor === 'firefox') delete telemovel.isMobile;
  const q = `[${motor}] `;
  const novaPagina = async (ctx) => {
    const page = await ctx.newPage(); const p = { page, erros: [], fora: [], medir: [], letras: [] };
    page.on('pageerror', (e) => p.erros.push('pageerror: ' + e.message));
    page.on('console', (m) => { if (m.type() === 'error') p.erros.push('consola: ' + m.text()); });
    page.on('request', (rq) => { const u = rq.url(); if (!u.startsWith(base) && !/^(data|blob|about):/.test(u)) p.fora.push(u.slice(0, 120)); });
    page.on('response', (rs) => { const u = rs.url(); if (u.includes('/api/medir.php')) p.medir.push(rs.status()); if (/\/assets\/fontes\/.*\.woff2/.test(u)) p.letras.push(rs.status() + ' ' + u.split('/').pop()); });
    return p;
  };

  // ---- 1, 2 e 3 · uma visita normal (telemóvel e computador), nas duas línguas
  for (const [nome, opcoes] of [['telemovel', telemovel], ['computador', { viewport: { width: 1280, height: 800 } }]]) {
    for (const lingua of ['pt', 'en']) {
      const ctx = await browser.newContext({ ...opcoes, locale: lingua === 'en' ? 'en-GB' : 'pt-PT' });
      const p = await novaPagina(ctx), page = p.page, onde = `${q}${nome} ${lingua}: `;
      await page.goto(base + (lingua === 'en' ? '/en/' : '/'), { waitUntil: 'load' });
      await page.evaluate(() => document.fonts.ready); await page.waitForTimeout(3200);
      const v = await page.evaluate(() => {
        const txt = (s) => { const e = document.querySelector(s); return e ? e.textContent.replace(/\s+/g, ' ').trim() : null; };
        const peso = (w) => (w === 'normal' ? '400' : w === 'bold' ? '700' : String(w));
        const carregadas = []; document.fonts.forEach((f) => { if (f.status === 'loaded') carregadas.push(f.family.replace(/["']/g, '') + ' ' + peso(f.weight) + ' ' + f.style); });
        const prontas = {}; for (const [nome, regra] of [['Playfair Display 400 normal', '400 20px "Playfair Display"'], ['Source Sans 3 400 normal', '400 16px "Source Sans 3"'], ['Source Sans 3 600 normal', '600 16px "Source Sans 3"']]) { try { prontas[nome] = document.fonts.check(regra); } catch (e) { prontas[nome] = false; } }
        let guardado = -1; try { guardado = localStorage.length + sessionStorage.length; } catch (e) {}
        return { legal: Array.from(document.querySelectorAll('#contactos .legal')).map((e) => e.textContent.replace(/\s+/g, ' ').trim()), anuncia: /não usa cookies|uses no cookies|visitas contam-se|visits are counted|contador de visitas|visitor counter/i.test(document.body.innerText),
          livro: document.querySelectorAll('.rodape-livro, a[href*="livroreclamacoes"]').length, privacidade: txt('#pedido-privacidade'),
          titulo: getComputedStyle(document.querySelector('h1')).fontFamily, corpo: getComputedStyle(document.body).fontFamily, carregadas: Array.from(new Set(carregadas)).sort(), prontas,
          comandado: navigator.webdriver === true,
          google: document.documentElement.innerHTML.includes('fonts.googleapis') || document.documentElement.innerHTML.includes('gstatic'),
          guardado, rolagem: document.documentElement.scrollWidth - window.innerWidth, cookie: document.cookie };
      });
      const cookies = await ctx.cookies();
      if (p.erros.length) falhas.push(onde + 'erros na página: ' + p.erros.slice(0, 2).join(' | '));
      if (p.fora.length) falhas.push(onde + 'a página pediu coisas a outro sítio: ' + Array.from(new Set(p.fora)).slice(0, 3).join(' | '));
      if (v.google) falhas.push(onde + 'a página ainda fala do Google Fonts');
      if (!/^"?Playfair Display/.test(v.titulo) || !/^"?Source Sans 3/.test(v.corpo)) falhas.push(onde + `as famílias de letra não são as do site (título: ${v.titulo}; texto: ${v.corpo})`);
      for (const f of ['Playfair Display 400 normal', 'Source Sans 3 400 normal', 'Source Sans 3 600 normal']) if (!v.carregadas.includes(f) && !v.prontas[f]) falhas.push(onde + `a letra «${f}» não chegou (chegaram: ${v.carregadas.join(', ') || 'nenhuma'}; prontas: ${JSON.stringify(v.prontas)})`);
      if (p.letras.some((x) => !x.startsWith('200')) || p.letras.length < 3) falhas.push(onde + 'os ficheiros das letras não responderam todos 200: ' + p.letras.join(', '));
      const nif = lingua === 'en' ? 'Tax no. (NIF) 516499769' : 'NIF 516499769';
      if (!v.legal.some((x) => x.includes(nif) && x.includes('Ângulos Castiços'))) falhas.push(onde + `o rodapé não tem «${nif}» ao pé da firma (${v.legal.join(' | ')})`);
      // Versão 13 (Diogo, 7/12/2026): o contador é uma peça técnica escondida; a página não o anuncia em lado nenhum.
      if (v.anuncia) falhas.push(onde + 'a página fala do contador de visitas ou de cookies (o contador não se anuncia: é uma peça escondida)');
      if (v.livro) falhas.push(onde + 'o Livro de Reclamações apareceu (está preparado, mas desligado)');
      if (!v.privacidade || !(lingua === 'en' ? /only use your contact details to reply/i : /servem só para vos respondermos/i).test(v.privacidade)) falhas.push(onde + 'falta a linha da privacidade no pedido de datas');
      if (cookies.length || v.cookie) falhas.push(onde + 'a visita deixou cookies: ' + JSON.stringify(cookies.map((c) => c.name)) + ' ' + v.cookie);
      if (v.guardado !== 0) falhas.push(onde + `a visita deixou coisas guardadas no aparelho (${v.guardado})`);
      if (v.comandado && p.medir.length) falhas.push(onde + 'um browser comandado por um programa foi contado sem ?medir=ensaio');
      r.comandado = v.comandado;   // (um motor que não diga que é comandado conta-se como uma pessoa: aí não há nada a exigir)
      if (v.rolagem > 1) falhas.push(onde + `a página rola na horizontal (${v.rolagem} px)`);
      r[`${nome}-${lingua}`] = { letras: v.carregadas, legal: v.legal[0], privacidade: v.privacidade };
      await ctx.close();
    }
  }

  // ---- 2 (cont.) · a linha da privacidade à vista no pedido, no telemóvel, e o que o pedido responde com a app
  // ---- 4 · o contador: uma visita vinda do Google, do princípio ao pedido
  const antes = conferir(false).totais;
  {
    // (identificação do browser só desta visita e desta corrida: o visitante é o aparelho + a rede + o dia, e duas páginas do mesmo
    // visitante em menos de meia hora são uma visita só. Sem isto, o segundo motor da bateria — que usa a mesma identificação de
    // «iPhone 14» e conta para o mesmo ficheiro do dia — juntava-se à visita do primeiro: foi o que falhou no GitHub a 6/12/2026.)
    const ctx = await browser.newContext({ ...telemovel, locale: 'pt-PT', userAgent: telemovel.userAgent + ' Ensaio/' + Date.now() });
    const p = await novaPagina(ctx), page = p.page, onde = q + 'contador: ';
    await page.goto(base + '/?medir=ensaio', { waitUntil: 'load', referer: 'https://www.google.pt/' });
    // (se este motor não passar a origem à página, a visita conta-se como direta: confere-se o que a página viu)
    const veioDe = await page.evaluate(() => document.referrer), doGoogle = /google\.pt/.test(veioDe);
    await page.waitForTimeout(1700); await esperarResumos(p, 1);
    if (p.medir.length < 1) falhas.push(onde + 'o primeiro resumo da visita não saiu (com ?medir=ensaio)');
    if (p.medir.some((s) => s !== 204)) falhas.push(onde + 'o contador não respondeu 204: ' + p.medir.join(', '));
    // descer a página aos poucos, como quem lê
    const alto = await page.evaluate(() => document.documentElement.scrollHeight);
    for (let y = 0; y <= alto; y += 700) { await page.evaluate((yy) => window.scrollTo(0, yy), y); await page.waitForTimeout(140); }
    await page.evaluate(() => window.scrollTo(0, document.documentElement.scrollHeight)); await page.waitForTimeout(500);
    // tocar no WhatsApp dos contactos (sem sair da página)
    await page.evaluate(() => { const a = document.querySelector('#contactos a[href^="https://wa.me/"]'); a.addEventListener('click', (e) => e.preventDefault()); a.click(); });
    await page.waitForTimeout(300);
    // abrir as datas, ver um valor e pedir
    await page.evaluate(() => document.getElementById('abrir-disponibilidade').click()); await page.waitForTimeout(900);
    await page.evaluate(() => { const e = document.getElementById('entrada'), s = document.getElementById('saida'); e.value = '2027-05-14'; e.dispatchEvent(new Event('change', { bubbles: true })); s.value = '2027-05-17'; s.dispatchEvent(new Event('change', { bubbles: true })); });
    await page.waitForTimeout(1800);
    await page.fill('#form-pedido input[name=nome]', 'Ana Martins'); await page.fill('#form-pedido input[name=email]', 'ana@exemplo.pt');
    await page.selectOption('#pax', '6'); await page.waitForTimeout(5400);
    await page.evaluate(() => document.getElementById('pedido-privacidade').scrollIntoView({ block: 'end' })); await page.waitForTimeout(300);
    const linha = await page.evaluate(() => { const e = document.getElementById('pedido-privacidade'), c = e.getBoundingClientRect(), f = document.getElementById('enviar-pedido').getBoundingClientRect(); return { visivel: c.width > 100 && c.height > 8 && c.left >= 0 && c.right <= window.innerWidth + 1, abaixoDoBotao: c.top >= f.bottom - 1, letra: parseFloat(getComputedStyle(e).fontSize) }; });
    if (!linha.visivel || !linha.abaixoDoBotao) falhas.push(onde + 'a linha da privacidade não está à vista por baixo dos botões do pedido: ' + JSON.stringify(linha));
    await page.screenshot({ path: `${out}/v12-${motor}-pedido-privacidade.jpg`, type: 'jpeg', quality: 80 }).catch(() => {});
    await page.locator('#enviar-pedido').click(); await page.waitForTimeout(2200);
    const estado = await page.locator('#pedido-estado').innerText();
    if (!/Recebemos o vosso pedido para .*\(n\.º \d+\)/.test(estado)) falhas.push(onde + `o pedido com a app não respondeu «Recebemos o vosso pedido para … (n.º N)» («${estado}»)`);
    await page.screenshot({ path: `${out}/v12-${motor}-pedido-recebido.jpg`, type: 'jpeg', quality: 80 }).catch(() => {});
    await page.keyboard.press('Escape').catch(() => {}); await page.waitForTimeout(300);
    { const ja = p.medir.length; await page.evaluate(() => window.dispatchEvent(new Event('pagehide'))); await esperarResumos(p, ja + 1, 6000); await page.waitForTimeout(300); }
    const depois = conferir(false).totais;
    const mais = (c) => { const ler = (T) => c.split('.').reduce((x, k) => (x && x[k] !== undefined ? x[k] : 0), T); return ler(depois) - ler(antes); };
    r.contador = { resumos: p.medir.length, estado, visitas: mais('visitas'), pesquisa: mais('canal.pesquisa'), google: mais('origem.Google'), datas: mais('funil.datas'), preco: mais('funil.preco'), pediu: mais('funil.pediu'),
      whatsapp: mais('contactos.whatsapp'), pedidos: mais('pedidos'), seccoes: Object.keys(depois.seccoes || {}).length, procura: depois.procura, tempo: depois.tempo, rolagem100: mais('rolagem.100') };
    if (r.contador.visitas !== 1) falhas.push(onde + `a visita não ficou contada uma vez (${r.contador.visitas})`);
    r.contador.origemVista = veioDe;
    if (doGoogle && (r.contador.pesquisa !== 1 || r.contador.google !== 1)) falhas.push(onde + 'a visita vinda do Google não ficou em «pesquisa · Google»: ' + JSON.stringify(depois.canal) + ' ' + JSON.stringify(depois.origem));
    if (!doGoogle && mais('canal.direto') !== 1) falhas.push(onde + 'a visita sem origem não ficou em «direto»: ' + JSON.stringify(depois.canal));
    for (const k of ['datas', 'preco', 'pediu', 'whatsapp', 'pedidos']) if (r.contador[k] !== 1) falhas.push(onde + `«${k}» não ficou contado uma vez (${r.contador[k]})`);
    if (r.contador.seccoes < 10) falhas.push(onde + `ficaram registadas poucas secções (${r.contador.seccoes}): ` + JSON.stringify(depois.seccoes));
    if (r.contador.rolagem100 !== 1) falhas.push(onde + 'a página rolada até ao fim não ficou nos 100 %: ' + JSON.stringify(depois.rolagem));
    if (!depois.procura || !depois.procura['2027-05']) falhas.push(onde + 'o mês simulado (maio de 2027) não ficou na procura: ' + JSON.stringify(depois.procura));
    if (!(depois.tempo && depois.tempo.soma >= 8)) falhas.push(onde + 'o tempo à frente da página não ficou contado: ' + JSON.stringify(depois.tempo));
    if (p.erros.length) falhas.push(onde + 'erros na página: ' + p.erros.slice(0, 2).join(' | '));
    if (p.fora.length) falhas.push(onde + 'a página pediu coisas a outro sítio: ' + Array.from(new Set(p.fora)).slice(0, 3).join(' | '));
    // o que fica escrito no servidor não identifica ninguém
    const info = conferir(false), bruto = fs.readFileSync(path.join(info.pasta, info.hoje + '.jsonl'), 'utf8');
    for (const x of ['Mozilla', 'iPhone OS', '127.0.0.1', 'ana@exemplo.pt', 'Ana Martins', 'google.pt', 'Europe/']) if (bruto.includes(x)) falhas.push(onde + `o ficheiro do dia tem «${x}» (não pode guardar o que identifica)`);
    if ((await ctx.cookies()).length) falhas.push(onde + 'o contador deixou cookies');
    const guardado = await page.evaluate(() => { try { return localStorage.length + sessionStorage.length; } catch (e) { return -1; } });
    if (guardado !== 0) falhas.push(onde + `o contador deixou coisas guardadas no aparelho (${guardado})`);
    await ctx.close();
  }

  // ---- 4 (cont.) · uma campanha marcada no endereço, na página inglesa. Outro aparelho (um Android): com o mesmo aparelho e a mesma
  // rede seria o mesmo visitante, e duas páginas do mesmo visitante em menos de meia hora são uma visita só (fica a origem da primeira).
  {
    const android = { ...pw.devices['Pixel 7'] }; if (motor === 'firefox') delete android.isMobile;
    android.userAgent += ' Ensaio/' + Date.now();   // (um visitante novo em cada corrida e em cada motor, como acima)
    const a = conferir(false).totais, ctx = await browser.newContext({ ...android, locale: 'en-GB', timezoneId: 'Europe/London' });
    const p = await novaPagina(ctx);
    await p.page.goto(base + '/en/?utm_source=instagram&utm_medium=social&utm_campaign=bio&medir=ensaio', { waitUntil: 'load' }); await p.page.waitForTimeout(1700); await esperarResumos(p, 1);
    await p.page.evaluate(() => window.dispatchEvent(new Event('pagehide'))); await p.page.waitForTimeout(900);
    const d = conferir(false).totais, dif = (f) => f(d) - f(a);
    r.campanha = { visitas: d.visitas - a.visitas, visitantes: d.visitantes - a.visitantes, social: dif((T) => (T.canal || {}).social || 0), instagram: dif((T) => (T.origem || {}).Instagram || 0), en: dif((T) => (T.lingua || {}).en || 0), gb: dif((T) => (T.pais || {}).GB || 0),
      android: dif((T) => (T.sistema || {}).Android || 0), campanhas: d.campanhas };
    if (r.campanha.visitas !== 1 || r.campanha.visitantes !== 1) falhas.push(q + 'campanha: outro aparelho não ficou contado como outro visitante e outra visita: ' + JSON.stringify(r.campanha));
    if (r.campanha.android !== 1) falhas.push(q + 'campanha: o aparelho (Android) não ficou registado: ' + JSON.stringify(d.sistema));
    if (r.campanha.social !== 1 || r.campanha.instagram !== 1) falhas.push(q + 'campanha: ?utm_source=instagram não ficou em «social · Instagram»: ' + JSON.stringify(d.canal) + JSON.stringify(d.origem));
    if (r.campanha.en !== 1) falhas.push(q + 'campanha: a visita à página inglesa não ficou contada em inglês: ' + JSON.stringify(d.lingua));
    if (r.campanha.gb !== 1) falhas.push(q + 'campanha: o país pelo fuso horário (Londres) não ficou «GB»: ' + JSON.stringify(d.pais));
    if (!d.campanhas || !d.campanhas['Instagram / bio']) falhas.push(q + 'campanha: «Instagram / bio» não ficou nas campanhas: ' + JSON.stringify(d.campanhas));
    await ctx.close();
  }

  // ---- 5 · quem pede para não ser seguido não é contado; ?medir=nao e ?medir=sim
  {
    const ctx = await browser.newContext({ ...telemovel });
    await ctx.addInitScript(() => { try { Object.defineProperty(Navigator.prototype, 'globalPrivacyControl', { get: () => true, configurable: true }); } catch (e) {} });
    const p = await novaPagina(ctx); await p.page.goto(base + '/?medir=ensaio', { waitUntil: 'load' }); await p.page.waitForTimeout(2600);
    await p.page.evaluate(() => window.dispatchEvent(new Event('pagehide'))); await p.page.waitForTimeout(400);
    const gpc = await p.page.evaluate(() => navigator.globalPrivacyControl === true);
    if (gpc && p.medir.length) falhas.push(q + 'quem pediu para não ser seguido (Global Privacy Control) foi contado');
    r.gpc = { ativo: gpc, resumos: p.medir.length };
    await ctx.close();
  }
  {
    const ctx = await browser.newContext({ ...telemovel });
    const p = await novaPagina(ctx), page = p.page;
    await page.goto(base + '/?medir=nao', { waitUntil: 'load' }); await page.waitForTimeout(600);
    const marca = await page.evaluate(() => { try { return localStorage.getItem('mcb_sem_medir'); } catch (e) { return 'erro'; } });
    await page.goto(base + '/?medir=ensaio', { waitUntil: 'load' }); await page.waitForTimeout(2600);
    const fora = p.medir.length;
    await page.goto(base + '/?medir=sim&medir=ensaio', { waitUntil: 'load' }); await page.waitForTimeout(1700); await esperarResumos(p, fora + 1);
    const dentro = p.medir.length, marca2 = await page.evaluate(() => { try { return localStorage.getItem('mcb_sem_medir'); } catch (e) { return 'erro'; } });
    r.semMedir = { marca, fora, dentro, marca2 };
    if (marca !== '1') falhas.push(q + '?medir=nao não deixou a marca no aparelho');
    if (fora !== 0) falhas.push(q + 'um aparelho com ?medir=nao continuou a ser contado');
    if (dentro < 1 || marca2 !== null) falhas.push(q + '?medir=sim não repôs a contagem: ' + JSON.stringify(r.semMedir));
    await ctx.close();
  }

  // ---- 6 · um robô que pede a página é contado pelo nome, à parte
  {
    const a = conferir(false).totais;
    await fetch(base + '/', { headers: { 'User-Agent': 'Mozilla/5.0 AppleWebKit/537.36 (KHTML, like Gecko; compatible; GPTBot/1.2; +https://openai.com/gptbot)' } }).then((x) => x.text());
    await fetch(base + '/en/', { headers: { 'User-Agent': 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)' } }).then((x) => x.text());
    await espera(200);
    const d = conferir(false).totais;
    r.robos = d.robos;
    if (((d.robos.ia || {}).GPTBot || 0) - ((a.robos.ia || {}).GPTBot || 0) !== 1) falhas.push(q + 'o GPTBot a pedir a página não ficou contado: ' + JSON.stringify(d.robos));
    if (((d.robos.pesquisa || {}).Googlebot || 0) - ((a.robos.pesquisa || {}).Googlebot || 0) !== 1) falhas.push(q + 'o Googlebot a pedir a página inglesa não ficou contado: ' + JSON.stringify(d.robos));
    if (d.visitas !== a.visitas) falhas.push(q + 'um robô a pedir a página contou como visita');
  }

  // ---- 7 · os totais saem para a app (a de ensaio) só como contagens
  {
    const registo = path.join(require('os').tmpdir(), 'app-ensaio-medidas.log');
    const tamanho = fs.existsSync(registo) ? fs.statSync(registo).size : 0;
    const e = conferir(true);
    r.entrega = e.entrega;
    if (e.entrega !== 'ok') falhas.push(q + `a entrega dos totais à app de ensaio não foi aceite («${e.entrega}»)`);
    else {
      const novo = fs.readFileSync(registo, 'utf8').slice(tamanho).trim().split('\n').pop();
      let j = null; try { j = JSON.parse(novo); } catch (x) {}
      const dia = j && Array.isArray(j.dias) ? j.dias.find((x) => x.dia === e.hoje) : null;
      if (!j || typeof j.sitio !== 'string' || !dia) falhas.push(q + 'o que chegou à app de ensaio não tem o sítio e o dia de hoje');
      else {
        if (dia.dados.visitas !== e.totais.visitas) falhas.push(q + 'os totais que chegaram à app não são os do site');
        for (const x of ['Mozilla', '127.0.0.1', 'ana@exemplo.pt', '"u":', '"v":"']) if (novo.includes(x)) falhas.push(q + `o que seguiu para a app tem «${x}» (só podem seguir contagens)`);
        r.entregue = { sitio: j.sitio, dias: j.dias.length, bytes: novo.length };
      }
    }
  }

  await browser.close();
  fs.writeFileSync(`${out}/resultado-v12-${motor}.json`, JSON.stringify(r, null, 2));
  console.log(JSON.stringify(r, null, 2));
  if (falhas.length) { console.error('FALHOU (versão 12):\n  ' + falhas.join('\n  ')); process.exit(1); }
  console.log(`OK · versão 12 em ${motor}: letras do próprio site, nada pedido a outros sítios, NIF e linha da privacidade no pedido, nenhum cookie, o contador sem se anunciar na página e a contar o que deve (e só isso)`);
})().catch((e) => { console.error(e); process.exit(1); });
