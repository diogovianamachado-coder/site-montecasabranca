# Notas do Diogo sobre a versão 9 (3/12/2026, de madrugada, no iPhone)

**Estado: feitas na versão 10** (ficha em `docs/versoes/REGISTO.md`). O rascunho foi-lhe mostrado na madrugada de 3/12; ele
respondeu de manhã às três perguntas que ficaram: **«1. Opção c para os animais. 2. Sim também. 3. Lanca»** → a resposta C dos
animais (nota 4), a piscina à frente também na fila do fecho (nota 1) e o «Lança». **A versão 10 foi publicada em
`novo.montecasabranca.pt` a 3/12/2026, às 09h17** (deploy n.º 36, commit `1ffdb52`, etiqueta `novo-v10`); o envio e a verificação
estão escritos na ficha da V10. Falta o que ele achar no iPhone.

O Diogo viu a versão 9 no iPhone na noite de 2 para 3 de dezembro e mandou oito notas com oito capturas (riscos a vermelho).
Não disse «regista só»: é para fazer.

**Capturas dele** em `docs/integracao-app/revisao-2026-12-03/`: `diogo-1-por-fora-piscina-a-frente.jpg` ·
`diogo-2a-` e `diogo-2b-ecopista-foto-repetida.jpg` · `diogo-3-hora-de-chegada-texto-coxo.jpg` · `diogo-4-animais.jpg` ·
`diogo-5a-` e `diogo-5b-galeria-sem-menu.jpg` · `diogo-6-rodape-registo.jpg`.

**Folhas para ele ver de relance** (na mesma pasta, feitas com o rascunho da versão 10, antes das respostas dele): `1-o-que-mudou-telemovel.jpg`
(as notas 1, 2, 3, 5 e 6) · `2-o-ingles-no-telemovel.jpg` (a página inglesa, oito ecrãs). Mostram o rascunho: depois delas, a
resposta dos animais passou à C e a piscina passou a abrir também a fila do fecho.

## 1. «Por fora»: a piscina à frente

- **Palavras dele:** «Manter sempre as fotos da piscina na frente. As restantes podem ser random e vêm depois».
- **O que mudou:** das 13 fotografias da faixa, as **sete da piscina ficam sempre à frente, pela mesma ordem** (a água em primeiro
  plano · as espreguiçadeiras e o chapéu de sol · a piscina com o pinheiro e o sol · do alpendre para a piscina e os pinheiros · a
  casa e a piscina vistas do relvado · o reflexo do pinheiro ao entardecer · o pôr do sol e o cão refletidos na água). **As outras
  seis vêm depois, por ordem diferente em cada visita** (a fachada com o alpendre, a sombra da árvore na parede, a fachada lateral
  com a chaminé, a chaminé entre as árvores, a casa entre as ervas altas, a casa por entre as folhas).
- **Onde se mexe:** `site/conteudo.php` → `momentos` → «Por fora» → `'frente' => 7` (o número das que ficam à frente; a ordem
  delas é a da lista) · `site/inc/util.php` → `rolo()` (baralha o resto no servidor, em cada visita; a lista da fotografia aberta
  em grande segue a mesma ordem).
- **E na fila do fecho também** («Há mais casa para descobrir»). No rascunho ficou só em «Por fora» e foi-lhe perguntado se a
  regra valia para a fila do fecho; resposta (3/12, de manhã): **«Sim também»**. Das 36 fotografias da fila, vistas uma a uma, a
  piscina vê-se em cinco, que passam a abrir sempre a fila, por esta ordem (do dia para a noite): a casa, a piscina e o relvado ·
  a piscina com o chapéu-de-sol e o cão · a casa e a piscina por entre a oliveira · a piscina vista do alpendre · a piscina
  iluminada, à noite. As outras 31 vêm depois, numa ordem diferente em cada visita, como sempre (`conteudo.php` → `'regua'` →
  `'frente' => 5`; `partes/regua.php`; `inc/util.php` → `fila()` e `rolo()`: com `'frente'`, só as de trás se baralham). As
  espreguiçadeiras junto à piscina, sem água à vista, ficaram com as outras.
- **Decisão do Claude, dita ao Diogo:** quais são «as da piscina» foi visto por olho; a do alpendre com a piscina ao fundo conta.

## 2. Ecopista: uma fotografia repetida

- **Palavras dele:** «Há repetição de foto. Não é a mesma foto mas é a mesma perspectiva. Usar a que tem mais dia e sombras e apagar
  a outra.»
- **O que mudou:** eram duas fotografias da mesma trincheira da ecopista, entre as paredes de rocha. Fica
  `montemor/ecopista-trincheira-sol.jpg` (a que tem sol e sombras) e saiu `montemor/ecopista-trincheira.jpg`, apagada de
  `site/fotos/` (as duas variantes). A régua da ecopista fica com 13. Na galeria de origem continua
  (`design/fotos/galeria/07-escolha-do-diogo/s11_img-2851.jpg`); a regra saiu de `demo/ferramentas/fotos/site-albuns.tsv`.

## 3. «A que horas podemos chegar?»

- **Palavras dele** (com um círculo em «quando ninguém entra no mesmo dia, pode ficar para as 18h»): «Texto é coxo. Podem ficar até
  às 18h».
- **Como ficou:** «A entrada é a partir das 16h, sem receção e sem pressa: o Diogo envia antes as indicações para entrarem sozinhos.
  A saída é até às 11h. **Se ninguém entrar nesse dia, podem ficar até às 18h e aproveitar o dia até ao fim.**»
- **Onde:** `site/conteudo.php` → `perguntas` (vai também para os dados das perguntas que os motores de busca leem) e `site/llms.txt`.

## 4. A resposta dos animais: versões anteriores e a escolha dele (a C)

- **Palavras dele:** «Texto dos animais parece-me alterado de outros que já vimos e mais interessantes sobre esta resposta. Procura
  versões anteriores desta pergunta para vermos.»
- **O que existiu, por ordem** (procurado no repositório, no projeto do Lovable e no registo das conversas; não há nenhuma
  versão mais rica do que estas):
  1. **ChatGPT, 24/10** (`design/site`): «Podemos levar os nossos animais?» · «Os animais de companhia são bem-vindos. Falem com o
     Diogo antes da estadia para combinar os pormenores.»
  2. **ChatGPT, outra versão:** «Podemos levar animais de companhia?» · «Os animais de companhia são bem-vindos. Falem com o Diogo
     para combinar os detalhes da vossa estadia.»
  3. **ChatGPT, retoma-v2 (17/10):** «Os animais de companhia também são bem-vindos; combinem os pormenores com o Diogo.»
  4. **Demo r3 (25/10), Lovable (todas as versões) e site V1 (7/11):** «Podemos levar animais de companhia?» · «Sim, os animais de
     companhia são bem-vindos. Falem connosco para combinar os detalhes.»
  5. **V2 a V9 (de 15/11 a 3/12), a que estava no ar quando ele escreveu a nota:** «Os animais também podem vir?» · «Podem, são bem-vindos. Digam-nos só quem vem,
     para deixarmos tudo combinado.»
  6. **O brief dele de 16/10** (não é texto do site): «A casa recebe os animais de companhia dos hóspedes, mesmo sabendo que isso
     traz desgaste acelerado à casa e ao exterior.»
- **Uma hipótese nova, no tom do site, se nenhuma servir:** «Podem, e vão gostar: há campo para correr e sombra para a sesta.
  Digam-nos só quem vem, para deixarmos tudo combinado.»
- **Como lhe foram mostradas (só as respostas, em quatro letras):** A = a da V2 à V9 (n.º 5 da lista) · B = a da primeira versão
  do site (n.º 4) · C = a do ChatGPT de outubro (n.º 1) · D = a hipótese nova.
- **Decisão dele (3/12, de manhã): «Opção c para os animais».** Na versão 10: «Os animais também podem vir?» · «Os animais de
  companhia são bem-vindos. Falem com o Diogo antes da estadia para combinar os pormenores.» Em inglês: «Can we bring our pets?» ·
  «Pets are welcome: the house is pet-friendly. Talk to Diogo before your stay to sort out the details.» As duas vão também nos
  dados que os motores de busca e os assistentes leem (`FAQPage`).
- **A pergunta ficou a que estava** («Os animais também podem vir?»): ele escolheu pela resposta, que foi o que viu. A pergunta que
  vinha com a C era «Podemos levar os nossos animais?»; dito-lhe, para a trocar se preferir.
- **Onde:** `site/conteudo.php` e `site/conteudo.en.php` → `perguntas`.

## 5. A galeria aberta em «Ver todas» perdia o menu

- **Palavras dele:** «A galeria perde o menu quando se pede para ver tudo. Deverá manter o menu. Sempre».
- **Porquê:** o álbum inteiro abre por cima da página, e a barra de baixo (Menu · Contacto · Verificar disponibilidade) ficava
  por baixo dele; os álbuns também não se trocavam lá dentro.
- **O que mudou:** com o álbum inteiro aberto, **a barra de baixo fica à vista, por cima**; os **quatro álbuns trocam-se ali
  mesmo**, sem fechar; o menu e o painel das datas abrem por cima do álbum; escolher um destino no menu fecha o álbum e leva lá.
- **Onde:** `site/partes/dock.php` (`#album-ecra-separadores`) · `site/assets/js/site.js` (`albuns()`, `aoMudarCamadas()`: a classe
  `com-album` no `<html>`) · `site/assets/css/site.css` (bloco «Álbum inteiro»: a barra a 56, o menu e o painel a 57).
- **Lido das duas maneiras** («o menu» = a barra de baixo; e os álbuns). **A fotografia aberta em grande** (uma só, em ecrã
  inteiro, com as setas) continua sem barra: dito ao Diogo.

## 6. Rodapé: o registo numa linha à parte

- **Palavras dele** (com um círculo na primeira linha do rodapé): «Primeira linha não deve ser tudo de seguida. Registo vem para
  linha à parte. O resto mantém».
- **Como ficou:** «Monte Casa Branca · Montemor-o-Novo · Alentejo» e, na linha de baixo, «Registo 126450/AL». A firma e a morada, em
  letra pequena, ficam como estavam.
- **Onde:** `site/conteudo.php` → `contactos` → `rodape` e `rodape_registo` · `site/partes/contactos.php`.

## 7. O site em inglês, para análise

- **Palavras dele:** «Cria a versão em inglês para análise. Atenção a traduções de Monte Casa Branca etc. Manter o espírito próximo
  e fluido do website na tradução em inglês. Se for necessário introduzir expressões próprias inglesas para ser capturado em LLM onde
  a busca é em inglês.»
- **O que há:** a mesma página em **`/en/`** (no ensaio, `novo.montecasabranca.pt/en/`). Chega-se lá pelo «EN» no canto de cima da
  capa, pelo menu e pelo rodapé; da inglesa volta-se pelo «PT». As fotografias e a estrutura são as mesmas; só mudam as palavras.
- **Como foi escrito:**
  - os nomes não se traduzem: Monte Casa Branca, Montemor-o-Novo, Alentejo, Évora, Ecopista do Montado (só Lisboa passa a Lisbon);
    «o Monte» fica «the Monte»; a Nacional 2 é «the N2»;
  - não é tradução à letra: frases curtas, em inglês britânico. A capa: «A whole house · The Alentejo on your doorstep»; o cartaz:
    «Outside · No rush · Inside»; a galeria: «Walk around the Monte»; o fecho: «Some days, you need nothing more»;
  - as expressões por que se procura em inglês entram onde cabem: «a whole house», «private pool», «sleeps 8», «holiday home»,
    «pet-friendly», «self check-in», «book direct», «1 hour from Lisbon», «near Évora»;
  - as horas escrevem-se «4 pm», os valores «€1,170», as datas «14 May 2027»; a conta, o tempo, o pedido de datas e os textos para
    o WhatsApp e o email também saem em inglês.
- **Para os motores de busca e os assistentes:** cada página diz a sua língua e aponta para a outra; os dados da casa e as
  perguntas vão em inglês na página inglesa; o `llms.txt` ganhou um bloco em inglês e o `sitemap.xml` as duas páginas.
- **Onde:** `site/conteudo.en.php` (só as palavras) · `site/en/index.php` · `site/inc/util.php` (as funções das línguas) ·
  `site/index.php` e `site/partes/*` · `site/inc/tarifas.php`, `site/api/tarifa.php`, `site/api/prereserva.php` (as mensagens).
- **Para a análise dele:** `docs/conteudos/2026-12-03_ingles_ao_lado_do_portugues.pdf` (todos os textos, lado a lado) e as capturas
  em `docs/versoes/v10/en/`.
- **As frases de quem já ficou:** nove das dez vão marcadas «translated». A do Vrbo de janeiro de 2024 vai sem marca, com as
  palavras do próprio hóspede («The countryside is so beautiful here. We will definitely book here again»: estavam na captura que
  ele enviou a 15/11). As aspas são as inglesas (“ ”) na página inglesa e as de sempre (« ») na portuguesa.
- **Por dizer por ele:** o que muda no inglês · as quatro frases do Airbnb que lhe chegaram já traduzidas (no português dizem
  «tradução») ficavam melhor com o original («Exibir original» no Airbnb), se ele as tiver.
- **Nota técnica para as portas da app:** a página inglesa pede a conta com `lingua=en`. Hoje é o site que responde (em inglês);
  quando a porta #190 existir, ou aceita a língua, ou o site traduz as regras e os avisos que ela devolver.

## 8. Levar as fotografias com o dedo: «parece que tem arrasto»

- **Palavras dele:** «A velocidade das fotos está ok quando não mexemos. Quando tocamos com o dedo para andar para o lado, parece
  que tem arrasto e não é tão rápido.»
- **Porquê (duas causas, as duas no iPhone):** (1) num gesto para o lado o polegar foge sempre uns milímetros para cima ou para
  baixo; o Safari tomava isso por rolagem da página, ficava com o gesto a meio e a faixa largava-se sozinha; (2) depois de largar,
  o balanço era curto: a velocidade media-se só nos dois últimos instantes e perdia-se em menos de meio segundo.
- **O que mudou:**
  - o dedo passa a ser seguido por acontecimentos de toque. Mal o gesto se mostra para o lado (mais para o lado do que para cima ou
    para baixo, a regra de sempre dos carrosséis), cada movimento é «prevenido» e a página não pode ficar com ele; se for mais para
    cima ou para baixo, não se toca em nada e a página rola como sempre;
  - enquanto a faixa está na mão, a posição é escrita diretamente (colada ao dedo, píxel a píxel);
  - ao largar, a faixa segue com o balanço do gesto, como a rolagem do próprio iPhone, e vai abrandando até voltar à sua velocidade;
  - a velocidade sozinha não mudou (ele disse que está bem).
- **Onde:** `site/assets/js/site.js`, bloco «Rolos» (`comecar`, `mover`, `acabar`, `lancar`, `porNaMao`, `devolver`).
- **O que não se consegue ver daqui:** um iPhone a sério. Os testes confirmam, no motor do Chrome e no do Safari, que a faixa vai
  colada ao dedo mesmo com o polegar a fugir, que cada movimento é prevenido e que segue com o balanço. A prova é o telemóvel dele,
  agora que a versão 10 está no ar.
