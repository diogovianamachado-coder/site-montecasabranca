# O contador do site · o que conta, como, e porquê assim (6–7/12/2026)

**Pedido do Diogo (6/12/2026, resposta n.º 7):** «Colocar um contador de leeds do site. Quem vê, de onde, por onde, tempo de
permanecia e outras kpi que usualmente os especialistas querem ver num site. E coloca na app um novo kpi para medir o site».

Entra com a versão 12 do site e com o `#201` da app. Onde se vê: na app, **… → KPI → Site**.

## 1. O que o Diogo passa a ver

| Pergunta | O que a página «Site» mostra |
|---|---|
| **Quem vê** | Visitas e visitantes · país (pelo fuso horário) · telemóvel, computador ou tablet · sistema e browser · língua do aparelho · página por onde entraram (portuguesa ou inglesa) |
| **De onde** | Por tipo: pesquisa (Google, Bing…) · direto · redes sociais · **assistentes de IA** (ChatGPT, Perplexity, Copilot, Claude, Gemini) · mensagens · email · Linktree · plataformas · turismo e município · outros sites · campanhas marcadas. E os sítios de onde mais chegam, pelo nome |
| **Por onde** | As partes da página que viram (capa, por fora, sem pressa, por dentro, Montemor, N2, onde estamos, antes de chegar, quem já ficou, galeria, contactos) · até onde desceram (um quarto, metade, três quartos, o fim) · onde estavam quando saíram · o que abriram (fotografia em grande, álbum inteiro, menu, mapa…) |
| **Tempo de permanência** | Tempo médio com a página à frente · quantas ficam menos de 10 s, 10–30 s, 30 s–1 min, 1–3 min, mais de 3 min · «saltos» (saíram em menos de dez segundos sem fazer nada) |
| **Leads** | O caminho: visitaram → abriram «Verificar disponibilidade» → escolheram datas e viram um valor → enviaram o pedido. Contactos por onde (formulário, WhatsApp com as datas, email com as datas, WhatsApp, email e telefone dos contactos). Que meses procuram, quantas noites e pessoas simulam. E o que aconteceu aos pedidos que chegaram à app (passaram a reserva, respondidos, por decidir) |
| **Quando** | Hora do dia e dia da semana · visitas dia a dia |
| **Robôs** | Que assistentes de IA e que motores de busca vieram ler a página, e quantas vezes a ligação foi pré-visualizada no WhatsApp e nas redes (alguém a partilhou) |

Períodos: 7 dias · 30 dias · 90 dias · este ano · desde o início. O ensaio (`novo.`) e o endereço a sério contam-se à parte.

## 2. Como é feito

- **Sem cookies e sem nada guardado no aparelho de quem visita.** Sem Google Analytics nem outro serviço: nada de quem visita
  sai do site. Por isso não é preciso aviso de cookies.
- **No browser** (`site/assets/js/site.js`, bloco «Medição»): a página manda ao próprio site, de vez em quando, um resumo da
  visita: a língua, de onde veio (só o nome do site de origem, nunca o endereço inteiro), por onde passou, o tempo com a página à
  frente e o que fez. O primeiro resumo sai segundo e meio depois de a página abrir; os seguintes quando acontece alguma coisa que
  interessa, de meio em meio minuto, e quando a pessoa sai.
- **No servidor do site** (`site/inc/medida.php`, `site/api/medir.php`): junta o tipo de aparelho, o país (tirado do fuso horário
  que o browser diz, não do IP) e um **número de visitante que só vale nesse dia**. Esse número é feito com um «sal» sorteado em
  cada dia e apagado no dia seguinte: não dá para seguir alguém de um dia para o outro, nem voltar do número ao IP. **O IP e a
  identificação do browser nunca ficam escritos.** Um ficheiro por dia em `cache/medida/`, que o Apache não serve e que não vai
  para o GitHub; ao fim de 45 dias apaga-se.
- **Os robôs** não correm o JavaScript da página: contam-se à parte, pelo nome, quando pedem a página (`index.php`).
- **Para a app** (`site_medida.php`, `#201`): de hora a hora seguem os **totais** de cada dia, com a chave das portas do site.
  Só contagens: nenhuma linha de visita, nenhum IP. A app guarda uma linha por sítio e por dia (`site_medidas`).
- **O que é uma visita:** as páginas abertas pelo mesmo visitante com menos de meia hora entre elas (abrir a página inglesa a
  seguir à portuguesa é a mesma visita; a origem é a da primeira página).

## 3. Quem não é contado

- Quem pediu ao browser para não ser seguido («Do Not Track», «Global Privacy Control»).
- Os browsers comandados por programas (os testes só contam com `?medir=ensaio` no endereço).
- **Os aparelhos do Diogo, se ele quiser:** abrir uma vez `montecasabranca.pt/?medir=nao` em cada aparelho (fica uma marca só
  nesse aparelho; `?medir=sim` volta a contar). É a única coisa que alguma vez fica guardada num aparelho, e só a pedido.

Os números ficam, por isso, um pouco abaixo da realidade. Servem para comparar períodos e origens, não para contar pessoas uma a uma.

## 4. Para saber melhor de onde vêm

As aplicações (Instagram, WhatsApp) muitas vezes não dizem de onde a pessoa vem, e a visita fica em «Direto». Uma marca no fim
do endereço resolve: o site lê-a e arruma a visita no sítio certo.

| Onde pões a ligação | Endereço a usar |
|---|---|
| Bio do Instagram | `https://montecasabranca.pt/?utm_source=instagram` |
| Linktree (enquanto existir) | `https://montecasabranca.pt/?utm_source=linktree` |
| Ficha do Google (Google Maps) | `https://montecasabranca.pt/?utm_source=googlemaps` |
| Uma publicação ou anúncio | `…/?utm_source=instagram&utm_campaign=natal` (o nome da campanha aparece na página «Site») |

Fica por fazer quando o endereço a sério estiver no ar; são dois minutos em cada sítio.

## 5. Decisões minhas, para o Diogo confirmar ou mudar

1. ~~A linha «Este site não usa cookies. As visitas contam-se sem identificar ninguém.» no rodapé, em letra pequena.~~
   **Decidido pelo Diogo a 7/12/2026: não fica.** «O contador de visitas não é para ficar online. É um elemento técnico oculto
   que dará informações de kpi à app». Saiu na versão 13, nas duas línguas: a página não fala do contador em lado nenhum, e a
   bateria de testes falha se voltar a falar. O contador em si não mudou. (Do lado legal: não usa cookies nem guarda nada no
   aparelho de quem visita, por isso não pede aviso de cookies; se um dia o site tiver uma página de privacidade, a menção cabe
   lá. Confirma-se com quem aconselha o Diogo, como tudo o que é legal.)
2. **Respeitar quem pede para não ser seguido.** Perde-se uma pequena parte das visitas; em troca, ninguém pode dizer que o site
   conta quem pediu para não ser contado.
3. **O país pelo fuso horário**, e não pelo IP: é menos fino (não distingue Portugal de quem está de férias cá com o telemóvel no
   fuso de casa… que são poucos), mas não obriga a tratar o IP de ninguém.
4. **45 dias de ficheiros no site**, e para sempre só os totais na app.

O texto da linha de privacidade do pedido de datas é uma proposta: confirma-se com quem aconselha o Diogo, como tudo o que é
legal. (A do rodapé saiu na versão 13.)

## 6. Provas

- `demo/ferramentas/site/provar-medida.php`: visitas inventadas (três pessoas, quatro visitas, cinco páginas, robôs, um pedido) e
  os totais conferidos um a um; o que fica escrito não tem IP, identificação do browser, fuso nem endereços; o sal muda de um dia
  para o outro. O endereço de quem visita também se prova: pedido direto, por uma máquina intermédia do alojamento (vale o que ela acrescenta no
  fim do `X-Forwarded-For`; o que o visitante lá escrever não conta), e dois telemóveis iguais atrás dela são dois visitantes.
  **130 verificações.**
- `demo/ferramentas/site/medida.cjs` (Chromium e WebKit): uma visita vinda do Google, do princípio ao pedido, fica contada como
  deve; uma campanha do Instagram na página inglesa também; quem pede para não ser seguido não é contado; `?medir=nao` e
  `?medir=sim`; um robô conta-se à parte; os totais chegam à app de ensaio só como contagens.
- Na app: `docs/ferramentas/site/provar_portas.sh` (a porta dos totais numa base MySQL a sério) e a página «Site» no teste de fumo.
