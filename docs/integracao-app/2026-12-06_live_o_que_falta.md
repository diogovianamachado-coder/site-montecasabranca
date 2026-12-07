# O «live» em `montecasabranca.pt`: o que está decidido, o que falta decidir e o que ficou preparado (6/12/2026)

**Para que serve:** o Diogo perguntou, a 6/12, com a versão 11 no ar no ensaio: «O que é que falta decidir para entrar em live?»
e mandou: «Começa a preparar a parte técnica para ficar live». Este documento é a resposta por extenso. A versão curta foi-lhe
dada na conversa. **Nada foi enviado para o servidor por causa disto**: o ensaio continua na versão 11 e o endereço a sério
continua a abrir o Linktree.

## 0. As palavras do Diogo (6/12/2026, à noite)

> O que é que falta decidir para entrar em live?
> Vamos para o live com o inglês como está. Entretanto tratamos dessa parte e fazemos um upgrade na versão live.
> Emite o teu pdf do inglês com um word para trabalho direto nessas mensagens.
> Sobre o site e as mensagens, as de por email que sejam para o email mas têm de ir direto à app para que o dvm possa preparar a
> resposta e enviar. Essa tem de ser um upgrade a fazer. Não terei tempo para uma resposta email nem quero perder as hipóteses de
> resposta. O mesmo para as mensagens no formulário do site. E o mesmo para as mensagens de WhatsApp.
> Começa a preparar a parte técnica para ficar live

## 1. O que fica decidido por estas palavras

1. **O site vai para o endereço a sério com o inglês como está.** O inglês revê-se depois e entra como melhoria da versão que
   estiver no ar. Para isso seguiu o Word (`docs/conteudos/2026-12-03_ingles_ao_lado_do_portugues.docx`, com os mesmos números
   do PDF): escreve-se por cima da coluna «English» e, quando voltar, `demo/ferramentas/site/ingles_do_word.py` diz o que mudou,
   linha a linha.
2. **As mensagens de quem quer vir têm de cair na app**, para o DVM preparar a resposta e a enviar: as do formulário do site,
   as de email e as de WhatsApp. É uma melhoria a fazer. Registo próprio, com o desenho por canal:
   `docs/integracao-app/2026-12-06_mensagens_para_a_app.md`.
3. **A parte técnica do live começa já**, do lado do site (secções 2, 4 e 5).

## 2. O que a preparação mostrou (três factos que mudam o plano)

### 2.1 O endereço a sério aponta para outra máquina

Lido de fora, sem tocar em nada, pelo workflow novo «Sonda do endereço (só lê)» (corridas n.º 1 e 2, 6/12):

| Nome | Para onde aponta | O que responde |
|---|---|---|
| `montecasabranca.pt` e `www.` | `81.88.53.38` (`lhwp3288.webapps.net`, a máquina **antiga** da Amen) | Salto para `linktr.ee/monte_casa_branca` (só na entrada; o resto dá «não encontrado»). Certificado válido para os dois nomes até 28/1/2027 |
| `novo.` e `app.` | `213.158.93.89` (a máquina do alojamento, onde estão a app e o ensaio) | O ensaio e a app, com certificado |

- A máquina do alojamento **já conhece** `montecasabranca.pt` e `www.`: quando se lhe pergunta por esses nomes responde com a
  página de espera do painel («Website Coming Soon»), que é o que está hoje na pasta da raiz (`/www`). Passa o `http` para
  `https` sozinha. **Não tem certificado** para esses nomes (mostra o da própria máquina), porque o endereço não aponta para ela.
- O registo do DNS é guardado 15 minutos pelos outros servidores (900 s). Os servidores de nomes são os da Amen.
- **Consequência:** pôr o site na pasta da raiz não muda nada para o público. O live acontece quando o Diogo mudar, no painel
  da Amen, o registo do endereço para a máquina do alojamento, e o certificado for emitido lá. **Desfaz-se** repondo o número
  antigo (15 minutos).
- **Vantagem:** dá para pôr o site na raiz, vê-lo e testá-lo por inteiro na máquina do alojamento, e só depois mudar o endereço.

### 2.2 Um pedido de datas, hoje, sem a app

O site está feito para entregar o pedido à app (porta #191). Enquanto essa porta não existir (`site/api/prereserva.php`):

- quem pede lê **«Anotámos o pedido para …, mas não foi possível registá-lo na agenda.»** e o convite para falar por WhatsApp ou email;
- o pedido fica escrito num ficheiro do servidor (`cache/pedidos.log`) e segue um email para `geral@montecasabranca.pt`, enviado
  pela função de correio do alojamento, em nome de `site@…`. **Esse email nunca foi posto à prova** e pode cair no lixo: o
  domínio só autoriza a enviar correio os servidores do serviço de email (ver 2.3).

Isto serve para um ensaio. Para um site a sério, com o Diogo a dizer «não terei tempo para uma resposta email nem quero perder
as hipóteses de resposta», não serve.

### 2.3 O correio do domínio

- Quem recebe o correio: `mail-pt.securemail.pro` (o serviço de email da Amen). Mudar o endereço do site não mexe nisto.
- Quem pode enviar em nome do domínio: `v=spf1 include:spf.webapps.net ~all`; política `DMARC p=none` (nada é rejeitado, mas o
  que vier de outros servidores pode ser marcado como suspeito).

## 3. O que falta o Diogo decidir

| N.º | Decisão | Recomendação do Claude |
|---|---|---|
| **D1** | **Ligar o site à app antes do live** (calendário a sério, conta e pedidos a entrarem na app, com aviso no telemóvel), ou entrar já e ligar depois? | **Ligar antes.** Sem isso o calendário diz «indisponível» e cada pedido acaba em «não foi possível registar» (2.2). São as três portas já previstas (#189, #190, #191). É trabalho na app: precisa do «sim» dele para se fazer a partir desta conversa (como a 18/10) e de um «Lança» da app no fim |
| **D2** | **O Linktree deixa de abrir** em `montecasabranca.pt` (continua no endereço dele, `linktr.ee/monte_casa_branca`). O site não tem ligações para as plataformas | Confirmar. É o que resulta das regras dele; fica dito para não ser surpresa. No Linktree pode pôr-se uma ligação para o site |
| **D3** | **Letra pequena legal**: o NIF da firma junto à morada, uma linha de privacidade ao pé do pedido de datas e a ligação para o Livro de Reclamações no rodapé | Pôr, em letra pequena, e confirmar com o contabilista. É o habitual num site português de uma empresa; o Claude não é jurista |
| **D4** | **Fotografias**: confirmar por escrito que pode usar todas no site (as do Rodrigo e as de máquina dos anúncios, incluindo as de Montemor) | Uma frase dele chega; fica no `docs/fotografia/creditos.md` |
| **D5** | **Repositório do GitHub outra vez privado** antes do live | Sim (tem os números do negócio no histórico). É um minuto nas definições; o Claude continua a entrar |
| **D6** | **Quando**: o dia e a hora de mudar o endereço | Uma noite de semana, tarde: durante uns minutos, até o certificado ser emitido, quem entrar pode ver um aviso do browser |

Fora desta lista, por já estar decidido ou não travar o live: o inglês (vai como está); a revisão do inglês; as fotografias do
Instagram; as mensagens de email e de WhatsApp a caírem na app (melhoria seguinte, ver o outro documento).

## 4. O plano do dia do live (por ordem; quem faz o quê)

1. **Claude, com o «sim» ao D1:** as portas na app (#189 calendário, #190 conta, #191 pedidos), pelas regras da app (ensaio,
   testes, «Lança» da app), e a chave partilhada entre o site e a app (`SITE_CHAVE`, um segredo do GitHub que o Diogo cola uma vez).
2. **Claude:** versão 12 do site, só de preparação (secção 6), publicada primeiro no ensaio, com o «Lança» de sempre.
3. **Claude, com o «Lança» do endereço a sério:** envio para a pasta da raiz na máquina do alojamento. O público ainda não vê
   nada (o endereço ainda aponta para a máquina antiga). Verificação completa nessa máquina («Verificar o site (só lê)», destino
   raiz, com o campo «maquina»).
4. **Diogo, no painel da Amen:** mudar o registo do endereço para a máquina do alojamento (o Claude diz onde e para que número;
   convém uma captura do ecrã do DNS antes) e mandar emitir o certificado («Reemitir certificado», como no ensaio).
5. **Claude:** verificação pelo endereço a sério (certificado, `http` e `www`, página nas duas línguas, fotografias, calendário,
   conta, um pedido de ensaio que tem de aparecer na app) e registo.
6. **Se correr mal:** o Diogo repõe o número antigo no painel (o Linktree volta em 15 minutos). No servidor, o que estava na
   pasta da raiz fica guardado (secção 5).

## 5. O que ficou preparado a 6/12 (em `main`, sem enviar nada)

- **`deploy-site.yml`, destino «raiz»:** pasta por omissão pela convenção da Amen (`…/www`); um envio a sério só corre com a
  confirmação escrita no campo `confirmar_raiz` (o endereço, por extenso), que é o «Lança» do endereço a sério; travões novos (não
  pode ser um subsite, nem a pasta-mãe do alojamento, nem ter uma app lá dentro); **no cimo da pasta nada se apaga** (o que lá
  estiver e não for do site fica); o `.well-known/` nunca se toca; as regras do rsync são provadas numa pasta de ensaio antes de
  cada envio; no primeiro envio a sério, o que está no cimo da pasta é copiado para `cache/antes-do-site-<data>/`; a lista da
  pasta escreve-se sem nomes (o repositório é público); o calendário de exemplo nunca vai para a raiz; a verificação depois do
  envio pergunta diretamente à máquina do alojamento enquanto o endereço não mudar.
- **`verificar-site.yml`:** provas próprias do endereço a sério (pode ser encontrado, `robots.txt` e `sitemap.xml`, endereço
  canónico, calendário que não é de exemplo, onde vai parar quem escreve `http` ou `www`), validade do certificado, e o campo
  `maquina` para ver o site na máquina do alojamento antes de o endereço mudar.
- **`sonda-dominio.yml`** (novo, só lê): o que respondem os endereços do Monte, os certificados e o correio do domínio.
- **Provado na máquina da sessão**, numa pasta falsa: os travões param nos três casos errados; a confirmação escrita é pedida; a
  cópia do que lá está fica feita; um envio completo não apaga nada do cimo da pasta, e um segundo envio com uma fotografia a
  menos tira só essa fotografia.
- **Ensaio a seco para a raiz** (sem enviar nada): ver a secção 8.

## 6. O que entra na versão 12 (só preparação; não muda o que se vê, salvo a letra pequena do D3)

- `www.montecasabranca.pt` passa para `montecasabranca.pt` (hoje a máquina do alojamento serviria as duas formas em duplicado).
- Os tipos de letra passam a ser servidos pelo próprio site, em vez de virem dos servidores do Google (menos um serviço de fora
  e mais depressa a abrir).
- Com o «sim» ao D3: o NIF na linha legal do rodapé, a linha de privacidade ao pé do pedido e a ligação para o Livro de Reclamações.
- Sem o «sim» ao D1 (se o live for antes da app): a mensagem de quem pede datas deixa de dizer «não foi possível registar», e o
  aviso por email passa a sair pelo servidor de correio do domínio. Não é o recomendado.

## 7. Depois do live (não trava)

- Google Search Console e Bing (o Diogo confirma que o endereço é dele; o Claude dá os passos) e a ficha do Google Maps a apontar
  para o site.
- Medir uma vez por mês, nos três assistentes, o que respondem a «casa para 8 com piscina perto de Évora».
- A revisão do inglês (pelo Word) e as fotografias do Instagram.
- As mensagens de email e de WhatsApp a caírem na app (o outro documento).
- A app tem o certificado a acabar a 7/1/2027 (31 dias a 6/12): o alojamento renova sozinho; voltar a ler com a sonda a meio de
  dezembro.

## 8. O ensaio a seco para a raiz (deploy n.º 39, 6/12/2026, 21h03; nada foi enviado)

Corrida 47701278716, commit `017fcb6`, com os testes «Capturas» n.º 101 verdes.

- **A pasta:** a da convenção (`…/www`) existe e passa os travões (não é um subsite, não é a pasta-mãe, não tem a app lá dentro).
- **O que lá está hoje:** uma só coisa, `index.html`, com 691 bytes, de 5/8/2026: a página de espera do painel («Website Coming
  Soon»), a mesma que a máquina do alojamento mostra quando se lhe pergunta pelo endereço a sério (2.1). Não há mais nada, nem
  regras de servidor, nem o salto para o Linktree (esse vive na máquina antiga).
- **As regras do rsync** foram provadas na máquina do GitHub antes de se falar com o servidor.
- **O que o envio a sério faria:** entram os 355 ficheiros do site em 15 pastas (77 488 695 bytes, igual ao byte ao que está no
  ensaio); **nada é apagado nem alterado**; a página de espera fica onde está, sem efeito (a entrada passa a ser a do site) e com
  cópia guardada.
- A versão 11 é reconhecida como nova na raiz; a etiqueta `raiz-v11` nasceria no fim de um envio a sério.

**Deploys do site:** … · 37 ensaio · 38 real (V11 no ensaio) · **39 ensaio a seco para a raiz**.

## 9. As respostas do Diogo (6/12/2026, cerca das 22h) e o que se seguiu

As palavras dele, pela ordem das decisões D1 a D6 da secção 4, mais um pedido novo:

> 1. Sim
> 2. O Linktree vai desaparecer depois deste processo. Pode co-existir mas depois é para acabar
> 3. NIF sim. Linha da privacidade sim. Ando livro de reclamações online deixa preparado mas não vamos colocar. Preciso perceber
>    melhor se faz sentido.
> 4. Sim está confirmado.
> 5. Ok
> 6. Podes avançar quando estiver pronto. Não é necessário esperar.
> 7. Colocar um contador de leeds do site. Quem vê, de onde, por onde, tempo de permanecia e outras kpi que usualmente os
>    especialistas querem ver num site. E coloca na app um novo kpi para medir o site

| N.º | Decisão | O que ficou |
|---|---|---|
| 1 (D1) | **Sim: ligar o site à app antes do live.** | Feito na app, a partir desta conversa, com o repositório da app junto com escrita: portas #189, #190 e #191 (commit `ebc9b50` da app) e a porta dos totais do contador, #201 (commit `dd75dcb`); contrato v1.2 em `contrato_portas_v1.md`. Testes da app verdes no GitHub; ensaio a seco do envio da app lido. Falta o «Lança» da app, que é dele, e depois … → Dados técnicos → Versão → «Aplicar 2 ficheiros». |
| 2 (D2) | **O Linktree deixa de abrir no endereço; pode coexistir e depois acaba.** | Sem nada a fazer no site. O Linktree continua em `linktr.ee/monte_casa_branca` enquanto ele quiser; quando o endereço do site mudar, quem escrever `montecasabranca.pt` cai no site. |
| 3 (D3) | **NIF: sim. Linha de privacidade: sim. Livro de Reclamações: preparado, mas não se põe.** | Versão 12 do site: NIF na linha legal do rodapé; uma linha de privacidade ao pé do pedido de datas; a ligação para o Livro de Reclamações fica escrita no código e desligada (`contactos.livro_reclamacoes`), à espera de ele perceber se faz sentido (explicado na conversa; a confirmar com o contabilista). |
| 4 (D4) | **Sim, está confirmado:** pode usar no site todas as fotografias que lá estão. | Escrito em `docs/fotografia/creditos.md`, com a data. |
| 5 (D5) | **Ok: o repositório do site volta a privado.** | A fazer depois de os workflows estarem preparados para isso (minutos e artefactos de um repositório privado). |
| 6 (D6) | **Pode avançar quando estiver pronto, sem esperar por um dia.** | Lido como: o Claude envia a versão para o ensaio e, quando a cadeia estiver completa, para a pasta do endereço a sério, sem esperar por uma noite marcada. A mudança do endereço no painel da Amen continua a ser dele, e o «Lança» da app também. |
| 7 (novo) | **Um contador do site** (quem vê, de onde, por onde, tempo de permanência e os indicadores habituais) **e um KPI novo na app** para medir o site. | Versão 12 do site: medição própria, sem cookies e sem serviços de fora. Na app (#201): os totais chegam de hora a hora e vêem-se em … → KPI → Site. Desenho em `docs/integracao-app/2026-12-06_contador_do_site.md`. |

### 9.1 O Livro de Reclamações no site: o que a lei diz (para o Diogo decidir)

Pergunta dele (resposta n.º 3): «livro de reclamações online deixa preparado mas não vamos colocar. Preciso perceber melhor se faz
sentido.» O que se confirmou a 6/12/2026, em fontes oficiais (o Claude não é jurista; confirma-se com o contabilista ou com a ASAE):

- **É uma obrigação legal, não uma opção de imagem.** O Decreto-Lei n.º 74/2017 (que alterou o regime do livro de reclamações, o
  Decreto-Lei n.º 156/2005) diz: «Os fornecedores de bens e prestadores de serviços devem divulgar nos respetivos sítios na Internet,
  em local visível e de forma destacada, o acesso à Plataforma Digital.» Quem não tem site tem de ter um endereço de email para
  receber as reclamações.
- **O alojamento local está abrangido.** A página do Turismo de Portugal sobre o livro de reclamações eletrónico no alojamento local
  diz que o titular tem de informar o hóspede de que o livro existe em formato eletrónico e divulgá-lo no seu site; e que o livro
  eletrónico não dispensa o livro em papel na casa.
- **O que implica para o Monte:** (1) a firma estar registada na plataforma `www.livroreclamacoes.pt` (é lá que as reclamações
  chegam; responde-se em 15 dias úteis, para o email de quem reclamou); (2) o site mostrar a ligação, à vista. No site é uma linha:
  já está escrita e desligada (`site/inc/factos.php` → `livro_reclamacoes.mostrar`), no rodapé, ao lado da linha da privacidade.
- **Leitura do Claude:** enquanto o site está só no ensaio (`novo.`, fora dos motores de busca) não faz diferença. No endereço a
  sério faz sentido ligá-la, depois de o Diogo confirmar que a firma está registada na plataforma. Liga-se numa linha e é uma versão
  nova do site (com as capturas do rodapé, como sempre).
- **Na mesma conversa com quem o aconselha:** a lei da resolução alternativa de litígios de consumo (Lei n.º 144/2015) também pede
  aos sites que vendem a consumidores uma frase sobre as entidades a que o consumidor pode recorrer. Não está no site; fica só como
  pergunta para o contabilista, não como coisa decidida.

Fontes: Turismo de Portugal, «Livro de reclamações eletrónico · alojamento local»
(`business.turismodeportugal.pt/pt/Planear_Iniciar/Licenciamento_Registo_da_Atividade/Alojamento_Local/Paginas/livro-de-reclamacoes-eletronico-al.aspx`) ·
Decreto-Lei n.º 74/2017, de 21 de junho (`diariodarepublica.pt/dr/detalhe/decreto-lei/74-2017-107541411`) · texto consolidado do
Decreto-Lei n.º 156/2005 (`diariodarepublica.pt/dr/legislacao-consolidada/decreto-lei/2005-34431675`). A página do Turismo de
Portugal não se abre da máquina desta sessão (rede fechada a esse endereço): o que está acima vem dos resultados da pesquisa, e a
frase exata da página fica por ler pelo Diogo ou pelo contabilista.

## 10. Três recados do Diogo (7/12/2026, 00h26) e o que se seguiu

> O contador de visitas não é para ficar online. É um elemento técnico oculto que dará informações de kpi à app
> Fazer o teste de captação pelas lmm de pesquisa por locais e Montemor e Évora
> Mantém a versão demo ainda ativa para poder comparar.
> Lança

| Recado | O que ficou |
|---|---|
| **O contador não se anuncia na página.** | Versão 13 do site: saiu do rodapé a linha «Este site não usa cookies. As visitas contam-se sem identificar ninguém.» (e a inglesa), que eu tinha posto sem ele pedir. O contador continua a contar, escondido, e a dar os números à app (… → KPI → Site). A bateria de testes falha se a página voltar a falar dele. |
| **Teste de captação pelos assistentes, por locais.** | Feito a 7/12, como linha de base antes do live: `2026-12-07_teste_captacao_llm_linha_de_base.md`. Pelo nome o Monte encontra-se (Booking, Airbnb, município); por local, em português, não aparece; em inglês, na pesquisa funda, sai em primeiro pelo anúncio do Airbnb. Por causa do teste, o título e a descrição da página portuguesa passaram a dizer «Évora» (versão 13). Repete-se duas e seis semanas depois de o endereço mudar. |
| **A demo fica ativa para comparar.** | Regra: **`novo.montecasabranca.pt` continua no ar depois de o site ir para o endereço a sério**, fora dos motores de busca, como hoje. Cada versão continua a ir primeiro a `novo.` e só depois ao endereço a sério; os dois sítios têm pastas, configuração e contagens separadas (na app, «montecasabranca.pt» e «o ensaio» vêem-se à parte). Nada a fazer: é como o envio já está feito. |
| **«Lança»** | Era o da app, que eu tinha pedido: **envio da app n.º 161, 7/12 às 00h28** (portas #189, #190 e #191 e o KPI do site, #201). Logo a seguir o ensaio passou a receber da app o calendário a sério e a conta («Verificar o site (só lê)» n.º 12). Para os pedidos entrarem na app faltava ele aplicar os dois SQL (… → Dados técnicos → Versão → «Aplicar 2 ficheiros») e um envio do site para `novo.`, que liga a chave. **O envio foi o da versão 13 (n.º 43, 7/12 às 07h55): a chave ficou ligada**, e a conferência disse que a app «ainda não guarda pedidos», isto é, **os dois SQL continuam por aplicar**. Depois de aplicados: o pedido de ensaio de ponta a ponta (workflow «Pedido de ensaio (escreve na app)») e, a seguir, o envio para a pasta do endereço a sério. |
