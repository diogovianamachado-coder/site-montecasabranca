<?php $N = $C['n2']; $L = $F['ligacoes']; ?>
<!-- Nacional 2: um só bloco, como na versão 2 (versão 6; Diogo, 19/11/2026: «parecem 3 módulos diferentes … Dar importância às fotos
     e mensagem e ter o programa como acessório mais informativo»; e, sobre o arranjo da versão 2: «Tem mais lógica assim, mas
     enquadra e dimensiona como achares melhor»). O traço fino à esquerda junta tudo: o sobretítulo, o título, a mensagem, as
     fotografias em destaque (passam devagar ao rolar) e o programa pequeno, com os dias em itálico e o texto ao lado; por fim a
     estadia mínima e a ligação. No computador, as fotografias ficam à direita, ao lado do texto e do programa.
     Versão 9 (Diogo, 2/12/2026: «o baloiço tinha escolhido para ficar também no passeio de 2 dias a Évora e Montemor. Deixa ficar
     nas 2»): duas fotografias, uma por cima da outra, a vila e Évora, os dois dias do passeio. Um toque abre-as em grande. -->
<section id="nacional2" class="capitulo capitulo-lugar n2" aria-labelledby="t-nacional2">
  <div class="contentor">
    <div class="n2-bloco">
      <div class="n2-texto reveal">
        <p class="eyebrow"><?= e($N['eyebrow']) ?></p>
        <h2 id="t-nacional2" class="n2-titulo"><?= e($N['titulo']) ?></h2>
        <p class="n2-mensagem"><?= e($N['texto']) ?></p>
      </div>
      <div class="n2-fotos" data-galeria="<?= galeria_json($N['titulo'], $N['fotos']) ?>">
        <?php foreach (array_values($N['fotos']) as $i => $f): // sem legenda por baixo (versão 5: «retirar as micro legendas das fotos»); a descrição fica no alt ?>
        <figure class="n2-foto" data-mexe data-entra>
          <button type="button" class="foto-botao abrir-galeria" data-inicio="<?= $i ?>" aria-label="<?= e($f['alt'] . ' · abrir a fotografia') ?>"><span class="foto-mexe"><?= foto_img($f, ['draggable' => 'false'], true, false, true) ?></span></button>
        </figure>
        <?php endforeach; ?>
      </div>
      <div class="n2-programa reveal">
        <ol class="programa">
          <?php foreach ($N['programa'] as [$dia, $o]): ?>
          <li><span class="programa-dia"><?= e($dia) ?></span><span class="programa-o"><?= e($o) ?></span></li>
          <?php endforeach; ?>
        </ol>
        <p class="programa-nota"><?= e($N['nota']) ?></p>
        <p class="abertura-ligacao"><a href="<?= e($L[$N['ligacao'][1]]) ?>" target="_blank" rel="noopener noreferrer" class="ligacao-seta"><?= e($N['ligacao'][0]) ?><?= icone('fora') ?></a></p>
      </div>
    </div>
  </div>
</section>
