// Passa a folha «o site em inglês ao lado do português» (ingles_lado_a_lado.php) a PDF, em A4, com o número de cada página.
// Uso: node demo/ferramentas/site/ingles_pdf.cjs <folha.html> <saída.pdf> [texto do rodapé]
// (o terceiro argumento serve às outras folhas que se imprimem do mesmo modo, como o guia do site em português)
const { chromium } = require('playwright');
const path = require('path');
(async () => {
  const [html, pdf, rodape = 'Monte Casa Branca · o site em inglês ao lado do português'] = process.argv.slice(2);
  if (!html || !pdf) { console.error('uso: node ingles_pdf.cjs <folha.html> <saída.pdf> [texto do rodapé]'); process.exit(2); }
  const texto = String(rodape).replace(/[<>&]/g, '');
  const browser = await chromium.launch(); const page = await browser.newPage();
  await page.goto('file://' + path.resolve(html), { waitUntil: 'load' });
  await page.pdf({ path: pdf, format: 'A4', printBackground: true, displayHeaderFooter: true, headerTemplate: '<span></span>',
    footerTemplate: '<div style="font-size:7pt;color:#7a6a60;width:100%;text-align:center;font-family:sans-serif">' + texto + ' · <span class="pageNumber"></span> / <span class="totalPages"></span></div>',
    margin: { top: '14mm', bottom: '16mm', left: '12mm', right: '12mm' } });
  await browser.close();
  console.log('PDF escrito em ' + pdf);
})().catch((e) => { console.error(e); process.exit(1); });
