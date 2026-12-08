# Versões do site em `novo.montecasabranca.pt` · registo

**Para que serve (pedido do Diogo, 15/11/2026):** «preciso que se registe as versões que vão para o "novo" para sabermos onde fomos
melhores. Eu quero poder dizer que quero manter X parte da versão anterior.»

Cada vez que o site é publicado no ensaio (`novo.montecasabranca.pt`) nasce uma **versão** com número: V1, V2, V3… Este ficheiro guarda,
para cada uma, quando foi publicada, o que mudou em cada parte da página, onde estão as fotografias dessa versão e o que o Diogo achou.

## Como se usa (Diogo)

1. **Saber que versão estás a ver.** No fundo da página do ensaio, em letra pequena, está escrito, por exemplo, «Ensaio · versão 2 · 16/11/2026».
   O site a sério (`montecasabranca.pt`) não mostra isto.
2. **Ver uma versão antiga.** Depois de uma versão nova ser publicada, a anterior deixa de estar no ar, mas fica fotografada parte a parte
   em `docs/versoes/v<N>/` (no computador e no telemóvel). As folhas «lado a lado» de duas versões pedem-se ao Claude a qualquer altura
   («mostra-me a V1 ao lado da V2»).
3. **Manter uma parte de uma versão anterior.** Basta dizer a parte e a versão, pelos nomes da tabela de baixo:
   «quero a capa da V1», «o menu da V1 era melhor», «a galeria fica como na V2 mas com o título da V1». O Claude vai buscar essa parte
   à versão guardada, monta-a na versão atual sem desfazer o resto e mostra as duas lado a lado antes de publicar. O resultado é uma
   versão nova (a seguinte), com a nota «capa reposta da V1».
4. **Dizer onde fomos melhores.** Em cada ficha há a coluna «O que o Diogo achou». Fica «por dizer» até dizeres; basta uma palavra por
   parte (melhor · pior · igual) ou uma frase.

## As partes da página (os nomes que usamos)

| N.º | Parte | O que é | Onde está no código da versão atual (pasta `site/`) |
|---|---|---|---|
| 1 | **Capa** | A primeira imagem, o título, as etiquetas e o menu de cima | `partes/inicio.php` · `conteudo.php` → `inicio`, `menu_topo` |
| 2 | **A casa** (a mensagem) | O cartaz «Por fora · Sem pressa · Por dentro» | `partes/casa.php` · `conteudo.php` → `casa` |
| 3 | **Os espaços** | Por fora, sem pressa, por dentro: um capítulo cada, com o texto e as fotografias em sequência | `partes/momentos.php` · `conteudo.php` → `momentos` · `inc/util.php` → `sequencia()` |
| 4 | **O fecho e a régua** | A frase que fecha a casa e a fila de fotografias pequenas | `partes/regua.php` · `conteudo.php` → `fecho`, `regua` · `inc/util.php` → `fila()` |
| 5 | **Montemor, N2 e onde estamos** | Três capítulos: a vila e a ecopista · a Nacional 2 e o programa de duas noites · as distâncias e o mapa | `partes/montemor.php`, `partes/nacional2.php`, `partes/onde.php` · `conteudo.php` → `montemor`, `n2`, `onde` · `inc/factos.php` → `distancias`, `ligacoes` |
| 6 | **A galeria** | Os álbuns de fotografias («Passear pelo Monte») | `partes/galeria.php` · `conteudo.php` → `galeria` |
| 7 | **Antes de chegar** | As perguntas e respostas | `partes/antes.php` · `conteudo.php` → `antes`, `perguntas` |
| 8 | **Quem já ficou** | As frases dos hóspedes e as três notas | `partes/avaliacoes.php` · `conteudo.php` → `avaliacoes` · `inc/factos.php` → `notas` |
| 9 | **Contactos e rodapé** | «Falamos?», os contactos e a letra pequena | `partes/contactos.php` · `conteudo.php` → `contactos` |
| 10 | **O menu completo** | O menu que abre no botão «Menu» | `partes/dock.php` · `conteudo.php` → `menu` |
| 11 | **O painel das datas** | Calendário, contas, tempo e pedido de datas | `partes/dock.php` · `assets/js/site.js` · `conteudo.php` → `disponibilidade` · `api/` · `inc/tarifas.php` |
| 12 | **A barra de baixo** | Menu · Contacto · Verificar disponibilidade | `partes/dock.php` · `conteudo.php` → `dock` |

O desenho de todas as partes vive em `assets/css/site.css` (cada parte tem o seu bloco) e as fotografias em `fotos/`.

Desde a versão 10 a página existe também **em inglês**, em `/en/`: são as mesmas doze partes e as mesmas fotografias, com as
palavras de `conteudo.en.php` (o que entra ou sai do `conteudo.php` entra ou sai nas duas línguas).

## Versões

**O que está em cada sítio (7/12/2026, 22h30):** no ensaio (`novo.montecasabranca.pt`), a versão 14 · na pasta do endereço a **Desde 7/12/2026, às 23h50, `montecasabranca.pt` (com e sem `www`) abre a versão 14 com certificado válido (até 7/3/2027); o Linktree deixou de abrir no endereço. Verificação n.º 17 pelo endereço a sério: tudo certo.**
sério (`montecasabranca.pt`), a versão 14, desde 7/12/2026 (deploy n.º 48, etiqueta `raiz-v14`); o endereço ainda aponta para a
máquina antiga, a do Linktree, até o Diogo mudar o registo no painel da Amen. Cada versão vai primeiro ao ensaio e só depois ao
endereço a sério; o ensaio fica no ar, fora dos motores de busca, para comparar.

### V18 · 8/12/2026 · a barra de baixo dentro do Instagram, sem saltos

- **Publicada:** 8/12/2026, com o «Sim» do Diogo a «lanço a versão 18 no ensaio e passo logo para montecasabranca.pt?»: no ensaio às 12h40 (deploy n.º 62; o n.º 61 foi o ensaio a seco; **etiqueta `novo-v18`**) e no endereço a sério às 12h43 (deploy n.º 64; o n.º 63 foi o ensaio a seco; **etiqueta `raiz-v18`**), commit `2583ac8`; mudaram só `versao.json`, `assets/css/site.css` e `assets/js/site.js`; bateria local e «Capturas» n.º 131 verdes (Chromium e WebKit); «Verificar o site (só lê)» n.º 21 verde.
- **Porquê (Diogo, 8/12, 12h18, vídeo pelo Instagram com a versão 17):** «Ainda se mantém o salto».
- **O que o vídeo mostra, quadro a quadro:** quando a barra do Instagram volta, a nossa barra salta 90 pontos num só quadro (antes de qualquer código correr), fica tapada e só depois desliza; quando a barra do Instagram sai, a nossa some uns instantes e reaparece acima do sítio. E, com a barra do Instagram escondida, vê-se uma tira da página por baixo da nossa barra. A V17 disfarçava o salto depois de ele acontecer; não chega.
- **O que mudou:** só nas janelas das aplicações (Instagram, Facebook e parecidas), a barra deixa de estar presa ao fundo do ecrã: fica presa ao cimo e é o `site.js` (`barraSuave()`, classe `dock-solta`) que a põe no fundo e a leva ao sítio novo em 0,28 s quando a altura muda. Assim não pode saltar: ou fica onde estava e desliza, ou a barra do Instagram passa-lhe por cima. Por baixo da barra há agora uma faixa da mesma cor, para não se ver a página (`site.css`, `.dock-interior::after`). No Safari e nos outros browsers nada muda.
- **Provado aqui** num browser de testes a fazer-se passar pelo Instagram (a altura do ecrã a crescer e a encolher 57 pontos: a barra fica onde estava e chega ao fundo meio segundo depois; os botões respondem). **O Instagram a sério só o telemóvel do Diogo prova.**

| Parte | O que mudou | O que o Diogo achou |
|---|---|---|
| 12 · Barra de baixo | dentro do Instagram, presa ao cimo e levada ao fundo: não salta; faixa da mesma cor por baixo | «Está ok.» (8/12, pelo Instagram) |

### V17 · 8/12/2026 · a barra de baixo sem pulos e a página a começar sempre pelo início

- **Publicada:** 8/12/2026, com o «Sim» do Diogo a «lanço a versão 17 no ensaio e passo logo para montecasabranca.pt?»: no ensaio às 11h49 (deploy n.º 58; o n.º 57 foi o ensaio a seco; **etiqueta `novo-v17`**) e no endereço a sério às 11h52 (deploy n.º 60; o n.º 59 foi o ensaio a seco; **etiqueta `raiz-v17`**), commit `2172c27`; mudaram só `versao.json` e `assets/js/site.js`; bateria local e «Capturas» n.º 129 verdes (Chromium e WebKit); «Verificar o site (só lê)» n.º 20 verde.
- **Porquê (Diogo, 8/12, com dois vídeos do site aberto de dentro do Instagram):** «Consegues tratar este pulo brusco da régua de baixo?» e «Em qualquer momento que se abrir a página via instagram ou outra localização a página tem de começar sempre pelo início. O que está a acontecer é quando vejo a página e volto atrás ao insta e volto à página ela arranca de onde está. Só uns segundos de espera depois é que volta ao início».
- **O pulo:** a barra do próprio Instagram (setas e partilhar) aparece e desaparece ao rolar; o fundo do ecrã muda de sítio e a nossa barra (Menu · Contacto · Verificar disponibilidade), colada a ele, saltava de uma vez. Agora desliza do sítio onde estava até ao novo em 0,3 s (`site.js` → `barraSuave()`).
- **O início:** o browser deixa de repor a rolagem antiga; ao voltar a uma página guardada, ou depois de a página ter estado escondida mais de 2,5 s, vai logo ao cimo (`site.js` → `comecarNoInicio()`). Não mexe com o menu, o painel das datas ou uma fotografia abertos, nem quando a pessoa saiu por uma ligação da própria página (WhatsApp, mapa).
- Nada muda no que se vê parado.

| Parte | O que mudou | O que o Diogo achou |
|---|---|---|
| 12 · Barra de baixo | desliza em vez de saltar quando a barra da aplicação aparece ou desaparece | «Ainda se mantém o salto» (8/12, vídeo pelo Instagram) |
| Toda a página | começa sempre pelo início ao voltar | por dizer |

### V16 · 8/12/2026 · a página deixa de saltar dentro do Instagram

- **Publicada no ensaio:** 8/12/2026, à 01h37, com o «Lança» do Diogo: deploy n.º 54 (o n.º 53 foi o ensaio a seco), commit `e42f921`, **etiqueta `novo-v16`**; mudaram só `versao.json`, `assets/css/site.css` e `assets/js/site.js`; bateria local e «Capturas» n.º 126 verdes (Chromium e WebKit). O Diogo mandou seguir sem esperar pelo olho dele.
- **Publicada no endereço a sério (`montecasabranca.pt`):** 8/12/2026, à 01h39, com as palavras do Diogo «Lança quando acabar e passa logo para live»: deploy n.º 56 (o n.º 55 foi o ensaio a seco), commit `104b68b` (`site/` igual ao de `e42f921`), **etiqueta `raiz-v16`**; os mesmos três ficheiros; HTTP 200 à primeira; «Verificar o site (só lê)» n.º 19 verde.
- **Porquê:** vídeo do Diogo de 8/12/2026, 01h05, com o site aberto a partir do Instagram: «Tens de rever de novo. Via instagram aparece assim». No vídeo, ao descer, a página salta para trás (de «Sem pressa» volta a «O melhor lugar é cá fora»), cada vez que a barra de cima do Instagram encolhe ou volta.
- **Causa (medida no vídeo, quadro a quadro):** o browser de dentro do Instagram muda a altura do ecrã quando a barra dele encolhe; a capa, o cartaz e as fotografias grandes tinham a altura presa à do ecrã e mudavam com ela, empurrando tudo o que está por baixo. A fotografia da capa, essa, anda certa (três quartos do que a página anda, sem saltos).
- **O que mudou:** o `site.js` mede a altura do ecrã uma vez (`ecraFixo()`, variável `--ecra`) e só volta a medir se a largura mudar (rodar o telemóvel); a folha de estilos usa essa altura na capa, no cartaz e nas fotografias grandes (`html.ecra-fixo …`). No computador com rato fica como estava. Nada muda no que se vê.

| Parte | O que mudou | O que o Diogo achou |
|---|---|---|
| Toda a página | deixa de saltar quando a barra do Instagram (ou de outra aplicação) encolhe | por dizer |

### V15 · 8/12/2026 · a fotografia da capa colada à rolagem (sem arrastar no iPhone)

- **Publicada no ensaio:** 8/12/2026, às 00h26: deploy do site n.º 50 (o n.º 49 foi o ensaio a seco), commit `c5237ad`, **etiqueta `novo-v15`**; mudaram só `versao.json`, `assets/css/site.css` e `assets/js/site.js`; «Capturas» n.º 122 verde (Chromium e WebKit). O Diogo viu no iPhone, em `novo.`: «O novo está ok. Não salta».
- **Publicada no endereço a sério (`montecasabranca.pt`):** 8/12/2026, às 00h50, com o «Sim» do Diogo a «Levo a versão 15 para montecasabranca.pt?»: deploy n.º 52 (o n.º 51 foi o ensaio a seco), commit `7f7afbc` (`site/` igual ao de `c5237ad`), **etiqueta `raiz-v15`**; os mesmos três ficheiros; HTTP 200 à primeira. «Verificar o site (só lê)» n.º 18: página em 0,8 s, `/en/` em 0,5 s, 312 fotografias a responder, calendário e conta a virem da app, certificado válido até 7/3/2027.
- **Porquê:** vídeo do Diogo de 8/12/2026, à meia-noite, já em `montecasabranca.pt`: «Tens de ver este bug. A primeira foto, a mais
  importante, arrasta ao deslizar». No vídeo, ao rolar a capa, a fotografia vai aos solavancos e fica atrasada em relação à página.
- **Causa:** o efeito «a fotografia fica para trás» (um quarto da rolagem; V2, reposto na V4 a pedido dele) era feito pelo
  `site.js` a cada aviso de rolagem; o iPhone entrega esses avisos atrasados enquanto a página desliza.
- **O que mudou (parte 1, a capa; nada mais):** onde o browser tem animações ligadas à rolagem (Safari 26, Chrome 115+), é a folha
  de estilos que move a fotografia (`.hero-fundo`, `@keyframes capa-fica`, `animation-timeline: scroll()`), colada ao dedo; o
  `site.js` deixa de mexer na capa nesses browsers e continua a fazê-lo nos antigos. O efeito e a velocidade são os mesmos; no
  computador com rato a fotografia continua presa ao ecrã; com «reduzir movimento» não há efeito, como antes.
- **O que não se consegue ver daqui:** um iPhone a sério; a prova é o telemóvel do Diogo no ensaio.

| Parte | O que mudou | O que o Diogo achou |
|---|---|---|
| 1 · Capa | a fotografia fica para trás pela folha de estilos, colada à rolagem | «O novo está ok. Não salta» (ensaio, 8/12) · «Parece ok agora» (montecasabranca.pt, 8/12, 01h, com vídeo) |

### V14 · 7/12/2026 · os termos de pesquisa só no que as máquinas leem; a página que se vê não muda

- **Publicada no ensaio:** 7/12/2026, às 22h15 (hora de Lisboa): deploy do site n.º 46 (o n.º 45 foi o ensaio a seco; o n.º 44, de
  manhã, também), commit `0ad9ee4` (o `site/` é o do commit `a03f29a`), **etiqueta `novo-v14`**. É a que está no ar em `novo.`, em
  português e em inglês. Face à V13 mudaram de conteúdo 6 ficheiros (`conteudo.php`, `conteudo.en.php`, `index.php`, `llms.txt`,
  `versao.json`, `inc/factos.php`); nada entrou nem saiu; 77 735 732 bytes, iguais ao byte à pasta `site/` (367 ficheiros); a
  lista do envio foi igual à do ensaio. Testes «Capturas» n.º 110 (a bateria inteira, em Chromium e em WebKit) e n.º 112 (o
  commit enviado) verdes. Veio com o «Lança» do Diogo de 7/12 (22h08), escrito por baixo da captura da app com os dois SQL
  aplicados.
- **Verificação depois do envio:** HTTP 200 à primeira; mostra «Ensaio · versão 14 · 07/12/2026»; fora dos motores de busca nas
  duas línguas; **«a app aceita a chave do site e já guarda pedidos»**; o calendário e a conta vêm da app. «Verificar o site (só
  lê)», corrida n.º 14: página portuguesa em 1,0 s (196 776 bytes) e inglesa em 1,0 s (201 112 bytes), a apontarem uma para a
  outra; o que só as máquinas leem está na cabeça das duas páginas e não está no que se vê; `llms.txt` com as pesquisas nas duas
  línguas; as 312 fotografias respondem todas; previsão, conta, calendário e médias em cerca de 0,5 s cada; certificado do ensaio
  válido até 6/2/2027.
- **O pedido de ensaio de ponta a ponta** (workflow «Pedido de ensaio (escreve na app)», corrida n.º 1, 7/12 às 22h19, feito ao
  `novo.`): duas noites livres escolhidas pelo calendário que vem da app (16 → 18/fev/2027, 2 pessoas), a conta pedida ao site
  (680 €, a vir da app) e o pedido feito como o formulário faz. O site respondeu «Recebemos o vosso pedido para 16–18/fev/2027
  (n.º 1). O Diogo responde em breve por WhatsApp ou email.» **O pedido entrou na app com o n.º 1**: está em Avisos → «Pedidos do
  site», com o nome «ENSAIO do site (podes ignorar)», e desfaz-se com «Ignorar». O aviso no telemóvel fica em fila até às 8h (a
  app cala os avisos das 22h às 8h). É o primeiro pedido que alguma vez entrou na app pelo site.
- **Na pasta do endereço a sério (`montecasabranca.pt`), pela primeira vez:** 7/12/2026, às 22h22: deploy do site n.º 48 (o
  n.º 47 foi o ensaio a seco), com a confirmação escrita no campo `confirmar_raiz`, o mesmo commit `0ad9ee4`, **etiqueta
  `raiz-v14`**. A pasta só tinha a página de espera do painel (`index.html`, 691 bytes, de 5/8/2026): ficou onde estava, sem
  efeito, e com cópia em `cache/antes-do-site-20261207-222228/`. Entraram os 367 ficheiros do site, em 16 pastas; nada foi
  apagado. O `config.php` foi escrito pelo envio (com o calendário de exemplo desligado) e a chave dos pedidos foi lida da app
  dentro do servidor. **O público ainda não vê nada:** o endereço continua a apontar para a máquina antiga (81.88.53.38), a do
  salto para o Linktree; mudar o registo no painel da Amen é do Diogo. Enviado ao abrigo da resposta n.º 6 do Diogo de 6/12
  («Podes avançar quando estiver pronto. Não é necessário esperar.») e do que lhe disse de manhã («a seguir levo o site para a
  pasta do endereço a sério e digo-te o passo da Amen»), com a cadeia completa: app enviada, SQL aplicados, chave ligada, pedido
  de ensaio dentro da app.
- **Verificação da pasta do endereço a sério** (pedida diretamente à máquina do alojamento, 213.158.93.89, sem validar o
  certificado, que ainda não existe para esse nome): HTTP 200 à primeira; sem a linha do ensaio, sem `noindex` e sem o cabeçalho
  `X-Robots-Tag`; `robots.txt` a deixar entrar e a apontar o `sitemap.xml`; `sitemap.xml` e `llms.txt` a responder; endereço
  canónico `https://montecasabranca.pt/`; quem escreve `http://` ou `www.` vai dar a `https://montecasabranca.pt/` (o `www` com
  o caminho inteiro, por 301); calendário a sério (não o de exemplo) e conta, os dois a virem da app; «a app aceita a chave do
  site e já guarda pedidos»; página portuguesa em 0,5 s (196 451 bytes) e inglesa em 0,6 s (200 773 bytes); as 312 fotografias
  respondem todas; o contador a postos e a escrever. «Verificar o site (só lê)», corrida n.º 15.
- **De onde vem:** as palavras do Diogo de 7/12/2026 (manhã), depois de ler o teste de captação pelos assistentes e as minhas
  perguntas: «Não estou a perceber as tuas perguntas de alteração. Queres alterar o site? Depois de meses atrás da versão final?
  Não vai acontecer. Deixa em off ou escondido os termos que precisam ser inseridos para serem encontrados pelo llm. Inclui casa
  para 8-10 pessoas. Da para fazer este tipo de associação? Preciso que a das a entre em pesquisas ou por localização, ou seja
  quando alguém está a passar na zona ou quando procura para ir a Évora. Este é um processo de pesquisa portanto» («a das a» = «a
  casa»). Fica como regra: **a página que se vê é a versão final; o que for para os motores de busca e os assistentes vai onde
  não se vê.** A pergunta «Onde fica o Monte?», que eu tinha proposto para «Antes de chegar», não entra.
- **O que se vê de diferente na página: nada.** Provado antes de publicar: a página da V13 (commit `c44f6c8`) e a da V14, abertas
  lado a lado no computador de testes, em português e em inglês, a 390 e a 1280 de largura, têm os mesmos 197 textos, as mesmas
  462 descrições e rótulos, as mesmas 281 fotografias, as mesmas 40 ligações, as mesmas 15 listas de fotografias em grande, os
  mesmos textos do `site.js` e o mesmo número de elementos (1 738). A única linha diferente é a do ensaio («Ensaio · versão 14»).
  Ferramentas novas, para repetir a prova em qualquer versão: `demo/ferramentas/site/versao/o-que-se-ve.cjs` (põe por escrito
  tudo o que se vê numa página) e `comparar-o-que-se-ve.py` (compara duas).

| N.º | Parte | O que mudou | O que o Diogo achou |
|---|---|---|---|
| — | Toda a página | Nada à vista. | por dizer |

- **O que mudou, e só as máquinas leem** (a cabeça do HTML e o `llms.txt`; os textos estão em `site/conteudo.php` e
  `site/conteudo.en.php` → `'schema'`, e lado a lado em `docs/integracao-app/2026-12-07_o_que_as_maquinas_leem.md`):
  1. **A casa, nos dados estruturados:** uma descrição comprida, com Montemor-o-Novo, o distrito de Évora, o Alentejo, as
     distâncias (3 km do centro, 25 minutos de Évora, 1 hora de Lisboa), a Estrada Nacional 2, a A6 e a Ecopista do Montado, e para
     que serve (base para visitar Évora, fim de semana a partir de Lisboa, paragem de duas noites na N2); o **distrito («Évora»)
     na morada** (estava «Alentejo»); onde a casa está (Montemor-o-Novo → Distrito de Évora → Alentejo); o mapa; as cinco
     distâncias da página, uma a uma, e os acessos.
  2. **A página, nos dados estruturados (bloco novo):** de que casa fala; de que lugares fala (doze: Évora, Montemor-o-Novo, o
     distrito, o Alentejo, Lisboa, a N2, a A6, a ecopista, o castelo de Montemor-o-Novo, o templo romano de Évora, Alqueva e
     Comporta), com a página de referência de cada um quando foi possível conferi-la; e **as pesquisas a que a casa responde**
     (treze em português, doze em inglês: «casa com piscina perto de Évora», «onde ficar entre Lisboa e Évora», «onde ficar na
     Estrada Nacional 2», «casa para grupos de 8 a 10 pessoas (camas para 8)»…).
  3. **A localização da página:** quatro etiquetas na cabeça (o código do distrito de Évora, «Montemor-o-Novo, Évora, Alentejo» e
     as coordenadas da casa).
  4. **O `llms.txt`:** uma secção nova, «Para quem procura» (e «If you are looking for», em inglês), com sete pesquisas e a
     resposta verdadeira a cada uma: casa perto de Évora para um grupo · casa para 8 a 10 pessoas · onde ficar em
     Montemor-o-Novo · entre Lisboa e Évora, ou a caminho de Évora · uma paragem na N2 · casa com piscina que aceita animais ·
     fim de semana perto de Lisboa.
- **«Casa para 8-10 pessoas»:** dá para fazer a associação, com uma regra. A lotação continua a ser a dos factos (**camas para
  8**; nos dados da casa, 8). «8 a 10 pessoas» entra como termo de pesquisa e vai **sempre ao lado de «camas para 8»** (e «berço a
  pedido»), para um assistente não responder a ninguém que a casa leva dez. Nenhuma frase promete 9 ou 10 pessoas. Se o Diogo
  aceitar mesmo 9 ou 10 pessoas, muda-se `inc/factos.php` e as frases, e passa a dizer-se.
- **O que não se fez, e porquê:** texto escondido dentro da página (letras invisíveis ou blocos fora do ecrã): os motores de
  busca tratam-no como fraude e podem tirar o site dos resultados · a etiqueta antiga de palavras-chave (`meta keywords`): o
  Google ignora-a e o Bing desconfia dela · perguntas a mais nos dados das perguntas (`FAQPage`): só podem lá estar as que se
  leem na página · o título e a descrição que aparecem no Google ficam os da V13 · as descrições das fotografias não mudam (leem-se
  ao abrir a fotografia em grande, logo são página).
- **Factos novos, de geografia pública** (conferidos a 7/12 pelas páginas da Wikipédia, através da pesquisa; escritos no
  `FACTOS.md`, secção 5): Montemor-o-Novo é um concelho do **distrito de Évora** · fica na **A6**, a autoestrada entre Lisboa e
  Évora (Marateca–Caia). Nada disto diz a que distância a casa fica da saída da autoestrada.
- **Decisões minhas, ditas ao Diogo:** os textos escondidos (estão todos no documento, nas duas línguas) · a regra do «8 a 10» ·
  o distrito na morada dos dados · «villa» nas pesquisas em inglês (é a palavra por que se procura lá fora; na página não aparece).
- **O inglês:** a página inglesa também não muda à vista; os dados para as máquinas têm o mesmo em inglês. O Word que o Diogo tem
  para rever não muda de números (estes textos não são da página).
- **Testes:** `demo/ferramentas/site/conferir-maquinas.php` (novo, na bateria): falha se faltarem os termos na cabeça de uma das
  páginas ou no `llms.txt`; se a lotação deixar de ser a dos factos; se «8 a 10» aparecer sem «camas para 8» ou alguma frase
  prometer 9 ou 10 pessoas; se as perguntas dadas aos motores de busca não forem as da página; se um dos termos novos aparecer no
  corpo da página; ou se houver texto escondido dentro dela. Provado com cinco erros postos de propósito numa cópia (falhou nos
  cinco). A verificação do servidor («Verificar o site (só lê)») passa a avisar se os dados não estiverem lá.
- **Capturas:** `docs/versoes/v14/` e `v14/en/` (iguais às da V13, como tem de ser; só muda o número no rodapé do ensaio).
- **O que isto faz e o que não faz:** ajuda as máquinas a ligar a casa a Évora, a Montemor-o-Novo e aos grupos de 8. Só conta
  quando o site estiver no endereço a sério (o `novo.` está fora dos motores de busca). E quem «está a passar na zona» procura
  sobretudo no mapa do telemóvel: aí manda a ficha do Google, não o site (o texto para a ficha está no mesmo documento, pronto a
  colar).

### V13 · 7/12/2026 · o contador sem se anunciar na página, e «Évora» no que os motores de busca leem

- **Publicada:** 7/12/2026, às 07h55 (hora de Lisboa): deploy do site n.º 43 (o n.º 42 foi o ensaio a seco), commit `c44f6c8`,
  **etiqueta `novo-v13`**. **Esteve no ar em `novo.` a 7/12/2026, das 07h55 às 22h15** (seguiu-se a versão 14), em português e em inglês. Face à V12 mudaram de conteúdo 5 ficheiros
  (`conteudo.php`, `conteudo.en.php`, `llms.txt`, `versao.json`, `partes/contactos.php`); nada entrou nem saiu; 77 721 415 bytes,
  iguais ao byte à pasta `site/` (367 ficheiros); a lista do envio foi igual à do ensaio. Testes «Capturas» n.º 108 verdes em
  Chromium e em WebKit.
- **Verificação depois do envio:** HTTP 200 à primeira; mostra «Ensaio · versão 13 · 07/12/2026»; fora dos motores de busca nas
  duas línguas; a página já não fala do contador; o contador continua a postos e a escrever no servidor. **O envio ligou o site à
  app:** «a chave da app ficou escrita no config.php do site». E disse o que falta: «a app aceita a chave mas AINDA NÃO GUARDA
  PEDIDOS (HTTP 503)», isto é, **os dois SQL da app ainda não foram aplicados** (… → Dados técnicos → Versão → «Aplicar 2
  ficheiros», do Diogo); até lá os pedidos do site seguem por email, como antes, e os totais do contador ficam guardados no site
  à espera. «Verificar o site (só lê)», corrida n.º 13: página portuguesa em 0,9 s e inglesa em 0,9 s, a apontarem uma para a
  outra; «a página não anuncia o contador (peça escondida) OK»; **as 312 fotografias respondem todas**; o calendário e a conta vêm
  da app; previsão, conta, calendário e médias do tempo em cerca de 0,3 s cada; certificado válido até 6/2/2027.
- **De onde vem:** a resposta do Diogo de 7/12/2026 (00h26) à pergunta «a linha do rodapé fica?»: «O contador de visitas não é
  para ficar online. É um elemento técnico oculto que dará informações de kpi à app · Fazer o teste de captação pelas lmm de
  pesquisa por locais e Montemor e Évora · Mantém a versão demo ainda ativa para poder comparar. · Lança».
- **O que se vê de diferente na página:**

| N.º | Parte | O que mudou | O que o Diogo achou |
|---|---|---|---|
| 9 | Contactos e rodapé | Saiu a linha «Este site não usa cookies. As visitas contam-se sem identificar ninguém.» (e a inglesa). A letra pequena volta a ser a firma, o NIF e a morada, e por baixo a ligação para a outra língua. O contador continua a contar, escondido. | por dizer |

- **O que mudou e não se vê na página (vê-se no separador do browser, nos resultados dos motores de busca e quando se partilha a
  ligação numa mensagem):**
  1. **O título da página portuguesa:** «Monte Casa Branca · Casa inteira com piscina em Montemor-o-Novo, perto de Évora» (era
     «Monte Casa Branca · Casa inteira no Alentejo, Montemor-o-Novo»).
  2. **A descrição da página portuguesa:** «Uma casa inteira no Alentejo: 4 quartos, até 8 pessoas, piscina 10 × 5 m, animais
     bem-vindos. Em Montemor-o-Novo, a 25 minutos de Évora e a 1 h de Lisboa.» (era «Uma casa inteira no Alentejo: 4 quartos, até
     8 pessoas, piscina 10 × 5 m. Montemor-o-Novo, a 1 h de Lisboa.»). É também a descrição que vai nos dados para os motores de
     busca (JSON-LD).
  3. **O `llms.txt` em português** passou a dizer o mesmo que o inglês já dizia: «a 25 minutos de Évora» logo na primeira linha,
     e Comporta (50 minutos) e Alqueva (1 hora) na linha «À volta».
  O porquê está no teste de captação de 7/12 (`docs/integracao-app/2026-12-07_teste_captacao_llm_linha_de_base.md`): em
  português, quem pergunta por «casa para 8 com piscina perto de Évora» ou «em Montemor-o-Novo» não encontra hoje nenhuma página
  que diga tudo de uma vez, e a página portuguesa do Monte não dizia «Évora» no sítio que os motores de busca leem primeiro. As
  palavras são as da decisão do Diogo de 25/10/2026 (Évora, Alentejo, Montemor-o-Novo, «a 1 h de Lisboa»). A página inglesa já
  as tinha e não mudou.
- **O contador não mudou:** continua sem cookies, sem guardar o IP nem a identificação do browser, sem serviços de fora, e a
  entregar à app só os totais de cada dia (… → KPI → Site). Deixou só de se anunciar na página.
- **Decisões minhas, ditas ao Diogo:** a linha saiu inteira (também a frase dos cookies, que só lá estava por causa do contador) ·
  o título e a descrição novos da página portuguesa (voltam atrás numa linha, se ele preferir os de antes).
- **O inglês:** saiu a linha inglesa do rodapé; o resto fica como está («deixar inglês como está agora», 6/12). O Word que o Diogo
  tem para rever não muda de números.
- **Testes:** a bateria passa a falhar se a página voltar a falar do contador ou de cookies (`testar-site.sh` e, em cada motor,
  `medida.cjs`); confere o título, a descrição e o `llms.txt` novos. A verificação do servidor («Verificar o site (só lê)»)
  avisa se a linha voltar.
- **Fora da página, no envio:** a conferência da chave que liga o site à app passou a dizer também se a app já guarda pedidos
  (isto é, se o SQL da app já foi aplicado): `demo/ferramentas/site/chave-da-app.php`.
- **Capturas:** `docs/versoes/v13/` (a página portuguesa) e `docs/versoes/v13/en/` (a inglesa).

### V12 · 7/12/2026 · para o endereço a sério: letras do próprio site, NIF e privacidade, pedidos a entrarem na app e o contador de visitas

- **Publicada:** 7/12/2026, às 00h14 (hora de Lisboa): deploy do site n.º 41 (o n.º 40 foi o ensaio a seco), commit `5a850a4`,
  **etiqueta `novo-v12`**. **Esteve no ar em `novo.` a 7/12/2026, das 00h14 às 07h55** (seguiu-se a versão 13), em português e em inglês. Enviada ao abrigo da resposta n.º 6 do Diogo de
  6/12 («Podes avançar quando estiver pronto. Não é necessário esperar.»). Face à V11 mudaram de conteúdo 12 ficheiros
  (`.htaccess`, `conteudo.php`, `conteudo.en.php`, `index.php`, `versao.json`, `api/prereserva.php`, `assets/css/site.css`,
  `assets/js/site.js`, `inc/factos.php`, `inc/util.php`, `partes/contactos.php`, `partes/dock.php`), entraram 12 (`api/medir.php`,
  `inc/medida.php` e a pasta `assets/fontes/` com as oito letras e as duas licenças) e não saiu nenhum; 77 720 255 bytes, iguais ao
  byte à pasta `site/`; a lista do envio foi igual à do ensaio. Testes «Capturas» n.º 105 (`c9bb7f3`, o último commit que mexeu em
  `site/`) verdes em Chromium e em WebKit; a n.º 106 (`5a850a4`) ficou verde em 20 segundos, por o conteúdo já ter passado.
- **Verificação depois do envio:** HTTP 200 à primeira; mostra «Ensaio · versão 12 · 07/12/2026»; fora dos motores de busca nas duas
  línguas; o `config.php` do servidor ficou como estava; a página já não pede nada ao Google Fonts e as letras respondem
  (`font/woff2`, guardadas um ano); NIF e linha da privacidade no sítio; o contador a postos e **a escrever no servidor**; o servidor
  vê o endereço de quem visita diretamente (`X-Mcb-Rede: direta`). **O site ainda não está ligado à app** (as portas dela esperam o
  «Lança» do Diogo na app): o calendário é o de exemplo, a conta é a do site e os pedidos seguem por email, como na versão 11; o
  passo da chave disse «a app ainda não tem a chave». «Verificar o site (só lê)», corrida n.º 11: página portuguesa em 1,4 s e
  inglesa em 0,9 s, a apontarem uma para a outra; **as 312 fotografias respondem todas**; nada de cookies; `cache/medida/`,
  `cache/pedidos.log`, `inc/medida.php` e `config.php*` não se servem (403); previsão, conta, calendário e médias do tempo em cerca de
  0,5 s cada; certificado válido até 6/2/2027; o arquivo do Open-Meteo responde (1 826 dias).
- **O que se seguiu:** o «Lança» da app veio às 00h26 (envio da app n.º 161, às 00h28) e o ensaio passou logo a receber da app
  o calendário e a conta («Verificar o site (só lê)» n.º 12). O envio da versão 13 ligou a chave. Falta o Diogo aplicar os dois
  SQL na app e, depois, a prova de um pedido de ponta a ponta (workflow «Pedido de ensaio (escreve na app)»).
- **De onde vem:** as respostas do Diogo de 6/12/2026 à lista «o que falta decidir para entrar em live»
  (`docs/integracao-app/2026-12-06_live_o_que_falta.md`, secção 9): «1. Sim» (ligar o site à app antes do live) · «2. O Linktree
  vai desaparecer depois deste processo. Pode co-existir mas depois é para acabar» · «3. NIF sim. Linha da privacidade sim. Ando
  livro de reclamações online deixa preparado mas não vamos colocar. Preciso perceber melhor se faz sentido.» · «4. Sim está
  confirmado.» (as fotografias) · «5. Ok» (repositório privado) · «6. Podes avançar quando estiver pronto. Não é necessário
  esperar.» · «7. Colocar um contador de leeds do site. Quem vê, de onde, por onde, tempo de permanecia e outras kpi que
  usualmente os especialistas querem ver num site. E coloca na app um novo kpi para medir o site».
- **O que se vê de diferente na página (pouco, de propósito):**

| N.º | Parte | O que mudou | O que o Diogo achou |
|---|---|---|---|
| 9 | Contactos e rodapé | Na letra pequena: «Ângulos Castiços, Unipessoal Lda · **NIF 516499769** · a morada» e, por baixo, uma linha nova: «Este site não usa cookies. As visitas contam-se sem identificar ninguém.» O Livro de Reclamações está preparado e **desligado** (não aparece). | A linha nova não fica: «O contador de visitas não é para ficar online. É um elemento técnico oculto que dará informações de kpi à app» (7/12). Saiu na versão 13. |
| 11 | O painel das datas | Por baixo dos botões do pedido, a **linha da privacidade**: «Os vossos contactos servem só para vos respondermos. Não os passamos a ninguém e apagamo-los quando pedirem.» Um pedido aceite passa a responder «Recebemos o vosso pedido para … (n.º N). O Diogo responde em breve por WhatsApp ou email.» (é a app que o diz). | por dizer |
| toda a página | As letras | São as mesmas (Playfair Display e Source Sans 3), mas servidas pelo próprio site: a página deixa de pedir seja o que for ao Google e as letras aparecem mais depressa. | por dizer |

- **O que mudou e não se vê:**
  1. **Os pedidos de datas entram na app.** O site entrega cada pedido à porta dos pedidos da app (#191): fica em Avisos →
     «Pedidos do site», com aviso no telemóvel. Um pedido não é uma reserva nem segura datas (decisão escrita no contrato das
     portas, v1.1). Se a app não responder, ou recusar a chave, o pedido não se perde: fica anotado no site com o motivo e segue por
     email para o `geral@`. O calendário e a conta passam a vir da app logo que as portas dela estejam instaladas (#189 e #190);
     até lá, tudo como na versão 11.
  2. **A chave que liga o site à app nunca passa por ninguém.** Nasce na app; o envio do site vai lê-la ao servidor e escreve-a
     na configuração do site (`demo/ferramentas/site/chave-da-app.php`, mandado pelo passo «A chave dos pedidos» do
     `deploy-site.yml`). Não está no GitHub, não aparece em registos e ninguém a copia à mão.
  3. **O contador do site** (`inc/medida.php`, `api/medir.php`, bloco «Medição» do `site.js`): sem cookies, sem nada guardado no
     aparelho de quem visita e sem serviços de fora. Conta as visitas e os visitantes, de onde vêm (pesquisa, redes, assistentes
     de IA, Linktree, direto, campanhas marcadas no endereço), o país (pelo fuso horário do browser, não pelo IP), o aparelho,
     por onde passam na página, até onde descem, quanto tempo ficam, e o caminho até ao pedido (abrir as datas → ver um valor →
     pedir; toques no WhatsApp, no email e no telefone; que meses procuram). O IP e a identificação do browser não ficam escritos;
     o número de visitante só vale um dia (e é feito com o endereço certo mesmo quando o pedido chega por uma máquina
     intermédia do alojamento: `inc/util.php` → `mcb_ip()`). Os robôs (Google, Bing, ChatGPT, Claude, Perplexity, pré-visualizações do WhatsApp…)
     contam-se à parte, pelo nome. De hora a hora os totais (só números) seguem para a app, onde o Diogo os vê em … → KPI → Site.
     Quem pede ao browser para não ser seguido não é contado. **Para um aparelho deixar de contar (os do Diogo): abrir uma vez o
     site com `?medir=nao` no fim do endereço.** Desenho e razões em `docs/integracao-app/2026-12-06_contador_do_site.md`.
  4. **`www.` vai para o endereço sem www** (301, com o caminho inteiro), para o site ter um só endereço; os ficheiros de
     configuração ficam todos fechados; as letras guardam-se um ano no browser (`.htaccess`).
- **Decisões minhas, ditas ao Diogo:** a linha «sem cookies» no rodapé (não foi pedida; é a forma honesta de dizer que há um
  contador) · o texto das duas linhas de privacidade, a confirmar com quem o aconselha · «Tax no. (NIF)» na página inglesa · o
  contador respeita quem pede para não ser seguido (perde-se uma pequena parte das visitas).
- **O inglês:** três linhas novas (o NIF, a privacidade do pedido e a linha «sem cookies»), escritas por mim; estão em
  `docs/conteudos/2026-12-07_ingles_linhas_novas_v12.md`, fora do Word que o Diogo tem para rever (os números das linhas desse Word
  não mudam).
- **Testes novos:** o `.htaccess` provado num Apache a sério (`provar-htaccess.sh`, 36 verificações) · o contador com visitas
  inventadas e os totais conferidos um a um (`provar-medida.php`, 130 verificações, incluindo o endereço de quem visita quando o pedido chega por uma máquina intermédia do alojamento) · a versão 12 na página a correr, em cada
  motor (`medida.cjs`: nada pedido a outros sítios, as letras chegam, NIF e linhas da privacidade nas duas línguas, sem cookies
  nem nada guardado, o que o contador regista bate com o que se fez e não tem nada que identifique, os robôs à parte, os totais a
  saírem para a app) · um pedido que a app não consegue receber fica anotado no site.
- **Capturas:** `docs/versoes/v12/` (a página portuguesa) e `docs/versoes/v12/en/` (a inglesa).

### V11 · 6/12/2026 · as três notas do Diogo sobre a versão 10

- **Publicada:** 6/12/2026, às 20h09 (hora de Lisboa), com o «Lança» do Diogo desse dia: deploy do site n.º 38 (o n.º 37 foi o
  ensaio a seco), commit `577a603`, **etiqueta `novo-v11`**. **Esteve no ar em `novo.` de 6/12 a 7/12/2026** (até à versão 12), em português
  (`novo.montecasabranca.pt`) e em inglês (`novo.montecasabranca.pt/en/`). Face à V10 mudaram de conteúdo só 2 ficheiros
  (`conteudo.php` e `versao.json`); nada entrou nem saiu; 77 488 695 bytes; a lista do envio foi igual à do ensaio. Testes
  «Capturas» n.º 98 (`577a603`) verdes à primeira no Chromium e no WebKit.
- **Verificação depois do envio:** a página responde (HTTP 200 à primeira) e mostra «Ensaio · versão 11 · 06/12/2026»; continua
  fora dos motores de busca, nas duas línguas (`noindex` e `robots.txt` de bloqueio); o `config.php` do servidor ficou como
  estava; a página inglesa responde em inglês e o ficheiro das palavras inglesas não se serve (HTTP 403). «Verificar o site (só
  lê)», corrida n.º 10: a página portuguesa em 1,06 s (191 986 bytes) e a inglesa em 0,67 s (196 471 bytes), cada uma a apontar
  para a outra, sem ligações para as plataformas; **as 312 fotografias da página existem no servidor** (156, cada uma nos dois
  tamanhos); a conta responde em inglês à página inglesa; previsão, conta, calendário e médias do tempo em cerca de 0,3 s cada;
  o arquivo do Open-Meteo responde (1 826 dias, sem valores em falta).
- **«Versão final» e «Lança»:** lido como sempre, publicar no ensaio (`novo.`). Passar para `montecasabranca.pt` é outro passo,
  que não se faz sem o Diogo o dizer: no ensaio o calendário é de exemplo e os pedidos de datas ainda não entram na app.
- **De onde vem:** a 6/12, com a V10 no iPhone, o Diogo mandou três notas e quatro capturas
  (`docs/integracao-app/revisao-2026-12-06/`) e, no fim: «Estão todas. Vamos avançar com a versão final em pt e deixar inglês
  como está agora. Lanca». Registo, nota a nota, com as palavras dele: `docs/integracao-app/2026-12-06_notas_do_diogo_v10.md`.
- **O que mudou, nota a nota:**
  1. **«A foto com os sofás e a outra têm de fazer parte das 2 primeiras que aparecem sempre no separador por dentro … Retira de
     outras zonas se estiver em duplicado. Ou seja, o que fizemos com as da piscina fazemos com esta agora.»** Em «Por dentro», a
     sala com as poltronas e a mesa ao fundo e a bancada da cozinha por baixo das vigas abrem sempre a faixa, por esta ordem; as
     outras onze vêm depois, por ordem diferente em cada visita (`conteudo.php` → «Por dentro» → `'frente' => 2`). A dos sofás
     saiu da fila do fecho, que fica com 35 (as cinco da piscina à frente e 30 ao acaso).
  2. **«A foto grande do sem pressa está muito parecida com a foto grande do por fora. Que outras sugestões tens aqui?»** Viu
     quatro opções lado a lado, no telemóvel e no computador, e escolheu a da mesa posta ao pôr do sol. É agora a fotografia
     grande de «Sem pressa»; saiu da faixa do capítulo, onde era a primeira (a faixa fica com dez e abre com os dois copos à
     sombra do alpendre). A que lá estava, o alpendre com o mesmo pinheiro da de «Por fora», fica só na galeria.
  3. **«A pergunta sobre animais passa para podemos levar os nossos animais?»** A pergunta é agora «Podemos levar os nossos
     animais?»; a resposta continua a ser a que ele escolheu a 3/12.
- **O inglês fica como estava** («deixar inglês como está agora»): o ficheiro das palavras inglesas não foi tocado. A página
  inglesa acompanha só as fotografias, que são as mesmas nas duas línguas; a pergunta dos animais já era «Can we bring our
  pets?».
- **Onde está:** só `conteudo.php` («Por dentro»: `'frente'` e as duas à frente · «Sem pressa»: `banda` e a faixa · `regua` sem
  a dos sofás · `perguntas`) e `versao.json`. O código da página não mudou: o `'frente'` da versão 10 já servia qualquer capítulo.
- **Testes novos:** o cenário das capturas confere, em três visitas, que as duas primeiras de «Por dentro» são sempre a dos sofás
  e a da bancada, que as outras mudam de ordem e que a dos sofás já não está na fila do fecho; a bateria falha se a pergunta
  dos animais voltar à antiga, se a resposta deixar de ser a opção C, se a pergunta inglesa mudar ou se a fotografia grande de
  «Sem pressa» deixar de ser a mesa ao pôr do sol.
- **Para ele ver por olho:** a fotografia grande de «Por dentro» (o salão visto pelas portas abertas) e a dos sofás, que fica
  logo por baixo, mostram a mesma sala, uma de fora e outra de dentro.
- **Capturas:** `docs/versoes/v11/` (a página portuguesa) e `docs/versoes/v11/en/` (a inglesa).
- **Ordem da página:** a mesma da V10.

| Parte | O que mudou face à V10 | O que o Diogo achou |
|---|---|---|
| 1 Capa | Igual | por dizer |
| 2 A casa | Igual | por dizer |
| 3 Os espaços | «Sem pressa»: a fotografia grande é a mesa posta ao pôr do sol; a faixa tem dez e abre com os dois copos à sombra. «Por dentro»: a dos sofás e a da bancada da cozinha sempre nas duas primeiras, as outras onze ao acaso | por dizer |
| 4 Fecho e régua | Sem a fotografia dos sofás (passou para «Por dentro»): 35 fotografias | por dizer |
| 5 Montemor, N2 e onde estamos | Igual | por dizer |
| 6 A galeria | Igual | por dizer |
| 7 Antes de chegar | A pergunta dos animais passa a «Podemos levar os nossos animais?» | por dizer |
| 8 Quem já ficou | Igual | por dizer |
| 9 Contactos e rodapé | Igual (no ensaio, «Ensaio · versão 11 · 6/12/2026») | por dizer |
| 10 Menu completo | Igual | por dizer |
| 11 Painel das datas | Igual | por dizer |
| 12 Barra de baixo | Igual | por dizer |
| A página em inglês | As mesmas fotografias nos mesmos sítios; os textos não mudam | por dizer |

### V10 · 3/12/2026 · as oito notas do Diogo sobre a versão 9 e o site em inglês

- **Publicada:** 3/12/2026, às 09h17 (hora de Lisboa), com o «Lança» do Diogo dessa manhã: deploy do site n.º 36 (o n.º 35 foi o
  ensaio a seco), commit `1ffdb52`, **etiqueta `novo-v10`**. Esteve no ar em `novo.` de 3/12 a 6/12/2026, em português e em
  inglês (`/en/`); foi a primeira versão com a página inglesa. Face à V9 mudaram de conteúdo 20 ficheiros
  (`.htaccess`, `conteudo.php`, `index.php`, `llms.txt`, `sitemap.xml`, `versao.json`, `api/prereserva.php`, `api/tarifa.php`,
  `assets/css/site.css`, `assets/js/site.js`, `inc/tarifas.php`, `inc/util.php` e oito partes: `avaliacoes`, `contactos`, `dock`,
  `galeria`, `inicio`, `momentos`, `nacional2`, `regua`), entraram `conteudo.en.php` e a pasta `en/` com o `index.php`, e saíram
  as duas fotografias da trincheira da ecopista; 77 487 289 bytes; a lista do envio foi igual à do ensaio. Testes «Capturas»
  n.º 96 (`1ffdb52`) verdes no Chromium e no WebKit. (Antes das respostas dele: commit `6f0dfe1`, «Capturas» n.º 94, verde à
  segunda tentativa, porque na primeira a máquina do GitHub não conseguiu instalar os browsers e os testes nem correram, e
  ensaio a seco n.º 34.)
- **Verificação depois do envio:** a página responde (HTTP 200 à primeira) e mostra «Ensaio · versão 10 · 03/12/2026»; continua
  fora dos motores de busca, nas duas línguas (`noindex` e `robots.txt` de bloqueio); o `config.php` do servidor ficou como
  estava; a página inglesa responde em inglês e o ficheiro das palavras inglesas não se serve (HTTP 403). «Verificar o site (só
  lê)», corrida n.º 9: a página portuguesa em 0,75 s (192 464 bytes) e a inglesa em 0,76 s (196 926 bytes), cada uma a apontar
  para a outra, sem ligações para as plataformas; **as 312 fotografias da página existem no servidor** (156, cada uma nos dois
  tamanhos); a conta responde em inglês à página inglesa («Check-in from 4 pm»); previsão, conta, calendário e médias do tempo
  em cerca de 0,3 s cada; o arquivo do Open-Meteo responde (1 826 dias, sem valores em falta).
- **De onde vem:** na noite de 2 para 3/12, com a V9 no iPhone, o Diogo mandou oito notas e oito capturas
  (`docs/integracao-app/revisao-2026-12-03/`). Registo completo, nota a nota, com as palavras dele e o que mudou:
  `docs/integracao-app/2026-12-03_notas_do_diogo_v9.md`.
- **O que mudou, nota a nota:**
  1. **«Manter sempre as fotos da piscina na frente. As restantes podem ser random e vêm depois».** Em «Por fora», as sete
     fotografias da piscina ficam sempre à frente, pela mesma ordem; as outras seis vêm depois, por ordem diferente em cada visita
     (`conteudo.php` → «Por fora» → `'frente' => 7`). **E na fila do fecho também** (perguntado a 3/12; ele: «Sim também»): as
     cinco em que se vê a piscina abrem sempre a fila, do dia para a noite, e as outras 31 vêm depois ao acaso
     (`'regua' → 'frente' => 5`).
  2. **«Há repetição de foto … Usar a que tem mais dia e sombras e apagar a outra.»** Na ecopista havia duas fotografias da mesma
     trincheira; fica a que tem sol e sombras e a outra saiu do site (13 fotografias; a que saiu continua na galeria de origem).
  3. **«Texto é coxo. Podem ficar até às 18h».** «A que horas podemos chegar?» acaba agora: «A saída é até às 11h. Se ninguém
     entrar nesse dia, podem ficar até às 18h e aproveitar o dia até ao fim.»
  4. **«Texto dos animais … Procura versões anteriores desta pergunta para vermos.»** Mostradas as versões que existiram (do
     ChatGPT, do Lovable, da V1 e a da V9) e uma hipótese nova, ele escolheu: **«Opção c para os animais»** (a do ChatGPT, de
     outubro). «Os animais também podem vir?» responde agora: «Os animais de companhia são bem-vindos. Falem com o Diogo antes da
     estadia para combinar os pormenores.» (em inglês: «Pets are welcome: the house is pet-friendly. Talk to Diogo before your
     stay to sort out the details.»). A pergunta ficou a que estava.
  5. **«A galeria perde o menu quando se pede para ver tudo. Deverá manter o menu. Sempre».** Com o álbum inteiro aberto («Ver
     todas as fotografias»), a barra de baixo (Menu · Contacto · Verificar disponibilidade) fica à vista, por cima; os quatro álbuns
     trocam-se ali mesmo; o menu e o painel das datas abrem por cima do álbum. A fotografia aberta em grande continua sem barra.
  6. **«Primeira linha não deve ser tudo de seguida. Registo vem para linha à parte. O resto mantém».** No rodapé: «Monte Casa
     Branca · Montemor-o-Novo · Alentejo» e, por baixo, «Registo 126450/AL». A firma e a morada ficam como estavam.
  7. **«Cria a versão em inglês para análise …»** A página existe também em inglês, em **`/en/`**: as mesmas partes e as mesmas
     fotografias, com as palavras de `site/conteudo.en.php`. Chega-se lá pelo «EN» da capa, pelo menu e pelo rodapé. Os nomes não se
     traduzem (Monte Casa Branca, Montemor-o-Novo, Alentejo; «the Monte», «the N2»); não é tradução à letra; entram as expressões
     por que se procura em inglês («a whole house», «private pool», «sleeps 8», «holiday home», «pet-friendly», «self check-in»,
     «book direct», «1 hour from Lisbon»). A conta, o tempo, o pedido de datas e os textos para o WhatsApp e o email saem em
     inglês («€1,170», «3 nights», «14 May 2027»). Cada página diz a sua língua e aponta para a outra; o `llms.txt` e o
     `sitemap.xml` falam das duas. Todos os textos lado a lado: `docs/conteudos/2026-12-03_ingles_ao_lado_do_portugues.pdf`.
  8. **«Quando tocamos com o dedo para andar para o lado, parece que tem arrasto e não é tão rápido.»** O dedo passa a ser
     seguido por acontecimentos de toque: mal o gesto se mostra para o lado, cada movimento é «prevenido» e a página deixa de
     poder ficar com ele a meio (no iPhone, o polegar foge sempre um pouco para cima ou para baixo, e era aí que a faixa se
     largava); a faixa vai colada ao dedo; largada, segue com o balanço do gesto, como a rolagem do próprio telemóvel, e volta à
     sua velocidade. A velocidade sozinha não mudou.
- **Onde está:** `conteudo.php` e `conteudo.en.php` (novo) · `en/index.php` (novo) · `index.php` · `inc/util.php` (as funções das
  línguas; `rolo()` e `fila()` com `frente`) · `inc/tarifas.php` · `api/tarifa.php`, `api/prereserva.php` · `partes/` (`inicio`,
  `momentos`, `regua`, `nacional2`, `avaliacoes`, `galeria`, `contactos`, `dock`) · `assets/js/site.js` («Rolos», «Álbuns», os textos do painel por
  língua) · `assets/css/site.css` (a ligação da língua, o álbum inteiro com a barra, o rodapé, as aspas inglesas das frases dos
  hóspedes na página inglesa) · `.htaccess`, `sitemap.xml`,
  `llms.txt` · saiu `fotos/montemor/ecopista-trincheira.jpg` (e a variante de telemóvel).
- **Testes novos:** o cenário das capturas confere a ordem de «Por fora» em três visitas, o rodapé, o álbum inteiro com a barra, os
  álbuns e o menu por cima, e os gestos com dedos a sério (para o lado com o polegar a fugir, em diagonal, a meio do balanço); a
  geometria (Chromium e WebKit) confere que a faixa vai colada ao dedo, que os dez movimentos são prevenidos e que segue com o
  balanço; o guião novo `demo/ferramentas/site/ingles.cjs` confere a página inglesa nos mesmos motores (sem português à vista, os
  nomes por traduzir, a conta e o pedido em inglês, as ligações entre as duas línguas); o `conferir-fotos.php` passou a exigir a
  descrição em inglês de cada fotografia. A regra que proíbe andar de quadro em quadro no `site.js` passou a deixar um só sítio: o
  balanço de uma faixa nos segundos a seguir a largá-la.
- **O que não se consegue ver daqui:** um iPhone a sério. A nota 8 (levar as faixas com o dedo) só se prova no telemóvel do
  Diogo, agora que a versão está no ar.
- **Respostas do Diogo ao rascunho (3/12, de manhã):** «1. Opção c para os animais. 2. Sim também. 3. Lanca» → a resposta C, a
  piscina à frente também na fila do fecho, e o «Lança» (feito na mesma manhã, às 09h17).
- **Por dizer pelo Diogo:** o que achou no iPhone, parte a parte (o dedo nas faixas, a piscina à frente em «Por fora» e na fila do
  fecho, o álbum inteiro com a barra, a página inglesa) · o que muda no inglês (pelo PDF) · os originais das frases do Airbnb que chegaram traduzidas, se os
  tiver (na página inglesa, nove das dez frases vão marcadas «translated»; a do Vrbo de janeiro de 2024 vai com as palavras do
  próprio hóspede, em inglês). (A pergunta que vinha com a resposta C, «Podemos levar os nossos animais?», ficou respondida a
  6/12: passou a ser essa, na V11.)
- **Capturas:** `docs/versoes/v10/` (a página portuguesa) e `docs/versoes/v10/en/` (a inglesa).
- **Ordem da página:** a mesma da V9.

| Parte | O que mudou face à V9 | O que o Diogo achou |
|---|---|---|
| 1 Capa | A ligação «EN» no canto de cima (leva à página inglesa) | por dizer |
| 2 A casa | Igual | por dizer |
| 3 Os espaços | «Por fora»: as sete da piscina sempre à frente, as outras seis ao acaso em cada visita. As três faixas levam-se com o dedo sem arrasto e seguem com o balanço | 6/12: «A foto com os sofás e a outra têm de fazer parte das 2 primeiras que aparecem sempre no separador por dentro» · «A foto grande do sem pressa está muito parecida com a foto grande do por fora» (feito na V11) |
| 4 Fecho e régua | As cinco da piscina abrem sempre a régua; as outras 31 continuam ao acaso. Leva-se com o dedo sem arrasto e segue com o balanço | 6/12: a dos sofás sai daqui («Retira de outras zonas se estiver em duplicado»; feito na V11) |
| 5 Montemor, N2 e onde estamos | Ecopista com 13 (saiu a fotografia repetida da trincheira) | por dizer |
| 6 A galeria | Em «Ver todas as fotografias»: a barra de baixo à vista e os álbuns a trocarem-se lá dentro | por dizer |
| 7 Antes de chegar | «A que horas podemos chegar?»: «… podem ficar até às 18h e aproveitar o dia até ao fim.» Animais: a resposta C, escolhida por ele («Os animais de companhia são bem-vindos. Falem com o Diogo antes da estadia para combinar os pormenores.») | 6/12: «A pergunta sobre animais passa para podemos levar os nossos animais?» (feito na V11) |
| 8 Quem já ficou | Igual | por dizer |
| 9 Contactos e rodapé | O registo numa linha só dele; a ligação «English» (no ensaio, «Ensaio · versão 10 · 3/12/2026») | por dizer |
| 10 Menu completo | A ligação «English» no fundo; abre por cima do álbum inteiro | por dizer |
| 11 Painel das datas | Igual em português; em inglês na página inglesa | por dizer |
| 12 Barra de baixo | Fica à vista também com o álbum inteiro aberto | por dizer |
| Nova: a página em inglês | `/en/`, com as mesmas doze partes | por dizer |

### V9 · 2/12/2026 · as fotografias escolhidas pelo Diogo, separador a separador

- **Publicada:** 2/12/2026, às 10h15 (hora de Lisboa), com o «Lança» do Diogo desse dia: deploy do site n.º 33 (o n.º 32 foi o
  ensaio a seco), commit `101bcf7`, **etiqueta `novo-v9`**. Esteve no ar em `novo.` de 2/12 a 3/12/2026. Face à V8 mudaram 6 ficheiros
  (`conteudo.php`, `versao.json`, `assets/css/site.css`, `assets/js/site.js`, `inc/util.php`, `partes/nacional2.php`), entraram
  126 (as 63 fotografias novas, cada uma com a variante de telemóvel; pasta nova `fotos/evora/`) e não saiu nenhum; a lista do
  envio foi igual à do ensaio. Testes «Capturas» n.º 91 (`e899962`, a versão com os acertos de 2/12) e n.º 92 (`101bcf7`, só o
  registo) verdes, com a geometria no Chromium e no WebKit. (Antes dos acertos, a 1/12: commit `763df5f`, «Capturas» n.º 89 e
  ensaio a seco n.º 31.)
- **Verificação depois do envio:** a página responde (HTTP 200 à primeira) e mostra «Ensaio · versão 9 · 02/12/2026»; continua fora
  dos motores de busca (`noindex` e `robots.txt` de bloqueio); o `config.php` do servidor ficou como estava. «Verificar o site (só
  lê)», corrida n.º 8: a página em 1,4 s (189 474 bytes), sem ligações para as plataformas; **as 314 fotografias da página existem
  no servidor** (157, cada uma nos dois tamanhos); previsão, conta, calendário e médias do tempo em cerca de 0,4 s cada; o arquivo
  do Open-Meteo responde (1 826 dias, sem valores em falta).
- **De onde vem:** a 19/11 o Diogo recebeu o PDF «separador - número de fotos» (17 separadores). A 1/12 pôs a escolha no Dropbox, em
  `7. Fotos/site/`, uma pasta por separador («1.» a «17.»; pasta vazia = fica a fotografia que lá está), com o PDF anotado na raiz:
  89 ficheiros, dos quais 49 dos anúncios (pasta do verão) e 40 novos (39 do iPhone, em HEIC, e um do WhatsApp). Palavras dele:
  «todas as fotos que estavam na pasta anúncios deverão estar no limite na secção passear pelo monte · nem todas as fotos que estão
  na secção passear pelo monte têm de estar nas secções individuais · nem todas as fotos das secções individuais têm de estar na
  secção passear pelo monte · algumas fotos que já tinhas colocado e que eu não tenha colocado diz-me que poderão manter-se nas
  secções individuais · vê se funciona como está. Avança com o teste».
- **As notas dele no PDF:** separador 2 (fotografia grande de «Por fora»): «possível de manter a mesma foto mas com menos zoom. em
  alternativa usar as outras fotos que está na página. as 2 que não usares, acrescenta no separador 3» · separador 8 (régua do
  fecho): «coloquei umas tantas aqui neste separador mas completa com as que já tens previstas. por exemplo a da lareira / as que
  viste no instagram eu não sei bem quais são as que deviam vir para aqui. olhamos para estas no fim» · separador 10 (Montemor):
  «copiei umas tantas mas completa com as que tens. se precisarmos de mais fotos aqui usamos as da pasta do rodrigo» · separador 11
  (ecopista): «apaga as repetidas».
- **As respostas dele a 2/12** (depois de ver o PDF da versão e as duas hipóteses para «Por fora» lado a lado): «o baloiço tinha
  escolhido para ficar também no passeio de 2 dias a Évora e Montemor. Deixa ficar nas 2» · «a ordem de cada faixa pode ser tua
  sim. Em faixas com muitas fotos tens de avaliar aumentar a velocidade para que consigam ver algumas em pouco tempo» · «a árvore
  da ecopista é para endireitares» (já estava direita) · «as que estavam na pasta mas não entram nos separadores ficam só na
  galeria final» · «mantém a opção A da foto grande de por fora. Então a outra entra no conjunto». E uma correção ao Claude:
  trata-se o Diogo por tu (o PDF e as folhas de 1/12 tinham saído por «você»; o PDF foi refeito).
- **O que mudou, separador a separador** (os números são os do PDF):
  - **02 · Por fora, fotografia grande:** a mesma (a piscina e o pinheiro de manhã), **com menos zoom**: no telemóvel vê-se agora de
    um lado ao outro (antes, três quartos da largura). A altura da caixa passou a seguir a proporção de cada fotografia; vale para
    as três fotografias grandes da casa. No computador já se via de um lado ao outro e fica igual. A nota dele dava duas
    hipóteses (a mesma com menos zoom, ou outra das da pasta); na noite de 1/12, ao ver chegar a do entardecer (a dele, do
    telemóvel), pediu: «Faz uma versão do cá fora com esta foto para ver como fica. Acho que a foto ficou bem.» Recebeu as duas
    lado a lado, no telemóvel e no computador (A, a da manhã; B, a do entardecer), e a 2/12 decidiu: «mantém a opção A da foto
    grande de por fora. Então a outra entra no conjunto».
  - **03 · Por fora, faixa:** 13 fotografias (eram 4): as doze da pasta, menos a mesa de jantar do alpendre (que ele pôs também no
    separador 5 e fica só lá), mais as duas do separador 2 que não ficaram na grande (a piscina com o pinheiro ao sol e o reflexo do
    pinheiro ao entardecer, do telemóvel). Entram a 4 e a 40.0 da pasta do verão, que não estavam no site.
  - **04 · Sem pressa, fotografia grande:** igual (pasta vazia).
  - **05 · Sem pressa, faixa:** 11 (eram 4): as quatro que lá estavam e sete do telemóvel (os petiscos no alpendre, o cão a dormir
    no pufe, os dois copos junto à piscina, a vista da cama de rede, o pôr do sol entre o pinheiro e as oliveiras, o cão junto à
    piscina com o céu cor-de-rosa, a piscina ao anoitecer). A sombra da árvore na parede, que estava também nesta pasta, fica só em
    «Por fora».
  - **06 · Por dentro, fotografia grande:** passa a ser o salão de portas abertas (era a primeira da faixa). A que lá estava (a
    cozinha com a sala) foi por ele para a régua.
  - **07 · Por dentro, faixa:** 12 (eram 5), do salão aos quartos.
  - **08 · Régua do fecho:** 36 (eram 18): as 28 da pasta (8 dos anúncios e 20 do telemóvel: a casa em várias estações, os cães, as
    ovelhas, a garrafa de azeite, o tanque, o relógio…) e oito das que lá estavam, a começar pela da lareira. Saíram duas, quase
    iguais a duas que ele pôs em «Por fora» (a casa vista do campo ao fim da tarde e o pôr do sol na piscina). As do Instagram ficam
    para o fim, como ele disse.
  - **09 · Montemor, fotografia grande:** igual (pasta vazia).
  - **10 · Montemor, faixa:** 8 (eram 7): as cinco da pasta e três das que lá estavam. O baloiço do castelo passa para o quarto
    lugar, porque aparece outra vez logo abaixo, na Nacional 2.
  - **11 · Ecopista:** 14 (eram 3, repetidas para encher o ecrã): as três da bicicleta e do banco, dos anúncios, e onze do telemóvel
    (a ponte, as trincheiras na rocha, a estação do Paião, as vistas para o castelo). Cada uma aparece uma vez. A árvore vista de
    baixo veio deitada do telemóvel e foi endireitada (o original no Dropbox não muda).
  - **12 · Nacional 2:** **duas fotografias**, uma por cima da outra (lado a lado nos tablets): o baloiço do castelo de Montemor
    e o templo romano de Évora, do telemóvel. São os dois dias do passeio, pela ordem do texto («Um dia para a vila, outro para
    Évora»). Era uma só, a casa ao entardecer. Primeiro ficou só o templo, com o baloiço apenas na faixa de Montemor, onde ele
    também o pôs; a 2/12 ele esclareceu: «o baloiço tinha escolhido para ficar também no passeio de 2 dias a Évora e Montemor.
    Deixa ficar nas 2». É a única fotografia que está em dois sítios de destaque, e o teste das fotografias só aceita essa.
  - **01, 13 a 17:** iguais (pastas vazias).
- **«Passear pelo Monte» com todos os anúncios:** da pasta do verão (69) só duas não estavam na galeria do site, a 4 e a 40.0: entram
  no álbum «O Monte». A versão de inverno dos anúncios (62 ficheiros) tem 32 iguais às do verão, 7 que já cá estavam e 23 que
  nunca tinham vindo: trazidas a 1/12 (`design/fotos/galeria/08-anuncios-inverno/`). Uma é a 4 do verão em menos resolução e outra já
  estava no site (a mesa de refeições na sala); as outras 21 entram nos álbuns: «O Monte» passa de 49 para 62, «Os Quartos» de 12
  para 14, «A Quinta» de 18 para 21 e «Montemor-o-Novo» de 14 para 20 (seis das que o álbum do Zenfolio tinha e aqui faltavam).
  Na página continuam a ver-se as seis primeiras de cada álbum; as novas estão no fim, em «Ver todas as fotografias».
- **Para o peso não crescer na mesma medida** (as faixas passaram de 41 fotografias para 94): a segunda série de cada faixa, a que
  fecha a volta, só leva as fotografias que chegam a ver-se (o resto são caixas vazias do mesmo tamanho); as faixas pequenas usam a
  variante de 1 000 px em todos os ecrãs; e o `site.js` pede as fotografias de cada faixa por ordem, oito de cada vez. O movimento
  é o mesmo da V4 (a volta continua a ser meia pista).
- **As faixas com muitas fotografias andam mais depressa** (Diogo, 2/12: «tens de avaliar aumentar a velocidade para que consigam
  ver algumas em pouco tempo»). Até seis fotografias uma faixa anda como sempre; daí para cima, cada fotografia a mais acelera-a
  10 %, até 75 % mais depressa. No telemóvel, uma fotografia nova: em «Por fora» (13) de 7 em 7 segundos (eram 12) · «Sem pressa»
  (11) de 8 em 8 · «Por dentro» (12) de 7,5 em 7,5 · régua do fecho (36) de 6 em 6 (eram 10,5) · Montemor (8) de 9 em 9 (eram
  10,5) · ecopista (14) de 5 em 5 (eram 8). No computador as fotografias são maiores: de 11 a 13 segundos nos capítulos (eram
  19), 6 na régua, 5 na ecopista. Continua a ser devagar (no telemóvel, entre 35 e 50 px por segundo; eram 29) e o dedo continua a
  poder levá-las. Com «reduzir movimento» ligado no aparelho ficam à velocidade calma de sempre. Muda-se em `inc/util.php` →
  `rolo()` (`$pressa`).
- **As que lá estavam e ele não pôs em nenhuma pasta** (ficaram de fora dos sítios de destaque; pediu para lhe dizer quais podiam
  ficar): de «Por fora», a casa com a piscina e a oliveira e as ovelhas a pastar · de «Por dentro», o quarto luminoso · da régua, a
  casa vista do campo ao fim da tarde e o pôr do sol na piscina (quase iguais às duas que ele levou para «Por fora») · da ecopista, a
  estação do Paião com a bicicleta à porta · da Nacional 2, a casa ao entardecer. Todas continuam em «Passear pelo Monte», menos o
  quarto luminoso, que nunca lá esteve. **Decisão dele a 2/12:** «as que estavam na pasta mas não entram nos separadores ficam só
  na galeria final como [d]ei indicação no início». Ficam, portanto, só na galeria, e as 21 dos anúncios de inverno também. O
  quarto luminoso fica de fora do site: não é dos anúncios e o mesmo quarto já aparece três vezes no álbum «Os Quartos».
- **Onde está:** `conteudo.php` (`momentos`, `regua`, `montemor`, `n2`, `galeria`) · `inc/util.php` (`banda()`, `rolo()`,
  `foto_img()`) · `partes/nacional2.php` · `assets/css/site.css` («Fotografias grandes», «Rolos», «Nacional 2») ·
  `assets/js/site.js` («Rolos», o carregamento aos poucos) ·
  `fotos/` (63 fotografias novas, cada uma com a variante de telemóvel; pasta nova `fotos/evora/`). Da galeria para o site:
  `demo/ferramentas/fotos/site-albuns.tsv`.
- **O que não se consegue ver daqui:** um iPhone a sério. A régua do fecho tem o dobro das fotografias; com a segunda série curta
  desenha 45 e não 72 (na V8 eram 36). A prova é o telemóvel do Diogo depois do «Lança».
- **Capturas:** `docs/versoes/v9/`.
- **Ordem da página:** a mesma da V8.

| Parte | O que mudou face à V8 | O que o Diogo achou |
|---|---|---|
| 1 Capa | Igual | por dizer |
| 2 A casa | Igual | por dizer |
| 3 Os espaços | As fotografias escolhidas por ele: «Por fora» 13, «Sem pressa» 11, «Por dentro» 12; a fotografia grande de «Por dentro» passa a ser o salão de portas abertas; no telemóvel as três grandes vêem-se de um lado ao outro («menos zoom»); as faixas andam mais depressa (uma fotografia nova de 7 ou 8 em 8 segundos no telemóvel; eram 12) | Antes de publicar, sobre a fotografia grande de «Por fora» (as duas hipóteses lado a lado): «mantém a opção A … a outra entra no conjunto» (2/12). No iPhone (3/12): «Manter sempre as fotos da piscina na frente. As restantes podem ser random e vêm depois» · «A velocidade das fotos está ok quando não mexemos. Quando tocamos com o dedo para andar para o lado, parece que tem arrasto e não é tão rápido» → V10 |
| 4 Fecho e régua | A régua com 36 fotografias (eram 18): as 28 dele e oito das que lá estavam; anda mais depressa (uma nova de 6 em 6 segundos; eram 10,5) | por dizer |
| 5 Montemor, N2 e onde estamos | Montemor com 8; a ecopista com 14, sem repetidas; na Nacional 2, duas fotografias: o baloiço do castelo e o templo romano de Évora | Antes de publicar, sobre o baloiço: «Deixa ficar nas 2» (2/12). No iPhone (3/12), sobre a ecopista: «Há repetição de foto. Não é a mesma foto mas é a mesma perspectiva. Usar a que tem mais dia e sombras e apagar a outra» → V10 |
| 6 A galeria | Todos os anúncios: mais 23 fotografias no fim dos álbuns (62 · 14 · 21 · 20) | «A galeria perde o menu quando se pede para ver tudo. Deverá manter o menu. Sempre» (3/12) → V10 |
| 7 Antes de chegar | Igual | Sobre a hora de chegada: «Texto é coxo. Podem ficar até às 18h». Sobre os animais: «parece-me alterado de outros que já vimos e mais interessantes … Procura versões anteriores desta pergunta para vermos» (3/12) → V10 |
| 8 Quem já ficou | Igual | por dizer |
| 9 Contactos e rodapé | Igual (no ensaio, «Ensaio · versão 9 · 2/12/2026») | «Primeira linha não deve ser tudo de seguida. Registo vem para linha à parte. O resto mantém» (3/12) → V10 |
| 10 Menu completo | Igual | por dizer |
| 11 Painel das datas | Igual | por dizer |
| 12 Barra de baixo | Igual | por dizer |

### V8 · 27/11/2026 · as datas ao meio da caixa no painel

- **Publicada:** 27/11/2026, às 00h19 (hora de Lisboa), com o «Lança» do Diogo de 26/11: deploy do site n.º 30 (o n.º 29 foi o ensaio
  a seco), commit `07b8b6d`, **etiqueta `novo-v8`**. Esteve no ar em `novo.` de 27/11 a 2/12/2026. Face à V7 mudaram 2 ficheiros
  (`versao.json`, `assets/css/site.css`); nada entrou nem saiu, e as fotografias ficaram como estavam. Testes «Capturas» n.º 83
  (`033fe5d`, a versão 8), n.º 84 (`e69c8e5`, a data de 26/11) e n.º 85 (`07b8b6d`, a data de 27/11) verdes, com a geometria no
  Chromium e no WebKit. O «Lança» veio a 26/11 e o envio passou da meia-noite: a data foi acertada duas vezes, pela regra de a data
  da versão ser a do dia em que vai para o ar.
- **Verificação depois do envio:** a página responde (HTTP 200 à primeira) e mostra «Ensaio · versão 8 · 27/11/2026»; continua fora
  dos motores de busca (`noindex` e `robots.txt` de bloqueio); o `config.php` do servidor ficou como estava. «Verificar o site (só
  lê)», corrida n.º 7: a página em 0,7 s (147 695 bytes), sem ligações para as plataformas; as 190 fotografias da página existem no
  servidor; previsão, conta, calendário e médias do tempo em cerca de 0,3 s cada; o arquivo do Open-Meteo responde (1 826 dias, sem
  valores em falta).
- **De onde vem:** uma captura do iPhone do Diogo (19/11, à noite), com o painel das datas aberto, os dois campos das datas rodeados
  a vermelho e a nota «Centrar as datas». As datas («25/11/2026», «27/11/2026») estavam no canto de cima, à esquerda, de cada caixa.
- **O que mudou:** as datas ficam ao meio da caixa, na altura e na largura. **Porquê:** o Safari do iPhone põe a data ao meio com uma
  caixa flexível (`display: inline-flex` e `align-items: center`, da folha de estilos do próprio browser); a regra dos campos do site
  (`display: block`, igual para todos os campos) tirava-lha, e uma regra a encostar a data à esquerda fazia o resto. Vinha assim
  desde a V3 (na V1 e na V2 o campo tinha o desenho do próprio iPhone). No computador, a data fica ao meio do espaço antes do ícone
  do calendário. Os outros campos (pessoas, nome, email, telefone, mensagem) ficam como estavam.
- **Onde está:** `assets/css/site.css`, bloco «Os campos» (as duas regras dos campos de data).
- **O que não se consegue ver daqui:** o Safari de um iPhone. No browser de testes (Chromium), também no modo em que mostra a data como
  o telemóvel (uma caixa só, sem os campos do dia, mês e ano), as datas ficam ao meio. A prova é o telemóvel do Diogo depois do
  «Lança».
- **Capturas:** `docs/versoes/v8/`.
- **Ordem da página:** a mesma da V7.

| Parte | O que mudou face à V7 | O que o Diogo achou |
|---|---|---|
| 1 Capa | Igual | por dizer |
| 2 A casa | Igual | por dizer |
| 3 Os espaços | Igual | por dizer |
| 4 Fecho e régua | Igual | por dizer |
| 5 Montemor, N2 e onde estamos | Igual | por dizer |
| 6 A galeria | Igual | por dizer |
| 7 Antes de chegar | Igual | por dizer |
| 8 Quem já ficou | Igual | por dizer |
| 9 Contactos e rodapé | Igual (no ensaio, «Ensaio · versão 8 · 27/11/2026») | por dizer |
| 10 Menu completo | Igual | por dizer |
| 11 Painel das datas | As datas ao meio da caixa, na altura e na largura | «É só para centrares a informação que está desformatado» (26/11, sobre o risco que passava por «As contas, sem surpresas»: o título fica) |
| 12 Barra de baixo | Igual | por dizer |

### V7 · 19/11/2026 · as fotografias grandes quase inteiras no telemóvel, o rato livre e «Quantas pessoas vêm?» sem palavra

- **Publicada:** 19/11/2026, às 19h48 (hora de Lisboa), com o «Lança» do Diogo: deploy do site n.º 27 (o n.º 26 foi o ensaio a
  seco), commit `6e4f945`, **etiqueta `novo-v7`** (o site é o do commit `6ec8915`; o `6e4f945` só juntou a ferramenta que encontra os
  originais das fotografias). Esteve no ar em `novo.` de 19/11 a 27/11/2026. Face à V6 mudaram 7 ficheiros (`conteudo.php`, `versao.json`,
  `assets/css/site.css`, `assets/js/site.js`, `inc/util.php`, `partes/momentos.php`, `partes/montemor.php`); nada entrou nem saiu, e
  as fotografias ficaram como estavam. Testes «Capturas» n.º 80 (`6ec8915`) e n.º 81 (`6e4f945`) verdes, com a geometria no Chromium
  e no WebKit; na n.º 81 o trabalho da demo antiga falhou na primeira tentativa porque contou como erro um pedido de fotografia
  cancelado pelo próprio browser (`desktop.html`), e passou ao voltar a correr; o teste foi corrigido a seguir.
- **Verificação depois do envio:** a página responde (HTTP 200 à primeira) e mostra «Ensaio · versão 7»; continua fora dos motores de
  busca (`noindex` e `robots.txt` de bloqueio); a previsão, a conta e as médias do tempo respondem. «Verificar o site (só lê)»,
  corrida n.º 6: a página em 0,7 s, sem ligações para as plataformas; as 190 fotografias da página existem no servidor; as portas
  respondem em cerca de 0,3 s cada.
- **De onde vem:** as notas do Diogo de 19/11 sobre a V6 (`docs/integracao-app/2026-11-19_notas_do_diogo_v6.md`): sobre «Escolham»,
  «esta palavra não fica bem aqui. deixa em branco»; «quando o rato do pc está estacionado em cima da foto a régua para. não deve
  parar. o rato deverá estar livre»; «pelo desktop parece que o site está bem. as fotos grandes no mobile parece que ficam cortadas e
  sem nexo»; e, com quatro capturas do iPhone: «Se a de Montemor até não fica mal, as outras ficam péssimas e não mostram nada.
  Verifica se é técnico e então pode-se fazer nova revisão. Quero que fique tudo pronto a colocar no servidor e só ficar a faltar as
  fotos que queremos colocar.»
- **O que mudou:**
  1. **As fotografias grandes no telemóvel (era técnico).** As quatro são deitadas (3 × 2) e a caixa do telemóvel era mais alta do
     que larga (596 px de altura num ecrã de 393): via-se 37 % da largura de cada fotografia, uma tira do meio, e na versão de
     1 000 px. Agora a caixa tem de altura 78 % da largura do ecrã (307 px; nunca mais de 70 % da altura do ecrã) e a caixa que faz a
     fotografia passar devagar é 12 % mais alta (era 20 %): vê-se 76 % da largura, com a versão de 1 600 px. A palavra fica um pouco
     mais pequena. Nos tablets ao alto, a altura não passa de 62 % da largura (vê-se 90 %; era 49 %). Montemor fica como estava no
     telemóvel («a de Montemor até não fica mal»). No computador nada muda.
  2. **O rato livre.** Passar o rato por cima das fotografias, parado ou a mexer-se, já não pára as faixas (capítulos, régua do
     fecho, Montemor, ecopista). Carregar e arrastar continua a levá-las; um clique abre a fotografia; a tecla Tab segura-as. As
     frases de «Quem já ficou» continuam a esperar com o rato em cima delas, para se conseguirem ler (pergunta em aberto nas notas).
  3. **«Quantas pessoas vêm?»** começa em branco, sem «Escolham»; o pedido de datas continua a pedir o número.
  4. **Pronto para as fotografias.** A fotografia grande de cada capítulo e de Montemor escolhe-se numa linha (`conteudo.php` →
     `banda`); se for uma das da faixa de baixo, sai sozinha da faixa e nunca aparece duas vezes. A escolha faz-se pelo processo
     «separador - número de fotos» (`docs/fotografia/2026-11-19_escolha_das_fotografias_por_separador.pdf`).
- **Onde está:** `assets/css/site.css` («Fotografias grandes a abrir os capítulos») · `assets/js/site.js` (bloco «Rolos», sem a
  pausa do rato; «Fotografias que passam devagar», com o curso medido pela folga de cada caixa) · `inc/util.php` (`foto_img` com
  `$soGrande`; `banda()`; `sem_a_grande()`) · `partes/momentos.php` e `partes/montemor.php` · `conteudo.php` (`pessoas_escolher`).
  Testes: `geometria.cjs` ponto 10 (as três fotografias grandes com pelo menos 70 % da largura à vista, Chromium e WebKit) ·
  `captura-site.cjs` (o rato a mexer-se e parado não pára a faixa; a opção vazia sem palavra) · `conferir-fotos.php` (conta as
  faixas como a página fica).
- **Capturas:** `docs/versoes/v7/` e, só do telemóvel, `docs/integracao-app/revisao-2026-11-19/bandas-telemovel-antes-e-agora.jpg`.
- **Ordem da página:** a mesma da V6.

| Parte | O que mudou face à V6 | O que o Diogo achou |
|---|---|---|
| 1 Capa | Igual | por dizer |
| 2 A casa | Igual | por dizer |
| 3 Os espaços | No telemóvel as fotografias grandes vêem-se quase inteiras (76 % da largura; antes 37 %) e mais nítidas; nos tablets ao alto, 90 %; a palavra um pouco mais pequena; a grande nunca se repete na faixa; o rato por cima não pára as faixas | por dizer |
| 4 Fecho e régua | O rato por cima não pára a régua | por dizer |
| 5 Montemor, N2 e onde estamos | Montemor igual no telemóvel; o rato por cima não pára as faixas | por dizer |
| 6 A galeria | Igual | por dizer |
| 7 Antes de chegar | Igual | por dizer |
| 8 Quem já ficou | Igual | por dizer |
| 9 Contactos e rodapé | Igual (no ensaio, «Ensaio · versão 7 · 19/11/2026») | por dizer |
| 10 Menu completo | Igual | por dizer |
| 11 Painel das datas | «Quantas pessoas vêm?» em branco, sem «Escolham» | «Centrar as datas» (captura do iPhone, 19/11): na V8 |
| 12 Barra de baixo | Igual | por dizer |

### V6 · 19/11/2026 · as notas de 18 e 19/11: a pílula, o cartaz em escada, as fotografias grandes, a ecopista, a N2, as avaliações, a galeria, o voltar e o painel

- **Publicada:** 19/11/2026, às 10h42 (hora de Lisboa), com o «Lança» do Diogo: deploy do site n.º 25 (o n.º 24 foi o ensaio a
  seco), commit `37b0736`, **etiqueta `novo-v6`**. Esteve no ar em `novo.` a 19/11/2026, das 10h42 às 19h48. Face à V5 mudaram 14 ficheiros (`conteudo.php`,
  `index.php`, `versao.json`, `assets/css/site.css`, `assets/js/site.js`, `inc/util.php` e oito partes: `avaliacoes`, `casa`, `dock`,
  `galeria`, `inicio`, `momentos`, `montemor`, `nacional2`); nada entrou nem saiu, e as fotografias ficaram como estavam. Commits do
  site: `75f243c` (a pílula de descer) e `4d687e5` (as outras notas de 18 e 19/11); testes «Capturas» n.º 76 e n.º 77 verdes
  (Chromium e WebKit).
- **Verificação depois do envio:** a página responde (HTTP 200 à primeira) e mostra «Ensaio · versão 6»; continua fora dos motores de
  busca (`noindex` e `robots.txt` de bloqueio); a previsão, a conta e as médias do tempo respondem; `config.php` ficou como estava.
  «Verificar o site (só lê)», corrida n.º 5: a página responde em 1,4 s e mostra a versão 6; sem ligações para as plataformas; as 190
  fotografias da página existem no servidor; as portas (previsão, conta, calendário e médias do tempo) respondem em meio segundo cada.
- **De onde vem:** o Diogo viu a V5 no iPhone e mandou duas mensagens. A primeira, a captura da capa com o botão do canto rodeado:
  «Faltou esta parte» (a pílula). A segunda, com seis capturas: «Grande parte das alterações não as fizeste. Revê o que pedi: botão de
  deslizar, menu do por dentro sem pressa e por fora, falta o botão de voltar quando abro as fotos pelo scroll down, mantiveste a n2
  igual? O montado está vazio.» Tinha razão: a V5 foi só das frases e as outras notas de 18 e 19/11
  (`docs/integracao-app/2026-11-18_notas_do_diogo_v4.md`) ficaram por fazer. **Falha minha**: com «Retira as frases e lança» devia ter
  perguntado se as outras notas iam já. A V6 faz todas as que estavam decididas ou propostas.
- **O que mudou, nota a nota:**
  1. **A pílula de descer** (18/11, nota 2, e a decisão «o ícone do rato pode ficar no meio, mais flutuante e sem ficar em frente ao
     texto; sobe a posição»): o rato com um ponto a descer, como na V1 e na V2. Na capa fica ao centro, por baixo de «Entrar pela
     casa»; quando a capa sai do ecrã, sobe e flutua por cima da barra de baixo. Nunca fica por cima de texto (apaga-se e não apanha
     toques); cada toque leva à secção seguinte; no fim vira-se e volta ao topo; esconde-se com camadas abertas.
  2. **O cartaz em escada** (19/11, nota 1, «menu em escada»): «Por fora» à esquerda, «Sem pressa» ao meio, em itálico e na cor
     terracota, «Por dentro» à direita, sem setas, como na V2; as palavras entram uma a seguir à outra e cada uma leva ao seu capítulo.
  3. **Fotografias com vida** (18/11, nota 1, «havia umas fotos que tinham vida na primeira versão»): cada capítulo da casa e Montemor
     abrem com uma fotografia grande, de lado a lado, com a palavra (ou o título) escrita por cima, como as bandas da V1. Entra a
     acender e passa devagar por trás enquanto se rola, em qualquer telemóvel. As fotografias das faixas entram uma a uma. Fotografias
     grandes: a piscina e o pinheiro de manhã (Por fora), o alpendre com o pinheiro (Sem pressa), a cozinha e a sala (Por dentro), a
     igreja branca e azul (Montemor); nenhuma repete as que já estavam em destaque.
  4. **Montemor e a ecopista** (19/11, nota 7, «O montado está vazio»; «são da ecopista»): as fotografias da vila passam numa faixa
     mais pequena do que as da casa (sete); a ecopista ganha a sua régua pequena com as três fotografias da bicicleta, a começar pela do
     túnel de árvores.
  5. **A Nacional 2 num só bloco** (19/11, nota 6, e «Tem mais lógica assim, mas enquadra e dimensiona como achares melhor»): o traço
     fino à esquerda junta o sobretítulo, o título, a mensagem, a casa ao entardecer em destaque (passa devagar ao rolar) e o programa
     pequeno, com os dias em itálico e o texto ao lado, a estadia mínima e a ligação. No computador, a fotografia fica à direita.
  6. **As avaliações** (18/11, nota 5, «… saberem que há mais avaliações e que quem visita pode ver mais»; desenhou uma seta para cada
     lado): por baixo da frase, duas setas e um traço por frase, como nas histórias do Instagram; o traço da frase à vista enche-se
     enquanto ela está no ecrã e, quando acaba, vem a seguinte. As setas e o dedo para o lado passam a frase. Sem números.
  7. **A galeria** (19/11, nota 3, «propõe na próxima versão»): passou para antes dos contactos e ficou curta (seis de cada álbum);
     «Ver todas as fotografias» abre o álbum inteiro por cima da página, com o fechar sempre à vista; ao fechar, a página está onde
     estava. Os dois menus mudaram de ordem com ela.
  8. **«Voltar onde estava»** (18/11, nota 3, e «falta o botão de voltar quando abro as fotos»): depois de um salto grande por uma
     ligação (o menu, «Passear pelo Monte», as palavras do cartaz), aparece no canto de cima o botão «Voltar onde estava», que leva ao
     ponto exato de onde se saiu. O gesto de voltar do iPhone faz o mesmo, sem «#» no endereço.
  9. **O painel das datas** (19/11, notas 4 e 5): o cimo (título e fechar) fica sempre à vista e só o resto rola; «Quantas pessoas
     vêm?» começa vazio («Escolham»); a conta aparece sem ele e o pedido de datas pede-o.
- **Onde está:** `partes/inicio.php` (pílula) · `partes/casa.php` (cartaz) · `partes/momentos.php`, `partes/montemor.php` e
  `inc/util.php` → `banda()`, `regua_pequena()`, `rolo()` com 'mini' e 'minimo' (fotografias grandes, ecopista) · `partes/nacional2.php`
  · `partes/avaliacoes.php` · `partes/galeria.php` e `partes/dock.php` (álbum inteiro, «Voltar onde estava», painel) · `index.php`
  (ordem) · `conteudo.php` (menus, `banda`, `ecopista.fotos`, `galeria.curta`, textos novos) · `assets/css/site.css` e
  `assets/js/site.js` (blocos com o nome de cada coisa). Testes: `geometria.cjs` (pontos 8 e 9, Chromium e WebKit) e `captura-site.cjs`
  (cada nota acima) · `conferir-fotos.php` (fotografias grandes e ecopista sem repetidas).
- **Capturas:** `docs/versoes/v6/`.
- **Ordem da página:** capa · a casa (cartaz) · por fora · sem pressa · por dentro · fecho e régua · Montemor (com a ecopista) · N2 ·
  onde estamos · antes de chegar · quem já ficou · **passear pelo Monte** · contactos.

| Parte | O que mudou face à V5 | O que o Diogo achou |
|---|---|---|
| 1 Capa | O botão redondo do canto passa a ser a pílula de descer, ao centro, por baixo de «Entrar pela casa» | por dizer |
| 2 A casa | O cartaz em escada, como na V2, sem setas | por dizer |
| 3 Os espaços | Cada capítulo abre com uma fotografia grande e a palavra por cima, que passa devagar ao rolar; as fotografias da faixa entram uma a uma | «Porque é que as fotos principais mudaram?» (19/11): as fotografias grandes foram escolha minha, sem perguntar; repor as de antes espera a palavra dele · «as fotos grandes no mobile parece que ficam cortadas e sem nexo» (19/11) → próxima revisão (`docs/integracao-app/2026-11-19_notas_do_diogo_v6.md`) |
| 4 Fecho e régua | Igual | por dizer |
| 5 Montemor, N2 e onde estamos | Montemor abre com uma fotografia grande e o título por cima; a faixa da vila mais pequena (sete); a ecopista com a régua pequena das três fotografias da bicicleta; a N2 num só bloco, com a fotografia em destaque e o programa pequeno | A fotografia grande de Montemor entra nas duas notas da parte 3 (escolha minha; cortada no telemóvel) → próxima revisão |
| 6 A galeria | Passou para antes dos contactos; curta (seis), com «Ver todas as fotografias», que abre o álbum inteiro por cima | por dizer |
| 7 Antes de chegar | Igual (vem agora logo a seguir a «Onde estamos») | por dizer |
| 8 Quem já ficou | Duas setas e um traço por frase, que se enche enquanto ela está à vista; o dedo para o lado passa a frase | por dizer |
| 9 Contactos e rodapé | Mais espaço verde em baixo, para a pílula ficar ali no fim a dizer «voltar ao topo» (no ensaio, «Ensaio · versão 6 · 19/11/2026») | por dizer |
| 10 Menu completo | A ordem nova: «Passear pelo Monte» antes de «Contactos» | por dizer |
| 11 Painel das datas | O cimo sempre à vista; «Quantas pessoas vêm?» começa vazio e o pedido pede-o | Sobre «Escolham»: «esta palavra não fica bem aqui. deixa em branco» (19/11, no computador) → próxima revisão |
| 12 Barra de baixo | Igual; a pílula flutua por cima dela | por dizer |
| Toda a página | A pílula de descer em todo o site; «Voltar onde estava» depois de um salto grande (e o gesto de voltar do iPhone) | «pelo desktop parece que o site está bem» · «quando o rato do pc está estacionado em cima da foto a régua para. não deve parar. o rato deverá estar livre» (19/11) → próxima revisão |

### V5 · 19/11/2026 · as frases retiradas

- **Publicada:** 19/11/2026, às 01h01 (hora de Lisboa), com o «Lança» do Diogo («Retira as frases e lança»): deploy do site n.º 23
  (o n.º 22 foi o ensaio a seco), commit `ea2fbd4`, **etiqueta `novo-v5`**. Esteve no ar em `novo.` a 19/11/2026, das 01h01 às 10h42. Face à V4 mudaram 7
  ficheiros, todos de texto (`conteudo.php`, `llms.txt`, `versao.json`, `inc/util.php`, `partes/avaliacoes.php`, `partes/inicio.php`,
  `partes/nacional2.php`); nada entrou nem saiu, e as fotografias ficaram como estavam. Testes «Capturas» n.º 72 verdes (Chromium e
  WebKit).
- **Verificação depois do envio:** a página responde (HTTP 200 à primeira) e mostra «Ensaio · versão 5»; continua fora dos motores de
  busca (`noindex` e `robots.txt` de bloqueio); a previsão, a conta e as médias do tempo respondem; `config.php` ficou como estava.
  «Verificar o site (só lê)», corrida n.º 4: todas as fotografias da página existem no servidor e as portas respondem.
- **De onde vem:** quatro notas do Diogo sobre a V4: «retirar as micro legendas das fotos» (nota 2 de 19/11) · «na capa retirar a
  frase da receção» (nota 6 de 18/11) · «nas avaliações retira que são de 2026» (nota 4 de 18/11) · e, sobre a frase da capa, «sim,
  coloca o sem pressa e sem receção na resposta à hora de entrada». **Só textos:** o desenho e o movimento são os da V4. As outras
  notas da V4 (as marcadas «→ V5» na ficha da V4: fotografias grandes, pílula de descer, voltar onde estava, mais avaliações, cartaz
  em degraus, galeria curta e no fim, cimo do painel fixo, o «4», a N2 num só bloco, a ecopista com régua) ficam para a versão
  seguinte; estão em `docs/integracao-app/2026-11-18_notas_do_diogo_v4.md`.
- **Capturas:** `docs/versoes/v5/`.
- **Ordem da página:** a mesma da V4.

| Parte | O que mudou face à V4 | O que o Diogo achou |
|---|---|---|
| 1 Capa | Sai «Sem receção, sem pressa», que estava ao lado de «Entrar pela casa»; a ideia passou para «Antes de chegar» | «Faltou esta parte» (19/11, com a captura da capa e o botão redondo do canto rodeado): a pílula de descer, decidida a 18/11, não tinha entrado → V6 |
| 2 A casa | Igual | «menu do por dentro sem pressa e por fora» (19/11): o cartaz em escada, decidido a 19/11, não tinha entrado → V6 |
| 3 Os espaços | As fotografias dos três capítulos deixam de ter a legenda escrita por cima (e a sombra em baixo que a deixava ler). A descrição fica para quem usa leitor de ecrã e por baixo da fotografia aberta em grande | por dizer |
| 4 Fecho e régua | Igual (a régua já não tinha legendas) | por dizer |
| 5 Montemor, N2 e onde estamos | As fotografias de Montemor também sem legenda por cima; a fotografia da N2 sem a legenda por baixo («A mesma casa à vossa espera ao fim do dia») | «mantiveste a n2 igual? O montado está vazio.» (19/11): a N2 num só bloco e a ecopista com a sua régua não tinham entrado → V6 |
| 6 A galeria | Igual | por dizer |
| 7 Antes de chegar | «A que horas podemos chegar?» passa a dizer: «A entrada é a partir das 16h, sem receção e sem pressa: o Diogo envia antes as indicações para entrarem sozinhos. A saída é até às 11h; quando ninguém entra no mesmo dia, pode ficar para as 18h, para aproveitarem o dia até ao fim.» | por dizer |
| 8 Quem já ficou | A linha de baixo fica só «Recebemos hóspedes desde 2022» (sai «· notas de novembro de 2026») | por dizer |
| 9 Contactos e rodapé | Igual (no ensaio, «Ensaio · versão 5 · 19/11/2026») | por dizer |
| 10 Menu completo | Igual | por dizer |
| 11 Painel das datas | Igual | por dizer |
| 12 Barra de baixo | Igual | por dizer |
| Toda a página | No resumo para os assistentes de pesquisa (`llms.txt`), a entrada passa a dizer que é sem receção | «Grande parte das alterações não as fizeste» e «falta o botão de voltar quando abro as fotos pelo scroll down» (19/11): as notas de 18 e 19/11 ficaram por fazer → todas na V6 |

### V4 · 18/11/2026 · o movimento: as fotografias deslizam sozinhas, devagar e sem parar

- **Publicada:** 18/11/2026, às 00h35 (hora de Lisboa), com o «Lança» do Diogo (17/11, 23h55): deploy do site n.º 21 (o n.º 20
  foi o ensaio a seco), commit `0be7000`, **etiqueta `novo-v4`**. Esteve no ar em `novo.` de 18/11 a 19/11/2026. Face à V3: mudaram 7 ficheiros
  (`site.css`, `site.js`, `conteudo.php`, `inc/util.php`, `partes/contactos.php`, `partes/regua.php`, `versao.json`), nenhum entrou
  nem saiu, e as 190 fotografias ficaram como estavam. Commits do site: `be0646d` (o movimento e a capa), `c876fd5` (a régua com as
  fotografias do mesmo tamanho; a animação criada pelo `site.js`), `504c1d1` (a data), `1fda384` (o arrasto no motor do Safari);
  testes «Capturas» n.º 65 verdes (Chromium e WebKit); as corridas n.º 60 e 62 falharam e apanharam as duas falhas corrigidas, e as
  n.º 61, 63 e 64 foram canceladas pelo GitHub antes de testar (espelho do Ubuntu lento; `0be7000` deu-lhes mais tempo).
- **Verificação depois do envio:** a página responde (HTTP 200 à primeira) e mostra «Ensaio · versão 4»; continua fora dos motores de
  busca (`noindex` e `robots.txt` de bloqueio); a previsão, a conta e as médias do tempo respondem; `config.php` ficou como estava.
- **O que o Diogo achou, ao vivo, no iPhone (18/11, entre as 00h40 e as 00h55, com quatro capturas):** «Já está melhor.» E seis
  notas, **registadas e por fazer** («Ainda não alteres nada. Regista só. Aparecerão entretanto outras ideias de ajuste»): faltam
  movimentos nas fotografias, como havia na V1; a pílula de descer em todo o site; um botão para voltar ao ponto onde se estava;
  tirar «notas de novembro de 2026»; mostrar que há mais avaliações e que se podem ver; tirar «Sem receção, sem pressa» da capa. As
  palavras dele, o que a V1 tinha e as propostas estão em `docs/integracao-app/2026-11-18_notas_do_diogo_v4.md`. Serão a V5.
  A 19/11 juntou mais sete, no mesmo documento: o cartaz em degraus como na V2; sem legendas pequenas nas fotografias; a galeria no
  fim e/ou curta; o cimo do painel das datas sempre à vista; «Quantas pessoas vêm?» sem começar em 4; a N2 num só bloco, com o
  programa pequeno como na V2; a ecopista com uma régua pequena de fotografias e fotografias mais pequenas nas partes de apoio.
- **De onde vem:** o que o Diogo viu da V3 no iPhone a 17/11 (ver a ficha da V3): «zero movimento», «as fotos estão estáticas»,
  «a régua das fotos não anda», «refaz o que é necessário para que esse movimento seja fluente e que o site tenha vida»; e «nas fotos
  de cima elas aparecem em modo estático e sem aquele movimento suave que já tinha sido implementado na v2». A composição da página
  (feita com o Lovable) não muda; o que muda é que a página se mexe.
- **O que estava mal e como ficou:**
  - *Na V3* cada faixa de fotografias dava um passo de 5 em 5 segundos, e só se estivesse quase toda no ecrã, com a página parada há
    mais de segundo e meio e sem dedos no ecrã. Quem desce a página nunca via esse passo. Além disso dependia de JavaScript e de
    temporizadores.
  - *Na V4* as fotografias **deslizam sem parar**, devagar, da direita para a esquerda (cerca de 29 px por segundo no telemóvel e 41
    no computador; a V1 andava a 25). O movimento é uma animação da folha de estilos, que o próprio browser corre: **não depende de
    JavaScript**, de temporizadores nem de a página estar parada. As fotografias vão duas vezes na faixa, por isso a volta não tem
    costura. O dedo parado em cima segura a faixa; o dedo para os lados leva-a (para a frente ou para trás) e, largada, continua com
    o balanço; um toque rápido abre a fotografia em grande. Com rato: pára enquanto o rato se mexe por cima (para se escolher uma
    fotografia), arrasta-se, e a roda para o lado também a leva. **Sem setas e sem contagens.**
  - Cada faixa começa na primeira fotografia (a principal do capítulo) quando se chega a ela.
- **«Reduzir movimento» (definições do telemóvel):** se o aparelho pedir menos movimento, as fotografias continuam a andar, bem mais
  devagar (cerca de 17 px por segundo), e tudo o resto entra só a aparecer, sem deslocações. Decisão desta versão: o site não fica
  parado. No ensaio, o rodapé diz quando o aparelho está nesse modo.
- **O que os testes veem e o que não veem:** em cada push, no Chromium e no WebKit (o motor do Safari), a bateria põe cada faixa no
  ecrã e mede se anda sozinha; repete com o JavaScript desligado e com «reduzir movimento»; segura-a e leva-a com um dedo fabricado.
  No Chromium usam-se ainda dedos a sério (protocolo do browser). **Um iPhone a sério continua a não se conseguir testar daqui:**
  a prova final é o telemóvel do Diogo, depois do «Lança».
- **Capturas:** `docs/versoes/v4/` (as fotografias ficam paradas na captura; o movimento vê-se no site).
- **Ordem da página:** a mesma da V3.

| Parte | O que mudou face à V3 | O que o Diogo achou |
|---|---|---|
| 1 Capa | **Ao rolar, a fotografia fica para trás, como na V2** (desce um quarto do que a página sobe): a V3 tinha tirado este movimento do telemóvel e o Diogo pediu-o de volta a 17/11 («nas fotos de cima elas aparecem em modo estático e sem aquele movimento suave que já tinha sido implementado na v2»). No computador a fotografia continua presa ao ecrã, com a página a passar-lhe por cima. Parada, a fotografia respira muito devagar (cresce 3,5 % em 18 segundos e volta; em repouso, o enquadramento da capa 1 é o mesmo); nos browsers mais recentes o texto vai-se apagando enquanto a capa sai | **Melhor** («já está melhor», 18/11). Tirar «Sem receção, sem pressa»; o botão de descer passa a estar em todo o site (notas 6 e 2 de 18/11) → V5 |
| 2 A casa | Igual | O cartaz volta ao desenho em degraus da V2, sem setas («menu em escada», nota 1 de 19/11) → V5 |
| 3 Os espaços | As fotografias de cada capítulo **deslizam sozinhas, sem parar**; vê-se sempre a seguinte a chegar. Saem as duas setas do computador (o rato arrasta a faixa). A faixa vai de um lado ao outro do ecrã | **Melhor, mas faltam movimentos nas fotografias:** «havia umas fotos que tinham vida na primeira versão». Confirmado: na V1 havia fotografias grandes, de lado a lado, com o título por cima, e fotografias que entravam uma a uma (nota 1 de 18/11). Saem as legendas pequenas das fotografias (nota 2 de 19/11) → V5 |
| 4 Fecho e régua | A régua **anda sozinha, sem parar**, numa ordem diferente em cada visita; o dedo ou o rato levam-na. **Todas as fotografias com o mesmo tamanho** (Diogo, 17/11: «há uma foto que tem dimensão diferente; tens de enquadrar essa foto no mosaico que estamos a passar»): as duas que estão ao alto, o pôr do sol e a lareira acesa, são recortadas na caixa como as outras (a lareira um pouco abaixo do centro, para se ver a moldura inteira) | por dizer |
| 5 Montemor, N2 e onde estamos | As dez fotografias de Montemor deslizam sozinhas, como as dos capítulos. Na Nacional 2, a fotografia grande passa devagar por trás da sua caixa enquanto a página rola (nos browsers mais recentes) | A N2 «parece feita à pressa» (três peças soltas): volta a um só bloco, com a fotografia e a mensagem em destaque e o programa pequeno, como na V2 · a ecopista ganha uma régua pequena de fotografias · nas partes de apoio as fotografias ficam mais pequenas (notas 6 e 7 de 19/11) → V5 |
| 6 A galeria | Ao abrir um álbum, as miniaturas entram umas a seguir às outras | Falta um botão para voltar ao ponto onde se estava depois de saltar para a galeria a meio da página (nota 3 de 18/11). No telemóvel, grande a meio da página afasta quem lê das partes seguintes: passa para o fim e/ou fica curta (nota 3 de 19/11) → V5 |
| 7 Antes de chegar | Igual | por dizer |
| 8 Quem já ficou | Igual (as frases continuam a rodar de 6 em 6 segundos) | Tirar «notas de novembro de 2026»; mostrar que há mais avaliações e que se podem ver, com graça e sem ser outra régua (ele desenhou uma seta para cada lado; notas 4 e 5 de 18/11) → V5 |
| 9 Contactos e rodapé | Igual. No ensaio, a linha da versão diz quando o aparelho pede menos movimento | por dizer |
| 10 Menu completo | Igual | por dizer |
| 11 Painel das datas | Igual | O cimo do painel fica sempre à vista; «Quantas pessoas vêm?» deixa de começar em 4 (notas 4 e 5 de 19/11) → V5 |
| 12 Barra de baixo | Igual | por dizer |
| Toda a página | Os blocos de texto sobem um pouco mais ao aparecer. Com o menu, o painel ou uma fotografia abertos, as faixas por trás esperam | Falta «a pílula do movimento para baixo durante todo o site»: o botão de descer em forma de rato, fixo no canto, da V1 e da V2, que eu tirei na V3 (nota 2 de 18/11) → V5 |

### V3 · 17/11/2026 · a composição feita com o Lovable e a construção nova para o iPhone

- **Publicada:** 17/11/2026, às 22h06 (hora de Lisboa), com o «Lança» do Diogo: deploy do site n.º 19 (os n.º 15 a 18 foram
  ensaios a seco), commit `9840ad5`, **etiqueta `novo-v3`**. Esteve no ar em `novo.` de 17/11 a 18/11. Face à V2: 16 ficheiros mudaram,
  2 entraram (`partes/nacional2.php`, `partes/onde.php`), nenhum saiu e as 190 fotografias ficaram como estavam.
  Commits do site: `75affc3` e `f58b428` (16/11: a composição e a construção nova), `303baa4` e `43d3673` (17/11: as notas de
  15/11 repostas) e `5aa49b7` (17/11: a data); testes «Capturas» n.º 52, 53 e 55 a 58 verdes (Chromium e WebKit).
- **Verificação depois do envio:** a página responde (HTTP 200 em 0,8 s) e mostra «Ensaio · versão 3 · 17/11/2026»; continua fora
  dos motores de busca (`noindex` e `robots.txt` de bloqueio) e sem ligações para as plataformas; **as 190 fotografias da página
  existem todas no servidor**; a previsão do tempo, a conta, o calendário de exemplo e as médias do tempo respondem em cerca de
  0,3 s cada («Verificar o site (só lê)», corrida n.º 2, às 22h08). No envio apareceu um aviso amarelo sobre as médias do tempo que era
  falso: as médias vieram, a verificação é que cortava a resposta antes de a ler toda; ficou corrigido no `deploy-site.yml`.
- **O que o Diogo achou, ao vivo, no iPhone (17/11, cerca das 22h15):** «Não quero ver mais e ainda não vou falar das alterações.
  O site voltou a não ter vida e tem zero movimento. As fotos estão estáticas, não têm movimento, e isso já tinha sido amplamente
  falado. A régua das fotos não anda. As fotos não estão a andar sozinhas no movimento lento como já tinha sido decidido. Refaz o que
  é necessário para que esse movimento seja fluente. E que o site tenha vida.» Tinha razão: nesta versão as fotografias davam um
  passo de 5 em 5 segundos e só com a página parada há mais de segundo e meio; para quem desce a página, é um site parado. A
  resposta é a V4. (As outras partes ficam por comentar: ele não quis ver mais.)
- **De onde vem:** o que o Diogo viu da V2 no iPhone a 16/11 («muito mau»: ver a ficha da V2) e o pedido «Trabalha com o Lovable para
  que o conteúdo passe a estar harmonioso». O Claude levou ao Lovable o conteúdo novo e as queixas (pedido de 16/11, 08h27, no projeto
  «Monte Casa Branca» do Lovable); o Lovable compôs a página lá (para ver no telemóvel:
  `https://id-preview--96fa8399-2585-4338-bf69-b63411871178.lovable.app`, com dados de exemplo); o Claude passou essa composição para
  o site em PHP, capítulo a capítulo. A capa não mudou de desenho: é a opção 1 que o Diogo escolheu a 15/11.
- **A construção, por causa do iPhone** (o que falhou na V2 e como ficou; pormenor no cimo de `site/assets/css/site.css` e de
  `site/assets/js/site.js`):
  - *Fotografias em caixas meio vazias.* Na V2 a largura de cada caixa era tirada da própria fotografia e o Safari do iPhone fazia
    essa conta de outra maneira. Agora cada caixa tem largura e altura escritas e a fotografia enche-a; nada depende do ficheiro.
  - *Menus presos.* Na V2 o site empurrava cinco filas de fotografias a cada instante, bloqueava a rolagem da página ao abrir o menu e
    mandava-a deslizar no mesmo momento em que a desbloqueava. Agora as fotografias rolam com a rolagem do próprio telemóvel (o dedo
    leva-as), o menu e o painel já não bloqueiam a página (cobrem-na e rolam por dentro) e escolher um destino no menu leva lá de
    imediato, sem animação, com a chegada conferida.
  - *Campos «Chegada» e «Partida» fora do ecrã.* Os campos de data do iPhone não encolhiam; agora estão presos à largura do painel.
  - Saíram todos os desfoques (pesam no telemóvel) e o botão em forma de rato que acompanhava a página e tapava texto.
- **O que os testes veem e o que não veem:** a bateria corre no Chromium e, desde 16/11, a geometria da página também no WebKit (o
  motor do Safari) em cada push. O WebKit dos testes **não reproduziu** as falhas que o iPhone do Diogo mostrou na V2; por isso a
  prova final desta versão é o telemóvel dele, depois do «Lança».
- **As notas do Diogo de 15/11, conferidas uma a uma (16–17/11).** Pergunta dele: «Espero que estejas a considerar e tenhas passado
  ao Lovable as notas que estivemos a fazer ontem.» A conferência está em
  `docs/integracao-app/2026-11-15_notas_do_diogo_e_o_que_mudou.md`, secção 6. Resultado: os textos, a ordem, os menus e as regras
  (sem ligações para as plataformas, sem «antes e depois», saída às 18h, casas de banho só na galeria, pedido de datas leve) foram
  ao Lovable e estão na página; **quatro coisas tinham-se afastado das palavras dele com a composição e foram repostas nesta versão,
  antes de ser publicada** (linhas 3, 4, 6, 7 e 8 do quadro): a contagem e as setas nas fotografias («não precisa de dizer que tem
  fotos»), a fila do fecho parada e por ordem fixa («a rolar random»), «Antes de chegar» fora do desenho da referência dele, e o
  sobretítulo «Fotografias» por cima de «Passear pelo Monte». **A capa 1 não tinha sido passada ao Lovable** (o pedido dizia
  «mantém a tua»): no site sempre foi a capa 1. A 17/11, às 00h20, o Lovable recebeu as notas em falta (capa 1 incluída) e às
  00h28 a pré-visualização dele já as tinha (`lovable/composicao-2026-11-17/`); do desenho dele veio para o site a posição das
  setas no computador, pousadas sobre as fotografias.
- **Capturas:** `docs/versoes/v3/` (refeitas a 17/11, já com as notas repostas).
- **Ordem da página:** capa → a casa (o cartaz) → por fora → sem pressa → por dentro → fecho → Montemor-o-Novo → Nacional 2 → onde
  estamos → Passear pelo Monte → Antes de chegar → Quem já ficou → contactos.

| Parte | O que mudou face à V2 | O que o Diogo achou |
|---|---|---|
| 1 Capa | O desenho é o mesmo (a opção 1). «Sem receção, sem pressa» passou para o lado do botão «Entrar pela casa»; o botão de descer fica só na capa (já não acompanha a página); sem desfoques. No computador, a fotografia fica presa e a página passa-lhe por cima | por dizer |
| 2 A casa | O cartaz do Lovable: «Por fora», «Sem pressa» e «Por dentro» em três linhas, cada uma com a sua seta, entre traços finos; a frase à direita, por baixo. Era em degraus, com a do meio em itálico | por dizer |
| 3 Os espaços | Três capítulos com abertura própria: «A casa» em cima, a palavra em grande, a frase a cor e o texto; depois as fotografias **uma de cada vez**, grandes, com a legenda escrita sobre cada uma e a seguinte a espreitar. **Sem contagem** («não precisa de dizer que tem fotos; a dinâmica do site mostra essa parte», nota 8). O dedo leva-as; avançam sozinhas, um passo de 5 em 5 segundos, em círculo, até se lhes pegar. No telemóvel não há setas; no computador ficam duas setas pequenas, pousadas sobre as fotografias, em cima à direita (o rato não arrasta), e o rato em cima das fotografias pára o avanço. «Sem pressa» tem o fundo pálido, para os três não se colarem. Eram filas a rolar sem parar, com a palavra sobre a fotografia | **Não.** «As fotos estão estáticas, não têm movimento … não estão a andar sozinhas no movimento lento como já tinha sido decidido» (17/11) → V4 |
| 4 Fecho e régua | A frase «Há dias em que não é preciso mais nada» em grande, à esquerda; «Há mais casa para descobrir» com a ligação «Passear pelo Monte»; 18 fotografias mais pequenas (as ao alto mais altas e estreitas), **numa ordem diferente em cada visita e a avançar sozinhas, devagar**, um passo de cada vez, para um lado e depois para o outro («a rolar random», nota 8); o dedo leva-as e, a partir daí, deixam de avançar. A casa ao entardecer saiu daqui: é a fotografia da Nacional 2 | **Não.** «A régua das fotos não anda» (17/11) → V4 |
| 5 Montemor, N2 e onde estamos | Passam a ser **três capítulos**. *Montemor-o-Novo*: fundo pálido e um traço a separá-lo da casa; «A 1 h de Lisboa», o título, o texto e a ligação; as dez fotografias em sequência; a Ecopista do Montado por baixo, com título próprio, separada por um traço. *Nacional 2*: capítulo igual em peso, com a casa ao entardecer («A mesma casa à vossa espera ao fim do dia») e o programa em três linhas (Sexta · Sábado · Domingo). *Onde estamos*: faixa cor de oliva, com as distâncias e o botão do mapa. Era uma só secção: as fotografias coladas ao fecho da casa, a N2 numa caixa ao lado do texto e as distâncias numa coluna | por dizer |
| 6 A galeria | Só o título «Passear pelo Monte», sem sobretítulo; os quatro separadores à vista (em duas linhas no telemóvel); as mesmas 93 fotografias nos mesmos álbuns, em duas colunas no telemóvel e três no computador | por dizer |
| 7 Antes de chegar | Como na referência do Diogo (nota 10) e na V2: no computador, o título à esquerda, em três linhas, e as perguntas à direita, com um «+» que passa a «−»; no telemóvel, uma coluna. Fundo pálido. Abre-se uma pergunta de cada vez | por dizer |
| 8 Quem já ficou | As frases maiores, com a origem por baixo («Airbnb · julho de 2026»), **sem contagem**; as três notas em anéis finos; fundo liso (era cor de areia) | por dizer |
| 9 Contactos e rodapé | Mais compacto: o logótipo, a linha do registo e a letra pequena ficam todos à esquerda, por baixo dos contactos | por dizer |
| 10 Menu completo | As entradas em linhas com traços finos; por baixo de «A casa», Por fora · Sem pressa · Por dentro. Escolher uma entrada fecha o menu e a página está lá de imediato | por dizer |
| 11 Painel das datas | Ordem nova: calendário → as contas → o tempo → o pedido. A conta em três linhas com o valor à direita («Estadia · 3 noites · 330 € por noite», «Limpeza final · uma vez por estadia», «Total da casa» a cor). Os campos das datas já não saem do ecrã. O escuro por trás deixou de ter desfoque | por dizer |
| 12 Barra de baixo | Menu · Contacto · Verificar disponibilidade, os três com texto e espaçados; fundo liso, sem desfoque | por dizer |
| Toda a página | Os blocos de texto aparecem ao rolar; as fotografias estão sempre à vista e não dependem de JavaScript. Nenhuma fotografia de destaque aparece em dois sítios | por dizer |

### V2 · 16/11/2026 · a revisão do Diogo de 15/11

- **Publicada:** 16/11/2026, às 00h49 (hora de Lisboa), com o «Lança» do Diogo: deploy do site n.º 14 (o n.º 13 foi o ensaio a seco),
  commit `37c9ca0`, **etiqueta `novo-v2`**. Esteve no ar em `novo.` de 16/11 a 17/11/2026. Face à V1: 15 ficheiros mudaram, 71 entraram, 18 saíram.
- **O que o Diogo achou, ao vivo, no iPhone (16/11, 01h10, com doze capturas):** «Acho que está muito mau. Não tem fotos, os menus
  prendem e não tem a dinâmica da versão anterior. A secção de Montemor aparece quase sem separador nem introdução e o da N2 coloca
  como se fosse um apêndice. Trabalha com o Lovable para que o conteúdo passe a estar harmonioso.» Nas capturas: as filas de
  fotografias (partes 3, 4 e 5) com caixas meio vazias ou vazias; Montemor colado ao fecho da casa; os campos «Chegada» e «Partida»
  do painel a sair do ecrã. Os testes não o tinham visto: corriam só no Chromium. A resposta é a V3.
- **Verificação depois do envio:** a página responde, mostra «Ensaio · versão 2 · 16/11/2026», continua fora dos motores de busca e sem
  ligações para as plataformas; **as 190 fotografias da página existem todas no servidor**; a previsão do tempo, a conta e o calendário de
  exemplo respondem. No próprio envio, as médias do tempo para datas longe não responderam à primeira (o arquivo do Open-Meteo demorou
  mais do que os 12 segundos que o site espera); quatro minutos depois, na verificação só de leitura (workflow «Verificar o site», corrida
  n.º 1), responderam em 3,7 s e ficaram guardadas no servidor por 30 dias. **Está tudo a funcionar.**
- **Para a versão seguinte (técnico, não se vê):** as médias são de anos completos e só mudam em janeiro: guardá-las até lá e, se o
  arquivo não responder numa renovação, não voltar a tentar em cada visita (`api/tempo.php` → `tempo_clima()`).
- **Capturas:** `docs/versoes/v2/` · **De onde vem:** as 17 notas do Diogo de 15/11 e as respostas da mesma noite
  (`docs/integracao-app/2026-11-15_notas_do_diogo_e_o_que_mudou.md`).
- **Ordem da página:** capa → a casa → por fora → sem pressa → por dentro → fecho e régua → Montemor, N2 e onde estamos → Passear pelo
  Monte → Antes de chegar → Quem já ficou → contactos.

| Parte | O que mudou face à V1 | O que o Diogo achou |
|---|---|---|
| 1 Capa | Título em dois degraus, «Uma casa inteira» / «O Alentejo à vossa porta», no céu da fotografia; a fotografia deixou de ser ampliada e quase não tem sombra por cima; menu de cima novo (Montemor-o-Novo · N2 · Passear pelo Monte · Antes de chegar · Avaliações). Houve um estudo com três opções; ficou a 1 e o estudo saiu | **capa 1, no computador e no telemóvel** (15/11) |
| 2 A casa | «Por fora · Sem pressa · Por dentro» em cartaz de ecrã inteiro: as três palavras em degraus (também no telemóvel), a entrar uma a seguir à outra; cada uma leva ao seu momento. Era «O dia é vosso / A casa também» | «esta mensagem é forte; deveria ficar mais visível e enquadrável no ecrã com alguma estilização» (15/11): feito assim; por ver ao vivo |
| 3 Os espaços | Três momentos, cada um num ecrã. A palavra do momento é o título, grande, com o desenho do cartaz («Por fora» sobre a fotografia, «Sem pressa» em itálico, «Por dentro»), com «1 / 3» e um traço por cima e a frase e o texto por baixo; uma fotografia principal e três ou quatro atrás, a rolar devagar. Eram «Primeiro, lá fora» e três blocos (Alpendre · Sala e cozinha · Quartos e banho) com uma fotografia cada | o mesmo pedido da parte 2 (15/11): feito assim; por ver ao vivo |
| 4 Fecho e régua | «Há dias em que não é preciso mais nada» e «Há mais casa para descobrir»: 19 fotografias pequenas a rolar, por ordem diferente em cada visita, sem casas de banho. Era «A casa, num relance», uma fila para arrastar | por dizer |
| 5 Montemor, N2 e onde estamos | «Montemor-o-Novo também é a estadia» com dez fotografias da vila a rolar; a Ecopista do Montado; um programa de duas noites (sexta · sábado · domingo); ligações ao Visit Montemor, à ecopista e à Rota da N2; o mapa abre a ficha «Monte Casa Branca». Subiu para logo a seguir à casa. Era «O Alentejo mesmo à porta», no fim da página, com uma fotografia do alpendre e dois textos | por dizer |
| 6 A galeria | Chama-se «Passear pelo Monte» e tem os álbuns do Zenfolio pela mesma ordem: O Monte 49 · Os Quartos 12 · A Quinta 18 · Montemor-o-Novo 14. Entraram três fotografias da pasta do verão que o Diogo viu a 15/11: as duas fachadas do fim de «O Monte» (a 51 e a 52) e a casa ao longe, vista do campo (a 34), em «A Quinta». O «antes e depois» saiu. Era «Fotografias»: Monte e exterior 32 · Sala, cozinha e biblioteca 22 · Quartos e banho 13 · Antes e depois 4 · Montemor-o-Novo 1 | a 34, a 51 e a 52: «sim entram» (16/11); o resto por dizer |
| 7 Antes de chegar | «Para se sentirem em casa», sete perguntas em duas colunas; saem a limpeza, o pagamento e as plataformas; a saída pode ficar para as 18h quando ninguém entra a seguir. Era «Perguntas frequentes», com oito | por dizer |
| 8 Quem já ficou | Dez frases curtas, uma de cada vez, e as três notas em anel (Booking 10 · Airbnb 4,95 · Google 5,0): só a nota e o nome, sem ligações para as plataformas e sem o número de avaliações. Era «Quem cá esteve», com uma só opinião, comprida, do Airbnb de 2023 | as três notas: sim, sem ligações e sem o número de avaliações (15/11); o resto por dizer |
| 9 Contactos e rodapé | «Falamos? · Contem-nos os vossos planos»; rodapé com o registo, a firma e a morada; **saem as três ligações pequenas para o Airbnb, o Booking e o Vrbo**; no ensaio, o número da versão. Era «Venham conhecer a casa, falem connosco», com as três ligações no rodapé | «retirar Airbnb, Vrbo, Booking» (15/11): feito |
| 10 Menu completo | A casa (com Por fora · Sem pressa · Por dentro) · Montemor-o-Novo · Nacional 2 · Passear pelo Monte · Antes de chegar · Quem já ficou · Contactos. Era A casa · Descobrir · Fotografias · Avaliações · Montemor-o-Novo · Nacional 2 · Perguntas · Contactos | «não se chama Galeria» (15/11): já diz «Passear pelo Monte» em todo o lado |
| 11 Painel das datas | «Os vossos dias · Quando vos apetece vir?»; «As contas, sem surpresas» em três linhas (estadia · limpeza · total); saída até às 18h quando ninguém entra a seguir, sem falar no pôr do sol; tempo com ícones de traço e, para datas ainda longe, a média dos últimos anos. **No telemóvel o pedido abre só com o nome e o email**; o telefone e a mensagem abrem com um toque e o WhatsApp e o Email ficam lado a lado. Era «Simulem a estadia», com a conta numa linha e o aviso do pôr do sol | «rearranja para ficar mais leve» no telemóvel (15/11): feito assim; por ver ao vivo |
| 12 Barra de baixo | Sem mudanças (nota 15: «está bem, manter») | — |
| Toda a página | As ligações dos menus rolam até ao sítio sem deixar «#…» no endereço: a página deixou de abrir a meio | por dizer |

### V1 · 8/11/2026 · a primeira versão em `novo.`

- **Publicada:** 8/11/2026, deploys do site n.º 5 (20h12 UTC, commit `3c73fd9`) e n.º 7 (20h30 UTC, commit `17198b1`: o mesmo site com o
  nosso ícone e fora dos motores de busca). **Referência:** o commit `17198b1` (sem etiqueta: é anterior a este registo e o GitHub não
  deixa etiquetar commits antigos). Esteve no ar de 8/11 a 16/11/2026.
- **Capturas:** `docs/versoes/v1/` · **De onde vem:** o site em PHP feito a partir do desenho do Lovable (7/11), verificado e corrigido.
- **Ordem da página:** capa → «O dia é vosso / A casa também» → descobrir a casa (lá fora, alpendre, sala e cozinha, quartos e banho) →
  «A casa, num relance» → quem cá esteve → perguntas frequentes → fotografias → onde estamos (Montemor e N2) → contactos.

| Parte | Como era | O que o Diogo achou (notas de 15/11) |
|---|---|---|
| 1 Capa | «Uma casa inteira no Alentejo», em baixo à esquerda, com a fotografia ampliada e uma sombra por cima; menu de cima A casa · Descobrir · Fotografias · Avaliações · Montemor-o-Novo | pediu menos sombra, outro enquadramento, o título em cascata e outro menu (notas 2, 5 e 7) |
| 2 A casa | «O dia é vosso / A casa também» | a página abria aqui a meio (nota 1); pediu «Por fora · Sem pressa · Por dentro» (nota 8) |
| 3 Os espaços | «Primeiro, lá fora» com a mesma fotografia da capa; Alpendre · Sala e cozinha · Quartos e banho, uma fotografia cada | pediu outra fotografia e mais expressivas (nota 6b) |
| 4 Fecho e régua | «Há dias em que não é preciso mais nada» e «A casa, num relance» (fila de fotografias para arrastar) | — |
| 5 Montemor, N2 e onde estamos | «O Alentejo mesmo à porta», distâncias, botão do mapa (alfinete), um texto sobre Montemor e outro sobre a N2 | pediu a mensagem «também é a estadia», fotografias a rolar, um programa de duas noites e o mapa na ficha (notas 11 e 12) |
| 6 A galeria | «Fotografias», cinco álbuns, com quatro miniaturas de «antes e depois» | pediu os álbuns como no Zenfolio e sem «antes e depois» (notas 8 e 9) |
| 7 Antes de chegar | «Perguntas frequentes», oito perguntas | pediu «Antes de chegar» e outro tom (nota 10) |
| 8 Quem já ficou | «Quem cá esteve», uma opinião comprida | pediu frases curtas e várias (nota 13) |
| 9 Contactos e rodapé | «Venham conhecer a casa, falem connosco» | pediu «Falamos? · Contem-nos os vossos planos» (nota 14) |
| 10 Menu completo | A casa · Descobrir · Fotografias · Avaliações · Montemor-o-Novo · Nacional 2 · Perguntas · Contactos | pediu que seguisse o que foi trabalhado (nota 16) |
| 11 Painel das datas | «Simulem a estadia», conta numa linha, aviso «podem ficar até ao pôr do sol» ao domingo | pediu outro tom, 18h sem pôr do sol e o tempo como no Lovable (nota 17) |
| 12 Barra de baixo | Menu · Contacto · Verificar disponibilidade | «está bem, manter» (nota 15) |

## Para quem monta (Claude ou outro assistente)

**Regra:** cada publicação em `novo.` é uma versão; nenhuma vai para o servidor sem número e sem ficha aqui.

**Fechar uma versão (antes do «Lança»):**
1. Subir o número e a data em `site/versao.json` e juntar a versão a `docs/versoes/versoes.json` (data e estado, para as legendas;
   o `commit` fica vazio até ser publicada). A data é a do dia em que vai para o ar: acerta-se antes do «Lança» (a V2 nasceu a 15/11 e
   foi publicada a 16/11; é esta que a página mostra).
2. Escrever a ficha `### V<N> · …` neste ficheiro, por cima das outras: o que mudou em cada parte face à anterior.
3. Fotografar: `bash demo/ferramentas/site/versao/fotografar.sh <N>` (grava `docs/versoes/v<N>/`, computador e telemóvel).
4. Lado a lado com a anterior, para mostrar ao Diogo: `python3 demo/ferramentas/site/versao/comparar.py <N-1> <N> <pasta>`.
5. Testes (`bash demo/ferramentas/site/testar-site.sh`), commit, push, «Capturas» verde, ensaio a seco.

**O que o deploy faz sozinho** (`.github/workflows/deploy-site.yml`): pára se `site/versao.json` não tiver número, se faltar a ficha
`### V<N> · ` aqui, ou se a versão N já tiver sido publicada com outro conteúdo (é preciso subir o número); no fim de um envio a sério
cria a etiqueta `novo-v<N>` no commit enviado (`raiz-v<N>` quando for para `montecasabranca.pt`).

**Depois de um envio a sério (à mão, logo a seguir):** escrever na ficha a data, o n.º do deploy e o commit; em `versoes.json`, o
identificador **completo** do commit em `commit` (`commit_raiz` quando for o site a sério), a etiqueta e o estado. É por esse commit
(ou pela etiqueta) que o deploy sabe que a versão já foi publicada e que se vai buscar uma parte mais tarde.

**Confirmar o que está no ar sem enviar nada:** workflow manual «Verificar o site (só lê)» (`.github/workflows/verificar-site.yml`).
Faz pedidos ao site como um visitante: a página e a versão que mostra, a proteção do ensaio, cada fotografia referida na página, as
portas (previsão, conta, calendário, médias do tempo) com os segundos de cada uma, e o mesmo pedido ao arquivo do Open-Meteo feito do
GitHub, para comparar. A sessão do Claude não chega ao site (a rede dela não deixa); os computadores do GitHub chegam.

**Etiquetas: o que se pode e o que não se pode.** A sessão do Claude não consegue enviar etiquetas para o GitHub (403; só commits em
`main`), por isso é o deploy que as cria. O GitHub só deixa um workflow etiquetar um commit cujos ficheiros de `.github/workflows` sejam
iguais aos de `main` nesse momento: funciona no envio normal (envia-se o commit que está em `main`) e falha para commits antigos. Por isso
**a V1 não tem etiqueta** (tentado a 15/11, recusado) e a referência dela é o commit `17198b1`. Se a etiqueta de um envio falhar, o envio
fica feito na mesma: vale o commit escrito aqui, e pode tentar-se o workflow manual «Etiqueta de versão do site». Para usar as etiquetas
na sessão: `git fetch origin 'refs/tags/novo-v*:refs/tags/novo-v*'`. Uma etiqueta de versão nunca se muda nem se apaga.

**Repor uma parte de uma versão anterior:**
1. Ver como era: as capturas de `docs/versoes/v<N>/` e o código dessa versão, pelo commit da ficha (ou pela etiqueta, se houver):
   `git show 17198b1:site/partes/<ficheiro>` e `git diff 17198b1 HEAD -- site/partes/<ficheiro> site/conteudo.php site/assets/css/site.css`.
2. Trazer para a versão atual só essa parte: o ficheiro de `partes/`, as chaves de `conteudo.php` e o bloco do `site.css` que lhe
   pertencem (tabela «As partes da página»), acertando os nomes que mudaram entretanto (ex.: `#casa` → `#a-casa`). Nunca repor a pasta
   `site/` inteira nem desfazer o resto.
3. Fechar como versão nova, com a nota «<parte> reposta da V<N>», e mostrar ao Diogo as duas lado a lado antes do «Lança».

**As capturas são feitas como o ensaio está no ar:** sem as portas da app (#189–#192 ainda não existem), com o calendário de exemplo e a
conta feita pelo site; o tempo é de ensaio. Quando as portas existirem, o `fotografar.sh` passa a usar a app de ensaio.
