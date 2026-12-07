<?php
// ============================================================================
//  Monte Casa Branca · CONTEÚDO DO SITE
//  Este é o ficheiro para editar textos, legendas, perguntas e fotografias.
//  Não é preciso tocar no código: o index.php e as partes lêem tudo daqui.
//  Regras: factos só do FACTOS.md (inc/factos.php); «Reguengo» só na morada.
//  Tom (Diogo, 15/11/2026): frases curtas, calorosas, na segunda pessoa do plural; nunca literal, nunca um testamento.
//  Fotografias: ficheiro em fotos/<álbum>/; 'pos' é o ponto de foco (object-position, ex. '20% 70%'); 'pos_m' o mesmo, só no telemóvel.
//  Se existir um ficheiro com o mesmo nome e sufixo -m (ex. piscina-dia-m.jpg) é usado no telemóvel.
//  'legenda' é a frase curta escrita sobre a fotografia nos três capítulos da casa e em Montemor; 'alt' descreve a imagem a quem não a vê.
//  Composição (versão 3, 16/11/2026): feita com o Lovable a pedido do Diogo; cada capítulo abre com sobretítulo, título e uma frase.
//  Álbuns: 'sem_schema' => true deixa o álbum fora das imagens que os motores de busca recebem como «fotografias da casa».
// ============================================================================
declare(strict_types=1);

return [

    // ---- Cabeça da página (SEO) --------------------------------------------
    // Versão 13 (7/12/2026): o título e a descrição passaram a dizer «Évora» e «animais». São o que os motores de busca e os
    // assistentes leem primeiro, e o teste de captação desse dia mostrou que, em português, quem procura «casa para 8 com piscina
    // perto de Évora» não encontra nenhuma página que diga tudo de uma vez. As palavras são as da decisão do Diogo de 25/10/2026
    // (Évora, Alentejo, Montemor-o-Novo, «a 1 h de Lisboa»); a inglesa já as tinha. Até à versão 12: «Monte Casa Branca · Casa
    // inteira no Alentejo, Montemor-o-Novo» e «Uma casa inteira no Alentejo: 4 quartos, até 8 pessoas, piscina 10 × 5 m.
    // Montemor-o-Novo, a 1 h de Lisboa.»
    'titulo' => 'Monte Casa Branca · Casa inteira com piscina em Montemor-o-Novo, perto de Évora',
    'descricao' => 'Uma casa inteira no Alentejo: 4 quartos, até 8 pessoas, piscina 10 × 5 m, animais bem-vindos. Em Montemor-o-Novo, a 25 minutos de Évora e a 1 h de Lisboa.',
    'imagem_partilha' => 'exterior/piscina-dia.jpg',

    // ---- Menus ----------------------------------------------------------------
    // A barra de cima da capa (só no computador) e o menu completo (botão «Menu»). A ordem é a da página.
    // Versão 6 (Diogo, 19/11/2026, nota 3: «reposicionar a secção de fotos … no fim antes dos contactos?»; «propõe na próxima versão»):
    // a galeria passou para antes dos contactos, mais curta, e os dois menus mudaram com ela.
    'menu_topo' => [
        ['Montemor-o-Novo', '#montemor'],
        ['N2', '#nacional2'],
        ['Antes de chegar', '#antes-de-chegar'],
        ['Avaliações', '#avaliacoes'],
        ['Passear pelo Monte', '#galeria'],      // a galeria (Diogo, 15/11/2026: «vamos passar a chamar "passear pelo monte"»)
    ],
    'menu' => [
        // 'sub' = a linha pequena por baixo: cada palavra leva ao seu momento da casa
        ['A casa', '#a-casa', 'sub' => [['Por fora', '#por-fora'], ['Sem pressa', '#sem-pressa'], ['Por dentro', '#por-dentro']]],
        ['Montemor-o-Novo', '#montemor'],
        ['Nacional 2', '#nacional2'],
        ['Antes de chegar', '#antes-de-chegar'],
        ['Quem já ficou', '#avaliacoes'],
        ['Passear pelo Monte', '#galeria'],
        ['Contactos', '#contactos'],
    ],
    'menu_rodape' => 'Uma casa inteira no Alentejo',
    // O botão que aparece depois de um salto a meio da página (versão 6; Diogo, 18/11/2026: «precisa de um botão ou seta para voltar
    // ao ponto onde estava»).
    'voltar' => 'Voltar onde estava',

    // ---- 1. Início (capa) -------------------------------------------------------
    'inicio' => [
        'titulo' => ['Uma casa inteira', 'O Alentejo à vossa porta'],   // em cascata: a segunda linha desce um degrau
        'subtitulo' => 'Monte Casa Branca · Montemor-o-Novo, a 1 h de Lisboa',
        'etiquetas' => [['pessoas', 'Até 8 pessoas'], ['cama', '4 quartos'], ['ondas', 'Piscina 10 × 5 m']],
        'botao' => ['Entrar pela casa', '#a-casa'],
        // 'nota' (a frase pequena ao lado do botão) saiu na versão 5 (Diogo, 18/11/2026: «na capa retirar a frase da receção»);
        // a ideia passou para a resposta «A que horas podemos chegar?» de «Antes de chegar» («sim, coloca … na resposta à hora de entrada»).
        // A capa: escolhida pelo Diogo a 15/11/2026, para o computador e para o telemóvel («capa: 1 · capa telemóvel: 1»).
        // Fotografia 1, com o título no céu e quase sem máscara (o texto leva sombra própria); a casa fica toda à vista.
        // As opções 2 e 3 do estudo saíram (estão no histórico do repositório, commit 5f23bdc). Se um dia houver outro estudo,
        // basta juntar opções a 'capas': no ensaio, ?capa=N mostra cada uma, com botões para trocar.
        'capa' => '1',
        'capas' => [
            '1' => ['nome' => 'Fotografia 1 · título no céu · quase sem máscara', 'titulo' => 'ceu', 'mascara' => 'minima',
                'foto' => ['src' => 'exterior/piscina-dia.jpg', 'alt' => 'A piscina sob o céu azul do Alentejo, com a casa branca de telhado vermelho ao fundo', 'pos' => '50% 0%', 'pos_m' => '22% 50%']],
        ],
    ],

    // ---- 2. A casa: a mensagem «Por fora · Sem pressa · Por dentro» ----------------
    'casa' => [
        'eyebrow' => 'A casa',
        'titulo' => [['Por fora', '#por-fora'], ['Sem pressa', '#sem-pressa'], ['Por dentro', '#por-dentro']],   // em escada, sem setas (versão 6)
        'texto' => 'Uma casa inteira, só vossa, para abrir as portas e deixar o dia acontecer',
    ],

    // ---- 3. Os três capítulos da casa -----------------------------------------------
    // 'palavra' é o título grande do capítulo (a mesma do cartaz); 'frase' vem por baixo, a cor; 'texto' é o parágrafo e 'nota' a linha pequena.
    // 'banda' é a fotografia grande, de lado a lado, que abre o capítulo com a palavra escrita por cima e passa devagar ao rolar (versão
    // 6; as fotografias «com vida» da versão 1, nota 1 do Diogo de 18/11/2026). 'fotos' deslizam a seguir, sozinhas e devagar.
    // Versão 9 (1/12/2026): as fotografias são as que o Diogo escolheu, separador a separador (Dropbox «7. Fotos/site», pastas «2.»
    // a «7.» do PDF de 19/11). Uma fotografia que ele pôs em duas pastas aparece uma vez só. A ordem dentro de cada faixa é nossa.
    'momentos' => [
        [
            'id' => 'por-fora', 'palavra' => 'Por fora',
            'frase' => 'O melhor lugar é cá fora',
            'texto' => 'Da água à sombra do alpendre, o dia vive-se de portas abertas',
            // Separador 2: «possível de manter a mesma foto mas com menos zoom» (no telemóvel vê-se agora de um lado ao outro).
            'banda' => ['src' => 'exterior/piscina-pinheiro-manha.jpg', 'alt' => 'A piscina e o pinheiro grande, de manhã, com o sol a nascer por trás'],
            // Separador 3 (doze) e as duas do separador 2 que não ficaram na fotografia grande («as 2 que não usares, acrescenta
            // no separador 3»). A mesa de jantar do alpendre, que ele pôs também no separador 5, fica só lá.
            // Versão 10 (Diogo, 3/12/2026, com a versão 9 no iPhone: «Manter sempre as fotos da piscina na frente. As restantes podem
            // ser random e vêm depois»): as sete em que se vê a piscina vão à frente, sempre por esta ordem (do dia para o fim da
            // tarde); as outras seis vêm a seguir, numa ordem diferente em cada visita. 'frente' diz quantas são as da frente.
            'frente' => 7,
            'fotos' => [
                // a piscina
                ['src' => 'exterior/piscina-agua.jpg', 'alt' => 'A água da piscina em primeiro plano, com a casa e o chapéu-de-sol ao fundo', 'legenda' => 'A piscina, a casa e a luz do Alentejo'],
                ['src' => 'exterior/piscina-chapeu-sol.jpg', 'alt' => 'Espreguiçadeiras e chapéu-de-sol junto à piscina'],
                ['src' => 'exterior/piscina-sobreiro.jpg', 'alt' => 'A piscina e o pinheiro grande, com o sol por trás', 'legenda' => 'Ficar até a luz mudar'],
                ['src' => 'exterior/alpendre-vista-pinheiros.jpg', 'alt' => 'Do alpendre para a piscina e os pinheiros'],
                ['src' => 'exterior/casa-piscina-relvado-tarde.jpg', 'alt' => 'A casa e a piscina vistas do relvado, ao fim da tarde'],
                ['src' => 'exterior/piscina-reflexo-entardecer.jpg', 'alt' => 'O pinheiro refletido na piscina, ao entardecer', 'pos_m' => '55% 50%'],
                ['src' => 'exterior/por-do-sol-piscina-cao.jpg', 'alt' => 'O pôr do sol e um cão refletidos na piscina', 'pos' => '50% 30%'],
                // o resto (ao acaso, depois)
                ['src' => 'exterior/casa-alpendre-lateral.jpg', 'alt' => 'A fachada da casa com o alpendre e a barra azul'],
                ['src' => 'exterior/sombra-arvore-parede.jpg', 'alt' => 'A sombra da árvore na parede branca e azul'],
                ['src' => 'exterior/fachada-lateral-chamine.jpg', 'alt' => 'O branco e o azul da casa, com a chaminé ao fundo'],
                ['src' => 'exterior/chamine-arvore.jpg', 'alt' => 'A chaminé entre as árvores'],
                ['src' => 'quinta/casa-ervas-altas.jpg', 'alt' => 'A casa vista do campo, por entre as ervas altas'],
                ['src' => 'exterior/fachada-folhas-entardecer.jpg', 'alt' => 'A casa ao fim da tarde, vista por entre as folhas'],
            ],
        ],
        [
            'id' => 'sem-pressa', 'palavra' => 'Sem pressa',
            'frase' => 'A mesa pode esperar por todos',
            'texto' => 'Sombra para os dias quentes, uma mesa para as conversas longas e o campo sempre por perto',
            // Versão 11 (Diogo, 6/12/2026: «A foto grande do sem pressa está muito parecida com a foto grande do por fora. Que outras
            // sugestões tens aqui?»; das quatro opções que viu lado a lado escolheu esta): a mesa posta ao pôr do sol, que era a
            // primeira da faixa. A que aqui estava (exterior/alpendre-pinheiro.jpg: o alpendre com o mesmo pinheiro, o mesmo chapéu e as
            // mesmas espreguiçadeiras da fotografia grande de «Por fora») fica só na galeria.
            'banda' => ['src' => 'exterior/alpendre-por-do-sol.jpg', 'alt' => 'Mesa posta no alpendre, com o sol a pôr-se atrás do pinheiro'],
            // Separador 5: três dos anúncios e sete do telemóvel do Diogo. A sombra da árvore na parede, que estava também
            // nesta pasta, fica só em «Por fora». Desde a versão 11 a faixa abre com os dois copos à sombra do alpendre.
            'fotos' => [
                ['src' => 'exterior/alpendre.jpg', 'alt' => 'Duas cadeiras brancas e copos de vinho no alpendre', 'legenda' => 'Dois copos e a tarde inteira'],
                ['src' => 'exterior/petiscos-alpendre.jpg', 'alt' => 'Petiscos e um copo de vinho no alpendre, com o pinheiro ao fundo', 'pos' => '50% 80%'],
                ['src' => 'exterior/alpendre-mesa-jantar.jpg', 'alt' => 'A mesa de jantar no alpendre', 'legenda' => 'Lugar para todos à mesa'],
                ['src' => 'exterior/cao-puff-pinheiro.jpg', 'alt' => 'Um cão a dormir num pufe, com o pinheiro ao fundo', 'pos' => '50% 78%'],
                ['src' => 'exterior/copos-piscina.jpg', 'alt' => 'Dois copos na mesa, junto à piscina, com o sol baixo', 'pos' => '50% 80%'],
                ['src' => 'exterior/alpendre-dia.jpg', 'alt' => 'Almoço no alpendre, com o campo em frente', 'legenda' => 'Almoçar com o campo em frente'],
                ['src' => 'exterior/rede-olival-sol.jpg', 'alt' => 'O olival e o pinheiro vistos da cama de rede', 'pos' => '50% 27%'],
                ['src' => 'exterior/por-do-sol-pinheiro-olival.jpg', 'alt' => 'O sol a pôr-se entre o pinheiro e as oliveiras', 'pos_m' => '33% 50%'],
                ['src' => 'exterior/cao-piscina-ceu-rosa.jpg', 'alt' => 'Um cão junto à piscina, com o céu cor-de-rosa do fim do dia', 'pos_m' => '73% 50%'],
                ['src' => 'exterior/piscina-anoitecer-puff.jpg', 'alt' => 'A piscina ao anoitecer, com um pufe e uma cadeira à beira da água', 'pos' => '50% 84%'],
            ],
        ],
        [
            'id' => 'por-dentro', 'palavra' => 'Por dentro',
            'frase' => 'Entrar sem deixar o exterior para trás',
            'texto' => 'O salão abre-se à piscina. A cozinha, a mesa e a sala dão lugar a cozinhar, conversar e ficar mais um pouco',
            'nota' => 'Quatro quartos, lareira na biblioteca e ar condicionado em todas as divisões',
            // Separador 6: o salão de portas abertas (era a primeira da faixa; a cozinha com a sala, que aqui estava, foi por ele
            // para a régua do fecho).
            'banda' => ['src' => 'interior/sala-portas.jpg', 'alt' => 'O salão visto pelas portas abertas: cozinha, mesa de refeições e zona de estar'],
            // Separador 7: doze, do salão aos quartos.
            // Versão 11 (Diogo, 6/12/2026, com a versão 10 no iPhone: «A foto com os sofás e a outra têm de fazer parte das 2
            // primeiras que aparecem sempre no separador por dentro. Terão de ser as primeiras. Retira de outras zonas se estiver em
            // duplicado. Ou seja, o que fizemos com as da piscina fazemos com esta agora»): a sala com as poltronas e a mesa ao fundo
            // (estava na faixa do fecho, de onde saiu) e a bancada da cozinha por baixo das vigas abrem sempre a faixa, por esta
            // ordem; as outras onze vêm a seguir, numa ordem diferente em cada visita. 'frente' diz quantas são as da frente.
            'frente' => 2,
            'fotos' => [
                ['src' => 'interior/sala-mesa.jpg', 'alt' => 'A mesa de refeições na sala'],
                ['src' => 'interior/salao-tecto-madeira.jpg', 'alt' => 'O salão com o teto de madeira à vista'],
                ['src' => 'interior/cozinha.jpg', 'alt' => 'A cozinha com ilha e balcão de madeira', 'legenda' => 'A cozinha, pronta para mais do que oito'],
                ['src' => 'interior/mesa-refeicoes.jpg', 'alt' => 'A mesa de refeições para oito'],
                ['src' => 'interior/sala-poltronas.jpg', 'alt' => 'As poltronas da sala'],
                ['src' => 'interior/poltrona-janela.jpg', 'alt' => 'A poltrona à janela'],
                ['src' => 'exterior/pateo-portas-vidro.jpg', 'alt' => 'O pátio visto do interior, pelas portas de vidro'],
                ['src' => 'interior/biblioteca-tapete-azul.jpg', 'alt' => 'A biblioteca, com o tapete azul e o sofá', 'legenda' => 'Livros, lareira e uma tarde inteira'],
                ['src' => 'interior/biblioteca-poltrona-estante.jpg', 'alt' => 'A poltrona da biblioteca e a estante'],
                ['src' => 'quartos/quarto-2.jpg', 'alt' => 'Quarto de casal com porta para o alpendre'],
                ['src' => 'quartos/quarto-duas-camas.jpg', 'alt' => 'Quarto com duas camas e porta para o exterior'],
                ['src' => 'quartos/quarto-manta-vermelha.jpg', 'alt' => 'Quarto com manta vermelha e tapete às riscas'],
                ['src' => 'quartos/quarto-duas-camas-2.jpg', 'alt' => 'Quarto com duas camas, roupa cinzenta'],
            ],
        ],
    ],

    // A frase que fecha o dia.
    'fecho' => 'Há dias em que não é preciso mais nada',

    // ---- 4. Fecho da casa: a frase e a fila de fotografias mais pequenas, para levar com o dedo -------
    // Sem casas de banho (Diogo, 15/11/2026: não fazem parte da mensagem nem das fotografias de destaque; só na galeria).
    // Todas do mesmo tamanho na faixa (Diogo, 17/11/2026). As que estão ao alto são recortadas na caixa: 'pos' diz que parte fica
    // à vista (horizontal e vertical, em %; por omissão o centro).
    // Versão 9 (1/12/2026), separador 8: as 28 que o Diogo pôs na pasta («coloquei umas tantas aqui … mas completa com as que já
    // tens previstas, por exemplo a da lareira») e oito das que cá estavam e ele não levou para outro separador. Saíram duas, quase
    // iguais a duas que ele pôs em «Por fora»: a casa vista do campo ao fim da tarde e o pôr do sol na piscina. As do Instagram
    // ficam para o fim («olhamos para estas no fim»).
    // Versão 10 (Diogo, 3/12/2026): a piscina à frente também aqui («Sim também», à pergunta se a regra de «Por fora» valia para
    // esta faixa): as cinco em que se vê a piscina abrem sempre a faixa, por esta ordem (do dia para a noite); as outras (30 desde a
    // versão 11) vêm a seguir, numa ordem diferente em cada visita, como sempre. 'frente' diz quantas são as da frente.
    'regua' => [
        'titulo' => 'Há mais casa para descobrir',
        'ligacao' => ['Passear pelo Monte', '#galeria'],
        'frente' => 5,
        'fotos' => [
            // a piscina, sempre à frente (versão 10)
            ['src' => 'exterior/casa-piscina-relvado.jpg', 'alt' => 'A casa, a piscina e o relvado num dia de verão', 'pos' => '50% 22%'],
            ['src' => 'exterior/piscina-chapeu-cao.jpg', 'alt' => 'A piscina, o chapéu-de-sol e um cão a passear na borda'],
            ['src' => 'exterior/casa-tronco-oliveira.jpg', 'alt' => 'A casa e a piscina por entre a oliveira'],
            ['src' => 'exterior/piscina-vista-do-alpendre.jpg', 'alt' => 'A piscina vista do alpendre, com o pinheiro ao fundo', 'pos' => '50% 40%'],
            ['src' => 'exterior/piscina-noite.jpg', 'alt' => 'A piscina iluminada, à noite'],
            // dos anúncios (pasta «8.»)
            ['src' => 'interior/cozinha-sala.jpg', 'alt' => 'A cozinha com a ilha e a sala ao fundo, cheias de luz'],
            ['src' => 'interior/sala-sofa-tv.jpg', 'alt' => 'A zona de estar com a televisão'],
            ['src' => 'interior/estantes-cozinha.jpg', 'alt' => 'As estantes da cozinha e o teto de madeira'],
            ['src' => 'interior/sala-mesa-sofa.jpg', 'alt' => 'Mesa de refeições e sofá, com a porta aberta para o alpendre'],
            ['src' => 'interior/biblioteca-sofa.jpg', 'alt' => 'O sofá da biblioteca, junto à lareira'],
            ['src' => 'quartos/espelho-quarto.jpg', 'alt' => 'O espelho de pé do quarto'],
            ['src' => 'interior/corredor-luz.jpg', 'alt' => 'O corredor com a luz do fim do dia'],
            ['src' => 'interior/cozinha-ilha.jpg', 'alt' => 'A ilha da cozinha e a porta para o pátio'],
            // do telemóvel do Diogo (pasta «8.»)
            ['src' => 'exterior/casa-arvore-ceu-azul.jpg', 'alt' => 'A casa branca e azul sob o céu limpo, com uma árvore sem folhas à frente', 'pos' => '50% 34%'],
            ['src' => 'exterior/espreguicadeiras-pinheiros.jpg', 'alt' => 'Espreguiçadeiras e uma poltrona branca, com os pinheiros ao fundo'],
            ['src' => 'quartos/quarto-comoda-porta.jpg', 'alt' => 'Um quarto com cómoda e porta para o alpendre', 'pos' => '50% 68%'],
            ['src' => 'exterior/casa-relvado-pinheiros.jpg', 'alt' => 'A casa vista do relvado, ao lado dos pinheiros'],
            ['src' => 'exterior/pateo-espreguicadeiras.jpg', 'alt' => 'Duas espreguiçadeiras no pátio, em frente às portas de vidro'],
            ['src' => 'exterior/alpendre-sofas-anoitecer.jpg', 'alt' => 'Os sofás do alpendre, com as luzes acesas ao anoitecer'],
            ['src' => 'interior/sala-caes-lareira.jpg', 'alt' => 'Dois cães deitados no tapete da sala, com a lareira acesa', 'pos' => '50% 95%'],
            ['src' => 'quinta/ovelhas-pinheiros-casa.jpg', 'alt' => 'Ovelhas à sombra dos pinheiros, com a casa ao fundo'],
            ['src' => 'exterior/arvore-em-flor-chamine.jpg', 'alt' => 'Uma árvore em flor junto à casa, com a chaminé ao fundo', 'pos' => '50% 60%'],
            ['src' => 'exterior/relvado-olival-fim-tarde.jpg', 'alt' => 'O relvado e o olival ao fim da tarde', 'pos' => '50% 35%'],
            ['src' => 'exterior/alpendres-pinheiro.jpg', 'alt' => 'Os alpendres da casa, com a mesa de fora e o pinheiro', 'pos' => '50% 45%'],
            ['src' => 'exterior/garrafa-azeite.jpg', 'alt' => 'Uma garrafa de azeite gravada com o nome Monte Casa Branca', 'pos' => '50% 100%'],
            ['src' => 'exterior/casa-sebe-nuvens.jpg', 'alt' => 'A casa por trás da sebe, sob um céu de nuvens', 'pos' => '50% 80%'],
            ['src' => 'exterior/tanque-pergula.jpg', 'alt' => 'O tanque antigo e a pérgula, com a casa ao fundo', 'pos' => '50% 86%'],
            ['src' => 'exterior/arvore-casa-nuvens.jpg', 'alt' => 'A árvore grande em frente à casa, com o sol entre as nuvens', 'pos' => '50% 23%'],
            ['src' => 'quinta/cao-erva-alta.jpg', 'alt' => 'Um cão a correr na erva alta, entre as oliveiras', 'pos' => '50% 32%'],
            ['src' => 'interior/relogio-parede.jpg', 'alt' => 'O relógio de estação e os quadros numa parede da casa', 'pos' => '50% 12%'],
            // das que cá estavam («completa com as que já tens previstas»)
            ['src' => 'interior/lareira-acesa.jpg', 'alt' => 'A lareira acesa, no inverno', 'pos' => '50% 56%'],
            ['src' => 'quartos/quarto-casal-comoda.jpg', 'alt' => 'Quarto de casal, com cómoda e cadeira de baloiço'],
            ['src' => 'quinta/olival.jpg', 'alt' => 'O olival'],
            // (a mesa de refeições na sala, que aqui estava, abre desde a versão 11 a faixa de «Por dentro»: Diogo, 6/12/2026)
            ['src' => 'quinta/cao-campo.jpg', 'alt' => 'Um cão à solta no campo'],
            ['src' => 'exterior/casa-lua.jpg', 'alt' => 'A casa sob a lua'],
        ],
    ],

    // ---- 5. Montemor-o-Novo (capítulo com abertura própria) ------------------------------------
    // As ligações ('visit_montemor', 'ecopista', 'rota_n2', 'maps') estão em inc/factos.php → 'ligacoes'.
    'montemor' => [
        'eyebrow' => 'A 1 h de Lisboa',
        'titulo' => 'Montemor-o-Novo também é a estadia',
        'texto' => 'Subir ao castelo, descobrir as ruas e escolher onde parar à mesa. A casa fica a 3 km do centro e Évora a 25 minutos',
        'ligacao' => ['Visitar Montemor-o-Novo', 'visit_montemor'],   // não «Passear por…»: «Passear pelo Monte» é a galeria
        // A fotografia grande que abre o capítulo, com o título escrito por cima (versão 6, como as da versão 1).
        'banda' => ['src' => 'montemor/igreja-rua.jpg', 'alt' => 'Uma igreja branca e azul numa rua de calçada de Montemor-o-Novo', 'pos' => '60% 40%', 'pos_m' => '58% 50%'],
        // A ecopista com a sua régua pequena (versão 6; Diogo, 19/11/2026: «precisa de brilho e fotos … uma régua de fotos não tão
        // grande»). Versão 9 (1/12/2026), separador 11: as catorze que o Diogo pôs na pasta (três dos anúncios e onze do telemóvel),
        // a começar pela da bicicleta no túnel de árvores; cada uma aparece uma vez («apaga as repetidas»: com três, a faixa
        // repetia-as para encher o ecrã). A árvore vista de baixo veio deitada do telemóvel e foi endireitada.
        // Versão 10 (Diogo, 3/12/2026: «Há repetição de foto. Não é a mesma foto mas é a mesma perspectiva. Usar a que tem mais dia
        // e sombras e apagar a outra»): das duas da trincheira ficou a do céu azul; a do dia cinzento saiu (ficam treze).
        'ecopista' => [
            'titulo' => 'Ecopista do Montado',
            'texto' => 'A Ecopista do Montado passa à nossa porta: a antiga linha de comboio, hoje caminho entre sobreiros, para fazer a pé ou de bicicleta',
            'ligacao' => ['Conhecer a ecopista', 'ecopista'],
            'fotos' => [
                ['src' => 'montemor/caminho-arvores-bicicleta.jpg', 'alt' => 'Uma bicicleta num caminho de terra, sob um túnel de árvores', 'legenda' => 'De bicicleta, à sombra'],
                ['src' => 'montemor/ecopista-trincheira-sol.jpg', 'alt' => 'A ecopista entre duas paredes de rocha, ao sol'],
                ['src' => 'montemor/ecopista-ponte.jpg', 'alt' => 'A ponte da ecopista, de frente'],
                ['src' => 'montemor/ecopista-ponte-vila.jpg', 'alt' => 'Montemor-o-Novo e o castelo vistos da ponte da ecopista'],
                ['src' => 'montemor/montado-bicicleta.jpg', 'alt' => 'Uma bicicleta parada junto ao montado', 'legenda' => 'O montado, logo ali'],
                ['src' => 'montemor/estacao-paiao-plataforma.jpg', 'alt' => 'A antiga estação do Paião e a sua plataforma, na ecopista', 'pos' => '50% 32%'],
                ['src' => 'montemor/banco-vermelho.jpg', 'alt' => 'Um banco vermelho à sombra, junto a uma casa de barra azul'],
                ['src' => 'montemor/ecopista-arvores.jpg', 'alt' => 'A ecopista à sombra das árvores, com a vila ao fundo', 'pos' => '50% 57%'],
                ['src' => 'montemor/castelo-torre-encosta.jpg', 'alt' => 'A torre e as ruínas do castelo de Montemor-o-Novo, no alto da encosta'],
                ['src' => 'montemor/ecopista-arvore-ceu.jpg', 'alt' => 'Uma árvore grande contra o céu azul, à beira da ecopista'],
                ['src' => 'montemor/castelo-encosta-casas.jpg', 'alt' => 'O castelo no alto, com as casas brancas da vila em baixo'],
                ['src' => 'montemor/ecopista-ponte-fim-tarde.jpg', 'alt' => 'A ponte da ecopista ao fim da tarde', 'pos' => '50% 45%'],
                ['src' => 'montemor/castelo-vila-caminho.jpg', 'alt' => 'O castelo no cimo do monte, visto de um caminho de terra', 'pos' => '50% 27%'],
            ],
        ],
        // As fotografias da vila passam aqui mesmo, numa faixa mais pequena do que as da casa (versão 6; Diogo, 19/11/2026: «nestes
        // separadores de suporte, as fotos deveriam ser mais pequenas»). Versão 9 (1/12/2026), separador 10: as cinco que o Diogo pôs
        // na pasta e três das que cá estavam («copiei umas tantas mas completa com as que tens»). O baloiço do castelo está aqui e
        // também na Nacional 2, logo abaixo (Diogo, 2/12/2026: «Deixa ficar nas 2»); por isso não é a primeira desta faixa.
        'fotos' => [
            ['src' => 'montemor/vila-muralha.jpg', 'alt' => 'Os telhados de Montemor-o-Novo vistos da muralha', 'legenda' => 'A vila, vista da muralha'],
            ['src' => 'montemor/rua-branca-azul.jpg', 'alt' => 'Uma rua de casas caiadas, com barras azuis', 'legenda' => 'Ruas de cal e barras azuis'],
            ['src' => 'montemor/igreja-fachada.jpg', 'alt' => 'A fachada de uma igreja branca e azul, com o painel de azulejos', 'legenda' => 'Branco, azul e azulejo'],
            ['src' => 'montemor/castelo-baloico.jpg', 'alt' => 'O baloiço junto às ruínas do castelo de Montemor-o-Novo', 'pos' => '96% 50%'],
            ['src' => 'montemor/castelo-porta-vista.jpg', 'alt' => 'A vila vista por uma porta da muralha', 'legenda' => 'Uma porta para a planície'],
            ['src' => 'montemor/janela-flores.jpg', 'alt' => 'Uma janela com grade de ferro e vasos de flores', 'legenda' => 'Janelas com flores'],
            ['src' => 'montemor/castelo-ruinas.jpg', 'alt' => 'As ruínas no alto do castelo de Montemor-o-Novo', 'legenda' => 'O castelo, lá no alto', 'pos' => '50% 100%'],
            ['src' => 'montemor/miradouro-candeeiros.jpg', 'alt' => 'A vila vista de um miradouro, entre dois candeeiros', 'legenda' => 'Parar no miradouro'],
        ],
    ],

    // ---- 5b. Nacional 2: um só bloco, como na versão 2 (versão 6; Diogo, 19/11/2026: «Tem mais lógica assim, mas enquadra e
    // dimensiona como achares melhor») ----
    // O traço fino à esquerda, o título, a mensagem e as fotografias em destaque; o programa pequeno, como acessório.
    // Versão 9, separador 12: o Diogo pôs duas na pasta, o baloiço do castelo de Montemor (que também está na faixa da vila) e o
    // templo romano de Évora (do telemóvel). Primeiro ficou só o templo; a 2/12/2026 ele esclareceu: «o baloiço tinha escolhido
    // para ficar também no passeio de 2 dias a Évora e Montemor. Deixa ficar nas 2». Ficam as duas, pela ordem do texto e do
    // programa: a vila (sábado) e Évora (domingo). Até à versão 8 era uma só, a casa ao entardecer.
    'n2' => [
        'eyebrow' => 'Nacional 2 · No caminho, uma casa',
        'titulo' => 'Dois dias no coração do Alentejo',
        'texto' => 'Na viagem pela Nacional 2, façam de Montemor uma pausa de duas noites. Um dia para a vila, outro para Évora, e a mesma casa à vossa espera ao fim do dia',
        'fotos' => [
            ['src' => 'montemor/castelo-baloico.jpg', 'alt' => 'O baloiço junto às ruínas do castelo de Montemor-o-Novo', 'legenda' => 'Montemor-o-Novo, a subida ao castelo', 'pos' => '96% 50%'],
            ['src' => 'evora/templo-romano.jpg', 'alt' => 'O templo romano de Évora', 'legenda' => 'Évora, a 25 minutos', 'pos' => '42% 38%'],
        ],
        // O programa é nosso (Diogo, 15/11/2026): castelo e mercado de sábado de manhã.
        'programa' => [
            ['Sexta', 'Chegar, abrir as portas e deixar a estrada lá fora'],
            ['Sábado', 'O mercado de manhã, a subida ao castelo e o fim da tarde entre a piscina e o alpendre'],
            ['Domingo', 'Évora a 25 minutos e, se ninguém entrar a seguir, a casa é vossa até ao fim da tarde'],
        ],
        'nota' => 'Estadia mínima de duas noites. No verão, de sábado a sábado',
        'ligacao' => ['Montemor-o-Novo na Rota da N2', 'rota_n2'],
    ],

    // ---- 5c. Onde estamos (as distâncias vêm de inc/factos.php → 'distancias') -------------------------
    'onde' => ['titulo' => 'Onde estamos', 'botao_mapa' => 'Abrir no Google Maps'],

    // ---- 6. Galeria, com o nome «Passear pelo Monte» (os álbuns do Zenfolio, pela mesma ordem) ----------
    // Para juntar fotografias novas: copiar o ficheiro para fotos/<álbum>/ e acrescentar a linha aqui.
    // Álbuns sem fotografias não aparecem.
    'galeria' => [
        // Sem sobretítulo: a secção chama-se só «Passear pelo Monte» (Diogo, 15/11/2026; a palavra «Fotografias» saiu com a nota 3).
        'titulo' => 'Passear pelo Monte',
        // Versão 6: na página, só as primeiras de cada álbum; «Ver todas» abre o álbum inteiro por cima e, ao fechar, a página está
        // onde estava (Diogo, 19/11/2026, nota 3: no telemóvel, uma secção grande no meio afastava as pessoas das seguintes).
        'curta' => 6,
        'ver_todas' => 'Ver todas as fotografias',
        'albuns' => [
            [
                // Álbum «O Monte» do Zenfolio (design/fotos/galeria/01-o-monte/). Completo desde 16/11/2026: as duas fachadas do
                // fim (a 51 e a 52 da pasta do verão) entraram por decisão do Diogo («sim entram»).
                'nome' => 'O Monte',
                'fotos' => [
                    ['src' => 'exterior/casa-campo-entardecer.jpg', 'alt' => 'A casa e a piscina vistas do campo, ao fim da tarde'],
                    ['src' => 'exterior/piscina-pinheiro-manha.jpg', 'alt' => 'A piscina e o pinheiro, com o sol baixo'],
                    ['src' => 'exterior/alpendre-por-do-sol.jpg', 'alt' => 'Mesa posta no alpendre, com o sol a pôr-se atrás do pinheiro'],
                    ['src' => 'exterior/alpendre-piscina-manha.jpg', 'alt' => 'O alpendre e a piscina pela manhã'],
                    ['src' => 'exterior/piscina-chapeu-sol.jpg', 'alt' => 'Espreguiçadeiras e chapéu-de-sol junto à piscina'],
                    ['src' => 'exterior/piscina-dia.jpg', 'alt' => 'A piscina sob o céu azul, com a casa branca ao fundo'],
                    ['src' => 'exterior/casa-alpendre-lateral.jpg', 'alt' => 'A fachada da casa com o alpendre e a barra azul'],
                    ['src' => 'exterior/piscina-agua.jpg', 'alt' => 'A água da piscina com a casa ao fundo'],
                    ['src' => 'exterior/alpendre.jpg', 'alt' => 'Alpendre com duas cadeiras brancas e copos de vinho'],
                    ['src' => 'exterior/piscina-sobreiro.jpg', 'alt' => 'A piscina e o pinheiro grande'],
                    ['src' => 'exterior/alpendre-dia.jpg', 'alt' => 'Almoço no alpendre, com o campo em frente'],
                    ['src' => 'exterior/sombra-arvore-parede.jpg', 'alt' => 'A sombra da árvore na parede branca e azul'],
                    ['src' => 'exterior/alpendre-mesa-jantar.jpg', 'alt' => 'A mesa de jantar no alpendre'],
                    ['src' => 'exterior/pateo-portas-vidro.jpg', 'alt' => 'O pátio visto do interior, pelas portas de vidro'],
                    ['src' => 'interior/sala-portas.jpg', 'alt' => 'O salão visto pelas portas abertas'],
                    ['src' => 'interior/sala-sofa-tv.jpg', 'alt' => 'A zona de estar com a televisão'],
                    ['src' => 'interior/poltrona-janela.jpg', 'alt' => 'A poltrona à janela'],
                    ['src' => 'interior/estantes-cozinha.jpg', 'alt' => 'As estantes da cozinha e o teto de madeira'],
                    ['src' => 'interior/salao-tecto-madeira.jpg', 'alt' => 'O salão com o teto de madeira à vista'],
                    ['src' => 'interior/cozinha.jpg', 'alt' => 'A cozinha com ilha e balcão de madeira'],
                    ['src' => 'interior/cozinha-ilha.jpg', 'alt' => 'A ilha da cozinha e a porta para o pátio'],
                    ['src' => 'interior/sala-mesa-sofa.jpg', 'alt' => 'Mesa de refeições e sofá, com a porta aberta para o alpendre'],
                    ['src' => 'interior/mesa-refeicoes.jpg', 'alt' => 'A mesa de refeições para oito'],
                    ['src' => 'interior/cozinha-sala.jpg', 'alt' => 'Da cozinha para a sala'],
                    ['src' => 'interior/sala-poltronas.jpg', 'alt' => 'As poltronas da sala'],
                    ['src' => 'interior/lareira-cadeira.jpg', 'alt' => 'A lareira e a cadeira dourada'],
                    ['src' => 'interior/biblioteca-tapete-azul.jpg', 'alt' => 'A biblioteca, com o tapete azul e o sofá'],
                    ['src' => 'interior/biblioteca-sofa.jpg', 'alt' => 'O sofá da biblioteca, junto à lareira'],
                    ['src' => 'interior/lareira-acesa.jpg', 'alt' => 'A lareira acesa, no inverno'],
                    ['src' => 'interior/biblioteca-poltrona-estante.jpg', 'alt' => 'A poltrona da biblioteca e a estante'],
                    ['src' => 'interior/corredor-quartos.jpg', 'alt' => 'O corredor para os quartos'],
                    ['src' => 'interior/corredor-luz.jpg', 'alt' => 'O corredor com a luz do fim do dia'],
                    ['src' => 'interior/corredor-noite.jpg', 'alt' => 'O corredor à noite'],
                    ['src' => 'exterior/casa-oliveira.jpg', 'alt' => 'A casa, a piscina e a oliveira'],
                    ['src' => 'exterior/alpendre-vista-pinheiros.jpg', 'alt' => 'Do alpendre para a piscina e os pinheiros'],
                    ['src' => 'exterior/casa-sobreiros.jpg', 'alt' => 'A casa vista de cima, entre as árvores'],
                    ['src' => 'exterior/casa-tronco-oliveira.jpg', 'alt' => 'A casa e a piscina por entre a oliveira'],
                    ['src' => 'exterior/casa-ceu-rosa.jpg', 'alt' => 'A casa ao entardecer, com o céu cor-de-rosa'],
                    ['src' => 'exterior/por-do-sol.jpg', 'alt' => 'O pôr do sol refletido na piscina'],
                    ['src' => 'exterior/piscina-noite.jpg', 'alt' => 'A piscina iluminada, à noite'],
                    ['src' => 'exterior/pateo-noite.jpg', 'alt' => 'O pátio à noite'],
                    ['src' => 'exterior/alpendre-noite.jpg', 'alt' => 'O alpendre à noite'],
                    ['src' => 'exterior/casa-lua.jpg', 'alt' => 'A casa sob a lua'],
                    ['src' => 'exterior/alpendre-pinheiro.jpg', 'alt' => 'O alpendre e o pinheiro grande'],
                    ['src' => 'exterior/chamine-alentejana.jpg', 'alt' => 'A chaminé alentejana contra o céu azul'],
                    ['src' => 'exterior/casao-pergola.jpg', 'alt' => 'O casão e a pérgula'],
                    ['src' => 'exterior/fachada-lateral-chamine.jpg', 'alt' => 'O branco e o azul da casa, com a chaminé ao fundo'],
                    ['src' => 'exterior/fachada-folhas-entardecer.jpg', 'alt' => 'A casa ao fim da tarde, vista por entre as folhas'],
                    ['src' => 'exterior/chamine-arvore.jpg', 'alt' => 'A chaminé entre as árvores'],
                    // Versão 9 (1/12/2026; Diogo: «todas as fotos que estavam na pasta anúncios deverão estar no limite na secção
                    // passear pelo monte»). As duas da pasta do verão que faltavam (a 4 e a 40.0; ele pô-las em «Por fora»):
                    ['src' => 'exterior/casa-piscina-relvado-tarde.jpg', 'alt' => 'A casa e a piscina vistas do relvado, ao fim da tarde'],
                    ['src' => 'exterior/por-do-sol-piscina-cao.jpg', 'alt' => 'O pôr do sol e um cão refletidos na piscina'],
                    // … e as da versão de inverno dos anúncios que nunca tinham vindo (design/fotos/galeria/08-anuncios-inverno/):
                    ['src' => 'exterior/alpendre-cadeiras-canto.jpg', 'alt' => 'Duas cadeiras brancas e um copo de vinho num canto do alpendre'],
                    ['src' => 'exterior/alpendre-mesa-vista-da-porta.jpg', 'alt' => 'A mesa posta no alpendre e a piscina, vistas da porta'],
                    ['src' => 'exterior/fachada-por-do-sol.jpg', 'alt' => 'A fachada branca e azul, com o sol a pôr-se'],
                    ['src' => 'exterior/fachada-folhas-chamine.jpg', 'alt' => 'A casa e a chaminé, com folhas verdes em primeiro plano'],
                    ['src' => 'exterior/fachada-sombra-folhas.jpg', 'alt' => 'A fachada da casa vista da sombra de uma árvore'],
                    ['src' => 'exterior/casa-arvores-chamine.jpg', 'alt' => 'A casa e a chaminé por trás de duas árvores'],
                    ['src' => 'interior/sala-mesa.jpg', 'alt' => 'A mesa de refeições na sala'],
                    ['src' => 'interior/sala-televisao-piscina.jpg', 'alt' => 'A sala com a televisão e a porta aberta para a piscina'],
                    ['src' => 'interior/cozinha-armarios-estante.jpg', 'alt' => 'Os armários e a estante de madeira da cozinha'],
                    ['src' => 'interior/arca-madeira-janela.jpg', 'alt' => 'Uma arca de madeira trabalhada junto à janela para o alpendre'],
                    ['src' => 'interior/janela-arvore.jpg', 'alt' => 'Uma árvore vista por uma janela da casa'],
                ],
            ],
            [
                // Álbum «Os Quartos» do Zenfolio (design/fotos/galeria/02-os-quartos/).
                'nome' => 'Os Quartos',
                'fotos' => [
                    ['src' => 'quartos/quarto-2.jpg', 'alt' => 'Quarto de casal com porta para o alpendre'],
                    ['src' => 'quartos/quarto-casal-comoda.jpg', 'alt' => 'Quarto de casal, com cómoda e cadeira de baloiço'],
                    ['src' => 'quartos/casa-de-banho-marmore.jpg', 'alt' => 'Casa de banho em mármore, com lavatório suspenso'],
                    ['src' => 'quartos/quarto-duas-camas.jpg', 'alt' => 'Quarto com duas camas e porta para o exterior'],
                    ['src' => 'quartos/cama-verde.jpg', 'alt' => 'Cama com roupa verde-água'],
                    ['src' => 'quartos/quarto-manta-vermelha.jpg', 'alt' => 'Quarto com manta vermelha e tapete às riscas'],
                    ['src' => 'quartos/espelho-quarto.jpg', 'alt' => 'O espelho de pé do quarto'],
                    ['src' => 'quartos/quarto-duas-camas-2.jpg', 'alt' => 'Quarto com duas camas, roupa cinzenta'],
                    ['src' => 'quartos/quarto-amarelo.jpg', 'alt' => 'Quarto com duas camas e almofadas amarelas'],
                    ['src' => 'quartos/casa-de-banho.jpg', 'alt' => 'Casa de banho com duche de vidro e lavatório duplo'],
                    ['src' => 'quartos/casa-de-banho-2.jpg', 'alt' => 'Casa de banho com lavatório duplo'],
                    ['src' => 'quartos/casa-de-banho-pequena.jpg', 'alt' => 'A casa de banho social'],
                    // Versão 9: dos anúncios de inverno
                    ['src' => 'quartos/quarto-colcha-azul.jpg', 'alt' => 'Quarto de casal com colcha de padrão azul'],
                    ['src' => 'quartos/quarto-cama-branca.jpg', 'alt' => 'Quarto com cama branca e janela para o campo'],
                ],
            ],
            [
                // Álbum «A Quinta» do Zenfolio, pela mesma ordem (design/fotos/galeria/03-a-quinta/). A 5.ª, a casa ao longe, não está
                // no Zenfolio: é a 34 da pasta do verão, que entrou a 16/11/2026 («sim entram») antes da 35, a que se lhe segue lá.
                'nome' => 'A Quinta',
                'fotos' => [
                    ['src' => 'quinta/casa-pinheiro-terreno.jpg', 'alt' => 'O pinheiro e a casa, vistos do terreno'],
                    ['src' => 'quinta/casa-piscina-campo.jpg', 'alt' => 'A casa e a piscina vistas do campo'],
                    ['src' => 'quinta/piscina-por-do-sol.jpg', 'alt' => 'O céu do pôr do sol refletido na piscina'],
                    ['src' => 'quinta/piscina-alpendre-entardecer.jpg', 'alt' => 'A piscina vista do alpendre, ao entardecer'],
                    ['src' => 'quinta/casa-ao-longe-campo.jpg', 'alt' => 'A casa ao longe, vista do campo, sob o céu azul'],
                    ['src' => 'quinta/casa-ervas-altas.jpg', 'alt' => 'A casa vista do campo, por entre as ervas altas'],
                    ['src' => 'quinta/ovelhas.jpg', 'alt' => 'Ovelhas a pastar no campo'],
                    ['src' => 'exterior/campo-verde.jpg', 'alt' => 'O campo verde à volta da casa'],
                    ['src' => 'quinta/pinheiros-alpendre.jpg', 'alt' => 'Os pinheiros, com um dos alpendres da casa ao fundo'],
                    ['src' => 'quinta/pinheiros-sombra.jpg', 'alt' => 'À sombra dos pinheiros, com o olival ao fundo'],
                    ['src' => 'quinta/olival.jpg', 'alt' => 'O olival'],
                    ['src' => 'quinta/pinheiro-casa.jpg', 'alt' => 'O pinheiro grande ao lado da casa'],
                    ['src' => 'quinta/pinheiro-contraluz.jpg', 'alt' => 'O sol por entre o pinheiro'],
                    ['src' => 'quinta/cao-campo.jpg', 'alt' => 'Um cão à solta no campo'],
                    ['src' => 'quinta/olival-agua.jpg', 'alt' => 'Oliveiras, com a água ao fundo'],
                    ['src' => 'quinta/olival-encosta.jpg', 'alt' => 'O olival na encosta'],
                    ['src' => 'quinta/cao-olival.jpg', 'alt' => 'Um cão a passear no olival'],
                    ['src' => 'quinta/oliveiras-vedacao.jpg', 'alt' => 'Oliveiras antigas junto à vedação'],
                    // Versão 9: dos anúncios de inverno
                    ['src' => 'quinta/casa-pinheiros-campo-dourado.jpg', 'alt' => 'A casa e a piscina ao longe, entre pinheiros, com o campo dourado à frente'],
                    ['src' => 'quinta/casa-ao-longe-pinheiros.jpg', 'alt' => 'A casa ao longe, com os pinheiros e o campo aberto'],
                    ['src' => 'quinta/flor-casa-ao-fundo.jpg', 'alt' => 'Uma flor do campo, com a casa desfocada ao fundo'],
                ],
            ],
            [
                // Álbum «Montemor o Novo» do Zenfolio, pela mesma ordem (design/fotos/galeria/05-montemor-o-novo/).
                'nome' => 'Montemor-o-Novo',
                'sem_schema' => true,
                'fotos' => [
                    ['src' => 'montemor/banco-vermelho.jpg', 'alt' => 'Um banco vermelho à sombra, junto a uma casa de barra azul'],
                    ['src' => 'montemor/estacao-paiao.jpg', 'alt' => 'A antiga estação ferroviária do Paião, com uma bicicleta à porta'],
                    ['src' => 'montemor/caminho-arvores-bicicleta.jpg', 'alt' => 'Uma bicicleta num caminho de terra, sob um túnel de árvores'],
                    ['src' => 'montemor/montado-bicicleta.jpg', 'alt' => 'Uma bicicleta parada junto ao montado'],
                    ['src' => 'montemor/castelo-baloico.jpg', 'alt' => 'O baloiço junto às ruínas do castelo de Montemor-o-Novo'],
                    ['src' => 'montemor/castelo-porta-vista.jpg', 'alt' => 'A vila vista por uma porta da muralha'],
                    ['src' => 'montemor/castelo-ruinas.jpg', 'alt' => 'As ruínas no alto do castelo de Montemor-o-Novo'],
                    ['src' => 'montemor/rua-branca-azul.jpg', 'alt' => 'Uma rua de casas caiadas, com barras azuis'],
                    ['src' => 'montemor/igreja-rua.jpg', 'alt' => 'Uma igreja branca e azul, vista da rua'],
                    ['src' => 'montemor/igreja-fachada.jpg', 'alt' => 'A fachada da igreja, com o painel de azulejos'],
                    ['src' => 'montemor/miradouro-candeeiros.jpg', 'alt' => 'A vila vista de um miradouro, entre dois candeeiros'],
                    ['src' => 'montemor/vila-muralha.jpg', 'alt' => 'Os telhados de Montemor-o-Novo vistos da muralha'],
                    ['src' => 'montemor/janela-flores.jpg', 'alt' => 'Uma janela com grade de ferro e vasos de flores'],
                    ['src' => 'montemor/miradouro-banco-bicicleta.jpg', 'alt' => 'Um miradouro com banco, com o castelo ao longe'],
                    // Versão 9: dos anúncios de inverno (seis das que o álbum do Zenfolio tinha e aqui faltavam)
                    ['src' => 'montemor/castelo-torre-muralha.jpg', 'alt' => 'A torre e a muralha do castelo de Montemor-o-Novo'],
                    ['src' => 'montemor/castelo-torre-planicie.jpg', 'alt' => 'Uma torre do castelo, com a planície ao fundo'],
                    ['src' => 'montemor/ponte-ecopista-castelo.jpg', 'alt' => 'A ponte da ecopista, com o castelo ao fundo'],
                    ['src' => 'montemor/caminho-entre-arvores.jpg', 'alt' => 'Um caminho de terra entre árvores'],
                    ['src' => 'montemor/vacas-montado.jpg', 'alt' => 'Vacas a pastar no montado'],
                    ['src' => 'montemor/arvore-campo-dourado.jpg', 'alt' => 'Uma árvore sozinha num campo dourado'],
                ],
            ],
        ],
    ],

    // ---- 7. Antes de chegar (perguntas) -------------------------------------------------------------
    // {saida_tardia} é trocado pela hora de inc/factos.php → 'saida_tardia'.
    'antes' => [
        'eyebrow' => 'Antes de chegar',
        'titulo' => 'Para se sentirem em casa',
    ],
    'perguntas' => [
        ['A casa é só para nós?', 'Sim. A estadia é sempre de casa inteira: até oito pessoas, quatro quartos e a piscina de 10 × 5 m só para o vosso grupo.'],
        ['Como estão distribuídos os quartos?', 'Dois quartos de casal e dois twin. Se preferirem, um dos twin passa a casal e a casa fica com três quartos de casal e um twin. Há duas casas de banho, uma delas privativa, e ainda um WC social.'],
        ['Podemos ir no inverno?', 'Podem, e vale a pena: há ar condicionado em todas as divisões e lareira na biblioteca.'],
        // Versão 10 (Diogo, 3/12/2026, sobre «quando ninguém entra no mesmo dia, pode ficar para as 18h»: «Texto é coxo. Podem ficar
        // até às 18h»): a frase da saída passou a dizer-se como no painel das datas.
        ['A que horas podemos chegar?', 'A entrada é a partir das 16h, sem receção e sem pressa: o Diogo envia antes as indicações para entrarem sozinhos. A saída é até às 11h. Se ninguém entrar nesse dia, podem ficar até às {saida_tardia} e aproveitar o dia até ao fim.'],
        ['Qual é a estadia mínima?', 'Duas noites, quase todo o ano. De 18 de julho a 31 de agosto, sete noites, de sábado a sábado.'],
        // Diogo, 3/12/2026, depois de ver as versões anteriores desta resposta: «Opção c para os animais» (a de outubro). A 6/12, a
        // pergunta que vinha com essa opção: «A pergunta sobre animais passa para podemos levar os nossos animais?» (versão 11).
        ['Podemos levar os nossos animais?', 'Os animais de companhia são bem-vindos. Falem com o Diogo antes da estadia para combinar os pormenores.'],
        ['Como podemos pedir as nossas datas?', 'Escolham as datas no calendário e falem connosco por WhatsApp ou email. O pedido só fica confirmado depois de falarem com o Diogo.'],
    ],

    // ---- 8. Quem já ficou (frases curtas, uma de cada vez) ----------------------------------------
    // Cada linha: [frase tal como o hóspede a escreveu, plataforma, mês e ano, true se for tradução]. Sem nomes.
    // Escolha (Diogo, 15/11/2026): as que contam pormenores, mais recentes do que antigas, e as de quem veio de fora.
    'avaliacoes' => [
        'eyebrow' => 'Quem já ficou',
        'citacoes' => [
            ['Rodeada por ovelhas, com um pôr do sol magnífico', 'Airbnb', 'julho de 2026', true],
            ['Cozinha ultra moderna muito bem equipada, camas muito confortáveis também', 'Booking', 'setembro de 2026', false],
            ['Uma casa moderna, rodeada por uma quinta. Foi perfeito', 'Airbnb', 'julho de 2024', true],
            ['A casa foi decorada com grande atenção aos detalhes e está muito bem equipada', 'Airbnb', 'abril de 2023', true],
            ['Os bebés também tiveram todo o conforto necessário', 'Booking', 'março de 2024', false],
            ['Excelente design moderno em combinação com a antiga arquitetura alentejana', 'Airbnb', 'maio de 2024', false],
            ['Foi nosso melhor Natal', 'Airbnb', 'dezembro de 2023', false],
            ['O campo aqui é tão bonito. Vamos voltar de certeza', 'Vrbo', 'janeiro de 2024', true],
            ['A casa superou as nossas expectativas e as fotografias', 'Airbnb', 'outubro de 2023', true],
            ['A piscina é maravilhosa e apanha sol até ao final da tarde', 'Vrbo', 'agosto de 2022', false],
        ],
        // As três notas (Booking, Airbnb, Google) vêm de inc/factos.php → 'notas'. A data das notas fica lá, para nós, mas não se
        // escreve na página (versão 5; Diogo, 18/11/2026: «nas avaliações retira que são de 2026»).
        'notas_titulo' => 'As notas de quem já ficou',          // só para quem usa leitor de ecrã
        // Setas e traços por baixo da frase: há mais e podem ver-se (versão 6; Diogo, 18/11/2026: «temos de arranjar uma forma dos
        // clientes saberem que há mais avaliações … e que quem visita pode ver mais»; desenhou uma seta para cada lado).
        'anterior' => 'Frase anterior',
        'seguinte' => 'Frase seguinte',
        'nota_escala' => 'em {escala}',
        'rodape' => 'Recebemos hóspedes desde 2022',
    ],

    // ---- 9. Contactos (rodapé) ------------------------------------------------------------
    'contactos' => [
        'eyebrow' => 'Falamos?',
        'titulo' => 'Contem-nos os vossos planos',
        'texto' => 'Falem com o Diogo sobre as vossas datas, por WhatsApp ou email',
        // O registo vai numa linha só dele, por baixo (versão 10; Diogo, 3/12/2026: «Primeira linha não deve ser tudo de seguida.
        // Registo vem para linha à parte. O resto mantém»). O número vem de inc/factos.php → 'registo_al'.
        'rodape' => 'Monte Casa Branca · Montemor-o-Novo · Alentejo',
        'rodape_registo' => 'Registo {registo}',
        // A letra pequena (versão 12; Diogo, 6/12/2026: «NIF sim»). {nif} vem de inc/factos.php → 'nif'.
        'nif' => 'NIF {nif}',
        // Só aparece quando inc/factos.php → 'livro_reclamacoes' → 'mostrar' for true (está preparado e desligado).
        'livro_reclamacoes' => 'Livro de Reclamações',
        // (A linha «Este site não usa cookies. As visitas contam-se sem identificar ninguém.» esteve aqui na versão 12 e saiu na 13:
        // o contador é uma peça técnica escondida, não se anuncia na página; Diogo, 7/12/2026.)
    ],

    // ---- 10. Painel «Verificar disponibilidade» --------------------------------------------
    // {hora} é trocado pela hora de inc/factos.php → 'saida_tardia'.
    'disponibilidade' => [
        'eyebrow' => 'Os vossos dias',
        'titulo' => 'Quando vos apetece vir?',
        'texto' => 'Juntem as pessoas de quem gostam e escolham os dias. Das contas tratamos nós',
        'legenda_livre' => 'Livre',
        'legenda_ocupado' => 'Ocupado',
        'legenda_escolhido' => 'Os vossos dias',
        'nota_calendario' => 'O calendário mostra o que está livre hoje · o Diogo confirma no pedido',
        'nota_exemplo' => 'Calendário de exemplo · a disponibilidade real é confirmada no pedido',
        'nota_sem_calendario' => 'Calendário indisponível de momento · confirmamos as datas no pedido',
        'simular' => 'As contas, sem surpresas',
        'chegada' => 'Chegada',
        'partida' => 'Partida',
        'pessoas' => 'Quantas pessoas vêm?',
        // A primeira opção, escolhida por omissão, fica sem palavra (versão 7; Diogo, 19/11/2026, sobre «Escolham»: «esta palavra não
        // fica bem aqui. deixa em branco»). Começa vazio desde a versão 6 («o número 4 … está a aparecer por defeito?»).
        'pessoas_escolher' => '',
        'falta_pessoas' => 'Digam-nos quantas pessoas vêm.',
        'nota_casa' => 'A casa é só vossa, venham dois ou oito',
        'conta_vazia' => 'Escolham a chegada e a partida para ver quanto fica a estadia',
        'conta_calcular' => 'A fazer as contas…',
        'conta_falha' => 'Não conseguimos fazer as contas agora. Falem connosco por WhatsApp ou email',
        'conta_ocupado' => 'Estes dias já têm dono. Experimentem outros ou falem connosco',
        'linha_estadia' => 'Estadia',
        'linha_limpeza' => 'Limpeza final',
        'linha_limpeza_nota' => 'uma vez por estadia',
        'linha_total' => 'Total da casa',
        'depois_conta' => 'Quatro quartos, piscina e a casa inteira só para o vosso grupo',
        'saida_tardia' => 'No dia da saída, se ninguém entrar a seguir, podem ficar até às {hora} e aproveitar o dia até ao fim',
        'estimativa' => 'Valor calculado pelo site. O Diogo confirma no pedido',
        'pedir_titulo' => 'Gostam destas datas? Falem com o Diogo',
        'pedir' => 'Pedir estas datas',
        'mais_campos' => 'Juntar telefone ou mensagem',   // no telemóvel, o que é opcional abre com um toque
        'nota_preco' => 'Sem reserva automática e sem pagamentos aqui: o Diogo confirma as datas e o valor',
        // A linha da privacidade, por baixo dos botões do pedido (versão 12; Diogo, 6/12/2026: «Linha da privacidade sim»).
        'nota_privacidade' => 'Os vossos contactos servem só para vos respondermos. Não os passamos a ninguém e apagamo-los quando pedirem.',
        'tempo' => 'O tempo no Monte',
        'tempo_proximos' => 'Os próximos dias',
        'tempo_estadia' => 'Previsão para os vossos dias',
        'tempo_medias' => 'Ainda é cedo para previsões. Nos últimos anos, estes dias foram assim',
        'tempo_misto' => 'Previsão para os primeiros dias. Para os outros ainda é cedo: mostramos como costumam ser',
        'fonte_tempo' => 'Dados: Open-Meteo',
    ],

    // ---- Barra fixa em baixo ----------------------------------------------------------------
    'dock' => [
        'menu' => 'Menu',
        'contacto' => 'Contacto',
        'disponibilidade' => 'Verificar disponibilidade',
    ],

    // ---- Línguas (versão 10, 3/12/2026) ----------------------------------------------------
    // O site existe em português (a raiz) e em inglês (/en/). Os textos em inglês estão em conteudo.en.php, com as mesmas chaves
    // deste ficheiro; as fotografias são as mesmas nas duas línguas. 'outra' é a ligação para a outra língua: o que se lê, o nome
    // por extenso (para leitores de ecrã) e a pasta.
    'lingua' => ['codigo' => 'pt-PT', 'og' => 'pt_PT', 'outra' => ['EN', 'English', 'en/', 'en']],

    // ---- Textos pequenos da página (rótulos de botões e nomes para os leitores de ecrã) ---------
    'ui' => [
        'saltar' => 'Saltar para o conteúdo',
        'seccoes' => 'Secções',
        'pilula_descer' => 'Descer para a secção seguinte',
        'pilula_topo' => 'Voltar ao topo',
        'rolo' => '{nome}: fotografias',
        'abrir_foto' => ' · abrir a fotografia',
        'albuns' => 'Álbuns',
        'traducao' => 'tradução',
        'abrir_menu' => 'Abrir menu',
        'fechar_menu' => 'Fechar menu',
        'menu' => 'Menu',
        'falar_whatsapp' => 'Falar no WhatsApp',
        'fechar' => 'Fechar',
        'meses_antes' => 'Meses anteriores',
        'meses_depois' => 'Meses seguintes',
        'nome' => 'Nome',
        'email' => 'Email',
        'telefone' => 'Telefone',
        'mensagem' => 'Mensagem',
        'opcional' => '(opcional)',
        'fotografia' => 'Fotografia',
        'foto_anterior' => 'Fotografia anterior',
        'foto_seguinte' => 'Próxima fotografia',
    ],

    // ---- Dados estruturados (o que os motores de busca e os assistentes leem da casa) ------------
    // NADA DISTO SE VÊ NA PÁGINA: vai na cabeça do HTML, em dados que só as máquinas leem (index.php, JSON-LD).
    // {piscina}, {quartos} e {capacidade} são trocados pelos valores de inc/factos.php.
    //
    // Versão 14 (7/12/2026). Diogo, depois do teste de captação pelos assistentes: «Deixa em off ou escondido os termos que precisam
    // ser inseridos para serem encontrados pelo llm. Inclui casa para 8-10 pessoas. […] Preciso que a casa entre em pesquisas ou por
    // localização, ou seja quando alguém está a passar na zona ou quando procura para ir a Évora.» E a página que se vê não muda
    // («Queres alterar o site? Depois de meses atrás da versão final? Não vai acontecer.»).
    // Regras deste bloco:
    // · só factos verdadeiros (FACTOS.md com ✓ e geografia pública): os assistentes repetem o que aqui estiver;
    // · a lotação é a de inc/factos.php (camas para 8). «8 a 10 pessoas» entra como termo de pesquisa, sempre ao lado de «camas para 8»,
    //   para ninguém chegar a contar com dez camas;
    // · nada de texto escondido dentro da página (letras invisíveis, blocos fora do ecrã): os motores de busca castigam-no;
    // · um texto que mude aqui muda também em conteudo.en.php → 'schema', e no llms.txt («Para quem procura»).
    'schema' => [
        'comodidades' => ['Piscina exterior {piscina}', 'Ar condicionado em todas as divisões', 'Lareira na biblioteca', 'Cozinha equipada', 'Estacionamento', 'Animais de companhia bem-vindos', 'Entrada autónoma, sem receção'],
        'registo' => 'Registo de alojamento local',
        // A descrição comprida da casa, só para as máquinas (a curta, 'descricao', lá em cima, é a que aparece nos resultados do Google).
        'descricao' => 'O Monte Casa Branca é uma casa de férias inteira, só para um grupo de cada vez, em Montemor-o-Novo, no distrito de Évora, Alentejo. '
            . 'Tem {quartos} quartos e camas para {capacidade} pessoas, piscina exterior de {piscina}, ar condicionado em todas as divisões e lareira na biblioteca; os animais de companhia são bem-vindos. '
            . 'Fica a 3 km do centro de Montemor-o-Novo, a 25 minutos de Évora e a 1 hora de Lisboa; a Ecopista do Montado passa junto à casa, e Montemor-o-Novo fica na Estrada Nacional 2 e na A6, a autoestrada entre Lisboa e Évora. '
            . 'É uma base para visitar Évora e o Alentejo, para um fim de semana a partir de Lisboa ou para uma paragem de duas noites na N2. '
            . 'Para famílias e grupos de amigos: quem procura casa para 8 a 10 pessoas encontra aqui camas para {capacidade}, e berço a pedido.',
        // As pesquisas a que a casa responde (palavras-chave da página, nos dados estruturados).
        'palavras' => [
            'casa de férias em Montemor-o-Novo',
            'alojamento local em Montemor-o-Novo com piscina',
            'casa com piscina perto de Évora',
            'onde ficar perto de Évora em grupo',
            'casa inteira no Alentejo com piscina',
            'casa para {capacidade} pessoas no Alentejo',
            'casa para grupos de 8 a 10 pessoas (camas para {capacidade})',
            'casa para famílias e grupos de amigos',
            'casa de férias que aceita animais',
            'fim de semana a 1 hora de Lisboa',
            'onde ficar entre Lisboa e Évora',
            'onde ficar na Estrada Nacional 2',
            'alojamento junto à Ecopista do Montado',
        ],
        // As distâncias de inc/factos.php ('distancias'), uma a uma: {lugar} é o nome do lugar.
        'distancia' => 'Distância de carro: {lugar}',
        // Mais duas coisas da localização, em pares «nome → valor».
        'localizacao' => [
            ['Acessos', 'Montemor-o-Novo fica na A6, a autoestrada entre Lisboa e Évora, e na Estrada Nacional 2 (N2)'],
            ['A pé e de bicicleta', 'A Ecopista do Montado passa junto à casa'],
        ],
        // Os lugares de que a página fala, para as máquinas ligarem a casa a cada um. 'ref' são páginas de referência do lugar
        // (Wikipédia), conferidas uma a uma a 7/12/2026; um lugar sem página conferida fica só com o nome. Os nomes em inglês estão em
        // conteudo.en.php (pelas mesmas chaves); as referências são as mesmas nas duas línguas.
        'lugares' => [
            'evora' => ['tipo' => 'City', 'nome' => 'Évora', 'ref' => ['https://pt.wikipedia.org/wiki/%C3%89vora_(Portugal)', 'https://en.wikipedia.org/wiki/%C3%89vora']],
            'montemor' => ['tipo' => 'City', 'nome' => 'Montemor-o-Novo', 'ref' => ['https://en.wikipedia.org/wiki/Montemor-o-Novo']],
            'distrito' => ['tipo' => 'AdministrativeArea', 'nome' => 'Distrito de Évora', 'ref' => ['https://pt.wikipedia.org/wiki/Distrito_de_%C3%89vora', 'https://en.wikipedia.org/wiki/%C3%89vora_District']],
            'alentejo' => ['tipo' => 'AdministrativeArea', 'nome' => 'Alentejo', 'ref' => []],
            'lisboa' => ['tipo' => 'City', 'nome' => 'Lisboa', 'ref' => []],
            'n2' => ['tipo' => 'Place', 'nome' => 'Estrada Nacional 2 (N2)', 'ref' => ['https://pt.wikipedia.org/wiki/EN2']],
            'a6' => ['tipo' => 'Place', 'nome' => 'A6, a autoestrada entre Lisboa e Évora', 'ref' => ['https://pt.wikipedia.org/wiki/A6_(autoestrada)', 'https://en.wikipedia.org/wiki/A6_motorway_(Portugal)']],
            'ecopista' => ['tipo' => 'Place', 'nome' => 'Ecopista do Montado', 'ref' => []],
            'castelo' => ['tipo' => 'LandmarksOrHistoricalBuildings', 'nome' => 'Castelo de Montemor-o-Novo', 'ref' => ['https://pt.wikipedia.org/wiki/Castelo_de_Montemor-o-Novo']],
            'templo' => ['tipo' => 'LandmarksOrHistoricalBuildings', 'nome' => 'Templo romano de Évora', 'ref' => ['https://pt.wikipedia.org/wiki/Templo_romano_de_%C3%89vora']],
            'alqueva' => ['tipo' => 'Place', 'nome' => 'Alqueva', 'ref' => []],
            'comporta' => ['tipo' => 'Place', 'nome' => 'Comporta', 'ref' => []],
        ],
        // Onde a casa está, do mais pequeno para o maior (chaves de 'lugares').
        'dentro_de' => ['montemor', 'distrito', 'alentejo'],
    ],

    // ---- O que o site.js escreve: datas, valores, a conta, o pedido e o tempo ------------------------
    // {de}, {ate}, {valor}… são trocados pelo site.js. As mensagens da conta que vêm do servidor estão em inc/tarifas.php.
    'js' => [
        'meses' => ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
        'dias_curtos' => ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb', 'Dom'],
        'dias_letras' => ['S', 'T', 'Q', 'Q', 'S', 'S', 'D'],
        'formato_data' => '{dia} de {mes} de {ano}',          // 18 de junho de 2027 (o mês em minúsculas)
        'formato_mes' => '{mes} de {ano}',
        'mes_minusculas' => true,
        'euros' => ['antes' => '', 'depois' => ' €', 'milhar' => ' ', 'decimal' => ','],
        'dia_ocupado' => '{dia}, ocupado',
        'dia_livre' => '{dia}, livre',
        'dia_por_confirmar' => '{dia}, por confirmar',
        'noite' => 'noite',
        'noites' => 'noites',
        'pessoa' => 'pessoa',
        'pessoas' => 'pessoas',
        'por_noite' => '{valor} por noite',
        'preco_mensal' => 'preço mensal',
        'duas_epocas' => 'duas épocas',
        'datas_impossiveis' => 'Estas datas não são possíveis.',
        'pedido_texto' => 'Olá Diogo, gostávamos de ficar no Monte Casa Branca de {de} a {ate} ({noites}{pessoas}).',
        'pedido_valor' => ' Vi no site o valor de {valor}.',
        'pedido_nome' => ' Sou {nome}.',
        'pedido_assunto' => 'Pedido de datas · {de} a {ate}',
        'falta_nome_email' => 'Digam-nos o vosso nome e um email válido.',
        'a_enviar' => 'A enviar…',
        'pedido_recebido' => 'Pedido recebido{codigo}. O Diogo responde em breve, por email ou WhatsApp.',
        'valor_atualizado' => 'O valor atualizado é {valor}. Confirmam?',
        'confirmar' => 'Confirmar {valor}',
        'pedido_falhou' => 'Não foi possível registar o pedido.',
        'pedido_falhou_mais' => ' Podem enviar-nos as datas por WhatsApp ou email.',
        'envio_falhou' => 'Não foi possível enviar agora. Usem o WhatsApp ou o email, por favor.',
        'quem_ficou' => 'Quem ficou',
        'tempo_nomes' => ['sol' => 'sol', 'pouco-nublado' => 'sol e algumas nuvens', 'nublado' => 'nublado', 'nevoeiro' => 'nevoeiro', 'chuvisco' => 'chuvisco',
            'chuva' => 'chuva', 'aguaceiros' => 'aguaceiros', 'neve' => 'neve', 'trovoada' => 'trovoada'],
    ],
];
