#!/usr/bin/env bash
# Teste do site em PHP (site/): sintaxe, regras de construção (o que não pode voltar à folha de estilos nem ao JavaScript, por causa do
# iPhone), fotografias (todas as referidas existem, sem repetidas, com descrição), arranque com uma app de ensaio e cenário com capturas
# a 390/1280 (com app e sem app): ligações internas, rolos de fotografias (o movimento e os gestos de dedo e de rato), painel das datas,
# tempo, pedido, menu; a geometria e o movimento da página em cada motor de MOTORES (por omissão só chromium; no GitHub, chromium e webkit);
# e, desde a versão 10, a página em inglês (/en/) nos mesmos motores. Versão 12: o .htaccess num Apache a sério (se houver), o contador
# do site (a prova com visitas inventadas e, no browser, o que fica contado) e o que mudou para o endereço a sério (medida.cjs).
# Uso: bash demo/ferramentas/site/testar-site.sh [pasta-saída]   (precisa de php 8.1+, node 22 e playwright instalado)
set -euo pipefail
RAIZ="$(cd "$(dirname "$0")/../../.." && pwd)"; SAIDA="${1:-$RAIZ/demo/_saida/capturas-site}"; mkdir -p "$SAIDA"
cd "$RAIZ"
echo "== sintaxe"; ERROS=0; while IFS= read -r -d '' f; do php -l "$f" > /dev/null 2>&1 || { php -l "$f"; ERROS=$((ERROS+1)); }; done < <(find site -name '*.php' -print0)
[ "$ERROS" -eq 0 ] || { echo "FALHOU: $ERROS ficheiro(s) PHP com erros de sintaxe"; exit 1; }
node --check site/assets/js/site.js && echo "site.js OK · $(find site -name '*.php' | wc -l) PHP OK"
# Regras de construção (versão 3, 16/11/2026). No iPhone do Diogo a versão 2 mostrou as fotografias em caixas meio vazias e os menus
# presos, e nenhum teste o viu (nem o motor do Safari dos testes o reproduz). O que as causou não pode voltar sem se dar por isso:
# larguras tiradas de aspect-ratio, unidades de contentor, position: sticky em faixas, desfoques, color-mix (cores translúcidas que os
# browsers mais antigos não desenham), rolagem suave em toda a página, JavaScript a mexer na rolagem a cada instante e o bloqueio da
# rolagem da página no <body>. Os comentários não contam: só as regras.
# Versão 4 (17/11/2026): o movimento das fotografias é da folha de estilos (@keyframes rolar na .rolo-pista, sem fim), para andar em
# qualquer telemóvel sem depender do JavaScript. Na versão 3 dependia de temporizadores e de a página estar parada, e o Diogo viu no
# iPhone «zero movimento». Se essa animação sair da folha de estilos, a bateria falha aqui (e o geometria.cjs confirma-o a correr).
# Versão 10 (3/12/2026): o site.js passa a ter UM sítio que anda de quadro em quadro (requestAnimationFrame): o balanço de uma faixa
# nos dois ou três segundos depois de o dedo a largar (Diogo: «parece que tem arrasto e não é tão rápido»). É a linha
# «var proximoQuadro = …» e mais nenhuma: a regra tira essa linha e continua a proibir a palavra em todo o resto do ficheiro (o que
# prendeu a versão 2 no iPhone foi andar de quadro em quadro o tempo todo, em cinco faixas, a mexer na rolagem).
echo "== regras de construção"
php -r '
$css = preg_replace("#/\\*.*?\\*/#s", "", (string)file_get_contents("site/assets/css/site.css"));
$js = preg_replace("#/\\*.*?\\*/#s", "", (string)file_get_contents("site/assets/js/site.js")); $js = preg_replace("#(?<![:\"\x27])//[^\n]*#", "", $js);
$mau = [];
foreach (["aspect-ratio", "cqw", "container-type", "backdrop-filter", "color-mix("] as $p) if (stripos($css, $p) !== false) $mau[] = "site.css usa «{$p}»";
if (preg_match("#position:\\s*sticky#i", $css)) $mau[] = "site.css usa «position: sticky»";
if (preg_match("#(?<![a-z-])scroll-behavior#i", $css)) $mau[] = "site.css usa «scroll-behavior»";
$js = preg_replace("#^[ \t]*var proximoQuadro = [^\n]*$#m", "", $js, 1, $balanco);
if ($balanco !== 1) $mau[] = "site.js já não tem a linha do balanço das faixas («var proximoQuadro = …»): a regra do requestAnimationFrame tem de ser revista";
foreach (["requestAnimationFrame", "sem-scroll", "body.style.overflow", "documentElement.style.overflow", "scrollLeft"] as $p) if (stripos($js, $p) !== false) $mau[] = "site.js usa «{$p}»" . ($p === "requestAnimationFrame" ? " fora da linha do balanço das faixas" : "");
if (!preg_match("#@keyframes\\s+rolar\\s*\\{[^}]*translate3d\\(\\s*0#", $css) || !preg_match("#\\.rolo-pista\\s*\\{[^}]*animation-name:\\s*rolar[^}]*animation-iteration-count:\\s*infinite#", $css)) $mau[] = "site.css já não tem o movimento das fotografias (@keyframes rolar na .rolo-pista, sem fim)";
foreach ($mau as $m) echo "FALHOU: $m\n";
exit($mau ? 1 : 0);' || exit 1
echo "folha de estilos e JavaScript dentro das regras OK"
# Notas do Diogo (15/11/2026) que a composição de 16/11 tinha desfeito e que não podem voltar sem se dar por isso:
# · nota 8, «não precisa de dizer que tem fotos; a dinâmica do site mostra essa parte»: sem contagens («01 / 04») nas fotografias;
# · «não precisas dizer o número de avaliações»: sem contagem («02 / 10») por baixo das frases de quem já ficou.
# · 17/11, com a versão 3 no iPhone: «As fotos estão estáticas … A régua das fotos não anda»: as fotografias andam sozinhas e levam-se
#   com o dedo ou o rato, por isso também não há setas nas fotografias.
# · versão 6 (Diogo, 18/11/2026: «temos de arranjar uma forma dos clientes saberem que há mais avaliações»): as frases de quem já ficou
#   passam a ter duas setas e um traço por frase (.citacoes-seta, .citacoes-tracos), sem números; o que continua proibido são as
#   contagens («02 / 10») e as setas das fotografias.
# (O cenário das capturas e a geometria conferem o resto na página a correr: as fotografias a andar sozinhas, também sem JavaScript; a
# régua do fecho ao acaso; «Antes de chegar» em duas colunas no computador; a galeria sem sobretítulo.)
echo "== notas do Diogo que não podem voltar atrás"
if grep -rnE 'seq-conta|data-seq-atual|citacoes-conta|citacoes-atual|citacoes-total|seq-setas|data-seq-ir' site --include='*.php' --include='*.js' --include='*.css'; then echo "FALHOU: voltou uma contagem às fotografias ou às frases, ou voltaram as setas às fotografias (ver as linhas acima)"; exit 1; fi
echo "sem contagens nas fotografias e nas frases, sem setas nas fotografias OK"
echo "== fotografias"; php demo/ferramentas/site/conferir-fotos.php
if python3 -c "import PIL" 2>/dev/null; then python3 demo/ferramentas/fotos/para_o_site.py --conferir; else echo "(sem Pillow nesta máquina: a comparação de site/fotos com a galeria fica para o computador de quem monta)"; fi
# Versão 12: o .htaccess provado num Apache a sério (um erro nele deita o site inteiro abaixo; o servidor de ensaio do PHP não o lê).
echo "== .htaccess"; bash demo/ferramentas/site/provar-htaccess.sh
echo "== servidores"; rm -rf /tmp/site-ensaio-app /tmp/site-ensaio-semapp; cp -r site /tmp/site-ensaio-app; cp -r site /tmp/site-ensaio-semapp
cp demo/ferramentas/site/config.ensaio.php /tmp/site-ensaio-app/config.php
sed "s|'http://127.0.0.1:8799'|'http://127.0.0.1:8798'|; s|8791|8792|; s|site-ensaio-cache|site-ensaio-cache-semapp|" demo/ferramentas/site/config.ensaio.php > /tmp/site-ensaio-semapp/config.php
# O tempo de ensaio (a máquina dos testes não chega ao Open-Meteo): 16 dias de «previsão» e as «médias dos últimos anos» por dia do ano.
# Cada servidor (com app, sem app) tem a sua pasta de cache, para um não ler o que o outro guardou.
for C in /tmp/site-ensaio-cache /tmp/site-ensaio-cache-semapp; do php demo/ferramentas/site/semear-tempo.php "$C"; done
rm -f /tmp/app-ensaio-medidas.log /tmp/app-ensaio-pedidos.log /tmp/app-ensaio-chamadas.log
# O contador começa do zero em cada bateria: duas baterias em menos de meia hora juntariam as visitas de ensaio numa só (mesmo aparelho,
# mesma rede, mesmo dia = o mesmo visitante) e o teste da versão 12 contaria mal.
rm -rf /tmp/site-ensaio-cache/medida /tmp/site-ensaio-cache-semapp/medida
php -S 127.0.0.1:8799 demo/ferramentas/site/app-ensaio.php > /tmp/app-ensaio.log 2>&1 & P1=$!
# Sem subshell («-t pasta» em vez de «cd pasta»): assim $! é o próprio php e o trap do fim pára-o mesmo (antes ficava a correr).
php -S 127.0.0.1:8791 -t /tmp/site-ensaio-app > /tmp/site-app.log 2>&1 & P2=$!
php -S 127.0.0.1:8792 -t /tmp/site-ensaio-semapp > /tmp/site-semapp.log 2>&1 & P3=$!
trap 'kill $P1 $P2 $P3 2>/dev/null || true' EXIT
for p in 8791 8792; do curl -sS -o /dev/null --retry 20 --retry-connrefused --retry-delay 1 "http://127.0.0.1:$p/"; done
echo "== portas"; curl -sS "http://127.0.0.1:8791/api/tarifa.php?entrada=2027-05-14&saida=2027-05-17&pax=6" | grep -q '"fonte":"app"' && echo "tarifa via app OK"
curl -sS "http://127.0.0.1:8792/api/tarifa.php?entrada=2027-05-14&saida=2027-05-17&pax=6" | grep -q '"fonte":"site"' && echo "tarifa de recurso OK"
curl -sS "http://127.0.0.1:8791/api/tempo.php?de=2027-05-14&ate=2027-05-17" | grep -q '"modo":"media"' && echo "tempo de uma estadia distante: médias OK"
curl -sS "http://127.0.0.1:8791/api/tempo.php" | grep -q '"ok":true' && echo "tempo dos próximos dias OK"
echo "== ensaio: noindex só quando o Host é novo.*"
P=$(curl -sS -H 'Host: novo.montecasabranca.pt' http://127.0.0.1:8791/); grep -q 'name="robots" content="noindex' <<<"$P" || { echo "FALHOU: a página não leva noindex com Host novo.montecasabranca.pt"; exit 1; }
P=$(curl -sS http://127.0.0.1:8791/); if grep -q 'name="robots" content="noindex' <<<"$P"; then echo "FALHOU: noindex fora do ensaio"; exit 1; fi
echo "noindex no ensaio OK · sem noindex na raiz OK"
echo "== capa: a opção escolhida, sem estudo à vista"
# O Diogo escolheu a capa 1 (15/11/2026): com uma só opção, ?capa= não faz nada, nem no ensaio. (Com várias opções em conteudo.php,
# o ensaio volta a mostrar os botões do estudo; fora do ensaio nunca.)
for H in novo.montecasabranca.pt montecasabranca.pt; do
  P=$(curl -sS -H "Host: $H" 'http://127.0.0.1:8791/?capa=3')
  if grep -q 'class="estudo-capa"' <<<"$P"; then echo "FALHOU: os botões do estudo da capa apareceram em $H"; exit 1; fi
  grep -q 'hero-titulo-ceu' <<<"$P" && grep -q 'piscina-dia' <<<"$P" || { echo "FALHOU: a capa em $H não é a opção 1 (fotografia 1, título no céu)"; exit 1; }
done
echo "capa 1 no ensaio e fora dele OK · sem botões de estudo OK"
echo "== versão: número, ficha no registo e «Ensaio · versão N» só no ensaio"
N=$(php -r '$v=json_decode((string)file_get_contents("site/versao.json"),true); echo is_array($v)&&isset($v["versao"])&&is_int($v["versao"])?$v["versao"]:"";')
[ -n "$N" ] || { echo "FALHOU: site/versao.json não tem o número da versão"; exit 1; }
grep -q "^### V$N · " docs/versoes/REGISTO.md || { echo "FALHOU: falta a ficha «### V$N · …» em docs/versoes/REGISTO.md"; exit 1; }
php -r '$v=json_decode((string)file_get_contents("docs/versoes/versoes.json"),true); exit(is_array($v)&&isset($v[$argv[1]])?0:1);' "$N" || { echo "FALHOU: a versão $N não está em docs/versoes/versoes.json"; exit 1; }
P=$(curl -sS -H 'Host: novo.montecasabranca.pt' http://127.0.0.1:8791/); grep -q "Ensaio · versão $N" <<<"$P" || { echo "FALHOU: o ensaio não mostra «Ensaio · versão $N»"; exit 1; }
P=$(curl -sS -H 'Host: montecasabranca.pt' http://127.0.0.1:8791/); if grep -q 'versao-ensaio' <<<"$P"; then echo "FALHOU: o número da versão apareceu fora do ensaio"; exit 1; fi
echo "versão $N com ficha no registo OK · à vista só no ensaio OK"
echo "== quem já ficou: as três notas, fora dos dados estruturados"
[ "$(grep -o 'class="nota-anel"' <<<"$P" | wc -l)" = "3" ] || { echo "FALHOU: a página não mostra as três notas (Booking, Airbnb, Google)"; exit 1; }
if grep -q 'aggregateRating' <<<"$P"; then echo "FALHOU: as notas das plataformas não podem ir para os dados estruturados"; exit 1; fi
echo "três notas na página OK · sem aggregateRating OK"
echo "== sem ligações para as plataformas (Diogo, 15/11/2026): nem nas notas, nem no rodapé"
if grep -Eiq '<a [^>]*href="https?://[^"]*(airbnb|booking|vrbo)\.' <<<"$P"; then echo "FALHOU: a página tem uma ligação para uma plataforma (Airbnb, Booking ou Vrbo)"; exit 1; fi
php -r '$p = stream_get_contents(STDIN); if (!preg_match("#<ul class=\"notas[ \"].*?</ul>#s", $p, $m)) exit(2); exit(stripos($m[0], "<a ") === false ? 0 : 1);' <<<"$P" || { echo "FALHOU: as três notas não podem ser ligações (ou a lista das notas não está na página)"; exit 1; }
echo "sem ligações para as plataformas OK"
# Versão 10 (as notas do Diogo de 3/12/2026 sobre a versão 9) que não podem voltar atrás sem se dar por isso:
# · nota 3, «Texto é coxo. Podem ficar até às 18h»: a resposta da hora de chegada diz «podem ficar até às 18h»;
# · nota 6, «Registo vem para linha à parte»: o registo tem a sua linha no rodapé (o cenário das capturas confere-a no ecrã);
# · nota 7, a página em inglês (/en/): responde, diz que é inglesa, as duas apontam uma para a outra, sem ligações para as
#   plataformas, a conta responde em inglês e o ficheiro das palavras inglesas não se serve (o .htaccess nega-o no servidor);
#   e a página inglesa do ensaio também leva noindex.
echo "== versão 10: a saída até às 18h, o registo em linha própria e a página em inglês"
grep -q 'podem ficar até às 18h' <<<"$P" || { echo "FALHOU: a resposta «A que horas podemos chegar?» não diz «podem ficar até às 18h»"; exit 1; }
if grep -q 'pode ficar para as 18h' <<<"$P"; then echo "FALHOU: voltou o texto antigo da saída («pode ficar para as 18h»)"; exit 1; fi
grep -q 'class="rodape-linha rodape-registo">Registo [0-9]*/AL<' <<<"$P" || { echo "FALHOU: o registo não está numa linha só dele no rodapé"; exit 1; }
grep -q '<html lang="pt-PT">' <<<"$P" && grep -q 'hreflang="en" href="[^"]*/en/"' <<<"$P" || { echo "FALHOU: a página portuguesa não diz a sua língua ou não aponta para a inglesa (hreflang)"; exit 1; }
[ "$(curl -sS -o /dev/null -w '%{http_code}' http://127.0.0.1:8791/en/)" = "200" ] || { echo "FALHOU: /en/ não respondeu 200"; exit 1; }
E=$(curl -sS -H 'Host: montecasabranca.pt' http://127.0.0.1:8791/en/)
grep -q '<html lang="en">' <<<"$E" && grep -q 'hreflang="pt-PT" href="http://127.0.0.1:8791/"' <<<"$E" && grep -q 'rel="canonical" href="[^"]*/en/"' <<<"$E" || { echo "FALHOU: a página inglesa não diz que é inglesa, ou não aponta para a portuguesa, ou o canónico não é /en/"; exit 1; }
grep -q 'A whole house' <<<"$E" && grep -q 'Registration no. [0-9]*/AL' <<<"$E" && grep -q 'you can stay until 6 pm' <<<"$E" || { echo "FALHOU: a página inglesa não tem os textos esperados (capa, registo, saída até às 6 pm)"; exit 1; }
if grep -Eiq '<a [^>]*href="https?://[^"]*(airbnb|booking|vrbo)\.' <<<"$E"; then echo "FALHOU: a página inglesa tem uma ligação para uma plataforma"; exit 1; fi
if grep -q 'name="robots" content="noindex' <<<"$E"; then echo "FALHOU: a página inglesa leva noindex fora do ensaio"; exit 1; fi
if grep -q 'versao-ensaio' <<<"$E"; then echo "FALHOU: o número da versão apareceu na página inglesa fora do ensaio"; exit 1; fi
E=$(curl -sS -H 'Host: novo.montecasabranca.pt' http://127.0.0.1:8791/en/); grep -q 'name="robots" content="noindex' <<<"$E" || { echo "FALHOU: a página inglesa do ensaio não leva noindex"; exit 1; }
curl -sS "http://127.0.0.1:8792/api/tarifa.php?entrada=2027-05-14&saida=2027-05-17&pax=6&lingua=en" | grep -q '"regras":\["Check-in from 4 pm","Check-out by 11 am"\]' || { echo "FALHOU: a conta do site não responde em inglês com lingua=en"; exit 1; }
curl -sS "http://127.0.0.1:8792/api/tarifa.php?entrada=2027-05-14&saida=2027-05-17&pax=6" | grep -q '"regras":\["Entrada a partir das 16h","Saída até às 11h"\]' || { echo "FALHOU: a conta do site deixou de responder em português por omissão"; exit 1; }
grep -q 'conteudo\\.en' site/.htaccess || { echo "FALHOU: o .htaccess não nega o ficheiro das palavras inglesas (conteudo.en.php)"; exit 1; }
for f in site/sitemap.xml site/llms.txt; do grep -q '/en/' "$f" || { echo "FALHOU: $f não fala da página inglesa"; exit 1; }; done
echo "saída até às 18h OK · registo em linha própria OK · /en/ responde, aponta para a portuguesa e fala inglês OK"
# Versão 11 (as notas do Diogo de 6/12/2026 sobre a versão 10) que não podem voltar atrás sem se dar por isso:
# · «A pergunta sobre animais passa para podemos levar os nossos animais?» (a resposta é a opção C, de 3/12); em inglês não muda;
# · «A foto grande do sem pressa está muito parecida com a foto grande do por fora»: escolheu a mesa posta ao pôr do sol; a que lá
#   estava (o alpendre com o mesmo pinheiro) não volta a abrir o capítulo;
# · em «Por dentro», as duas primeiras fotografias são sempre a dos sofás e a da bancada da cozinha (confere-o o cenário das capturas).
echo "== versão 11: a pergunta dos animais e a fotografia grande de «Sem pressa»"
grep -q 'Podemos levar os nossos animais?' <<<"$P" || { echo "FALHOU: a pergunta dos animais não é «Podemos levar os nossos animais?»"; exit 1; }
if grep -q 'Os animais também podem vir?' <<<"$P"; then echo "FALHOU: voltou a pergunta antiga dos animais («Os animais também podem vir?»)"; exit 1; fi
grep -q 'Os animais de companhia são bem-vindos. Falem com o Diogo antes da estadia para combinar os pormenores.' <<<"$P" || { echo "FALHOU: a resposta dos animais deixou de ser a opção C"; exit 1; }
grep -q 'Can we bring our pets?' <<<"$E" || { echo "FALHOU: a pergunta dos animais mudou na página inglesa (o inglês fica como estava)"; exit 1; }
php -r '$c = require "site/conteudo.php"; foreach ($c["momentos"] as $m) $b[$m["id"]] = $m["banda"]["src"];
  if ($b["sem-pressa"] !== "exterior/alpendre-por-do-sol.jpg") { echo "FALHOU: a fotografia grande de «Sem pressa» não é a mesa posta ao pôr do sol ({$b["sem-pressa"]})\n"; exit(1); }
  if ($b["por-fora"] !== "exterior/piscina-pinheiro-manha.jpg") { echo "FALHOU: a fotografia grande de «Por fora» mudou ({$b["por-fora"]}); o Diogo escolheu-a a 2/12\n"; exit(1); }' || exit 1
echo "pergunta dos animais OK · fotografia grande de «Sem pressa» OK"
# Versão 12 (as respostas do Diogo de 6/12/2026, para o site poder ir para o endereço a sério) que não podem voltar atrás:
# · «NIF sim»: o NIF da firma na letra pequena do rodapé, nas duas línguas;
# · «Linha da privacidade sim»: a linha por baixo dos botões do pedido de datas;
# · «livro de reclamações online deixa preparado mas não vamos colocar»: a ligação existe no código e não aparece na página;
# · a página já não pede nada ao Google Fonts (as letras são do próprio site);
# · «Colocar um contador de leads do site»: a porta do contador responde sem conteúdo e só aceita POST; a prova com visitas inventadas;
# · um pedido que a app não consegue receber (chave recusada, app em baixo) não se perde: fica anotado no site, com o motivo.
echo "== versão 12: NIF, privacidade, letras do próprio site, contador e pedido que não se perde"
grep -q 'Ângulos Castiços, Unipessoal Lda · NIF 516499769 · ' <<<"$P" || { echo "FALHOU: o rodapé não tem o NIF a seguir à firma"; exit 1; }
grep -q 'Tax no. (NIF) 516499769' <<<"$E" || { echo "FALHOU: o rodapé inglês não tem o NIF"; exit 1; }
grep -q 'id="pedido-privacidade">Os vossos contactos servem só para vos respondermos' <<<"$P" || { echo "FALHOU: falta a linha da privacidade no pedido de datas"; exit 1; }
grep -q 'id="pedido-privacidade">We only use your contact details to reply to you' <<<"$E" || { echo "FALHOU: falta a linha da privacidade no pedido de datas da página inglesa"; exit 1; }
# Versão 13 (Diogo, 7/12/2026: «O contador de visitas não é para ficar online. É um elemento técnico oculto que dará informações de
# kpi à app»): a página não anuncia o contador em lado nenhum. A linha «Este site não usa cookies. As visitas contam-se sem
# identificar ninguém.», que a versão 12 tinha no rodapé, não pode voltar; nem outra frase à vista que fale de visitas contadas.
if grep -qi 'não usa cookies\|uses no cookies\|visitas contam-se\|visits are counted\|contador de visitas\|visitor counter' <<<"$P$E"; then echo "FALHOU: a página voltou a falar do contador de visitas (é uma peça técnica escondida; Diogo, 7/12/2026)"; exit 1; fi
if grep -q 'sem_cookies' site/conteudo.php site/conteudo.en.php site/partes/contactos.php; then echo "FALHOU: a linha «sem cookies» voltou aos textos ou ao rodapé"; exit 1; fi
# O título e a descrição da página portuguesa dizem os dois sítios por onde se procura (decisão das palavras da zona, 25/10/2026).
grep -q '<title>Monte Casa Branca · [^<]*Montemor-o-Novo[^<]*Évora[^<]*</title>' <<<"$P" || { echo "FALHOU: o título da página portuguesa não diz Montemor-o-Novo e Évora"; exit 1; }
grep -q '<meta name="description" content="[^"]*até 8 pessoas[^"]*animais bem-vindos[^"]*Montemor-o-Novo[^"]*25 minutos de Évora[^"]*1 h de Lisboa' <<<"$P" || { echo "FALHOU: a descrição da página portuguesa não diz as 8 pessoas, os animais, Montemor-o-Novo, Évora e Lisboa"; exit 1; }
grep -q '25 minutos de Évora' site/llms.txt && grep -q 'Comporta a 50 minutos; Alqueva a 1 hora' site/llms.txt || { echo "FALHOU: o llms.txt em português não diz as distâncias (Évora, Comporta, Alqueva)"; exit 1; }
if grep -qi 'livroreclamacoes\|Livro de Reclama' <<<"$P$E"; then echo "FALHOU: o Livro de Reclamações apareceu na página (o Diogo quer-o preparado, mas desligado)"; exit 1; fi
php -r '$f = require "site/inc/factos.php"; $l = $f["livro_reclamacoes"] ?? null; exit(is_array($l) && $l["mostrar"] === false && str_starts_with((string)$l["url"], "https://www.livroreclamacoes.pt/") ? 0 : 1);' || { echo "FALHOU: o Livro de Reclamações não está preparado e desligado em inc/factos.php"; exit 1; }
if grep -qi 'fonts.googleapis\|fonts.gstatic' <<<"$P$E" || grep -rqi 'fonts.googleapis\|fonts.gstatic' site --include='*.php' --include='*.css' --include='*.js'; then echo "FALHOU: o site voltou a pedir letras ao Google Fonts"; exit 1; fi
for f in playfair-display-latin-400-normal playfair-display-latin-400-italic source-sans-3-latin-400-normal source-sans-3-latin-600-normal; do
  [ "$(curl -sS -o /dev/null -w '%{http_code}' "http://127.0.0.1:8791/assets/fontes/$f.woff2")" = "200" ] || { echo "FALHOU: a letra $f.woff2 não responde"; exit 1; }
  grep -q "fontes/$f.woff2" site/assets/css/site.css || { echo "FALHOU: a folha de estilos não chama a letra $f.woff2"; exit 1; }
done
[ "$(curl -sS -o /dev/null -w '%{http_code}' http://127.0.0.1:8791/api/medir.php)" = "405" ] || { echo "FALHOU: a porta do contador aceita outra coisa além de POST"; exit 1; }
[ "$(curl -sS -o /dev/null -w '%{http_code}' -X POST -d 'isto não é um resumo' http://127.0.0.1:8791/api/medir.php)" = "204" ] || { echo "FALHOU: a porta do contador não responde 204 a um POST"; exit 1; }
# Como o servidor vê quem visita: pedido direto, ou por uma máquina intermédia do alojamento (vale o fim do X-Forwarded-For). Aqui o
# pedido vem da própria máquina (endereço local): sem mais nada é «direta»; com o cabeçalho de uma máquina intermédia é «intermedia».
curl -sS -D - -o /dev/null http://127.0.0.1:8791/api/medir.php | tr -d '\r' | grep -qi '^X-Mcb-Rede: direta$' || { echo "FALHOU: a porta do contador não diz como vê quem visita (X-Mcb-Rede: direta)"; exit 1; }
curl -sS -D - -o /dev/null -H 'X-Forwarded-For: 85.240.1.2' http://127.0.0.1:8791/api/medir.php | tr -d '\r' | grep -qi '^X-Mcb-Rede: intermedia$' || { echo "FALHOU: atrás de uma máquina intermédia a porta do contador devia dizer «intermedia»"; exit 1; }
php demo/ferramentas/site/provar-medida.php http://127.0.0.1:8799 || exit 1
for QUEM in chave avaria; do
  R=$(curl -sS -X POST -H 'Content-Type: application/json' -d "{\"nome\":\"Ensaio\",\"email\":\"$QUEM@exemplo.pt\",\"entrada\":\"2027-05-14\",\"saida\":\"2027-05-17\",\"pax\":6,\"preco_mostrado\":1170,\"lingua\":\"pt\"}" http://127.0.0.1:8791/api/prereserva.php)
  grep -q '"erro":"sem_app"' <<<"$R" && grep -q 'Anotámos o pedido para 14/5–17/5/2027' <<<"$R" || { echo "FALHOU: um pedido que a app não recebe ($QUEM) não ficou anotado no site: $R"; exit 1; }
  grep -q "\"email\":\"$QUEM@exemplo.pt\"" /tmp/site-ensaio-cache/pedidos.log && grep -q '"porque":"a app respondeu' /tmp/site-ensaio-cache/pedidos.log || { echo "FALHOU: o pedido que a app não recebeu ($QUEM) não está no registo do site, com o motivo"; exit 1; }
done
R=$(curl -sS -X POST -H 'Content-Type: application/json' -d '{"nome":"Ensaio","email":"ok@exemplo.pt","entrada":"2027-05-14","saida":"2027-05-17","pax":6,"preco_mostrado":1170,"lingua":"en"}' http://127.0.0.1:8791/api/prereserva.php)
grep -q '"ok":true' <<<"$R" && grep -q 'We have received your request for 14 May – 17 May 2027 (no. 7)' <<<"$R" || { echo "FALHOU: o pedido aceite pela app não respondeu com a mensagem dela, em inglês: $R"; exit 1; }
echo "NIF e linhas da privacidade nas duas línguas OK · Livro de Reclamações preparado e desligado OK · letras do próprio site OK · contador OK · pedido que não se perde OK"
# Versão 14 (Diogo, 7/12/2026: «Queres alterar o site? Depois de meses atrás da versão final? Não vai acontecer. Deixa em off ou
# escondido os termos que precisam ser inseridos para serem encontrados pelo llm. Inclui casa para 8-10 pessoas. […] Preciso que a
# casa entre em pesquisas ou por localização, ou seja quando alguém está a passar na zona ou quando procura para ir a Évora»): os
# termos de pesquisa vão só no que as máquinas leem (a cabeça da página e o llms.txt), dizem a verdade (a lotação é a dos factos:
# «8 a 10 pessoas» vai sempre com «camas para 8») e não aparecem no que se vê; as perguntas dadas aos motores de busca são as da
# página, nem mais uma; e não há texto escondido dentro da página.
echo "== versão 14: o que só as máquinas leem"
php demo/ferramentas/site/conferir-maquinas.php http://127.0.0.1:8791 || exit 1
echo "== capturas"; node demo/ferramentas/site/captura-site.cjs http://127.0.0.1:8791 "$SAIDA" app
node demo/ferramentas/site/captura-site.cjs http://127.0.0.1:8792 "$SAIDA" semapp
# Geometria (16/11/2026): o que o iPhone do Diogo mostrou e os testes em Chromium não viam (fotografias em caixas meio vazias, campos das
# datas a sair do ecrã, menus presos). Corre em cada motor de MOTORES; no GitHub são «chromium webkit» (o WebKit é o motor do Safari e de
# todos os browsers do iPhone). Na máquina da sessão só há Chromium. Corre os motores todos antes de falhar, para se ver cada resultado.
echo "== geometria em: ${MOTORES:-chromium}"; GEO=0
for M in ${MOTORES:-chromium}; do node demo/ferramentas/site/geometria.cjs http://127.0.0.1:8792 "$SAIDA" "$M" || GEO=1; done
# A página em inglês (versão 10), nos mesmos motores: sem erros nem ficheiros em falta, sem português à vista, o painel e a conta em
# inglês, as ligações entre as duas línguas. Contra o servidor sem app (é o site a fazer a conta e a responder, em inglês).
echo "== a página em inglês em: ${MOTORES:-chromium}"; ING=0
for M in ${MOTORES:-chromium}; do node demo/ferramentas/site/ingles.cjs http://127.0.0.1:8792 "$SAIDA" "$M" || ING=1; done
# A versão 12 na página a correr, em cada motor (contra o servidor com app: o pedido entra na app de ensaio e o contador conta-o).
echo "== a versão 12 em: ${MOTORES:-chromium}"; V12=0
for M in ${MOTORES:-chromium}; do node demo/ferramentas/site/medida.cjs http://127.0.0.1:8791 "$SAIDA" "$M" /tmp/site-ensaio-app || V12=1; done
echo "== avisos PHP nos registos"; if grep -hE 'Warning|Notice|Fatal|Deprecated' /tmp/site-app.log /tmp/site-semapp.log; then echo "FALHOU: avisos PHP"; exit 1; fi; echo "sem avisos PHP"
[ "$GEO" = "0" ] || { echo "FALHOU: geometria (ver acima em que motor e porquê)"; exit 1; }
[ "$ING" = "0" ] || { echo "FALHOU: a página em inglês (ver acima em que motor e porquê)"; exit 1; }
[ "$V12" = "0" ] || { echo "FALHOU: a versão 12 (ver acima em que motor e porquê)"; exit 1; }
