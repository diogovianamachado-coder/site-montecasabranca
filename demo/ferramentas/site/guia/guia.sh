#!/usr/bin/env bash
# O guia «o site em português, com as fotografias»: o site fotografado parte a parte, com o número de cada linha do documento
# «o inglês ao lado do português» ao lado do texto a que corresponde, e no fim as fotografias do site, uma a uma, com o número
# da linha que as descreve. Lê-se ao lado do PDF e do Word do inglês. (Pedido do Diogo, 7/12/2026: «faz um pdf em português com
# o site com fotos para servir de guia».)
#
# Uso:  bash demo/ferramentas/site/guia/guia.sh [<linhas.json>] [<saída.pdf>]
#   <linhas.json>  a base das linhas (por omissão, a mais recente de docs/conteudos/*_ingles_ao_lado_do_portugues.linhas.json);
#                  tem de ser a que acompanha o PDF e o Word que a pessoa tem na mão, porque os números saem dela
#   <saída.pdf>    por omissão docs/conteudos/<data de hoje>_guia_do_site_em_portugues.pdf
# Precisa de php 8.1+, node, playwright e Pillow (os mesmos das outras ferramentas). Não toca no servidor: monta uma cópia da
# pasta site/ na máquina, como no ensaio (sem as portas da app: calendário e tempo de exemplo, conta feita pelo site).
# Refaz-se sempre que os textos, as fotografias ou a base das linhas mudarem.
set -euo pipefail
RAIZ="$(cd "$(dirname "$0")/../../../.." && pwd)"; cd "$RAIZ"
LINHAS="${1:-$(ls docs/conteudos/*_ingles_ao_lado_do_portugues.linhas.json | sort | tail -1)}"
SAIDA="${2:-docs/conteudos/$(date +%F)_guia_do_site_em_portugues.pdf}"
[ -f "$LINHAS" ] || { echo "não encontro a base das linhas: $LINHAS"; exit 2; }
PORTA=8796; TMP="$(mktemp -d)"; CACHE="$TMP/cache"
cp -r site "$TMP/site"
cat > "$TMP/site/config.php" <<PHP
<?php
// Configuração para as capturas do guia: como no ensaio, sem as portas da app (calendário de exemplo, conta feita pelo site).
declare(strict_types=1);
return ['SITE_URL' => 'http://127.0.0.1:$PORTA', 'APP_URL' => 'http://127.0.0.1:8798', 'SITE_CHAVE' => '',
    'OCUPACAO_EXEMPLO' => true, 'CACHE_DIR' => '$CACHE', 'LINGUA' => 'pt'];
PHP
php demo/ferramentas/site/semear-tempo.php "$CACHE"
if curl -s -o /dev/null --max-time 2 "http://127.0.0.1:$PORTA/"; then echo "a porta $PORTA já está ocupada por outro servidor: pára-o e volta a correr"; exit 1; fi
PHP_CLI_SERVER_WORKERS=4 php -S "127.0.0.1:$PORTA" -t "$TMP/site" > "$TMP/site.log" 2>&1 & SERVIDOR=$!
trap 'kill "$SERVIDOR" 2>/dev/null || true; rm -rf "$TMP"' EXIT
curl -s -o /dev/null --retry 20 --retry-connrefused --retry-delay 1 "http://127.0.0.1:$PORTA/"
echo "base das linhas: $LINHAS"
node demo/ferramentas/site/guia/guia.cjs "http://127.0.0.1:$PORTA" "$LINHAS" "$TMP/capturas"
python3 demo/ferramentas/site/guia/guia.py "$TMP/capturas" "$LINHAS" "$RAIZ/site" "$TMP/folha"
node demo/ferramentas/site/ingles_pdf.cjs "$TMP/folha/guia.html" "$SAIDA" "Monte Casa Branca · o site em português, com as fotografias · guia"
if grep -hE 'Warning|Notice|Fatal|Deprecated' "$TMP/site.log"; then echo "(avisos PHP no registo: ver acima)"; fi
ls -la "$SAIDA"
