# Contrato das portas da app para o site · v1.2 · 7/12/2026 (v1.1 de 6/12/2026 · v1.0 de 13/10/2026, S16)

**O que é:** a especificação das quatro portas que o site `montecasabranca.pt` vai usar na app `app.montecasabranca.pt`, escrita pelo Claude
antes de existirem, pelo acordo v1.1 (secções 0, 8 e 9). Serve ao ChatGPT para desenhar o calendário, o simulador e o formulário contra dados
reais, e à sessão APP que fizer cada porta. Cada uma nasce numa sessão APP com o seu número `#`,
stub, teste de fumo, ensaio e «Lança», pelas regras do `CLAUDE.md` da app. Copia-se para `docs/integracao-app/` do repositório do site na fase 0.

**Estado a 7/12/2026:** #189, #190 e #191 **feitas** (`lib/site.php` + os três ficheiros na raiz; prova em `docs/ferramentas/site/`);
**#201** (os totais do contador do site, secção 6) **feita** (`lib/site_medida.php` + `site_medida.php`); #192 (avaliações) por fazer.

### O que mudou da v1.1 para a v1.2 (uma diferença)

1. **Uma quinta porta, `site_medida.php` (#201, secção 6).** Pedido do Diogo de 6/12/2026: «Colocar um contador de leads do site
   […] E coloca na app um novo KPI para medir o site». O site conta as visitas ele próprio (sem cookies, sem guardar o IP) e
   entrega à app, de hora a hora, os totais de cada dia: só contagens. Usa a mesma chave da porta dos pedidos. Nada muda nas
   outras quatro portas.

### O que mudou da v1.0 para a v1.1 (seis diferenças, todas nascidas de ler o código da app antes de escrever as portas)

1. **Um pedido do site não cria uma reserva (secção 3).** Na app uma reserva «por confirmar» segura logo as datas: sai no
   calendário que o Airbnb, a Booking e o Vrbo leem e trava qualquer outra reserva para as mesmas noites. Se o formulário público
   criasse reservas, qualquer pessoa fechava o calendário das plataformas sem pagar nada, e a regra P2 do acordo («os pedidos não
   bloqueiam datas») ficava por cumprir. O pedido passa a ficar numa tabela própria (`site_pedidos`), aparece em Avisos no grupo
   «Pedidos do site», com aviso no telemóvel, e só passa a reserva quando o Diogo toca em «Criar a reserva» (ou o diz ao DVM).
   A resposta ao site traz em `codigo` o **número do pedido** («12»), não um código de reserva.
2. **«Ocupado» é o que as plataformas já veem (secção 1).** Em vez de «só Confirmadas e uso próprio», a porta usa a definição única
   da app (Etapa D): reservas não canceladas (as «por confirmar» que o Diogo registou incluídas), bloqueios manuais, datas vindas
   dos calendários das plataformas ainda por registar, e as noites órfãs. Os pedidos do site continuam a não contar.
3. **A chave nasce na app (secção 3).** Em vez de se escrever à mão nos dois `config.php`, a app cria-a em
   `privado/site_chave.php` e o envio do site lê-a no servidor. `site_chave` no `config.php` da app, se existir, prevalece.
4. **A porta da conta aceita `lingua=en` (secção 2)** e devolve também `detalhe` (uma linha por noite, que o site usa para dizer
   «duas épocas») e `mensal`. As regras leem-se da tabela de épocas: uma época com mínimo de 7 ou mais noites é «à semana», de
   sábado a sábado; o preço mensal é `mensal ÷ 28` por noite quando todas as noites são de épocas com mensal.
5. **Limites (secção 3):** além do limite por endereço (6.º numa hora, 21.º num dia), um teto de 50 pedidos por dia para todos
   (`definicoes.site_limite_dia`), para o telemóvel não ser inundado. A tabela guarda só pedidos aceites; os filtrados (armadilha,
   rápidos de mais) e os recusados pelo limite ficam só no `registo`.
6. **Dados pessoais (secção 3):** o prefixo do IP sai ao fim de 30 dias; nome, email, telefone e mensagem de um pedido apagam-se
   ao fim de 13 meses (fica a linha, para as contas).

Números reservados: **#189** `site_ocupacao.php` · **#190** `site_tarifa.php` · **#191** `site_prereserva.php` · **#192** `site_avaliacoes.php`.
Pela v1.2 do acordo (S17), as duas de leitura (#189, #190) podem fazer-se em paralelo com o design; as outras duas só depois do «passa ao Claude».

## 0. Regras comuns

- Ficheiros na raiz da app, em PHP, `declare(strict_types=1)`, `require_once lib/db.php`, sem sessão PHP (não há login; nada de `session_start()`),
  marcas do cronómetro (`crono()`), linha no `registo` só quando se escreve ou falha.
- Resposta sempre JSON UTF-8 (`Content-Type: application/json; charset=utf-8`), nunca HTML; códigos HTTP com sentido (200, 201, 400, 401, 409, 422, 429, 503).
- CORS: `Access-Control-Allow-Origin` só para `https://montecasabranca.pt` e, enquanto houver ensaio, `https://novo.montecasabranca.pt`
  (lista em `definicoes.site_origens`); sem cookies, sem credenciais; `OPTIONS` responde 204.
- Datas em ISO `AAAA-MM-DD`; a saída é exclusiva (a noite de 7 → 8 ocupa só o dia 7), como em `reservas.check_out`.
- Nunca: nomes, códigos de reserva de terceiros, canal, valores de reservas, emails, telefones, `config.php`, feeds iCal.
- Erros genéricos para o visitante: `{"ok":false,"erro":"<codigo>","mensagem":"<frase em PT>"}`; nada de SQL, caminhos ou pilhas.
- Ensaio sem servidor: o stub da app responde às quatro com `STUB_SITE=1`; os testes T-P1.1–T-P1.6 e T-P2.1–T-P2.5 do acordo correm aí antes do deploy.

## 1. `site_ocupacao.php` · #189 · leitura

**Pedido:** `GET /site_ocupacao.php?de=2027-01&ate=2027-06` (meses inclusivos; sem parâmetros = mês corrente + 11; máximo 18 meses).

**Resposta 200:**
```json
{"ok":true,"de":"2027-01-01","ate":"2027-07-01",
 "ocupado":[{"de":"2027-03-05","ate":"2027-03-08"},{"de":"2027-04-02","ate":"2027-04-09"}],
 "gerado_em":"2027-01-10T10:00:00+00:00"}
```
- `ocupado` (v1.1) = tudo o que a app dá como ocupado às plataformas e que toca o intervalo (`icalIntervalosConhecidos()` +
  `icalOrfas()` de `lib/ical.php`, sem os campos pessoais): reservas não canceladas, uso próprio, bloqueios manuais, datas dos
  calendários das plataformas por registar e noites órfãs; intervalos seguidos juntos. **Os pedidos do site não entram** (P2: os
  pedidos não bloqueiam datas). Canceladas nunca.
- Cabeçalhos: `Cache-Control: public, max-age=300` (só desempenho; o site escreve «datas indicativamente livres»).
- Erros: 400 `intervalo` (datas inválidas ou > 18 meses).

## 2. `site_tarifa.php` · #190 · leitura

**Pedido:** `GET /site_tarifa.php?entrada=2027-05-14&saida=2027-05-17&pax=6`

**Resposta 200 (estadia possível):**
```json
{"ok":true,"entrada":"2027-05-14","saida":"2027-05-17","noites":3,"pax":6,
 "epoca":"Primavera","noite":330.00,"dormidas":990.00,"limpeza":180.00,"total":1170.00,
 "min_noites":2,"avisos":[],"regras":["Entrada a partir das 16h","Saída até às 11h"],
 "calculado_em":"2027-01-10T10:00:00+00:00"}
```
- Conta = `orcamento(entrada, saida, 1)` (canal Particular, a tarifa privada do ano da entrada; limpeza por `limpezaDoAno()`); mensal 28+ noites
  nas épocas que o têm; verão sáb→sáb; os avisos vêm como texto PT.
- **Resposta 200 com `ok:false`** quando a estadia não cumpre as regras (não é erro HTTP): `{"ok":false,"erro":"min_noites","mensagem":"Nesta
  época o mínimo são 2 noites","min_noites":2}` · `erro:"verao_sabado"` · `erro:"passado"` · `erro:"pax"` (máx. 8) · `erro:"sem_tarifa"` (ano sem
  tarifa carregada; o site cai para «contacte-nos»).
- Sem cache (`Cache-Control: no-store`). O site guarda `total` como `preco_mostrado` para a pré-reserva.
- Erros HTTP: 400 `datas` (formato, saída ≤ entrada, > 60 noites).

## 3. `site_prereserva.php` · #191 · escrita (só servidor a servidor)

**Quem chama:** só `public/prereserva.php` do site, com o cabeçalho `X-Site-Chave: <segredo>` (igual em `site_config.php` do site e em
`config.php` → `site_chave` da app). O browser do visitante nunca chama esta porta; chama o `prereserva.php` do site, no mesmo domínio.

**Pedido:** `POST /site_prereserva.php`, corpo JSON:
```json
{"pedido_id":"6f1c2a4e-…(UUID gerado pelo site)","nome":"Ana Martins","email":"ana@exemplo.pt","telefone":"+351 9…",
 "entrada":"2027-05-14","saida":"2027-05-17","pax":6,"mensagem":"Podemos levar o cão?","preco_mostrado":1170.00,
 "lingua":"pt","origem":"precos","ip":"<ip do visitante, para o limite>","segundos_a_preencher":42,"armadilha":""}
```

**Resposta 201 (pedido guardado):**
```json
{"ok":true,"codigo":"12","estado":"pedido recebido","total":1170.00,
 "mensagem":"Recebemos o vosso pedido para 14–17/mai/2027 (n.º 12). O Diogo responde em breve por WhatsApp ou email."}
```
(v1.1: `codigo` é o número do pedido; o que se segue é o texto da v1.0, onde «cria a reserva» se lê «guarda o pedido em
`site_pedidos`, estado `novo`», e `reservas.site_pedido_id` se lê `site_pedidos.pedido_id`.)
- A app: valida campos (422 `campos` com a lista) → `conflitos(entrada, saida)` com Confirmada/uso próprio → 409 `ocupado` → recalcula
  `orcamento()`; se `total ≠ preco_mostrado` → 409 `preco` com `{"preco_mostrado":1170,"preco_app":1230}` e só um segundo POST com
  `"confirmo_preco":true` cria → mínimos/regras → 409 `min_noites` etc. → cria a reserva: `estado` «Por confirmar», `canal_id` 1 (Particular),
  `codigo` = `proximoCodigo()`, `site_pedido_id` = `pedido_id`, nome/email/telefone/pax/datas/notas (a mensagem vai para as NOTAS com «Pedido pelo
  site»), valores pelo `orcamento()` → `registar('info','site',…)` → `pushEnfileirar()` tipo `site_prereserva` («Pedido do site: Ana Martins,
  14–17/mai, 1 170 €»; se houver outro Por confirmar nas mesmas datas, acrescenta «há outro pedido para estas datas»).
- **Idempotência:** `pedido_id` já existente em `reservas.site_pedido_id` → 200 com a mesma resposta de antes, nada criado; mesmo email + mesmas
  datas nas últimas 24 h → idem, devolve o pedido existente.
- **Abuso:** tabela `site_pedidos` (id, ip_prefixo /24, pedido_id, resultado, criado_em): > 5 por IP na última hora ou > 20 no dia → 429
  `limite`; `armadilha` não vazia ou `segundos_a_preencher < 5` → 200 `{"ok":true,"estado":"pedido recebido"}` **falso**, nada criado, linha no
  `registo`; `X-Site-Chave` ausente ou errada → 401 `chave`, nada criado.
- `registo` guarda código, resultado e IP /24; a mensagem e os contactos ficam só na reserva.
- SQL (em `sql/`, aplicado pela Versão): `ALTER TABLE reservas ADD site_pedido_id CHAR(36) NULL, ADD UNIQUE (site_pedido_id)` ·
  `CREATE TABLE site_pedidos (…)` · `INSERT INTO definicoes … site_origens`.

**Do lado do site (`public/prereserva.php`, Claude):** recebe o formulário, gera o `pedido_id` se não vier, junta o IP e o tempo, chama a app com a
chave e 5 s de limite; traduz a resposta para o visitante («pedido recebido · n.º 2027_03» / «o valor atualizado é X €; confirma?» / «estas datas
deixaram de estar livres» / em falha: «não foi possível registar o pedido; fale connosco pelo WhatsApp ou email», com os dois botões).

## 4. `site_avaliacoes.php` · #192 · leitura

**Pedido:** `GET /site_avaliacoes.php?lingua=pt` (ou `en`; opcional `n=6`).

**Resposta 200:**
```json
{"ok":true,"media":4.9,"n":12,
 "avaliacoes":[{"nota":5,"texto":"…","nome":"Marie","pais":"FR","mes":"2026-08","lingua":"en"}]}
```
- Só avaliações com `avaliacoes.publicar_site = 1` (coluna nova, SQL em `sql/`), marcadas pelo Diogo uma a uma no cartão Avaliação da reserva
  (uma caixa «Publicar no site», mudança pequena no `reserva.php`, no mesmo `#192`). Nome = primeiro nome; país pela ficha; nunca o email.
- `media` e `n` contam todas as avaliações com nota global (publicadas ou não); o texto só das publicadas.
- `Cache-Control: public, max-age=3600`.

## 5. Ordem e dependências

1. **#189 e #190** (leitura) podem fazer-se já, numa sessão APP, sem SQL (só `site_origens` em `definicoes`, que nasce ao guardar). O site de
   ensaio do ChatGPT pode chamá-las a partir de `file://` só se o CORS o permitir: para o ensaio, `definicoes.site_origens` aceita também `null`
   (origem de ficheiro local) **enquanto o site não estiver no ar**; retira-se na fase 4.
2. **#191 e #192** depois do «passa ao Claude»: precisam do `prereserva.php` do site, da chave nos dois lados e do SQL.
3. Qualquer mudança a este contrato é uma versão nova deste ficheiro (v1.1, v1.2…) e, se mudar uma regra do acordo, uma versão do acordo.

## 6. `site_medida.php` · #201 · escrita (só servidor a servidor) · os totais do contador do site

**Pedido:** `POST /site_medida.php`, cabeçalho `X-Site-Chave` (a mesma chave da secção 3), corpo JSON até 400 kB:
```json
{"sitio":"raiz","versao":1,
 "dias":[{"dia":"2026-12-07","dados":{"v":1,"visitas":12,"visitantes":10,"paginas":14,"saltos":3,"com_contacto":2,"pedidos":1,
   "lingua":{"pt":9,"en":3},"canal":{"pesquisa":5,"direto":4,"social":2,"ia":1},"origem":{"Google":5,"Direto":4,"Instagram":2,"ChatGPT":1},
   "campanhas":{"Instagram / bio":2},"pais":{"PT":8,"ES":2,"GB":1,"?":1},"aparelho":{"telemovel":9,"computador":3},
   "sistema":{"iOS":7,"Android":2,"Windows":3},"navegador":{"Safari":7,"Chrome":5},"lingua_browser":{"pt":8,"en":3,"es":1},
   "horas":[0,0,…24 números],"tempo":{"soma":1234,"media":103,"mediana":61,"faixas":{"ate10":3,"ate30":2,"ate60":1,"ate180":4,"mais":2}},
   "rolagem":{"25":10,"50":8,"75":5,"100":3},"seccoes":{"inicio":12,"a-casa":9,…},"saida":{"inicio":3,"galeria":2,…},
   "funil":{"visitas":12,"datas":4,"preco":3,"pediu":1},"contactos":{"pediu":1,"whatsapp":1},"acoes":{"foto":4,"menu":3},
   "procura":{"2027-05":2},"noites":{"soma":6,"n":2},"pessoas":{"soma":12,"n":2},
   "robos":{"ia":{"GPTBot":2},"pesquisa":{"Googlebot":3},"partilhas":{"WhatsApp":1},"outros":7}}}]}
```
- `sitio`: `raiz` (montecasabranca.pt), `novo` (o ensaio) ou `ensaio` (máquinas de teste). Cada sítio conta-se à parte.
- `dias`: até 62; cada dia traz o dia inteiro até à hora da entrega e **substitui** o que a app tinha para esse dia. O site manda
  os dias que a app ainda não tem fechados e o de hoje.
- **Só contagens.** Nenhuma linha de visita, nenhum IP, nada que identifique alguém. A app reduz o que chega ao que conhece
  (os quadros e números acima, nomes curtos, inteiros): o resto é deitado fora.

**Resposta 200:** `{"ok":true,"sitio":"raiz","dias":2}` · **401** `chave` · **400** `corpo` (sem `dias`, ou sítio desconhecido) ·
**413** corpo grande demais · **405** outro método · **503** `app` (a tabela ainda não existe: SQL por aplicar).

**Na app:** tabela `site_medidas` (sítio, dia, dados em JSON, quando chegou; `sql/2026-12-07_201_site_medidas.sql`); a página
**… → KPI → Site** (`kpi_site.php`) soma os dias de um período e mostra: resumo · de onde vêm · quem visita · por onde passam ·
do interesse ao pedido · quando visitam · robôs e assistentes · dia a dia.
