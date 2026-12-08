# site-montecasabranca · CLAUDE.md (memória e regras do Claude Code para o site)

**Ficheiro de arranque, escrito a 13/10/2026 a pedido do Diogo, ANTES do «passa ao Claude».** Pelo acordo v1.2 este ficheiro é do Claude
(só ele o escreve) e nasce no dia da passagem; o Diogo mandou antecipá-lo para a próxima conversa SITE abrir já neste repositório com a memória
certa. Até ao «passa ao Claude» o Claude **só lê** este repositório: não toca em `design/`, `docs/`, `public/`, `src/` nem `.github/`. Este é o
único ficheiro que escreveu aqui antes da passagem.

## 1. O que é isto

O site público do Monte Casa Branca, `montecasabranca.pt`. A app de reservas vive noutro repositório (`appmontecasabranca`, privado,
`app.montecasabranca.pt`) e é a única fonte de verdade de disponibilidade, tarifas, pré-reservas e avaliações; o site fala com ela por portas
HTTPS, nunca pela base de dados nem entre repositórios.

**A regra é o ACORDO DE TRABALHO v1.2 (13/10/2026), aprovado pelo Diogo, pelo ChatGPT e pelo Claude.** Texto integral em
`appmontecasabranca/docs/temas/site/chatgpt/2026-10-13_acordo_dois_repositorios_v1.2.md` (+ `.pdf`); cópia a entrar em `docs/decisoes/` deste
repositório pelo ChatGPT (fase 0). Qualquer alteração é uma versão nova (v1.3…), com diferenças listadas, validada pelos três; nada se muda na conversa.

## 1a. O Monte e quem nos visita (brief do Diogo, 16/10; o mesmo que deu ao ChatGPT)

Texto integral, factos novos e leitura técnica em `appmontecasabranca/docs/temas/site/2026-10-16_brief_diogo_conceito_perfis.md`. O essencial:
- **Conceito:** o espelho do que o Diogo mais gostou em anos de Airbnb e nada do que detestou. **O oposto do «rústico» alentejano**: casa
  moderna, conforto de casa de cidade (classe média alta), no campo (piscina, silêncio, ar puro, espaço para amigos). 270 m², 4 quartos,
  8 pessoas, AC em todas as divisões, lareira na biblioteca, tudo novo, cozinha equipada para mais do que 8 (copos de vinho incluídos),
  roupa de cama e colchões novos, animais de companhia bem-vindos, zona exterior de uso livre, ovelhas de vez em quando. Sem check-in presencial.
- **O argumento da época baixa:** entrar sexta à noite e sair domingo às 11h é aproveitar um dia; **aqui fica-se até ao fim do domingo**
  (quando não há entrada nesse dia; a porta #189 chega para o dizer). 80–90 % dos hóspedes vêm de Lisboa, a 1 h.
- **Três perfis por época:** out–mar famílias em escapadinha (1 pagante, preço a competir) · abr–jun e set casais 25–35 com amigos que
  **dividem as contas** · jul–ago 1 pagante abastado (semana sáb–sáb, família, «o avô que paga»). **Predominância dos 45–65**: value for
  money próximo do estilo de vida deles; os mais novos sem formalidade, mas nada de «casa de surf com cocktail».
- **Objetivo:** encontrar mais gente na época baixa e **ser apanhado pelas pesquisas em LLM** («alojamento perto de Évora para 8»): texto
  corrido com números exatos em cada página, `FAQPage`, `VacationRental` completo, `llms.txt`, PT e EN. Os KPI da app (`lib/kpi.php`) informam
  a dinâmica (fim de semana vs semana, estadia média por época, distrito de origem, antecedência); o site não os lê.
- **Radar (sem data):** o site virar app à chegada (guia da casa em `/guia/`, `noindex`, ligado pela mensagem T6 da app): eletrodomésticos,
  «e se ficarem sem água», restaurantes, passeios. Só com a lista do Diogo.
- **Widget do tempo (Diogo, 16/10):** próximos dias em Montemor-o-Novo na página de entrada; no simulador, o tempo por dia da estadia
  (previsão até 16 dias, depois média dos últimos anos) e a hora do pôr do sol no domingo. Open-Meteo pelo browser, coordenadas da casa,
  sem dados do visitante, some se falhar; segundo serviço externo a seguir ao Google Fonts (brief, secção 7.8).
- **Por confirmar pelo Diogo:** 3,2 ha (brief) ou 3,6 ha (MyBestHotel 2022); regra miúda dos animais.

## 1b. Papel do Claude nesta fase: MONITOR (regra do Diogo, 17/10)

«Não quero que comeces a fazer código algum sem fechar com ele os básicos. Nesta fase tens de servir como monitor e registar o que está a ser
feito e ajudar a perceber se o que está a ser repensado do outro lado inviabiliza o que temos feito. Só quando eu achar que do outro lado está
algo coerente é que te digo para começares a agir.» Logo, em cada sessão SITE até ao «começa a agir»: ler o que o ChatGPT entregou
(`git log`, `docs/decisoes/`, `design/`), registar na memória, e **avisar o Diogo só quando algo contradiz** o acordo v1.2, o contrato das
portas (`contrato_portas_v1.md`), o `FACTOS.md`, a stack da secção 6 ou as portas #189/#190. **Zero código** (site e app, portas incluídas),
**zero propostas de desenho**. As sugestões aceites (S22–S24) passaram ao ChatGPT pelas linhas 12–14 da secção 8 do brief; a S23 fica como nota
técnica para a construção.

**Atualização 17/10 (cerca das 19h20): a demo incremental.** Instrução do Diogo, registada pelo ChatGPT em
`docs/decisoes/2026-10-17_demo_incremental_handoff_claude.md` (+ `aprovadas.md` e `pendentes.md`): «Prepara para fazer um site demo para que
seja testado. Passa ao Claude informação para fazer a demo à medida que formos fazendo avanços.» O papel de monitor **deixa de impedir só
este trabalho delimitado**: a área `demo/` (código do Claude), a implementação de cada entrega de design do ChatGPT como revisão da demo
(rascunho até o Diogo apreciar), os testes e o endereço de teste privado. Continua tudo o resto: zero desenho de raiz, zero produção em
`public/`/`src/`, zero portas, zero publicação no domínio, nada na app. Não é o «passa ao Claude» nem o «Lança». Regras da demo em
`demo/LEIA-ME.md`; revisões em `demo/REGISTO.md`; estado atual em `demo/versao.json`. Não copiar `interacao.js` das propostas rejeitadas.

## 2. Papéis (acordo, secção 2)

- **Diogo** decide tudo por olho e por escrito; cria acessos; autoriza cada deploy («Lança»); faz as tarefas de painel (Amen, DNS, Linktree, Google).
- **ChatGPT** faz o design e o look and feel em HTML e CSS, escolhe as fotos por zona, escreve os textos PT das páginas, faz QA. **Gere este
  repositório até à conformidade.** Não escreve código de produção nem toca na app.
- **Claude Code** faz todo o código: o site gerado a partir do design, PT e EN, simulador, formulário, SEO e LLM, testes, capturas, workflow de
  deploy, as portas na app (em sessões APP, pelas regras da app), publicação na Amen. **Não propõe desenho de raiz** (três propostas vetadas:
  v2, direções A/B/C, v3). Entra neste repositório só depois do «passa ao Claude».

## 3. Pastas e quem escreve onde (acordo, secção 3)

| Pasta | Dono |
|---|---|
| `design/` (HTML + CSS entregues, `LEIA-ME.md` do sistema) | ChatGPT |
| `docs/identidade`, `docs/fotografia`, `docs/design`, `docs/conteudos` (PT), `docs/decisoes` | ChatGPT (até à passagem; depois cada um no seu) |
| `docs/conteudos` (EN e ficheiro final), `docs/integracao-app` | Claude (o ChatGPT revê) |
| `public/imagens`, `public/marca`, `public/fontes` | ChatGPT e Diogo |
| `public/*.html`, `public/prereserva.php`, `src/`, `.github/workflows/`, `CLAUDE.md` | Claude |

`main` é a verdade. `git fetch` + `git pull --rebase origin main` antes de escrever e antes do push; **nunca `--force`**; conflito pára e avisa
o Diogo. Commits «SITE · assunto»; os do Claude levam o link da sessão. Nenhum deploy decorre de um commit. Ficheiros gerados não se editam à mão.

## 4. Como o Claude abre uma sessão neste repositório

1. Ler este ficheiro (entra sozinho).
2. Juntar o repositório `appmontecasabranca` à sessão **só para ler** e ler lá o `CLAUDE.md` (secções 1, 5, 6 e 10) e o `docs/temas/SITE.md`,
   que é a memória do tema SITE até à passagem (estado, decisões, S1–S18, DESCONHECIDOS, dez linhas para o ChatGPT).
3. Dizer em cinco linhas onde estamos; as perguntas do tema com as respostas do Diogo; os recados; as três linhas «o que vais ver».
4. Verificar o que o ChatGPT fez aqui desde a última vez (`git log`, `docs/decisoes/`, as memórias dele `*_memoria_chatgpt.md`), sem lhe tocar;
   **ler as sugestões S que ele numerou antes de numerar as do Claude** (numeração partilhada).
5. Tudo em português, sempre (também as respostas). **O Diogo trata-se por tu, sempre** (respostas, PDF, folhas, legendas de
   imagens; regra dele desde o início, lembrada a 2/12/2026 depois de eu escorregar para «você» a seguir a um resumo da
   conversa). Fecho de sessão: três sugestões fora da caixa numeradas S19, S20… com sim/não a cada
   uma; depois a memória, commit, push, estado em cinco linhas e o commit.

Enquanto a passagem não acontece, a memória escreve-se em `appmontecasabranca/docs/temas/SITE.md` (juntar a app com escrita para isso).
**No dia da passagem este ficheiro passa a ter as secções Estado · Decisões · Próximo passo, e o `SITE.md` da app passa a apontar para aqui.**

## 5. Lista de conformidade para o «passa ao Claude» (acordo, secção 4)

1. O Diogo disse «sim» a cada página, por olho, no telemóvel, escrito em `docs/decisoes/aprovadas.md` com data.
2. Cada página em `design/` como HTML + CSS que abre do ficheiro, sem build, sem framework, sem serviço externo além do Google Fonts.
3. `design/LEIA-ME.md` com o sistema: fontes, cores (hex), espaçamentos, componentes, blocos por página.
4. Fotos escolhidas pelo nome (Canva `MCB …` ou caminho do Dropbox), em `public/imagens/` em tamanho web (lado maior 1 600 px, JPG 80–85).
   Sem imagens de banco nem geradas.
5. Logótipo autorizado em `public/marca/`.
6. Factos só do `FACTOS.md` com ✓; o resto marcado `[?]`.
7. Telemóvel (390 px) e desktop (1 280 px) desenhados; sem rolagem horizontal.
8. `docs/fotografia/creditos.md` com uma linha por imagem (origem, autor, autorização datada pelo Diogo) e o Diogo escreve «passa ao Claude».

## 6. O que o Claude faz depois da passagem (acordo, secções 7–9)

Stack: HTML, CSS e JS estáticos em `public/`, gerados por `src/gerar.py` (Python 3, biblioteca padrão) a partir de `src/conteudos/*.json` e do
CSS do design; um único PHP, `public/prereserva.php`, com `site_config.php` fora da raiz web (não versionado). PT na raiz, EN em `/en/`.
`robots.txt`, `llms.txt`, schema.org, `sitemap.xml`, favicon, Open Graph. Testes `captura.mjs` e `testes.mjs` em cada push (workflow
«Capturas»); `deploy.yml` manual com `dry_run`, rsync de `public/` para a raiz confirmada, `--delete` só lá dentro, só com o «Capturas» verde;
staging em `novo.montecasabranca.pt` antes do go/no-go do Linktree. As quatro portas da app (#189 ocupação, #190 tarifa, #191 pré-reserva,
#192 avaliações) pelo contrato `contrato_portas_v1.md`; #189 e #190 podem fazer-se já, em sessões APP (v1.2).

## 7. Estado

- **13/10/2026:** repositório criado pelo Diogo com o ChatGPT; árvore do acordo (pastas vazias com `.gitkeep`), README de uma linha,
  `docs/identidade/logo/README.md` (estudo futuro, não aprovado; o logótipo atual mantém-se), `docs/decisoes/2026-10-13_validacao_acordo_v1.2.md`
  (v1.2 validada). Pendentes da fase 0 (ChatGPT): copiar o acordo v1.2, `contrato_portas_v1.md` e `creditos.md`; README, brief e FACTOS.
  Fase 1 por começar: fotos da página inicial pelo nome, 2–3 direções em HTML/CSS mobile-first, veto do Diogo.
- Acesso do Claude testado a 13/10 (app «Claude» do GitHub com «All repositories»). Este `CLAUDE.md` é a única escrita do Claude antes da passagem.
- **16/10 (5.ª sessão SITE, a primeira aberta aqui):** nada mudou neste repositório desde 13/10 (fase 0 do ChatGPT por fazer; conformidade
  0/8). O Diogo colou o brief «conceito, perfis, domingo, LLM» (secção 1a); guardado na app com os factos novos no `FACTOS.md` e a leitura
  técnica; no fecho, o widget do tempo (secção 1a). Nada em `design/`, `docs/`, `public/`, `src/`. **17/10: o ChatGPT fechou a sessão dele em `docs/decisoes/2026-10-17_memoria_chatgpt.md`**
  (S19 convite para reunir o grupo ACEITE · S20 visita filmada FUTURO · S21 mensagem do hóspede → futura app; frente «logo e branding book»
  secundária; observações técnicas às propostas do Claude, aceites no brief, secção 7.9). **Sugestões do Claude renumeradas S22–S24, ACEITES pelo Diogo a 17/10 como ideias a passar ao ChatGPT** (S22 linha de base nos três
  assistentes · S23 pôr do sol calculado no browser, nota técnica · S24 as 20 perguntas dos três perfis pelo ChatGPT); **nenhuma vira código
  até ordem do Diogo (secção 1b: o Claude é monitor).** **Regra:** ler `docs/decisoes/` antes de numerar; a numeração S é partilhada pelos dois assistentes.
  **17/10 · `docs/integracao-app/RECADOS_PARA_O_CHATGPT.md` criado** (pasta do Claude pelo acordo): recado ao ChatGPT para prever o widget do
  tempo no desenho (onde aparece, estados, linha «Dados: Open-Meteo», dados fixos de exemplo no HTML de `design/`). É a segunda escrita do Claude
  neste repositório antes da passagem, a pedido do Diogo; o ficheiro serve para os recados seguintes.
  Em aberto: 3,2 vs 3,6 ha · animais (regra miúda) · S8 · DESCONHECIDOS da Amen · autorização das fotos · «começa a agir».
- **17/10 (6.ª sessão SITE, demo r0):** o ChatGPT entregou entretanto direções A/B/C (`design/direcoes/`), retoma-v2 e o estudo Janela/Índice;
  **tudo rejeitado ou insuficiente pelo Diogo, nenhuma direção aprovada** (`docs/decisoes/2026-10-17_fecho_design_memoria_chatgpt.md`,
  `docs/design/2026-10-17_estudo_inicial_go-nogo.md`). S25/S26 rejeitadas; S27 (teste sem fotos) aceite só depois do primeiro go/no-go e
  ainda por executar. **Próxima sugestão: S28** (conferir `docs/decisoes/` antes). Por instrução do Diogo (secção 1b, atualização), o Claude
  criou a base da demo: `demo/site/` (página neutra «Demo em preparação» + `revisao.html` com revisão/estado/entrega/commit),
  `demo/ferramentas/demo.py` (testar · construir · servir · empacotar · artefacto) e `captura.cjs` (Chromium 390/1280), `versao.json`,
  `REGISTO.md`, `LEIA-ME.md`, `.gitignore` para `demo/_saida/` e `demo/_pacotes/`. Testes e capturas verdes. **Endereço de teste:**
  https://claude.ai/artifact/DdiLqNNHdNeJnF61d4cr3S (página privada do claude.ai; a mesma ligação em todas as revisões; republicar com
  `demo.py artefacto` + Artifact). Sem ambiente de preview no repositório (privado, Pages desligado); `novo.montecasabranca.pt` continua
  DESCONHECIDO e é painel do Diogo. **S28–S30 ACEITES pelo Diogo (17/10, «29 sim 30 sim 28 sim») e feitas:** S28 capturas versionadas em
  `demo/capturas/rN/` · S29 ligação fixa por revisão (`demo.py artefacto --fixa`) + `site/revisoes.html` · S30 workflow «Capturas»
  (`.github/workflows/capturas.yml`, só `demo/`, sem deploy). Ligação fixa r0: https://claude.ai/artifact/Ld3NMAqtE7cyCNxv2Ud7cV.
  **Próxima sugestão: S31.** **r1 (rascunho) = D03 «Casa ao sol»**, entrega do ChatGPT (`design/estudo-d03-2026-10-17/index.html`,
  commit e066def, handoff `docs/design/2026-10-17_d03_casa_ao_sol_handoff.md`), implementada tal qual em `demo/site/` (CSS/JS em
  ficheiros, imagens individuais, `noindex`); **falha técnica encontrada e reportada** (logótipo esticado: `height="354"` sem
  `height:auto`), correção provisória em `demo/site/correcoes-demo.css` e recado em `docs/integracao-app/RECADOS_PARA_O_CHATGPT.md`.
  Cenários (três espaços, menu, painéis, datas) verdes em Chromium. Ligação fixa r1: https://claude.ai/artifact/MYfKqmUJ3qrXSCgQmupCRP.
  **A r1 não está aprovada**: espera o olho do Diogo; não afinar a D03 por iniciativa técnica. Workflow «Capturas» verde no GitHub.
  **Fecho (17/10, cerca das 20h):** a pedido do Diogo, botões «Copiar» ao lado de cada ligação em `demo/site/revisoes.html` (commit
  29eaa38) e as três ligações entregues em texto simples. **Sessão fechada sem sugestões novas (ordem do Diogo); próxima continua S31.**
  **Próximo passo:** o Diogo vê a r1 no iPhone e diz sim/não por escrito (ChatGPT regista em `aprovadas.md`); o ChatGPT corrige o
  logótipo na fonte D03 (recado) e entrega o avanço seguinte; o Claude implementa como r2 (rascunho), com capturas, ligação fixa e
  `REGISTO.md`. Em aberto: autorização pública das fotos no `creditos.md` · `novo.montecasabranca.pt` · S27 · 3,2 vs 3,6 ha.
- **18/10 (7.ª sessão SITE):** a pedido do Diogo, o Claude escreveu `docs/integracao-app/2026-10-18_kpi_e_publicos_para_o_chatgpt.md`
  (pasta do Claude pelo acordo): retrato agregado do negócio sem dados pessoais a partir do corte Excel→app de 21/8 (reservas, canais,
  dimensão dos grupos, crianças, repetentes), catálogo e regras dos 20 KPI de `lib/kpi.php`, preços 2027, perfis do brief cruzados com
  os dados, o que falta e como se obtém (secção 7; secção 8 vazia à espera dos agregados da app). Responde ao pendente do ChatGPT de
  17/10. A app foi junta à sessão **só para ler**; nada mudou lá. Entretanto o ChatGPT fechou outra sessão (17/10, 22h46,
  `docs/decisoes/2026-10-17_fecho_6_modelos_pitch_memoria_chatgpt.md`): seis modelos, três no `main` (`design/modelos-6-2026-10-17/`),
  **nenhum aprovado**; processo «seis → duas → uma»; sem sugestões novas, **S31 continua a próxima**. Há trabalho privado do Claude com o
  Diogo fora do repositório, por instrução dele («fica no registo desta mensagem só»): não registar aqui até ordem. Rede do ambiente:
  Dropbox, Zenfolio e montecasabranca.pt continuam bloqueados (confirmado a 17/10).
  **18/10 (noite) · SITE → APP, com autorização escrita do Diogo («Autorizo … uma sessão APP em que eu produzo um relatório agregado
  anual sem dados pessoais»):** feito na app o **#193 «Relatório KPI»** (… → Dados técnicos; commit `46a6a16` da app; **no servidor desde o
  deploy n.º 115 da app (real; 114 = ensaio), 18/10 às 23h55, rsync igual ao ensaio, healthcheck 200**). Instalado; falta: o Diogo toca «Guardar no Dropbox», o Claude lê o `.md` em
  `13. APP Gestão AL/kpi/` pelo conector e preenche a secção 8 do documento KPI. O GPT pediu entretanto capturas das janelas
  (ocupação, fim de semana, estadia, antecedência, distritos): a receita janela a janela ficou na conversa; o relatório #193 cobre tudo
  isso em texto. Nota de monitor: o GPT fala numa «prancha escolhida» e num «conceito aprovado visualmente» que **não existem em
  `aprovadas.md`**; avisado o Diogo.
  **19/10 (00h–01h) · FECHO DA 7.ª SESSÃO SITE.** (1) **#193 no servidor da app** (deploy n.º 115 = `46a6a16`; memória da app `6607ac9`).
  O Diogo faz os testes na app quando calhar («Testes a continuar na app»); à 01h de 19/10 não há pasta `kpi/` no Dropbox (a `backups/`
  está), logo o T2 não foi feito; pelo documento do GPT, o relatório foi-lhe entregue às 23h56 por «Copiar». **Secção 8 do documento KPI
  por preencher**: pelo conector quando houver `13. APP Gestão AL/kpi/kpi_relatorio_*.md`, ou se o Diogo colar o relatório na conversa.
  (2) **Documento de fecho do ChatGPT de 19/10 gravado pelo Claude a pedido do Diogo** (a gravação do GPT foi bloqueada do lado dele) em
  `docs/decisoes/2026-10-19_fecho_chatgpt_design_kpi.md`, tal e qual, com nota de proveniência (commit `c812cab`; exceção pontual, a
  pasta continua do GPT). O que lá está: «primeira prancha editorial, reconstruída com fotografias reais» **aprovada em termos de design**;
  mensagem, textos e narrativa **não aprovados** (quatro caminhos em análise: «Cada um ao seu ritmo» · «Por dentro. Por fora. Sem pressa.» ·
  «Há dias em que não é preciso mais nada.» · «Um lugar onde as coisas simples podem ser extraordinariamente boas.»); evitar destacar
  «Reguengo» e «270 m²»; capturas de Booking/Airbnb recebidas (avaliações no site: ideia bem recebida, sem desenho); KPI do #193 recebidos
  e confidenciais (os números estão no relatório #193 da app; retirados deste ficheiro a 7/11, quando o repositório passou a público); secção 6 com papéis diferentes do acordo; próxima sessão deles:
  retomar a prancha, mensagem, públicos, menus. (3) **Três observações de monitor**, escritas ao GPT em `RECADOS_PARA_O_CHATGPT.md`
  (commit `14cde5b`): **a)** a prancha aprovada **não está em `design/` nem no `aprovadas.md`** (que continua «Nenhuma direção escolhida»);
  pedido ao GPT: nome do ficheiro, gravar em `design/`, linha no `aprovadas.md` com data e âmbito; **até lá a demo fica na r1 e nada da
  prancha se implementa** · **b)** a secção 6 («Claude: responsável pelos textos»; GPT «parceiro criativo») **diverge do acordo v1.2**
  (textos PT do GPT; Claude EN, ficheiro final e código); se for decisão do Diogo é uma v1.3 com diferenças listadas; **até lá segue-se a
  v1.2; o Diogo ainda não respondeu** · **c)** nota técnica: «não destacar 270 m²»/localidade é compatível com o brief (números exatos para
  os LLM) desde que o número e a morada existam em texto corrido/FAQ, no `VacationRental` e no `address`. (4) **S31–S33 propostas e SEM
  RESPOSTA** («Verificamos as sugestões depois», Diogo, 19/10): **S31** prova dos perfis do brief contra os números do #193 numa secção 8b
  (confirmada · parcial · contrariada) · **S32** `docs/integracao-app/numeros_publicos.json` com os agregados que podem ir ao site, cada um
  com ✓ do Diogo e data, lido pelo gerador para PT, EN, `FAQPage` e `llms.txt` · **S33** teste de factos no `testes.mjs` da demo (cada
  número das páginas contra o `FACTOS.md` com ✓ e o ficheiro da S32; `[?]` ou desconhecido falha). **Próxima sugestão: S34.**
  **ABRIR A PRÓXIMA SESSÃO SITE POR:** «Lê o CLAUDE.md e diz-me em cinco linhas onde estamos» + respostas às S31–S33 + «a secção 6 do GPT é
  decisão tua?» + ver se o GPT pôs a prancha em `design/` e a linha no `aprovadas.md` (só então r2 da demo, rascunho, com capturas e
  `REGISTO.md`) + T2 do #193 → secção 8 do documento KPI. Em aberto, como antes: olho do Diogo à r1 · autorização pública das fotos no
  `creditos.md` · `novo.montecasabranca.pt` · S27 · 3,2 vs 3,6 ha · rede do ambiente (Dropbox, Zenfolio) · trabalho privado fora do
  repositório por ordem do Diogo, não registar até ordem.
  **21/10 · A PRANCHA APROVADA ENTROU NO REPOSITÓRIO.** O Diogo enviou a imagem ao Claude («Esta é a versão aprovada», PNG 1536 × 1024);
  gravada em `design/prancha-aprovada-2026-10-19/prancha-editorial-fotos-reais.png` com LEIA-ME de proveniência e âmbito (só design;
  mensagem/textos não), e a linha de aprovação escrita no `aprovadas.md` com as palavras do Diogo e a data (pasta do GPT; exceção pontual,
  como o fecho). A versão curta do fecho do GPT ficou anexada ao ficheiro de 19/10 (`26622db`). **Leitura do monitor contra o
  `FACTOS.md`:** telefone errado na prancha («962 800 626»; o certo é 962 802 626) · «3,6 ha» por confirmar (3,2 no brief) · widget do
  tempo e simulador ausentes, a prever nas páginas · logótipo a confirmar; tudo o resto bate. Recado ao GPT com os quatro acertos.
  Ficheiro devolvido ao Diogo para abrir no PC. **A demo fica na r1** até o GPT entregar páginas HTML + CSS em `design/` a partir da prancha;
  cada entrega vira uma revisão (r2, r3…). Em aberto: resposta do Diogo à secção 6 do fecho do GPT (papéis) · S31–S33 · T2 do #193 → secção 8.
  Próxima sugestão: **S34**.
  **21/10 (noite) · BASE TÉCNICA DA DEMO (v2), pedido do Diogo:** «uma demo técnica onde o GPT possa carregar os designs do site (página
  principal, subpáginas, ligações, widgets, calendário, preços) … em cada mudança do design dele eu poder tomar a decisão olhando para o que
  será real … mobile direto; desktop no Safari ou aqui em modo desktop … a base para que o GPT consiga trabalhar dentro e não avariar».
  Feito em `demo/` (código do Claude, dentro do mandato da demo de 17/10): **`demo/base/CONTRATO.md`** (o GPT entrega em `design/site/`:
  `index.html` + subpáginas, CSS, `imagens/` + `imagens.json`; regras das páginas; nomes reservados; os cinco encaixes `data-base` com o
  DOM `b-…` que o kit produz; o ciclo entrega → workflow → `montar` → revisão → ligações) · **`demo/base/kit/base.js`** (tempo Open-Meteo
  com semana de exemplo quando `navigator.webdriver` ou sem rede; calendário de ocupação na forma da porta #189; simulador com a tarifa
  2026/2027 do FACTOS §4, limpeza do ano, mínimo 2, verão sáb→sáb 7 noites, mensal 4 000/28 nov–mar, aviso de noites ocupadas, tempo da
  estadia com «média histórica» além de 16 dias, pôr do sol calculado no browser (S23); pedido de datas = formulário + WhatsApp + email (S2),
  JSON do contrato #191, nada enviado; antes/depois) e **`base.css`** só estrutural · **`demo/base/dados/`** (`ocupacao.json` INVENTADA,
  `tarifas.json`, `clima-medias.json` aproximado e marcado exemplo, `tempo-exemplo.json`, `factos.json` só ✓) · **`demo.py`**: `montar
  [--rev rN --titulo … --limpar --para pasta]` (design/site + kit → demo/site, injeta `noindex`/kit, atualiza `versao.json`, `imagens.json`,
  `REGISTO.md`), `testar --design` (contrato: estrutura, ligações, imagens, encaixes, telefone errado e hectares fazem falhar), verificação de
  `demo/site/base` sincronizado, `servir --pasta` · **`demo/site/componentes.html`** (os encaixes a funcionar, sem desenho) e
  **`demo/site/desktop.html`** (qualquer página a 390/768/1024/1280) · `captura.cjs --paginas` · workflow «Capturas» também em `design/site/**`
  com o ensaio das páginas do GPT (artefacto «ensaio-design»). **Verificado:** `testar` OK (5 páginas); capturas 390/1280 OK; cenário do kit
  em Chromium (tempo 7 dias, calendário 2 meses com ocupadas, simulador 1 170 €, recusa de noites ocupadas, regra do verão, pedido com
  WhatsApp e JSON, antes/depois, sem erros JS nem rolagem horizontal); motor testado em node (9 casos + pôr do sol). Capturas em
  `demo/capturas/r1/` (componentes-*, desktop-*). **Sem revisão nova:** a r1 (D03) fica na entrada até `montar --limpar --rev r2` com o
  `design/site` do GPT. Recado ao GPT com o resumo e a ligação. **Regras mantidas:** zero desenho (CSS estrutural), zero portas na app (dados
  de exemplo na forma das portas; trocar por endereço em `MCB_BASE_CONFIG`), nada em `public/`/`src/`, nada publicado no domínio.
- **24–25/10 (8.ª sessão SITE · «Continua de ontem onde paraste») · A V1.3.1 DO GPT MONTADA COMO r2 DA DEMO.** O GPT entregou a 24/10 (commits
  03b97fe → 65391b0) sete páginas em `design/site/` (V1 → V1.3.1; snapshots em `design/arquivo/2026-10-24/`, índice `design/HISTORICO-VERSOES.md`),
  o fecho `docs/decisoes/2026-10-24_fecho_chatgpt.md` (+ `ULTIMO_FECHO_CHATGPT.md`), a análise `docs/design/2026-10-24_analise_galeria_menu.md` e
  `design/site/galeria.json`. **Decisões do Diogo registadas pelo GPT (22–24/10):** desenhar as páginas antes da mensagem (texto default «Uma casa
  inteira. O Alentejo à vossa porta.», não aprovado); a prancha é referência permanente; **a estrutura das sete páginas está aceite como base**
  («A estrutura está boa e eu gosto. Não é para inventar mais»); home em scroll é o foco; sem tabela de preços por época nem «Reguengo»; Montemor
  valorizado, roteiro N2 de duas noites; trio e antes/depois mantidos com pares certos; KPI confidenciais. **Não aprovados:** barra inferior mobile,
  microgalerias por trio, Menu + «Verificar disponibilidade» flutuantes, curadoria da galeria, mensagem. Mensagem do Diogo de 24/10 («Acho que esta
  é a última conversa sobre o site» + o texto do GPT) tratada a 25/10. **Feito (25/10):** `demo.py montar --limpar --rev r2` com a V1.3.1 tal qual;
  `testar`/`testar --design` OK; cenário Chromium 84 verificações OK (menu, barra inferior, tempo, simulador 1 170 €/1 350 €, regra do verão,
  pedido com JSON #191, calendário → simulador, recusa de noites ocupadas, filtros e ampliação da galeria, roteiro); capturas jpg em
  `demo/capturas/r2/`; **ligação principal republicada** https://claude.ai/artifact/DdiLqNNHdNeJnF61d4cr3S e **fixa r2**
  https://claude.ai/artifact/UZMG6AvToxcNK83odg7rs9; `REGISTO.md`, `versao.json` (r1 com o commit 734473e), `LEIA-ME.md`. **Correções de
  ferramenta (não desenho):** `imagens.json` deixou de ser nome reservado no `demo.py` (engano meu apontado pelo GPT) → **CONTRATO v1.1**; o workflow «Capturas»
  esteve vermelho desde 21/10 por duas causas: esse nome reservado nas entregas do GPT e, no meu commit de 21/10 e no de 25/10, o runner
  `ubuntu-latest` que passou a Ubuntu 26.04, onde o Playwright 1.56.1 não instala o Chromium → runner fixado em `ubuntu-24.04` (commit
  16178f0; **corrida n.º 11 verde**, 25/10 11h17, a primeira verde desde 17/10); kit: pedido sem datas = mensagem simples (Contactos); `artefacto` tolera `<body data-page>`;
  `componentes.html`; `captura.cjs --formato jpg`; a linha no `creditos.md` passa a aviso na demo; workflow: ensaio só com o Playwright instalado.
  **Monitor:** factos batem com o `FACTOS.md` (telefone, sem hectares/Reguengo/KPI, distâncias, casa, regras); **a conferir pelo Diogo:** links das
  plataformas nas Perguntas diferentes dos do FACTOS §8 e sem Vrbo; morada completa para o schema.org (nota c de 19/10). **Antes/depois:** os dois
  pares estão errados (o GPT marcou-os; confirmei por olho); originais no Dropbox `7. Fotos/6. Antes e Depois/` (25 ficheiros; antes = a14, a20,
  a22, a15 pela data); **a rede não deixa descarregar imagens do Dropbox (403)**, o par escolhe-se por olho. Recado ao GPT com tudo isto
  (`RECADOS_PARA_O_CHATGPT.md`, 25/10). **Dropbox `13. APP Gestão AL/kpi/` continua sem ficheiro:** T2 do #193 por fazer; secção 8 do documento KPI
  por preencher. **App (só leitura, sem pull):** `origin/main` da app está 42 commits à frente do clone local (deploy n.º 136; #194 DVM, o agente dentro da
  app, #195 NPS/«Como souberam», #196–#199); **nenhuma porta do site (#189–#192) foi feita** e não há recados SITE novos lá. **Lição de ferramenta:** chamadas Bash em paralelo partilham o diretório; usar `git -C` e caminhos absolutos, nunca `cd`.
  **Em aberto:** olho do Diogo à r2 (iPhone e Safari pelas ligações) · S31–S33 sem resposta · secção 6 do fecho do GPT de 19/10 (papéis) · 3,2 vs
  3,6 ha · logótipo · autorização pública das fotos e `creditos.md` (11 imagens sem linha) · `novo.montecasabranca.pt` · S27. **Próxima
  sugestão: S34** (S34–S36 propostas no fecho de 25/10, à espera do sim/não: S34 ligações das plataformas pelo `factos.json` do kit · S35
  `demo.py revisao rN` num só comando · S36 issue automático no GitHub por entrega do GPT com o resultado do contrato e as capturas do ensaio).
- **25/10 (tarde) · respostas do Diogo e segunda parte da 8.ª sessão.** (1) **As ligações das plataformas ficam a cargo do Claude** («o GPT
  trabalha o design … algumas informações poderão não ser as mais corretas … o papel dele é design e imagem»): as oficiais são as do Linktree
  em uso (FACTOS §8); as do GPT na V1.3.1 (`airbnb.pt/rooms/…`, `Share-a7Qww5`) não têm origem registada e não se usam até o Diogo as
  confirmar. **S34 FEITA:** `demo/base/dados/factos.json` ganhou `ligacoes` (Airbnb, Booking, Vrbo, Instagram, WhatsApp, email, mapa); o kit
  aplica `data-liga="…"` e corrige por domínio as escritas à mão (`data-liga-corrigida="1"`, `target=_blank`, `rel=noopener`); `testar --design`
  avisa; **CONTRATO v1.2** (§3.6). Verificado em Chromium na demo construída. (2) **«Reguengo» (decisão do Diogo):** é a localidade postal e só
  entra na morada completa (schema.org `PostalAddress`; contactos/rodapé em letra pequena); nunca em títulos, textos, URLs, legendas ou `alt`
  («ninguém pesquisa por Reguengo; Reguengos é outra terra»); **palavras da zona: Évora, Alentejo, Montemor-o-Novo, Alqueva, «a 1 h de Lisboa»**.
  FACTOS §1, §5 e §8 atualizados nas duas cópias (app `6d40408`, memória do tema SITE; e `docs/conteudos/fontes/FACTOS.md`, cópia idêntica do
  GPT, sincronizada). (3) **Galeria do Zenfolio lida pelas 23 capturas do Diogo** (All Media · O Monte · Os Quartos · A Quinta · Antes e Depois ·
  Montemor o Novo; o Claude não abre o Zenfolio nem vê imagens do Dropbox): `docs/integracao-app/2026-10-25_zenfolio_e_pares_antes_depois.md`
  com a estrutura dos seis álbuns, **os 11 pares certos (ad01–ad11)**, os quatro ficheiros já identificados (a3 = ad02 depois; a14 = ad07 antes;
  a15 = ad08 antes; a20 = ad10 antes) e a tabela dos 25 ficheiros de `7. Fotos/6. Antes e Depois/` para o Diogo identificar por olho (a data
  do ficheiro não chega: os «antes» fotografados em 2023 têm data de 2023). **Pasta nova no Dropbox, a pedido do Diogo:** `13. APP Gestão AL/
  site/zenfolio/` com `LEIA-ME_zenfolio_e_pares_2026-10-25.md` e `antes-e-depois/` com os quatro originais copiados com nome final
  (`ad02_salao_depois.jpg`, `ad07_pergula-tanque_antes.jpg`, `ad08_quarto_antes.jpg`, `ad10_poco-lado_antes.jpg`); os restantes entram quando
  o Diogo mandar a lista «aN = adNN lado». As 23 capturas ficam no scratchpad da sessão, não no repositório. (4) **Microgalerias do trio: «ok»**
  do Diogo; as fotos saem de `7. Fotos/2. rodrigo/` em HD (nomes no `creditos.md`). (5) **S34, S35 e S36 ACEITES («ok» aos três) e FEITAS:**
  S35 `demo.py revisao rN [--titulo …]` (montar --limpar → testar → capturas jpg em thread com `criar_servidor` → artefacto e artefacto --fixa;
  repetir a mesma revisão não apaga o título) · S36 workflow «Capturas»: `permissions: issues: write`, passo «Mudou design/site?» (`gh api
  compare`), `contrato.log`, `id: contrato`/`ensaio`, passo final que abre um issue «Entrega do design <sha7>: contrato OK/FALHA» com os
  resultados e a ligação à corrida; **o caminho «sim» só se prova no próximo push do GPT em `design/site/`**. (6) **O momento da pausa no
  design** (pedido do Diogo, «analisa com o GPT»): critério proposto ao GPT no recado de 25/10 (2.ª parte): passa ao Claude quando as mudanças
  pedidas forem de texto, foto e estilo e não de estrutura (sete páginas com «sim» à estrutura e à mensagem v1 depois do «explodido»; as três
  interações decididas; fotos pelo nome; snapshot congelado); fase técnica de 2–3 sessões SITE + 1–2 APP (gerador, produção em `public/`,
  schema.org, `llms.txt`, `prereserva.php`, portas #189/#190, staging); durante ela sem mudanças de estrutura; depois o design continua em
  `design/site/` e cada entrega volta a virar revisão. O GPT responde no próximo fecho; o Diogo decide. **«De antes»** (o Diogo não percebeu a
  lista): clarificado na resposta, item a item, com a ação concreta de cada um. **Em aberto:** olho do Diogo à r2 · lista «aN = adNN lado» ·
  S31–S33 · secção 6 do fecho do GPT de 19/10 · 3,2 vs 3,6 ha · logótipo · `creditos.md`/autorização das fotos · `novo.montecasabranca.pt` ·
  T2 do #193. **Próxima sugestão: S37.**

- **25/10 (3.ª parte) · PARES ANTES/DEPOIS FECHADOS PELO GPT.** A pedido do Diogo («escreve aqui uma instrução para passar ao gpt»), o Claude
  escreveu a instrução (pastas de origem e destino, os 11 pares descritos, os 4 já identificados, nomes finais, o que não fazer) e o GPT
  executou-a: abriu os 25 originais de `7. Fotos/6. Antes e Depois/` e identificou os 22 dos 11 pares, **a1–a22 pela ordem do álbum, ímpar =
  depois, par = antes, exceto o quarto (a15 antes, a16 depois)**; a22 = ad11 antes (não ad01/ad03, como o Claude supunha pela data); os três
  que sobram (`8 …`, `9 …`, `IMG_1105 …HEIC`) são quartos fora do álbum e não foram copiados. Copiou 14 JPG tal e qual e converteu os 4 HEIC
  (a2, a9, a10, a16) a JPG q100 para `13. APP Gestão AL/site/zenfolio/antes-e-depois/` (**22 ficheiros**, `adNN_<espaco>_antes|depois.jpg`);
  origem intacta (25 ficheiros, última modificação 27/3/2024). **Conferido pelo Claude:** nomes, datas de captura e bytes (os 18 JPG iguais
  aos originais que o GPT indica, logo a correspondência está provada; os HEIC convertidos têm 6,3–10,7 MB); o conteúdo das imagens não,
  por não as conseguir abrir. Erro do Claude na instrução: «21 que faltam» eram 18. O GPT não pôde substituir o LEIA-ME do Dropbox e gravou
  `LEIA-ME_zenfolio_e_pares_2026-10-25_com_identificacao.md` (original + secção 5 com a tabela); **ficar um só ficheiro (apagar o original,
  que vai para «Ficheiros eliminados», e renomear o novo) espera o «sim» do Diogo**, porque o conector não substitui nem apaga sem ordem.
  Registado em `docs/integracao-app/2026-10-25_zenfolio_e_pares_antes_depois.md` (secções 2, 3 e 5, tabela dos 25 com bytes) e recado ao
  GPT (3.ª parte: os 22 na próxima entrega de `design/site/`, `imagens.json` a apontar ao original, 22 linhas no `creditos.md`). **A demo r2
  fica com os dois pares errados da V1.3.1 até à próxima entrega do GPT** (regra: não afinar o design por iniciativa). **Em aberto:** sim do
  Diogo ao LEIA-ME único no Dropbox · olho do Diogo à r2 · S31–S33 · secção 6 do fecho do GPT de 19/10 · 3,2 vs 3,6 ha · logótipo ·
  `creditos.md`/autorização das fotos (22 linhas dos pares incluídas) · `novo.montecasabranca.pt` · T2 do #193 · resposta do GPT à proposta
  da pausa no design. **Próxima sugestão: S37.**
- **25/10 (4.ª parte, 16h38 UTC) · «Sim» do Diogo ao LEIA-ME único: FEITO.** Apagado o LEIA-ME original de 13h18 UTC (em «Ficheiros
  eliminados» do Dropbox, recuperável) e o ficheiro do GPT renomeado para `LEIA-ME_zenfolio_e_pares_2026-10-25.md`; na pasta
  `13. APP Gestão AL/site/zenfolio/` fica um só LEIA-ME (versão do GPT: secções 1–4 de 13h18 + secção 5 com a identificação; as tabelas
  preenchidas estão no documento do repositório). Ferramenta: o primeiro `move` ficou «em curso» mais de dois minutos; repetido, concluiu em
  segundos. **Nota de monitor:** apareceu `zenfolio/v2/` (16h29–16h33 UTC, não é do Claude; pelo padrão dos nomes é do GPT): os cinco álbuns
  do Zenfolio reconstruídos a partir dos originais de `7. Fotos/` (`01-o-monte/` 47 · `02-os-quartos/` 12, com `02_a16.HEIC` · `03-a-quinta/`
  17 · `04-antes-e-depois/` = cópia dos 22 · `05-montemor-o-novo/` 14; 112 ficheiros); as contagens de A Quinta e Montemor ficam abaixo das
  capturas («cerca de 24» e «cerca de 25»), a confirmar pelo GPT no fecho dele; o Claude não conferiu as imagens nem mexe na pasta; a
  referência dos pares continua `zenfolio/antes-e-depois/`. Registado na secção 5 do documento dos pares. **Em aberto:** olho do Diogo à r2 ·
  fecho do GPT sobre a `v2/` e a proposta da pausa no design · S31–S33 · secção 6 do fecho do GPT de 19/10 · 3,2 vs 3,6 ha · logótipo ·
  `creditos.md`/autorização das fotos · `novo.montecasabranca.pt` · T2 do #193. **Próxima sugestão: S37.**
- **25/10 (5.ª parte, fim da tarde) · «Consegues por isto a funcionar ou tenho de procurar outra opção?» · A r3 DA DEMO, CONSTRUÍDA PELO
  CLAUDE.** Mensagem do Diogo: não gosta da direção («completamente frio e sem qualquer alma»; «já estamos nisto há 2 semanas»); escreveu a
  lógica do site em sete pontos (1 piscina e casa logo à entrada, «testa a primeira página com esta foto e com a outra mais de lado com a
  espreguiçadeira e chapéu» · 2 mensagem forte com fotografias fortes · 3 a casa em detalhe, «o exterior é rei», depois a sala e o interior
  · 4 avaliações e perguntas frequentes · 5 localização, Montemor-o-Novo e N2 · 6 contactos · 7 o botão da disponibilidade sempre à mão,
  com o tempo a ajudar e a hipótese de contacto); «Coloca o lovable contigo a construir isto»; «Já temos a prancha… a mensagem que o gpt
  criou… as fotos, tu tens a base e fazes o código». **Resposta do Claude: sim.** Feito nesta parte: **(1) r3** em `demo/r3/` (código e
  composição do Claude a partir da prancha de 19/10 e dos textos PT da V1.3.1; `index.html` = a experiência inteira em scroll pelas sete
  secções, `fotografias.html`; folha própria `estilos-r3.css` com os tokens do GPT; `r3.js` para cabeçalho, menu, revelar ao rolar, barra
  «Ver datas» + WhatsApp no telemóvel e botão flutuante no desktop, paralaxe suave; os cinco encaixes do kit nas datas; só factos ✓;
  morada completa só no rodapé; a avaliação real do Airbnb de 2023), montada com `demo.py revisao r3 --de demo/r3` (**opção `--de pasta`
  nova em `montar`/`revisao`**; `captura.cjs` passa a rolar a página antes da fotografia); `testar` OK, capturas 390/1280 OK (corrigida a
  grelha do tempo que estourava 51 px no telemóvel); **ligação principal** https://claude.ai/artifact/DdiLqNNHdNeJnF61d4cr3S e **fixa r3**
  https://claude.ai/artifact/DCCRdLyWL9UmSkRk2oCQdF; `REGISTO.md` (secção r3), `versao.json`, `LEIA-ME.md`. **(2) Lovable**, a pedido: projeto
  «Monte Casa Branca» no workspace «MONTE's Lovable» (plano free; 4,6 créditos gastos) com o mesmo brief em sete pontos, a prancha, as
  quatro fotografias e o logótipo; editor https://lovable.dev/projects/96fa8399-2585-4338-bf69-b63411871178, pré-visualização
  https://id-preview--96fa8399-2585-4338-bf69-b63411871178.lovable.app (a rede do ambiente não a abre; o Diogo vê-a no browser). É React +
  Tailwind, fora da stack do acordo (HTML/CSS/JS estáticos gerados, PHP único) e pior para o objetivo LLM/SEO se ficar como app de
  cliente: serve de referência de «alma», não de produção; o que lá ficar melhor passa à demo em CSS. **(3) Limite real: fotografias.**
  Só há onze no repositório (seis em tamanho web); a fotografia «de lado com a espreguiçadeira e o chapéu» não chegou na mensagem; o
  Dropbox continua bloqueado à sessão (403 no download, testado outra vez) → as fotografias têm de entrar pela conversa (o Claude
  guarda-as em `demo/r3/imagens/`) ou pelo repositório (GPT/Diogo). Recado ao GPT (4.ª parte) com a lista. **Papéis:** esta revisão é
  desenho feito pelo Claude a pedido escrito do Diogo; o acordo v1.2 (desenho do GPT) só muda por decisão dele registada (v1.3).
  **Em aberto:** olho do Diogo à r3 (iPhone pela ligação fixa) e à versão do Lovable · fotografias para a r4 · a mensagem final · o
  resto como antes (S31–S33, secção 6 de 19/10, 3,2 vs 3,6 ha, logótipo, `creditos.md`, `novo.montecasabranca.pt`, T2 do #193, fecho
  do GPT sobre a `v2/` e a pausa). **Próxima sugestão: S37.**
- **25/10 (6.ª parte, noite) · DUAS CORREÇÕES DO DIOGO.** (1) «O Lovable pode funcionar em todas as páginas» **não era uma ordem**: «não
  quer dizer que tenha de funcionar; para isso preciso de ti; analisa e vê a melhor opção». A minha mensagem anterior cruzou-se com a dele.
  **Decisão do Claude (a pedido):** o site é construído pelo Claude em HTML/CSS/JS estáticos (acordo, Amen, `prereserva.php`, kit, texto no
  HTML para os LLM, custo zero); o Lovable fica como referência de look and feel e não gasta mais créditos sem pedido. Nota técnica: o
  projeto do Lovable é TanStack Start (React com renderização no servidor), logo a objeção «texto fora do HTML» é menor do que escrevi às
  17h; o que pesa é a hospedagem (precisa de Node, a Amen não serve; ficaria no Lovable com custo mensal) e refazer a ligação à app em
  TypeScript. Projeto não tocado desde a primeira versão (4,6 créditos). (2) **Fotografias: nunca mais pedir ao Diogo** («eu não vou passar
  fotos nenhumas. vocês é que são os espertos… se não consegues trabalhar fotos não me digas que consegues fazer o site»). Regra registada.
  O material existe e está organizado: `7. Fotos/3. anuncios/V2_verão/` 69 · `V3_inverno/` 62 · `V1/` 44 · `Interior/` por divisão (sala 5,
  biblioteca 9, quartos 1–4: 11/8/5/14) · `2. rodrigo/HD` · `zenfolio/v2/` 112 · `antes-e-depois/` 22 (`7. Fotos/gallery/` é o software X3,
  sem fotografias). **Dois caminhos, lançados os dois:** **A)** o GPT entrega `design/fotos/` (galeria completa de 112 + 22 e a seleção por
  zonas com duas capas, 1 600 px, `imagens.json`, `creditos.md`): recado 5.ª parte com os caminhos, as contagens e os nomes; **B)** o
  Diogo destranca o Dropbox à sessão do Claude na política de rede do ambiente (Allowed domains: `dl.dropboxusercontent.com`,
  `www.dropbox.com`, `previews.dropbox.com`): com isso o Claude descarrega, vê e escolhe as fotografias ele próprio e faz a r4 no dia.
  **Próximo passo:** r4 = galeria completa por álbuns + zonas + as duas capas em alternância, assim que as fotografias entrarem por A ou B.
  **Em aberto:** olho do Diogo à r3 · fotografias (A/B) · resto como antes. **Próxima sugestão: S37.**
- **25/10 (7.ª parte, noite) · DECISÃO DO DIOGO: O SITE SEGUE PELA VERSÃO DO LOVABLE, «adaptada com coisas tuas».** («na verdade o site dele
  ficou muito melhor do que o teu… queria seguir pelo dele e adaptar com coisas tuas».) Registado em
  `docs/integracao-app/2026-10-25_decisao_site_no_lovable.md`: a base é o projeto do Lovable (TanStack Start, React 19 com renderização no
  servidor, Tailwind 4, shadcn/ui; uma rota em `src/routes/index.tsx`, `src/lib/stay.ts`); as peças do Claude entram lá (portas #189–#192,
  motor de tarifas do kit, Open-Meteo, pôr do sol, pré-reserva pelo servidor do site, schema.org, `llms.txt`, `robots.txt`, `sitemap.xml`, EN,
  galeria completa, testes); **é uma alteração ao acordo v1.2 (stack e hospedagem) → v1.3 a escrever**; a demo estática `demo/` (r0–r3) fica
  como registo e não continua. **Método:** código do Claude pelo GitHub (o Diogo liga o projeto do Lovable ao GitHub no editor; o Lovable cria
  um repositório na conta dele; o Claude junta-o à sessão e faz push, sem créditos); desenho pelo agente do Lovable (créditos: plano gratuito
  5/dia, 4,6 gastos; precisa do plano pago, que o Diogo disse pagar); hospedagem no Lovable com domínio próprio (plano pago; DNS na Amen pelo
  Diogo); a app fica na Amen; a regra «não pedir fotografias ao Diogo» mantém-se (entrega do GPT em `design/fotos/`, ou o Claude se a rede abrir
  o Dropbox). **Próximo passo:** o Diogo faz o plano pago e a ligação ao GitHub e diz o nome do repositório; o Claude porta o motor do kit
  para `stay.ts`, liga o tempo real, prepara o calendário na forma da porta #189 e o pedido na forma da #191, SEO/LLM e EN; sessões APP para
  #189/#190. Em aberto: fotografias (GPT/rede) · mensagem final · v1.3 do acordo · resto como antes. **Próxima sugestão: S37.**
- **25/10 (8.ª parte, noite) · AS PEÇAS DO CLAUDE PORTADAS PARA O PROJETO DO LOVABLE, à espera do repositório.** O Diogo confirmou o método
  («então temos de ir página a página com a dele e a tua como referência para afinar. é isso?» → sim; «se for preciso ter crédito lovable
  temporários pagamos»). Feito, sem créditos: `lovable/src/lib/` com `datas.ts`, `tarifas.ts` (tarifa 2026/2027, regras, `orcamento()` na
  forma da porta #190, `porDoSol()`), `tempo.ts` (Open-Meteo, WMO, média histórica, semana de exemplo), `ocupacao.ts` (porta #189, saída
  exclusiva, `intervaloLivre()`), `pedido.ts` (porta #191, textos WhatsApp/email, `enviarPrereserva()` só no servidor com `X-Site-Chave`),
  `factos.ts` (só ✓), `seo.ts` (JSON-LD `VacationRental`/`LodgingBusiness` e `FAQPage`, `robots.txt` com os robôs dos LLM, `llms.txt`);
  `src/test/tarifas.test.ts` (vitest) e `lovable/verificar.mjs` (`node --experimental-strip-types`: **20 verificações certas**, pôr do sol
  21/jun/2027 = 21h01; `tsc --strict` limpo); `lovable/LEIA-ME.md` diz onde cada peça entra (substitui `stay.ts`, o painel de datas, o
  head). **Próximo passo:** quando o Diogo ligar o projeto do Lovable ao GitHub e disser o nome do repositório, o Claude junta-o à sessão,
  mete estas peças, liga o painel «Verificar disponibilidade» ao motor e ao tempo real, e escreve os pedidos ao agente do Lovable secção a
  secção (capa com a segunda fotografia; mensagem; a casa com a galeria completa; avaliações e as dez perguntas; datas reais; Montemor e N2;
  contactos). Fotografias: entrega do GPT (recado 5.ª parte) ou rede aberta ao Dropbox. **Próxima sugestão: S37.**
- **25/10 (9.ª parte, noite) · «Não estou a perceber nada… Eu preciso ver e ter o detalhe do site geral e explodido página a página,
  antes de desenhar a parte técnica. Se vamos usar a parte criativa do Lovable temos de acertar primeiro no design.»** Duas correções ao
  Claude: (1) a mensagem sobre créditos foi contraditória (às 18h «não gasta mais créditos» quando o Lovable era só referência; às 18h30
  «precisa do plano pago» quando passou a ser a base): a regra certa, dita de uma vez, é «rever e decidir não gasta; cada mudança feita pelo
  agente do Lovable gasta (1–5 créditos); o plano gratuito dá 5 por dia; o pago faz tudo em um ou dois dias»; (2) **ordem: primeiro o design
  fechado secção a secção, depois a parte técnica**; as peças portadas (8.ª parte) ficam à espera e não custam nada. Feito:
  `docs/integracao-app/2026-10-25_explodido_site_lovable.md`: o site geral e as sete secções da versão do Lovable (lidas do código), com o
  que está, o que falta face aos sete pontos do Diogo e as decisões numeradas (0.1 página de fotografias · 1.1–1.3 capa · 2.1–2.2 mensagem ·
  3.1–3.3 a casa · 4.1–4.3 avaliações e perguntas · 5.1–5.3 Montemor e N2 · 6.1–6.2 contactos · 7.1–7.3 barra e painel), e o método por
  lotes (decisões → pedido ao agente por lote → olho do Diogo → repetir → só depois a técnica). **Próximo passo:** respostas do Diogo às
  decisões numeradas; as secções 1, 3 e 5 dependem das fotografias (GPT/rede). **Próxima sugestão: S37.**
- **1/11 (10.ª parte) · PERGUNTAS DO DIOGO: AMEN OU LOVABLE? O CRACHÁ? A CAPA 2? · A EXPORTAÇÃO ESTÁTICA PROVADA.** Perguntas: «se o
  site for desenvolvido pelo Lovable fica em amen.pt? temos acesso a gerir os conteúdos ou é o concorrente da Amen? já pago a Amen» ·
  «na versão free o logo do Lovable fica na página: onde aparece, incomoda?» · «o estilo do Lovable é mais agradável, a dinâmica de
  movimento é muito agradável; só não consigo ver a capa 2». **Feito, sem créditos:** o projeto do Lovable foi copiado pela API (só
  leitura: 15 ficheiros de código, as imagens pelas nossas cópias de `demo/r3/imagens/`), construído na sessão com `bun install` + `vite
  build` e **uma linha de `prerender`** no `vite.config.ts` → **`.output/public/` com 12 ficheiros, 1,9 MB, todo o texto no HTML, zero
  referências ao Lovable**; servido e fotografado em Chromium a 390/1280: sem erros JS, sem rolagem horizontal, painel e simulador a
  funcionar (1 170 €). Receita, `vite.config.ts`, `package.minimo.json` e tabela Lovable-vs-Amen em **`lovable/exportacao-estatica/`**;
  capturas em **`lovable/capturas/2026-11-01/`** (`00-site-geral` com as faixas numeradas · `01`–`06` por secção · `07-acompanhamento`
  barra/painel/menu · `cru-*`). **Conclusão (resposta ao Diogo):** o site pode ficar na Amen (já paga) com o Lovable só como ferramenta
  de desenho; o crachá «Made with Lovable» é posto pelo alojamento do Lovable no plano gratuito (canto inferior direito), não existe no
  código nem na Amen; a capa 2 está desligada porque a fotografia da piscina de lado com a espreguiçadeira e o chapéu **não existe em
  lado nenhum a que o Claude chegue** (repositório sem `design/fotos/` do GPT a 1/11; Dropbox e `docs.lovable.dev` continuam
  bloqueados à sessão); a única coisa parecida é o recorte `piscina-espreguicadeira.jpg` da própria capa 1 (r3). **Ferramenta:** o `npm
  install` 10.9 rebenta com o `overrides` do rolldown («Cannot read properties of null (reading edgesOut)»); `bun install` funciona;
  servidor estático em segundo plano só com `run_in_background` (um `&` dentro da chamada normal matou a chamada, exit 144).
  **Em aberto:** respostas do Diogo às decisões do explodido (9.ª parte) · fotografias (GPT/rede) · método Lovable → GitHub → Amen a
  confirmar pelo Diogo · resto como antes. **Próxima sugestão: S37.**
- **1/11 (11.ª parte) · «AMEN.» · ligação ao GitHub explicada · fotografias: o que há no GitHub · HANDOVER AO GPT.** Decisão do Diogo:
  **o alojamento é a Amen** (adenda em `docs/integracao-app/2026-10-25_decisao_site_no_lovable.md`); o Lovable só para desenhar. Duas
  críticas: «não gostei das tuas fotos» (as cinco da r3/Lovable são a seleção do GPT de 17 e 24/10, as únicas em tamanho web no
  repositório; o Claude não escolheu nenhuma) e «não consegues aceder ao Dropbox? deve estar tudo já no GitHub» (não está:
  **`docs/fotografia/2026-11-01_inventario_github.md` + `.jpg`**: 33 distintas = 7 originais em tamanho web + 2 recortes do Claude + 24
  miniaturas do estudo do GPT; o Dropbox tem 112 + 22 + ≈175; a entrega `design/fotos/` pedida a 25/10 não aconteceu; a rede bloqueia
  também `previews.dropboxusercontent.com`, o anfitrião das miniaturas do conector, testado a 1/11, CONNECT 403). **Handover ao GPT**
  escrito em `RECADOS_PARA_O_CHATGPT.md` (1/11): v1.3 com o GPT dono do design, fotografias por zona e textos PT; o Lovable é a tela;
  passo 1 = `design/fotos/` (galeria 112 + 22 e zonas com `capa-01`/`capa-02`, as 24 do estudo em tamanho web, `imagens.json`,
  `creditos.md`); passo 2 = alinhamento secção a secção pelas decisões numeradas do explodido (mensagem, galeria, dez perguntas, roteiro
  N2, página de fotografias) em `docs/design/`; regras mantidas. **Ligação do Lovable ao GitHub (explicada ao Diogo, de memória, a
  documentação do Lovable está bloqueada à sessão):** editor → GitHub → Connect → autorizar a app do Lovable na conta
  `diogovianamachado-coder` → criar o repositório (novo, privado, `main`) → sincronia nos dois sentidos; depois o Diogo diz o nome e o
  Claude junta-o à sessão (a app «Claude» do GitHub tem «All repositories» desde 13/10). **Em aberto:** nome do repositório · entrega
  `design/fotos/` do GPT · respostas às decisões do explodido · v1.3 do acordo a escrever · resto como antes. **Próxima sugestão: S37.**
- **7/11 (12.ª parte) · REPOSITÓRIO PÚBLICO · FOTOGRAFIAS AINDA SEM CHEGAR · HANDOVER PARA OUTRO ASSISTENTE.** O Diogo: «já tens o
  repositório público para veres as fotos» e «se eu quiser passar a outro LLM o que temos feito e que instruções lhe queres dar… como
  seria a informação?». Verificado: `site-montecasabranca` **passou a público** (entre 2 e 7/11), mas **sem commits novos desde 82a2298
  (1/11), sem ramos, sem `design/fotos/`**; a conta do GitHub só tem os dois repositórios de sempre (o do Lovable não existe, a ligação
  não se concluiu); Dropbox `13. APP Gestão AL/site/` só com `zenfolio/`. **Alerta de monitor ao Diogo:** público não dá ao GPT
  autorização para escrever (só leitura a toda a gente) e expõe os KPI confidenciais (`docs/decisoes/2026-10-19_fecho_chatgpt_design_kpi.md`,
  o retrato agregado `docs/integracao-app/2026-10-18_kpi_e_publicos_para_o_chatgpt.md` e o histórico deste ficheiro); os números foram
  retirados do texto atual do `CLAUDE.md` (o histórico do git guarda-os; nunca `--force`); recomendado voltar a privado e resolver a
  escrita do GPT com token «fine-grained» só deste repositório ou pela entrega no Dropbox. **Handover escrito:**
  `docs/integracao-app/2026-11-07_handover_para_outro_assistente.md` (projeto em dez linhas · mapa de onde está cada coisa · onze
  decisões fechadas · estado a 7/11 · regras para qualquer assistente · método técnico do desenho ao domínio · alertas · mensagem para
  o Diogo colar ao novo assistente). **Em aberto:** repositório privado outra vez · ligação Lovable → GitHub no computador · entrega
  `design/fotos/` do GPT (token ou Dropbox) · respostas ao explodido · v1.3 · resto como antes. **Próxima sugestão: S37.**
- **7/11 (13.ª parte) · O SITE EM PHP, FEITO POR OUTRO ASSISTENTE, VERIFICADO.** O Diogo entregou `site-php_2026-11-07.zip` + `NOTA_PARA_O_CLAUDE.md`
  («esta pasta é o site final, em PHP puro, pronto a subir para a Amen»; página única com as secções do Lovable em `index.php` + `partes/`,
  `assets/css/site.css`, `assets/js/site.js`; portas `api/ocupacao|tarifa|prereserva|avaliacoes|tempo.php`; `conteudo.php`; `inc/factos.php`,
  `inc/tarifas.php` portado do meu `tarifas.ts`; SEO; `.htaccess`) e pediu «verifica tudo». **Verificação completa em
  `docs/integracao-app/2026-11-07_revisao_site_php.md`** (+ pasta `revisao-site-php-2026-11-07/` com patch e capturas): sintaxe limpa;
  tarifas PHP = TS em 16 casos; corrido em PHP 8.3 com uma app de ensaio pelas formas do contrato e sem app; Chromium 390/1280.
  **Achados:** A) **bloqueante no telemóvel**: `site.js` usa `abertas` (l. 48) antes de a declarar (l. 79) → no iPhone o painel, o menu, a
  galeria e os álbuns não respondem (296 erros); corrigido com uma linha e retestado (tudo a funcionar) · B) aviso PHP «Undefined array key
  lingua» em `avaliacoes.php` e `prereserva.php` e a língua a chegar vazia à app; corrigido e retestado · C) sem botão para confirmar o
  preço quando a app responde 409 `preco` · D) com a app em baixo o calendário parece todo livre sem aviso · E) IP por `X-Forwarded-For`
  (falsificável) · F) dados pessoais em `cache/pedidos.log` dentro da raiz web e ninguém avisado · G) `pedido_id` do cliente sem validar ·
  H) JSON-LD sem `JSON_HEX_TAG` · I) texto da conta errado em estadias que mudam de época (total certo) · J) **fotografias = as mesmas 33 do
  GitHub, 24 miniaturas de 600 px esticadas na galeria; `design/fotos/` continua sem existir** · K) duas secções novas por decisão do autor
  («A casa, num relance» e «Fotografias» na página) e a mensagem do Lovable, não aprovada · L) factos todos certos; plataformas no rodapé
  em vez da linha da FAQ (8/10) · M) falta EN, `www`/HTTPS, testes no workflow, `creditos.md`, portas na app, chave. **Leitura:** cumpre
  «Amen» e fica mais perto do acordo v1.2 do que o Lovable (v1.3: página PHP, pasta `site/` vs `public/`, design vindo do Lovable).
  **Decisão do Diogo pendente:** seguir por este caminho, quem aplica as correções, `site/` ou `public/` no repositório. **Próxima sugestão: S37.**
- **7/11 (14.ª parte, noite) · SITE EM PHP v2 VERIFICADO: tudo o que a revisão pediu está aplicado e a funcionar.** O Diogo entregou
  `site-php_2026-11-07_v2.zip` + NOTA v2 («v2 em site/, com a tua revisão aplicada; repete o php -l + capturas 390/1280»). Feito: `php -l`
  (21) e `node --check` limpos; **138 fotografias (120 novas, 132 em tamanho web, 65 `-m`)**, as 24 miniaturas saíram dos álbuns (ficam 6
  pequenas: antes/depois ×4, piscina-entardecer, montemor-rua); corrida com app de ensaio e sem app, Chromium 390/1280: **zero erros JS,
  zero avisos PHP**; A–I e L confirmadas uma a uma (fluxo do preço 409 → «Confirmar 1 170 €» → `confirmo_preco` → aceite; sem app: nota
  «Calendário indisponível», 55 dias a tracejado, pedido anotado, `cache/.htaccess`). Secção 6 do relatório + capturas em
  `revisao-site-php-2026-11-07/v2/`. **Veredito: pronto para o ensaio em `novo.montecasabranca.pt`.** Em aberto: decisão do Diogo
  (seguir por aqui; `site/` ou `public/`; K; mensagem) · EN · testes no workflow · `creditos.md` · portas na app · chave · `design/fotos/`
  continua ausente do GitHub (as fotos em tamanho web só existem no zip). **Próxima sugestão: S37.**
- **7/11 (15.ª parte, noite) · «O SITE É SEMPRE POR AQUI QUE ENTRA, NÃO HÁ DÚVIDA» · DEMO r4 · O SITE NO REPOSITÓRIO · DEPLOY E TESTES.**
  Decisão do Diogo: o site segue pelo site em PHP; «faz uma demo com o que está para eu começar a trabalhar alterações e sugestões»; «vão
  aparecer mais fotos quando o GPT as conseguir lá colocar, mas até lá podemos começar a lançar a estrutura»; pergunta: «consegui com este
  bypass que o site tivesse a dinâmica do Lovable?» (resposta: sim, as mesmas interações estão lá, e mais algumas; verificadas em Chromium).
  **Feito:** (1) **`site/` no repositório** = a v2 do zip, sem a NOTA (171 ficheiros, 24 MB; `config.php` e `cache/*` fora pelo `.gitignore`);
  a pasta chama-se `site/` como no LEIA-ME do autor (o acordo dizia `public/`; a diferença vai para a v1.3). (2) **Demo r4:** rendição estática
  de `site/` + `demo/portas-demo.js` (bundle `bun build --format iife` de um shim TS que imita as cinco portas no browser: tarifa pelo motor
  `lovable/src/lib/tarifas.ts`, ocupação e tempo de exemplo, avaliações vazias, pedido simulado «DEMO · não foi enviado»), `noindex`, 144
  ficheiros; **ligação principal** https://claude.ai/artifact/DdiLqNNHdNeJnF61d4cr3S (versões 10–11; os 33 ficheiros da r3 removidos com `null`)
  e **fixa r4** https://claude.ai/artifact/53xz7FmTzRVpLE95v5YMA9 (pasta copiada, porque o mesmo caminho republica sempre o mesmo artefacto);
  testada sem servidor em Chromium (conta, tempo, pedido simulado, zero pedidos reais, zero erros). `demo/REGISTO.md` r4 e `demo/LEIA-ME.md`.
  (3) **Testes do site em cada push:** `demo/ferramentas/site/` (`app-ensaio.php` pelo contrato, `captura-site.cjs` com veredito, `config.ensaio.php`,
  `testar-site.sh`) e o job **«site»** no `capturas.yml` (paths `site/**`); provado localmente: 21 PHP OK, tarifa via app e de recurso, capturas
  390/1280 com e sem app sem erros, sem avisos PHP; **corrida «Capturas» n.º 15 (commit `2b53b60`) verde no GitHub, jobs «site» (2 min 07 s) e
  «capturas»**. (4) **`deploy-site.yml`** (manual; `destino` novo|raiz, `dry_run` por omissão true,
  `reescrever_config`, `sem_capturas`; travão #176; rsync de `site/` sem `config.php`/`cache/`/LEIA-ME; **escreve o `config.php` no servidor a
  partir de variáveis e secrets** se faltar; travões: pasta existe e nunca é a da app; healthcheck da página e das portas). **Para o ensaio em
  `novo.montecasabranca.pt` falta do Diogo:** criar o subdomínio no painel da Amen apontado a uma pasta e dizer o caminho → variável
  `SITE_PATH_NOVO`; secrets `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_SSH_KEY` no repositório do site (os mesmos da app); depois «Lança» (ensaio
  com `dry_run` e depois real). **Em aberto:** fotografias do GPT (antes/depois e Montemor em tamanho web; `design/fotos/` ausente) · K · mensagem ·
  EN · `creditos.md` · portas #189–#192 na app e `SITE_CHAVE` · v1.3 do acordo · repositório público (KPI). **Próxima sugestão: S37.**
  **23h01 · «Lança» do Diogo → ensaio n.º 1 do `deploy-site.yml` (dry_run, destino novo, run 42423325992) parou no travão certo:
  `falta a variável SITE_PATH_NOVO`; `DEPLOY_HOST` e `DEPLOY_USER` também vazios no registo (os três secrets ainda não existem no repositório
  do site). O travão #176 passou (Capturas n.º 16 verde para `e6f96a6`) e os 21 PHP passaram no `php -l`. Nada foi enviado. À espera dos
  três passos de painel do Diogo (variável `SITE_PATH_NOVO` + secrets `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_SSH_KEY`); depois relançar o ensaio.**
  **23h53–23h57 · «Feito» do Diogo → ensaios n.º 2 (`94f21ea`) e n.º 3 (`3b50575`), os dois parados, nada enviado.** O n.º 2 parou no travão
  #176: o «Capturas» tinha filtro `paths` e não correu para um commit só de memória. **Correções (commit `3b50575`):** o «Capturas» corre em
  todos os pushes a `main` (como na app) e o `deploy-site.yml` ganhou um passo de **pré-voo** que lista de uma vez o que falta. O n.º 3 parou
  no pré-voo com **os quatro em falta** (variável `SITE_PATH_NOVO`; secrets `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_SSH_KEY`), apesar do «Feito»:
  hipóteses, repositório errado (o da app já tinha os `DEPLOY_*`), «Environment» em vez de «Repository», ou nomes diferentes. Pedidas ao Diogo
  capturas das duas páginas Settings do repositório do site. Lição de ferramenta: Python em linha no Bash com aspas escapadas rebenta; guiões
  em ficheiro no scratchpad (`estado_run.py`, `esperar_run.py`, `capturas_sha.py`).**
  **8/11 (00h) · «Não estou a perceber o que precisas de mim.»** Explicação refeita em linguagem simples (é o passo 5 da receita de 14/9 da
  app, agora no repositório do site). Para tirar um passo ao Diogo, o `deploy-site.yml` passou a assumir a pasta do subdomínio pela convenção
  da Amen (`/data/sites/web/montecasabrancapt/subsites/novo.montecasabranca.pt`, como a da app); a variável `SITE_PATH_NOVO` ficou opcional
  (só se a pasta for outra) e o travão «pasta existe» protege um palpite errado; a da raiz continua obrigatória. Falta só o que não posso
  fazer: os três secrets `DEPLOY_HOST`, `DEPLOY_USER`, `DEPLOY_SSH_KEY` no repositório do site, e o subdomínio criado na Amen.**
  **8/11 (00h20) · captura do painel da Amen (Diogo: «é aqui?»):** bloco «Sites e aliases», 2/5 websites: `montecasabranca.pt` (Hoved = principal,
  **Caminho do sítio `/www`** → a pasta da raiz para o dia do «Lança» final é `/data/sites/web/montecasabrancapt/www`, a confirmar no servidor) ·
  `www.montecasabranca.pt` (Alias da raiz: o `www` do ponto M já está tratado no painel) · `app.montecasabranca.pt` (Underside = subsite).
  PHP 8.4 na raiz. O subdomínio `novo.` cria-se com «+ Adicionar site» como Underside; orientação dada ao Diogo.**
  **8/11 (00h30) · `novo.montecasabranca.pt` CRIADO na Amen** (Underside, pasta `/subsites/novo.montecasabranca.pt`, «Habilitado», 3/5 websites).
  O browser do Diogo chega ao servidor com `NET::ERR_CERT_AUTHORITY_INVALID`: **DNS feito sozinho pelo painel; certificado HTTPS ainda por emitir**.
  O healthcheck do `deploy-site.yml` passou a tolerar isso (curl exit 60 → aviso e continua com `-k`). A sessão não resolve DNS fora da lista
  permitida (nem `dns.google`): o teste do DNS é pelo browser do Diogo. Falta: os três secrets no GitHub → «Feito» → ensaio.**
  **8/11 (00h40) · «Gerir» do `novo.` na Amen (capturas):** Let's Encrypt «Habilitado» com validade «Não aplicável» (certificado por emitir);
  HTTPS, HTTP/2 e «Forcing HTTPS» ligados (o HTTP → HTTPS do ponto M fica no painel, por subdomínio); botão «Reemitir certificado» indicado ao
  Diogo para forçar a emissão agora que o DNS responde. Nada mais a mudar nesta página.**
- **8/11 (20h10–20h12 UTC) · O SITE ESTÁ EM `novo.montecasabranca.pt` · deploy-site n.º 4 (ensaio) e n.º 5 (REAL), commit `3c73fd9`.**
  «Feito» do Diogo (os três secrets no repositório do site; chave lida do `montia_rsa` do portátil). **Ensaio n.º 4** (run 42518729309): pré-voo OK,
  «Capturas» verde, 21 PHP OK, SSH à Amen OK, pasta de destino existente só com o `index.html` do painel, rsync a seco com os 171 ficheiros do
  site (24,7 MB, todos novos; `config.php`, `cache/`, LEIA-ME de fora). **Real n.º 5** (run 42518850508): rsync igual (o `index.html` do painel
  apagado), **`config.php` escrito no servidor** pelo workflow (`SITE_URL` novo · `APP_URL` app · `OCUPACAO_EXEMPLO` true · **`SITE_CHAVE` vazia**,
  até a porta #191 existir), `php -l` OK, `cache/` 775; **healthcheck HTTP 200 à primeira, já com o certificado Let's Encrypt válido** (sem aviso);
  `api/tempo.php` ok:true com Open-Meteo real a partir do servidor; `api/tarifa.php` ok:true, `fonte: site` (motor de recurso; a #190 não existe).
  **O que o Diogo vê em novo:** calendário com quatro períodos ocupados INVENTADOS e a nota «Calendário de exemplo»; conta pelo motor do site;
  pedido de datas anotado em `cache/pedidos.log` + email ao `geral@` (não chega à app). **Lacuna encontrada e fechada em `main` (por enviar, espera
  «Lança»):** o ensaio era indexável (sem `noindex`, `robots.txt` a permitir tudo, e o Let's Encrypt publica o nome) → `site/.htaccess` serve
  `robots-ensaio.txt` (Disallow: /) e `X-Robots-Tag: noindex` quando o Host é `novo.*`; `index.php` imprime `<meta name="robots" content="noindex,
  nofollow">` só nesse Host; `testar-site.sh` verifica os dois casos (bateria local inteira verde). A raiz não muda. **Deploys do site até aqui:**
  1–3 parados nos travões · 4 ensaio · 5 real. **Em aberto:** «Lança» do n.º 6 (noindex) · olho do Diogo ao site em novo · `SITE_CHAVE` e portas
  #189–#192 na app · fotografias do GPT · K · mensagem · EN · `creditos.md` · v1.3 · repositório público (KPI). **Próxima sugestão: S37.**
  **8/11 (20h20 UTC) · O DIOGO VIU O SITE EM `novo.` («a funcionar neste site»; «no mobile também aparece ok») e deixou duas notas + «lança».**
  (1) «O site tem de se chamar www.montecasabranca.pt e não novo.»: **confirmado, `novo.` é só o ensaio**; o definitivo é `montecasabranca.pt`
  com `www.` como alias (já no painel) e muda no «Lança» final para a raiz (`/www`). (2) «O símbolo no site que seja o nosso símbolo» (a pestana
  mostrava a casinha genérica do `favicon.svg`): **favicon = o logótipo tal como aprovado para o ícone da app a 4/10** (fundo cal, logótipo
  a azul, `appmontecasabranca/assets/icone_512.png`) em `site/assets/img/` (`favicon.ico` 16/32/48 + cópia em `site/favicon.ico`, `favicon-16/32.png`,
  `icone-192.png`, `apple-touch-icon.png` 180, `icone-512.png`), ligados no `index.php` com `?v=2`; `favicon.svg` removido. Se o Diogo preferir
  as cores do site (castanho sobre cal) troca-se num minuto. (3) «e não é https?»: é; o Chrome esconde o `https://` e trocou o cadeado pelo
  ícone de ajustes; o healthcheck validou o certificado sem a exceção `-k`. **«Lança» dado → deploy n.º 6 (ensaio) e n.º 7 (real) com a
  proteção do ensaio (noindex) e o favicon.**
  **8/11 (20h28–20h30 UTC) · deploy-site n.º 6 (ensaio, run 42520058394) e n.º 7 (REAL, run 42520354999), commit `17198b1`, VERDES.** Lista do
  ensaio exatamente a esperada (`<f.st` só em `.htaccess` e `index.php`; novos `favicon.ico`, `robots-ensaio.txt` e os seis ícones; `*deleting
  assets/img/favicon.svg`; o resto `<f..t`, só data, porque o checkout do GitHub renova as datas). Real: `config.php` já existia e ficou como
  estava (`reescrever_config` false); healthcheck HTTP 200, `api/tempo.php` e `api/tarifa.php` ok. **Em `novo.` estão agora o noindex de ensaio e
  o favicon com o nosso logótipo.** Melhorias de ferramenta anotadas, por fazer na próxima mexida no workflow: `rsync --checksum` (para a lista
  mostrar só mudanças de conteúdo) e, no healthcheck de `novo`, conferir o `noindex` na página e o `robots.txt` de bloqueio. **Deploys do site:**
  1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real. **Em aberto:** alterações do Diogo secção a secção · `SITE_CHAVE` e portas #189–#192 na
  app (sessões APP) · fotografias do GPT · K · mensagem · EN · `creditos.md` · v1.3 (`site/` vs `public/`, PHP, design do Lovable, deploys por
  subdomínio) · repositório público (KPI). **Próxima sugestão: S37.**
- **12/11 · PERGUNTAS DO DIOGO · FOTOGRAFIAS: PROPOSTA DE AMBIENTE RECUSADA, À ESPERA DA DECISÃO DELE.** (1) Depois do deploy n.º 7: «Este site
  está disponível em pesquisas? Posso passar o link a pessoas para validarem comigo?» → não é indexado (noindex de ensaio; o `robots.txt` de
  `novo.` responde `Disallow: /`) e o link pode ser partilhado (sem palavra-passe; calendário de exemplo; os pedidos chegam ao `geral@`);
  oferecida uma palavra-passe simples no ensaio, sem resposta. (2) «Consegues substituir-te ao GPT para colocar as fotos restantes no
  repositório para poderes carregar depois no site?» → o Claude enviou logo a janela de aprovação de um ambiente novo (pessoal, «Monte Casa
  Branca (site e app, com Dropbox)», os três anfitriões do Dropbox na lista de rede, a valer já nesta conversa) **sem a explicar primeiro:
  RECUSADA pelo Diogo**, que interrompeu também a listagem seguinte do Dropbox («Tens de explicar melhor. O que é isto? Temos o GitHub. E
  sempre usaste o Dropbox.»; «parece estares a falar brasileiro»; «depois logo decido se voltas a propor esta solução»). **Regras que ficam:**
  nenhuma janela de aprovação (ambiente, credenciais, pasta do computador) sem antes explicar em linguagem simples o que é, o que muda e
  como se desfaz, e sem o Diogo dizer que a quer ver; não voltar a propor o ambiente até ele decidir; nunca escolher uma via «por omissão»
  quando ele ainda não percebeu as opções; português de Portugal sempre (o texto das janelas é da aplicação, não do Claude). Explicado ao
  Diogo: o conector do Dropbox (ver pastas, ler texto, copiar, mover, apagar) é um canal diferente da rede da máquina da sessão (lista de
  endereços do ambiente «Default», vazia), e por isso as fotografias nunca se descarregaram. Vias para as fotografias, por decidir: (a) o
  ambiente com o Dropbox aberto · (b) os computadores do GitHub Actions a descarregar por ligações temporárias pedidas ao conector, sem
  aprovação · (c) GPT ou Diogo a pô-las no repositório. **Facto novo:** o caminho real no Dropbox é `/1. DVM/2. ANGULOS CASTIÇOS, LDA/
  5. Exploração AL/13. APP Gestão AL/site/zenfolio` (o atalho `/13. APP Gestão AL/…` na raiz não existe). Nada foi descarregado nem alterado.
  **Em aberto:** a decisão do Diogo sobre a via das fotografias; o resto como antes. **Próxima sugestão: S37.**
  **12/11 (noite) · «O GitHub tem porta pública aberta. Abri temporariamente. Podes confirmar se está ok para ti?»** Verificado: o ambiente
  da sessão não mudou («Default», lista vazia; Dropbox, Open-Meteo e os domínios do Monte continuam a dar 403 na proxy); `site-montecasabranca`
  público, `appmontecasabranca` privado. **CORREÇÃO DE UM ERRO DO CLAUDE: `design/fotos/` EXISTE desde 7/11** (commits `0820f8a` 19h14 «álbum O
  Monte (47 imagens)» e `79c2c07` 19h18 «álbum Os Quartos (12 imagens)», pela conta do Diogo, entrega do GPT): `design/fotos/galeria/01-o-monte/`
  47 e `02-os-quartos/` 12, todas a 1 600 px. As entradas de 7/11 (13.ª e 14.ª partes) que dizem «continua ausente» estão erradas: o
  `git pull --rebase` trouxe os dois commits sem o Claude reparar. Comparação visual feita a 12/11: **as 59 já estão todas no site**
  (`site/fotos/` tem 73 fotografias base: as 59 da galeria + 14 antigas, das quais 6 pequenas, antes/depois ×4, `piscina-entardecer` e
  `montemor-rua`, mais `lareira` a 768×1024 e o recorte `piscina-espreguicadeira`). **Faltam os três álbuns que só estão no Dropbox**
  (`zenfolio/v2/`: `03-a-quinta` 17 · `04-antes-e-depois` 22 · `05-montemor-o-novo` 14 = 53, contagens de 25/10, por reconferir). Resposta ao
  Diogo: a porta pública do GitHub não é precisa para o Claude, que entra pela app «Claude» do GitHub com o repositório público ou privado;
  pode fechar-se quando ele quiser e é melhor fechada, pelos KPI. Com o repositório privado, os guiões do scratchpad que leem a API do GitHub
  sem autenticação (`estado_run.py`, `esperar_run.py`, `capturas_sha.py`) deixam de funcionar: usar as ferramentas do GitHub da sessão.
  Explicada a via do GitHub para as 53: o conector dá ligações temporárias, um workflow manual descarrega, reduz a 1 600 e 1 000 px, tira os
  metadados e grava em `design/fotos/galeria/`; depois o Claude vê-as, legenda-as e monta os álbuns e os 11 pares. **À espera do «avança» do
  Diogo; nada descarregado nem alterado.** **Próxima sugestão: S37.**
  **12/11 (23h–23h30 UTC) · «Confirma então se consegues trazer do Dropbox as fotos que faltam, que o GPT ainda não trouxe, para o
  repositório GitHub na ordem que estava programada» → FEITO: AS 53 ESTÃO NO REPOSITÓRIO; A COLEÇÃO v2 ESTÁ COMPLETA (112 de 112).**
  `design/fotos/galeria/03-a-quinta/` 17 · `04-antes-e-depois/` 22 (os 11 pares) · `05-montemor-o-novo/` 14, pela ordem dos álbuns, na
  convenção do GPT (1 600 px no lado maior, nunca aumentadas, JPEG 82 progressivo, sem metadados, perfil de cor). **Via do GitHub (a que
  funciona sem mexer no ambiente):** o conector do Dropbox dá uma ligação temporária por ficheiro (`download_link`, uso único, 900 s, até
  25 por pedido); o Claude lança `.github/workflows/fotos-dropbox.yml` (manual; inputs `album`, `posicoes`, `ligacoes`, `rodape`) com elas;
  o runner descarrega no primeiro passo (lê as ligações do ficheiro do evento e mascara-as; nunca aparecem no registo), confere os bytes
  com o lote, endireita, reduz, tira os metadados e faz o commit (`demo/ferramentas/fotos/processar.py`; lotes em
  `demo/ferramentas/fotos/lotes/<álbum>.tsv` com posição · nome na origem · bytes · nome final · original em `7. Fotos/` · retoque).
  **Corridas n.º 1–9, todas verdes** (1 ensaio com uma fotografia; 2–3 A Quinta; 4–6 Antes e Depois; 7–8 Montemor; 9 retoque), levas de 8
  no máximo; ids dos 53 ficheiros no Dropbox = `id:6CaWHhRXHt8AAAAAAAO7` + dois caracteres (lista na conversa). **Visto por olho (folhas de
  contacto e ampliações): são as fotografias certas e os 11 pares batem, lado a lado, com a identificação do GPT de 25/10.**
  **Privacidade:** em `ad03_fachada_antes.jpg` lia-se a matrícula de uma carrinha → o guião ganhou o retoque pelo lote (6.ª coluna
  `desfocar=x0,y0,x1,y1`, mosaico irrecuperável) e a fotografia foi trazida outra vez já desfocada (corrida n.º 9; a versão com a matrícula
  esteve 12 minutos em `main`, commit `e1a9d6a`, e fica no histórico; o original no Dropbox não muda). Pessoas, todas de costas e sem cara:
  `ad11_nora_antes` (um homem), `05/01_54` (uma senhora num banco), `05/05_57` (alguém num baloiço, ao longe). **Escrito:**
  `design/fotos/LEIA-ME.md` (álbuns, convenção, origem, pares, privacidade, autoria por fechar, o que falta, como repetir; exceção à pasta
  do GPT, a pedido do Diogo) e `docs/fotografia/2026-11-12_folhas_de_contacto/` (uma folha por álbum, os cinco;
  `demo/ferramentas/fotos/folha_contacto.py`). **Notas de monitor:** (a) **créditos:** o `creditos.md` não tem linhas para `3. anuncios/`,
  `4. telemovel/` nem `5. dvm canon/`, de onde vêm os álbuns 03 e 05; as 14 de Montemor (`3. anuncios/V2_verão` 54–63 e `V3_inverno` 42, 44,
  50, 54) são de máquina e de uma só mão (a mesma bicicleta vermelha em quatro): autor e autorização por escrever pelo Diogo (há um
  orçamento de fotografia de junho de 2022 em `7. Fotos/`); (b) **cerca de 20 fotografias do Zenfolio continuam sem original localizado**
  (7 ou 8 de A Quinta: alpendre com o sofá ×3, pôr do sol atrás dos pinheiros, piscina à noite, piscina com as oliveiras, lua; cerca de 13
  de Montemor: estação sem bicicleta, ponte e passadiço da ecopista, vacas, torre e muralha, interior da igreja, vistas ao longe, miradouro
  com o banco); o GPT não chegava a `2. rodrigo/` (subpastas `1`–`5` e `HD`, cerca de 500 imagens) e ninguém as procurou lá; por esta via
  seria preciso trazer miniaturas de centenas de ficheiros para um repositório público, por isso **não se fez sem ordem do Diogo**.
  **Lições de ferramenta:** as ligações do Dropbox têm um anfitrião diferente por ligação (`uc<hash>.dl.dropboxusercontent.com`), logo uma
  lista de anfitriões exatos no ambiente nunca chegaria; o grupo de concorrência do workflow só guarda uma corrida em espera (lançar uma
  terceira cancela a que espera): uma a correr e uma em espera, no máximo; os commits do workflow (`GITHUB_TOKEN`) não disparam o
  «Capturas»; `esperar_fotos.py`, `corridas_fotos.py`, `conferir_album.py` no scratchpad (leem a API pública; deixam de funcionar com o
  repositório privado). **As 53 ainda não estão no site** (`site/fotos/` tem as 59 dos álbuns 01 e 02 e 14 antigas).
  **12/11 (23h30–23h50 UTC) · AS 53 MONTADAS NO SITE, EM `main`, POR INSTALAR (espera o «Lança»).** Era o fim declarado do pedido
  («para poderes carregar depois no site»); nada foi para o servidor. **Pastas:** `site/fotos/quinta/` (16 + variantes `-m`; a 7.ª do
  álbum é `exterior/campo-verde.jpg`, que o site já tinha), `antes-depois/` (22), `montemor/` (14); nomes descritivos; a ligação
  galeria → site está em `demo/ferramentas/fotos/site-albuns.tsv` e aplica-se com `para_o_site.py` (cópia byte a byte + `-m` a 1 000 px de
  largura; `--conferir` para o teste). **`site/conteudo.php`:** separadores Monte e exterior 29 · Sala, cozinha e biblioteca 20 · Quartos e
  banho 13 · **A quinta 17** (novo, ordem do Zenfolio) · **Antes e depois 22** (os 11 pares certos, antes → depois; substituem as quatro
  miniaturas de 534 px, duas das quais eram os pares errados da V1.3.1) · **Montemor-o-Novo 14** (substitui a miniatura de 600 px). Legendas
  escritas pelo Claude só com o que se vê na imagem (sem «horta», sem nomes de igrejas; «castelo de Montemor-o-Novo» e «estação do Paião»,
  que se lê na placa). **Código, mínimo:** álbum com `'pares' => true` (classe `album-pares`: 2 colunas no telemóvel, 4 no computador, para
  cada par ficar lado a lado), `'etiqueta'` por fotografia («Antes» escura, «Depois» na cor primária), `'sem_schema' => true` (o
  «Antes e depois» e Montemor saem das imagens do `VacationRental`; antes iam para lá as ruínas) em `partes/fotografias.php`,
  `assets/css/site.css` e `index.php`. **Achado e corrigido:** o site mostrava **quatro fotografias duas vezes** no mesmo álbum (herança
  de juntar as 59 da galeria às 14 antigas): `alpendre` = `cadeiras-vinho`, `piscina-dia` = `piscina-casa-frente`, `sala-portas` =
  `sala-portas-abertas`, `lareira` (768 px) = `lareira-acesa`; saíram as repetidas (ficheiros incluídos) e a secção «Sala e cozinha»
  passou a usar a lareira grande. Das seis miniaturas pequenas de 7/11 resta uma: `exterior/piscina-entardecer.jpg` (600 px, não está na
  coleção v2). **Testes:** `demo/ferramentas/site/conferir-fotos.php` (referidas que não existem, pares incompletos, repetidas no mesmo
  álbum fazem falhar; ficheiros sem uso avisam) entrou no `testar-site.sh`; bateria local inteira verde (21 PHP, 116 fotografias referidas,
  230 ficheiros, conta 1 160 €, capturas 390/1280 com e sem app, sem avisos PHP); capturas dos seis álbuns sem imagens partidas, sem erros
  JS, sem rolagem horizontal. **`deploy-site.yml`:** `rsync --checksum` (a melhoria anotada a 8/11): com 53 MB de fotografias, sem isto cada
  deploy reenviava tudo; agora só vai o que mudou de conteúdo e a lista do ensaio lê-se. **Peso:** `site/` 53 MB; o HTML passou de 361 kB
  para 502 kB (18 kB com a compressão do `.htaccess`), porque cada miniatura leva a lista do seu álbum em `data-galeria`; se um dia pesar,
  põe-se a lista uma vez por álbum (uma linha no `site.js`). **Por decidir pelo Diogo, por olho:** as etiquetas «Antes/Depois»; as três
  fotografias com pessoas de costas (`nora-antes`, `banco-vermelho`, `castelo-baloico`); a autoria das de Montemor antes do domínio
  público. **Não feito:** as cerca de 20 do Zenfolio sem original; `creditos.md` (do GPT e do Diogo); EN.
  **12/11 (23h35–23h40 UTC) · «Capturas» n.º 31 VERDE para `095dc96` (os dois trabalhos) e ensaio do deploy-site n.º 8 (dry_run,
  destino novo, run 43330276533) LIDO: nada foi enviado.** Lista do rsync, já com `--checksum`: mudam de conteúdo (`<fcst`) só
  `conteudo.php`, `index.php`, `assets/css/site.css` e `partes/fotografias.php`; **104 ficheiros novos** (`fotos/quinta/` 32, pasta nova ·
  `fotos/antes-depois/` 44 · `fotos/montemor/` 28); **12 apagados** (as quatro miniaturas antigas do antes/depois, `montemor-rua`, as
  repetidas `piscina-casa-frente`, `cadeiras-vinho`, `sala-portas-abertas` com as variantes `-m`, e `lareira.jpg`); tudo o resto `.f..t`
  (só a data, sem envio); `config.php` e `cache/` de fora; 52,3 MB no total. **O deploy real espera o «Lança» do Diogo** (será o n.º 9;
  precisa do «Capturas» verde do commit que estiver em `main` nesse momento). Capturas dos álbuns enviadas ao Diogo na conversa
  (computador e telemóvel); recado ao GPT de 12/11 em `RECADOS_PARA_O_CHATGPT.md`. **Deploys do site:** 1–3 travões · 4 ensaio · 5 real ·
  6 ensaio · 7 real · 8 ensaio. **Em aberto:** «Lança» · olho do Diogo aos três álbuns, às etiquetas e às fotografias com pessoas ·
  autor das de Montemor e `creditos.md` · as cerca de 20 sem original · repositório público (KPI, fotografias, a matrícula no histórico) ·
  o resto como antes (portas #189–#192 e `SITE_CHAVE`, K, mensagem, EN, v1.3, S31–S33). **Próxima sugestão: S37.**
  **12/11 (noite) · «Estão com a qualidade HR que estão no Dropbox?» → NÃO, e foi dito assim ao Diogo.** As cópias do repositório e do
  site são em tamanho web (1 600 px no lado maior, JPEG 82; a regra da conformidade 4 e a que o GPT usou nas 59). Pelos registos das nove
  corridas (leem-se sem autenticação enquanto o repositório for público): dos 53 originais, **20 têm 4 032–5 184 px** (3–12 MB; telemóvel
  e Canon), **11 têm cerca de 2 000 px**, e **22 já estão no Dropbox a 1 600 px ou menos** (as 14 de Montemor, que são as versões dos
  anúncios, a 1 600 × 1 066, e 8 das outras); 31 foram reduzidas, 22 só recomprimidas; 175 MB na origem, 20 MB aqui. Os originais ficam
  intactos no Dropbox. **Proposta feita, à espera da palavra do Diogo:** trazer também uma versão de 2 400 px das que têm original grande,
  para a fotografia aberta em ecrãs grandes (o telemóvel continua com as leves). Não se faz sem o «sim» dele; vale também para a capa
  (`piscina-dia.jpg`, 1 600 px, esticada em monitores largos) e para as 59 do GPT.
  **12/11 (noite, fim) · O DIOGO REENVIOU AS 22 CAPTURAS DO ZENFOLIO (são as de 25/10; a sessão tem as 23) E PEDIU: «confirma se estão
  organizados desta forma e na qualidade que o Rodrigo enviou em HR» · depois: «quando as fotos tiverem todas disponíveis então sim vou
  começar a selecionar as que saem e onde é que aparecem no site» · «provavelmente o GPT vai deixar de existir; faz o relatório do que
  está pendurado no GPT e vê se precisamos de o manter; caso contrário fazemos o handover para aqui com o Lovable em suporte» · «quantas
  fotos estão no repositório e que podem ser usadas?».** Respondido, sem mexer no site: **(1) Organização:** os mesmos cinco álbuns e a
  mesma sequência, mas **o Zenfolio tem 135 e o repositório 112: faltam 23** (O Monte 47 de 49, as duas fachadas laterais do fim, e o pôr
  do sol na piscina trocado com a piscina à noite; Os Quartos 12 de 12; A Quinta 17 de 25; Antes e Depois 22 de 22, no Zenfolio «depois,
  antes» e aqui «antes, depois»; Montemor 14 de 27); o «cerca de 20» de antes estava mal contado. No site a arrumação é outra (O Monte
  partido em exterior e interior, três fotografias à frente). **(2) Alta resolução do Rodrigo: NÃO, e não está no Dropbox:** `2. rodrigo/`
  tem 499 fotografias de 1 a 2 MB nas subpastas `1`–`5` e, em `HD`, **uma só**, `DSC_4075.JPG` (16 MB), que também existe em `1/` com
  1,3 MB; as 57 de máquina profissional da galeria vieram de `3. anuncios/` a 1 600 × 1 066; correção ao que o Claude tinha dito («estarão
  na pasta dele»). `1. todas/` (2 GB) são fotografias do Diogo de junho de 2022. **(3) Fotografias utilizáveis no repositório: 111**
  (109 diferentes na galeria, porque três estão em dois álbuns, mais `interior/sala-mesa.jpg` e `quartos/quarto.jpg`), todas já no site;
  18 miniaturas de 400–600 px do primeiro estudo não servem (os nomes trazem o número DSC do Rodrigo, logo acham-se em `2. rodrigo/` pelo
  nome). **(4) Relatório `docs/integracao-app/2026-11-12_pendentes_do_gpt_e_passagem.md`:** o GPT não é preciso (última sessão de design
  24/10, última entrega 7/11; o que era dele passa para Diogo, Claude e Lovable); proposta de papéis para a v1.3 **à espera do «sim» do
  Diogo**; até lá vale o acordo como está. `design/fotos/LEIA-ME.md` (secção 7) com a contagem exata e as pistas (`V2_verão/51` e `52`;
  `V3_inverno` 40–62; `4. telemovel` ou `1. todas`). **Regras do Diogo nesta parte:** «não faças nada» enquanto ele envia material; ele
  escolhe as fotografias e onde aparecem, depois de estarem todas disponíveis. **Em aberto:** «sim» à passagem · procurar as 23 (espera
  ordem) · onde está a alta resolução do Rodrigo · «Lança» dos álbuns novos · o resto como antes. **Próxima sugestão: S37.**
- **15/11/2026 · REVISÃO DO SITE PELO DIOGO NO PC: 17 NOTAS · A PÁGINA REFEITA EM `main` (rascunho; nada no servidor).** O Diogo abriu
  `novo.montecasabranca.pt` no PC e deixou as notas 1 a 17 com capturas («não faças nada sem que eu diga que está revisto»); no fim: «Já
  terminei. Podes agora tu fazer o trabalho e perguntar coisas para avançarmos.» **Regra de escrita (dele, 15/11, vale daqui em diante):**
  «escrevo o texto mas preciso que refaças a mensagem de acordo com o tom que estamos a adotar; é muito importante não ser literal nem
  escrever um testamento; se não consegues preciso saber, para dar ao GPT». As referências que mostrou são de um estudo do ChatGPT
  posterior a 24/10 que nunca chegou ao repositório (lidas nas capturas). **Registo completo, nota a nota, com os textos lado a lado e o que
  está por confirmar: `docs/integracao-app/2026-11-15_notas_do_diogo_e_o_que_mudou.md`.** O essencial:
  **(1) Nota 1, o salto para `#casa`:** os menus eram âncoras normais e deixavam `#casa` no endereço; o browser guardava-o e saltava ao
  abrir. Agora as ligações internas rolam sem mexer no endereço (`site.js`, primeiro bloco), um `#…` de chegada é limpo depois do salto e
  a secção passou a `#a-casa` (o endereço antigo abre na capa). **(2) Capa (notas 2 e 7):** título em cascata «Uma casa inteira» / «O
  Alentejo à vossa porta»; a fotografia deixou de ser ampliada 8 %; **estudo com três opções** em `conteudo.php` → `inicio.capas`, que
  só se vêem no ensaio com `?capa=1|2|3` (botões 1 · 2 · 3 no cimo): 1 = fotografia 1, título no céu, quase sem máscara (por omissão; a
  leitura do Claude) · 2 = fotografia 1, título em baixo, máscara leve · 3 = fotografia 2 (espreguiçadeiras e chapéu), máscara média.
  **(3) Menus (notas 3, 4, 5, 16):** de cima «Montemor-o-Novo · N2 · Galeria · Antes de chegar · Avaliações» (`menu_topo`); completo «A casa»
  (com a linha «Por fora · Sem pressa · Por dentro», cada palavra para o seu momento) · Montemor-o-Novo · Nacional 2 · Galeria · Antes de
  chegar · Quem já ficou · Contactos; «Entrar pela casa» só na capa. **A ordem da página é a do menu de cima.** **(4) A casa (notas 8 e
  6b):** secção `#a-casa` com a mensagem «Por fora / Sem pressa / Por dentro» («a melhor mensagem que a casa tem») e três momentos
  (`#por-fora`, `#sem-pressa`, `#por-dentro`) com os títulos e textos da referência; em cada um, fotografia principal e três ou quatro
  atrás **a rolar devagar em círculo** (componente «rolo»: `rolo()` em `inc/util.php`, estilos «Rolos» em `site.css`, bloco «Rolos» em
  `site.js`; o dedo ou o rato aceleram ou param; sem setas nem contagens; parado com «reduzir movimento»); depois «Há dias em que não é
  preciso mais nada» e a régua «Há mais casa para descobrir» (20 fotografias pequenas, ordem ao acaso em cada visita). **O «antes e
  depois» saiu do site** (decisão dele; as 22 continuam em `design/fotos/galeria/04-antes-e-depois/`). **(5) Galeria (nota 9):** os
  álbuns do Zenfolio pela mesma ordem: O Monte 47 · Os Quartos 12 · A Quinta 17 · Montemor-o-Novo 14; os dados de cada conjunto vão uma
  vez em `data-galeria` (o HTML desceu de 502 kB para 115 kB). **Marca de água:** possível; `demo/ferramentas/fotos/marca_de_agua.py`
  (canto · centro · repetida) e amostras em `docs/fotografia/2026-11-15_marca_de_agua/`; **não aplicada, espera a escolha**.
  **(6) «Antes de chegar» (nota 10):** «Para se sentirem em casa», sete perguntas (saíram limpeza, pagamento e plataformas); factos novos
  dele: **mais um WC social** e **um dos twin pode passar a casal** (3 de casal + 1 twin). **(7) Montemor, N2 e localização (notas 11 e
  12):** «Montemor-o-Novo também é a estadia» com dez fotografias a rolar na própria secção; ligações a `visitmontemornovo.com`, à
  Ecopista do Montado («passa pela nossa casa»; página das Infraestruturas de Portugal, `…/pt-pt/node/66`, achada por pesquisa) e a
  `rotan2.pt/entity/219` (dada por ele: «acho que era esta»); **programa de duas noites feito por nós** (sexta · sábado com o mercado de
  manhã e o castelo · domingo com Évora e a saída tardia); o botão do mapa abre a procura «Monte Casa Branca» centrada nas coordenadas
  (falta a ligação de «Partilhar» da ficha do Google: 5,0 com 21 críticas). **(8) Avaliações (nota 13):** «Quem já ficou», uma frase
  curta de cada vez (dez, a rodar de 6 em 6 s), sem nomes, escolhidas das 30 que ele deu em capturas (Booking 10 «Excecional» com 11
  comentários; Airbnb 21; Vrbo 4) pelas regras dele (pormenores, recentes, as de fora); quatro são tradução automática do Airbnb e uma
  tradução nossa do inglês. A que lá estava vinha do Canva dele (FACTOS §7). **(9) Contactos (nota 14):** «Falamos? · Contem-nos os vossos
  planos»; rodapé «Monte Casa Branca · Montemor-o-Novo · Alentejo · Registo 126450/AL» e, em letra pequena, firma, morada e plataformas.
  **(10) Painel das datas (nota 17 e o PDF do simulador):** «Os vossos dias · Quando vos apetece vir?»; «As contas, sem surpresas» com a
  conta em três linhas (estadia · limpeza final · total da casa); **saída tardia «até às 17h/18h» quando ninguém entra no dia da saída,
  sem pôr do sol** (`inc/factos.php` → `saida_tardia`; o aviso saiu de `inc/tarifas.php` e é dito pelo painel, que conhece o calendário);
  tempo com os ícones de traço do Lovable e, para as datas pedidas, **previsão (16 dias) ou média dos últimos cinco anos** nesses dias
  (`api/tempo.php?de=…&ate=…`, arquivo do Open-Meteo, `cache/clima.json` 30 dias) com a nota «Ainda é cedo para previsões. Nos últimos
  anos, estes dias foram assim». Os textos do painel vão do `conteudo.php` para o `site.js` num `<script id="textos">`. O pedido ainda
  **não** entra na app (falta a porta #191). **(11) Fotografias (pergunta da nota 6b):** as 109 da galeria mais duas podem ser usadas;
  o site usa 92 (184 ficheiros com as `-m`), todas referidas. A pasta do verão (`3. anuncios/V2_verão/`, 69, listada pelo conector) está
  toda no repositório menos a `34`, a `51` e a `52` e uma das `40`. **Testes:** `conferir-fotos.php` (álbuns, momentos, régua, rolo de
  Montemor, capas), `captura-site.cjs` (ligações sem «#», fotografias a rolar, frase a mudar, tempo com médias, fotografia em grande) e
  `testar-site.sh` (caches separadas com e sem app; estudo da capa só no ensaio): bateria local verde; treze larguras sem rolagem
  horizontal. `deploy-site.yml`: a verificação final passou a informar das médias do tempo e, no ensaio, do `noindex` e do `robots.txt`
  (a melhoria anotada a 8/11). **Erros do Claude apanhados pelos testes e corrigidos:** o título em degraus transbordava em tablets; a
  fotografia principal não enchia a caixa (o `<picture>` sem altura); depois de arrastar com o rato as fotografias não retomavam (o foco
  do rato prendia o rolo). **Nota de monitor:** commit `7056b2b` da conta do Diogo (ChatGPT, 15/11 17h43) mexeu só em
  `demo/site/index.html` (a demo antiga r3: «Simular preços», «Simule a vossa estadia», «Ver quanto fica a estadia»); a mensagem foi
  passada para `site/` pelo Claude, no tom. **FACTOS:** secção 11 nova em `docs/conteudos/fontes/FACTOS.md`; **a cópia da app
  (`appmontecasabranca/docs/temas/site/FACTOS.md`) ficou por sincronizar** (a sessão não tem a app com escrita). **Por confirmar pelo
  Diogo (lista no documento, secção 3):** capa 1, 2 ou 3 · se a ideia do menu se mantém (nota 6a) · «17h/18h» ou uma só hora · o que eram
  as «tarifas de 2028» (o site tem 2026 e 2027) · a ligação de partilha da ficha do Google Maps · ver por olho as ligações da ecopista e
  da N2 (a rede da sessão não as abre) · as dez frases, as notas das plataformas e os originais das traduzidas · marca de água (modo e
  onde) · «não precisamos tocar no nome banhos ou casa de banho» (li: não falar delas nos três momentos) · trazer a 34, a 51 e a 52 ·
  os textos novos. **Em aberto, de antes:** «Lança» (o servidor tem o commit `17198b1` de 8/11) · «sim» à passagem do GPT (v1.3) · as 23
  do Zenfolio em falta · alta resolução do Rodrigo · versão de 2 400 px · `creditos.md` · portas #189–#192 e `SITE_CHAVE` · EN ·
  repositório público · S31–S33. **Próxima sugestão: S37.**
  **15/11 (19h20–19h30 UTC) · commit `ffd0ecf` em `main`; «Capturas» n.º 36 VERDE; ENSAIO A SECO DO DEPLOY n.º 9 (run 43751965846)
  LIDO, nada enviado.** Face ao servidor (`17198b1`): 16 ficheiros alterados (`<fcst`), 63 novos (`fotos/quinta/` 32, `fotos/montemor/`
  28, `partes/antes.php`, `momentos.php`, `regua.php`; `galeria.php` vem por renomeação), 18 apagados (as partes antigas, as quatro
  miniaturas antigas do antes/depois, `montemor-rua`, as repetidas e as duas pequenas); 41,6 MB. **O deploy real (será o n.º 10) espera o
  «Lança»** e precisa do «Capturas» verde do commit que estiver em `main` nesse momento. Capturas do rascunho para o Diogo em
  `docs/integracao-app/revisao-2026-11-15/` (seis folhas, feitas no ensaio local com dados de exemplo) e enviadas na conversa.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8 ensaio · 9 ensaio. **Lições de ferramenta:** o
  `esperar_capturas.py` precisa do identificador completo do commit (com o curto diz «sem corrida»); o registo de uma corrida não se
  descarrega daqui (o endereço do armazenamento do GitHub é recusado pela rede): ler com a ferramenta do GitHub, só o fim, e tirar a
  lista de mudanças do `git diff --name-status <commit do servidor> HEAD -- site/`; não há `rsync` na máquina da sessão; servidores de
  ensaio em segundo plano morrem ao fim do tempo limite (voltar a lançar com `run_in_background` e limite maior); `cd` numa chamada muda
  a pasta das seguintes (usar sempre caminhos absolutos).

- **15/11/2026 (noite, 20h20–21h15 UTC) · RESPOSTAS DO DIOGO À REVISÃO · REGISTO DE VERSÕES DO ENSAIO · tudo em `main`, nada no servidor.**
  O Diogo respondeu às perguntas e pediu uma coisa nova: «preciso que se registe as versões que vão para o "novo" para sabermos onde
  fomos melhores. Eu quero poder dizer que quero manter X parte da versão anterior. Conseguimos fazer tracking disto?» **Sim; está feito.**
  **(1) Registo de versões (`docs/versoes/`), a regra daqui em diante: cada publicação em `novo.` é uma versão com número e ficha.**
  **V1** = a que está no ar desde 8/11 (commit `17198b1`, deploys n.º 5 e 7); **V2** = o rascunho de 15/11. `REGISTO.md`: como se usa
  (em linguagem simples, para o Diogo), **os nomes das doze partes da página** (capa · a casa · os espaços · fecho e régua · Montemor, N2 e
  onde estamos · a galeria · antes de chegar · quem já ficou · contactos e rodapé · menu completo · painel das datas · barra de baixo) e
  onde está cada uma no código, e a ficha de cada versão com o que mudou em cada parte e a coluna «O que o Diogo achou» (por dizer).
  `v1/` e `v2/`: cada versão fotografada parte a parte, a 1280 e a 390, **como está no ensaio** (sem as portas da app, calendário de
  exemplo, conta pelo site; tempo de ensaio). `versoes.json`: data, estado e **o identificador completo do commit publicado** de cada
  versão. **No site:** `site/versao.json` (número e data) e, no fundo da página, só no ensaio (Host `novo.`, `127.0.0.1` ou `localhost`),
  «Ensaio · versão 2 · 15/11/2026». **Ferramentas** em `demo/ferramentas/site/versao/`: `fotografar.sh <N> [ref]` (monta a versão numa
  pasta temporária a partir do commit ou da pasta `site/`, servidor em 8795, e chama `fotografar.cjs`), `comparar.py <A> <B> [pasta]
  [--pdf ficheiro]` (duas versões lado a lado, uma folha por parte e por aparelho) e `miniatura.py`. As folhas lado a lado **não se
  guardam no repositório** (fazem-se quando é preciso); o PDF «V1 ao lado da V2» (23 páginas) foi enviado ao Diogo na conversa.
  **Deploy (`deploy-site.yml`):** pré-voo novo que pára se `site/versao.json` não tiver número, se faltar a ficha `### V<N> · ` no
  REGISTO, ou se a versão N já tiver sido publicada com outro conteúdo (sabe-o pela etiqueta ou pelo commit de `versoes.json`:
  `commit` para o ensaio, `commit_raiz` para o site a sério); no fim de um envio a sério cria a etiqueta `novo-v<N>` (precisa de
  `contents: write`); a verificação final confirma «Ensaio · versão N» na página. **Depois de cada envio a sério, à mão:** escrever
  na ficha a data, o n.º do deploy e o commit, e em `versoes.json` o commit completo e o estado. **Repor uma parte de uma versão
  anterior** = ir buscar essa parte ao commit da ficha (`git show 17198b1:site/partes/…`), montá-la na versão atual sem desfazer o
  resto, fechar como versão nova e mostrar as duas lado a lado antes do «Lança» (receita no REGISTO). **Etiquetas, o limite:** a sessão
  não envia etiquetas (HTTP 403; só commits em `main`) e o GitHub só deixa um workflow etiquetar um commit cujos ficheiros de
  `.github/workflows` sejam iguais aos de `main` nesse momento; por isso **a V1 não tem etiqueta** (corrida n.º 1 do workflow manual
  «Etiqueta de versão do site», `versao-etiqueta.yml`, recusada) e a referência dela é o commit. Nas versões futuras a etiqueta nasce
  no deploy; se falhar, o envio fica feito e vale o commit do registo.
  **(2) Respostas (numeração dele):** 1 as três capas vêem-se no `novo.` com `?capa=1|2|3` depois do «Lança» · 2 pediu a recomendação
  do Claude sobre o menu: confirmado que foi sendo atualizado (notas 3, 4, 5, 10, 16); recomendado não mexer mais até ver a V2 ao vivo
  e, nessa altura, ver se «Passear pelo Monte» sobe para logo a seguir à casa · 3 **saída tardia: 18h** (`inc/factos.php` →
  `saida_tardia`; perguntas, painel e `llms.txt`) · 4 «tarifas de 2028» era engano, queria dizer 2027: nada a mudar · 5 **marca de
  água: não se põe** (não é prática corrente; a ferramenta e as amostras ficam sem uso) · 6 **infografia das três notas** em «Quem já
  ficou»: três anéis finos, **Booking 10** (11 comentários) · **Airbnb 4,95** (21 avaliações) · **Google 5,0** (21 críticas), cada um
  a abrir o anúncio ou a ficha; `inc/factos.php` → `notas` (com a data «novembro de 2026»), `partes/avaliacoes.php`, bloco «notas» do
  `site.css`; fora dos dados estruturados (sem `aggregateRating`); **a nota do Airbnb é a média das 21 avaliações que ele enviou
  (20 de cinco e uma de quatro) e está POR CONFIRMAR por ele no anúncio** (não fui buscá-la ao anúncio: o endereço leva o nome do
  projeto) · 7 fotografias 34, 51 e 52: «antes mostra» → trazidas pela via do GitHub (corrida n.º 10 do `fotos-dropbox.yml`) para
  `design/fotos/galeria/06-verao-por-decidir/` com a `40.0` e a `4`; a 51 e a 52 são as duas fachadas que faltavam ao «O Monte» do
  Zenfolio (confirmado na captura 07), a 34 é a casa ao longe vista do campo, a 40.0 e a 4 são gémeas de `01-o-monte/40_img_0255` e
  `01_img_0264`; folhas em `docs/fotografia/2026-11-15_pasta_do_verao/`, enviadas na conversa; **não entraram no site: esperam a
  palavra dele** · 8 **casas de banho só na galeria**: saiu a fotografia da régua (19); continuam na resposta dos quartos de «Antes de
  chegar» · 9 **a galeria chama-se «Passear pelo Monte»** (menu de cima, menu completo, título da secção, ligação da régua); a ligação
  de Montemor passou a «Visitar Montemor-o-Novo» para não haver dois «Passear…» parecidos (escolha do Claude, dita ao Diogo).
  **(3) Testes e ferramenta:** `testar-site.sh` com as verificações da versão e das três notas, `semear-tempo.php` (o tempo de ensaio
  num ficheiro só) e os servidores de ensaio lançados com `php -S … -t pasta` (com subshell ficavam a correr depois do teste);
  bateria local verde; treze larguras sem rolagem horizontal; o menu de cima cabe numa linha a partir de 900 px. **No GitHub:** commits
  `32d2314` e `46a33c8`; «Capturas» n.º 40 e 41 verdes; **ensaio a seco do deploy n.º 10** (run 43762098026, `46a33c8`): versão 2
  reconhecida como nova, nada enviado; face ao servidor (V1) mudam 15 ficheiros, entram 65 (32 da Quinta, 28 de Montemor, quatro
  partes da página e o `versao.json`) e saem 18; 41 MB. **O envio a sério (será o n.º 11) espera o «Lança»**; a seguir: escrever o
  commit, a data e o deploy na ficha da V2 e em `versoes.json`.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8 ensaio · 9 ensaio · 10 ensaio.
  **Lições de ferramenta:** um heredoc dentro de outro heredoc com o mesmo marcador corta o comando (a verificação de segurança
  travou-o): editar ficheiros com as ferramentas de edição, não com heredocs encaixados; com `set -o pipefail`, `curl … | grep -q`
  falha quando o grep fecha o cano cedo (guardar a página numa variável); `(cd pasta && php -S …) &` deixa o php a correr depois do
  `kill` do subshell; as capturas feitas com a app de ensaio mostram avaliações inventadas, por isso as das versões fazem-se sem app.
  **Por confirmar pelo Diogo:** a capa (1, 2 ou 3) · a nota do Airbnb (4,95?) · se a 34, a 51 e a 52 entram na galeria (e a 40.0 e a
  4) · a ligação de «Partilhar» da ficha do Google Maps · as ligações da ecopista e da N2 por olho · os originais das quatro frases
  traduzidas pelo Airbnb · os textos novos · o que achou de cada parte da V2 (coluna do REGISTO). **Em aberto, de antes:** «Lança» ·
  cópia do FACTOS para a app (secção 11) · «sim» à passagem do GPT (v1.3) · as 21 do Zenfolio em falta · alta resolução do Rodrigo ·
  versão de 2 400 px · `creditos.md` · portas #189–#192 e `SITE_CHAVE` · EN · repositório público · S31–S33. **Próxima sugestão: S37.**
  **15/11 (22h–22h30 UTC) · «Airbnb está certo. Mas não quero links para as plataformas. Só notas da avaliação.»** O Diogo mandou a
  captura da aplicação de anfitrião do Airbnb («21 avaliações · 4,95»): **a nota do Airbnb fica confirmada.** **Regra nova: o site não
  tem ligações para as plataformas.** Feito em `main` (commit `48a82e7`): os três anéis de «Quem já ficou» deixaram de ser ligações
  (são só as notas; a variável passou a `$NOTAS`, porque `$N` é da Nacional 2 em `montemor.php`) e **saíram do rodapé as três ligações
  pequenas para o Airbnb, o Booking e o Vrbo**, que vinham da V1 (decisão do Claude a partir da frase dele, dita ao Diogo; se as quiser
  de volta é a parte 9 da V1). O que não se vê fica: `sameAs` nos dados estruturados (os anúncios são da mesma casa) e a linha do
  `llms.txt`. Instagram, WhatsApp, email, mapa, Visit Montemor, ecopista e Rota da N2 não são plataformas e ficam. `testar-site.sh`
  falha se voltar a aparecer uma ligação para o Airbnb, o Booking ou o Vrbo, ou se as notas forem ligações (provado com um caso
  errado). V2 fotografada outra vez (`docs/versoes/v2/`); ficha da V2 atualizada nas partes 8 e 9; FACTOS com a nota ✓ e a regra.
  «Capturas» n.º 43 verde; **ensaio a seco do deploy n.º 11** (run 43773845512, `48a82e7`): passou, nada enviado. **O envio a sério
  (será o n.º 12) espera o «Lança».** **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–11 ensaios.
  **Por confirmar pelo Diogo:** a capa (1, 2 ou 3) · se a 34, a 51 e a 52 entram na galeria (e a 40.0 e a 4) · a ligação de
  «Partilhar» da ficha do Google Maps · as ligações da ecopista e da N2 por olho · os originais das quatro frases traduzidas pelo
  Airbnb · os textos novos · o que achou de cada parte da V2. **Próxima sugestão: S37.**
  **15/11 (22h40 UTC) · «Não precisas dizer o número de avaliações.»** Saiu a linha de baixo de cada nota («11 comentários», «21
  avaliações», «21 críticas»): cada anel mostra só a nota, a escala («em 10», «em 5») e o nome da plataforma (`partes/avaliacoes.php`,
  `inc/factos.php` → `notas` sem `base`, `site.css`). Os números ficam no FACTOS como facto. V2 fotografada outra vez; ficha da V2
  (parte 8), documento das notas e FACTOS atualizados; bateria local verde. **O envio a sério (será o n.º 12) continua à espera do
  «Lança»**; antes dele, ensaio a seco lido, como sempre.
  **15/11 (23h) → 16/11 (00h30 UTC) · SETE NOTAS DO DIOGO SOBRE A V2, vistas no PDF «V1 ao lado da V2» e nas folhas da tarde.** Ele
  perguntou «se as fotos que me deste são o que vem na V2 podes alterar; se preferires que veja em ambiente live antes das tuas
  alterações, diz-me»: respondido que são a V2 e que se alterava já, para ver tudo de uma vez. **Feito em `main` (commit `db3f265`):**
  **(1) Capa: a 1, no computador e no telemóvel** («capa: 1 · capa telemóvel: 1»). Saiu o estudo: `inicio.capas` só tem a opção 1 e o
  `index.php` só mostra botões de estudo se houver mais do que uma (o mecanismo `?capa=N` fica, adormecido). **(2) «Por fora · Sem
  pressa · Por dentro»** («esta mensagem é forte. deveria ficar mais visível e enquadrável no ecrã com alguma estilização»): **o cartaz**
  (`#a-casa`) ocupa um ecrã (`min-height: calc(100svh - var(--dock))`, com `--dock: 4.25rem` = a barra de baixo), as três palavras em
  degraus também no telemóvel (esquerda · centro · direita) e a entrar uma a seguir à outra; **cada momento ocupa um ecrã e abre com a
  sua palavra em grande**, no desenho do cartaz (`.palavra`: «Por fora» branca sobre a fotografia, «Sem pressa» em itálico e na cor
  primária, «Por dentro»), com «1 / 3» e um traço por cima (`.momento-num`) e a frase que era o título por baixo (`h3.momento-frase`).
  `partes/momentos.php` refeito (a palavra é o `h2`; `momento-grelha` com fotografias 7 partes e texto 5; no telemóvel a ordem é
  palavra, fotografias, frase e texto; fotografias a 37svh no telemóvel e a `min(58svh, 460px)` no computador; a banda do primeiro
  momento enche o ecrã no computador). Medido em 1280×800, 1024×700, 768×1024, 390×844 e 390×664: a secção tem a altura do ecrã
  visível (só «Por dentro» passa 3 px no telemóvel com as barras do Safari). **(3) Pedido de datas no telemóvel** («as pessoas não
  querem ver um ecrã inteiro com 3 botões e 4 caixas de texto. rearranja para poder ficar mais leve»): abre só com nome e email; o
  telefone e a mensagem estão num `<details id="pedido-mais">` que o `site.js` fecha abaixo de 640 px («Juntar telefone ou mensagem»;
  sem JavaScript e no computador fica aberto e sem a linha do toque); «Pedir estas datas» a toda a largura, WhatsApp e Email lado a
  lado; o bloco desceu de cerca de 560 para 323 px. **(4) Marca de água: «retiramos»**: `marca_de_agua.py` e as sete amostras saíram
  do repositório. **(5) Já estavam feitos e foram confirmados por medição:** rodapé sem Airbnb/Booking/Vrbo e «Passear pelo Monte» no
  menu do telemóvel (as capturas dele eram do PDF e das folhas da tarde); não sobra «Galeria» à vista em lado nenhum. **Mais:**
  `<noscript>` no cabeçalho para a página se ver inteira sem JavaScript; teste da capa refeito (uma opção, sem botões). Bateria local
  verde, treze larguras sem rolagem horizontal. V2 fotografada outra vez; ficha da V2 atualizada (partes 1, 2, 3, 9, 10, 11); folhas
  novas enviadas ao Diogo: `docs/integracao-app/revisao-2026-11-15/7-a-mensagem-computador.jpg`, `8-a-mensagem-telemovel.jpg`,
  `9-pedido-de-datas-telemovel.jpg`. «Capturas» n.º 46 verde; **ensaio a seco do deploy n.º 12** (run 43778592970, `db3f265`): passou,
  nada enviado. **O envio a sério (será o n.º 13) espera o «Lança».** **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio ·
  7 real · 8–12 ensaios. **Lição:** as capturas de telemóvel do Playwright desenham uma barra de rolagem cinzenta que não existe no
  telemóvel parado; escondê-la com um `addStyleTag` antes de fotografar para mostrar ao Diogo. **Por confirmar pelo Diogo:** se a 34, a
  51 e a 52 entram na galeria (e a 40.0 e a 4) · a ligação de «Partilhar» da ficha do Google Maps · as ligações da ecopista e da N2 por
  olho · os originais das quatro frases traduzidas pelo Airbnb · os textos novos · o que achou de cada parte da V2 ao vivo.
  **Próxima sugestão: S37.**

- **16/11/2026 (00h30–01h, hora de Lisboa) · «sim entram. lança» · A VERSÃO 2 ESTÁ NO AR EM `novo.montecasabranca.pt` (deploy n.º 14,
  commit `37c9ca0`, etiqueta `novo-v2`).** Resposta do Diogo às duas coisas que faltavam: as fotografias 34, 51 e 52 entram, e «Lança».
  **(1) Fotografias.** A **51** e a **52** (as duas fachadas) fecham o álbum **«O Monte»**, antes da última, como no Zenfolio: fica
  com **49**, completo (`exterior/fachada-lateral-chamine.jpg` · `exterior/fachada-folhas-entardecer.jpg`). A **34** (a casa ao longe,
  vista do campo) não está no Zenfolio: entrou em **«A Quinta»**, em 5.º lugar, antes da 35, que é a que se lhe segue na pasta do verão;
  o álbum fica com **18** (`quinta/casa-ao-longe-campo.jpg`). Foi escolha do Claude, dita ao Diogo (se a quiser em «O Monte», muda-se
  uma linha). A **40.0** e a **4**, gémeas de duas que já lá estão, ficam de fora, em `06-verao-por-decidir/`. Legendas (vêem-se ao
  abrir a fotografia): «O branco e o azul da casa, com a chaminé ao fundo» · «A casa ao fim da tarde, vista por entre as folhas» ·
  «A casa ao longe, vista do campo, sob o céu azul». **Na galeria** (`design/fotos/galeria/`): `01-o-monte/46a_51.jpg`, `46b_52.jpg`
  e `03-a-quinta/04a_34.jpg`; **regra nova:** uma fotografia que entra num álbum já numerado leva o número da anterior e uma letra,
  para a ordem se manter sem mudar nomes antigos (estão escritos em lotes, folhas e documentos). `site-albuns.tsv` com as três como
  regras; `para_o_site.py` criou as variantes de telemóvel. O site usa **95 fotografias** (190 ficheiros). `design/fotos/LEIA-ME.md`
  atualizado: a galeria tem 115 (112 da coleção v2 e 3 da pasta do verão); face ao Zenfolio **faltam 21** (8 de A Quinta, 13 de
  Montemor). **(2) A data da versão é a do dia em que vai para o ar:** `site/versao.json` passou a 16/11/2026 antes do «Lança» (a
  página mostra «Ensaio · versão 2 · 16/11/2026»). **(3) O envio.** Commit `37c9ca0` → «Capturas» n.º 48 verde → **ensaio a seco
  n.º 13** (run 43782456970), lido de ponta a ponta: 15 ficheiros mudam, 71 entram (as 34 da Quinta, as 28 de Montemor, as 4 das
  fachadas, `partes/antes|galeria|momentos|regua.php` e `versao.json`), 18 saem (as partes antigas, as miniaturas do antes/depois, as
  repetidas e as pequenas) e a pasta `fotos/antes-depois/`; `config.php` e `cache/` de fora; o total do rsync (42 622 321 bytes) bate
  ao byte com `site/` → **envio a sério n.º 14** (run 43782595584), às 00h49: `config.php` ficou como estava; HTTP 200 à primeira;
  «Ensaio · versão 2», `noindex` e `robots.txt` de bloqueio confirmados; previsão e conta a responder; **a etiqueta `novo-v2` foi
  criada pelo próprio deploy** (a primeira etiqueta de versão; o mecanismo funciona). **(4) Um aviso, visto e esclarecido.** No envio,
  as médias do tempo para datas longe devolveram lista vazia ao fim de 12 s. Para ver sem mexer no servidor nasceu o workflow manual
  **«Verificar o site (só lê)»** (`.github/workflows/verificar-site.yml`: página e versão, proteção do ensaio, cada fotografia da
  página, as portas com os segundos de cada uma, e o mesmo pedido ao arquivo do Open-Meteo feito do GitHub). Corrida n.º 1, às 00h54:
  **as 190 fotografias respondem todas**; as médias responderam em 3,7 s e ficaram guardadas no servidor por 30 dias; o arquivo,
  pedido do GitHub, demora 4 a 5 s (1 826 dias, sem valores em falta). Conclusão: foi o primeiro pedido, frio, a passar dos 12 s que
  o site espera; **está tudo a funcionar**. Acertos que não tocam no site: o deploy passa a tentar as médias três vezes (e assim
  deixa a tabela guardada logo a seguir ao envio) e o passo «Verificar que o site responde» ganhou `set +e` (o GitHub corre os passos
  com `bash -e`; uma falha de rede parava-o à primeira, com o envio já feito). **Para a versão seguinte (técnico, não se vê):**
  `tempo_clima()` deve guardar as médias até janeiro (são de anos completos) e, se o arquivo não responder numa renovação, não voltar
  a tentar em cada visita. **(5) Registo.** Ficha da V2 em `docs/versoes/REGISTO.md` com a data, o deploy, o commit, a etiqueta e a
  verificação; `versoes.json` com o commit completo (`37c9ca050a7217ff424b3d03e30a19c141b70c27`) e a etiqueta; a V1 esteve no ar de
  8/11 a 16/11. **A partir daqui qualquer mudança em `site/` é a versão 3:** subir o número em `site/versao.json` e abrir a ficha
  `### V3 · …` (o deploy recusa a V2 com outro conteúdo). **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real ·
  8–13 ensaios · **14 real**. **Lições de ferramenta:** tocar num separador da galeria com uma rolagem suave ainda em curso dá
  capturas no sítio errado (é do guião de teste, não do site: medir com a página parada); `git pull --rebase` recusa com alterações
  preparadas (primeiro o commit); o registo de um ensaio a seco tem cerca de 700 linhas e as últimas 440 trazem a lista toda do rsync;
  `esperar_wf.py <ficheiro.yml> <n.º mínimo>` no scratchpad espera por qualquer workflow manual. **Por dizer pelo Diogo:** o que achou
  de cada parte da V2 ao vivo (coluna do REGISTO) · se a 34 fica em «A Quinta» · a ligação de «Partilhar» da ficha do Google Maps ·
  as ligações da ecopista e da N2 por olho · os originais das quatro frases traduzidas pelo Airbnb · os textos novos. **Em aberto, de
  antes:** cópia do FACTOS (secção 11) para a app · «sim» à passagem do GPT (v1.3) · as 21 do Zenfolio em falta · alta resolução do
  Rodrigo · versão de 2 400 px · `creditos.md` · portas #189–#192 e `SITE_CHAVE` · EN · repositório público · S31–S33.
  **Próxima sugestão: S37.**

- **16/11/2026 (01h10–11h, hora de Lisboa) · O DIOGO VIU A V2 NO IPHONE: «MUITO MAU» · TRABALHO COM O LOVABLE · VERSÃO 3 EM `main`,
  POR PUBLICAR (espera o «Lança»).** Mensagem dele, com doze capturas do iPhone (01h03–01h09): «Acho que está muito mau. Não tem
  fotos, os menus prendem e não tem a dinâmica da versão anterior. A secção de Montemor aparece quase sem separador nem introdução e
  o da N2 coloca como se fosse um apêndice. Trabalha com o Lovable para que o conteúdo passe a estar harmonioso.»
  **(1) O que as capturas mostram** (guardadas só na conversa): as filas de fotografias dos três momentos, da régua e de Montemor com
  as caixas meio vazias ou vazias; Montemor colado ao fecho da casa; os campos «Chegada» e «Partida» do painel a sair do ecrã; o botão
  em forma de rato a tapar texto. O ecrã dele tem 393 × 852 pontos, sem barras do Safari à vista (o conteúdo passa por baixo da barra
  de estado, com desfoque; os elementos fixos começam abaixo dela).
  **(2) Porquê, e porque os testes não viram.** *Fotografias:* a largura de cada caixa vinha de `aspect-ratio` dentro de uma grelha
  dentro de um flex; o Safari do iPhone deu à caixa a largura natural do ficheiro (1 000 px) e à fotografia só a altura × proporção.
  *Menus presos:* cinco filas empurradas por JavaScript a cada instante (`requestAnimationFrame` a escrever `scrollLeft`), o bloqueio
  da rolagem no `<body>` (`overflow: hidden`) e, ao escolher um destino, o desbloqueio e a rolagem suave no mesmo instante.
  *Campos das datas:* grelha `1fr 1fr` sem `minmax(0, …)`; os campos de data do iOS não encolhem. A bateria corria só no Chromium.
  Desde o commit `87b2b11` o «Capturas» instala também o **WebKit** e corre `demo/ferramentas/site/geometria.cjs` nos dois motores
  (corrida n.º 51 verde): **o WebKit dos testes não reproduz as falhas do iPhone**; a sessão só tem Chromium. Por isso a V3 foi
  construída sem as técnicas que falharam, e a prova final é o telemóvel do Diogo.
  **(3) Lovable.** Pedido enviado ao agente do projeto «Monte Casa Branca» às 08h27 (uma só mensagem; guardada em
  `lovable/composicao-2026-11-16/pedido-ao-lovable.md`): o conteúdo novo, as queixas, as regras técnicas e os «não fazer» (não
  publicar, não ligar serviços, **não comprar créditos**, sem ligações para as plataformas). O agente acabou às 08h33 (versão
  `088eae5`): cartaz em três linhas com setas, um capítulo por palavra com as fotografias uma de cada vez (contagem e setas),
  Montemor-o-Novo e Nacional 2 como capítulos de peso igual, «Onde estamos» em faixa cor de oliva, galeria, perguntas, avaliações e
  contactos no mesmo desenho. Ele próprio deixou por confirmar o arrastar das fotografias com o dedo num iPhone. A composição
  (`index.tsx`, `styles.css`) e as capturas (montada na sessão com `bun run build`, fotografias a virem do ensaio local) estão em
  `lovable/composicao-2026-11-16/` e `lovable/capturas/2026-11-16/`. Para o Diogo ver no telemóvel, com dados de exemplo:
  `https://id-preview--96fa8399-2585-4338-bf69-b63411871178.lovable.app` (a sessão não a abre). A capa do Lovable tem o título em
  baixo; **no site a capa continua a ser a opção 1 que o Diogo escolheu a 15/11**.
  **(4) A versão 3 (`site/`), passada à mão a partir dessa composição.** Partes: `inicio.php` (capa 1; «Sem receção, sem pressa» ao
  lado do botão; o botão de descer só na capa) · `casa.php` (o cartaz) · `momentos.php` (três capítulos: sobretítulo «A casa», a
  palavra, a frase a cor, o texto e a sequência; o do meio com fundo pálido) · `regua.php` (o fecho: frase grande e a fila de 18
  fotografias) · `montemor.php` · **`nacional2.php`** e **`onde.php`** (novas) · `galeria.php` · `antes.php` · `avaliacoes.php` ·
  `contactos.php` · `dock.php` (barra, menu, painel, fotografia em grande). `conteudo.php`: `momentos` com `palavra`/`frase`;
  `montemor` (com `ecopista → titulo`), **`n2`** (com `foto`) e **`onde`** como chaves próprias; `galeria → eyebrow`; a casa ao
  entardecer saiu da fila do fecho e é a fotografia da N2. `inc/util.php`: `sequencia()`, `fila()`, `foto_caixa()` (o `rolo()` saiu).
  **Regras de construção (cimo de `site.css` e de `site.js`; a bateria falha se voltarem):** caixas de fotografia com largura e
  altura escritas e a imagem em posição absoluta lá dentro; sem `aspect-ratio`, unidades de contentor, `position: sticky`,
  `backdrop-filter`, `color-mix` nem `scroll-behavior`; as faixas rolam com a rolagem do browser (`scroll-snap`), sem
  `requestAnimationFrame`; o menu, o painel e a fotografia em grande **não bloqueiam a rolagem da página** (cobrem-na;
  `overscroll-behavior`, véu com `touch-action: none`, `touchmove`/`wheel` travados só neles); escolher um destino no menu fecha-o e a
  página vai lá **de imediato**, com a chegada conferida (`irPara()`); as outras ligações deslizam e também são conferidas; os campos
  das datas com `minmax(0, 1fr)`, `min-width: 0` e `appearance: none`; os blocos de texto revelam-se ao rolar só com o JavaScript a
  correr (classe `js`) e as **fotografias nunca ficam à espera de nada** (`data-entra` dá-lhes só uma entrada suave); cada bloco do
  `site.js` arranca dentro de `seguro()`. As sequências avançam sozinhas um passo de 5 em 5 s, em círculo, com a página parada há
  1,6 s e sem dedos no ecrã, e param de vez quando a pessoa leva a faixa, abre uma fotografia ou usa as setas. No computador a
  fotografia da capa fica presa e a página passa-lhe por cima (só CSS); no telemóvel fica parada.
  **Decisões do Claude ao passar (ditas ao Diogo):** a capa não muda; a galeria fica em duas colunas no telemóvel (com 49 fotografias,
  uma coluna dava 17 000 px); os separadores dos álbuns em duas linhas, todos à vista; «· tradução» mantém-se na origem das frases; a
  conta escreve «3 noites · 330 € por noite» (com o ponto do site, não um travessão); a ordem do painel é calendário → contas → tempo
  → pedido; o botão em forma de rato saiu.
  **(5) Testes.** `testar-site.sh`: regras de construção · `conferir-fotos.php` (sem repetidas entre os sítios de destaque; todas com
  `-m`) · `captura-site.cjs` reescrito (capítulos pela ordem; caixas do tamanho da fotografia; avanço sozinho; setas em círculo;
  **gestos de dedo a sério pelo protocolo do Chromium**: rolar a página por cima da faixa, levar a faixa, o véu do painel; campos
  dentro da largura; menu com chegada imediata) · `geometria.cjs` em cada motor. `versao/fotografar.cjs`: a parte 5 vai de Montemor ao
  fim de «Onde estamos». Bateria local verde; doze larguras (320 a 1920) sem rolagem lateral; sem JavaScript tudo à vista.
  **(6) Registo e mostra.** `docs/versoes/REGISTO.md`: ficha da V3 e, na da V2, o que o Diogo achou; `docs/versoes/v3/` (30
  capturas); `docs/integracao-app/revisao-2026-11-16/` (quatro folhas); `site/versao.json` = 3. O PDF «V2 ao lado da V3» (23 páginas)
  foi enviado na conversa (não fica no repositório).
  **(7) No GitHub.** Commits `75affc3` (a versão 3) e `f58b428` (o relógio das sequências); «Capturas» n.º 52 e n.º 53 verdes, com a geometria no Chromium e no WebKit. **Ensaio a seco do deploy n.º 15** (run 43845102630, `f58b428`) lido de ponta a ponta: a versão 3 é reconhecida como nova; mudam de conteúdo 16 ficheiros (`conteudo.php`, `index.php`, `versao.json`, `site.css`, `site.js`, `inc/util.php` e dez partes), entram 2 (`partes/nacional2.php` e `partes/onde.php`), não sai nenhum; as 190 fotografias ficam como estão; 42,6 MB; nada enviado.
  **O envio a sério espera o «Lança».** A seguir a ele: escrever na ficha da V3 a data, o n.º do deploy e o commit; em
  `versoes.json`, o commit completo, a etiqueta `novo-v3` e o estado (e a V2 passa a «esteve no ar de 16/11 a …»); acertar a data de
  `site/versao.json` antes, se o dia já for outro; correr «Verificar o site (só lê)».
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15 ensaio.
  **Lições:** um teste que passa num motor não diz nada sobre outro (e o WebKit do Playwright não é o Safari do iPhone): o que
  conta é construir sem depender de contas que cada motor faz à sua maneira; as fotografias nunca dependem de JavaScript; comandos
  com heredocs cheios de aspas são recusados pela verificação de segurança da sessão (editar com a ferramenta de edição); o rato
  parado em cima das frases de «Quem já ficou» faz o teste julgar que elas não rodam (afastá-lo antes de medir).
  **Por dizer pelo Diogo:** «Lança» · o que achou da V3 no iPhone, parte a parte (coluna do REGISTO): sobretudo se as fotografias
  se deixam levar com o dedo, se os menus já não prendem e se os campos das datas cabem · se a pré-visualização do Lovable lhe
  agrada · o resto de antes (a 34 em «A Quinta», a ligação de partilha do Google Maps, as ligações da ecopista e da N2, os originais
  das quatro frases traduzidas, os textos). **Em aberto, de antes:** melhoria de `tempo_clima()` · cópia do FACTOS (secção 11) para a
  app · «sim» à passagem do GPT (v1.3) · as 21 do Zenfolio em falta · alta resolução do Rodrigo · versão de 2 400 px ·
  `creditos.md` · portas #189–#192 e `SITE_CHAVE` · EN · repositório público · S31–S33. **Próxima sugestão: S37.**

- **16/11/2026 (noite) → 17/11 (01h, hora de Lisboa) · «ESPERO QUE ESTEJAS A CONSIDERAR E TENHAS PASSADO AO LOVABLE AS NOTAS QUE
  ESTIVEMOS A FAZER ONTEM» · CONFERÊNCIA NOTA A NOTA · QUATRO COISAS REPOSTAS NA VERSÃO 3 · O LOVABLE RECEBEU AS NOTAS EM FALTA ·
  tudo em `main`, nada no servidor (a V3 continua à espera do «Lança»).**
  **(1) A conferência.** As 17 notas e as respostas da noite de 15/11 foram relidas pelas palavras do Diogo (no registo da conversa)
  e pelas capturas que ele enviou, e comparadas com o pedido de 16/11 ao Lovable, com a composição que ele devolveu e com a V3 do
  site. Quadro completo em `docs/integracao-app/2026-11-15_notas_do_diogo_e_o_que_mudou.md`, **secção 6**. Resultado: os textos, a
  ordem, os menus e as regras (sem plataformas, sem «antes e depois», 18h, casas de banho só na galeria, pedido leve) foram ao
  Lovable e estão na página. **O que falhou foi meu:** o pedido de 16/11 levou o conteúdo, mas não as decisões dele com as palavras
  dele. Dizia «CAPA (mantém a tua)», por isso a pré-visualização do Lovable ficou com outra capa (título em baixo, mais escura); não
  levou «não precisa de dizer que tem fotos» nem «a rolar random»; não descreveu o desenho da referência de «Antes de chegar»; e a
  frase «é a tua "Fotografias", com este nome» deixou «Fotografias» voltar como sobretítulo. A composição do Lovable trouxe então
  contagens («01 / 04» nas fotografias, «02 / 10» nas frases), setas em todos os ecrãs, a fila do fecho parada e por ordem fixa e
  «Antes de chegar» numa coluna, e eu passei-as para o site sem as confrontar com as notas.
  **(2) Reposto na V3 (commits `303baa4` e `43d3673`).** *Fotografias dos capítulos e de Montemor (nota 8):* sem contagem; num ecrã
  de toque sem setas (vê-se a seguinte a espreitar, o dedo leva-as); com rato, duas setas pequenas pousadas sobre as fotografias, em
  cima à direita (a posição é a do Lovable de 17/11), e o rato em cima suspende o avanço. *Fila do fecho (nota 8):* ordem diferente
  em cada visita (`fila(…, ['acaso' => true, 'rola' => true])` em `inc/util.php`: baralhada no servidor, a lista da fotografia em
  grande segue a mesma ordem) e avança sozinha, um passo de 3,6 em 3,6 s, para um lado e depois para o outro, até lhe pegarem.
  *«Antes de chegar» (nota 10):* a partir de 900 px, título à esquerda em três linhas e perguntas à direita, com «+» que passa a «−»
  (some o traço vertical do ícone); abaixo disso, uma coluna. *Galeria:* só «Passear pelo Monte», sem sobretítulo. *Quem já ficou:*
  sem contagem. No `site.js` o bloco passou a «Sequências e filas» (`faixaViva()`; `comRato` = «hover: hover e pointer: fine», e só
  com isso se ouve o rato: num ecrã de toque um toque «entra» e nunca mais «sai»).
  **(3) O que ficou do desenho do Lovable e não contraria nenhuma nota** (para o Diogo ver por olho): o cartaz em três linhas com
  setas (na V2 eram degraus); em cada capítulo, palavra, frase e texto antes das fotografias; as fotografias uma de cada vez, aos
  passos (na V2 deslizavam sem parar, e foi isso que no iPhone prendeu a página); Montemor, N2 e «Onde estamos» em três capítulos; o
  fundo liso de «Quem já ficou»; os contactos compactos.
  **(4) Lovable.** A 16/11 às 23h40 recusou o seguimento («out of credits»: o plano gratuito tinha gasto os créditos do dia); depois
  da meia-noite aceitou-o (17/11, 00h20) e cumpriu-o às 00h28: versão `df8161a` do projeto (a de 16/11 era a `088eae5`), **não
  publicado, sem créditos comprados**. A capa de lá passou a ser a capa 1 (conferida pela imagem que o Lovable guarda do projeto;
  conferido outra vez à 00h55: `is_published: false`, versão `df8161a`). Pedido, resposta e o que mudou no código dele:
  `lovable/composicao-2026-11-17/` (`pedido-ao-lovable.md`, `LEIA-ME.md`, `styles.css`; o `index.tsx` não foi guardado, só as
  mudanças descritas). Duas diferenças de propósito entre o site e o Lovable: no site «Antes de chegar» só tem duas colunas a partir
  de 900 px (lá, 768), e o rato em cima da fila do fecho suspende o avanço em vez de o parar de vez.
  **(5) Testes.** A bateria falha se voltar uma contagem (`testar-site.sh`, bloco «notas do Diogo que não podem voltar atrás», e o
  cenário), se as setas aparecerem num ecrã de toque ou faltarem com rato, se a fila do fecho vier pela mesma ordem em duas visitas,
  não bater com a lista da fotografia em grande ou não avançar, se «Antes de chegar» deixar as duas colunas no computador, se o «+»
  não passar a «−», ou se a galeria ganhar sobretítulo. Catorze larguras (320 a 1920) sem rolagem lateral; sem JavaScript tudo à
  vista. «Capturas» n.º 55 (`303baa4`) e n.º 56 (`43d3673`) verdes, com a geometria no Chromium e no WebKit. **Ensaios a seco do
  deploy n.º 16** (run 43987822805, `303baa4`, lido de ponta a ponta) **e n.º 17** (run 43990633151, `43d3673`): face à V2 mudam de
  conteúdo 16 ficheiros, entram 2 (`partes/nacional2.php`, `partes/onde.php`), não sai nenhum e as 190 fotografias ficam como estão;
  42,6 MB; nada enviado.
  **(6) Uma manha das ferramentas, que quase me fez mostrar capturas erradas.** No Chromium, uma fotografia da página inteira
  (`fullPage`) faz o telemóvel simulado passar a responder como um computador com rato («hover: hover», «pointer: fine») até ao fim
  da página; a própria fotografia já sai assim. As setas, que só existem com rato, apareciam nas capturas «de telemóvel». Corrigido:
  no `captura-site.cjs` a página inteira fotografa-se no fim, numa página à parte; no `versao/fotografar.cjs`, no telemóvel,
  tiram-se da folha de estilos as regras que só valem com rato antes de fotografar, e as sequências deixam de avançar sozinhas para
  cada parte sair com a primeira fotografia. `Emulation.setTouchEmulationEnabled` repõe o telemóvel entre capturas, mas a captura
  inteira volta a mudá-lo.
  **(7) A máquina da sessão foi reposta a meio (16/11, 23h40).** Perderam-se a pasta de trabalho (os guiões `esperar_capturas.py`,
  `esperar_wf.py`, as folhas, o ensaio local em `/tmp/site-r5`) e as capturas que o Diogo tinha enviado; o repositório veio de novo
  do GitHub, igual. Os dois guiões de espera foram refeitos na pasta de trabalho (leem a API pública do GitHub). Para ver o site na
  sessão basta `bash demo/ferramentas/site/testar-site.sh` (monta os seus servidores) ou copiar `site/` para uma pasta com o
  `config.ensaio.php` e servir com `php -S`.
  **(8) Registo e mostra.** Ficha da V3 atualizada (`docs/versoes/REGISTO.md`: linhas 3, 4, 6, 7 e 8 e o parágrafo da conferência);
  `docs/versoes/v3/` refeita; duas folhas «antes e agora» para o Diogo em `docs/integracao-app/revisao-2026-11-17/`
  (`1-telemovel-antes-e-agora.jpg`, `2-computador-antes-e-agora.jpg`), enviadas na conversa. **A data da versão 3 passou a 17/11**
  (o dia em que ficou fechada como está): `site/versao.json`, o título da ficha e `versoes.json`; as duas capturas do rodapé
  (`docs/versoes/v3/09-contactos-*.jpg`) foram refeitas, porque mostram «Ensaio · versão 3 · data». Se o «Lança» for noutro dia, a
  data acerta-se para esse dia nos mesmos três sítios (e refazem-se essas duas capturas) antes do envio.
  **Regras que ficam (minhas, desta falha):** um pedido ao Lovable (ou a outro assistente de desenho) leva as decisões do Diogo com
  as palavras dele, nota a nota, e não só o conteúdo que delas resultou; nunca «mantém a tua» sobre uma parte que ele já decidiu. O
  que volta do Lovable confronta-se com as notas antes de passar para o site, e as diferenças dizem-se ao Diogo na mesma resposta. A
  pré-visualização do Lovable não é a referência: a referência é o site em `novo.`.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–17 ensaios.
  **Por dizer pelo Diogo:** «Lança» da V3 · o que achou da V3 no iPhone, parte a parte: se as fotografias se deixam levar com o
  dedo, se os menus já não prendem, se os campos das datas cabem · se as duas setas no computador ficam ou saem · se a ideia do menu
  se mantém (nota 6a) · o resto de antes (a 34 em «A Quinta», a ligação de partilha do Google Maps, as ligações da ecopista e da N2,
  os originais das quatro frases traduzidas, os textos). **Em aberto, de antes:** melhoria de `tempo_clima()` · cópia do FACTOS
  (secção 11) para a app · «sim» à passagem do GPT (v1.3) · as 21 do Zenfolio em falta · alta resolução do Rodrigo · versão de 2 400
  px · `creditos.md` · portas #189–#192 e `SITE_CHAVE` · EN · repositório público · S31–S33. **Próxima sugestão: S37.**
  **17/11 (01h–01h20) · fecho.** Commit `5aa49b7` (esta memória, a data da versão 3 e as duas capturas do rodapé); bateria local
  verde antes do push; «Capturas» n.º 57 verde (Chromium e WebKit); **ensaio a seco do deploy n.º 18** (run 43993461581): versão 3,
  etiqueta `novo-v3`, a lista de sempre (`inc/util.php` e dez partes mudam, `partes/nacional2.php` e `partes/onde.php` entram),
  42 640 929 bytes, nada enviado; os passos de escrever a configuração, verificar o site e etiquetar ficaram saltados, como em
  qualquer ensaio. **O envio a sério (será o n.º 19) espera o «Lança».** Enviados ao Diogo na conversa: as duas folhas «antes e
  agora» e o PDF «Versão 2 ao lado da versão 3» refeito (23 páginas; fica só na pasta de trabalho, como os anteriores).
  `comparar.py`: o título e as legendas de cada folha passam a partir-se em linhas que caibam na coluna (no telemóvel a legenda da
  V2 escrevia-se por cima da da V3). O commit que junta este parágrafo só mexe no `CLAUDE.md`, na ficha da V3 e no `comparar.py`:
  `site/` fica igual ao do ensaio n.º 18.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios.
  **No dia do «Lança»:** conferir a data (hoje 17/11; noutro dia, acertá-la nos três sítios e refazer as duas capturas do rodapé) ·
  «Capturas» verde do commit que estiver em `main` · envio a sério para `novo.` · ler o registo · correr «Verificar o site (só lê)» ·
  escrever na ficha da V3 e em `versoes.json` a data, o n.º do deploy, o commit completo e a etiqueta `novo-v3` (a V2 passa a
  «esteve no ar de 16/11 a …») · pedir ao Diogo o iPhone, parte a parte.

- **17/11/2026 (22h06, hora de Lisboa) · «Labca» = «Lança» · A VERSÃO 3 ESTÁ NO AR EM `novo.montecasabranca.pt` (deploy n.º 19,
  commit `9840ad5`, etiqueta `novo-v3`).** Antes disso o Diogo repetiu a pergunta das notas («Espero que estejas a considerar e
  tenhas passado ao lovable as notas que estivemos a fazer ontem»); respondido em poucas linhas (sim; no primeiro pedido faltaram
  quatro; corrigido no Lovable e no site), sem trabalho novo. Depois escreveu «Labca»: lido como «Lança» (o «b» ao lado do «n»; era
  a resposta ao meu «falta só o seu Lança») e dito assim ao Diogo antes de enviar.
  **(1) Antes do envio:** a data da versão (17/11) era a do dia; `main` = `9840ad5`, com `site/` igual ao do ensaio a seco n.º 18;
  «Capturas» n.º 58 verde para esse commit.
  **(2) O envio a sério n.º 19** (run 44186670145, 22h06–22h07): pré-voos, «Capturas» e sintaxe verdes; rsync em 4 s; `config.php`
  ficou como estava; **HTTP 200 à primeira**; previsão do tempo e conta a responder (`fonte: site`); `noindex` e `robots.txt` de
  bloqueio confirmados; a página mostra «Ensaio · versão 3»; **etiqueta `novo-v3` criada pelo próprio deploy**. Um aviso amarelo,
  que era **falso**: «o tempo de uma estadia distante não devolveu as médias». As médias vieram nas três tentativas (cada dia com
  `"tipo":"media"`); a verificação é que cortava a resposta aos 220 caracteres antes de procurar o `"modo":"media"`, que vem depois
  da lista dos dias. Corrigido no `deploy-site.yml` (guarda a resposta inteira e mostra só o começo); não toca no site.
  **(3) «Verificar o site (só lê)», corrida n.º 2** (run 44186994840): página HTTP 200 em 0,8 s (122 880 bytes); no ar «Ensaio ·
  versão 3 · 17/11/2026»; `noindex`, `robots.txt` de bloqueio e sem ligações para as plataformas; **as 190 fotografias respondem
  todas**; previsão, conta, calendário e médias em 0,26–0,30 s cada, «médias do tempo OK»; o arquivo do Open-Meteo, pedido do
  GitHub, em 1,1 s e 0,7 s (1 826 dias, sem valores em falta).
  **(4) Registo.** Ficha da V3 em `docs/versoes/REGISTO.md` («Publicada», verificação, «o que o Diogo achou» por dizer);
  `versoes.json` com o commit completo (`9840ad5551db8115e250cae111ef5ef069178a1c`) e a etiqueta; **a V2 esteve no ar de 16/11 a
  17/11**. **A partir daqui qualquer mudança em `site/` é a versão 4:** subir o número em `site/versao.json` e abrir a ficha
  `### V4 · …` (o deploy recusa a V3 com outro conteúdo).
  **Ferramenta:** nesta parte a sessão recusou correr o guião de espera da pasta de trabalho (`esperar_wf.py`) logo a seguir ao
  envio; o estado das corridas lê-se com a ferramenta do GitHub (`list_workflow_runs`, `list_workflow_jobs`), que serve igualmente.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · **19 real**.
  **Por dizer pelo Diogo:** o que achou da V3 no iPhone, parte a parte (coluna do REGISTO): se as fotografias aparecem inteiras e se
  deixam levar com o dedo, se os menus já não prendem, se os campos das datas cabem, Montemor e a N2 com peso próprio · as
  fotografias aos passos ou a rolar sem parar · se as duas setas no computador ficam ou saem · se a ideia do menu se mantém (nota
  6a) · o resto de antes (a 34 em «A Quinta», a ligação de partilha do Google Maps, as ligações da ecopista e da N2, os originais
  das quatro frases traduzidas, os textos). **Em aberto, de antes:** melhoria de `tempo_clima()` · cópia do FACTOS (secção 11) para
  a app · «sim» à passagem do GPT (v1.3) · as 21 do Zenfolio em falta · alta resolução do Rodrigo · versão de 2 400 px ·
  `creditos.md` · portas #189–#192 e `SITE_CHAVE` · EN · repositório público · S31–S33. **Próxima sugestão: S37.**

- **17/11/2026 (22h15) → 18/11 (00h, hora de Lisboa) · O DIOGO VIU A V3 NO IPHONE: «ZERO MOVIMENTO» · VERSÃO 4 EM `main`, POR
  PUBLICAR (espera o «Lança»).** Mensagem dele: «Não quero ver mais e ainda não vou falar das alterações. O site voltou a não ter vida e
  tem zero movimento. As fotos estão estáticas, não têm movimento, e isso já tinha sido amplamente falado. A régua das fotos não anda.
  As fotos não estão a andar sozinhas no movimento lento como já tinha sido decidido. Refaz o que é necessário para que esse movimento
  seja fluente. E que o site tenha vida. Se não consegues fazer diz.» E, a meio do trabalho: «E nas fotos de cima elas aparecem em
  modo estático e sem aquele movimento suave que já tinha sido implementado na v2» + «Podes continuar».
  **(1) Porquê (erro meu, de desenho, não do iPhone).** Na V3 cada faixa de fotografias dava um passo de 5,2 em 5,2 s (a régua, de 3,6
  em 3,6 s), e só com a faixa 60 % à vista, a página parada há mais de 1,6 s, sem dedos no ecrã e nenhuma camada aberta; o primeiro
  passo vinha 3 s depois de ficar à vista. Quem desce a página nunca via nada mexer. Eu tinha trocado o «rolar devagar» da nota 8 por
  passos, por medo do que prendeu a V2, e disse-o ao Diogo só como pergunta («aos passos ou a rolar?»). Além disso tudo dependia de
  JavaScript e, com «reduzir movimento» ligado no aparelho, a página ficava completamente parada (entradas, frases e fotografias). Não
  sei se o iPhone dele tem essa opção ligada: a V4 mexe-se nos dois casos.
  **(2) A V4: o movimento é da folha de estilos.** `inc/util.php` → `rolo()` (a `sequencia()` e a `fila()` passam a chamá-la): a pista
  (`.rolo-pista`) leva as fotografias duas vezes (duas `.rolo-serie` iguais; a segunda com `aria-hidden` e `tabindex="-1"`) e
  desloca-se meia pista sem parar (`@keyframes rolar`: `translate3d(0)` → `translate3d(-50%)`, linear, infinita): a volta não tem
  costura. Corre no browser **sem JavaScript**, sem temporizadores e sem esperar que a página pare. A duração vai escrita em cada
  pista, calculada no servidor (`--dur` telemóvel, `--dur-l` computador, `--dur-c`/`--dur-lc` para «reduzir movimento»; sem `calc()`):
  12 s por fotografia nos capítulos no telemóvel (cerca de 29 px/s; a V1 andava a 25 e a V2 a 22) e 19 s no computador (41 px/s); na
  régua, 10,5 s por fotografia. **Numa faixa todas as caixas têm o mesmo tamanho** (ver o ponto 9). Cada caixa tem a sua camada
  (`translateZ(0)`), para o iPhone não deixar fotografias por desenhar numa pista comprida. A faixa vai de um lado ao outro do ecrã
  (até 3000 px). **Saíram as setas** (e continuam a não existir contagens). **Com JavaScript, o `site.js` troca a animação da folha
  de estilos por uma igual criada por ele** (`criarAnimacao()`: `element.animate`, à mesma velocidade e no mesmo sítio; classe
  `rolo-js` → `animation-name: none` na da folha de estilos); sem JavaScript fica a da folha de estilos (ver o ponto 9).
  **(3) O que a pessoa faz** (`site.js`, bloco «Rolos», com a animação criada pelo próprio `site.js`; nada mexe na rolagem): o dedo
  parado em cima segura a faixa (e esse toque demorado não abre a fotografia); o dedo para os lados leva-a,
  para a frente ou para trás (`touch-action: pan-y`: para cima e para baixo rola a página) e, largada, continua com o balanço até
  voltar à sua velocidade; um toque rápido abre a fotografia em grande, e com ela (ou o menu, ou o painel) aberta as faixas esperam.
  Com rato: pára enquanto o rato se mexe por cima (o rato quieto não a pára: assim não fica parada só por a página rolar por baixo do
  cursor), arrasta-se, a roda para o lado leva-a. Com a tecla Tab, a fotografia com o foco vem para a frente e a faixa espera. As
  faixas a mais de um ecrã de distância ficam sem animação e sem camadas («longe») e recomeçam na primeira fotografia ao chegar; as
  fotografias que faltam começam a carregar a dois ecrãs de distância. **Uma faixa nunca fica presa** (`largarSempre()`): o fim de
  qualquer toque, em qualquer sítio da janela, larga-a (o rato largado fora da faixa; um toque que o telemóvel acaba sem avisar; a
  janela que perde o foco; a página que fica escondida), e um toque novo esquece o anterior. Nos browsers sem `element.animate` fica a
  animação da folha de estilos e só o parar (classe `parado`). Ao rodar o telemóvel, a duração acerta-se sem salto.
  **(4) A capa: a paralaxe da V2 reposta («as fotos de cima … em modo estático»).** A V1 e a V2 tinham, no `site.js`, a fotografia da
  capa a descer um quarto do que a página sobe (`translateY(scrollY × 0,25)` a cada passo da rolagem; a V1 com a fotografia ampliada
  8 %, a V2 sem ampliação). A V3 tirou-a do telemóvel (ficou só a fotografia presa ao ecrã no computador) e o Diogo deu por isso. Na
  V4 voltou, igual à V2: `site.js` → `capa()`, com a mesma velocidade, sem `requestAnimationFrame`, aplicada à caixa `.hero-fundo`
  (a fotografia tem a animação «respirar», que passaria por cima de uma posição escrita no `<img>`), nunca no computador com rato
  (aí a fotografia é `position: fixed` e um `transform` na caixa estragava-a) e nunca com «reduzir movimento»; no «elástico» do topo
  do iPhone não sobe. Experimentei antes uma versão só em CSS (`animation-timeline: scroll()`) e retirei-a: só existe no Safari 26 e
  não sei a versão do iPhone dele; a da V2 é a que ele viu a funcionar. `geometria.cjs` ponto 7 (Chromium e WebKit): ao rolar 200 px,
  a fotografia sobe 140–160 px no telemóvel e 0 no computador. **Leitura minha:** como a paralaxe da V2 não corria com «reduzir
  movimento» e o Diogo a viu, o iPhone dele não deve ter essa opção ligada.
  **Vida no resto da página.** A capa respira (a fotografia cresce 3,5 % em 18 s e volta; em repouso, o enquadramento da capa 1 é o
  mesmo) e, nos browsers com animações ligadas à rolagem (`animation-timeline: scroll()`; Safari 26, Chrome 115), o texto vai-se
  apagando enquanto ela sai. A fotografia grande da Nacional 2 passa devagar por trás da sua caixa enquanto a página rola (`view()`; o
  desvio é de poucos píxeis; a caixa leva `overflow: clip`, porque com `hidden` seria ela a zona de rolagem e nada mexia). As miniaturas dos álbuns entram em cadeia ao abrir
  um álbum. Os blocos de texto sobem 34 px ao aparecer. As frases rodam sempre.
  **(5) «Reduzir movimento» (decisão desta versão, dita ao Diogo):** o site não fica parado. As fotografias continuam a deslizar, 1,7
  vezes mais devagar (cerca de 17 px/s), e o resto entra só a aparecer, sem deslocações; a capa não respira. No
  ensaio, a linha da versão no rodapé diz quando o aparelho está nesse modo (`.so-reduz`). Para as parar de todo nesse modo:
  `animation-name: none` na regra da `.rolo-pista` do bloco «Menos movimento» do `site.css`.
  **(6) Testes.** `geometria.cjs` (corre no Chromium e, no GitHub, no WebKit): ponto 6 novo, o movimento: cada um dos cinco rolos,
  posto no ecrã, tem de andar pelo menos 20 px em 1,5 s; com o JavaScript desligado, duas imagens da faixa com 2 s de intervalo têm de
  sair diferentes; com «reduzir movimento» anda entre 8 e 40 px; um dedo fabricado (acontecimentos de ponteiro) parado segura a
  faixa, 200 px para a esquerda leva-a, e largada continua. `captura-site.cjs` (Chromium, dedos a sério pelo protocolo): velocidade
  (40–80 px em 2 s no telemóvel, 60–110 no computador), dedo para cima rola a página e a faixa continua, dedo parado, dedo para os
  dois lados, toque que abre, rato a mexer/quieto, arrastar, roda para o lado, tecla Tab, cinco rolos, sem setas nem contagens, as
  duas séries da régua pela mesma ordem. `testar-site.sh`: a bateria falha se o `@keyframes rolar` sair da folha de estilos, se o
  `site.js` voltar a mexer em `scrollLeft`, ou se voltarem setas ou contagens. `versao/fotografar.cjs`: para o registo, as faixas
  ficam paradas na primeira fotografia. Bateria local verde quatro vezes seguidas (depois de cada acerto: a faixa que podia ficar
  presa; a capa).
  **(7) O que não consigo ver daqui:** um iPhone a sério. A V2 e a V3 passaram nos testes e falharam no telemóvel dele. Desta vez o
  movimento não depende de código meu a correr (é uma animação simples da folha de estilos, o mecanismo mais antigo e mais usado para
  isto) e o WebKit dos testes confirma-o; o que os testes não provam no iPhone é o levar a faixa com o dedo (no pior caso a faixa só
  salta para o sítio ao largar; andar sozinha e parar não dependem disso). A prova é o telemóvel do Diogo depois do «Lança».
  **(8) Registo e mostra.** Ficha da V4 em `docs/versoes/REGISTO.md` e, na da V3, o que o Diogo achou; `versoes.json` com a 4;
  `docs/versoes/v4/`; `site/versao.json` = 4; `site/LEIA-ME.md` (o movimento e onde se muda a velocidade). Enviado ao Diogo na
  conversa um vídeo de minuto e meio do telemóvel a percorrer a página, da capa à galeria (`versao-4-telemovel.mp4`, gravado em
  Chromium; fica só na pasta de trabalho).
  **No GitHub:** commit `be0646d` (a V4 com a memória até aqui); o «Capturas» n.º 60 desse commit **falhou** (ponto 9, b). O commit
  com as correções do ponto 9, o «Capturas» dele e o ensaio a seco (será o n.º 20) ficam escritos no fim do ponto 9.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real.
  **Ferramenta:** `site/config.php` local (ignorado pelo git; apaga-se no fim) + `php -S 127.0.0.1:8796 -t site` para ver o site na
  sessão; `ver/rolos.cjs`, `ver/gestos.cjs`, `ver/vida.cjs`, `ver/passeio.cjs` na pasta de trabalho; **vídeo:** o Playwright grava
  (`recordVideo`) e, para sair nítido no tamanho de um telemóvel (780 × 1688), o Chromium arranca com
  `--force-device-scale-factor=2` (sem isso a página ocupa um quarto do quadro); `ffmpeg` passa-o a MP4; `locator.click()` não serve
  numa faixa que anda (espera que o elemento pare): clicar por coordenadas ou com `el.click()`; comandos com `rm` de caminhos
  relativos ou com heredocs cheios de aspas são recusados pela verificação de segurança (pastas novas com outro nome; editar com a
  ferramenta de edição).
  **Se o «Lança» vier noutro dia:** acertar a data da versão 4 em `site/versao.json`, no título da ficha `### V4 · …` e em
  `versoes.json`, e refazer as duas capturas do rodapé (`docs/versoes/v4/09-contactos-*.jpg`).
  **Por dizer pelo Diogo:** «Lança» da V4 · depois, no iPhone: se as fotografias andam sozinhas e fluidas, se a régua anda, se o site
  tem vida, se o dedo as leva · se o iPhone dele tem «Reduzir movimento» ligado (o rodapé do ensaio di-lo) · o resto fica para quando
  ele quiser falar das alterações (disse que ainda não). **Em aberto, de antes:** a ideia do menu (nota 6a) · a 34 em «A Quinta» · a
  ligação de partilha do Google Maps · as ligações da ecopista e da N2 · os originais das quatro frases traduzidas · os textos ·
  melhoria de `tempo_clima()` · cópia do FACTOS (secção 11) para a app · «sim» à passagem do GPT (v1.3) · as 21 do Zenfolio em falta
  · alta resolução do Rodrigo · versão de 2 400 px · `creditos.md` · portas #189–#192 e `SITE_CHAVE` · EN · repositório público ·
  S31–S33 · o Lovable continua com a composição aos passos (não foi pedido mexer-lhe). **Próxima sugestão: S37.**
  **18/11 (00h, hora de Lisboa) · depois do vídeo: «Não estou a perceber porque é que esta questão não foi acautelada e estou há 3
  dias para conseguir ver o site a funcionar. Há uma foto que tem dimensão diferente. Tens de enquadrar essa foto no mosaico que
  estamos a passar.»** **(9) Duas correções na mesma versão 4, antes de qualquer envio.** (a) **A régua do fecho** tinha as
  fotografias ao alto mais altas e estreitas do que as outras (herança da composição do Lovable, na V3, que eu mantive sem a
  confrontar com uma faixa em movimento). Eram duas: `exterior/por-do-sol.jpg` e `interior/lareira-acesa.jpg` (1200 × 1600). Agora
  todas as caixas de uma faixa têm o mesmo tamanho (290 × 220 no telemóvel, 380 × 280 no computador) e as ao alto são recortadas
  (`object-fit: cover`); a lareira com `'pos' => '50% 56%'` (`conteudo.php`), para se ver a moldura inteira; o pôr do sol fica ao
  centro (sol, árvores, o cão e o reflexo). A duração da régua conta todas por igual (18 × 10,5 s = 189 s). O `captura-site.cjs`
  falha se uma faixa tiver caixas de tamanhos diferentes. (b) **O «Capturas» n.º 60 (commit `be0646d`) falhou:** no Chromium dos
  testes do GitHub (Playwright 1.56.1, Chromium 141; aqui é o Playwright 1.63 com o Chromium 153) as faixas andavam, mas o dedo e o
  rato não as conseguiam parar nem levar (`pause()` e `currentTime` na animação da folha de estilos, apanhada com `getAnimations()`,
  sem efeito). Causa exata não apurada: não consigo correr esse Chromium aqui (o servidor dos browsers do Playwright está fechado à
  sessão). Correção: com JavaScript, o `site.js` cria a sua própria animação (`criarAnimacao()`, `element.animate`, Web Animations
  padrão, Safari 13.1+), igual à da folha de estilos e a começar no mesmo sítio, e é nessa que o dedo e o rato mexem; a da folha de
  estilos fica para quando o JavaScript não corre (classe `rolo-js`). Faixa longe: a animação é cancelada e recomeça na primeira
  fotografia. O `captura-site.cjs` passa a dizer, em cada falha, que animação movia a faixa e em que estado estava. **Lição:** a
  bateria local não chega para mudanças de movimento: só se mostra ao Diogo ou se pede o «Lança» depois de o «Capturas» (Chromium
  antigo e WebKit) estar verde.

- **18/11/2026 (00h35, hora de Lisboa) · «Lanca» = «Lança» (17/11, 23h55) · A VERSÃO 4 ESTÁ NO AR EM `novo.montecasabranca.pt` (deploy
  n.º 21, commit `0be7000`, etiqueta `novo-v4`).** (1) **Antes do envio:** a data passou a 18/11 (commit `504c1d1`: o envio seria depois
  da meia-noite) e as capturas do registo foram refeitas (`fa5b42c`). (2) **Os testes do GitHub apanharam mais uma falha:** o «Capturas»
  n.º 62 (`504c1d1`) passou no Chromium antigo (o dedo e o rato já seguravam e levavam as faixas com a animação criada pelo `site.js`) e
  falhou no WebKit num só ponto: o dedo fabricado não arrastava a faixa (parar e retomar funcionavam). Causa provável, não confirmada
  (a sonda só chegou com a correção): no WebKit `getComputedTiming().duration` não vem como número, `medidasDe()` devolvia nada e o
  arrasto ficava desligado. Correção (`1fda384`): a duração é a que se deu ao criar a animação (`r.dur`); o tempo lê-se por
  `ms()`/`tempoDe()` (aceitam número ou objeto); `duracaoCss()` cai para a duração escrita pelo servidor na pista; `geometria.cjs` ganhou
  uma sonda (que animação move a faixa, em que estado está, e se mudar o tempo à mão a move). (3) **O GitHub cancelou três corridas antes
  de testarem** (n.º 61, 63 e 64): o espelho do Ubuntu da máquina do GitHub esteve tão lento que a instalação das dependências do WebKit
  passou dos 15 minutos do trabalho «site». `0be7000`: o trabalho «site» passa a ter 35 minutos e a instalação um limite de 7, depois do
  qual troca para o espelho principal do Ubuntu e repete (a n.º 65 instalou tudo em 40 s). (4) **«Capturas» n.º 65 verde** (Chromium e
  WebKit, todos os pontos, incluindo o arrasto no WebKit, a capa e as caixas da régua todas iguais) → **ensaio a seco n.º 20** (run
  44208845334) lido de ponta a ponta: mudam de conteúdo só `conteudo.php`, `versao.json`, `site.css`, `site.js`, `inc/util.php`,
  `partes/contactos.php` e `partes/regua.php`; nada entra nem sai; 42 656 657 bytes → **envio a sério n.º 21** (run 44209051012, 00h35):
  `config.php` ficou como estava; HTTP 200 à primeira; previsão, conta (`fonte: site`) e médias do tempo OK; `noindex`, `robots.txt` de
  bloqueio e «Ensaio · versão 4» confirmados; **etiqueta `novo-v4` criada pelo próprio deploy**. «Verificar o site (só lê)», corrida
  n.º 3 (run 44209159411), lançada a seguir. (5) **Registo:** ficha da V4 «Publicada» com a verificação; `versoes.json` com o commit
  completo (`0be7000f33bb0d64e2a3355d348dc7f40c0308f0`) e a etiqueta; **a V3 esteve no ar de 17/11 a 18/11**. **A partir daqui qualquer
  mudança em `site/` é a versão 5:** subir o número em `site/versao.json` e abrir a ficha `### V5 · …`. (6) **A meio, o Diogo perguntou:**
  «Há 1 hora que estás a tentar fazer a v4 o que se passa?». Respondido com o que tinha acontecido (a régua, as duas falhas apanhadas
  pelos testes, o GitHub lento) e porque não se enviou sem os testes verdes (a V2 e a V3 passaram nos testes locais e falharam no
  iPhone). **Lição desta noite:** o que demora não é o código, é provar que funciona no motor do Safari antes de enviar, e esses testes
  só correm no GitHub (8 a 10 minutos por volta): juntar as correções num só commit, correr a bateria local antes, e dar ao Diogo o
  ponto da situação logo que uma volta falha, sem esperar que ele pergunte.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · **21 real**.
  **Por dizer pelo Diogo:** o que achou da V4 no iPhone, parte a parte: se as fotografias andam sozinhas e fluidas, se a régua anda com
  as fotografias todas do mesmo tamanho, se a capa fica para trás ao rolar como na V2, se o dedo segura e leva as faixas · se o iPhone
  tem «Reduzir movimento» (o rodapé do ensaio di-lo) · o resto quando ele quiser falar das alterações (disse que ainda não). **Em
  aberto, de antes:** a ideia do menu (nota 6a) · a 34 em «A Quinta» · a ligação de partilha do Google Maps · as ligações da ecopista e
  da N2 · os originais das quatro frases traduzidas · os textos · melhoria de `tempo_clima()` · cópia do FACTOS (secção 11) para a app ·
  «sim» à passagem do GPT (v1.3) · as 21 do Zenfolio em falta · alta resolução do Rodrigo · versão de 2 400 px · `creditos.md` · portas
  #189–#192 e `SITE_CHAVE` · EN · repositório público · S31–S33 · o Lovable continua com a composição aos passos. **Próxima sugestão: S37.**

- **18/11/2026 (00h40–01h15, hora de Lisboa) · O DIOGO VIU A V4 NO IPHONE: «JÁ ESTÁ MELHOR» · SEIS NOTAS REGISTADAS, NADA ALTERADO.**
  Ordem dele: «Ainda não alteres nada. Regista só. Aparecerão entretanto outras ideias de ajuste.» Nada mudou em `site/` e nada foi
  para o servidor; **a V4 (`0be7000`, `novo-v4`) continua no ar.** As notas, com quatro capturas dele (riscos a vermelho), ficam em
  **`docs/integracao-app/2026-11-18_notas_do_diogo_v4.md`** (palavras dele, onde se mexe, propostas) e
  `docs/integracao-app/revisao-2026-11-18/`; a ficha da V4 em `docs/versoes/REGISTO.md` tem a coluna «O que o Diogo achou» preenchida.
  As ideias seguintes juntam-se ao mesmo documento; quando ele mandar avançar, tudo é a **V5** (subir `site/versao.json`, ficha
  `### V5 · …`, «Lança»). **As seis notas:** (1) «estão a faltar movimentos nas fotos; havia umas fotos que tinham vida na primeira
  versão; confirma se não é verdade e vê como incorporar» → **confirmado** no código da V1 (`17198b1`) e num passeio gravado no
  tamanho do telemóvel (vídeo de 2 min 45 s enviado na conversa; dois recortes em quadros na pasta da revisão): a V1 tinha
  **fotografias grandes, de lado a lado, com o título por cima** («Primeiro, lá fora» a 70 % da altura do ecrã; «O Alentejo mesmo à
  porta» a 55 %; `.banda`) e **fotografias que entravam uma a uma, a subir e a acender** (`.reveal` em cada uma, com o texto ao lado um
  instante depois); a régua a andar sozinha e a capa a ficar para trás, a V4 já tem. Proposta para a V5, a confirmar com ele: uma
  fotografia grande a abrir cada capítulo e Montemor, a passar devagar por trás ao rolar em qualquer iPhone (o efeito da N2 usa
  `view()`, só Safari 26), a entrar a subir, e a faixa por baixo · (2) «a pílula do movimento para baixo durante todo o site» → era o
  botão de descer da V1 e da V2, fixo no canto direito no telemóvel, em forma de rato com um ponto a mexer, que leva à secção seguinte e
  no fim volta ao topo; **fui eu que o tirei na V3** (tapava texto nas capturas da V2; o passeio da V1 mostra-o por cima do fim de uma
  linha); volta na V5 num sítio onde não tape, a mostrar antes · (3) «quando se carrega a meio para ver as fotos não há botão para
  retornar … voltar ao ponto onde estava» → botão «Voltar onde estava», com seta, depois de qualquer salto por ligação; a provar também
  o gesto de voltar do iPhone sem pôr `#` no endereço · (4) «nas avaliações retira que são de 2026» → a linha fica «Recebemos hóspedes
  desde 2022» (`conteudo.php` → `avaliacoes.rodape_notas`; a data fica em `inc/factos.php` → `notas.data`) · (5) mostrar que há mais
  avaliações e que se podem ver, «look and feel engraçado e que não seja igual à régua»; ele desenhou uma seta para cada lado → ideias a
  mostrar em imagem antes de fazer: setas ‹ ›, traços que se enchem como nas histórias do Instagram, cartões em baralho, «Ler mais
  avaliações» numa folha · (6) «na capa retirar a frase da receção» (`conteudo.php` → `inicio.nota`); nota de monitor: é a única frase
  que diz «sem check-in presencial», que pode ir para «A que horas podemos chegar?» se ele quiser. **Lição:** a pílula foi tirada por
  iniciativa minha na V3 e dita de passagem; coisas que o Diogo viu a funcionar não se tiram sem lhe perguntar antes, mesmo para
  corrigir um defeito (corrige-se o defeito, não se tira a peça). **Ferramenta:** a V1 monta-se com `git archive 17198b1 site` numa
  pasta do scratchpad, um `config.php` como o do `fotografar.sh` e `php -S` noutra porta (8797); o passeio grava-se com o Playwright
  (`recordVideo`, Chromium com `--force-device-scale-factor=2`). **Deploys do site:** sem mudança (21 real é o último). **Por dizer pelo
  Diogo:** se é isto que via de «vida» na V1 (pelo vídeo) · as próximas ideias · quando avançar para a V5. **Em aberto, de antes:** como
  na entrada anterior. **Próxima sugestão: S37.**
  **18/11 (01h30) · duas decisões do Diogo e a lista do GPT.** (a) **Pílula de descer:** «o ícone do rato pode ficar no meio, mais
  flutuante e sem ficar em frente ao texto. Sobe a posição» → na V5: ao centro, a flutuar, mais acima do que na V1/V2, a apagar-se
  quando passa texto por baixo, escondida com camadas abertas; vídeo antes do «Lança». (b) **«Sem receção, sem pressa» passa para a
  resposta «A que horas podemos chegar?»** («Sim, coloca…»); texto proposto no documento das notas, a confirmar. (c) **«Vê as notas que
  o GPT colocou no GitHub e enumera … se sim ou se não»:** desde 15/11 o GPT não pôs nada novo (GitHub sem commits, issues nem ramos
  dele; Dropbox `13. APP Gestão AL/site/` só com `zenfolio/`). As doze notas dele ainda por decidir (fecho de 24/10, propostas de 17/10 e
  a entrada «Simular preços» do commit `7056b2b`), com a recomendação do Claude, a lista do que ele já decidiu e os três factos por
  confirmar estão no mesmo documento (secção «Notas do GPT por decidir»); as respostas dele entram na coluna «Diogo». Nada em `site/`.
- **19/11/2026 (00h–00h30, hora de Lisboa) · SETE NOTAS NOVAS DO DIOGO PARA A V5, SÓ REGISTADAS («Mais sugestões de alteração»).**
  Continua a valer «Ainda não alteres nada. Regista só»; nada em `site/`, nada no servidor, a V4 continua no ar. Registadas, com cinco
  capturas dele, em `docs/integracao-app/2026-11-18_notas_do_diogo_v4.md` (secção «Notas de 19/11») e `revisao-2026-11-18/diogo-5…9`;
  ficha da V4 atualizada (partes 2, 3, 5, 6 e 11). **(1)** cartaz «Por fora · Sem pressa · Por dentro» em degraus, como na V2 (`37c9ca0`),
  sem setas, cada palavra a levar ao seu capítulo («menu em escada»; a captura é de um estudo do ChatGPT de 10 páginas que não está no
  GitHub nem no Dropbox) · **(2)** sem legendas pequenas nas fotografias (faixas e N2); descrição só no `alt`; responde «não» à nota 4 da
  lista do GPT · **(3)** a galeria, grande a meio da página, afasta quem lê no telemóvel: recomendação curta (uma fila e «Ver todas» a abrir
  por cima) e antes dos contactos, com o menu de cima na mesma ordem · **(4)** o cimo do painel das datas (título, fechar, mês, dias da
  semana) sempre à vista, sem `position: sticky` (parte de cima fixa, parte de baixo a rolar) · **(5)** «o 4 é exemplo ou por defeito?»:
  **por defeito**, escrito em `partes/dock.php` (`$i === 4`) desde o site de 7/11; não mexe no preço; proposta: começar vazio e o pedido
  pedi-lo · **(6)** a N2 «parece feita à pressa» (três peças soltas): um só bloco como na V2 (traço fino à esquerda, programa pequeno com os
  dias em itálico), com a fotografia grande e o título por cima e a mensagem em destaque (comparação das versões 1, 2 e 4 em
  `revisao-2026-11-18/versoes-1-2-4-parte5-telemovel.jpg`) · **(7)** a ecopista com uma régua pequena, a começar pela fotografia da bicicleta
  no túnel de árvores (`montemor/caminho-arvores-bicicleta.jpg`); duas com a mesma bicicleta (estação do Paião, montado) a confirmar se são
  da ecopista; o Diogo junta mais 2 ou 3; nas partes de apoio as fotografias ficam mais pequenas. **Próxima sugestão: S37.**
  **19/11 (00h25) · decisão sobre a N2 e a ecopista:** na comparação das versões, o Diogo rodeou na V2 a ecopista, o bloco da N2 e o começo
  de «Onde estamos»: «Tem mais lógica assim, mas enquadra e dimensiona como achares melhor» (`revisao-2026-11-18/diogo-10-n2-como-na-v2.jpg`).
  Plano para a V5 (no documento das notas): abertura de Montemor da V4 com fotografias mais pequenas · ecopista como na V2 com régua pequena ·
  a N2 num só bloco com traço fino, fotografia da casa ao entardecer em destaque dentro do bloco e o programa pequeno · «Onde estamos» como
  está · sem legendas pequenas. Cuidado: a 16/11 ele disse que na V2 a N2 parecia «um apêndice» e Montemor não tinha separador; daí a
  abertura clara e a fotografia em destaque. Nada em `site/`.
  **19/11 (00h35) · respostas do Diogo:** o «não» da nota 2 explicado (sem legendas nas fotografias, a ideia 4 do GPT, frases com graça em
  poucas fotografias, deixa de ter lugar; se ele a quiser, passa a «sim» como exceção) · **nota 3: «propõe na próxima versão»** (galeria curta
  e antes dos contactos entra na V5 como proposta) · **nota 7: «são da ecopista»**: `montemor/caminho-arvores-bicicleta.jpg`,
  `estacao-paiao.jpg` e `montado-bicicleta.jpg` passam da faixa de Montemor (fica com sete) para a régua da ecopista; na galeria continuam as
  catorze · o estudo do ChatGPT de 10 páginas foi feito a partir do Instagram do Diogo: essas fotografias ainda não estão disponíveis e,
  quando estiverem (Dropbox ou conversa), entram nas réguas (ecopista, ou a do fecho para as da casa) e não na galeria. Nada em `site/`.
- **19/11/2026 (00h40–01h05, hora de Lisboa) · «Retira as frases e lança» · A VERSÃO 5 ESTÁ NO AR EM `novo.montecasabranca.pt` (deploy
  n.º 23, commit `ea2fbd4`, etiqueta `novo-v5`).** Lido como as quatro frases que ele tinha pedido para tirar ou mudar: (1) as legendas
  escritas sobre as fotografias dos capítulos e de Montemor (`inc/util.php` → `rolo()` passa `false` a `foto_caixa`; a legenda fica como
  descrição: rótulo do botão e fotografia aberta em grande) e a de baixo da fotografia da N2 (`partes/nacional2.php` sem `figcaption`) ·
  (2) «Sem receção, sem pressa» saiu da capa (`conteudo.php` sem `inicio.nota`; `partes/inicio.php` só a mostra se existir) · (3) a ideia
  foi para «A que horas podemos chegar?»: «A entrada é a partir das 16h, sem receção e sem pressa: o Diogo envia antes as indicações para
  entrarem sozinhos. A saída é até às 11h; quando ninguém entra no mesmo dia, pode ficar para as 18h, para aproveitarem o dia até ao
  fim.» (também no `FAQPage`; e no `llms.txt`, «sem receção») · (4) «Quem já ficou» fica só com «Recebemos hóspedes desde 2022»
  (`partes/avaliacoes.php`; `rodape_notas` saiu; a data das notas fica em `inc/factos.php`). As datas de cada frase («Airbnb · julho de
  2026 · tradução») ficam: ele rodeou só «notas de novembro de 2026». O CSS das legendas (`.foto-legenda`, `.hero-nota`, `.foto-larga
  figcaption`) ficou, sem uso, para se repor depressa. **Envio:** bateria local verde → capturas `docs/versoes/v5/` → commit `ea2fbd4` →
  «Capturas» n.º 72 verde (Chromium e WebKit) → **ensaio a seco n.º 22** (run 44433433979): `<fcst` só em `conteudo.php`, `llms.txt`,
  `versao.json`, `inc/util.php`, `partes/avaliacoes.php`, `partes/inicio.php`, `partes/nacional2.php`; nada entra nem sai; 42 657 368
  bytes → **envio a sério n.º 23** (run 44433611952, 01h01): `config.php` como estava, HTTP 200 à primeira, previsão, conta e médias OK,
  `noindex`, `robots.txt` de bloqueio e «versão 5» OK, **etiqueta `novo-v5` criada pelo deploy** → «Verificar o site (só lê)» n.º 4
  verde (todas as fotografias, portas). **Registo:** ficha da V5 «Publicada»; a V4 esteve no ar de 18/11 a 19/11; `versoes.json` com o
  commit completo (`ea2fbd42cf7e9a7f745bfb9486f3d2a69108b059`). **Tudo o resto das notas da V4 passa para a V6** (fotografias grandes,
  pílula ao centro, voltar onde estava, mais avaliações, cartaz em degraus, galeria curta e no fim, cimo do painel fixo, o «4», a N2 num
  só bloco, a ecopista com régua; documento das notas atualizado). **A partir daqui qualquer mudança em `site/` é a versão 6.**
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · **23 real**. **Por dizer pelo Diogo:** o que achou da V5 (as frases) e quando avançar para a V6.
  **Próxima sugestão: S37.**

- **19/11/2026 (01h10–02h10, hora de Lisboa) · «Faltou esta parte» · VERSÃO 6 = A PÍLULA DE DESCER, em `main` (commit `75f243c`), POR
  PUBLICAR (espera o «Lança»).** O Diogo viu a V5 no iPhone e mandou a captura da capa com o botão redondo do canto rodeado: a pílula
  decidida a 18/11 («O ícone do rato pode ficar no meio, mais flutuante e sem ficar em frente ao texto. Sobe a posição») não tinha
  entrado, porque a V5 foi só de textos. **Falha minha:** com «Retira as frases e lança» devia ter perguntado se a pílula ia já.
  **Feito (só a pílula; o resto das notas da V4 continua para depois):** `partes/inicio.php` → `a#pilula.pilula` com `span.pilula-rato`
  (o rato com um ponto a descer, a forma da V1 e da V2); `site.css` → «A pílula de descer»: sem JavaScript fica na capa, ao centro, por
  baixo do botão (`position: absolute`); com JavaScript, classe `flutua` (`position: fixed`, `z-index` 38, `bottom: .75rem +
  safe-area`), classe `alto` quando a barra de baixo está visível (`translate3d(0, -5.6rem, 0)`: o rato fica uns 44 px acima da
  barra), classe `apagada` (opacidade 0, sem apanhar toques), classe `topo` no fim (rodada 180°); `.contactos` com mais espaço em baixo
  (`10.75rem` + safe-area, também a partir de 768 px) para no fim ela ficar sobre o verde; `@keyframes saltar` saiu (sem uso).
  `site.js` → bloco «A pílula de descer» (`seguro('pílula', pilula)`, depois da barra): vê o que tem por baixo com
  `document.elementsFromPoint` numa grelha de 3 colunas × 8 linhas à volta do rato (margem 8 px): texto = elemento dentro de `p, h1–h6,
  li, dt, dd, blockquote, figcaption, label, summary, a, button, .eyebrow…` com texto; fotografia (`.foto-botao, .foto-larga-caixa,
  .hero-fundo, picture, img`) não conta; e os blocos `.reveal` ainda a subir para o lugar contam já na posição final (`textoACaminho`,
  lê o `ty` do transform). Apaga-se logo; volta 220 ms depois (não pisca entre linhas). Vê de 90 em 90 ms enquanto a página rola, aos
  260 ms e aos 1100 ms depois de parar, depois de cada clique, no `transitionend` dos `.reveal`, ao subir/descer (620 ms) e com
  camadas (`aoMudarCamadas` e `barra()` chamam `pilulaAcertar`). Toque: secção seguinte (`#inicio, main > section, #contactos`) pela
  `irPara`; no fim, `irPara(#inicio)`. Com teclado (`:focus-visible`) não se apaga. **Testes:** `geometria.cjs` ponto 8 (Chromium e
  WebKit; letras medidas linha a linha com `Range.getClientRects`, sem respostas fechadas de `<details>`; o teste rola com um `wheel`
  antes, para acabar a viagem de um toque anterior, como uma pessoa) e no bloco sem JavaScript (pílula na capa, ao centro);
  `captura-site.cjs` (um dedo a sério na pílula, na capa, leva à casa). Bateria local verde; varredura de 90 em 90 px no telemóvel e no
  computador sem nenhuma paragem com a pílula por cima de letras (90 e 139 paragens com ela à vista). `site/versao.json` = 6; ficha
  `### V6` (por publicar) em `docs/versoes/REGISTO.md`; na V5, «O que o Diogo achou» da capa = «Faltou esta parte»; `versoes.json` com a
  6; capturas `docs/versoes/v6/`; `site/LEIA-ME.md` e as notas da V4 (secção 2) atualizados. Vídeo do telemóvel (43 s, gravado no
  computador de testes) enviado na conversa (`versao-6-pilula-telemovel.mp4`, fica só na pasta de trabalho).
  **Lições:** um teste que lê o ecrã logo a seguir a parar apanha os blocos de texto ainda a subir (a transição `.reveal` dura 1,1 s):
  contar já a posição final; o conteúdo de um `<details>` fechado tem caixas no Chromium e não se vê (não é texto por baixo).
  **Por dizer pelo Diogo:** «Lança» da V6 · o que acha da pílula no iPhone (a altura, ao centro, quando se esconde) · o resto das notas
  da V4 (fotografias grandes, voltar onde estava, mais avaliações, cartaz em degraus, galeria curta e no fim, cimo do painel fixo, o
  «4», a N2 num só bloco, a ecopista com régua) quando ele quiser. **Próxima sugestão: S37.**

- **19/11/2026 (02h10–03h20, hora de Lisboa) · «GRANDE PARTE DAS ALTERAÇÕES NÃO AS FIZESTE» · A VERSÃO 6 PASSA A TER TODAS AS NOTAS DE 18 E 19/11,
  em `main`, POR PUBLICAR (espera o «Lança»).** Com a V5 no iPhone (seis capturas): «Revê o que pedi: botão de deslizar, menu do por dentro
  sem pressa e por fora, falta o botão de voltar quando abro as fotos pelo scroll down, mantiveste a n2 igual? O montado está vazio. Estou
  mesmo a ficar cansado e estás-me a roubar dinheiro e tempo. Ou fazes o que peço ou passo a outro.» **Falha minha, de leitura:** «Retira
  as frases e lança» foi lido como só as frases; ele queria as notas todas. **Regra que fica:** quando o Diogo manda «lança» com notas
  registadas por fazer, perguntar numa linha se vão todas, ou fazê-las todas; nunca escolher uma parte sem o dizer antes.
  **Feito na V6 (além da pílula da entrada anterior):** (1) **cartaz em escada** como na V2 (`partes/casa.php`, `.degrau-1/2/3`, sem setas);
  (2) **fotografias grandes** a abrir Por fora, Sem pressa, Por dentro e Montemor (`inc/util.php` → `banda()`; `conteudo.php` → `banda`:
  `exterior/piscina-pinheiro-manha.jpg`, `exterior/alpendre-pinheiro.jpg`, `interior/cozinha-sala.jpg` com `pos_m` 72 %,
  `montemor/igreja-rua.jpg`), palavra por cima, a acender ao chegar e a passar devagar ao rolar (`site.js` → «Fotografias que passam
  devagar», `[data-mexe]` + `.foto-mexe` a 120 %, ±9 % da altura; também a fotografia da N2); as primeiras cinco de cada faixa entram uma
  a uma (`@keyframes rolo-entra`, acaba em `translate3d(0,0,0)` para manter a camada); (3) **Montemor**: faixa da vila com o tamanho da
  régua do fecho (`fila()`, sete), **ecopista** com régua pequena (`regua_pequena()` → `rolo()` tipo 'mini' 230×170/300×220, 'minimo' 8:
  repete as três fotografias da bicicleta na pista; a fotografia em grande mostra só as verdadeiras); (4) **N2 num só bloco**
  (`partes/nacional2.php`, `.n2-bloco` com traço de 2 px, fotografia em destaque, programa pequeno com os dias em itálico; no computador a
  fotografia à direita); (5) **avaliações**: setas ‹ › e um traço por frase que se enche em 6 s (é o relógio da roda: `animationend` →
  seguinte; pára com a secção fora do ecrã, rato em cima ou camada aberta; com «reduzir movimento» volta o relógio simples); o dedo para o
  lado passa a frase; (6) **galeria** antes dos contactos (`index.php`, menus em `conteudo.php`), curta (`.album-curto`, seis), «Ver todas
  as fotografias» abre `#album-ecra` (cópia do álbum ativo; cimo fixo, corpo a rolar); (7) **«Voltar onde estava»** (`#voltar`, canto de
  cima): depois de um salto por ligação de mais de 1,2 ecrãs; leva ao ponto exato; some ao usar ou ao sair da secção a que se foi (só depois
  de lá chegar); cada salto vai para o histórico (`pushState` sem «#»; `popstate` volta ao ponto), por isso o gesto de voltar do iPhone faz o
  mesmo; (8) **painel**: `.painel` em coluna, `.painel-cabeca` fixa e `.painel-corpo` a rolar; «Quantas pessoas vêm?» começa em «Escolham»
  (a conta vai sem `pax`; o pedido pede-o, «Digam-nos quantas pessoas vêm.»; o texto do WhatsApp só diz as pessoas se escolhidas).
  **Testes:** `captura-site.cjs` (cada nota: escada, quatro bandas, ecopista, bloco da N2, setas e traços, galeria curta e «Ver todas» com o
  fechar à vista depois de rolar, voltar ao mesmo ponto, cimo do painel, `pax` vazio e o pedido a pedi-lo; ordem nova dos capítulos; Tab a
  partir da fotografia grande); `geometria.cjs` ponto 9 (bandas a mexer sem mostrar a borda; cimo do painel; o teste sem JavaScript desce
  até à faixa); `conferir-fotos.php` (bandas e ecopista sem repetidas entre os sítios de destaque); `testar-site.sh` (setas nas frases
  passam a ser pedidas; continuam proibidas as contagens e as setas das fotografias). Bateria local verde; varredura da pílula sem
  nenhuma paragem por cima de letras. Vídeo de 72 s enviado (`versao-6-telemovel.mp4`, só na pasta de trabalho); capturas `docs/versoes/v6/`.
  **Lições:** o «Capturas» do GitHub esteve 23 min a instalar os browsers (espelho do Ubuntu lento) — esperar com o limite largo;
  heredocs com aspas e regex em Python dentro do Bash são recusados pela verificação de segurança: escrever o guião num ficheiro do
  scratchpad e correr `python3 ficheiro`; um teste que clica num botão fora do ecrã faz o Playwright rolar a página (medir depois de o pôr à
  vista). **Por dizer pelo Diogo:** «Lança» da V6 · o que acha de cada parte no iPhone. **Próxima sugestão: S37.**
  **19/11 (03h) · GitHub e ensaio a seco da V6 completa (commit `4d687e5`):** «Capturas» n.º 76 verde (o trabalho «site» com a geometria em
  Chromium e WebKit; a instalação dos browsers voltou a ser rápida, 42 s). **Ensaio a seco n.º 24** (run 44448045320): versão 6, etiqueta
  `novo-v6`; `<fcst` só em `conteudo.php`, `index.php`, `versao.json`, `assets/css/site.css`, `assets/js/site.js`, `inc/util.php` e oito
  partes (`avaliacoes`, `casa`, `dock`, `galeria`, `inicio`, `momentos`, `montemor`, `nacional2`); nada entra nem sai; as fotografias ficam
  como estão; 42 697 317 bytes; nada enviado. **O envio a sério (será o n.º 25) espera o «Lança»**; precisa do «Capturas» verde do commit que
  estiver em `main` (este commit, só de memória, tem a sua própria corrida). **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio ·
  7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real · 20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio.

- **19/11/2026 (10h42, hora de Lisboa) · «Lança» · A VERSÃO 6 ESTÁ NO AR EM `novo.montecasabranca.pt` (deploy n.º 25, commit `37b0736`,
  etiqueta `novo-v6`).** Envio a sério n.º 25 (run 44508071986): pré-voos, «Capturas» (n.º 77 verde para `37b0736`) e sintaxe verdes;
  rsync em 3 s, `<fcst` nos mesmos 14 ficheiros do ensaio n.º 24 (`conteudo.php`, `index.php`, `versao.json`, `site.css`, `site.js`,
  `inc/util.php` e as oito partes), nada entrou nem saiu, 42 697 317 bytes; `config.php` ficou como estava; HTTP 200 à primeira; previsão,
  conta (`fonte: site`) e médias do tempo (à primeira tentativa) OK; `noindex`, `robots.txt` de bloqueio e «Ensaio · versão 6»
  confirmados; **etiqueta `novo-v6` criada pelo próprio deploy**.
  «Verificar o site (só lê)», corrida n.º 5 (run 44508253223): página HTTP 200 em 1,4 s (148 110 bytes), «Ensaio · versão 6 · 19/11/2026»,
  `noindex`, `robots.txt` de bloqueio e sem ligações para as plataformas; **as 190 fotografias respondem todas**; previsão, conta,
  calendário e médias em 0,50–0,58 s cada; o arquivo do Open-Meteo, pedido do GitHub, em 1,1 s (1 826 dias, sem valores em falta).
  **Registo:** ficha da V6 «Publicada» em `docs/versoes/REGISTO.md`; a V5 esteve no ar a 19/11, das 01h01 às 10h42; na tabela da V5,
  as palavras do Diogo de 19/11 nas partes 2 e 5 e em «toda a página»; `versoes.json` com o commit completo
  (`37b073670d4b27185720deeb29f071e77c751433`) e a etiqueta. **A partir daqui qualquer mudança em `site/` é a versão 7:** subir o número
  em `site/versao.json` e abrir a ficha `### V7 · …` (o deploy recusa a V6 com outro conteúdo).
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real · 20 ensaio ·
  21 real · 22 ensaio · 23 real · 24 ensaio · **25 real**.
  **Por dizer pelo Diogo:** o que achou da V6 no iPhone, parte a parte: a pílula de descer, o cartaz em escada, as fotografias grandes a
  passar devagar, Montemor com a ecopista, a N2 num só bloco, as setas e os traços das avaliações, a galeria curta com «Ver todas», «Voltar
  onde estava», o cimo do painel e «Quantas pessoas vêm?». **Em aberto, de antes:** as 2 ou 3 fotografias da ecopista que o Diogo junta ·
  as do Instagram para as réguas, quando estiverem disponíveis · as doze notas do GPT por decidir · a ideia do menu (nota 6a) · a 34 em
  «A Quinta» · a ligação de partilha do Google Maps · as ligações da ecopista e da N2 · os originais das quatro frases traduzidas · os
  textos · melhoria de `tempo_clima()` · cópia do FACTOS (secção 11) para a app · «sim» à passagem do GPT (v1.3) · as 21 do Zenfolio em
  falta · alta resolução do Rodrigo · versão de 2 400 px · `creditos.md` · portas #189–#192 e `SITE_CHAVE` · EN · repositório público ·
  S31–S33 · o Lovable continua com a composição aos passos. **Próxima sugestão: S37.**
  **19/11 (tarde) · «Porque é que as fotos principais mudaram?» e QUATRO NOTAS DO DIOGO SOBRE A V6, SÓ REGISTADAS («guarda estas
  notas para uma proxima revisão»).** Nada mudou em `site/` e nada foi para o servidor; a V6 continua no ar. (1) **As fotografias
  principais:** as quatro fotografias grandes da V6 (Por fora, Sem pressa, Por dentro, Montemor) foram escolha minha, sem perguntar
  (fotografias que não estavam nas faixas, para não repetirem); as que ele conhecia continuam como primeira de cada faixa. Dito-lhe
  assim, como erro meu, com a folha «antes e agora» (`docs/integracao-app/revisao-2026-11-19/fotografias-principais-antes-e-agora.jpg`);
  **proposta de as repor, à espera da palavra dele.** (2) «Escolham» em «Quantas pessoas vêm?»: «deixa em branco». (3) O rato
  parado em cima das fotografias pára a faixa: «não deve parar. o rato deverá estar livre» (a causa: pára com o rato a mexer-se e
  retoma 1,4 s depois; a mão pousada faz movimentos de um píxel). (4) «pelo desktop parece que o site está bem. as fotos grandes no
  mobile parece que ficam cortadas e sem nexo» (a causa: a fotografia deitada enche 70 % da altura do ecrã e vê-se pouco mais de um
  terço dela, e menos nítida). Tudo em **`docs/integracao-app/2026-11-19_notas_do_diogo_v6.md`** (palavras dele, porquê, onde se
  mexe, opções a), b), c) para o telemóvel com a recomendação, testes a mudar) e na tabela da V6 do `REGISTO.md`. **Regra:** «guarda
  estas notas» = registar e não mexer; a próxima revisão será a **V7**. **Por dizer pelo Diogo:** repor ou não as fotografias
  principais · a forma das fotografias grandes no telemóvel (a, b ou c) · se as frases de «Quem já ficou» também deixam de esperar
  com o rato por cima · quando avançar para a V7. **Próxima sugestão: S37.**

- **19/11/2026 (noite) · «VERIFICA SE É TÉCNICO» · VERSÃO 7 EM `main`, POR PUBLICAR (espera o «Lança») · O PROCESSO «SEPARADOR -
  NÚMERO DE FOTOS».** Duas mensagens do Diogo depois das notas: com quatro capturas do iPhone, «Se a de Montemor até não fica mal, as
  outras ficam péssimas e não mostram nada. Verifica se é técnico e então pode-se fazer nova revisão. Quero que fique tudo pronto a
  colocar no servidor e só ficar a faltar as fotos que queremos colocar»; e «cria um processo de "separador - número de fotos" …
  organiza em secções, e faz um pdf onde identificas cada secção. eu vou então fazer offline uma pasta onde coloco as fotos respetivas
  e depois mostro-te com pouca resolução e tu vais à procura do original para incorporar».
  **(1) O PDF** `docs/fotografia/2026-11-19_escolha_das_fotografias_por_separador.pdf` (18 páginas, enviado na conversa): capa com os
  seis passos e a tabela; uma página por separador com o sítio na página (captura do computador), o número de fotografias, o formato,
  as que lá estão hoje (miniaturas numeradas, com o nome) e o nome da pasta. **Os 17 separadores:** 01 Capa 1 · 02 Por fora grande 1
  · 03 Por fora faixa 4 (4 a 6) · 04 Sem pressa grande 1 · 05 Sem pressa faixa 4 · 06 Por dentro grande 1 · 07 Por dentro faixa 5 ·
  08 Régua do fecho 18 (12 a 20) · 09 Montemor grande 1 · 10 Montemor faixa 7 (5 a 10) · 11 Ecopista 3 (até 6) · 12 Nacional 2 1 ·
  13 a 16 galeria (O Monte 49 · Os Quartos 12 · A Quinta 18 · Montemor-o-Novo 14; à escolha, as 6 primeiras vêem-se na página) ·
  17 imagem da partilha 1 (hoje = a capa). Regras escritas no PDF: uma pasta por separador com o nome da tabela; a ordem pelo nome
  (01, 02…); a mesma fotografia não vai a duas pastas de 01 a 12; pasta vazia = fica como está; ele mostra as pastas em pouca
  resolução e eu procuro os originais (primeiro nas 115 de `design/fotos/galeria/`, depois no Dropbox «7. Fotos»), preparo-os e
  mostro antes do «Lança». **Quando chegarem as pastas:** `python3 demo/ferramentas/fotos/encontrar_original.py <imagens ou pastas>`
  compara cada imagem com as da galeria e de `site/fotos/` (impressão digital de 17 × 16 e cores médias, também recortadas ao quadrado;
  provado com três fotografias reduzidas, recortadas e muito comprimidas: encontrou as três; distâncias até 8 = a mesma fotografia,
  várias quase iguais = a mesma guardada em dois sítios); as que não estiverem lá, procurar no Dropbox pelo nome ou trazê-las pela via
  do GitHub (`fotos-dropbox.yml`). Os geradores do PDF ficaram no scratchpad (`pdfsep/`: `separadores.php`, `fotografar_seccoes.cjs`,
  `construir.py`, `pdf.cjs`); se a máquina for reposta, refazem-se.
  **(2) A V7** (ficha em `docs/versoes/REGISTO.md`; notas em `docs/integracao-app/2026-11-19_notas_do_diogo_v6.md`): **era técnico**:
  as fotografias grandes são deitadas e a caixa do telemóvel era mais alta do que larga (393 × 596): via-se 37 % da largura, na versão
  de 1 000 px. Agora a caixa tem de altura 78 % da largura do ecrã (393 × 307; nunca mais de 70 % da altura do ecrã), a caixa da
  passagem é 12 % mais alta (era 20 %; o curso passou a ser medido pela folga de cada caixa) e vai a versão de 1 600 px: vê-se 76 %.
  Nos tablets ao alto, altura até 62 % da largura (90 %, era 49 %). Montemor igual no telemóvel. A palavra um pouco mais pequena no
  telemóvel. **O rato livre:** sem a pausa do rato por cima das faixas (fica carregar e arrastar, clique, Tab). **«Quantas pessoas
  vêm?»** em branco. **Pronto para as fotografias:** a grande escolhe-se numa linha (`conteudo.php` → `banda`) e sai sozinha da faixa
  se lá estiver (`inc/util.php` → `sem_a_grande()`; `conferir-fotos.php` conta como a página fica). Testes: `geometria.cjs` ponto 10
  (pelo menos 70 % da largura à vista) e `captura-site.cjs` (o rato a mexer-se andou 38 px em 0,8 s, parado 41 px em 1 s; opção vazia
  sem palavra); bateria local verde (a primeira corrida parou por a ficha da V7 ainda não existir: escrever a ficha antes de correr).
  Capturas `docs/versoes/v7/` (30) e `docs/integracao-app/revisao-2026-11-19/bandas-telemovel-antes-e-agora.jpg`. As frases de «Quem
  já ficou» continuam a esperar com o rato em cima (pergunta em aberto). **Ficam por decidir pelo Diogo:** as fotografias (pelo PDF) ·
  o «Lança» da V7. **Próxima sugestão: S37.**

- **19/11/2026 (19h48, hora de Lisboa) · «lança» · A VERSÃO 7 ESTÁ NO AR EM `novo.montecasabranca.pt` (deploy n.º 27, commit `6e4f945`,
  etiqueta `novo-v7`).** As notas registadas foram todas na V7; as fotografias novas ficam para depois, como o Diogo disse («só ficar
  a faltar as fotos»). **Antes do envio:** «Capturas» n.º 80 (`6ec8915`, a V7) verde; n.º 81 (`6e4f945`, a ferramenta) com o trabalho
  da demo antiga vermelho na primeira tentativa: `demo/ferramentas/captura.cjs` contou como erro um pedido de fotografia cancelado
  pelo browser (`net::ERR_ABORTED` em `desktop.html`, `imagens/piscina-dia.jpg`); o servidor da demo já atende vários pedidos ao
  mesmo tempo; voltou a correr só esse trabalho e passou (tentativa 2). **Corrigido a seguir ao envio:** o `captura.cjs` passa a
  ignorar só os pedidos cancelados (`ERR_ABORTED`); os outros continuam a contar. **Ensaio a seco n.º 26** (run 44601780355): versão
  7, `<fcst` só nos 7 ficheiros esperados, nada entra nem sai, 42 699 148 bytes → **envio a sério n.º 27** (run 44601986474, 19h48):
  HTTP 200 à primeira, previsão, conta e médias OK, `noindex`, `robots.txt` de bloqueio e «Ensaio · versão 7» OK, etiqueta `novo-v7`
  criada pelo deploy. «Verificar o site (só lê)» n.º 6 (run 44602227804): página em 0,7 s (147 695 bytes), 190 fotografias todas a
  responder, portas em 0,26–0,33 s, arquivo do Open-Meteo em 0,7 s (1 826 dias, sem falhas). **Registo:** ficha V7 «Publicada»; a V6
  esteve no ar a 19/11, das 10h42 às 19h48; `versoes.json` com o commit completo e a etiqueta. **A partir daqui qualquer mudança em
  `site/` é a versão 8.** **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18
  ensaios · 19 real · 20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · **27 real**. **Por dizer pelo
  Diogo:** a V7 no iPhone (as fotografias grandes) · as pastas das fotografias (pelo PDF) · se as frases de «Quem já ficou» também
  deixam de esperar com o rato. **Lição:** escrever a ficha da versão antes de correr a bateria local (o teste de versão pára logo).
  **Próxima sugestão: S37.**

- **19/11/2026 (noite) · «Centrar as datas» · VERSÃO 8 EM `main`, POR PUBLICAR (espera o «Lança»).** Captura do iPhone do Diogo com o
  painel das datas aberto, os dois campos das datas rodeados a vermelho e a nota «Centrar as datas»: as datas estavam no canto de
  cima, à esquerda, de cada caixa. **Causa, confirmada na folha de estilos do próprio WebKit** (`Source/WebCore/css/html.css`, lida a
  19/11): no iPhone os campos de data são `display: inline-flex; align-items: center` e o valor (`::-webkit-date-and-time-value`) tem
  `text-align: center` e `inline-size: 100%`; a regra dos campos do site (`.campos input { display: block … }`, desde a V3; na V1 e na
  V2 o campo tinha o desenho do iPhone) tirava a caixa flexível, e uma regra nossa encostava o valor à esquerda. **Feito** (bloco «Os
  campos» do `site.css`): `.campos input[type="date"] { display: flex; align-items: center; justify-content: center; text-align: center; }`
  e `::-webkit-date-and-time-value { margin: 0; text-align: center; flex: 1 1 auto; min-width: 0; min-height: 1.25em; }`; no
  computador a data fica ao meio do espaço antes do ícone do calendário; os outros campos não mudam. Teste novo no `captura-site.cjs`
  (`datasMeio`: os dois campos de data com a caixa flexível e tudo ao centro). `site/versao.json` = 8; ficha `### V8` em
  `docs/versoes/REGISTO.md` (e, na V7, «Centrar as datas» na parte 11); `versoes.json` com a 8; capturas `docs/versoes/v8/`.
  **O que não se vê daqui:** o Chromium dos testes não reproduz o defeito, nem no modo em que desenha a data numa caixa só, como o
  telemóvel (`--disable-blink-features=InputMultipleFieldsUI`: aí a data já aparecia ao meio com a regra antiga); por isso não se
  mandou ao Diogo uma imagem «antes e agora». A prova é o iPhone depois do «Lança». **Pergunta ao Diogo:** o risco vermelho que passa
  por «As contas, sem surpresas» é para tirar esse título, ou é só o traço do círculo? (Não se tira sem a resposta.) **Ferramenta:**
  um `&` dentro de uma chamada normal deixou a bateria a correr desta vez, mas o certo é `run_in_background`; para esperar, um `until`
  em segundo plano. **Próxima sugestão: S37.**

- **26/11 → 27/11/2026 (00h19, hora de Lisboa) · «É só para centrares a informação que está desformatado. Lança» · A VERSÃO 8 ESTÁ
  NO AR EM `novo.montecasabranca.pt` (deploy n.º 30, commit `07b8b6d`, etiqueta `novo-v8`).** A resposta à pergunta do risco: era só
  o traço do círculo, **o título «As contas, sem surpresas» fica**. O «Lança» veio a 26/11 (uma semana depois de a V8 ficar pronta) e o
  envio passou da meia-noite: a data da versão foi acertada para 26/11 (commit `e69c8e5`, «Capturas» n.º 84 verde) e depois para 27/11
  (commit `07b8b6d`, «Capturas» n.º 85 verde), nos três sítios de sempre e nas duas capturas do rodapé. **Ensaio a seco n.º 29** (run
  45915927832): `<fcst` só em `versao.json` e `assets/css/site.css`, nada entra nem sai, 42 699 586 bytes → **envio a sério n.º 30**
  (run 45916016679): `config.php` como estava, HTTP 200 à primeira, previsão, conta e médias OK, `noindex`, `robots.txt` de bloqueio e
  «versão 8» OK, **etiqueta `novo-v8` criada pelo deploy** → «Verificar o site (só lê)» n.º 7 (run 45916100609): página em 0,7 s,
  «Ensaio · versão 8 · 27/11/2026», 190 fotografias todas a responder, portas em cerca de 0,3 s, arquivo do Open-Meteo em 3–5 s (1 826
  dias, sem falhas). **Registo:** ficha da V8 «Publicada» (na parte 11, as palavras do Diogo); a V7 esteve no ar de 19/11 a 27/11;
  `versoes.json` com o commit completo (`07b8b6d12834e566b371210a288e646f1022c331`) e a etiqueta. **A partir daqui qualquer mudança em
  `site/` é a versão 9.** **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18
  ensaios · 19 real · 20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · **30
  real**. **Por dizer pelo Diogo:** se as datas ficam ao meio no iPhone · as pastas das fotografias (pelo PDF de 19/11) · se as frases
  de «Quem já ficou» também deixam de esperar com o rato. **Lição:** um «Lança» perto da meia-noite pode obrigar a acertar a data duas
  vezes; olhar para a hora de Lisboa antes de fazer o commit da data. **Próxima sugestão: S37.**

- **1/12/2026 · A ESCOLHA DAS FOTOGRAFIAS DO DIOGO, SEPARADOR A SEPARADOR · VERSÃO 9 EM `main`, POR PUBLICAR (espera o «Lança»).**
  Antes disso, depois da V8: «onde é que estamos para a parte das fotos?» → respondido (à espera da escolha dele pelo PDF de 19/11; PDF
  reenviado). **A 1/12 o Diogo pôs a escolha no Dropbox**, em `7. Fotos/site/` (caminho inteiro `/1. DVM/2. ANGULOS CASTIÇOS, LDA/
  5. Exploração AL/7. Fotos/site`), uma pasta por separador («1.» a «17.»; vazia = fica a que lá está) e o PDF anotado na raiz.
  Palavras dele: «todas as fotos que estavam na pasta anúncios deverão estar no limite na secção passear pelo monte · nem todas as
  fotos que estão na secção passear pelo monte têm de estar nas secções individuais · nem todas as fotos das secções individuais
  têm de estar na secção passear pelo monte · algumas fotos que já tinhas colocado e que eu não tenha colocado diz-me que poderão
  manter-se nas secções individuais · vê se funciona como está. Avança com o teste». **Notas dele no PDF** (lidas com a ferramenta
  `fetch` do conector): 02 «possível de manter a mesma foto mas com menos zoom. em alternativa usar as outras fotos que está na
  página. as 2 que não usares, acrescenta no separador 3» · 08 «coloquei umas tantas aqui neste separador mas completa com as que
  já tens previstas. por exemplo a da lareira / as que viste no instagram eu não sei bem quais são … olhamos para estas no fim» ·
  10 «copiei umas tantas mas completa com as que tens. se precisarmos de mais fotos aqui usamos as da pasta do rodrigo» · 11 «apaga
  as repetidas».
  **(1) O que estava nas pastas:** 89 ficheiros = 49 cópias de `3. anuncios/V2_verão/` (mesmo nome, tamanho e data) e **40 novos**
  (39 do iPhone, em HEIC, e um do WhatsApp). Pastas com ficheiros: 2 (3) · 3 (12) · 5 (12) · 6 (1) · 7 (12) · 8 (28) · 10 (5) · 11
  (14) · 12 (2); vazias: 1, 4, 9, 13 a 17. A mesma fotografia em duas pastas: a `11` e a `12` (3 e 5) e a `57` (10 e 12).
  **(2) Trazer as 40 novas (via do GitHub, como a 12/11):** lote `demo/ferramentas/fotos/lotes/07-escolha-do-diogo.tsv` (o nome
  final leva o separador: `s02_…`, `s05_…`, `s08_…`, `s11_…`, `s12_…`), corridas n.º 11 a 14 do `fotos-dropbox.yml`, galeria
  `design/fotos/galeria/07-escolha-do-diogo/`. **HEIC:** o workflow instala `pillow==13.0.0` e `pillow-heif==1.9.0` (a 1.9.0 pede o
  Pillow 13) e o `processar.py` regista o leitor (a rotação vem aplicada). **Fotografia deitada:** a árvore vista de baixo na
  ecopista (`s11_img-5848`) → 6.ª coluna do lote com `rodar=90` (novo no `processar.py`; com «;» junta-se ao `desfocar=`). Vistas
  uma a uma: sem caras nem matrículas legíveis (uma perna de quem fotografa da cama de rede; um carro ao longe, de lado; um livro
  na mesa).
  **(3) A regra dos anúncios.** `3. anuncios/` tem `V2_verão` 69 · `V3_inverno` 62 · `V1` 44 · `Interior` 61 (listadas por um
  subagente, só leitura; TSV na pasta de trabalho). Do verão só faltavam no site a `4` e a `40.0` (o Diogo pô-las em «Por fora»):
  entram também no álbum «O Monte». Da versão de inverno, 32 são os mesmos ficheiros do verão, 7 já cá estavam e **23 nunca tinham
  vindo**: lote `08-anuncios-inverno.tsv`, corrida n.º 15, `design/fotos/galeria/08-anuncios-inverno/`. Vistas: são fotografias
  profissionais (apesar do nome da pasta, de verão); uma é a `4` em menos resolução, a `7` já era `interior/sala-mesa.jpg`; **as
  outras 21 entram nos álbuns**. Álbuns do site: O Monte 62 (eram 49) · Os Quartos 14 (12) · A Quinta 21 (18) · Montemor-o-Novo 20
  (14; seis das 13 que faltavam face ao Zenfolio: a torre com a muralha, a torre com a planície, a ponte da ecopista com o castelo,
  o caminho entre árvores, as vacas no montado, a árvore no campo dourado). As novas ficam no fim de cada álbum. `V1` (primeira
  versão dos anúncios, alta resolução) e `Interior` (a sessão por divisão) **não foram trazidas nem vistas**: dito ao Diogo.
  **(4) A versão 9, separador a separador** (ficha completa em `docs/versoes/REGISTO.md`): **02** a mesma fotografia grande de
  «Por fora», **com menos zoom**: no telemóvel a altura da caixa segue a proporção da fotografia (`inc/util.php` → `banda()`
  escreve `--banda-m`, 60,6vw para uma 3 × 2; a caixa que a faz passar devagar é 110 % dessa altura = a altura da fotografia):
  vê-se de um lado ao outro (antes 76 % da largura); vale para as três da casa; Montemor e o computador ficam iguais · **03** Por
  fora 13 (as doze da pasta menos a mesa de jantar do alpendre, mais as duas do separador 2: a piscina com o pinheiro e o reflexo
  ao entardecer) · **04** igual · **05** Sem pressa 11 (as quatro que estavam e sete do telemóvel) · **06** a grande de «Por
  dentro» passa a ser o salão de portas abertas · **07** Por dentro 12 · **08** régua 36 (as 28 dele + oito das que lá estavam,
  com a da lareira; saíram a casa vista do campo ao fim da tarde e o pôr do sol na piscina, quase iguais à `4` e à `40.0` que ele
  levou para «Por fora»; as do Instagram ficam para o fim) · **09** igual · **10** Montemor 8 (as cinco dele + três das que
  estavam) · **11** ecopista 14, cada uma uma vez · **12** Nacional 2 = o templo romano de Évora (`fotos/evora/`, pasta nova); o
  baloiço do castelo fica na faixa de Montemor · 01 e 13 a 17 iguais. **Decisões minhas, ditas ao Diogo:** a ordem dentro de cada
  faixa; uma fotografia posta em duas pastas aparece uma vez (a mesa de jantar em «Sem pressa», a sombra da árvore em «Por fora»,
  o baloiço em Montemor); os enquadramentos das fotografias ao alto (`'pos'`).
  **(5) As que lá estavam e ele não pôs em nenhuma pasta** (ficaram de fora dos destaques; ele pediu para lhe dizer quais podiam
  ficar): `exterior/casa-oliveira` e `quinta/ovelhas` (Por fora) · `quartos/quarto` (Por dentro; fica sem uso, o teste avisa) ·
  `exterior/casa-campo-entardecer` e `exterior/por-do-sol` (régua) · `montemor/estacao-paiao` (ecopista) ·
  `exterior/casa-ceu-rosa` (Nacional 2). Todas continuam na galeria, menos o quarto.
  **(6) Para as faixas aguentarem o triplo das fotografias** (41 → 94; a régua 18 → 36): **a segunda série de cada faixa só leva as
  primeiras fotografias** (`rolo()`, `$copias`: 5 nas grandes, 9 na régua e em Montemor, 11 na ecopista; chega para um ecrã de 3000
  px) e o resto são caixas vazias do mesmo tamanho (`.rolo-vazio`: sem fotografia, sem camada), para a pista continuar a medir
  duas séries e **a volta continuar a ser meia pista (o movimento da V4 não mudou)**: a régua desenha 45 fotografias e não 72 (na
  V8, 36) · as faixas pequenas usam a variante de 1 000 px em todos os ecrãs (`foto_img(…, $soPequena)`) · o `site.js` pede as
  fotografias de cada faixa **oito de cada vez**, as seguintes só enquanto a faixa está perto do ecrã (`aosPoucos()`,
  `r.continuar`). Página: 188 kB de HTML (eram 148); `site/fotos/` com 158 fotografias, 316 ficheiros, 76 MB (eram 95, 190, 40 MB).
  **(7) Testes.** `conferir-fotos.php`: a legenda deixou de ser obrigatória nas sequências (não se escreve sobre a fotografia
  desde a V5; sem ela, a fotografia aberta em grande mostra a descrição) · `captura-site.cjs`: a segunda série da régua tem de
  começar pelas mesmas da primeira; as caixas vazias não contam como fotografia · `geometria.cjs`: no telemóvel a fotografia
  grande mexe pelo menos 4 px em 250 de rolagem (a folga é menor) e vê-se pelo menos 97 % da largura; **ponto 11 novo**: nenhuma
  caixa vazia pode chegar ao ecrã, a 390, 1280 e 3000 px, e as duas séries têm o mesmo número de caixas. Bateria local verde duas
  vezes.
  **(8) O que não se vê daqui:** um iPhone a sério. O risco desta versão é o peso das faixas no telemóvel; as três medidas do
  ponto 6 são para isso, e a prova é o telemóvel do Diogo depois do «Lança».
  **(9) Para o Diogo:** PDF `docs/fotografia/2026-12-01_versao_9_fotografias_por_separador.pdf` (11 páginas: o resumo, as
  fotografias grandes antes e agora, cada faixa com as fotografias numeradas e um ponto nas do telemóvel dele, as 24 que entraram
  na galeria e as sete que ficaram de fora, numeradas, para ele dizer as que quer de volta). Gerador na pasta de trabalho
  (`v9/pdf_v9.py`, só PIL).
  **Ferramenta e lições:** as ferramentas do GitHub da sessão acabaram: usa-se `gh api` (REST) no Bash, com guiões na pasta de
  trabalho (`fotos12/lancar_fotos.py` lança o workflow das fotografias sem imprimir as ligações e apaga o ficheiro delas;
  `esperar_fotos.py`); as ligações temporárias pedem-se pelo caminho `ns:…` (os ids copiados à mão podem ter gralhas) e os
  tamanhos da resposta conferem-se com o lote; um comando com um guião grande em heredoc é recusado pela verificação de
  segurança: escrever o guião com a ferramenta de escrita e correr `python3 ficheiro`; esperar por uma bateria com um `until …
  sleep` numa chamada com limite largo; a bateria e o `fotografar.sh` não se correm ao mesmo tempo (os testes de velocidade são
  sensíveis à carga).
  **No GitHub:** commit `763df5f` (a versão 9); «Capturas» n.º 89 **verde à segunda tentativa** (Chromium e WebKit, com o ponto 11
  novo): na primeira, a instalação dos browsers levou 25 minutos (o espelho do Ubuntu outra vez) e o GitHub cortou os testes pelo
  limite de 35 minutos, a um minuto do fim; relançada com `gh api -X POST …/actions/runs/<id>/rerun-failed-jobs`, instalou em 52 s e
  passou. Com a versão 9 os testes do trabalho «site» demoram cerca de 11 minutos (eram 8): o limite do trabalho passou a 55
  minutos (`capturas.yml`). **Ensaio a seco do deploy n.º 31** (run 46747504030, `763df5f`), lido de ponta a ponta (o registo
  descarrega-se com `gh api repos/…/actions/jobs/<id>/logs`): versão 9 nova em «novo»; `<fcst` em `conteudo.php`, `versao.json`,
  `assets/css/site.css`, `assets/js/site.js`, `inc/util.php`; **126 ficheiros novos** (exterior 62 · interior 12 · montemor 34 ·
  quartos 6 · quinta 10 · evora 2), nenhum apagado; 78 617 518 bytes, igual ao byte à pasta `site/`; nada enviado. **O envio a
  sério (será o n.º 32) espera o «Lança».**
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · 30 real · 31 ensaio.
  **No dia do «Lança»:** acertar a data da versão 9 se já não for 1/12 (`site/versao.json`, o título da ficha `### V9 · …`,
  `versoes.json`, e refazer as duas capturas do rodapé em `docs/versoes/v9/`) · «Capturas» verde do commit que estiver em `main` ·
  envio a sério para `novo.` · ler o registo · «Verificar o site (só lê)» (passa a conferir 316 fotografias) · escrever na ficha e
  em `versoes.json` a data, o n.º do deploy, o commit completo e a etiqueta `novo-v9` (a V8 passa a «esteve no ar de 27/11 a …») ·
  pedir ao Diogo o iPhone: se as faixas andam fluidas com tantas fotografias, se a régua não fica com caixas por desenhar, e o
  tempo que a página leva a abrir.
  **Por dizer pelo Diogo:** «Lança» da V9 · quais das sete que ficaram de fora quer de volta (PDF, última página) · se a ordem
  dentro das faixas lhe serve · se as 21 de inverno ficam todas na galeria · as fotografias do Instagram para a régua («no fim») ·
  se quer que se vejam também `V1` e `Interior`. **Em aberto, de antes:** se as datas ficam ao meio no iPhone (V8) · se as frases
  de «Quem já ficou» deixam de esperar com o rato · as sete do Zenfolio de Montemor e as oito de A Quinta que ainda faltam · alta
  resolução do Rodrigo · versão de 2 400 px · `creditos.md` · a ideia do menu (nota 6a) · ligação de partilha do Google Maps ·
  ligações da ecopista e da N2 · originais das quatro frases traduzidas · melhoria de `tempo_clima()` · cópia do FACTOS (secção
  11) para a app · «sim» à passagem do GPT (v1.3) · portas #189–#192 e `SITE_CHAVE` · EN · repositório público · S31–S33 · as doze
  notas do GPT. **Próxima sugestão: S37.**

- **1/12 (noite) → 2/12/2026 · A/B DE «POR FORA» · RESPOSTAS DO DIOGO AO RASCUNHO DA VERSÃO 9 · O BALOIÇO NAS DUAS · FAIXAS MAIS
  DEPRESSA · «TU» · tudo em `main`, POR PUBLICAR (espera o «Lança»).**
  **(0) Regra que eu tinha quebrado.** Diogo, 2/12: «estás-me a tratar por você e não faço ideia de onde isto vem. Desde o início que
  está escrito que me tratas por tu.» Depois de a conversa ser resumida (1/12, à noite) passei a escrever «a sua… pôs… diga» nas
  respostas, nas folhas A/B e no PDF da versão 9. **O Diogo trata-se por tu, sempre**; ficou escrito na secção 4, ponto 5. O PDF foi
  refeito por «tu». (É a mesma falha de 5/10 na app, quando passei a responder em inglês depois de um resumo: a seguir a um resumo,
  reler a língua e o tratamento antes da primeira resposta.)
  **(1) A/B de «Por fora» (1/12, noite).** Perguntou «Estás a trazer para o repositório do GitHub?» (sim: as 40 novas, as 23 de
  inverno e a versão 9; nada no servidor) e, ao ver chegar a fotografia do entardecer (IMG_4122, a dele): «Faz uma versão do cá fora
  com esta foto para ver como fica. Acho que a foto ficou bem. Mas como te tinha dito que era uma alternativa, acredito que a estejas
  a ponderar usar». Feitas e enviadas duas folhas lado a lado, telemóvel e computador: A = a da manhã (a que estava), B = a do
  entardecer. **Decisão (2/12): «mantém a opção A da foto grande de por fora. Então a outra entra no conjunto»** → «Por fora» fica
  como no commit `763df5f` (a do entardecer na faixa, em 12.º lugar). A B esteve só na pasta de trabalho, nunca no repositório.
  **(2) As outras respostas de 2/12 e o que mudou por causa delas:**
  · «o baloiço tinha escolhido para ficar também no passeio de 2 dias a Évora e Montemor. Deixa ficar nas 2» → **a Nacional 2 tem
  duas fotografias**, uma por cima da outra (lado a lado entre 600 e 899 px): o baloiço do castelo e o templo romano de Évora, pela
  ordem do texto («Um dia para a vila, outro para Évora»). `conteudo.php` → `n2.fotos` (era `n2.foto`); `partes/nacional2.php` com
  `.n2-fotos` (um só `data-galeria` para as duas; cada uma passa devagar ao rolar e abre em grande); estilos «Nacional 2»: caixas
  com altura escrita (52vw até 240 px no telemóvel; no computador a coluna da direita em duas linhas iguais, 560 px no mínimo); a
  variante de 1 000 px em todos os ecrãs. Na faixa de Montemor o baloiço passou para 4.º lugar (a faixa abre com a vila vista da
  muralha). `conferir-fotos.php`: a N2 tem de ter duas, com descrição e legenda, e **só o baloiço pode estar em dois sítios de
  destaque** (`$nasDuas`, com as palavras dele); `captura-site.cjs` pede as duas dentro do bloco. As outras duas que ele tinha
  posto em duas pastas (a mesa de jantar do alpendre e a sombra da árvore) continuam a aparecer uma vez só; não disse nada contra.
  · «a ordem de cada faixa pode ser tua sim. Em faixas com muitas fotos tens de avaliar aumentar a velocidade para que consigam ver
  algumas em pouco tempo» → `inc/util.php` → `rolo()` ganhou `$pressa`: 1 até seis fotografias, mais 10 % por cada uma a mais, 1,75
  no máximo (divide `--dur` e `--dur-l`; `--dur-c` e `--dur-lc`, de «reduzir movimento», ficam como estavam: 17 px/s). Medido no
  browser de testes, no telemóvel: Por fora (13) 49 px/s, uma fotografia nova de 7 em 7 s (eram 12) · Sem pressa (11) 43 px/s, 8 s ·
  Por dentro (12) 46 px/s, 7,5 s · régua do fecho (36) 50 px/s, 6 s (eram 10,5) · Montemor (8) 35 px/s, 8,8 s · ecopista (14)
  51 px/s, 4,7 s (eram 8,3). No computador: 62 a 70 px/s nos capítulos (11 a 13 s por fotografia; eram 19), 66 na régua, 69 na
  ecopista. As três faixas da casa ficam com voltas de cerca de 90 s. Continua a ser devagar: menos de um centímetro por segundo
  no ecrã do telemóvel. Testes: `captura-site.cjs` lê a duração escrita em cada pista e pede que a faixa ande a essa velocidade
  (entre 0,7 e 1,4 vezes) e dentro de 40–125 px em 2 s no telemóvel e 60–170 no computador (eram 40–80 e 60–110); o
  `geometria.cjs` não mudou (pelo menos 20 px em 1,5 s; com «reduzir movimento», entre 8 e 40).
  · «a árvore da ecopista é para endireitares» → já estava direita no site desde 1/12 (`rodar=90` no lote); conferido por olho.
  · «as que estavam na pasta mas não entram nos separadores ficam só na galeria final como [d]ei indicação no início» → as sete que
  saíram dos destaques e as 21 de inverno ficam só em «Passear pelo Monte»; nada a mudar. `quartos/quarto.jpg` fica sem uso (o
  teste avisa): não é dos anúncios e o mesmo quarto já está três vezes no álbum «Os Quartos»; dito ao Diogo.
  **(3) Data.** A versão 9 passou a 2/12/2026 (o dia em que ficou fechada): `site/versao.json`, o título da ficha `### V9 · …`,
  `versoes.json` e as capturas `docs/versoes/v9/` (refeitas).
  **(4) Para o Diogo.** O PDF `docs/fotografia/2026-12-01_versao_9_fotografias_por_separador.pdf` refeito (11 páginas, por «tu»,
  com as decisões de 2/12; o nome do ficheiro mantém a data em que nasceu); uma folha da Nacional 2 no telemóvel e no computador e
  um vídeo curto do telemóvel com a velocidade nova, enviados na conversa (ficam só na pasta de trabalho).
  **Lições:** uma «alternativa» que o Diogo deixa numa nota mostra-se lado a lado antes de eu escolher sozinho (a 1/12 escolhi a
  mesma fotografia e ele teve de pedir para ver a outra); uma fotografia que ele põe em duas pastas pode ser mesmo para as duas:
  perguntar numa linha em vez de decidir por ele; depois de um resumo da conversa, reler a secção 4 antes de responder.
  **No GitHub (2/12, 07h55–08h08 UTC):** commit `e899962` (os acertos); «Capturas» n.º 91 verde à primeira (Chromium e WebKit; a
  bateria local tinha passado antes, com a primeira faixa a 98 px em 2 s no telemóvel e 140 no computador, o que a pista pede).
  **Ensaio a seco do deploy n.º 32** (run 46838355059, `e899962`), lido de ponta a ponta: versão 9 nova em «novo»; `<fcst` em
  `conteudo.php`, `versao.json`, `assets/css/site.css`, `assets/js/site.js`, `inc/util.php` e `partes/nacional2.php`; 126 ficheiros
  novos (exterior 62 · interior 12 · montemor 34 · quartos 6 · quinta 10 · evora 2), nenhum apagado; 78 620 429 bytes, igual ao
  byte à pasta `site/` (sem o `.gitignore`, o `config.php`, a `cache/` e o LEIA-ME, que não vão); nada enviado. **O envio a
  sério (será o n.º 33) espera o «Lança».** O commit que junta este parágrafo só mexe no registo e na memória: `site/` fica igual
  ao do ensaio n.º 32.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · 30 real · 31–32 ensaios.
  **No dia do «Lança»:** acertar a data da versão 9 se já não for 2/12 (`site/versao.json`, o título da ficha `### V9 · …`,
  `versoes.json`, e refazer as duas capturas do rodapé em `docs/versoes/v9/`) · «Capturas» verde do commit que estiver em `main` ·
  envio a sério para `novo.` · ler o registo · «Verificar o site (só lê)» (passa a conferir 316 fotografias) · escrever na ficha e
  em `versoes.json` a data, o n.º do deploy, o commit completo e a etiqueta `novo-v9` (a V8 passa a «esteve no ar de 27/11 a …») ·
  pedir ao Diogo o iPhone: se as faixas andam fluidas com tantas fotografias e à velocidade nova, se a régua não fica com caixas
  por desenhar, o tempo que a página leva a abrir, e a Nacional 2 com as duas fotografias.
  **Ferramenta:** o vídeo do telemóvel faz-se com `v9c/passeio9.cjs` na pasta de trabalho (Playwright a gravar, Chromium com
  `--force-device-scale-factor=2`, `ffmpeg` para MP4); não se grava com a bateria a correr (os testes de velocidade são sensíveis à
  carga); `v9c/medir.cjs` mede a velocidade de cada faixa no telemóvel, no computador e com «reduzir movimento».
  **Por dizer pelo Diogo:** «Lança» da V9 · se a velocidade nova lhe serve (viu-a em vídeo) · se a Nacional 2 fica com as duas uma
  por cima da outra · as fotografias do Instagram para a régua («no fim») · se quer que se vejam também `V1` e `Interior` dos
  anúncios. **Decidido a 2/12 e fechado:** a fotografia grande de «Por fora» (A) · o baloiço nas duas · a ordem das faixas é do
  Claude · as que saíram dos destaques e as de inverno ficam só na galeria. **Em aberto, de antes:** se as datas ficam ao meio no
  iPhone (V8) · se as frases de «Quem já ficou» deixam de esperar com o rato · as sete do Zenfolio de Montemor e as oito de A
  Quinta que ainda faltam · alta resolução do Rodrigo · versão de 2 400 px · `creditos.md` · a ideia do menu (nota 6a) · ligação
  de partilha do Google Maps · ligações da ecopista e da N2 · originais das quatro frases traduzidas · melhoria de
  `tempo_clima()` · cópia do FACTOS (secção 11) para a app · «sim» à passagem do GPT (v1.3) · portas #189–#192 e `SITE_CHAVE` ·
  EN · repositório público · S31–S33 · as doze notas do GPT. **Próxima sugestão: S37.**

- **2/12/2026 (10h15, hora de Lisboa) · «Lança» · A VERSÃO 9 ESTÁ NO AR EM `novo.montecasabranca.pt` (deploy n.º 33, commit
  `101bcf7`, etiqueta `novo-v9`).** Não havia notas registadas por fazer (as respostas de 2/12 estavam todas na versão). **Antes do
  envio:** a data da versão (2/12) era a do dia; `main` = `101bcf7`, com `site/` igual ao do ensaio a seco n.º 32; «Capturas» n.º 92
  verde para esse commit. **Envio a sério n.º 33** (run 46859222385, 10h15): pré-voos, «Capturas» e sintaxe verdes; a lista do rsync
  igual à do ensaio (`<fcst` em `conteudo.php`, `versao.json`, `assets/css/site.css`, `assets/js/site.js`, `inc/util.php` e
  `partes/nacional2.php`; 126 ficheiros novos; nenhum apagado; 78 620 429 bytes no total, 35,9 MB enviados); `config.php` ficou
  como estava; HTTP 200 à primeira; previsão, conta (`fonte: site`) e médias do tempo (à primeira tentativa) OK; `noindex`,
  `robots.txt` de bloqueio e «Ensaio · versão 9» confirmados; **etiqueta `novo-v9` criada pelo próprio deploy**. **«Verificar o
  site (só lê)», corrida n.º 8** (run 46859493374): página HTTP 200 em 1,4 s (189 474 bytes), «Ensaio · versão 9 · 02/12/2026»,
  `noindex`, `robots.txt` de bloqueio e sem ligações para as plataformas; **as 314 fotografias da página respondem todas** (157,
  cada uma nos dois tamanhos; a 158.ª, `quartos/quarto.jpg`, está no servidor mas a página não a usa); previsão, conta, calendário
  e médias em cerca de 0,4 s cada; o arquivo do Open-Meteo, pedido do GitHub, em 14,6 s e 3,8 s (1 826 dias, sem valores em falta).
  **Registo:** ficha da V9 «Publicada» com a verificação; a V8 esteve no ar de 27/11 a 2/12; `versoes.json` com o commit completo
  (`101bcf7bc0ffd40409b315d48a9fa3bcf57584c8`) e a etiqueta. **A partir daqui qualquer mudança em `site/` é a versão 10:** subir o
  número em `site/versao.json` e abrir a ficha `### V10 · …` (o deploy recusa a V9 com outro conteúdo).
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · 30 real · 31–32 ensaios ·
  **33 real**.
  **Por dizer pelo Diogo (a V9 no iPhone, parte a parte; coluna do REGISTO):** se as faixas andam fluidas com tantas fotografias
  e se a velocidade nova lhe serve · se a régua do fecho não fica com caixas por desenhar · o tempo que a página leva a abrir · a
  Nacional 2 com as duas fotografias, uma por cima da outra · as fotografias grandes inteiras no telemóvel («menos zoom»). **Para
  depois, quando ele quiser:** as fotografias do Instagram para a régua («no fim») · `V1` e `Interior` dos anúncios, que não foram
  vistas. **Em aberto, de antes:** se as datas ficam ao meio no iPhone (V8) · se as frases de «Quem já ficou» deixam de esperar com
  o rato · as sete do Zenfolio de Montemor e as oito de A Quinta que ainda faltam · alta resolução do Rodrigo · versão de 2 400 px ·
  `creditos.md` · a ideia do menu (nota 6a) · ligação de partilha do Google Maps · ligações da ecopista e da N2 · originais das
  quatro frases traduzidas · melhoria de `tempo_clima()` · cópia do FACTOS (secção 11) para a app · «sim» à passagem do GPT (v1.3) ·
  portas #189–#192 e `SITE_CHAVE` · EN · repositório público · S31–S33 · as doze notas do GPT. **Próxima sugestão: S37.**

- **3/12/2026 · O DIOGO VIU A V9 NO IPHONE: OITO NOTAS · VERSÃO 10 EM `main`, POR PUBLICAR (espera o «Lança») · O SITE EM INGLÊS (`/en/`).**
  Na noite de 2 para 3/12 o Diogo mandou oito notas com oito capturas (sem «regista só»: é para fazer). Registo nota a nota, com as
  palavras dele: **`docs/integracao-app/2026-12-03_notas_do_diogo_v9.md`**; capturas em `docs/integracao-app/revisao-2026-12-03/`;
  ficha `### V10` em `docs/versoes/REGISTO.md`. **As oito, e o que ficou:**
  **(1)** «Manter sempre as fotos da piscina na frente. As restantes podem ser random e vêm depois» → em «Por fora», as sete da
  piscina sempre à frente, pela mesma ordem, e as outras seis baralhadas no servidor em cada visita: `conteudo.php` → «Por fora» →
  `'frente' => 7`; `inc/util.php` → `rolo()` (`$op['frente']`, atributo `data-frente` para os testes); `partes/momentos.php` conta o
  `frente` já sem a fotografia grande. Só «Por fora»: a régua do fecho continua toda ao acaso (perguntado ao Diogo).
  **(2)** «Há repetição de foto … Usar a que tem mais dia e sombras e apagar a outra» → na ecopista saiu
  `montemor/ecopista-trincheira.jpg` (apagada de `site/fotos/`, com a `-m`); fica a `ecopista-trincheira-sol.jpg`; 13 fotografias;
  a regra saiu de `demo/ferramentas/fotos/site-albuns.tsv` (comentário); na galeria de origem continua.
  **(3)** «Texto é coxo. Podem ficar até às 18h» → «… A saída é até às 11h. Se ninguém entrar nesse dia, podem ficar até às 18h e
  aproveitar o dia até ao fim.» (`conteudo.php` → `perguntas`; `llms.txt`).
  **(4)** «Texto dos animais … Procura versões anteriores desta pergunta para vermos» → **o texto não mudou**; as seis versões
  que existiram (ChatGPT 24/10 e 17/10, demo r3, Lovable, V1, e a atual desde a V2) e uma hipótese nova («Podem, e vão gostar: há
  campo para correr e sombra para a sesta. Digam-nos só quem vem, para deixarmos tudo combinado.») estão no documento das notas e
  foram ditas ao Diogo; **espera a escolha dele** (a resposta inglesa segue a que ele escolher).
  **(5)** «A galeria perde o menu quando se pede para ver tudo. Deverá manter o menu. Sempre» → com o álbum inteiro aberto a barra de
  baixo fica à vista e por cima (`<html class="com-album">` posto pelo `aoMudarCamadas()`; `.com-album .dock` a 56; `.menu-ecra` e
  `.painel-fundo` a 57; a fotografia em grande a 60), os álbuns trocam-se lá dentro (`#album-ecra-separadores`, cópias dos botões da
  galeria feitas pelo `albuns()`), o menu e o painel abrem por cima, e uma ligação interna fecha o álbum. Lido das duas maneiras
  («menu» = a barra; e os álbuns). A fotografia aberta em grande continua sem barra (dito ao Diogo).
  **(6)** «Primeira linha não deve ser tudo de seguida. Registo vem para linha à parte. O resto mantém» → `contactos.rodape` =
  «Monte Casa Branca · Montemor-o-Novo · Alentejo» e `contactos.rodape_registo` = «Registo {registo}» (segunda linha,
  `.rodape-registo`).
  **(7)** «Cria a versão em inglês para análise. Atenção a traduções de Monte Casa Branca etc. Manter o espírito próximo e fluido …
  introduzir expressões próprias inglesas para ser capturado em LLM onde a busca é em inglês» → **o site em inglês, em `/en/`** (ver
  abaixo).
  **(8)** «A velocidade das fotos está ok quando não mexemos. Quando tocamos com o dedo para andar para o lado, parece que tem
  arrasto e não é tão rápido» → os gestos das faixas refeitos (ver abaixo). A velocidade sozinha não mudou.
  **O INGLÊS (como está feito, para não se desfazer):** português na raiz, inglês em `/en/` (`site/en/index.php`: define
  `MCB_LINGUA = 'en'` e chama o `index.php`). `inc/util.php`: `mcb_lingua()` · `mcb_base()` ('' ou '../', à frente das fotografias, dos
  ficheiros e das portas) · `mcb_conteudo($lingua)` e `mcb_factos($lingua)` (juntam `conteudo.en.php` por cima do `conteudo.php`:
  `'textos'` pelas mesmas chaves, `'momentos'` pelo id, `'albuns'` pelo nome português, `'fotos'` = descrição por ficheiro,
  `'factos'`) · `mcb_ingles()` **devolve o array do inglês, não um sim/não** (para «a página é inglesa?» usa-se `mcb_lingua() ===
  'en'`) · `u('chave')` para os rótulos (`conteudo → 'ui'`). **A estrutura e as fotografias só existem no `conteudo.php`:** uma
  fotografia nova fica nas duas línguas e falta só a descrição inglesa (o `conferir-fotos.php` falha e diz qual); um texto que mude
  em português tem de mudar também no `conteudo.en.php`. O `site.js` recebe os textos, a língua e a base num `<script id="textos">`
  (`conteudo → 'js'`: meses, formato das datas «14 May 2027», dos euros «€1,170», o pedido, o tempo) e pede as portas com
  `lingua=en`; `inc/tarifas.php` (`TEXTOS`, `Tarifas::lingua()`), `api/tarifa.php` e `api/prereserva.php` (`$T`) respondem nas duas
  línguas. Cabeça: `lang`, canónico por língua, `hreflang` pt-PT / en / x-default (→ `/en/`), `og:locale`, JSON-LD com `inLanguage`;
  `sitemap.xml` com as duas; `llms.txt` com um bloco `## English`; o `.htaccess` nega também `conteudo.en.php`. Ligações de língua:
  «EN»/«PT» no canto de cima da capa, no fundo do menu e no rodapé (`a.lingua`). **Como foi escrito:** inglês britânico, sem
  tradução à letra; os nomes não se traduzem (Monte Casa Branca, Montemor-o-Novo, Alentejo, Évora, Ecopista do Montado; «the
  Monte», «the N2»; só Lisboa → Lisbon); capa «A whole house · The Alentejo on your doorstep», cartaz «Outside · No rush · Inside»,
  galeria «Walk around the Monte»; expressões de procura onde cabem («a whole house», «private pool», «sleeps 8», «holiday home»,
  «pet-friendly», «self check-in», «book direct», «1 hour from Lisbon»). As frases de «Quem já ficou» vão marcadas «translated»
  (nove das dez), menos a do Vrbo de janeiro de 2024, que vai com as palavras do hóspede (o original estava transcrito no registo
  da conversa de 15/11); as aspas das frases são da folha de estilos: « » na portuguesa, “ ” na inglesa (`html[lang="en"] .citacao
  blockquote`). **Para a análise do Diogo:** duas folhas em `docs/integracao-app/revisao-2026-12-03/`
  (`1-o-que-mudou-telemovel.jpg`, `2-o-ingles-no-telemovel.jpg`; fazem-se com `folhas.cjs` e `folhas.py` da pasta de trabalho) e
  `docs/conteudos/2026-12-03_ingles_ao_lado_do_portugues.pdf` (15 páginas, 313 linhas
  numeradas: todos os textos lado a lado, com as expressões de procura a negrito, e em anexo as 156 descrições das fotografias;
  gera-se com `php demo/ferramentas/site/ingles_lado_a_lado.php > folha.html` e `node demo/ferramentas/site/ingles_pdf.cjs
  folha.html saída.pdf`; **refazer sempre que um texto mude**) e as capturas `docs/versoes/v10/en/`. Nos dados para os motores de
  busca da página portuguesa entraram «Animais de companhia bem-vindos» e «Entrada autónoma, sem receção» (factos ✓; a inglesa já
  os tinha). **Nota para as portas da app (#190–#192):** a página inglesa pede `lingua=en`; a porta da tarifa tem de aceitar a
  língua, ou o site traduz as regras e os avisos que ela devolver.
  **OS GESTOS DAS FAIXAS (nota 8; `site.js`, bloco «Rolos»).** Causas no iPhone: (a) o dedo era seguido por acontecimentos de
  ponteiro com `touch-action: pan-y`; quando o polegar foge para cima ou para baixo o Safari toma o gesto por rolagem e manda
  `pointercancel`: a faixa largava-se a meio; (b) o balanço era curto (velocidade dos dois últimos instantes, perdida em cerca de
  0,25 s, com `setInterval`). **Agora:** o dedo trata-se por **acontecimentos de toque** (`touchstart` passivo; `touchmove` não
  passivo no `.rolo`): decide-se aos 6 px; mais para o lado do que para cima ou para baixo (45 graus, a regra dos carrosséis) →
  `'leva'` e cada `touchmove` leva `preventDefault()`; senão `'pagina'` e não se toca em nada. O rato e a caneta continuam por
  ponteiro (`comToques = 'ontouchstart' in window`; os ponteiros do tipo «touch» ignoram-se quando há toques). Enquanto a faixa
  está **«na mão»** (segura, levada ou a deslizar) a animação é cancelada e a posição escreve-se na pista em píxeis
  (`porNaMao()`/`escrever()`); `devolver()` repõe a animação no sítio exato (`a.play(); a.currentTime = …`). O balanço (`lancar()`):
  velocidade média dos últimos 100 ms, aproximação exponencial à velocidade natural com `TAU = 500` ms (a da rolagem do iPhone),
  `VMAX = 6` px/ms, de quadro em quadro (`proximoQuadro` = `requestAnimationFrame`). **É o único sítio do `site.js` com
  `requestAnimationFrame`:** a regra da bateria tira a linha `var proximoQuadro = …` e continua a proibir a palavra no resto. Um
  toque que pára a faixa a deslizar não abre a fotografia (`r.cortou`).
  **Testes novos ou mudados:** `captura-site.cjs` (ordem de «Por fora» em três visitas; rodapé; álbum inteiro com a barra, os
  álbuns e o menu por cima; dedos a sério: para o lado com o polegar a fugir 60 px, em diagonal para cima, a meio do balanço; rato:
  depois de largar volta à velocidade) · `geometria.cjs` (o «dedo» fabricado passa a ser de toques: acontecimentos simples com
  `touches`/`changedTouches`; 180 px colada ao dedo, 10 de 10 movimentos prevenidos, balanço ≥ 60 px em 0,3 s, para baixo nenhum
  prevenido; no computador o mesmo com o rato; **depois de largar lê a posição de quadro em quadro durante 4,8 s**: a faixa nunca
  pode andar para trás nem dar um salto quando a animação volta a mandar, `recuo ≥ −2` e `salto ≤ 10` px) · **`ingles.cjs`** (novo,
  nos motores de `MOTORES`: `/en/` sem erros nem ficheiros em falta, sem português à vista, nomes por traduzir, conta, tempo e
  pedido em inglês, JSON-LD, ligações entre línguas, aspas de cada língua, onze larguras) · `conferir-fotos.php` (o `frente`; a
  descrição inglesa de cada fotografia; textos compridos iguais nas duas línguas)
  · `testar-site.sh` (a regra do balanço; «podem ficar até às 18h»; o registo em linha própria; `/en/` com e sem ensaio; a conta
  em inglês) · `versao/fotografar.sh` e `.cjs` (fotografam também `/en/` para `v<N>/en/` e o álbum inteiro) · `deploy-site.yml` e
  `verificar-site.yml` (conferem `/en/` e que `conteudo.en.php` não se serve).
  **O que não se consegue ver daqui:** um iPhone a sério; a nota 8 só se prova no telemóvel do Diogo depois do «Lança».
  **No GitHub:** commit `6f0dfe1` (a versão 10). «Capturas» n.º 94 **verde à segunda tentativa** (Chromium e WebKit): na primeira,
  a instalação dos browsers ficou presa 28 minutos (o `apt` da máquina do GitHub pendurado numa ligação a `archive.ubuntu.com`) e o
  passo foi cortado pelo limite, sem os testes correrem; relançada (`gh api -X POST …/actions/runs/<id>/rerun-failed-jobs`),
  instalou em 50 s e os testes passaram em 13 minutos. No WebKit: a faixa colada ao dedo (180 px), 10 de 10 movimentos prevenidos,
  balanço de 268 px, **nenhum recuo nem salto em 297 quadros** ao devolver a faixa à animação; a página inglesa sem falhas.
  **Ensaio a seco do deploy n.º 34** (run 47021924675, `6f0dfe1`), lido de ponta a ponta: versão 10 nova em «novo»; `<fcst` em 19
  ficheiros (`.htaccess`, `conteudo.php`, `index.php`, `llms.txt`, `sitemap.xml`, `versao.json`, `api/prereserva.php`,
  `api/tarifa.php`, `assets/css/site.css`, `assets/js/site.js`, `inc/tarifas.php`, `inc/util.php` e sete partes: `avaliacoes`,
  `contactos`, `dock`, `galeria`, `inicio`, `momentos`, `nacional2`); entram `conteudo.en.php` e `en/index.php`; saem as duas
  fotografias da trincheira da ecopista; 77 486 075 bytes, igual ao byte à pasta `site/` (355 ficheiros); nada enviado. **O envio a
  sério (será o n.º 35) espera o «Lança».** O commit que junta este parágrafo só mexe no registo, na memória e no `capturas.yml`:
  `site/` fica igual ao do ensaio n.º 34. **`capturas.yml`, a instalação dos browsers com limites novos:** cada ligação do `apt` com
  25 s e quatro tentativas, só por IPv4 (`/etc/apt/apt.conf.d/99-limites-do-site`); primeira tentativa 6 minutos, a segunda 9, já
  com o espelho principal do Ubuntu escrito em `/etc/apt/apt-mirrors.txt` (é daí que a máquina do GitHub lê os espelhos; a troca
  antiga, no `ubuntu.sources`, não mudava nada); o passo falha aos 17 minutos (eram 28) e relança-se a corrida.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · 30 real · 31–32 ensaios ·
  33 real · 34 ensaio.
  **No dia do «Lança»:** acertar a data da versão 10 se já não for 3/12 (`site/versao.json`, o título da ficha `### V10 · …`,
  `versoes.json`, e refazer as capturas do rodapé em `docs/versoes/v10/` e `v10/en/`) · «Capturas» verde do commit que estiver em
  `main` · envio a sério para `novo.` · ler o registo · «Verificar o site (só lê)» (confere também `/en/`) · escrever na ficha e em
  `versoes.json` a data, o n.º do deploy, o commit completo e a etiqueta `novo-v10` (a V9 passa a «esteve no ar de 2/12 a …») ·
  pedir ao Diogo o iPhone: o dedo nas faixas, a piscina à frente, o álbum com a barra, e a página `novo.montecasabranca.pt/en/`.
  **Lições:** (a) antes de dar um teste novo por certo, correr o guião isolado contra o servidor local (a bateria inteira leva um
  quarto de hora e falhou primeiro numa verificação mal escrita: o `hreflang` sai do `SITE_URL` do `config.php`, não do cabeçalho
  `Host`); (b) os originais das avaliações que o Diogo enviou em capturas a 15/11 estão transcritos no registo da conversa
  (`.jsonl` da sessão): procura-se lá antes de lhe pedir outra vez; (c) num cenário com dedos a sério, a posição lê-se com o dedo
  ainda no ecrã (depois de largar a faixa desliza) e espera-se o fim do balanço (3,5 s) antes do passo seguinte; (d) achado de
  passagem: o projeto do Lovable tem uma edição de 1/11, 20h51 UTC («Adicionou régua de fotos e álbuns», `c3702ee`), que não estava
  registada; não foi usada; (e) os campos de data do browser escrevem-se na língua do próprio browser, não na da página: nas
  capturas saíam à americana («01/15/2027»); o `versao/fotografar.cjs` passa a lançar o Chromium com `--lang=pt-PT` ou `en-GB`
  (num telemóvel a sério seguem a região do aparelho); (f) as aspas das frases estavam na folha de estilos (`content`), não no
  texto: uma procura por ««» no PHP e no JavaScript não as encontra; (g) quando o «Capturas» falha na instalação dos browsers, não
  é do site: lê-se o registo do passo (`gh api repos/…/actions/jobs/<id>/logs`) e relança-se.
  **Por dizer pelo Diogo:** «Lança» da V10 · a resposta dos animais (nota 4) · o que muda no inglês (pelo PDF) · se a piscina vai
  à frente também na régua do fecho · os originais em inglês das frases do Airbnb, se os tiver. **Para depois, quando ele
  quiser:** as fotografias do Instagram para a régua · `V1` e `Interior` dos anúncios. **Em aberto, de antes:** se as datas ficam
  ao meio no iPhone (V8) · se as frases de «Quem já ficou» deixam de esperar com o rato · as sete do Zenfolio de Montemor e as oito
  de A Quinta que ainda faltam · alta resolução do Rodrigo · versão de 2 400 px · `creditos.md` · a ideia do menu (nota 6a) ·
  ligação de partilha do Google Maps · ligações da ecopista e da N2 · melhoria de `tempo_clima()` · cópia do FACTOS (secção 11)
  para a app · «sim» à passagem do GPT (v1.3, que passa a ter de dizer também «PT e EN») · portas #189–#192 e `SITE_CHAVE` ·
  repositório público · S31–S33 · as doze notas do GPT. **Próxima sugestão: S37.**

- **3/12/2026 (09h17, hora de Lisboa) · «1. Opção c para os animais. 2. Sim também. 3. Lanca» · A VERSÃO 10 ESTÁ NO AR EM
  `novo.montecasabranca.pt`, EM PORTUGUÊS E EM INGLÊS (`/en/`) (deploy n.º 36, commit `1ffdb52`, etiqueta `novo-v10`).**
  Respostas do Diogo, de manhã, às três perguntas que o rascunho da versão 10 deixava: a resposta dos animais, a piscina na
  régua do fecho e o envio («Lanca» = «Lança»).
  **(1) Animais: a opção C** (a do ChatGPT de 24/10): «Os animais de companhia são bem-vindos. Falem com o Diogo antes da estadia
  para combinar os pormenores.»; em inglês, «Pets are welcome: the house is pet-friendly. Talk to Diogo before your stay to sort
  out the details.» (`conteudo.php` e `conteudo.en.php` → `perguntas`; vai também no `FAQPage`). **A pergunta ficou a que estava**
  («Os animais também podem vir?»); a que vinha com a resposta C era «Podemos levar os nossos animais?»: dito ao Diogo, troca-se
  se ele preferir.
  **(2) A piscina à frente também na régua do fecho** («Sim também»): `conteudo.php` → `'regua' → 'frente' => 5`: as cinco em que
  se vê a piscina abrem sempre a fila, do dia para a noite (`exterior/casa-piscina-relvado` · `piscina-chapeu-cao` ·
  `casa-tronco-oliveira` · `piscina-vista-do-alpendre` · `piscina-noite`), e as outras 31 continuam ao acaso em cada visita.
  `inc/util.php`: em `rolo()`, com `frente`, só as de trás se baralham, mesmo com `acaso`; `fila()` passa o `frente`;
  `partes/regua.php`. Escolha minha, dita ao Diogo: quais são «as da piscina» na régua e a ordem delas.
  **(3) Testes e documentos:** `conferir-fotos.php` confere o `frente` da régua; `captura-site.cjs` confere, em duas visitas, que
  as da frente são as mesmas e as outras mudam de ordem; PDF «inglês ao lado do português» refeito (a resposta dos animais é a
  linha 61); capturas `docs/versoes/v10/` e `v10/en/` refeitas. As duas folhas de `revisao-2026-12-03/` mostram o rascunho de
  antes destas respostas.
  **(4) O envio.** Bateria local verde → commit `1ffdb52` → «Capturas» n.º 96 verde à primeira (Chromium e WebKit) → **ensaio a
  seco n.º 35** (run 47074197574), lido de ponta a ponta: versão 10 nova em «novo»; mudam de conteúdo 20 ficheiros (os 19 do
  ensaio n.º 34 e `partes/regua.php`), entram `conteudo.en.php` e `en/index.php`, saem as duas fotografias da trincheira da
  ecopista; 77 487 289 bytes, igual ao byte à pasta `site/` → **envio a sério n.º 36** (run 47074431096), às 09h17: lista do
  rsync igual à do ensaio; `config.php` ficou como estava; HTTP 200 à primeira; previsão, conta (`fonte: site`) e médias do tempo
  (à primeira tentativa) OK; `/en/` responde em inglês; `conteudo.en.php` não se serve (HTTP 403); `noindex` nas duas páginas,
  `robots.txt` de bloqueio e «Ensaio · versão 10» confirmados; **etiqueta `novo-v10` criada pelo próprio deploy**.
  **(5) «Verificar o site (só lê)», corrida n.º 9** (run 47074625431): página portuguesa HTTP 200 em 0,75 s (192 464 bytes),
  «Ensaio · versão 10 · 03/12/2026»; página inglesa em 0,76 s (196 926 bytes), em inglês, as duas a apontarem uma para a outra
  (`hreflang`); `noindex`, `robots.txt` de bloqueio e sem ligações para as plataformas nas duas; `conteudo.php` e
  `conteudo.en.php` não se servem (403); a conta responde em inglês à página inglesa («Check-in from 4 pm», «Check-out by 11
  am»); **as 312 fotografias da página respondem todas** (156, cada uma nos dois tamanhos); previsão, conta, calendário e médias
  em cerca de 0,3 s cada; o arquivo do Open-Meteo, pedido do GitHub, em 0,8 s e 0,65 s (1 826 dias, sem valores em falta).
  **(6) Registo.** Ficha da V10 «Publicada» com a verificação; a V9 esteve no ar de 2/12 a 3/12; `versoes.json` com o commit
  completo (`1ffdb52741d511f943dac0ab73b6ad868ed2ec8c`) e a etiqueta; documento das notas atualizado. **A partir daqui qualquer
  mudança em `site/` é a versão 11:** subir o número em `site/versao.json` e abrir a ficha `### V11 · …` (o deploy recusa a V10
  com outro conteúdo); **um texto que mude muda nas duas línguas** (`conteudo.php` e `conteudo.en.php`) e refaz-se o PDF.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · 30 real · 31–32 ensaios ·
  33 real · 34–35 ensaios · **36 real**.
  **Lições:** (a) um guião de edição que procura uma linha pelo texto pode encontrá-la duas vezes (a mesma fotografia está na
  régua e num álbum, com outra indentação): ancorar com a quebra de linha e a indentação, e não deixar um guião a meio (a parte
  que já correu deixa de bater à segunda); (b) um comando que começa por um `sleep` comprido seguido de outros é recusado pela
  sessão: esperar com os guiões de espera (`esperar_capturas.py`, `esperar_wf.py`) ou com um ciclo `until`; (c) o GitHub avisa que
  as ações em Node.js 20 estão descontinuadas (`actions/checkout@v4` corre forçado em Node.js 24): hoje não muda nada; na próxima
  mexida nos workflows, passar para a versão do `checkout` que já corre em Node.js 24.
  **Por dizer pelo Diogo:** o que achou da V10 no iPhone, parte a parte (coluna do REGISTO): se o dedo leva as faixas sem
  arrasto, a piscina à frente em «Por fora» e na régua do fecho, o álbum inteiro com a barra, a ecopista sem a repetida, o
  rodapé, a resposta dos animais e a página inglesa (`novo.montecasabranca.pt/en/`) · o que muda no inglês (pelo PDF, pelo
  número da linha) · se prefere a pergunta «Podemos levar os nossos animais?» · os originais em inglês das frases do Airbnb, se
  os tiver. **Para depois, quando ele quiser:** as fotografias do Instagram para a régua · `V1` e `Interior` dos anúncios.
  **Em aberto, de antes:** se as datas ficam ao meio no iPhone (V8) · se as frases de «Quem já ficou» deixam de esperar com o
  rato · as sete do Zenfolio de Montemor e as oito de A Quinta que ainda faltam · alta resolução do Rodrigo · versão de 2 400 px ·
  `creditos.md` · a ideia do menu (nota 6a) · ligação de partilha do Google Maps · ligações da ecopista e da N2 · melhoria de
  `tempo_clima()` · cópia do FACTOS (secção 11) para a app · «sim» à passagem do GPT (v1.3, com «PT e EN») · portas #189–#192 e
  `SITE_CHAVE` (a página inglesa pede `lingua=en`) · repositório público · S31–S33 · as doze notas do GPT.
  **Próxima sugestão: S37.**

- **6/12/2026 (20h09, hora de Lisboa) · O DIOGO VIU A V10 NO IPHONE: TRÊS NOTAS · «Estão todas. Vamos avançar com a versão final em
  pt e deixar inglês como está agora. Lanca» · A VERSÃO 11 ESTÁ NO AR EM `novo.montecasabranca.pt` (deploy n.º 38, commit `577a603`,
  etiqueta `novo-v11`).**
  **(0) Antes das notas:** «Onde é que ficámos no site?» → respondido em poucas linhas (a V10 no ar desde 3/12, em português e em
  inglês; à espera do olho dele no iPhone e do que muda no inglês).
  **(1) As três notas, com as palavras dele** (registo completo em `docs/integracao-app/2026-12-06_notas_do_diogo_v10.md`; as quatro
  capturas dele e as duas folhas de opções em `docs/integracao-app/revisao-2026-12-06/`):
  · **«Por dentro»:** «A foto com os sofás e a outra têm de fazer parte das 2 primeiras que aparecem sempre no separador por dentro.
  Terão de ser as primeiras. Retira de outras zonas se estiver em duplicado. Ou seja, o que fizemos com as da piscina fazemos com
  esta agora. Não faças nada que tenho mais mensagens para passar antes de trabalhares» → nada foi tocado até ele dizer «Estão
  todas»; só lhe foi dita a leitura (a dos sofás = `interior/sala-mesa.jpg`, que estava na faixa do fecho; «a outra» =
  `interior/salao-tecto-madeira.jpg`, a bancada da cozinha por baixo das vigas, que já era a primeira de «Por dentro»; as restantes
  ao acaso; «outras zonas» = as outras faixas de destaque, não a galeria). Não corrigiu.
  · **«Sem pressa»:** «A foto grande do sem pressa está muito parecida com a foto grande do por fora. Que outras sugestões tens
  aqui?» (a captura que veio com a mensagem mostrava a fotografia grande de «Por dentro»; vale o que ele escreveu). Mostradas
  quatro opções, montadas na página a sério ao lado da de «Por fora», no telemóvel e no computador: A a mesa posta ao pôr do sol ·
  B os dois copos à sombra do alpendre (a minha escolha) · C a mesa vista da porta · D os sofás do alpendre ao anoitecer. **Ele
  escolheu a A**: rodeou-a a vermelho e escreveu «Está» (= «Esta»).
  · **Animais:** «A pergunta sobre animais passa para podemos levar os nossos animais?» (era a pergunta que ficara em aberto a 3/12).
  **(2) A versão 11 (só conteúdo; o código da página é o da V10).** `site/conteudo.php`: «Por dentro» com `'frente' => 2` (a dos
  sofás e a da bancada sempre à frente, por esta ordem; as outras onze ao acaso em cada visita; 13 ao todo) · a dos sofás saiu da
  `regua`, que fica com 35 (as cinco da piscina à frente e 30 ao acaso) · «Sem pressa» com `banda` =
  `exterior/alpendre-por-do-sol.jpg`; essa fotografia saiu da faixa do capítulo, que fica com dez e abre com
  `exterior/alpendre.jpg` (os dois copos; escolha minha, dita ao Diogo); a fotografia grande que lá estava
  (`exterior/alpendre-pinheiro.jpg`) fica só na galeria · `perguntas`: «Podemos levar os nossos animais?», com a resposta C de
  3/12. `site/versao.json` = 11 (6/12/2026). **«Deixar inglês como está agora»: `site/conteudo.en.php` não foi tocado** (a pergunta
  já era «Can we bring our pets?»; as fotografias são comuns às duas línguas, por isso a página inglesa acompanha-as).
  **(3) Testes e documentos.** `captura-site.cjs`: em três visitas, as duas primeiras de «Por dentro» são sempre a dos sofás e a
  da bancada, as outras mudam de ordem, e a dos sofás já não está na fila do fecho · `testar-site.sh`, bloco «versão 11»: a
  pergunta nova (e não a antiga), a resposta C, a pergunta inglesa e as fotografias grandes de «Sem pressa» e de «Por fora» ·
  bateria local verde · capturas `docs/versoes/v11/` e `v11/en/` · PDF «inglês ao lado do português» refeito (a pergunta é a
  linha 60) · `site/LEIA-ME.md` (o `'frente'` dos três sítios).
  **(4) O envio.** Commit `577a603` → «Capturas» n.º 98 verde à primeira (Chromium e WebKit) → **ensaio a seco n.º 37** (run
  47695655978), lido de ponta a ponta: versão 11 nova em «novo»; mudam de conteúdo só `conteudo.php` e `versao.json`; os outros 353
  ficheiros só pela data; nada entra nem sai; 77 488 695 bytes, igual ao byte à pasta `site/` → **envio a sério n.º 38** (run
  47695744149), às 20h09: lista igual à do ensaio; `config.php` ficou como estava; HTTP 200 à primeira; previsão, conta
  (`fonte: site`) e médias do tempo (à primeira tentativa) OK; `/en/` responde em inglês; `conteudo.en.php` não se serve (HTTP
  403); `noindex` nas duas páginas, `robots.txt` de bloqueio e «Ensaio · versão 11» confirmados; **etiqueta `novo-v11` criada pelo
  próprio deploy**. **«Verificar o site (só lê)», corrida n.º 10** (run 47695864225): página portuguesa HTTP 200 em 1,06 s
  (191 986 bytes), «Ensaio · versão 11 · 06/12/2026»; página inglesa em 0,67 s (196 471 bytes), as duas a apontarem uma para a
  outra; sem ligações para as plataformas; **as 312 fotografias da página respondem todas**; previsão, conta, calendário e médias
  em cerca de 0,3 s cada; o arquivo do Open-Meteo, pedido do GitHub, em 0,6 s (1 826 dias, sem valores em falta).
  **(5) Registo.** Ficha da V11 «Publicada» com a verificação; a V10 esteve no ar de 3/12 a 6/12; `versoes.json` com o commit
  completo (`577a603f141c27dc1ec3c79da5586f72338f20e6`) e a etiqueta. **A partir daqui qualquer mudança em `site/` é a versão 12:**
  subir o número em `site/versao.json` e abrir a ficha `### V12 · …` (o deploy recusa a V11 com outro conteúdo); um texto que mude
  muda nas duas línguas, a não ser que o Diogo diga, como desta vez, para deixar o inglês.
  **(6) «Versão final» e «Lança»: lido como sempre, o ensaio.** Nada foi para `montecasabranca.pt`, que continua a abrir o
  Linktree; dito ao Diogo numa linha, para ele corrigir se queria outra coisa. Para o endereço a sério falta decidir e fazer: o
  calendário a sério (porta #189 na app; hoje o ensaio mostra períodos ocupados inventados) e os pedidos a entrarem na app (porta
  #191 e `SITE_CHAVE`; hoje chegam por email ao `geral@`), a pasta da raiz no workflow (`/www`, a confirmar no servidor), o
  go/no-go do Linktree, e a autoria das fotografias no `creditos.md`.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · 30 real · 31–32 ensaios ·
  33 real · 34–35 ensaios · 36 real · 37 ensaio · **38 real**.
  **Lições:** (a) uma captura que vem com uma nota pode mostrar outra parte da página: vale o que ele escreve, e diz-se numa linha
  o que se percebeu; (b) para mostrar opções de fotografia «na página a sério» monta-se uma cópia do site na pasta de trabalho, com
  a fotografia trocada pelo endereço (`?b=`), nunca no repositório; antes de fotografar esconde-se a pílula de descer, e o
  recorte acaba no fim de uma linha de texto; (c) um `cd` dentro de um comando fica para os seguintes: começar cada comando por
  `cd /home/user/site-montecasabranca` ou usar caminhos inteiros; (d) uma espera de mais de dez minutos numa só chamada é cortada
  pela sessão: esperar por uma corrida do GitHub com um ciclo `until` sobre `gh api …/actions/runs/<id> --jq .status`, com o limite
  da chamada abaixo dos dez minutos, ou com os guiões de espera em segundo plano; (e) o `ler_deploy.py` não mostra a linha «o
  ensaio mostra «versão N»»: procura-se no registo com o `grep`.
  **Por dizer pelo Diogo:** o que achou da V11 no iPhone (as duas à frente em «Por dentro», a fotografia grande de «Sem pressa», a
  pergunta dos animais) · se a fotografia grande de «Por dentro» e a dos sofás logo por baixo lhe parecem a mesma sala repetida ·
  se «versão final» queria dizer passar para `montecasabranca.pt`, e quando · o que muda no inglês (pelo PDF, pelo número da
  linha), quando quiser · o que achou da V10 que ainda não disse (o dedo nas faixas, o álbum inteiro com a barra, a página
  inglesa) · os originais em inglês das frases do Airbnb, se os tiver. **Para depois, quando ele quiser:** as fotografias do
  Instagram para a régua · `V1` e `Interior` dos anúncios. **Em aberto, de antes:** se as datas ficam ao meio no iPhone (V8) · se
  as frases de «Quem já ficou» deixam de esperar com o rato · as sete do Zenfolio de Montemor e as oito de A Quinta que ainda
  faltam · alta resolução do Rodrigo · versão de 2 400 px · `creditos.md` · a ideia do menu (nota 6a) · ligação de partilha do
  Google Maps · ligações da ecopista e da N2 · melhoria de `tempo_clima()` · cópia do FACTOS (secção 11) para a app · «sim» à
  passagem do GPT (v1.3, com «PT e EN») · portas #189–#192 e `SITE_CHAVE` (a página inglesa pede `lingua=en`) · repositório
  público · S31–S33 · as doze notas do GPT · passar o `actions/checkout` para a versão que corre em Node.js 24, na próxima mexida
  nos workflows. **Próxima sugestão: S37.**

- **6/12/2026 (noite, 20h20–21h30, hora de Lisboa) · «O QUE É QUE FALTA DECIDIR PARA ENTRAR EM LIVE?» · O INGLÊS EM WORD · AS MENSAGENS
  A CAÍREM NA APP · A PARTE TÉCNICA DO LIVE COMEÇADA · nada foi enviado para o servidor (o ensaio continua na V11; o endereço a sério
  continua a abrir o Linktree).**
  **(0) As palavras do Diogo**, depois de ver que a V11 estava no ar: «O que é que falta decidir para entrar em live? Vamos para o
  live com o inglês como está. Entretanto tratamos dessa parte e fazemos um upgrade na versão live. Emite o teu pdf do inglês com um
  word para trabalho direto nessas mensagens. Sobre o site e as mensagens, as de por email que sejam para o email mas têm de ir
  direto à app para que o dvm possa preparar a resposta e enviar. Essa tem de ser um upgrade a fazer. Não terei tempo para uma
  resposta email nem quero perder as hipóteses de resposta. O mesmo para as mensagens no formulário do site. E o mesmo para as
  mensagens de WhatsApp. Começa a preparar a parte técnica para ficar live».
  **Decidido por ele:** o site vai para o endereço a sério **com o inglês como está** (a revisão do inglês entra depois, como
  melhoria); as mensagens de quem quer vir (formulário, email, WhatsApp) **têm de cair na app para o DVM preparar e enviar a
  resposta**, como melhoria a fazer; a parte técnica do live começa já.
  **(1) O inglês em Word (feito e enviado).** `docs/conteudos/2026-12-03_ingles_ao_lado_do_portugues.docx` (24 páginas, A4
  deitado; n.º · onde · português · «English · escreve aqui por cima» · notas; as 313 linhas com os **mesmos números do PDF**; as
  expressões de procura a negrito; cada coluna com a sua língua, para o corretor do Word) e o PDF do mesmo nome (o de 6/12, versão
  11), enviados na conversa. `…linhas.json` ao lado: as linhas tal como saíram nesse dia, que são a base da comparação. **Como se
  refaz:** `php demo/ferramentas/site/ingles_lado_a_lado.php --json > linhas.json` → `node demo/ferramentas/site/ingles_word.cjs
  linhas.json saída.docx` (pacote `docx` do npm, que está na máquina da sessão) → `zip -d saída.docx '*/'`. **Quando o Word
  voltar:** `python3 demo/ferramentas/site/ingles_do_word.py <devolvido.docx> docs/conteudos/…linhas.json` diz o inglês que mudou,
  o português que mudou e as notas, linha a linha, com a «chave» do texto quando a linha é um texto só (lê as alterações registadas
  como ficam depois de aceites; recusa um ficheiro com DOCTYPE); aplicar é à mão, em `conteudo.en.php` (e em `conteudo.php` se o
  português mudar), mostrar-lhe antes de publicar, e refazer o PDF e o Word. Provado com um Word alterado de propósito (texto por
  cima, parágrafo novo, alteração registada, nota, português).
  **(2) As mensagens a caírem na app:** registo em `docs/integracao-app/2026-12-06_mensagens_para_a_app.md` (as palavras dele, o que
  existe, o desenho por canal, a ordem, o que é preciso dele). Formulário → porta #191 (aviso no telemóvel) e o DVM a preparar logo
  a resposta; email → a leitura da caixa `geral@` de hora a hora e «responder a este email» com o «sim»; WhatsApp → a ligação
  oficial da Meta (fase 4 do DVM, `#92`), que pede estudo e decisão; até lá, captura de ecrã no clipe do DVM. **É trabalho na
  app (temas APP e AGENTE): esta sessão só lê a app.** O recado está por copiar para `appmontecasabranca/CLAUDE.md`, secção 10, na
  primeira sessão que lá possa escrever. Juntar a app com escrita abre um pedido de autorização ao Diogo: **explicar antes, em
  linguagem simples** (regra de 12/11).
  **(3) O que a preparação mostrou (três factos).** Tudo em `docs/integracao-app/2026-12-06_live_o_que_falta.md`.
  · **O endereço a sério aponta para outra máquina.** `montecasabranca.pt` e `www.` (um CNAME para o primeiro) → `81.88.53.38`
  (`lhwp3288.webapps.net`, a máquina antiga da Amen): é lá que está o salto para `linktr.ee/monte_casa_branca` (só na entrada; o
  resto dá 404), com certificado válido para os dois nomes até 28/1/2027. `novo.` e `app.` → `213.158.93.89` (a máquina do
  alojamento, team.blue). Esta **já conhece** o endereço a sério e o `www`: pedida por esses nomes, responde com a página de espera
  do painel («Website Coming Soon»), passa o `http` a `https` sozinha, e **não tem certificado** para eles (mostra o da própria
  máquina). O DNS é da Amen (`ns1/ns2.amenworld.com`) e guarda-se 15 minutos (900 s). **O live é, portanto: pôr o site na pasta da
  raiz (o público não vê nada), verificá-lo nessa máquina, o Diogo mudar o registo do endereço no painel da Amen e mandar emitir o
  certificado; desfaz-se repondo o número antigo.**
  · **Um pedido de datas sem a app** (`site/api/prereserva.php`): quem pede lê «Anotámos o pedido para …, mas não foi possível
  registá-lo na agenda»; o pedido fica em `cache/pedidos.log` e segue um email por `mail()` em nome de `site@…` para o `geral@`,
  **que nunca foi posto à prova**. Serve para o ensaio, não para o site a sério: daí a recomendação de ligar a app antes do live.
  · **O correio do domínio:** `MX mail-pt.securemail.pro`; `v=spf1 include:spf.webapps.net ~all`; `DMARC p=none`. Mudar o endereço
  do site não mexe no correio. Certificados lidos a 6/12: ensaio até 6/2/2027; **app até 7/1/2027** (31 dias; o alojamento renova
  sozinho: voltar a ler com a sonda a meio de dezembro).
  **(4) O que ficou preparado em `main` (sem enviar nada; `site/` não mudou, a versão continua a 11).**
  · **`deploy-site.yml`, destino «raiz»:** pasta por omissão `/data/sites/web/montecasabrancapt/www` (a variável `SITE_PATH_RAIZ`
  passa a opcional); **um envio a sério para a raiz só corre com `confirmar_raiz` = `montecasabranca.pt`** (é o «Lança» do endereço
  a sério, à parte do «Lança» do ensaio: só com palavras dele que digam o endereço a sério); travões novos (não pode ser um
  subsite, nem a pasta-mãe do alojamento, nem ter uma app lá dentro até três níveis); **no cimo da pasta nada se apaga** (regra
  `--filter='P /*'`; dentro das pastas do site o `--delete` continua); `.well-known/` fora do rsync nos dois destinos; passo novo
  que prova as regras do rsync numa pasta de ensaio antes de cada envio; passo «Guardar o que lá está» no primeiro envio a sério
  (copia os ficheiros do cimo da pasta para `cache/antes-do-site-<data>/`, com «.guardado» no fim do nome); a lista da pasta da
  raiz escreve-se **sem nomes** (o repositório é público); o calendário de exemplo nunca vai para a raiz; depois do envio, se o
  endereço ainda apontar para a máquina antiga, a verificação pergunta diretamente à máquina do alojamento (um `~/.curlrc` com
  `resolve` e `insecure`).
  · **`verificar-site.yml`:** passo só da raiz (sem `noindex`, `robots.txt` com o sitemap, `sitemap.xml` e `llms.txt`, endereço
  canónico, sem a linha do ensaio, calendário que não é de exemplo, e onde vão parar o `http` e o `www`), validade do certificado
  nos dois destinos, e o campo **`maquina`** (um IP): todos os pedidos da corrida vão diretamente a essa máquina, para ver o site a
  sério antes de o DNS mudar.
  · **`sonda-dominio.yml`** (novo, manual, só lê): DNS, cabeçalhos, certificados, correio, o que responde a máquina do alojamento
  pelo endereço a sério, e os tempos do DNS. Corridas n.º 1 e 2.
  · **Provado na máquina da sessão:** os passos do workflow extraídos do YAML e corridos contra uma pasta falsa com um falso `ssh`
  (os travões param nos três casos errados; a confirmação é pedida; a cópia fica feita; um envio completo não apaga nada do cimo
  da pasta; um segundo envio com uma fotografia a menos tira só essa fotografia).
  **(5) Ensaio a seco para a raiz: deploy n.º 39** (run 47701278716, `017fcb6`, «Capturas» n.º 101 verde), lido: a pasta existe e
  passa os travões; **tem uma só coisa, `index.html`, 691 bytes, de 5/8/2026** (a página de espera do painel); entrariam os 355
  ficheiros do site em 15 pastas, 77 488 695 bytes; nada seria apagado nem alterado; a versão 11 é nova na raiz (a etiqueta
  `raiz-v11` nasceria no envio a sério). **Nada foi enviado.**
  **(6) O que falta o Diogo decidir** (dito na conversa, com a recomendação): **D1** ligar o site à app antes do live (portas #189,
  #190 e #191; recomendado: sim; precisa do «sim» dele para o trabalho na app a partir desta conversa e do «Lança» da app) · **D2** o
  Linktree deixa de abrir no endereço (continua em `linktr.ee/monte_casa_branca`) · **D3** letra pequena legal (NIF 516499769 ✓ no
  rodapé, linha de privacidade ao pé do pedido, ligação para o Livro de Reclamações; a confirmar com o contabilista) · **D4**
  confirmação escrita de que pode usar as fotografias (`creditos.md`) · **D5** repositório outra vez privado · **D6** o dia e a
  hora de mudar o endereço (uma noite de semana: até o certificado sair, uns minutos de aviso do browser).
  **(7) A versão 12, quando vier (só preparação; por fazer):** `www.` → sem `www` no `.htaccess`; tipos de letra servidos pelo
  próprio site (hoje vêm do Google Fonts: Playfair Display e Source Sans 3); com o «sim» ao D3, as três linhas legais. Faz-se
  junta com o que ele responder, para ser uma só versão.
  **No GitHub:** `f580622` (o Word e as ferramentas) · `aae9027` (o envio para a raiz, a verificação e a sonda) · `017fcb6` (a
  sonda pergunta à máquina do alojamento); «Capturas» n.º 100 e 101 verdes; o commit deste registo traz também o campo `maquina` e
  a verificação de depois do envio pela máquina do alojamento.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · 30 real · 31–32 ensaios ·
  33 real · 34–35 ensaios · 36 real · 37 ensaio · 38 real · **39 ensaio a seco para a raiz**.
  **Regras que ficam:** (a) «Lança» sem mais é o ensaio; o endereço a sério pede palavras dele que o digam e o campo
  `confirmar_raiz`; (b) antes de mudar o DNS, o site a sério verifica-se com `maquina` = o IP de `novo.`; (c) nada de nomes de
  ficheiros da pasta da raiz em registos públicos; (d) o trabalho na app pede o «sim» dele e as regras da app; (e) o que é legal
  (privacidade, Livro de Reclamações) propõe-se e ele confirma com quem o aconselha.
  **Lições de ferramenta:** o `rsync` instala-se na máquina da sessão com `apt-get update` e depois `apt-get install -y rsync` (sem
  o `update` não o encontra); para ensaiar aqui um passo que fala com o servidor, extrai-se o `run` do YAML com o Python e põe-se
  à frente do `PATH` um falso `ssh` que corre o comando na própria máquina (o rsync chama `ssh -l utilizador máquina …`); um guião
  para o servidor vai por `ssh "sh -s -- 'arg'" <<'EOS'` dentro do `run`; um `~/.curlrc` muda todos os `curl` de um passo sem tocar
  em cada linha; cada push a `main` arranca um «Capturas» de 15 minutos e o ensaio a seco precisa do verde do commit que estiver em
  `main` (juntar as mudanças antes de enviar); o Word valida-se com o `validate.py` da ferramenta de Word e vê-se passando-o a
  PDF e a imagem; um `cd` para outra pasta muda a pasta de trabalho das chamadas seguintes (a sessão chegou a ficar na pasta da
  app): começar sempre por `cd /home/user/site-montecasabranca`.
  **Por dizer pelo Diogo:** as decisões D1 a D6 · o Word do inglês de volta, quando quiser · o que achou da V11 no iPhone · o resto
  de antes (as fotografias do Instagram, `V1` e `Interior` dos anúncios, as datas ao meio no iPhone, as frases de «Quem já ficou»
  com o rato, as fotografias do Zenfolio em falta, a alta resolução do Rodrigo, a versão de 2 400 px, a ideia do menu, a ligação
  de partilha do Google Maps, as ligações da ecopista e da N2, `tempo_clima()`, a cópia do FACTOS para a app, a v1.3 do acordo,
  S31–S33, as doze notas do GPT, o `actions/checkout` em Node.js 24). **Próxima sugestão: S37.**

- **6/12/2026 (22h) → 7/12 (madrugada) · AS RESPOSTAS DO DIOGO À LISTA DO LIVE (1 a 7) · AS PORTAS DO SITE FEITAS NA APP · O CONTADOR
  DO SITE E O KPI «SITE» NA APP · A VERSÃO 12 ESTÁ NO AR EM `novo.montecasabranca.pt` (deploy n.º 41, commit `5a850a4`, etiqueta
  `novo-v12`) · o endereço a sério continua a abrir o Linktree.**
  **(0) As palavras dele** (6/12, cerca das 22h, às decisões D1 a D6 e um pedido novo): «1. Sim · 2. O Linktree vai desaparecer depois
  deste processo. Pode co-existir mas depois é para acabar · 3. NIF sim. Linha da privacidade sim. Ando livro de reclamações online
  deixa preparado mas não vamos colocar. Preciso perceber melhor se faz sentido. · 4. Sim está confirmado. · 5. Ok · 6. Podes avançar
  quando estiver pronto. Não é necessário esperar. · 7. Colocar um contador de leeds do site. Quem vê, de onde, por onde, tempo de
  permanecia e outras kpi que usualmente os especialistas querem ver num site. E coloca na app um novo kpi para medir o site».
  Quadro com o que cada resposta deu: `docs/integracao-app/2026-12-06_live_o_que_falta.md`, secção 9.
  **(1) «1. Sim» = ligar o site à app antes do live: FEITO NA APP, a partir desta conversa** (o repositório `appmontecasabranca` junto
  com escrita; trabalho pelas regras da app; memória lá, no fim do `CLAUDE.md` dela). Commits da app: `ebc9b50` (portas **#189**
  calendário, **#190** conta, **#191** pedidos, e duas correções antigas) · `dd75dcb` (**#201**, o KPI do site) · `ac3980e` (registo).
  Contrato das portas **v1.2** (cópia em `docs/integracao-app/contrato_portas_v1.md`). **Decisões tomadas ao escrever, ditas ao Diogo:**
  um pedido do site **não é uma reserva e não segura datas** (uma reserva «por confirmar» sai logo no calendário que as plataformas
  leem; um formulário público fechava-lhes as datas a quem quisesse): fica em Avisos → «Pedidos do site», com aviso no telemóvel, e é
  o Diogo (ou o DVM com o «sim») que cria a reserva · no site, «ocupado» é o que as plataformas já veem · a chave que liga o site à
  app nasce na app (`privado/site_chave.php`) e nunca passa pela conversa nem pelo GitHub. **Dois defeitos antigos da app, achados ao
  ler e corrigidos:** «Esqueci-me da palavra-passe» dava erro desde 23/10 (deploy n.º 117 da app); e os avisos no telemóvel lançados
  pelo relógio da Amen, pela ficha, pela equipa e pelo «aviso de ensaio» falhavam desde 3/10 (uma função que só existia nas páginas
  com moldura) → corrigido, e o que estiver em fila há mais de dois dias fecha-se sem ser enviado. **Estado da app:** testes do GitHub
  («Capturas» n.º 167) verdes, com as portas provadas numa base MySQL a sério; **ensaio a seco do envio n.º 160 lido** (13 ficheiros
  mudam, 9 entram, nada sai; `config.php` e `privado/` de fora). **Falta o «Lança» da app, que é do Diogo**, e depois … → Dados
  técnicos → Versão → «Aplicar 2 ficheiros». Até lá o site funciona como na versão 11 (calendário de exemplo no ensaio, conta feita
  pelo site, pedidos por email).
  **(2) «7.» = o contador do site e o KPI na app.** O contador vive no site (`site/inc/medida.php`, `site/api/medir.php`, bloco
  «Medição» do `site.js`): **sem cookies, sem nada guardado no aparelho de quem visita, sem serviços de fora**; o IP e a identificação
  do browser nunca ficam escritos; o número de visitante só vale um dia (um «sal» por dia, apagado no dia seguinte); o país vem do
  fuso horário do browser. Conta visitas e visitantes, de onde vêm (pesquisa, direto, redes, assistentes de IA, mensagens, email,
  Linktree, plataformas, turismo, campanhas marcadas no endereço), aparelho, língua, por onde passam, até onde descem, quanto tempo
  ficam, e o caminho até ao pedido (abrir as datas → ver um valor → pedir; toques no WhatsApp, email e telefone; meses procurados).
  Os robôs contam-se à parte, pelo nome. Quem pede ao browser para não ser seguido não é contado; os browsers dos testes só com
  `?medir=ensaio`. **O alojamento responde por nginx (há uma máquina intermédia à frente do site):** o endereço de quem visita lê-se
  com `mcb_ip()` (`inc/util.php`): o do pedido ou, se o pedido chegou por uma máquina do alojamento, o que ela acrescentou no fim do
  `X-Forwarded-For`; um GET a `api/medir.php` diz no cabeçalho `X-Mcb-Rede` como o servidor vê quem visita («direta» ou «intermedia»). **Para o Diogo não se contar a si: abrir uma vez o site com `?medir=nao` em cada aparelho dele** (`?medir=sim`
  repõe). Um ficheiro por dia em `cache/medida/` (45 dias); de hora a hora os **totais** (só números) seguem para a app (porta
  `site_medida.php`, #201), onde se vêem em **… → KPI → Site** (período, seis números, visitas dia a dia e sete caixas). O ensaio e o
  endereço a sério contam-se à parte. Desenho, razões e as quatro decisões minhas: `docs/integracao-app/2026-12-06_contador_do_site.md`.
  Dica dada ao Diogo: nas ligações do Instagram, do Linktree e da ficha do Google usar `?utm_source=instagram|linktree|googlemaps`.
  **(3) A versão 12 do site** (ficha em `docs/versoes/REGISTO.md`). À vista, pouco: **NIF** na letra pequena do rodapé («Tax no.
  (NIF)» em inglês) · a linha **«Este site não usa cookies. As visitas contam-se sem identificar ninguém.»** (decisão minha, dita ao
  Diogo; tira-se numa linha) · a **linha da privacidade** por baixo dos botões do pedido («Os vossos contactos servem só para vos
  respondermos. Não os passamos a ninguém e apagamo-los quando pedirem.») · o **Livro de Reclamações preparado e desligado**
  (`inc/factos.php` → `livro_reclamacoes.mostrar`). Sem se ver: **as letras são servidas pelo próprio site** (`assets/fontes/`, oito
  woff2; a página já não pede nada a outros sítios) · um pedido aceite responde o que a app disser («Recebemos o vosso pedido para …
  (n.º N)»); se a app não responder ou recusar a chave, o pedido **não se perde**: fica em `cache/pedidos.log` com o motivo e segue por
  email · **a chave lê-se da app dentro do servidor, no envio** (`demo/ferramentas/site/chave-da-app.php`, passo «A chave dos pedidos»
  do `deploy-site.yml`; só em envios a sério) · `.htaccess`: `www.` → sem www (301), `config.*` fechado, letras guardadas um ano.
  **Textos novos em inglês** (três linhas, minhas): `docs/conteudos/2026-12-07_ingles_linhas_novas_v12.md`; **o PDF, o Word e o
  `…linhas.json` de 3/12 não se refazem** (o Word que o Diogo tem usa esses números). **Testes novos:** `provar-htaccess.sh` (Apache a
  sério, 36 verificações; a sessão tem o Apache instalado) · `provar-medida.php` (130) · `medida.cjs` em cada motor (nada pedido a
  outros sítios, letras, NIF e privacidade nas duas línguas, sem cookies, o contador conta o que se fez e não guarda o que identifica,
  os totais chegam à app de ensaio só como contagens) · a bateria começa o contador do zero em cada corrida.
  **(4) «3.» = o Livro de Reclamações, explicado** (`2026-12-06_live_o_que_falta.md`, secção 9.1, com as fontes): é obrigação legal
  para quem tem site (DL 74/2017, que alterou o DL 156/2005: «devem divulgar nos respetivos sítios na Internet, em local visível e de
  forma destacada, o acesso à Plataforma Digital») e o Turismo de Portugal diz que o alojamento local está abrangido; implica a firma
  registada em `livroreclamacoes.pt`. Leitura minha, dita ao Diogo: no ensaio não faz diferença; no endereço a sério faz sentido ligar,
  depois de ele confirmar o registo na plataforma. **A decisão é dele; continua desligado.**
  **(5) «4.» fotografias confirmadas** (`docs/fotografia/creditos.md`, com a data) · **«2.» o Linktree** deixa de abrir no endereço
  quando o DNS mudar; coexiste em `linktr.ee/…` e depois acaba (dele) · **«6.»** lido como: envio a versão para o ensaio e, com a
  cadeia completa, para a pasta do endereço a sério, sem esperar por uma noite marcada; a mudança do DNS no painel da Amen e o «Lança»
  da app são dele.
  **(6) O envio da versão 12 para o ensaio.** Bateria local verde → commit `cede35d` → «Capturas» n.º 103 **vermelha só no teste da versão 12 em WebKit**, e por culpa do teste
  (os dois motores usam a mesma identificação de «iPhone 14» e contam para o mesmo ficheiro do dia: a visita do segundo juntava-se à
  do primeiro) → `007c1ff` (um visitante de ensaio novo em cada corrida) → `c9bb7f3` (o endereço de quem visita e o `capturas.yml`
  novo) → «Capturas» n.º 104 (`007c1ff`) e **n.º 105 (`c9bb7f3`) verdes em Chromium e em WebKit**; a n.º 106 (`5a850a4`, só o workflow do envio) verde em 20 segundos, sem repetir a bateria → **ensaio a seco
  n.º 40** (run 47720855940), lido de ponta a ponta: versão 12 nova em «novo»; mudam de conteúdo 12 ficheiros (`.htaccess`, `conteudo.php`, `conteudo.en.php`, `index.php`, `versao.json`, `api/prereserva.php`, `assets/css/site.css`, `assets/js/site.js`, `inc/factos.php`, `inc/util.php`, `partes/contactos.php`, `partes/dock.php`), entram 12 (`api/medir.php`, `inc/medida.php` e `assets/fontes/` com as oito letras e as duas licenças), nada sai; 77 720 255 bytes, iguais ao byte à pasta `site/` (367 ficheiros) → **envio a sério n.º 41** (run 47720978764), às 00h14 de 7/12:
  lista igual à do ensaio; `config.php` ficou como estava; o passo da chave disse «a app respondeu HTTP 404 ao pedido do calendário» e «a app ainda não tem a chave» (esperado: a app ainda não foi enviada); HTTP 200 à primeira; previsão, conta (`fonte: site`) e médias do tempo (à primeira) OK; a página não pede nada ao Google Fonts; letras `200 font/woff2`; NIF e linha da privacidade; contador a postos (405 a um GET) e **a escrever no servidor**; `X-Mcb-Rede: direta` (na Amen o PHP vê diretamente o endereço de quem visita); `/en/` em inglês; `noindex`, `robots.txt` de bloqueio e «Ensaio · versão 12» OK; **etiqueta `novo-v12` criada pelo próprio deploy** → **«Verificar o site (só lê)», corrida n.º 11** (run 47721129172): página portuguesa HTTP 200 em 1,4 s (192 427 bytes) e inglesa em 0,9 s (196 864 bytes), a apontarem uma para a outra; sem ligações para as plataformas; as letras com `cache-control: public, max-age=31536000, immutable`; a página não manda cookies; `cache/medida/`, `cache/pedidos.log`, `inc/medida.php`, `config.php` e `config.php.bak` não se servem (403); **as 312 fotografias respondem todas**; previsão, conta, calendário e médias em cerca de 0,5 s cada; certificado do ensaio válido até 6/2/2027; o arquivo do Open-Meteo, pedido do GitHub, em 9,6 s e 3,2 s (1 826 dias). Ficha da V12 «Publicada»; a V11
  esteve no ar de 6/12 a 7/12; `versoes.json` com o commit completo (`5a850a48e3f254c2d4afbc7048df3741ee02b70c`). **A partir daqui qualquer mudança em `site/` é a
  versão 13.**
  **(7) «5. Ok» = repositório privado: preparado, por fazer.** `capturas.yml`: cada trabalho calcula uma impressão do que testa
  (`site/`, as ferramentas dos testes, a galeria; no outro, a demo e `design/site`) e **não repete a bateria de um conteúdo que já
  passou** (marca guardada com `actions/cache` só depois de os testes passarem; um commit de registo fica verde num minuto); a versão,
  a ficha e o `versoes.json` conferem-se sempre; as capturas dos testes só se guardam quando falham, por cinco dias. Provado na corrida n.º 106. **A mudança para privado não se faz desta sessão** (o acesso da sessão ao GitHub recusa mexer nas definições do repositório: «Repository settings writes are not permitted»): é do Diogo, em GitHub → o repositório → Settings → General → no fundo, «Danger Zone» → «Change repository visibility» → «Change to private». Depois disso contam os minutos do GitHub Actions (2 000 por mês no plano gratuito; uma bateria completa gasta cerca de 19, um commit de registo 2).
  **(8) O que falta para o endereço a sério, pela ordem:** 1.º «Lança» da app (Diogo) e «Aplicar 2 ficheiros» · 2.º um envio a sério
  para `novo.` (o passo da chave liga o site à app; nada mais muda) e a prova de ponta a ponta (T4 do `LEIA-ME_189_191.md` da app: cria
  um cartão e um aviso a sério, por isso faz-se com o Diogo avisado) · 3.º envio para a pasta do endereço a sério (ensaio a seco e
  depois `confirmar_raiz: montecasabranca.pt`), verificado com `maquina=213.158.93.89` · 4.º o Diogo muda o registo A de
  `montecasabranca.pt` no painel da Amen e manda emitir o certificado · 5.º verificação pelo endereço a sério, `raiz-v12`, Google
  Search Console e Bing, ligações com `?utm_source=`.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · 30 real · 31–32 ensaios ·
  33 real · 34–35 ensaios · 36 real · 37 ensaio · 38 real · 39 ensaio a seco para a raiz · 40 ensaio · **41 real**.
  **Lições:** (0) dois motores na mesma bateria contam para o mesmo ficheiro do dia do contador e usam a mesma identificação de
  aparelho: cada visita de ensaio leva uma identificação única (`' Ensaio/' + Date.now()`); a falha só apareceu no GitHub porque aqui
  só há Chromium; (a) o que só corre no GitHub (o motor do Safari) reforça-se antes de enviar: esperas pelo que se quer ver em vez de
  intervalos fixos, e nada que dependa de como cada motor escreve um valor; (b) duas baterias em menos de meia hora juntavam as
  visitas de ensaio do contador numa só (mesmo visitante): a bateria limpa `cache/medida` ao começar; (c) a hora certa lê-se com
  `date -u` (Lisboa, no inverno, é a mesma): a noção do tempo dentro da sessão engana; (d) a página do Turismo de Portugal não se abre
  da sessão (rede): o que é legal confirma-se pela pesquisa e diz-se ao Diogo o que ficou por ler; (e) trabalho em dois repositórios:
  cada comando começa por `cd` para o repositório certo; (f) uma captura de uma caixa mais alta do que o ecrã apanha os elementos
  fixos (barra, botão do DVM) a meio: escondem-se antes de fotografar.
  **Por dizer pelo Diogo:** o «Lança» da app · passar o repositório do site a privado (é ele, nas definições do GitHub) · se a
  linha «sem cookies» fica · se liga o Livro de Reclamações no endereço a sério ·
  o que achou da versão 12 no iPhone (o rodapé, a linha por baixo do pedido, se as letras aparecem iguais e mais depressa) · o Word
  do inglês, quando quiser · tudo o que vinha de antes (a V11 no iPhone, as fotografias do Instagram, `V1` e `Interior` dos anúncios,
  as datas ao meio, as frases de «Quem já ficou» com o rato, as fotografias do Zenfolio em falta, a alta resolução do Rodrigo, a versão
  de 2 400 px, a ideia do menu, a ligação de partilha do Google Maps, as ligações da ecopista e da N2, `tempo_clima()`, a cópia do
  FACTOS para a app, a v1.3 do acordo, S31–S33, as doze notas do GPT, o `actions/checkout` em Node.js 24). **Melhorias registadas, por
  fazer:** email → app e WhatsApp → app (as mensagens a caírem na app para o DVM responder) · #192 avaliações no site · reler o
  certificado da app a meio de dezembro (acaba a 7/1/2027). **Próxima sugestão: S37.**

- **7/12/2026 (00h26–08h, hora de Lisboa) · TRÊS RECADOS DO DIOGO E «LANÇA» · O ENVIO DA APP (n.º 161) · A VERSÃO 13 ESTÁ NO AR EM
  `novo.montecasabranca.pt` (deploy n.º 43, commit `c44f6c8`, etiqueta `novo-v13`) · O TESTE DE CAPTAÇÃO PELOS ASSISTENTES (linha de
  base) · o endereço a sério continua a abrir o Linktree.**
  **(0) As palavras dele** (7/12, 00h26, em resposta à lista «o que preciso de ti» e à pergunta «a linha do rodapé fica?»): «O contador
  de visitas não é para ficar online. É um elemento técnico oculto que dará informações de kpi à app · Fazer o teste de captação pelas
  lmm de pesquisa por locais e Montemor e Évora · Mantém a versão demo ainda ativa para poder comparar. · Lança».
  **(1) «Lança» = o da app, que lhe tinha sido pedido.** Envio da app n.º 161, às 00h28 (commit `403b75f` da app, código `dd75dcb`):
  lista igual à do ensaio n.º 160, a app a responder à primeira. «Verificar o site (só lê)» n.º 12, às 00h30: **o ensaio passou logo a
  receber da app o calendário a sério e a conta** (`"exemplo":false`; «a conta vem da app»). Registado no `CLAUDE.md` da app.
  **(2) O contador não se anuncia na página (versão 13).** Saiu do rodapé a linha «Este site não usa cookies. As visitas contam-se sem
  identificar ninguém.» (e a inglesa), que eu tinha posto sem ele pedir; `contactos.sem_cookies` deixou de existir nas duas línguas e
  `partes/contactos.php` só imprime a segunda linha da letra pequena quando o Livro de Reclamações for ligado. O contador não mudou
  (`inc/medida.php`, `api/medir.php`, bloco «Medição» do `site.js`). **Regra que fica: nada na página fala do contador, de cookies ou
  de visitas contadas**; a bateria (`testar-site.sh` e, em cada motor, `medida.cjs`) falha se voltar, e o «Verificar o site (só lê)»
  avisa. A nota legal ficou no documento do contador (não usa cookies nem guarda nada no aparelho de quem visita; se um dia houver uma
  página de privacidade, a menção cabe lá; confirma-se com quem aconselha o Diogo).
  **(3) O teste de captação pelos assistentes, por locais** (é a S22, «linha de base nos assistentes», e o «medir» do enquadramento de
  2/10): `docs/integracao-app/2026-12-07_teste_captacao_llm_linha_de_base.md`, e um PDF de sete páginas enviado ao Diogo na conversa.
  **22 pesquisas** com a ferramenta de pesquisa da sessão: 16 por local (10 em português, 6 em inglês) e 6 pelo nome; 17 em modo rápido
  e 5 em modo fundo. **O que deu:** (a) **pelo nome encontra-se bem**, por páginas que não são dele: Booking
  (`booking.com/hotel/pt/monte-casa-branca`), Airbnb (`airbnb.com/rooms/614359946843546039`), o portal do município (na versão inglesa
  o endereço da página é `…/white-house-hill/`), o Facebook (`facebook.com/montecasabranca`, que o FACTOS dava como saído) e os sites
  que copiam o Booking (portal de hotéis da TAP, gites.fr, cybevasion.fr, bedandbreakfast.eu, planetofhotels, ibooked,
  pt-evoradistrict.com); `montecasabranca.pt` não tem nenhuma página conhecida dos motores de busca; (b) **por local, em português,
  não aparece** em nenhuma das dez perguntas; nas duas fundas o resumo diz «não encontrei um anúncio que confirme as três condições ao
  mesmo tempo» (casa inteira, 8 pessoas, piscina, animais, perto de Évora) e «não encontrou um anúncio claramente confirmado como casa
  inteira para 8 pessoas com piscina em Montemor-o-Novo»: é o buraco que o site tapa; (c) **por local, em inglês, na pesquisa funda,
  sai em primeiro** («Monte Casa Branca (Airbnb): This is the closest fit to your criteria»); na rápida, não; (d) **«Mount White
  House»** (Expedia `h81479249`, Trip.com, Hotels.com): quase de certeza o anúncio do Vrbo com o nome traduzido à máquina (nota 10 em
  4 avaliações, entrada às 16h, saída às 11h, animais); aparece em duas listas de resultados e nenhum resumo o liga ao Monte; (e)
  **factos que não batem entre as fontes:** 200 m² (Booking e espelhos) contra 270 · «a cerca de 20 minutos» de Évora (Facebook) contra
  25 · «late checkout 5pm» no endereço de um espelho do Booking contra as 18h · «villa de 2 quartos» num espelho · 3,6 ha (Airbnb e
  município; o site não diz) · nota 9,8 em 12 comentários nos espelhos contra o 10 da captura dele · «piscina de água salgada» em dois
  espelhos; (f) **nomes parecidos que os resumos já confundem:** Herdade da Casa Branca (casamentos, ao lado de Montemor-o-Novo), Casa
  Branca (a aldeia e a estação do concelho), Taberna da Casa Branca, Casa do Monte (Lavre), Monte Branco (Monsaraz); (g) **quem é
  nomeado** tem as palavras da pergunta no título do anúncio («Monte Alentejano for 8 people, ideal for children, we accept animals»,
  em cinco perguntas; «Casa Koya: Luxury Alentejo Villa 1h from Lisbon»); as páginas vêm quase todas de plataformas (Expedia e
  parceiros, Airbnb, Vrbo, Booking) e de comparadores; **em 16 perguntas não apareceu um único site próprio de uma casa**; na N2 e na
  ecopista mandam os blogues (Vagamundos, Lifecooler, Time Out) e os sites dos percursos (Komoot, Infraestruturas de Portugal).
  **Por causa do teste, na versão 13:** o título e a descrição da página portuguesa passaram a dizer «Évora» e «animais» («Monte Casa
  Branca · Casa inteira com piscina em Montemor-o-Novo, perto de Évora»; «Uma casa inteira no Alentejo: 4 quartos, até 8 pessoas,
  piscina 10 × 5 m, animais bem-vindos. Em Montemor-o-Novo, a 25 minutos de Évora e a 1 h de Lisboa.»), com as palavras da decisão dele
  de 25/10; o `llms.txt` em português ficou igual ao inglês nas distâncias (Évora, Comporta, Alqueva). Decisão minha, dita ao Diogo
  (volta atrás numa linha). **Proposta à espera do sim:** mais uma pergunta em «Antes de chegar», «Onde fica o Monte?» · «Em
  Montemor-o-Novo, no Alentejo: a 3 km do centro, a 25 minutos de Évora e a 1 hora de Lisboa.» **Para ele fazer:** as quatro
  perguntas no ChatGPT, no Copilot e no Gemini (secção 8 do documento; não se alcançam da sessão) e mandar capturas; fora do site, o
  título em inglês do anúncio do Vrbo escrito à mão, a área e o nome no Booking, a ficha do Google e o Bing Places, o Facebook, a
  ligação do Instagram. **No dia do live, meu:** Google Search Console e Bing Webmaster Tools (preciso do ficheiro de verificação que
  ele criar), IndexNow no envio, repetir a sonda e este teste. **Repete-se** duas e seis semanas depois de o endereço mudar, com as
  mesmas 22 pesquisas, num ficheiro novo ao lado.
  **(4) «Mantém a versão demo ainda ativa para poder comparar».** Regra: **`novo.montecasabranca.pt` continua no ar depois de o site ir
  para o endereço a sério**, fora dos motores de busca; cada versão vai primeiro a `novo.` e só depois à raiz; as duas pastas têm
  configuração e contagens separadas (na app, «montecasabranca.pt» e «o ensaio»). Nada a mudar no envio.
  **(5) Duas ferramentas novas (não tocam em `site/`).** *A conferência da chave* (`demo/ferramentas/site/chave-da-app.php`): em vez de
  um pedido vazio, que a app recusava por falta de campos **antes** de tocar na base (dizia «a postos» mesmo sem a tabela), faz um
  pedido com datas de 2020: 409 «passado» = a chave serve e a tabela dos pedidos existe; 503 = falta aplicar o SQL; 401 = chave
  recusada. Provado contra o código real da app e uma base MariaDB nos dois casos (nenhum pedido fica guardado; no 503 a app escreve
  uma linha no registo de erros dela). *O workflow manual «Pedido de ensaio (escreve na app)»* (`.github/workflows/pedido-ensaio.yml`):
  pede a confirmação escrita «pedido de ensaio», escolhe duas noites de semana livres entre as 10 e as 21 semanas, pede a conta ao
  site e faz o pedido como o formulário (nome «ENSAIO do site (podes ignorar)», email `geral@`); diz o n.º com que entrou na app, ou
  porque não entrou; `destino` novo ou raiz e `maquina` (para a raiz antes de o DNS mudar). Provado na máquina da sessão de ponta a
  ponta (site → código real da app → MariaDB: «O PEDIDO ENTROU NA APP com o n.º 8»). **Por correr no servidor: só com os SQL
  aplicados e o Diogo avisado** (cria um cartão em Avisos e um aviso no telemóvel a sério; desfaz-se com «Ignorar»).
  **(6) O envio da versão 13.** Bateria local verde → commit `c44f6c8` → «Capturas» n.º 108 verde (16 minutos; Chromium e WebKit) →
  **ensaio a seco n.º 42** (run 47775516193), lido: versão 13 nova em «novo»; mudam de conteúdo só `conteudo.php`, `conteudo.en.php`,
  `llms.txt`, `versao.json` e `partes/contactos.php`; nada entra nem sai; 77 721 415 bytes, iguais ao byte à pasta `site/` (367
  ficheiros) → **envio a sério n.º 43** (run 47775643218), às 07h55: lista igual à do ensaio; **«chave: a chave da app ficou escrita no
  config.php do site»** e **«a app aceita a chave mas AINDA NÃO GUARDA PEDIDOS (HTTP 503)»**, isto é, **os dois SQL da app ainda não
  foram aplicados**; HTTP 200 à primeira; médias do tempo OK; contador a postos e a escrever no servidor; `/en/` em inglês; `noindex`,
  `robots.txt` de bloqueio e «Ensaio · versão 13» OK; **etiqueta `novo-v13` criada pelo próprio deploy** → **«Verificar o site (só
  lê)», corrida n.º 13** (run 47775819571): página portuguesa HTTP 200 em 0,9 s (192 501 bytes) e inglesa em 0,9 s (196 821 bytes), a
  apontarem uma para a outra; «a página não anuncia o contador (peça escondida) OK»; NIF e linha da privacidade do pedido; sem cookies;
  `cache/medida/`, `cache/pedidos.log`, `inc/medida.php` e `config.php*` não se servem (403); **as 312 fotografias respondem todas**;
  o calendário e a conta vêm da app; previsão, conta, calendário e médias em cerca de 0,3 s cada; certificado do ensaio válido até
  6/2/2027; o arquivo do Open-Meteo em 0,8 s (1 826 dias). Ficha da V13 «Publicada»; a V12 esteve no ar a 7/12, das 00h14 às 07h55;
  `versoes.json` com o commit completo (`c44f6c86701c47b00279ebef1e8bde4b3ec67e06`). **A partir daqui qualquer mudança em `site/` é a
  versão 14.**
  **(7) A cadeia para o endereço a sério, onde está:** 1.º a app enviada ✓ · 2.º **o Diogo aplica os dois SQL** (… → Dados técnicos →
  Versão → «Aplicar 2 ficheiros») · 3.º a chave ligada ✓ (a conferência repete-se em qualquer envio a sério e diz se os SQL já lá
  estão) · 4.º o pedido de ensaio de ponta a ponta, com ele avisado · 5.º o envio para a pasta do endereço a sério (ensaio a seco e
  depois `confirmar_raiz: montecasabranca.pt`), verificado com `maquina=213.158.93.89` · 6.º ele muda o registo A de
  `montecasabranca.pt` no painel da Amen e manda emitir o certificado · 7.º verificação pelo endereço a sério, `raiz-v13`, Search
  Console, Bing e IndexNow, ligações com `?utm_source=`, e o teste de captação outra vez. **Até os SQL estarem aplicados:** um pedido
  feito no `novo.` chega à app, ela responde 503 e o site anota-o e manda-o por email, como antes; os totais do contador ficam nos
  ficheiros do site (45 dias) e seguem todos na primeira entrega que a app aceitar (tenta de dez em dez minutos, quando há visitas).
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · 30 real · 31–32 ensaios ·
  33 real · 34–35 ensaios · 36 real · 37 ensaio · 38 real · 39 ensaio a seco para a raiz · 40 ensaio · 41 real · 42 ensaio · **43 real**.
  **Lições:** (a) uma conferência tem de passar pelo sítio que se quer provar: o pedido vazio parava na validação dos campos e dizia
  «a postos» sem a tabela existir; (b) a máquina da sessão reiniciou a meio de uma espera de dez minutos numa só chamada (saída 137):
  esperar pelas corridas do GitHub com ciclos curtos (até seis minutos) e voltar a perguntar; os repositórios e a pasta de trabalho
  ficaram intactos, as tarefas em segundo plano (a base de ensaio) não; (c) a base MariaDB de ensaio arranca-se com `mariadbd
  --no-defaults --user=root --datadir=<pasta>/dados --socket=<pasta>/run/mysql.sock --port=3306`, em segundo plano; (d) um relatório
  em PDF para o Diogo faz-se com `pandoc -f gfm -t html5 --standalone -c estilo.css` e o Playwright a imprimir (`pdf-relatorio.cjs`,
  na pasta de trabalho `para-o-diogo/`); (e) depois de um commit que mexe em `site/`, não fazer outro push antes de o «Capturas»
  acabar: a marca do conteúdo só fica guardada no fim, e um segundo commit repetia a bateria inteira; (f) a hora da máquina anda
  devagar face ao que parece: olhar para `date -u` antes de escrever horas.
  **Por dizer pelo Diogo:** «Aplicar 2 ficheiros» na app · se a pergunta «Onde fica o Monte?» entra · o título e a descrição novos da
  página portuguesa (ou os de antes) · as quatro perguntas aos assistentes, em capturas · se o anúncio do Vrbo se chama «Monte Casa
  Branca» e se a piscina é de água salgada · se já recebeu algum aviso no iPhone · Livro de Reclamações no endereço a sério · passar
  o repositório a privado (é ele, nas definições do GitHub) · `?medir=nao` nos aparelhos dele · o Word do inglês, quando quiser · o
  resto de antes (a V11 e a V12 no iPhone, as fotografias do Instagram, `V1` e `Interior` dos anúncios, as datas ao meio, as frases de
  «Quem já ficou» com o rato, as fotografias do Zenfolio em falta, a alta resolução do Rodrigo, a versão de 2 400 px, a ideia do menu,
  a ligação de partilha do Google Maps, as ligações da ecopista e da N2, `tempo_clima()`, a cópia do FACTOS para a app, a v1.3 do
  acordo, S31–S33, as doze notas do GPT, o `actions/checkout` em Node.js 24). **Melhorias registadas, por fazer:** email → app e
  WhatsApp → app · #192 avaliações no site · reler o certificado da app a meio de dezembro (acaba a 7/1/2027). **Próxima sugestão: S37.**

- **7/12/2026 (manhã, 08h30–09h30, hora de Lisboa) · «QUERES ALTERAR O SITE? … NÃO VAI ACONTECER. DEIXA EM OFF OU ESCONDIDO OS TERMOS» ·
  VERSÃO 14 EM `main`, POR PUBLICAR (espera o «Lança») · a página que se vê é a versão final.**
  **(0) As palavras do Diogo** (resposta ao ponto da situação da versão 13 e à pergunta «Onde fica o Monte?»): «Não estou a perceber as
  tuas perguntas de alteração. Queres alterar o site? Depois de meses atrás da versão final? Não vai acontecer. Deixa em off ou
  escondido os termos que precisam ser inseridos para serem encontrados pelo llm. Inclui casa para 8-10 pessoas. Da para fazer este
  tipo de associação? Preciso que a das a entre em pesquisas ou por localização, ou seja quando alguém está a passar na zona ou
  quando procura para ir a Évora. Este é um processo de pesquisa portanto» («a das a» = «a casa»).
  **REGRAS QUE FICAM:** (a) **a página que se vê é a versão final: não lhe proponho mais alterações** (nem perguntas novas, nem
  textos, nem títulos de secção); o que ele vir e quiser mudar, diz ele; (b) **o que for para os motores de busca e os assistentes vai
  onde não se vê** (a cabeça do HTML e o `llms.txt`), só com factos verdadeiros; (c) **nada de texto escondido dentro da página**
  (os motores de busca castigam-no); (d) perguntas ao Diogo só as que o travam a ele ou a mim, uma de cada vez, em linguagem de casa
  e não de site (a minha resposta anterior tinha quatro secções e três pedidos, e ele deixou de perceber o que era para decidir).
  **(1) A versão 14** (ficha em `docs/versoes/REGISTO.md`; tudo o que ficou escondido, palavra por palavra e nas duas línguas, em
  `docs/integracao-app/2026-12-07_o_que_as_maquinas_leem.md`). Textos e regras em `site/conteudo.php` e `site/conteudo.en.php` →
  `'schema'`; o `index.php` monta-os na cabeça da página: **a casa** (`VacationRental`, agora com `@id` `…/#casa`): descrição
  comprida (`schema.descricao`, com Montemor-o-Novo, o distrito de Évora, as distâncias, a N2, a A6, a ecopista e para que serve),
  `addressRegion` = «Évora» (`inc/factos.php` → `morada.distrito`; era «Alentejo»), `containedInPlace` (Montemor-o-Novo → Distrito
  de Évora → Alentejo), `hasMap`, `additionalProperty` (as cinco distâncias de `distancias` e os acessos) · **a página** (bloco
  novo `WebPage`): `about` → a casa, `mentions` (doze lugares; sete com a página da Wikipédia conferida), `keywords` (as pesquisas a
  que a casa responde: 13 em português, 12 em inglês) · **a localização da página** (`geo.region` PT-07, `geo.placename`,
  `geo.position`, `ICBM`; `inc/factos.php` → `geo_regiao`) · **`llms.txt`**: «## Para quem procura» e «### If you are looking for»,
  sete pesquisas com a resposta verdadeira a cada uma. O título e a descrição que aparecem no Google ficam os da V13.
  **(2) «Casa para 8-10 pessoas»:** a lotação continua a ser a dos factos (camas para 8; `occupancy.maxValue` 8; o painel deixa
  escolher até 8). «8 a 10 pessoas» entra como termo de pesquisa, **sempre na mesma frase que «camas para 8»** (descrição, pesquisas e
  `llms.txt`, nas duas línguas), e nenhuma frase promete 9 ou 10. **Por confirmar pelo Diogo:** se a casa recebe mesmo 9 ou 10
  pessoas (aí passa a facto e escreve-se). Nota minha, por conferir: julgo que a lei do alojamento local deixa uma moradia com 4
  quartos ter lotação até 10 (dois por quarto e mais dois na sala); a lotação registada do 126450/AL não a conheço e não a fui
  procurar. Pode ser daí que vem o «8-10» dele.
  **(3) A prova de que a página não mudou** (antes de lhe pedir o «Lança»): a V13 (`c44f6c8`) e a V14 abertas lado a lado no
  computador de testes, nas duas línguas, a 390 e a 1280: os mesmos 197 textos, 462 descrições e rótulos, 281 fotografias, 40
  ligações, 15 listas de fotografias em grande, os mesmos textos do `site.js` e 1 738 elementos; só muda a linha «Ensaio · versão
  14». Ferramentas novas: `demo/ferramentas/site/versao/o-que-se-ve.cjs` e `comparar-o-que-se-ve.py` (a ordem das fotografias de
  algumas faixas muda em cada visita, por isso comparam conjuntos e não ordens; a V13 contra si mesma dá igual).
  **(4) Testes:** `demo/ferramentas/site/conferir-maquinas.php` (novo, na bateria, bloco «versão 14»): os termos na cabeça das duas
  páginas e no `llms.txt`; lotação = factos; «8 a 10» sempre com «camas para 8» e nenhuma promessa de 9 ou 10; as perguntas do
  `FAQPage` iguais às de «Antes de chegar»; os termos novos fora do corpo da página; sem texto escondido; sem `meta keywords`.
  Provado com cinco erros postos de propósito numa cópia (falhou nos cinco). `verificar-site.yml` avisa se os dados não estiverem no
  servidor. Bateria local verde (Chromium, do princípio ao fim, sem avisos PHP); «Capturas» n.º 110 verde em Chromium e em WebKit (16 minutos).
  **(5) O que não se fez, e porquê** (está no documento, secção 8): texto escondido na página · `meta keywords` · perguntas a mais
  no `FAQPage` · instruções aos assistentes · mexer nas descrições das fotografias (leem-se ao abrir em grande).
  **(6) Factos de geografia pública** (FACTOS.md, secção 5; conferidos pela Wikipédia através da pesquisa, porque a rede da sessão
  não abre a Wikipédia): Montemor-o-Novo é um concelho do distrito de Évora (PT-07) e fica na A6 (Marateca–Caia) e na N2. As páginas
  de referência usadas: en `Montemor-o-Novo`, pt `Évora_(Portugal)` (a pt `Évora` simples não é o artigo da cidade), en `Évora`, pt
  `Distrito_de_Évora`, en `Évora_District`, pt `EN2` (é esse o título, não `Estrada_Nacional_2`), pt `A6_(autoestrada)`, en
  `A6_motorway_(Portugal)`, pt `Castelo_de_Montemor-o-Novo`, pt `Templo_romano_de_Évora`. Alentejo, Lisboa, a ecopista, Alqueva e
  Comporta vão só com o nome (páginas por conferir).
  **(7) «Quando alguém está a passar na zona»:** quem vai na estrada procura no mapa do telemóvel, e o mapa lê a ficha do negócio
  (Google, Apple, Bing), não o site. O texto para a ficha (583 caracteres em português, 531 em inglês; o limite do Google é 750,
  sem ligações), a ligação com `?utm_source=googlemaps` e os atributos a marcar estão na secção 7 do documento. São painéis do
  Diogo. **Dito-lhe numa linha; não lhe pedi nada.** Enviada na conversa uma folha de duas páginas com os termos que ficaram
  (`2026-12-07_o_que_o_site_diz_as_maquinas.pdf`; fica só na pasta de trabalho; faz-se com `pandoc` e o `pdf-folha.cjs`).
  **(8) No GitHub:** commit `a03f29a` (a versão 14) → «Capturas» n.º 110 verde → **ensaio a seco do deploy n.º 44** (run 47789364069), lido de ponta a ponta: versão 14 nova em «novo» (a etiqueta `novo-v14` nasce no envio a sério); mudam de conteúdo só `conteudo.php`, `conteudo.en.php`, `index.php`, `llms.txt`, `versao.json` e `inc/factos.php`; os outros 361 ficheiros só pela data; nada entra nem sai; 77 735 732 bytes, iguais ao byte à pasta `site/` (367 ficheiros); **nada enviado.** **O envio a sério (será o n.º 45) espera o «Lança».** O commit que junta este registo só mexe em documentos: `site/` fica igual ao do ensaio n.º 44.
  **Deploys do site:** … 42 ensaio · 43 real (V13) · **44 ensaio**.
  **Lições:** (a) depois de meses de afinação por olho, perguntar «entra mais uma pergunta na página?» é reabrir o que ele fechou:
  o que é técnico (motores de busca, assistentes) resolve-se onde não se vê e mostra-se feito; (b) uma resposta com quatro secções e
  três pedidos esconde a única coisa que ele tinha de fazer («Aplicar 2 ficheiros»): primeiro a decisão ou o pedido, sozinho; o
  resto em documento; (c) antes de citar uma página da Wikipédia confere-se o título (dois dos que eu dava por certos estavam
  errados); (d) a hora da máquina anda devagar: `date -u` antes de escrever horas.
  **No dia do «Lança» da V14:** conferir a data (hoje 7/12; noutro dia, acertá-la em `site/versao.json`, no título da ficha `### V14 · …` e
  em `versoes.json`, e refazer as capturas do rodapé em `docs/versoes/v14/` e `v14/en/`) · «Capturas» verde do commit que estiver em
  `main` · ensaio a seco e envio a sério para `novo.` · ler o registo · «Verificar o site (só lê)» (será a n.º 14; passa a conferir os
  dados para as máquinas e o `llms.txt`) · escrever na ficha e em `versoes.json` a data, o n.º do deploy, o commit completo e a etiqueta
  `novo-v14` (a V13 passa a «esteve no ar de 7/12 a …»).
  **Por dizer pelo Diogo:** «Lança» da V14 · **«Aplicar 2 ficheiros» na app (continua por fazer; é o que trava o pedido de ensaio e o
  envio para o endereço a sério)** · se a casa recebe 9 ou 10 pessoas · quando calhar, a ficha do Google (texto pronto) · o resto de
  antes (as quatro perguntas aos assistentes, o Vrbo e o Booking, o Livro de Reclamações, o repositório privado, `?medir=nao`, o Word
  do inglês). **Deixou de estar em aberto:** a pergunta «Onde fica o Monte?» (não entra) · o título e a descrição da V13 (ficam: são
  do que não se vê). **Próxima sugestão: S37.**
  **7/12 (09h26) · «Implrtante»** (uma palavra só, chegada no fim da minha resposta; escrita antes de a ler): lida como o fim da frase
  anterior, que tinha ficado em «portanto» («Este é um processo de pesquisa, portanto importante»). **Fica como prioridade dele: a casa
  ser encontrada nas pesquisas, por localização (quem passa na zona) e por Évora.** Não é um «Lança». Respondido em poucas linhas, com
  a ordem do que pesa: 1.º o site estar em `montecasabranca.pt` (hoje as pesquisas não o conhecem; falta o «Aplicar 2 ficheiros» dele na
  app, e depois o passo da Amen) · 2.º os termos escondidos (V14, pronta, à espera do «Lança») · 3.º a ficha do Google (texto pronto).
  Para o fecho da sessão, como sugestão e não antes (ele não quer propostas de alteração agora): páginas à parte só para quem chega
  pela pesquisa («casa perto de Évora para grupos», «onde ficar em Montemor-o-Novo», «uma paragem na N2»), sem tocar na página aprovada.

- **7/12/2026 (22h08–22h35, hora de Lisboa) · «APLICAR 2 FICHEIROS» FEITO PELO DIOGO E «Lanca» · A VERSÃO 14 ESTÁ NO AR EM
  `novo.montecasabranca.pt` (deploy n.º 46, commit `0ad9ee4`, etiqueta `novo-v14`) · O PRIMEIRO PEDIDO DO SITE ENTROU NA APP (o de
  ensaio, n.º 1) · O SITE ESTÁ NA PASTA DO ENDEREÇO A SÉRIO (deploy n.º 48, etiqueta `raiz-v14`) e ainda não se vê: falta o Diogo
  mudar o registo do endereço no painel da Amen.**
  **(0) O que ele mandou** (22h08): uma captura da app, … → Dados técnicos → Versão, com «Aplicados: 2026-12-06_191_site_pedidos.sql
  (3 comandos) · 2026-12-07_201_site_medidas.sql (1 comando).», «Deploy n.º 161 · 7/dez/2026 às 00:27 · 403b75f», PHP 8.4.28 e
  «SQL das etapas · Tudo aplicado · 8 ficheiros»; e a palavra «Lanca». **Lido assim:** os dois SQL da app estão aplicados (era o
  passo dele que travava a cadeia); «Lança» = a versão 14 para o ensaio; e, pela resposta n.º 6 de 6/12 («Podes avançar quando
  estiver pronto. Não é necessário esperar.») e pelo que lhe tinha escrito de manhã («a seguir faço um pedido de ensaio […] a
  seguir levo o site para a pasta do endereço a sério e digo-te o passo da Amen»), a cadeia seguiu até à pasta do endereço a
  sério. O que muda o que o público vê (o registo do endereço na Amen) continua a ser dele.
  **(1) A versão 14 no ensaio.** Antes: `date -u` (22h10, ainda 7/12, a data da versão), `main` = `0ad9ee4`, «Capturas» n.º 112
  verde. **Ensaio a seco n.º 45** (run 47931722361), lido: mudam de conteúdo só os 6 ficheiros esperados (`conteudo.php`,
  `conteudo.en.php`, `index.php`, `llms.txt`, `versao.json`, `inc/factos.php`), 361 só pela data, nada entra nem sai, 77 735 732
  bytes iguais ao byte à pasta `site/` → **envio a sério n.º 46** (run 47931903767), às 22h15: lista igual; `config.php` ficou
  como estava; **«chave: a app aceita a chave do site e já guarda pedidos (porta dos pedidos a postos)»**; HTTP 200 à primeira;
  médias do tempo à primeira; calendário e conta a virem da app; `/en/` em inglês; `noindex`, `robots.txt` de bloqueio e
  «Ensaio · versão 14» OK; **etiqueta `novo-v14` criada pelo próprio deploy** → **«Verificar o site (só lê)», corrida n.º 14**
  (run 47932140604): página portuguesa em 1,0 s (196 776 bytes), inglesa em 1,0 s (201 112 bytes); «o que só as máquinas leem
  (Évora, Montemor-o-Novo, as pesquisas) está na cabeça das duas páginas OK»; «os termos novos não estão no que se vê OK»;
  `llms.txt` com as pesquisas nas duas línguas; as 312 fotografias respondem todas; portas em cerca de 0,5 s; certificado do
  ensaio válido até 6/2/2027.
  **(2) O pedido de ensaio de ponta a ponta** (workflow «Pedido de ensaio (escreve na app)», corrida n.º 1, run 47932818478, às
  22h19, feito ao `novo.`, com a confirmação escrita «pedido de ensaio»; o Diogo tinha sido avisado duas vezes de manhã e aplicou
  os SQL a seguir): escolheu 16 → 18/fev/2027 pelo calendário da app, pediu a conta ao site (680 €, `fonte: app`) e fez o pedido
  como o formulário. O site respondeu «Recebemos o vosso pedido para 16–18/fev/2027 (n.º 1). O Diogo responde em breve por
  WhatsApp ou email.» **«O PEDIDO ENTROU NA APP com o n.º 1».** Está em Avisos → «Pedidos do site», com o nome «ENSAIO do site
  (podes ignorar)»; desfaz-se com «Ignorar». **O aviso no telemóvel não tocou à noite:** na app, o aviso de um pedido do site não
  é «urgente» e, das 22h às 8h, fica em fila até à primeira ronda depois das 8h (8h10); sai mesmo que o cartão já tenha sido
  ignorado entretanto (`lib/site.php` → `sitePedidoPush()`, `lib/push.php` → `pushNoite()`; lido, não mexido).
  **(3) O site na pasta do endereço a sério.** **Ensaio a seco n.º 47** (run 47933092971, destino raiz): travões da raiz OK (não
  é um subsite, não é a pasta-mãe, não tem a app lá dentro); a pasta tinha uma só coisa, `index.html`, 691 bytes, de 5/8/2026 (a
  página de espera do painel); entrariam os 367 ficheiros em 16 pastas, nada sairia; versão 14 nova em «raiz» → **envio a sério
  n.º 48** (run 47933256129, com `confirmar_raiz: montecasabranca.pt`), às 22h22: «guardados 1 ficheiros do cimo da pasta em
  cache/antes-do-site-20261207-222228»; 77 174 600 bytes enviados; `config.php` escrito pelo envio (`SITE_URL` =
  `https://montecasabranca.pt`, calendário de exemplo desligado); «chave: a chave da app ficou escrita no config.php do site» e
  «a app aceita a chave do site e já guarda pedidos»; a verificação foi feita diretamente na máquina do alojamento («o endereço
  a sério ainda aponta para outra máquina (81.88.53.38)»): HTTP 200 à primeira (**a regra `DirectoryIndex index.php` do
  `.htaccess` ganha à página de espera, que ficou na pasta**), sem `noindex`, `robots.txt` a deixar entrar e a apontar o sitemap,
  sem a linha do ensaio, calendário a sério; **etiqueta `raiz-v14` criada pelo próprio deploy** → **«Verificar o site (só lê)»,
  corrida n.º 15** (run 47933500108, destino raiz, `maquina=213.158.93.89`): página em 0,5 s (196 451 bytes) e inglesa em 0,6 s
  (200 773 bytes); sem `X-Robots-Tag`; `sitemap.xml` e `llms.txt` a responder; endereço canónico `https://montecasabranca.pt/`;
  `http://montecasabranca.pt/`, `http://www.` e `https://www.` vão todos dar a `https://montecasabranca.pt/` (o `www` por 301,
  com o caminho inteiro); as 312 fotografias respondem todas; portas em cerca de 0,3 s; o certificado que a máquina mostra para
  esses nomes é o dela (válido até 20/10/2027), não o do endereço: **o certificado do endereço só pode ser emitido depois de o
  registo mudar.** Não se fez um segundo pedido de ensaio pela raiz (a conferência da chave já prova a ligação à app e o código é
  o mesmo do ensaio; um segundo cartão era só ruído para o Diogo).
  **(4) Onde está a cadeia.** 1 app enviada ✓ · 2 SQL aplicados ✓ (Diogo, 7/12, cerca das 22h05) · 3 chave ligada ✓ (ensaio e
  raiz) · 4 pedido de ensaio dentro da app ✓ · 5 site na pasta do endereço a sério, verificado ✓ · **6 o Diogo muda o registo do
  endereço na Amen** (o registo do tipo A de `montecasabranca.pt`, que hoje tem `81.88.53.38`, passa a `213.158.93.89`; nada mais:
  nem as linhas do correio, MX e TXT, nem as de `app` e `novo`; o `www` é um atalho para o endereço e vai atrás) **e, uns 20
  minutos depois, manda emitir o certificado** (painel do alojamento → `montecasabranca.pt` → «Gerir» → Let's Encrypt → «Reemitir
  certificado», como fez no `novo.`) · 7 eu verifico pelo endereço a sério e trato do que vem depois. **Desfaz-se** repondo o
  número antigo (o Linktree volta em cerca de 15 minutos). Não sei em que ecrã do painel da Amen está o registo (nunca vi o do
  DNS): por isso lhe pedi a captura se a linha não estiver lá tal e qual.
  **(5) No dia em que ele disser «feito»:** 1.º «Sonda do endereço (só lê)» (o endereço já aponta para `213.158.93.89`?) · 2.º
  «Verificar o site (só lê)», destino raiz, **sem** `maquina` (certificado válido para `montecasabranca.pt` e `www.`; `http` e
  `www`; página nas duas línguas; fotografias; portas) · 3.º escrever no REGISTO («O que está em cada sítio») e em `versoes.json`
  que o endereço já abre o site, com a hora · 4.º dizer-lhe para abrir `montecasabranca.pt/?medir=nao` uma vez em cada aparelho
  dele (o contador do endereço a sério é à parte do do ensaio) · 5.º as pesquisas, que são a prioridade dele: Google Search
  Console e Bing Webmaster Tools (precisam dele: a conta e a prova de que o domínio é dele; o mapa do site é
  `https://montecasabranca.pt/sitemap.xml`), e o aviso direto aos motores (IndexNow), que pede um ficheiro-chave dentro do site,
  logo uma versão 15 só técnica, primeiro no ensaio e depois no endereço a sério · 6.º as ligações com `?utm_source=` (Instagram,
  ficha do Google, o Linktree enquanto existir) · 7.º repetir o teste de captação pelos assistentes duas e seis semanas depois ·
  8.º um pedido de ensaio pelo endereço a sério só se alguma coisa na verificação o pedir, e com ele avisado.
  **(6) Registo.** Ficha da V14 «Publicada» (ensaio e pasta do endereço a sério), a V13 «esteve no ar em `novo.` a 7/12, das
  07h55 às 22h15», a linha nova «O que está em cada sítio» por baixo de «## Versões», e `versoes.json` com `commit` e
  `commit_raiz` (`0ad9ee445b23b97e4f7c2b05f1784b65019141e2`), `etiqueta` `novo-v14` e `etiqueta_raiz` `raiz-v14`. Secção 11 em
  `docs/integracao-app/2026-12-06_live_o_que_falta.md`. Na memória da app: os SQL aplicados, o pedido n.º 1 e o estado do site.
  **A partir daqui qualquer mudança em `site/` é a versão 15:** vai primeiro ao ensaio («Lança») e só depois ao endereço a sério
  (com palavras dele que o digam e o campo `confirmar_raiz`); o `novo.` fica no ar para comparar.
  **Deploys do site:** 1–3 travões · 4 ensaio · 5 real · 6 ensaio · 7 real · 8–13 ensaios · 14 real · 15–18 ensaios · 19 real ·
  20 ensaio · 21 real · 22 ensaio · 23 real · 24 ensaio · 25 real · 26 ensaio · 27 real · 28–29 ensaios · 30 real · 31–32 ensaios ·
  33 real · 34–35 ensaios · 36 real · 37 ensaio · 38 real · 39 ensaio a seco para a raiz · 40 ensaio · 41 real · 42 ensaio · 43 real ·
  44–45 ensaios · **46 real (V14 no ensaio)** · 47 ensaio a seco para a raiz · **48 real para a pasta do endereço a sério (V14)**.
  «Verificar o site (só lê)»: 15 corridas. «Pedido de ensaio (escreve na app)»: 1 corrida.
  **Lições:** (a) sete corridas seguidas (ensaio, envio e verificação do ensaio, o pedido, e ensaio, envio e verificação da raiz) fizeram-se em doze minutos
  porque nenhuma pediu um commit pelo meio: o registo escreve-se no fim, num só commit; (b) antes de dizer ao Diogo «vai tocar-te
  o telemóvel», ler na app a regra da noite: depois das 22h não toca; (c) a página de espera do painel não atrapalha (o
  `.htaccess` do site manda na entrada), mas `…/index.html` escrito à mão ainda a mostra: tira-se da pasta quando calhar, não é
  urgente (a cópia está guardada); (d) o que é do Diogo fazer num painel que eu nunca vi diz-se pelo que ele tem de procurar (a
  linha, o número de hoje, o número novo, o que não tocar) e pede-se a captura se não bater; (e) os registos destas corridas são
  públicos (o repositório continua público): mostram os períodos ocupados do calendário (que o site já mostra a qualquer
  visitante), nunca nomes, contactos nem a chave.
  **Por dizer pelo Diogo:** **«feito» ao registo do endereço na Amen (e ao certificado)** · se a casa recebe 9 ou 10 pessoas ·
  tocar em «Ignorar» no cartão do ensaio, quando o vir · passar o repositório a privado (é ele) · quando calhar, a ficha do Google
  (texto pronto) · o Livro de Reclamações no endereço a sério · o Word do inglês · o resto de antes. **Para o fecho da sessão:**
  S37 (páginas à parte só para quem chega pela pesquisa). **Próxima sugestão: S37.**
  **7/12 (22h33) · «Sonda do endereço (só lê)», corrida n.º 3 (run 47935100611), o estado antes da mudança:** `montecasabranca.pt` → A
  `81.88.53.38` (guardado 900 s), sem registo IPv6; `www.` é um atalho (CNAME) para o endereço; `novo.` e `app.` → `213.158.93.89`;
  correio e servidores de nomes como a 6/12. **A máquina antiga responde `301 Moved Permanently` para `linktr.ee/monte_casa_branca`:**
  é um salto «permanente», que os browsers de quem já lá foi decoram. Depois de o registo mudar, o telemóvel e o computador do
  Diogo (e de quem já abriu o endereço) podem continuar a ir dar ao Linktree durante uns dias: **o primeiro olhar faz-se numa
  janela privada**, e a prova que conta é a minha verificação pelo endereço a sério. Certificados lidos: endereço na máquina antiga
  até 28/1/2027 · ensaio até 6/2/2027 · **app até 7/1/2027** (reler a meio de dezembro: o alojamento costuma renovar sozinho).
  **7/12 (22h36–22h50) · «Devolve de novo os ficheiros em inglês para verificar as tradições. Texto pdf com o português e ingles e o
  word em inglês para correção.»** («tradições» = «traduções».) Antes disso mandou uma captura da conversa e perguntou «O que
  quer dizer esta mensagem? Tem alguma ação minha que devo fazer?»: era a faixa da aplicação do Claude sobre as definições de
  privacidade da conta dele (nada a ver com o site; fecha-se no X; nenhuma ação). **Os dois ficheiros foram refeitos a partir do
  site como está (versão 14) e enviados na conversa:** `docs/conteudos/2026-12-07_ingles_ao_lado_do_portugues.pdf` (18 páginas) e
  `.docx` (28 páginas, A4 deitado, cinco colunas, o inglês para escrever por cima), com a base `.linhas.json` ao lado. **339
  linhas:** as 313 do documento de 6/12 **com os mesmos números** (só mudou o português das linhas 1 e 2, o título e a descrição
  da versão 13) e **26 novas, que nunca tinham sido mostradas lado a lado:** 314 a 316, a letra pequena da versão 12 (rodapé com
  o NIF, privacidade do pedido, Livro de Reclamações preparado e desligado) · 317 a 322, o que só as máquinas leem da versão 14
  (a descrição comprida, as pesquisas, os acessos, os lugares) · 323 a 339, o ficheiro `llms.txt` inteiro. No documento, as
  secções novas (14, 15 e 16) vêm antes do anexo das fotografias, que continua no fim com os números 158 a 313.
  **Ferramenta:** `demo/ferramentas/site/ingles_lado_a_lado.php` faz as linhas novas depois de todas as outras (para os números
  antigos não mudarem) e põe as secções pela ordem de leitura no fim; diz no `--json` quais são as novas (`novas: {de, ate}`), e o
  `ingles_word.cjs` escreve essa frase no cimo do Word. **Regra daqui em diante: um texto novo entra no fim da numeração, nunca
  no meio.** Conferido: o Word passa na validação, lido de volta contra a base dá zero mudanças, e o Word antigo (6/12) lido
  contra a base nova só acusa o português das linhas 1 e 2 e a falta das 26 novas; por isso **a base para ler qualquer Word
  devolvido é a `2026-12-07_….linhas.json`**. Os três ficheiros de 3/12 ficam no repositório como registo (são os da versão
  11). Quando o Word voltar: `python3 demo/ferramentas/site/ingles_do_word.py <devolvido.docx>
  docs/conteudos/2026-12-07_ingles_ao_lado_do_portugues.linhas.json`; aplicar à mão em `site/conteudo.en.php` (e no
  `site/llms.txt` e em `conteudo.en.php` → `'schema'` para as linhas 317 a 339, onde a bateria exige que «8 to 10» venha sempre
  com «beds for 8»); mostrar-lhe antes de publicar; é uma versão nova (a 15), primeiro no ensaio e depois no endereço a sério.
  **Por dizer pelo Diogo:** o Word corrigido, quando quiser · «feito» ao registo do endereço na Amen · o resto de antes.
  **7/12 (22h50–23h15) · «Agora faz um pdf em português com o site com fitos para servir de guia»** («fitos» = «fotos»). Lido
  assim: um guia para quem revê a tradução ver cada texto no seu sítio e cada fotografia ao lado da sua descrição. **Feito e
  enviado na conversa: `docs/conteudos/2026-12-07_guia_do_site_em_portugues.pdf`** (29 páginas, 6,3 MB). O que tem: folha de
  rosto com o modo de usar e a tabela «onde está cada linha» · **o site em português, parte a parte** (capa, cartaz, os três
  capítulos, fecho, Montemor e a ecopista, Nacional 2, onde estamos, «Antes de chegar» com as sete respostas abertas, quem já
  ficou, galeria, contactos), no computador, a 1000 px, **com o número de cada linha do documento do inglês numa marca laranja
  ao lado do texto** · no telemóvel, a barra de baixo, o menu, o botão «Voltar onde estava» e o painel das datas, como abre e
  com os dias escolhidos e a conta feita (aí as marcas vão dentro da linha, antes do texto, porque não há margem) · uma
  fotografia aberta em grande, que é onde se lê a descrição · **as 156 fotografias do site, uma a uma, com o número da linha
  que as descreve e a descrição em português** (20 por folha) · a última folha, «As linhas que não têm imagem», por grupos e
  com o porquê (o título e a descrição do Google, as outras nove frases, os avisos do painel, o que o site escreve sozinho, os
  rótulos, o Livro de Reclamações desligado, o que só as máquinas leem, o `llms.txt`). **105 linhas marcadas nas imagens, 156
  nas fotografias, 78 sem imagem** (339 ao todo).
  **Ferramentas** (`demo/ferramentas/site/guia/`): `guia.sh [linhas.json] [saída.pdf]` monta uma cópia do site como no ensaio
  (sem as portas da app: calendário e tempo de exemplo, conta do site; porta 8796) e corre `guia.cjs` (fotografa e marca: procura
  cada texto do documento dentro da sua parte da página, comparando sem espaços nem maiúsculas; um texto leva uma marca só;
  das frases de quem já ficou só se procura a frase; pistas pelo rótulo «onde» para as linhas que não estão escritas tal e
  qual na página), `guia.py` (corta as capturas altas numa linha lisa, faz as miniaturas, monta a folha) e `ingles_pdf.cjs`
  (que passou a aceitar o texto do rodapé como terceiro argumento). **Os números saem da base das linhas: o guia refaz-se com
  a mesma base do PDF e do Word que a pessoa tem na mão**, e sempre que mudarem textos, fotografias ou a base.
  **Achados ao fazer:** as perguntas de «Antes de chegar» têm `name` no `<details>` (abrir uma fecha as outras): para as
  fotografar todas abertas tira-se o `name` · no site montado sem app a nota do calendário é a de exemplo (linha 93); no site a
  sério é a 92: está dito na última folha · «Capturas» n.º 115 (o commit das ferramentas do inglês, bateria inteira) ficou
  verde em Chromium e em WebKit.
  **Por dizer pelo Diogo:** o Word corrigido, quando quiser · «feito» ao registo do endereço na Amen · o resto de antes.
  **7/12 (23h15) · seis capturas do painel da Amen e «É por aqui?»** (tiradas às 22h52, em `wlcp.amen.pt`). **Resposta: ainda
  não.** É o painel do **alojamento** (Visão geral · Local: Instalar CMS, Domínios e SSL, FTP, SSH, Base de dados, Backups,
  Registros e estatísticas · Segurança: Filtros da Web, Autopatch, Pastas seguras · Avançado: Configurações do PHP, Desempenho e
  cache, Cronjobs, Índice e páginas de erro). O que mostra do site `montecasabranca.pt`: caminho `/www`; `montecasabranca.pt`
  «Hoved» e `www.` «Alias», os dois ligados; **Let's Encrypt «Desativado»** (validade «Não aplicável»); **HTTPS desligado**,
  HTTP/2 e «Forcing HTTPS» ligados; e a janela «Endereços IP» com IPv4 `213.158.93.89` e IPv6
  `2a01:8107:fff0:10c2:0:2:b160:1d7f` e a frase «deve criar os registos A(AAA) necessários, apontando para o endereço IP
  abaixo». **O registo A não se muda aí:** muda-se na gestão do domínio (DNS), noutra parte da área de cliente da Amen, que
  ainda não vi; pedi-lhe a captura dessa tabela antes de mexer. **Correção ao que lhe tinha dito:** no site principal o
  certificado não é «Reemitir» (como foi no `novo.`, onde o Let's Encrypt vinha «Habilitado»); é ligar o Let's Encrypt no «+»
  azul de «Visão geral do SSL» e depois o interruptor «HTTPS», e só depois de o registo apontar para o alojamento. O registo
  IPv6 não é preciso. Secção 11 do documento do live atualizada.
  **7/12 (23h16) · captura do painel de controlo do domínio e «Aqui?»: sim, é aí.** `controlpanel.amen.pt` → `montecasabranca.pt`
  → «DOMÍNIO e DNS» → bloco «Gestão» (Redireccionar e subdomínios · Associação de domínio · Transferir domínios · Alojamento
  Estático · **Configuração DNS** · Dados e documentos · Alteração Proprietário do Domínio). Dito ao Diogo: tocar em
  «Configuração DNS», mandar a captura do que aparecer antes de mudar, e não mexer nas outras opções. A conta tem dois
  alojamentos: «WordPress Free» (leitura minha, por confirmar: é a máquina antiga, `81.88.53.38`, onde está o salto para o
  Linktree) e «Web Hosting Advanced» (o da app, do ensaio e da pasta do site). O painel é do mesmo fabricante do da
  Register.it (a Amen é do mesmo grupo): se a «Configuração DNS» abrir com duas partes, a que interessa é a dos registos (A,
  CNAME, MX, TXT), não a dos servidores de nomes. Nada de identificadores da conta no repositório, que é público.
  **7/12 (23h20–23h30) · O ENDEREÇO A SÉRIO JÁ ABRE O SITE.** O Diogo chegou à tabela certa (`controlpanel.amen.pt` → «DOMÍNIO e
  DNS» → «Configuração DNS» → «Editar zona DNS», que abre «Registros DNS» em `wlcp.amen.pt`; «Modificar servidores DNS» não se
  toca) e mudou a linha A de `montecasabranca.pt` de `81.88.53.38` para `213.158.93.89` (TTL 900; «Salve»). «Sonda do endereço»,
  corrida n.º 4 (run 47943791986), minutos depois: `montecasabranca.pt` e `www.` → `213.158.93.89`; `http://` e `www.` vão dar a
  `https://montecasabranca.pt/` (HTTP 200); `/en/`, `robots.txt` e `sitemap.xml` respondem 200. **Falta o certificado:** a máquina
  ainda mostra o dela (`tb-be04-…teamblue-ops.net`), logo os browsers avisam. Pedido ao Diogo: Local → «Domínios e SSL» → «+»
  azul (Let's Encrypt) e depois o interruptor «HTTPS». Depois do «feito»: «Verificar o site (só lê)» destino raiz sem `maquina`,
  REGISTO («O que está em cada sítio») e `versoes.json`, `?medir=nao` nos aparelhos dele, e as pesquisas (Search Console, Bing).
  **7/12/2026 (23h55) · O SITE ESTÁ LIVE EM `montecasabranca.pt` (versão 14, commit `0ad9ee4`, etiqueta `raiz-v14`).** O «+» azul
  de «Visão geral do SSL» era para colar um certificado de fora (erro meu; o Diogo fechou a janela sem escrever nada); o que liga
  o Let's Encrypt é o interruptor «HTTPS» de «Configurações SSL» (ligado às 23h30; a linha passou a «Habilitado» e o certificado
  saiu às 23h50, cerca de 20 minutos depois; válido até 7/3/2027 para `montecasabranca.pt` e `www.`). **«Verificar o site (só
  lê)», corrida n.º 17** (run 47948362462, destino raiz, sem `maquina`): página em 1,4 s, `/en/` em 1,2 s; `http://`, `http://www.`
  e `https://www.` vão dar a `https://montecasabranca.pt/`; sem `noindex`; `robots.txt` com o sitemap; `sitemap.xml` e `llms.txt`;
  endereço canónico certo; calendário e conta a virem da app; as 312 fotografias respondem; contador a postos; nada pedido a
  outros sítios. (A n.º 16, às 23h49, falhou só por o certificado ainda não ter saído.) Sonda: 6 corridas e mais as da vigia.
  **O salto antigo para o Linktree** está no alojamento antigo («WordPress Free», `lhwp3288.webapps.net`, `81.88.53.38`):
  `controlpanel.amen.pt` → «DOMÍNIO e DNS» → «Redireccionar e subdomínios» → bloco «WordPress Free» → «ADMINISTRAR» → «Redirects»
  (301 de `montecasabranca.pt`, com `www`, para `linktr.ee/montecasabranca`). O Diogo quis só saber onde está; não se apaga
  (serve de volta atrás: repor o número antigo na linha A). Na mesma página, o «Web Hosting Advanced» já é o «Alojamento
  primário»; «Definir como Alojamento Primário» não se toca. No painel do alojamento há um quinto site, `semear.montecasabranca.pt`,
  que não é deste projeto. **A seguir:** `?medir=nao` nos aparelhos do Diogo · Search Console e Bing (com ele) · IndexNow
  (versão 15, técnica) · ligações com `?utm_source=` · repetir o teste de captação a 21/12 e a 18/1 · o `index.html` de espera
  na pasta da raiz. **Próxima sugestão: S37.**
  **8/12/2026 (00h00–00h30) · «A PRIMEIRA FOTO ARRASTA AO DESLIZAR» · A VERSÃO 15 ESTÁ NO ENSAIO `novo.` (deploy n.º 50, commit
  `c5237ad`, etiqueta `novo-v15`); o endereço a sério continua na 14.** Vídeo do Diogo, já em `montecasabranca.pt`: ao rolar a
  capa, a fotografia vai aos solavancos («Só mesmo na foto da entrada … Tens de resolver isto»; «não aconteceu no v14 no teste»).
  Causa provável, não provada (o código era o mesmo): a paralaxe da capa era feita pelo `site.js` a cada aviso de rolagem, e o
  iPhone entrega-os atrasados quando está ocupado (primeira visita, a descarregar as fotografias). **V15:** onde há
  `animation-timeline: scroll()` (o Safari do iPhone dele tem: o texto da capa já se apagava por essa via), a folha de estilos
  move a `.hero-fundo` (`@keyframes capa-fica`, 0 → 25vh em 100vh de rolagem) e o `capa()` do `site.js` sai logo; nos browsers
  antigos fica o JavaScript; no computador com rato, `animation: none` (fotografia presa). Bateria local e «Capturas» n.º 122
  verdes; ensaio a seco n.º 49 e envio n.º 50 (só três ficheiros). **Regra confirmada pela própria sessão:** «tens de resolver
  isto» não é «Lança»; o envio só foi depois de ele escrever «Lanca». **Falta:** o olho dele no iPhone em `novo.` → palavras dele
  para o endereço a sério → ensaio a seco e envio para a raiz com `confirmar_raiz` → «Verificar» → `commit_raiz` e `raiz-v15`.
  **Deploys do site:** … 48 real (raiz, V14) · 49 ensaio · **50 real (V15 no ensaio)**. «Verificar»: 17 corridas.
  **8/12/2026 (00h50) · A VERSÃO 15 ESTÁ EM `montecasabranca.pt` (deploy n.º 52, commit `7f7afbc`, etiqueta `raiz-v15`).** O Diogo viu
  a V15 no iPhone em `novo.`: «O novo está ok. Não salta». Ensaio a seco para a raiz n.º 51 (só `versao.json`, `site.css`, `site.js`);
  pergunta «Levo a versão 15 para montecasabranca.pt?» → «Sim» → envio a sério n.º 52 com `confirmar_raiz`: HTTP 200 à primeira, chave
  da app aceite, médias OK. «Verificar o site (só lê)» n.º 18 (raiz, endereço a sério): tudo certo, 312 fotografias, certificado até
  7/3/2027. `versoes.json` com `commit_raiz` e `raiz-v15`. **O ensaio e o endereço a sério estão os dois na versão 15; qualquer mudança
  em `site/` é a versão 16.** Também dito ao Diogo: o alojamento na Amen é «Alojamento» (partilhado), não VPS.
  **Deploys do site:** … 50 real (V15 no ensaio) · 51 ensaio para a raiz · **52 real para a raiz (V15)**. «Verificar»: 18 corridas.
  **A seguir:** `?medir=nao` nos aparelhos dele · Search Console e Bing (com ele) · IndexNow · `?utm_source=` · repetir o teste de
  captação a 21/12 e a 18/1 · o `index.html` de espera na pasta da raiz · passar o `actions/checkout` para Node.js 24. **Próxima sugestão: S37.**
  **8/12 (01h) · o Diogo viu a V15 em `montecasabranca.pt` no iPhone (vídeo): «Parece ok agora».** Registado na ficha da V15. O defeito da capa fica fechado.
  **8/12/2026 (01h05–01h40) · «Via instagram aparece assim» · A VERSÃO 16 ESTÁ NO ENSAIO `novo.` (deploy n.º 54, commit `e42f921`,
  etiqueta `novo-v16`); o endereço a sério continua na 15.** Vídeo do Diogo com o site aberto de dentro do Instagram. Medido quadro a
  quadro (`ffmpeg` + um guião de medida na pasta de trabalho): a fotografia da capa anda certa (0,75 da página, sem saltos); o defeito é
  **a página saltar para trás** quando a barra de cima do Instagram encolhe ou volta: o browser de dentro da aplicação muda a altura do
  ecrã e a capa (`100svh`), o cartaz e as fotografias grandes mudavam com ela. **V16:** `site.js` → `ecraFixo()` mede `innerHeight` uma
  vez (`--ecra`, classe `ecra-fixo` no `<html>`), só volta a medir se a largura mudar, e não corre com rato; `site.css` → regras
  `html.ecra-fixo …` para `.hero`, `.cartaz`, `.banda` e `.banda-media`. Provado em Chromium (mudar a altura do ecrã não mexe em nada);
  o Instagram a sério não se abre daqui. Sem capturas novas no registo (nada muda no que se vê). **Falta:** o olho dele pelo Instagram
  em `novo.` → palavras dele para o endereço a sério → ensaio a seco e envio para a raiz com `confirmar_raiz` → «Verificar» →
  `commit_raiz` e `raiz-v16`. **Lição:** `svh` não é fixo nos browsers de dentro das aplicações; e ler o fim de uma bateria pela linha
  «saída N», não por uma palavra que também aparece a meio do registo. **Deploys do site:** … 52 real (raiz, V15) · 53 ensaio ·
  **54 real (V16 no ensaio)**. **Próxima sugestão: S37.**
  **8/12/2026 (01h39) · «Lança quando acabar e passa logo para live» · A VERSÃO 16 ESTÁ EM `montecasabranca.pt` (deploy n.º 56,
  commit `104b68b`, etiqueta `raiz-v16`).** Ensaio a seco para a raiz n.º 55 (os mesmos três ficheiros) → envio a sério n.º 56 com
  `confirmar_raiz` → «Verificar o site (só lê)» n.º 19 verde. O ensaio e o endereço a sério estão os dois na 16; qualquer mudança em
  `site/` é a versão 17. **Por dizer pelo Diogo:** se pelo Instagram a página já não salta (só o telemóvel dele o prova).
  **Deploys do site:** … 53 ensaio · 54 real (V16 no ensaio) · 55 ensaio para a raiz · **56 real para a raiz (V16)**. «Verificar»: 19.
  **8/12/2026 (11h–11h55) · DOIS VÍDEOS PELO INSTAGRAM · A VERSÃO 17 ESTÁ NO ENSAIO E EM `montecasabranca.pt` (deploys n.º 58 e
  n.º 60, commit `2172c27`, etiquetas `novo-v17` e `raiz-v17`).** Palavras do Diogo: «Consegues tratar este pulo brusco da régua de
  baixo?» («régua de baixo» = a barra Menu · Contacto · Verificar disponibilidade; o primeiro vídeo só tinha meio segundo de página,
  perguntei, e o segundo mostrou-o) e «Em qualquer momento que se abrir a página via instagram ou outra localização a página tem de
  começar sempre pelo início … quando vejo a página e volto atrás ao insta e volto à página ela arranca de onde está. Só uns
  segundos de espera depois é que volta ao início». **V17 (só `site.js`):** `barraSuave()`: quando a altura do ecrã muda sem a
  largura mudar (a barra do Instagram a aparecer ou desaparecer), a `.dock-interior` parte do sítio antigo e desliza 0,3 s até ao
  novo (saltos entre 8 e 180 px; não com «reduzir movimento») · `comecarNoInicio()`: `history.scrollRestoration = 'manual'`; vai ao
  cimo em `pageshow` guardado e ao voltar de mais de 2,5 s escondida; não mexe com uma camada aberta nem quando a saída foi por uma
  ligação da própria página (exceções minhas, ditas ao Diogo). Provado em Chromium; bateria local e «Capturas» n.º 129 verdes;
  ensaios a seco n.º 57 e 59; «Verificar» n.º 20 verde. Sem capturas novas no registo. Pergunta feita antes («lanço no ensaio e
  passo logo para montecasabranca.pt?») → «Sim». **Qualquer mudança em `site/` é a versão 18.** **Por dizer pelo Diogo:** pelo
  Instagram, se a página já não salta (V16), se a barra já desliza e se começa pelo início (V17).
  **Deploys do site:** … 56 real (raiz, V16) · 57 ensaio · 58 real (V17 no ensaio) · 59 ensaio para a raiz · **60 real para a raiz
  (V17)**. «Verificar»: 20. **Lição:** quando um vídeo dele não mostra o defeito, dizê-lo e fazer uma pergunta só. **Próxima sugestão: S37.**
  **8/12/2026 (12h18–12h45) · «Ainda se mantém o salto» (vídeo pelo Instagram com a V17) · A VERSÃO 18 ESTÁ NO ENSAIO E EM
  `montecasabranca.pt` (deploys n.º 62 e n.º 64, commit `2583ac8`, etiquetas `novo-v18` e `raiz-v18`).** Medido quadro a quadro: quando a
  barra do Instagram volta, a nossa barra salta num só quadro (antes de qualquer código correr) e só depois desliza; com a barra do
  Instagram escondida vê-se uma tira da página por baixo da nossa. A V17 (deslizar depois do salto) não chegava. **V18:** só nas janelas
  das aplicações (`site.js` → `barraSuave()`: identificação do browser com Instagram/FBAN/FBAV, ou iPhone sem «Safari/»; `?barra=dentro`
  força para testes), a barra fica presa ao cimo (`.dock.dock-solta`) e o código leva-a ao fundo (`translate3d` até `innerHeight` menos a
  altura dela, 0,28 s quando a altura muda); `.dock-interior::after` tapa com a cor da barra o que fica por baixo. No Safari nada muda.
  Provado em Chromium a fazer-se passar pelo Instagram; bateria local e «Capturas» n.º 131 verdes; ensaios a seco n.º 61 e 63;
  «Verificar» n.º 21 verde. Pergunta feita antes («lanço no ensaio e passo logo para montecasabranca.pt?») → «Sim». **Qualquer mudança em
  `site/` é a versão 19.** **Por dizer pelo Diogo:** pelo Instagram, se a barra já não salta. **Deploys do site:** … 60 real (raiz, V17) ·
  61 ensaio · 62 real (V18 no ensaio) · 63 ensaio para a raiz · **64 real para a raiz (V18)**. «Verificar»: 21. **Lições:** um salto
  que o browser desenha antes de avisar o código não se corrige a reagir ao aviso: tira-se a peça do sítio que salta; um comando com
  `rm` de caminho relativo é recusado pela sessão (usar uma pasta nova). **Próxima sugestão: S37.**
  **8/12 (tarde) · o Diogo viu a V18 pelo Instagram: «Está ok.»** Registado na ficha da V18. O salto da barra de baixo fica fechado.
