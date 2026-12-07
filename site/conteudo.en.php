<?php
// ============================================================================
//  Monte Casa Branca · O SITE EM INGLÊS (/en/) · versão 10, 3/12/2026, para análise do Diogo
//  Este ficheiro tem só as palavras. A estrutura da página e as fotografias são as do conteudo.php: uma fotografia que entra
//  ou sai lá, entra ou sai nas duas línguas (aqui falta só dar-lhe a descrição em inglês, em 'fotos').
//  Como foi escrito (Diogo, 3/12/2026: «Atenção a traduções de Monte Casa Branca etc. Manter o espírito próximo e fluido do
//  website na tradução em inglês. Se for necessário, introduzir expressões próprias inglesas para ser capturado em LLM onde a busca
//  é em inglês»):
//  · os nomes não se traduzem: Monte Casa Branca, Montemor-o-Novo, Alentejo, Évora, Ecopista do Montado, Alqueva, Comporta
//    (só Lisboa passa a Lisbon); «o Monte» fica «the Monte»; a Nacional 2 é «the N2», como os viajantes lhe chamam;
//  · não é tradução à letra: frases curtas e calorosas, como as portuguesas, em inglês britânico («veranda», «holiday home»);
//  · as expressões por que se procura em inglês entram onde cabem com naturalidade: «a whole house», «private pool», «sleeps 8»,
//    «holiday home», «pet-friendly», «self check-in», «book direct», «1 hour from Lisbon», «near Évora»;
//  · os factos são os mesmos (inc/factos.php); as horas escrevem-se «4 pm», os valores «€1,170», as datas «18 June 2027».
//  Chaves: 'textos' (as mesmas do conteudo.php; uma lista vem inteira) · 'momentos' (pelo id do capítulo) · 'albuns' (pelo nome em
//  português) · 'fotos' (descrição de cada fotografia pelo nome do ficheiro; 'legenda' só onde o conteudo.php a tem) · 'factos'.
// ============================================================================
declare(strict_types=1);

return [

    'textos' => [
        // ---- Cabeça da página (o que os motores de busca e os assistentes leem primeiro) ----
        'titulo' => 'Monte Casa Branca · Holiday home with private pool in the Alentejo, Portugal',
        'descricao' => 'A whole house with a private pool in the Alentejo, Portugal: 4 bedrooms, sleeps 8, pet-friendly. In Montemor-o-Novo, 1 hour from Lisbon and 25 minutes from Évora.',

        // ---- Menus ----
        'menu_topo' => [
            ['Montemor-o-Novo', '#montemor'],
            ['The N2', '#nacional2'],
            ['Before you arrive', '#antes-de-chegar'],
            ['Reviews', '#avaliacoes'],
            ['Walk around the Monte', '#galeria'],
        ],
        'menu' => [
            ['The house', '#a-casa', 'sub' => [['Outside', '#por-fora'], ['No rush', '#sem-pressa'], ['Inside', '#por-dentro']]],
            ['Montemor-o-Novo', '#montemor'],
            ['The N2', '#nacional2'],
            ['Before you arrive', '#antes-de-chegar'],
            ['From our guests', '#avaliacoes'],
            ['Walk around the Monte', '#galeria'],
            ['Contact', '#contactos'],
        ],
        'menu_rodape' => 'A whole house in the Alentejo',
        'voltar' => 'Back to where you were',

        // ---- 1. Capa ----
        'inicio' => [
            'titulo' => ['A whole house', 'The Alentejo on your doorstep'],
            'subtitulo' => 'Monte Casa Branca · Montemor-o-Novo, 1 hour from Lisbon',
            'etiquetas' => [['pessoas', 'Sleeps 8'], ['cama', '4 bedrooms'], ['ondas', '10 × 5 m pool']],
            'botao' => ['Come on in', '#a-casa'],
        ],

        // ---- 2. A casa: o cartaz ----
        'casa' => [
            'eyebrow' => 'The house',
            'titulo' => [['Outside', '#por-fora'], ['No rush', '#sem-pressa'], ['Inside', '#por-dentro']],
            'texto' => 'A whole house, all yours: open the doors and let the day unfold',
        ],

        'fecho' => 'Some days, you need nothing more',
        'regua' => [
            'titulo' => 'There is more of the house to discover',
            'ligacao' => ['Walk around the Monte', '#galeria'],
        ],

        // ---- 5. Montemor-o-Novo e a ecopista ----
        'montemor' => [
            'eyebrow' => '1 hour from Lisbon',
            'titulo' => 'Montemor-o-Novo is part of the stay',
            'texto' => 'Climb up to the castle, wander the streets and choose where to stop for lunch. The house is 3 km from the town centre, and Évora is 25 minutes away',
            'ligacao' => ['Visit Montemor-o-Novo', 'visit_montemor'],
            'ecopista' => [
                'titulo' => 'Ecopista do Montado',
                'texto' => 'The Ecopista do Montado runs right past our gate: an old railway line, now a trail through the cork oaks, to walk or cycle',
                'ligacao' => ['Discover the trail', 'ecopista'],
            ],
        ],

        // ---- 5b. Nacional 2 ----
        'n2' => [
            'eyebrow' => 'On the N2 · A house along the way',
            'titulo' => 'Two days in the heart of the Alentejo',
            'texto' => 'Driving the N2, the road that runs the length of Portugal? Make Montemor your two-night stop. One day for the town, another for Évora, and the same house waiting for you at the end of the day',
            'programa' => [
                ['Friday', 'Arrive, open the doors and leave the road outside'],
                ['Saturday', 'The morning market, the walk up to the castle and a late afternoon between the pool and the veranda'],
                ['Sunday', 'Évora is 25 minutes away and, if no one is arriving after you, the house is yours until the end of the afternoon'],
            ],
            'nota' => 'Two-night minimum stay. In summer, Saturday to Saturday',
            'ligacao' => ['Montemor-o-Novo on the N2 route', 'rota_n2'],
        ],

        'onde' => ['titulo' => 'Where we are', 'botao_mapa' => 'Open in Google Maps'],

        // ---- 6. A galeria ----
        'galeria' => [
            'titulo' => 'Walk around the Monte',
            'ver_todas' => 'See all the photos',
        ],

        // ---- 7. Antes de chegar ----
        'antes' => [
            'eyebrow' => 'Before you arrive',
            'titulo' => 'So you feel at home',
        ],
        'perguntas' => [
            ['Is the house just for us?', 'Yes. You always book the whole house: up to eight guests, four bedrooms and a private pool (10 × 5 m), all for your group alone.'],
            ['How are the bedrooms set up?', 'Two double bedrooms and two twins. If you prefer, one of the twins can be made up as a double, giving three doubles and one twin. There are two bathrooms, one of them en suite, and a separate guest WC.'],
            ['Can we come in winter?', 'You can, and it is well worth it: there is air conditioning in every room and a fireplace in the library.'],
            ['What time can we arrive?', 'It is self check-in from 4 pm, with no reception and no rush: Diogo sends the instructions ahead so you can let yourselves in. Check-out is by 11 am. If no one is arriving that day, you can stay until {saida_tardia} and enjoy the day to the end.'],
            ['What is the minimum stay?', 'Two nights for most of the year. From 18 July to 31 August, seven nights, Saturday to Saturday.'],
            ['Can we bring our pets?', 'Pets are welcome: the house is pet-friendly. Talk to Diogo before your stay to sort out the details.'],
            ['How do we book our dates?', 'Pick your dates on the calendar and get in touch by WhatsApp or email. You book direct with Diogo, your host, and a request is only confirmed once you have spoken to him.'],
        ],

        // ---- 8. Quem já ficou ----
        // Cada linha: [frase, plataforma, mês e ano, true se a frase em inglês é tradução]. As que os hóspedes escreveram noutra língua
        // (ou que só temos na tradução do Airbnb para português) vão marcadas «translated». A do Vrbo de janeiro de 2024 foi escrita
        // em inglês e vai com as palavras do hóspede (estava na captura que o Diogo enviou a 15/11/2026). Quando ele tiver os outros
        // originais em inglês (Airbnb, «Exibir original»), trocam-se aqui e a marca sai.
        'avaliacoes' => [
            'eyebrow' => 'From our guests',
            'citacoes' => [
                ['Surrounded by sheep, with a magnificent sunset', 'Airbnb', 'July 2026', true],
                ['An ultra-modern, very well equipped kitchen, and very comfortable beds too', 'Booking', 'September 2026', true],
                ['A modern house, surrounded by a farm. It was perfect', 'Airbnb', 'July 2024', true],
                ['The house is decorated with great attention to detail and is very well equipped', 'Airbnb', 'April 2023', true],
                ['The babies had every comfort they needed, too', 'Booking', 'March 2024', true],
                ['Excellent modern design, combined with the old Alentejo architecture', 'Airbnb', 'May 2024', true],
                ['It was our best Christmas', 'Airbnb', 'December 2023', true],
                ['The countryside is so beautiful here. We will definitely book here again', 'Vrbo', 'January 2024', false],   // as palavras do hóspede (escreveu em inglês)
                ['The house exceeded our expectations, and the photos', 'Airbnb', 'October 2023', true],
                ['The pool is wonderful and gets the sun until late afternoon', 'Vrbo', 'August 2022', true],
            ],
            'notas_titulo' => 'Guest ratings',
            'anterior' => 'Previous review',
            'seguinte' => 'Next review',
            'nota_escala' => 'out of {escala}',
            'rodape' => 'Welcoming guests since 2022',
        ],

        // ---- 9. Contactos ----
        'contactos' => [
            'eyebrow' => 'Shall we talk?',
            'titulo' => 'Tell us your plans',
            'texto' => 'Talk to Diogo about your dates, by WhatsApp or email',
            'rodape' => 'Monte Casa Branca · Montemor-o-Novo · Alentejo',
            'rodape_registo' => 'Registration no. {registo}',
            'nif' => 'Tax no. (NIF) {nif}',
            'livro_reclamacoes' => 'Complaints book (Livro de Reclamações)',
        ],

        // ---- 10. Painel «Check availability» ----
        'disponibilidade' => [
            'eyebrow' => 'Your days',
            'titulo' => 'When would you like to come?',
            'texto' => 'Gather the people you love and pick your days. We will do the sums',
            'legenda_livre' => 'Free',
            'legenda_ocupado' => 'Booked',
            'legenda_escolhido' => 'Your days',
            'nota_calendario' => 'The calendar shows what is free today · Diogo confirms when you ask',
            'nota_exemplo' => 'Sample calendar · real availability is confirmed when you ask',
            'nota_sem_calendario' => 'Calendar unavailable right now · we will confirm the dates when you ask',
            'simular' => 'The price, with no surprises',
            'chegada' => 'Arrival',
            'partida' => 'Departure',
            'pessoas' => 'How many of you are coming?',
            'pessoas_escolher' => '',
            'falta_pessoas' => 'Tell us how many of you are coming.',
            'nota_casa' => 'The house is all yours, whether you are two or eight',
            'conta_vazia' => 'Choose your arrival and departure to see the price of your stay',
            'conta_calcular' => 'Doing the sums…',
            'conta_falha' => 'We cannot work out the price right now. Talk to us by WhatsApp or email',
            'conta_ocupado' => 'These days are already taken. Try others or get in touch',
            'linha_estadia' => 'Stay',
            'linha_limpeza' => 'Final cleaning',
            'linha_limpeza_nota' => 'once per stay',
            'linha_total' => 'Total for the house',
            'depois_conta' => 'Four bedrooms, a private pool and the whole house, just for your group',
            'saida_tardia' => 'On your last day, if no one is arriving after you, you can stay until {hora} and enjoy the day to the end',
            'estimativa' => 'Price calculated by the site. Diogo confirms it when you ask',
            'pedir_titulo' => 'Like these dates? Talk to Diogo',
            'pedir' => 'Request these dates',
            'mais_campos' => 'Add a phone number or a message',
            'nota_preco' => 'No instant booking and no payments here: Diogo confirms the dates and the price',
            'nota_privacidade' => 'We only use your contact details to reply to you. We never pass them on, and we delete them whenever you ask.',
            'tempo' => 'The weather at the Monte',
            'tempo_proximos' => 'The next few days',
            'tempo_estadia' => 'Forecast for your days',
            'tempo_medias' => 'It is too early for a forecast. In recent years, these days looked like this',
            'tempo_misto' => 'Forecast for the first days. For the others it is too early: this is how they usually are',
            'fonte_tempo' => 'Data: Open-Meteo',
        ],

        'dock' => [
            'menu' => 'Menu',
            'contacto' => 'Contact',
            'disponibilidade' => 'Check availability',
        ],

        'lingua' => ['codigo' => 'en', 'og' => 'en_GB', 'outra' => ['PT', 'Português', '../', 'pt-PT']],

        'ui' => [
            'saltar' => 'Skip to content',
            'seccoes' => 'Sections',
            'pilula_descer' => 'Go down to the next section',
            'pilula_topo' => 'Back to the top',
            'rolo' => '{nome}: photos',
            'abrir_foto' => ' · open the photo',
            'albuns' => 'Albums',
            'traducao' => 'translated',
            'abrir_menu' => 'Open menu',
            'fechar_menu' => 'Close menu',
            'menu' => 'Menu',
            'falar_whatsapp' => 'Talk on WhatsApp',
            'fechar' => 'Close',
            'meses_antes' => 'Earlier months',
            'meses_depois' => 'Later months',
            'nome' => 'Name',
            'email' => 'Email',
            'telefone' => 'Phone',
            'mensagem' => 'Message',
            'opcional' => '(optional)',
            'fotografia' => 'Photo',
            'foto_anterior' => 'Previous photo',
            'foto_seguinte' => 'Next photo',
        ],

        // What only machines read (search engines and AI assistants): none of this is shown on the page. Version 14 (7 Dec 2026);
        // the rules are in conteudo.php → 'schema'. Capacity stays "beds for 8": "8 to 10 people" is a search phrase, never a promise.
        'schema' => [
            'comodidades' => ['Private outdoor swimming pool, {piscina}', 'Air conditioning in every room', 'Fireplace in the library', 'Fully equipped kitchen', 'Parking', 'Pets allowed', 'Self check-in'],
            'registo' => 'Portuguese local accommodation registration (Alojamento Local)',
            'descricao' => 'Monte Casa Branca is a whole holiday home (a vacation rental villa), let to one group at a time, in Montemor-o-Novo, in the Évora district of the Alentejo, Portugal. '
                . 'It has {quartos} bedrooms and sleeps {capacidade}, with a private outdoor pool ({piscina}), air conditioning in every room and a fireplace in the library; pets are welcome. '
                . 'It is 3 km from the centre of Montemor-o-Novo, 25 minutes from Évora and 1 hour from Lisbon; the Ecopista do Montado walking and cycling trail passes the house, and Montemor-o-Novo is on the N2 road and on the A6, the motorway between Lisbon and Évora. '
                . 'A base for visiting Évora and the Alentejo, for a weekend away from Lisbon, or for a two-night stop on an N2 road trip. '
                . 'For families and groups of friends: if you are looking for a house for 8 to 10 people, it has beds for {capacidade}, plus a cot on request.',
            'palavras' => [
                'holiday home in Montemor-o-Novo',
                'villa with private pool near Évora',
                'where to stay near Évora with a group',
                'whole house with a pool in the Alentejo',
                'holiday home in Portugal that sleeps {capacidade}',
                'house for a group of 8 to 10 people (beds for {capacidade})',
                'family and friends holiday home in Portugal',
                'pet-friendly holiday home in the Alentejo',
                'weekend break 1 hour from Lisbon',
                'where to stay between Lisbon and Évora',
                'N2 road trip stay in Montemor-o-Novo',
                'self check-in vacation rental in Portugal',
            ],
            'distancia' => 'Driving distance: {lugar}',
            'localizacao' => [
                ['Getting here', 'Montemor-o-Novo is on the A6, the motorway between Lisbon and Évora, and on the N2 road (Estrada Nacional 2)'],
                ['Walking and cycling', 'The Ecopista do Montado trail passes the house'],
            ],
            // Only the names that change in English; the reference pages come from conteudo.php.
            'lugares' => [
                'distrito' => ['nome' => 'Évora district'],
                'lisboa' => ['nome' => 'Lisbon'],
                'n2' => ['nome' => 'N2 road (Estrada Nacional 2)'],
                'a6' => ['nome' => 'A6, the motorway between Lisbon and Évora'],
                'castelo' => ['nome' => 'Montemor-o-Novo Castle'],
                'templo' => ['nome' => 'Roman Temple of Évora'],
            ],
        ],

        'js' => [
            'meses' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
            'dias_curtos' => ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
            'dias_letras' => ['M', 'T', 'W', 'T', 'F', 'S', 'S'],
            'formato_data' => '{dia} {mes} {ano}',                  // 18 June 2027
            'formato_mes' => '{mes} {ano}',
            'mes_minusculas' => false,
            'euros' => ['antes' => '€', 'depois' => '', 'milhar' => ',', 'decimal' => '.'],
            'dia_ocupado' => '{dia}, booked',
            'dia_livre' => '{dia}, free',
            'dia_por_confirmar' => '{dia}, to be confirmed',
            'noite' => 'night',
            'noites' => 'nights',
            'pessoa' => 'guest',
            'pessoas' => 'guests',
            'por_noite' => '{valor} per night',
            'preco_mensal' => 'monthly price',
            'duas_epocas' => 'two seasons',
            'datas_impossiveis' => 'These dates are not possible.',
            'pedido_texto' => 'Hello Diogo, we would love to stay at Monte Casa Branca from {de} to {ate} ({noites}{pessoas}).',
            'pedido_valor' => ' I saw the price of {valor} on the website.',
            'pedido_nome' => ' My name is {nome}.',
            'pedido_assunto' => 'Dates request · {de} to {ate}',
            'falta_nome_email' => 'Please give us your name and a valid email address.',
            'a_enviar' => 'Sending…',
            'pedido_recebido' => 'Request received{codigo}. Diogo will reply soon, by email or WhatsApp.',
            'valor_atualizado' => 'The updated price is {valor}. Do you confirm?',
            'confirmar' => 'Confirm {valor}',
            'pedido_falhou' => 'We could not register your request.',
            'pedido_falhou_mais' => ' You can send us your dates by WhatsApp or email.',
            'envio_falhou' => 'We could not send it right now. Please use WhatsApp or email.',
            'quem_ficou' => 'A guest',
            'tempo_nomes' => ['sol' => 'sunny', 'pouco-nublado' => 'sunny with some cloud', 'nublado' => 'cloudy', 'nevoeiro' => 'fog', 'chuvisco' => 'drizzle',
                'chuva' => 'rain', 'aguaceiros' => 'showers', 'neve' => 'snow', 'trovoada' => 'thunderstorm'],
        ],
    ],

    // ---- Os três capítulos da casa (pelo id) ----
    'momentos' => [
        'por-fora' => [
            'palavra' => 'Outside',
            'frase' => 'The best place to be is outside',
            'texto' => 'From the water to the shade of the veranda, days here are lived with the doors wide open',
        ],
        'sem-pressa' => [
            'palavra' => 'No rush',
            'frase' => 'The table can wait for everyone',
            'texto' => 'Shade for the hot days, a table for long conversations and the countryside always close by',
        ],
        'por-dentro' => [
            'palavra' => 'Inside',
            'frase' => 'Step inside without leaving the outdoors behind',
            'texto' => 'The living room opens onto the pool. Kitchen, table and sofas make room for cooking, talking and staying a little longer',
            'nota' => 'Four bedrooms, a fireplace in the library and air conditioning in every room',
        ],
    ],

    // ---- Os álbuns da galeria (pelo nome em português) ----
    'albuns' => [
        'O Monte' => 'The Monte',
        'Os Quartos' => 'The bedrooms',
        'A Quinta' => 'The grounds',
        'Montemor-o-Novo' => 'Montemor-o-Novo',
    ],

    // ---- Factos: só mudam as palavras ----
    'factos' => [
        'saida_tardia' => '6 pm',
        'notas' => [
            'lista' => [
                ['plataforma' => 'Booking', 'nota' => '10', 'escala' => '10'],
                ['plataforma' => 'Airbnb', 'nota' => '4.95', 'escala' => '5'],
                ['plataforma' => 'Google', 'nota' => '5.0', 'escala' => '5'],
            ],
        ],
        'distancias' => [
            ['lugar' => 'Montemor-o-Novo town centre', 'valor' => '3 km'],
            ['lugar' => 'Évora', 'valor' => '25 min'],
            ['lugar' => 'Lisbon', 'valor' => '1 h'],
            ['lugar' => 'Comporta', 'valor' => '50 min'],
            ['lugar' => 'Alqueva', 'valor' => '1 h'],
        ],
    ],

    // ---- A descrição de cada fotografia (e a legenda, onde a página a usa) ----
    'fotos' => [
        'evora/templo-romano.jpg' => ['alt' => 'The Roman temple in Évora', 'legenda' => 'Évora, 25 minutes away'],
        'exterior/alpendre-cadeiras-canto.jpg' => 'Two white chairs and a glass of wine in a corner of the veranda',
        'exterior/alpendre-dia.jpg' => ['alt' => 'Lunch on the veranda, looking out over the countryside', 'legenda' => 'Lunch with the countryside in front of you'],
        'exterior/alpendre-mesa-jantar.jpg' => ['alt' => 'The dining table on the veranda', 'legenda' => 'A place at the table for everyone'],
        'exterior/alpendre-mesa-vista-da-porta.jpg' => 'The table laid on the veranda and the pool, seen from the door',
        'exterior/alpendre-noite.jpg' => 'The veranda at night',
        'exterior/alpendre-pinheiro.jpg' => 'The wooden veranda, with the table laid and the big pine behind',
        'exterior/alpendre-piscina-manha.jpg' => 'The veranda and the pool in the morning',
        'exterior/alpendre-por-do-sol.jpg' => ['alt' => 'The table laid on the veranda, with the sun setting behind the pine', 'legenda' => 'The veranda, late in the afternoon'],
        'exterior/alpendre-sofas-anoitecer.jpg' => 'The sofas on the veranda, with the lights on at dusk',
        'exterior/alpendre-vista-pinheiros.jpg' => 'From the veranda to the pool and the pines',
        'exterior/alpendre.jpg' => ['alt' => 'Two white chairs and glasses of wine on the veranda', 'legenda' => 'Two glasses and the whole afternoon'],
        'exterior/alpendres-pinheiro.jpg' => 'The verandas of the house, with the outdoor table and the pine',
        'exterior/arvore-casa-nuvens.jpg' => 'The big tree in front of the house, with the sun between the clouds',
        'exterior/arvore-em-flor-chamine.jpg' => 'A tree in blossom beside the house, with the chimney behind',
        'exterior/campo-verde.jpg' => 'The green fields around the house',
        'exterior/cao-piscina-ceu-rosa.jpg' => 'A dog by the pool, under the pink sky at the end of the day',
        'exterior/cao-puff-pinheiro.jpg' => 'A dog asleep on a beanbag, with the pine behind',
        'exterior/casa-alpendre-lateral.jpg' => 'The front of the house, with the veranda and the blue trim',
        'exterior/casa-arvore-ceu-azul.jpg' => 'The white and blue house under a clear sky, with a bare tree in front',
        'exterior/casa-arvores-chamine.jpg' => 'The house and its chimney behind two trees',
        'exterior/casa-campo-entardecer.jpg' => 'The house and the pool seen from the fields, late in the afternoon',
        'exterior/casa-ceu-rosa.jpg' => 'The house at dusk, under a pink sky',
        'exterior/casa-lua.jpg' => 'The house under the moon',
        'exterior/casa-oliveira.jpg' => 'The house, the pool and the olive tree',
        'exterior/casa-piscina-relvado-tarde.jpg' => 'The house and the pool seen from the lawn, late in the afternoon',
        'exterior/casa-piscina-relvado.jpg' => 'The house, the pool and the lawn on a summer day',
        'exterior/casa-relvado-pinheiros.jpg' => 'The house seen from the lawn, beside the pines',
        'exterior/casa-sebe-nuvens.jpg' => 'The house behind the hedge, under a cloudy sky',
        'exterior/casa-sobreiros.jpg' => 'The house seen from above, among the trees',
        'exterior/casa-tronco-oliveira.jpg' => 'The house and the pool through the branches of the olive tree',
        'exterior/casao-pergola.jpg' => 'The outbuilding and the pergola',
        'exterior/chamine-alentejana.jpg' => 'The Alentejo chimney against the blue sky',
        'exterior/chamine-arvore.jpg' => 'The chimney among the trees',
        'exterior/copos-piscina.jpg' => 'Two glasses on the table by the pool, with the sun low',
        'exterior/espreguicadeiras-pinheiros.jpg' => 'Sun loungers and a white armchair, with the pines behind',
        'exterior/fachada-folhas-chamine.jpg' => 'The house and its chimney, with green leaves in the foreground',
        'exterior/fachada-folhas-entardecer.jpg' => 'The house late in the afternoon, seen through the leaves',
        'exterior/fachada-lateral-chamine.jpg' => 'The white and blue of the house, with the chimney behind',
        'exterior/fachada-por-do-sol.jpg' => 'The white and blue front of the house, with the sun setting',
        'exterior/fachada-sombra-folhas.jpg' => 'The front of the house seen from the shade of a tree',
        'exterior/garrafa-azeite.jpg' => 'A bottle of olive oil engraved with the name Monte Casa Branca',
        'exterior/pateo-espreguicadeiras.jpg' => 'Two sun loungers on the patio, in front of the glass doors',
        'exterior/pateo-noite.jpg' => 'The patio at night',
        'exterior/pateo-portas-vidro.jpg' => 'The patio seen from inside, through the glass doors',
        'exterior/petiscos-alpendre.jpg' => 'Snacks and a glass of wine on the veranda, with the pine behind',
        'exterior/piscina-agua.jpg' => ['alt' => 'The water of the pool in the foreground, with the house and the parasol behind', 'legenda' => 'The pool, the house and the Alentejo light'],
        'exterior/piscina-anoitecer-puff.jpg' => 'The pool at dusk, with a beanbag and a chair at the water\'s edge',
        'exterior/piscina-chapeu-cao.jpg' => 'The pool, the parasol and a dog walking along the edge',
        'exterior/piscina-chapeu-sol.jpg' => 'Sun loungers and a parasol by the pool',
        'exterior/piscina-dia.jpg' => 'The pool under the blue Alentejo sky, with the white, red-roofed house behind',
        'exterior/piscina-noite.jpg' => 'The pool lit up at night',
        'exterior/piscina-pinheiro-manha.jpg' => 'The pool and the big pine in the morning, with the sun rising behind',
        'exterior/piscina-reflexo-entardecer.jpg' => 'The pine reflected in the pool at dusk',
        'exterior/piscina-sobreiro.jpg' => ['alt' => 'The pool and the big pine, with the sun behind', 'legenda' => 'Stay until the light changes'],
        'exterior/piscina-vista-do-alpendre.jpg' => 'The pool seen from the veranda, with the pine behind',
        'exterior/por-do-sol-pinheiro-olival.jpg' => 'The sun setting between the pine and the olive trees',
        'exterior/por-do-sol-piscina-cao.jpg' => 'The sunset and a dog reflected in the pool',
        'exterior/por-do-sol.jpg' => 'The sunset reflected in the pool',
        'exterior/rede-olival-sol.jpg' => 'The olive grove and the pine seen from the hammock',
        'exterior/relvado-olival-fim-tarde.jpg' => 'The lawn and the olive grove late in the afternoon',
        'exterior/sombra-arvore-parede.jpg' => 'The shadow of the tree on the white and blue wall',
        'exterior/tanque-pergula.jpg' => 'The old water tank and the pergola, with the house behind',
        'interior/arca-madeira-janela.jpg' => 'A carved wooden chest by the window onto the veranda',
        'interior/biblioteca-poltrona-estante.jpg' => 'The armchair in the library and the bookshelves',
        'interior/biblioteca-sofa.jpg' => 'The sofa in the library, by the fireplace',
        'interior/biblioteca-tapete-azul.jpg' => ['alt' => 'The library, with the blue rug and the sofa', 'legenda' => 'Books, a fireplace and the whole afternoon'],
        'interior/corredor-luz.jpg' => 'The corridor in the late-afternoon light',
        'interior/corredor-noite.jpg' => 'The corridor at night',
        'interior/corredor-quartos.jpg' => 'The corridor to the bedrooms',
        'interior/cozinha-armarios-estante.jpg' => 'The kitchen cupboards and wooden shelves',
        'interior/cozinha-ilha.jpg' => 'The kitchen island and the door to the patio',
        'interior/cozinha-sala.jpg' => 'The kitchen with its island and the living room beyond, full of light',
        'interior/cozinha.jpg' => ['alt' => 'The kitchen, with its island and wooden counter', 'legenda' => 'The kitchen, ready for more than eight'],
        'interior/estantes-cozinha.jpg' => 'The kitchen shelves and the wooden ceiling',
        'interior/janela-arvore.jpg' => 'A tree seen through one of the windows of the house',
        'interior/lareira-acesa.jpg' => 'The fireplace lit, in winter',
        'interior/lareira-cadeira.jpg' => 'The fireplace and the golden chair',
        'interior/mesa-refeicoes.jpg' => 'The dining table for eight',
        'interior/poltrona-janela.jpg' => 'The armchair by the window',
        'interior/relogio-parede.jpg' => 'The station clock and the pictures on one of the walls of the house',
        'interior/sala-caes-lareira.jpg' => 'Two dogs lying on the living-room rug, with the fire lit',
        'interior/sala-mesa-sofa.jpg' => 'Dining table and sofa, with the door open onto the veranda',
        'interior/sala-mesa.jpg' => 'The dining table in the living room',
        'interior/sala-poltronas.jpg' => 'The armchairs in the living room',
        'interior/sala-portas.jpg' => 'The living room seen through the open doors: kitchen, dining table and sofas',
        'interior/sala-sofa-tv.jpg' => 'The sitting area with the television',
        'interior/sala-televisao-piscina.jpg' => 'The living room with the television and the door open onto the pool',
        'interior/salao-tecto-madeira.jpg' => 'The living room, with its exposed wooden ceiling',
        'montemor/arvore-campo-dourado.jpg' => 'A lone tree in a golden field',
        'montemor/banco-vermelho.jpg' => 'A red bench in the shade, beside a house with blue trim',
        'montemor/caminho-arvores-bicicleta.jpg' => ['alt' => 'A bicycle on a dirt track, under a tunnel of trees', 'legenda' => 'By bike, in the shade'],
        'montemor/caminho-entre-arvores.jpg' => 'A dirt track between the trees',
        'montemor/castelo-baloico.jpg' => ['alt' => 'The swing beside the castle ruins in Montemor-o-Novo', 'legenda' => 'Montemor-o-Novo, the walk up to the castle'],
        'montemor/castelo-encosta-casas.jpg' => 'The castle up on the hill, with the white houses of the town below',
        'montemor/castelo-porta-vista.jpg' => ['alt' => 'The town seen through a gate in the castle walls', 'legenda' => 'A gateway to the plain'],
        'montemor/castelo-ruinas.jpg' => ['alt' => 'The ruins at the top of Montemor-o-Novo castle', 'legenda' => 'The castle, up on the hill'],
        'montemor/castelo-torre-encosta.jpg' => 'The tower and ruins of Montemor-o-Novo castle, at the top of the hillside',
        'montemor/castelo-torre-muralha.jpg' => 'The tower and walls of Montemor-o-Novo castle',
        'montemor/castelo-torre-planicie.jpg' => 'One of the castle towers, with the plain beyond',
        'montemor/castelo-vila-caminho.jpg' => 'The castle on top of the hill, seen from a dirt track',
        'montemor/ecopista-arvore-ceu.jpg' => 'A big tree against the blue sky, beside the Ecopista',
        'montemor/ecopista-arvores.jpg' => 'The Ecopista in the shade of the trees, with the town beyond',
        'montemor/ecopista-ponte-fim-tarde.jpg' => 'The Ecopista bridge late in the afternoon',
        'montemor/ecopista-ponte-vila.jpg' => 'Montemor-o-Novo and its castle seen from the Ecopista bridge',
        'montemor/ecopista-ponte.jpg' => 'The Ecopista bridge, seen head-on',
        'montemor/ecopista-trincheira-sol.jpg' => 'The Ecopista between two walls of rock, in the sun',
        'montemor/estacao-paiao-plataforma.jpg' => 'The old Paião station and its platform, on the Ecopista',
        'montemor/estacao-paiao.jpg' => 'The old Paião railway station, with a bicycle at the door',
        'montemor/igreja-fachada.jpg' => ['alt' => 'The front of a white and blue church, with its panel of tiles', 'legenda' => 'White, blue and tiles'],
        'montemor/igreja-rua.jpg' => 'A white and blue church on a cobbled street in Montemor-o-Novo',
        'montemor/janela-flores.jpg' => ['alt' => 'A window with an iron grille and pots of flowers', 'legenda' => 'Windows with flowers'],
        'montemor/miradouro-banco-bicicleta.jpg' => 'A viewpoint with a bench, and the castle in the distance',
        'montemor/miradouro-candeeiros.jpg' => ['alt' => 'The town seen from a viewpoint, between two street lamps', 'legenda' => 'A stop at the viewpoint'],
        'montemor/montado-bicicleta.jpg' => ['alt' => 'A bicycle parked beside the cork oaks of the montado', 'legenda' => 'The montado, right there'],
        'montemor/ponte-ecopista-castelo.jpg' => 'The Ecopista bridge, with the castle in the background',
        'montemor/rua-branca-azul.jpg' => ['alt' => 'A street of whitewashed houses with blue trim', 'legenda' => 'Whitewashed streets and blue trim'],
        'montemor/vacas-montado.jpg' => 'Cows grazing among the cork oaks',
        'montemor/vila-muralha.jpg' => ['alt' => 'The rooftops of Montemor-o-Novo seen from the castle walls', 'legenda' => 'The town, seen from the walls'],
        'quartos/cama-verde.jpg' => 'A bed made up in sea-green linen',
        'quartos/casa-de-banho-2.jpg' => 'A bathroom with twin basins',
        'quartos/casa-de-banho-marmore.jpg' => 'A marble bathroom, with a wall-hung basin',
        'quartos/casa-de-banho-pequena.jpg' => 'The guest WC',
        'quartos/casa-de-banho.jpg' => 'A bathroom with a glass shower and twin basins',
        'quartos/espelho-quarto.jpg' => 'The standing mirror in one of the bedrooms',
        'quartos/quarto-2.jpg' => 'A double bedroom with a door onto the veranda',
        'quartos/quarto-amarelo.jpg' => 'A twin bedroom with yellow cushions',
        'quartos/quarto-cama-branca.jpg' => 'A bedroom with a white bed and a window onto the countryside',
        'quartos/quarto-casal-comoda.jpg' => 'A double bedroom, with a chest of drawers and a rocking chair',
        'quartos/quarto-colcha-azul.jpg' => 'A double bedroom with a blue patterned bedspread',
        'quartos/quarto-comoda-porta.jpg' => 'A bedroom with a chest of drawers and a door onto the veranda',
        'quartos/quarto-duas-camas-2.jpg' => 'A twin bedroom, with grey bed linen',
        'quartos/quarto-duas-camas.jpg' => 'A twin bedroom with a door to the outside',
        'quartos/quarto-manta-vermelha.jpg' => 'A bedroom with a red blanket and a striped rug',
        'quinta/cao-campo.jpg' => 'A dog running free in the fields',
        'quinta/cao-erva-alta.jpg' => 'A dog running through the long grass, among the olive trees',
        'quinta/cao-olival.jpg' => 'A dog wandering through the olive grove',
        'quinta/casa-ao-longe-campo.jpg' => 'The house in the distance, seen from the fields, under a blue sky',
        'quinta/casa-ao-longe-pinheiros.jpg' => 'The house in the distance, with the pines and the open fields',
        'quinta/casa-ervas-altas.jpg' => 'The house seen from the fields, through the long grass',
        'quinta/casa-pinheiro-terreno.jpg' => 'The pine and the house, seen from the land',
        'quinta/casa-pinheiros-campo-dourado.jpg' => 'The house and the pool in the distance, among the pines, with a golden field in front',
        'quinta/casa-piscina-campo.jpg' => 'The house and the pool seen from the fields',
        'quinta/flor-casa-ao-fundo.jpg' => 'A wild flower, with the house out of focus behind',
        'quinta/olival-agua.jpg' => 'Olive trees, with water in the distance',
        'quinta/olival-encosta.jpg' => 'The olive grove on the hillside',
        'quinta/olival.jpg' => 'The olive grove',
        'quinta/oliveiras-vedacao.jpg' => 'Old olive trees by the fence',
        'quinta/ovelhas-pinheiros-casa.jpg' => 'Sheep in the shade of the pines, with the house behind',
        'quinta/ovelhas.jpg' => 'Sheep grazing in the fields',
        'quinta/pinheiro-casa.jpg' => 'The big pine beside the house',
        'quinta/pinheiro-contraluz.jpg' => 'The sun through the branches of the pine',
        'quinta/pinheiros-alpendre.jpg' => 'The pines, with one of the verandas of the house behind',
        'quinta/pinheiros-sombra.jpg' => 'In the shade of the pines, with the olive grove beyond',
        'quinta/piscina-alpendre-entardecer.jpg' => 'The pool seen from the veranda, at dusk',
        'quinta/piscina-por-do-sol.jpg' => 'The sunset sky reflected in the pool',
    ],
];
