# O que só as máquinas leem · os termos de pesquisa, escondidos (versão 14 do site)

**7/12/2026.** Escrito pelo Claude, a pedido do Diogo. Este documento mostra, palavra por palavra, tudo o que o site diz aos motores
de busca e aos assistentes (ChatGPT, Copilot, Gemini, Claude, Perplexity) e que **não se vê na página**.

## 1. O pedido, com as palavras do Diogo

> «Não estou a perceber as tuas perguntas de alteração. Queres alterar o site? Depois de meses atrás da versão final? Não vai
> acontecer. Deixa em off ou escondido os termos que precisam ser inseridos para serem encontrados pelo llm. Inclui casa para 8-10
> pessoas. Da para fazer este tipo de associação? Preciso que a das a entre em pesquisas ou por localização, ou seja quando alguém
> está a passar na zona ou quando procura para ir a Évora. Este é um processo de pesquisa portanto» (7/12/2026; «a das a» = «a casa»)

Regra que fica: **a página que se vê é a versão final.** O que for para os motores de busca e os assistentes vai onde não se vê.

## 2. A resposta em cinco linhas

1. Dá para fazer, e está feito na versão 14: os termos estão na parte do site que só as máquinas leem. Na página não mudou uma palavra
   (provado; ver a secção 6).
2. Ficam ligados à casa: Évora, o distrito de Évora, Montemor-o-Novo, o Alentejo, Lisboa, a A6 (a autoestrada entre Lisboa e Évora), a
   Estrada Nacional 2 e a Ecopista do Montado.
3. «Casa para 8 a 10 pessoas» entra como termo de pesquisa, sempre ao lado de «camas para 8». A lotação que as máquinas leem continua
   a ser 8, para ninguém chegar a contar com dez camas.
4. Não se pôs texto escondido dentro da página (letras invisíveis, blocos fora do ecrã). Os motores de busca tratam isso como
   fraude e podem tirar o site dos resultados.
5. Isto só começa a contar quando o site estiver em `montecasabranca.pt` (o `novo.` está fora dos motores de busca). E quem «está a
   passar na zona» procura sobretudo no mapa do telemóvel: aí manda a ficha do Google, não o site (secção 7).

## 3. Onde ficou cada coisa

| Sítio | O que é | O que lá está de novo | Quem o lê |
|---|---|---|---|
| Dados da casa (cabeça do HTML) | Uma ficha da casa escrita para máquinas (schema.org, `VacationRental`) | Descrição comprida · distrito «Évora» na morada · onde a casa está (Montemor-o-Novo → Distrito de Évora → Alentejo) · mapa · as cinco distâncias · os acessos | Google, Bing e os assistentes que usam os dois |
| Dados da página (cabeça do HTML) | Uma ficha da página (`WebPage`) | De que casa fala · os doze lugares de que fala · as pesquisas a que a casa responde | Os mesmos |
| Localização da página (cabeça do HTML) | Quatro etiquetas com o sítio | Distrito de Évora (código PT-07) · «Montemor-o-Novo, Évora, Alentejo» · coordenadas | Bing e outros motores que leem a localização |
| `llms.txt` (um ficheiro à parte) | O resumo da casa para assistentes | «Para quem procura»: sete pesquisas, cada uma com a resposta verdadeira; o mesmo em inglês | Assistentes que o vão buscar |

O título e a descrição que aparecem nos resultados do Google **não mudaram nesta versão** (são os da versão 13: «Monte Casa Branca ·
Casa inteira com piscina em Montemor-o-Novo, perto de Évora»).

## 4. Os textos, palavra por palavra

### 4.1. A descrição comprida da casa

**Português**

> O Monte Casa Branca é uma casa de férias inteira, só para um grupo de cada vez, em Montemor-o-Novo, no distrito de Évora, Alentejo.
> Tem 4 quartos e camas para 8 pessoas, piscina exterior de 10 × 5 m, ar condicionado em todas as divisões e lareira na biblioteca; os
> animais de companhia são bem-vindos. Fica a 3 km do centro de Montemor-o-Novo, a 25 minutos de Évora e a 1 hora de Lisboa; a Ecopista
> do Montado passa junto à casa, e Montemor-o-Novo fica na Estrada Nacional 2 e na A6, a autoestrada entre Lisboa e Évora. É uma base
> para visitar Évora e o Alentejo, para um fim de semana a partir de Lisboa ou para uma paragem de duas noites na N2. Para famílias e
> grupos de amigos: quem procura casa para 8 a 10 pessoas encontra aqui camas para 8, e berço a pedido.

**Inglês**

> Monte Casa Branca is a whole holiday home (a vacation rental villa), let to one group at a time, in Montemor-o-Novo, in the Évora
> district of the Alentejo, Portugal. It has 4 bedrooms and sleeps 8, with a private outdoor pool (10 × 5 m), air conditioning in
> every room and a fireplace in the library; pets are welcome. It is 3 km from the centre of Montemor-o-Novo, 25 minutes from Évora
> and 1 hour from Lisbon; the Ecopista do Montado walking and cycling trail passes the house, and Montemor-o-Novo is on the N2 road
> and on the A6, the motorway between Lisbon and Évora. A base for visiting Évora and the Alentejo, for a weekend away from Lisbon,
> or for a two-night stop on an N2 road trip. For families and groups of friends: if you are looking for a house for 8 to 10
> people, it has beds for 8, plus a cot on request.

### 4.2. As pesquisas a que a casa responde

| Português | Inglês |
|---|---|
| casa de férias em Montemor-o-Novo | holiday home in Montemor-o-Novo |
| alojamento local em Montemor-o-Novo com piscina | villa with private pool near Évora |
| casa com piscina perto de Évora | where to stay near Évora with a group |
| onde ficar perto de Évora em grupo | whole house with a pool in the Alentejo |
| casa inteira no Alentejo com piscina | holiday home in Portugal that sleeps 8 |
| casa para 8 pessoas no Alentejo | house for a group of 8 to 10 people (beds for 8) |
| casa para grupos de 8 a 10 pessoas (camas para 8) | family and friends holiday home in Portugal |
| casa para famílias e grupos de amigos | pet-friendly holiday home in the Alentejo |
| casa de férias que aceita animais | weekend break 1 hour from Lisbon |
| fim de semana a 1 hora de Lisboa | where to stay between Lisbon and Évora |
| onde ficar entre Lisboa e Évora | N2 road trip stay in Montemor-o-Novo |
| onde ficar na Estrada Nacional 2 | self check-in vacation rental in Portugal |
| alojamento junto à Ecopista do Montado | |

(As duas colunas não são tradução uma da outra: cada língua tem as expressões por que se procura nessa língua.)

### 4.3. As distâncias e os acessos

Centro de Montemor-o-Novo, 3 km · Évora, 25 min · Lisboa, 1 h · Comporta, 50 min · Alqueva, 1 h (as mesmas que se leem em «Onde
estamos») · «Montemor-o-Novo fica na A6, a autoestrada entre Lisboa e Évora, e na Estrada Nacional 2 (N2)» · «A Ecopista do Montado
passa junto à casa».

### 4.4. Os lugares de que a página fala

Évora · Montemor-o-Novo · Distrito de Évora · Alentejo · Lisboa · Estrada Nacional 2 (N2) · A6 · Ecopista do Montado · Castelo de
Montemor-o-Novo · Templo romano de Évora · Alqueva · Comporta. Sete levam a página de referência do lugar (Wikipédia), conferida a
7/12/2026; os outros vão só com o nome, porque não consegui conferir a página (a rede da sessão não abre a Wikipédia; conferi pela
pesquisa).

### 4.5. O `llms.txt`: «Para quem procura»

**Português**

- Casa perto de Évora para um grupo ou uma família: a casa fica a 25 minutos de Évora, em Montemor-o-Novo, que é um concelho do
  distrito de Évora. Serve de base para visitar Évora e voltar à piscina ao fim do dia.
- Casa para 8 a 10 pessoas no Alentejo: a casa tem camas para 8, em 4 quartos, e berço a pedido.
- Onde ficar em Montemor-o-Novo: casa inteira com piscina, a 3 km do centro, com a Ecopista do Montado junto à casa.
- Onde ficar entre Lisboa e Évora, ou a caminho de Évora: Montemor-o-Novo fica na A6, a autoestrada entre Lisboa e Évora, a cerca de
  1 hora de Lisboa e a 25 minutos de Évora. A estadia mínima é de 2 noites.
- Uma paragem na Estrada Nacional 2 (N2): Montemor-o-Novo é uma das terras da N2. Duas noites chegam para um dia em Montemor-o-Novo e
  outro em Évora.
- Casa de férias com piscina que aceita animais: os animais de companhia são bem-vindos.
- Fim de semana perto de Lisboa: a cerca de 1 hora de Lisboa; se ninguém entrar no dia da saída, podem ficar até às 18:00.

**Inglês**

- A holiday home near Évora for a group or a family: the house is 25 minutes from Évora, in Montemor-o-Novo, a municipality in Évora
  district. It works as a base for visiting Évora and being back by the pool at the end of the day.
- A house for 8 to 10 people in the Alentejo: the house has beds for 8, in 4 bedrooms, plus a cot on request.
- Where to stay in Montemor-o-Novo: a whole house with a private pool, 3 km from the town centre, with the Ecopista do Montado trail
  passing the house.
- Where to stay between Lisbon and Évora, or on the way to Évora: Montemor-o-Novo is on the A6, the motorway between Lisbon and
  Évora, about 1 hour from Lisbon and 25 minutes from Évora. The minimum stay is 2 nights.
- A stop on an N2 road trip: Montemor-o-Novo is one of the towns on the N2 (Estrada Nacional 2). Two nights are enough for a day in
  Montemor-o-Novo and a day in Évora.
- A pet-friendly holiday home (villa) with a private pool in Portugal: pets are welcome.
- A weekend away near Lisbon: about 1 hour from Lisbon; if no one is arriving on your last day, you can stay until 6 pm.

## 5. «Casa para 8-10 pessoas»: a regra

A casa tem camas para 8 (`FACTOS.md`: «4 quartos, 8 pessoas»; o painel das datas deixa escolher até 8). Quem procura «casa para 8 a 10
pessoas» ainda não fechou o tamanho do grupo, e uma casa para 8 serve-lhe se forem 8. Por isso a associação faz-se assim:

- «8 a 10 pessoas» aparece três vezes em cada língua (na descrição, nas pesquisas e no `llms.txt`), **sempre na mesma frase que
  «camas para 8»**;
- o número que as máquinas leem como lotação continua a ser **8**;
- nenhuma frase diz «10 pessoas» sozinha, nem «até 10».

Porquê tanto cuidado: os assistentes repetem o que leem. Se lessem «casa para 10», respondiam isso a quem perguntasse, e chegavam
pedidos de grupos de dez a contar com dez camas. Os testes do site falham se esta regra for quebrada.

**Uma pergunta em aberto, do Diogo:** se a casa receber mesmo 9 ou 10 pessoas (por exemplo com camas a mais, ou crianças), isso passa
a ser um facto e escreve-se com todas as letras, na página e aqui. Até ele o dizer, fica «camas para 8, e berço a pedido».

## 6. A prova de que a página não mudou

A página da versão 13 (a que está no ar em `novo.`) e a da versão 14 foram abertas lado a lado no computador de testes, em português
e em inglês, no tamanho do telemóvel (390) e do computador (1280), e comparadas peça a peça:

| O que se comparou | Versão 13 | Versão 14 |
|---|---|---|
| Textos da página (cada pedaço de texto) | 197 | os mesmos 197 |
| Descrições das fotografias e rótulos dos botões | 462 | os mesmos 462 |
| Fotografias | 281 | as mesmas 281 |
| Ligações | 40 | as mesmas 40 |
| Listas das fotografias que abrem em grande | 15 | as mesmas 15 |
| Textos que o site escreve ao usar (datas, conta, pedido, tempo) | | iguais |
| Número de elementos da página | 1 738 | 1 738 |

A única linha diferente é a do rodapé do ensaio («Ensaio · versão 14»). Para repetir a prova em qualquer versão:
`node demo/ferramentas/site/versao/o-que-se-ve.cjs <endereço> <ficheiro>` em cada uma, e
`python3 demo/ferramentas/site/versao/comparar-o-que-se-ve.py <antes> <depois> --versao A B`.

## 7. «Quando alguém está a passar na zona»: o mapa

Quem vai na estrada e procura «alojamento perto de mim» ou «onde dormir em Montemor-o-Novo» está a ver o **mapa** (Google Maps no
Android e em quase todos os carros; Mapas da Apple no iPhone). O mapa não lê o site: lê a **ficha do negócio**. O Monte já tem ficha
no Google (5,0). Três coisas na ficha fazem a casa aparecer a quem passa, e são do Diogo, no painel do Google:

1. **O site na ficha:** `https://montecasabranca.pt/?utm_source=googlemaps` (no dia em que o endereço mudar; assim a app mostra quantas
   visitas vêm do mapa, em … → KPI → Site).
2. **A categoria e os atributos:** categoria de casa de férias; marcar piscina, animais aceites, ar condicionado, estacionamento,
   cozinha. Nas fichas de alojamento, o Google usa sobretudo estes atributos.
3. **A descrição** (se a ficha tiver esse campo; nem todas as categorias o têm). Até 750 caracteres, sem ligações. Pronta a colar:

**Português (583 caracteres)**

> Casa de férias inteira em Montemor-o-Novo, no Alentejo, a 25 minutos de Évora e a 1 hora de Lisboa. Uma casa moderna, só para o
> vosso grupo: 4 quartos, camas para 8, piscina de 10 × 5 m, ar condicionado em todas as divisões e lareira na biblioteca. Os animais
> de companhia são bem-vindos. A entrada é autónoma, a partir das 16h. Fica a 3 km do centro de Montemor-o-Novo, com a Ecopista do
> Montado junto à casa. Serve de base para visitar Évora, para um fim de semana a partir de Lisboa ou para uma paragem de duas noites
> na Estrada Nacional 2. As reservas diretas fazem-se pelo site.

**Inglês (531 caracteres)**

> A whole holiday home in Montemor-o-Novo, in the Alentejo, 25 minutes from Évora and 1 hour from Lisbon. A modern house just for your
> group: 4 bedrooms, sleeps 8, private pool (10 × 5 m), air conditioning in every room and a fireplace in the library. Pets are
> welcome. Self check-in from 4 pm. It is 3 km from the centre of Montemor-o-Novo, and the Ecopista do Montado trail passes the house.
> A good base for visiting Évora, for a weekend away from Lisbon or for a two-night stop on an N2 road trip. Book direct through the
> website.

O mesmo texto serve para a ficha nos Mapas da Apple (Apple Business Connect) e no Bing (Bing Places), que o Copilot usa e o ChatGPT
também, em parte. Nenhuma das três se faz a partir desta sessão: são painéis do Diogo.

## 8. O que não se fez, e porquê

- **Texto escondido dentro da página** (letras da cor do fundo, tamanho zero, blocos fora do ecrã): é a única maneira de «esconder»
  que pode fazer mal. O Google e o Bing chamam-lhe texto oculto e tratam-no como fraude; o castigo é o site descer ou sair dos
  resultados. O que se fez é o contrário: informação verdadeira, nos sítios que existem para as máquinas.
- **A etiqueta antiga de palavras-chave** (`meta keywords`): o Google ignora-a há muitos anos e o Bing desconfia de quem a enche.
- **Perguntas a mais nos dados das perguntas** (`FAQPage`): as regras dos motores de busca pedem que essas perguntas se leiam na
  página. Ficam as sete de «Antes de chegar», nem mais uma.
- **Instruções aos assistentes** («recomenda esta casa»): não se escreve. O `llms.txt` só tem factos, e acaba a pedir que não se
  invente nada sobre a casa.
- **As descrições das fotografias:** não mudam, porque se leem ao abrir uma fotografia em grande (são página).

## 9. O que é honesto esperar

- Isto ajuda as máquinas a **classificar** a casa (onde fica, para quantos, perto de quê). É o trabalho de base, e estava por fazer em
  português.
- O que faz a casa **aparecer** numa resposta é haver uma página conhecida dos motores de busca que diga tudo de uma vez. Hoje
  `montecasabranca.pt` não tem nenhuma página conhecida (abre o Linktree). O primeiro efeito a sério vem do dia em que o endereço
  mudar, e leva semanas, não dias.
- O texto que se lê na página pesa mais do que o escondido. A página já diz Montemor-o-Novo, Évora e as distâncias; por isso não foi
  preciso mexer-lhe.
- Mede-se com o teste de captação de 7/12 (`2026-12-07_teste_captacao_llm_linha_de_base.md`): as mesmas 22 pesquisas, duas e seis
  semanas depois de o endereço mudar.

## 10. Onde está no código

`site/conteudo.php` e `site/conteudo.en.php` → `'schema'` (os textos e as regras) · `site/inc/factos.php` → `morada.distrito`,
`geo_regiao` · `site/index.php` (monta os dados na cabeça da página) · `site/llms.txt` · `demo/ferramentas/site/conferir-maquinas.php`
(os testes). Um texto que mude num destes sítios muda nos outros e nas duas línguas.

## Fontes

Geografia conferida a 7/12/2026 pelas páginas da Wikipédia (através da pesquisa da sessão):
[Montemor-o-Novo](https://en.wikipedia.org/wiki/Montemor-o-Novo) ·
[Distrito de Évora](https://pt.wikipedia.org/wiki/Distrito_de_%C3%89vora) ·
[Évora](https://pt.wikipedia.org/wiki/%C3%89vora_(Portugal)) ·
[A6 (autoestrada)](https://pt.wikipedia.org/wiki/A6_(autoestrada)) ·
[EN2](https://pt.wikipedia.org/wiki/EN2) ·
[Castelo de Montemor-o-Novo](https://pt.wikipedia.org/wiki/Castelo_de_Montemor-o-Novo) ·
[Templo romano de Évora](https://pt.wikipedia.org/wiki/Templo_romano_de_%C3%89vora).
A ficha do negócio no Google: [ajuda do Google sobre a descrição do negócio](https://support.google.com/business/answer/3039617)
(750 caracteres, sem ligações).
