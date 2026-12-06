# As mensagens de quem quer vir caem na app, e o DVM prepara e envia a resposta (pedido do Diogo, 6/12/2026)

**Estado: registado; por fazer.** É trabalho na app (temas APP e AGENTE), não no site. O site já está feito para entregar os
pedidos do formulário à app. Este documento guarda o pedido com as palavras do Diogo, o que já existe, o desenho por canal e a
ordem proposta. **Recado por copiar** para a memória da app (`appmontecasabranca/CLAUDE.md`, secção 10, «Recados para a app») na
primeira sessão que lá puder escrever: esta sessão só lê a app.

## 1. As palavras dele

> Sobre o site e as mensagens, as de por email que sejam para o email mas têm de ir direto à app para que o dvm possa preparar a
> resposta e enviar. Essa tem de ser um upgrade a fazer. Não terei tempo para uma resposta email nem quero perder as hipóteses de
> resposta. O mesmo para as mensagens no formulário do site. E o mesmo para as mensagens de WhatsApp.

Lido assim: **nenhuma mensagem de um possível hóspede pode depender de ele ir ver uma caixa de correio.** Chegue por onde chegar,
tem de aparecer na app (com aviso no telemóvel), já com a resposta preparada pelo DVM; ele diz «sim» e a app envia.

## 2. O que existe hoje

**No site (versão 11):** três maneiras de pedir datas, no painel «Verificar disponibilidade» e em «Contactos».
- *Pedir estas datas* (formulário): o site entrega o pedido à porta #191 da app. **A porta ainda não existe**; por isso hoje o
  pedido fica num ficheiro do servidor e segue por email para `geral@`, e quem pede lê «não foi possível registá-lo na agenda».
- *WhatsApp*: abre o WhatsApp do visitante com a mensagem já escrita (datas, pessoas, valor), para o número do Monte.
- *Email*: abre o correio do visitante com a mensagem já escrita, para `geral@montecasabranca.pt`.

**Na app (DVM, #194 a #199):**
- lê o correio por IMAP, só leitura (`correio_ler`), e faz «capturas» em Avisos (reserva nova, pedido, alteração…), com aviso no
  telemóvel; a varredela corre a pedido ou, se ligada, uma vez por semana. A 1/11 o DVM dizia que o login das duas caixas estava a
  ser recusado: **está por confirmar se a leitura do correio funciona hoje**;
- propõe ações que só correm com o «sim» dele (17 tipos: criar a reserva de um pedido, email de confirmação, editar…); **ainda
  não tem «responder a um email» nem «responder no WhatsApp»**;
- lê capturas de ecrã e PDF pelo clipe (#198, #199).

## 3. O desenho, canal a canal

### 3.1 Formulário do site → app (o primeiro; é a porta #191, já desenhada)

1. A porta `site_prereserva.php` na app, pelo contrato (`docs/integracao-app/contrato_portas_v1.md`, secção 3): cria a reserva
   «Por confirmar» com os dados do pedido, recusa datas ocupadas, confirma o valor, limita abusos e **avisa o telemóvel**
   («Pedido do site: Ana Martins, 14–17/mai, 1 170 €»).
2. Novo no DVM: ao chegar um pedido do site, **prepara logo a resposta** (email na língua do pedido, com as datas, o valor e os
   passos seguintes, no tom dos textos da casa) e deixa-a como proposta; com o «sim», a app envia e regista.
3. No site: a chave partilhada (`SITE_CHAVE`) no servidor do ensaio e, depois, no do endereço a sério. Mais nada: o formulário,
   as mensagens e os testes já lá estão.

Com isto o visitante passa a ler «Recebemos o vosso pedido para … (n.º 2027_03). O Diogo responde em breve por WhatsApp ou email.»

### 3.2 Email para `geral@` → app

1. A leitura do correio passa a correr sozinha, de hora a hora, com o relógio que a app já usa para os calendários, e só para as
   mensagens novas (hoje é a pedido ou semanal).
2. Uma mensagem de um possível hóspede vira aviso no telemóvel, com a **resposta preparada** pelo DVM.
3. Novo no DVM: «responder a este email». Com o «sim», a app envia pelo correio do Monte, na mesma conversa, e regista.
4. A confirmar antes: as credenciais de leitura da caixa `geral@` (ponto em aberto de 1/11).

As mensagens que chegam às plataformas (Airbnb, Booking, Vrbo) respondem-se nas plataformas; o DVM pode preparar o texto, mas não
o envia por lá.

### 3.3 WhatsApp → app (o que pede estudo e uma decisão dele)

- Para a app **receber e enviar** mensagens de WhatsApp é preciso a ligação oficial da Meta para empresas (WhatsApp Business
  Platform). É a fase 4 do DVM e o `#92` da lista da app (go/no-go).
- O que se sabe, **por confirmar na sessão própria**: o número passa a estar ligado a essa plataforma e pode deixar de funcionar
  na aplicação normal do WhatsApp (existe um modo em que a aplicação WhatsApp Business e a ligação convivem; falta confirmar se
  está disponível em Portugal); só se pode responder livremente até 24 horas depois da última mensagem do hóspede (fora disso,
  só com modelos de mensagem aprovados); tem custo por mensagem em alguns casos; pede uma conta de empresa verificada na Meta.
- Mexe com a maneira como ele trabalha hoje (as mensagens que a app prepara e ele envia do WhatsApp do telemóvel), por isso não
  se faz de passagem.
- **Até lá, já funciona:** uma captura de ecrã da conversa no clipe do DVM, «prepara a resposta», e ele cola-a no WhatsApp.

## 4. Ordem proposta

| Passo | O quê | Onde | Depende de |
|---|---|---|---|
| 1 | Portas de leitura: calendário (#189) e conta (#190) | app | «sim» dele ao trabalho na app |
| 2 | Formulário → app (#191), com aviso no telemóvel | app e chave no site | passo 1 feito na mesma sessão |
| 3 | DVM prepara a resposta a um pedido do site e envia com o «sim» | app (DVM) | passo 2 |
| 4 | Email → app, de hora a hora, com resposta preparada e envio com o «sim» | app (DVM) | leitura da caixa `geral@` a funcionar |
| 5 | WhatsApp → app | app (DVM, fase 4) | estudo e go/no-go do `#92` |

Os passos 1 a 3 são os que o Claude recomenda fazer **antes** do live (decisão D1 de
`docs/integracao-app/2026-12-06_live_o_que_falta.md`). Os passos 4 e 5 são melhorias a seguir.

## 5. O que é preciso do Diogo

- O «sim» para o trabalho na app a partir da conversa do site (o repositório da app tem de ser junto com escrita; aparece-lhe um
  pedido de autorização), e o «Lança» da app no fim, como sempre.
- Colar uma vez a chave partilhada num segredo do GitHub do site (`SITE_CHAVE`) e no `config.php` da app (o Claude diz onde;
  a chave nunca passa pela conversa).
- Para o passo 4: confirmar a palavra-passe de leitura da caixa `geral@` no `config.php` da app.
- Para o passo 5: decidir depois do estudo.
