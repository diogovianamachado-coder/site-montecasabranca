#!/usr/bin/env bash
# Prova do site/.htaccess num Apache a sério (o servidor de ensaio do PHP não lê o .htaccess; a Amen usa Apache).
# Um erro neste ficheiro deita o site inteiro abaixo (HTTP 500), por isso prova-se antes de enviar:
#   · www. → sem www, com 301, o caminho e a pergunta inteiros; a pasta .well-known fica de fora (é por lá que se renova o certificado);
#   · o endereço sem www e o ensaio (novo.) não são redirecionados;
#   · no ensaio, o robots.txt é o que bloqueia tudo e as respostas levam «noindex»; fora do ensaio, não;
#   · o que não se pode servir não se serve (configuração, textos, inc/, partes/, cache/);
#   · as letras saem com o tipo certo e guardam-se um ano; as fotografias, a folha de estilos e o JavaScript, uma semana.
# Uso: bash demo/ferramentas/site/provar-htaccess.sh        (precisa do apache2; sem ele, avisa e sai com 0)
set -uo pipefail
RAIZ="$(cd "$(dirname "$0")/../../.." && pwd)"
APACHE="$(command -v apache2 || command -v httpd || true)"
[ -n "$APACHE" ] || { echo "(sem Apache nesta máquina: a prova do .htaccess não correu)"; exit 0; }
MODS=""; for d in /usr/lib/apache2/modules /usr/lib64/httpd/modules /usr/libexec/apache2; do [ -f "$d/mod_rewrite.so" ] && MODS="$d"; done
[ -n "$MODS" ] || { echo "(não encontrei os módulos do Apache: a prova do .htaccess não correu)"; exit 0; }
T="$(mktemp -d)"; PORTA=8787
mkdir -p "$T/site" "$T/logs"
cp -r "$RAIZ/site/." "$T/site/"
mkdir -p "$T/site/.well-known/acme-challenge" "$T/site/cache"; echo "prova" > "$T/site/.well-known/acme-challenge/abc"; echo "segredo" > "$T/site/cache/pedidos.log"
MPM=mpm_event; [ -f "$MODS/mod_mpm_event.so" ] || MPM=mpm_prefork
{
  echo "ServerRoot \"$T\""; echo "PidFile \"$T/apache.pid\""; echo "Listen 127.0.0.1:$PORTA"; echo "ServerName localhost"
  echo "ErrorLog \"$T/logs/erros.log\""; echo "LogLevel warn"
  for m in $MPM authz_core mime dir rewrite headers setenvif deflate filter; do [ -f "$MODS/mod_$m.so" ] && echo "LoadModule ${m}_module \"$MODS/mod_$m.so\""; done
  [ -f /etc/mime.types ] && echo "TypesConfig /etc/mime.types"
  echo "DocumentRoot \"$T/site\""
  echo "<Directory \"$T/site\">"; echo "  AllowOverride All"; echo "  Require all granted"; echo "</Directory>"
} > "$T/apache.conf"
"$APACHE" -f "$T/apache.conf" -t > "$T/logs/sintaxe.log" 2>&1 || { echo "FALHOU: o Apache não aceita a configuração de ensaio:"; cat "$T/logs/sintaxe.log"; exit 1; }
"$APACHE" -f "$T/apache.conf" -k start > "$T/logs/arranque.log" 2>&1
trap '"$APACHE" -f "$T/apache.conf" -k stop > /dev/null 2>&1; sleep 0.5; rm -rf "$T"' EXIT
LIGOU=0; for i in 1 2 3 4 5 6 7 8 9 10; do if curl -s -o /dev/null "http://127.0.0.1:$PORTA/robots.txt"; then LIGOU=1; break; fi; sleep 0.5; done
# Se o Apache de ensaio nem chegou a arrancar nesta máquina (não é do .htaccess: esse só se lê a cada pedido), avisa e segue.
if [ "$LIGOU" = "0" ]; then echo "(o Apache de ensaio não arrancou nesta máquina: a prova do .htaccess não correu)"; cat "$T/logs/arranque.log" "$T/logs/erros.log" 2>/dev/null | head -5; exit 0; fi

N=0; MAU=0
ver() { # ver "o que é" "esperado" "visto"
  N=$((N+1)); if [ "$2" != "$3" ]; then MAU=$((MAU+1)); echo "FALHOU: $1 · esperado «$2» · visto «$3»"; fi
}
tem() { # tem "o que é" "padrão" "texto"
  N=$((N+1)); if ! grep -qiE -- "$2" <<<"$3"; then MAU=$((MAU+1)); echo "FALHOU: $1 · não encontrei «$2» em: $(head -c 300 <<<"$3" | tr '\r\n' '  ')"; fi
}
naotem() { N=$((N+1)); if grep -qiE -- "$2" <<<"$3"; then MAU=$((MAU+1)); echo "FALHOU: $1 · encontrei «$2»"; fi; }
cab() { curl -s -o /dev/null -D - -H "Host: $1" "http://127.0.0.1:$PORTA$2"; }
cod() { curl -s -o /dev/null -w '%{http_code}' -H "Host: $1" "http://127.0.0.1:$PORTA$2"; }

# o ficheiro inteiro é aceite (um erro de sintaxe daria 500 em tudo)
ver "o .htaccess é aceite pelo Apache (robots.txt responde)" "200" "$(cod montecasabranca.pt /robots.txt)"

# www. → sem www
C="$(cab www.montecasabranca.pt /)"
tem "www: a entrada responde 301" '^HTTP/1\.1 301' "$C"
tem "www: a entrada vai para o endereço sem www, em https" '^Location: https://montecasabranca\.pt/\s*$' "$C"
C="$(cab www.montecasabranca.pt '/en/?utm_source=instagram&x=1')"
tem "www: o caminho e a pergunta seguem inteiros" '^Location: https://montecasabranca\.pt/en/\?utm_source=instagram&x=1\s*$' "$C"
C="$(cab WWW.MonteCasaBranca.pt /assets/css/site.css)"
tem "www: vale com maiúsculas e para qualquer ficheiro" '^Location: https://MonteCasaBranca\.pt/assets/css/site\.css\s*$' "$C"
ver "www: a pasta .well-known não é redirecionada (renovação do certificado)" "200" "$(cod www.montecasabranca.pt /.well-known/acme-challenge/abc)"
ver "www: o que é proibido continua proibido (a proibição vem antes do redirecionamento)" "403" "$(cod www.montecasabranca.pt /config.exemplo.php)"

# sem www e o ensaio: sem redirecionamento
ver "sem www: a folha de estilos responde 200" "200" "$(cod montecasabranca.pt /assets/css/site.css)"
ver "ensaio: a folha de estilos responde 200" "200" "$(cod novo.montecasabranca.pt /assets/css/site.css)"
naotem "sem www: nada de Location" '^Location:' "$(cab montecasabranca.pt /assets/css/site.css)"

# o robots.txt e o noindex do ensaio
R="$(curl -s -H 'Host: novo.montecasabranca.pt' "http://127.0.0.1:$PORTA/robots.txt")"
tem "ensaio: o robots.txt bloqueia tudo" '^Disallow: /\s*$' "$R"
R="$(curl -s -H 'Host: montecasabranca.pt' "http://127.0.0.1:$PORTA/robots.txt")"
tem "raiz: o robots.txt deixa entrar e aponta o mapa do site" '^Sitemap: https://montecasabranca\.pt/sitemap\.xml' "$R"
naotem "raiz: o robots.txt não bloqueia tudo" '^Disallow: /\s*$' "$R"
tem "ensaio: as respostas levam noindex" '^X-Robots-Tag: noindex, nofollow' "$(cab novo.montecasabranca.pt /assets/css/site.css)"
naotem "raiz: as respostas não levam noindex" '^X-Robots-Tag:' "$(cab montecasabranca.pt /assets/css/site.css)"

# o que não se serve
echo "<?php return ['SITE_CHAVE' => 'segredo'];" > "$T/site/config.php"; cp "$T/site/config.php" "$T/site/config.php.bak"; cp "$T/site/config.php" "$T/site/config.novo.123.php"
for f in /config.php /config.php.bak /config.novo.123.php /config.exemplo.php /conteudo.php /conteudo.en.php /LEIA-ME.md /inc/util.php /inc/medida.php /partes/dock.php /cache/pedidos.log /cache/ /cache/medida/2027-01-01.jsonl; do
  ver "não se serve: $f" "403" "$(cod montecasabranca.pt "$f")"
done
L="$(cod montecasabranca.pt /assets/)"; [ "$L" = "404" ] && L=403   # sem o módulo das listagens é 404; com ele e «Options -Indexes», 403: em nenhum caso se mostra
ver "a listagem de uma pasta não se mostra" "403" "$L"

# as letras, as fotografias, a folha de estilos e o JavaScript
C="$(cab montecasabranca.pt /assets/fontes/source-sans-3-latin-400-normal.woff2)"
tem "letras: respondem 200" '^HTTP/1\.1 200' "$C"
tem "letras: tipo font/woff2" '^Content-Type: font/woff2' "$C"
tem "letras: guardam-se um ano" '^Cache-Control: public, max-age=31536000, immutable' "$C"
tem "folha de estilos: guarda-se uma semana" '^Cache-Control: public, max-age=604800' "$(cab montecasabranca.pt /assets/css/site.css)"
tem "JavaScript: guarda-se uma semana" '^Cache-Control: public, max-age=604800' "$(cab montecasabranca.pt /assets/js/site.js)"
tem "fotografias: guardam-se uma semana" '^Cache-Control: public, max-age=604800' "$(cab montecasabranca.pt /fotos/exterior/piscina-dia.jpg)"
tem "todas as respostas: X-Content-Type-Options" '^X-Content-Type-Options: nosniff' "$(cab montecasabranca.pt /robots.txt)"

if [ -s "$T/logs/erros.log" ] && grep -qiE 'htaccess|Invalid command|not allowed here' "$T/logs/erros.log"; then MAU=$((MAU+1)); echo "FALHOU: o Apache queixou-se do .htaccess:"; grep -iE 'htaccess|Invalid command|not allowed here' "$T/logs/erros.log" | head -5; fi
[ "$MAU" = "0" ] || { echo "FALHOU: .htaccess · $MAU de $N verificações erradas"; exit 1; }
echo ".htaccess num Apache a sério: TUDO CERTO · $N verificações ($("$APACHE" -v 2>/dev/null | head -1 | sed 's/^Server version: //'))"
