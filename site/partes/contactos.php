<?php $K = $C['contactos']; $m = $F['morada']; ?>
<footer id="contactos" class="contactos">
  <div class="contentor">
    <div class="reveal">
      <p class="eyebrow eyebrow-foto"><?= e($K['eyebrow']) ?></p>
      <h2 class="contactos-titulo"><?= e($K['titulo']) ?></h2>
      <p class="contactos-texto"><?= e($K['texto']) ?></p>
      <ul class="contactos-lista">
        <li><a href="<?= e($F['ligacoes']['whatsapp']) ?>" target="_blank" rel="noopener noreferrer"><?= icone('whatsapp') ?><?= e($F['telefone']) ?></a></li>
        <li><a href="mailto:<?= e($F['email']) ?>"><?= icone('email') ?><?= e($F['email']) ?></a></li>
        <li><a href="<?= e($F['ligacoes']['instagram']) ?>" target="_blank" rel="noopener noreferrer"><?= icone('instagram') ?><?= e($F['instagram_handle']) ?></a></li>
      </ul>
    </div>
    <div class="contactos-rodape">
      <a href="#inicio" class="logo logo-rodape" aria-label="<?= e($F['nome']) ?>"></a>
      <p class="rodape-linha"><?= e($K['rodape']) ?></p>
      <?php // O registo numa linha só dele (versão 10; Diogo, 3/12/2026: «Registo vem para linha à parte») ?>
      <p class="rodape-linha rodape-registo"><?= e(str_replace('{registo}', $F['registo_al'], $K['rodape_registo'])) ?></p>
      <!-- Identificação legal e morada completa (o único sítio da página onde aparece), em letra pequena.
           Sem ligações para as plataformas (Diogo, 15/11/2026: «não quero links para as plataformas»). -->
      <?php // Versão 12 (Diogo, 6/12/2026: «NIF sim»): o NIF da firma a seguir ao nome dela. ?>
      <p class="legal"><?= e($F['firma']) ?> · <?= e(str_replace('{nif}', $F['nif'], $K['nif'])) ?> · <?= e($m['rua']) ?>, <?= e($m['localidade']) ?>, <?= e($m['codigo_postal']) ?> <?= e($m['concelho']) ?><?= mcb_lingua() === 'en' ? ', Portugal' : '' ?></p>
      <?php // O site não usa cookies e conta as visitas sem saber quem as faz (inc/medida.php): diz-se aqui, na letra pequena.
            // O Livro de Reclamações eletrónico está preparado e desligado (inc/factos.php → 'livro_reclamacoes' → 'mostrar'). ?>
      <p class="legal rodape-privacidade"><?= e($K['sem_cookies']) ?><?php if (!empty($F['livro_reclamacoes']['mostrar'])): ?> · <a class="rodape-livro" href="<?= e($F['livro_reclamacoes']['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($K['livro_reclamacoes']) ?></a><?php endif; ?></p>
      <?php [$lt, $ln, $lh, $lc] = $C['lingua']['outra']; // a outra língua, também aqui ?>
      <p class="legal rodape-lingua"><a class="lingua" href="<?= e($lh) ?>" hreflang="<?= e($lc) ?>" lang="<?= e($lc) ?>"><?= e($ln) ?></a></p>
      <?php if (!empty($ENSAIO_VERSAO)): // só no ensaio: o número da versão publicada (docs/versoes/REGISTO.md)
        $dv = DateTimeImmutable::createFromFormat('!Y-m-d', $ENSAIO_VERSAO['data']); ?>
      <p class="legal versao-ensaio" id="versao-ensaio">Ensaio · versão <?= (int)$ENSAIO_VERSAO['numero'] ?><?= $dv ? ' · ' . e($dv->format('d/m/Y')) : '' ?><span class="so-reduz"> · este aparelho pede menos movimento: as fotografias andam mais devagar</span></p>
      <?php endif; ?>
    </div>
  </div>
</footer>
