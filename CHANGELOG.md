## [v0.7.4.0.101] — Seletor flutuante Polylang

- Restringe o botão flutuante de idioma às páginas e posts singulares com tradução correspondente publicada no outro idioma.
- Remove o fallback para a página inicial do outro idioma do botão flutuante e do shortcode `[m360_language_switcher]`.
- Mantém o controle de idioma da navegação do cabeçalho com o comportamento anterior.

## [v0.7.4.0.100] — Correção de Últimas Notícias e equalização

- Consolida como base o pacote v0.7.4.0.99 fornecido para alinhar os ambientes, preservando as evoluções posteriores à v0.7.4.0.96.
- Isola cada item do componente `[m360_latest_news]` no objeto `WP_Post` retornado pela consulta. Título, permalink, imagem, categoria e data passam a ser resolvidos explicitamente por post, evitando reutilizar o contexto global da página hospedeira.
- Incrementa `M360_CORE_VERSION` para renovar a chave do cache do componente após a atualização.
- O usuário confirmou a resolução da anomalia em produção no PEL em 11/12/2026. A captura enviada mostra notícias distintas com imagens, categorias, títulos e datas corretos; a versão instalada não aparece na evidência.

## [v0.7.4.0.96] — Informações de leitura

- Adiciona contagem de palavras e tempo estimado ao shortcode `[m360_post_info]`, com rótulos em português e inglês.
- Permite controlar a exibição, a velocidade de leitura e o formato de data por shortcode.
- Registra a homologação informada pelo usuário no PEL e no Mengão 360.

## [v0.7.4.0.94] — Navegação sticky opaca no Elementor

- aplica fundo opaco à seção Elementor fixada que reúne os widgets de menu, idioma e busca;
- aplica o mesmo fundo às colunas dos widgets durante a rolagem, corrigindo translucidez no desktop e transparência no mobile;
- preserva a navegação móvel e a disposição de submenus já homologadas;
- registra como baseline a versão 0.7.4.0.91 homologada pelo usuário no PEL e a aceitação visual da 0.94 no Mengão 360.

# Changelog — M360 Core

## [v0.7.4.0.89] — Breadcrumb e Yoast

- Prioriza o BreadcrumbList do Yoast quando o plugin é detectado, mantendo o breadcrumb visual do Core e os controles `schema` e `m360_breadcrumb_schema_enabled`.
- Incorpora à base consolidada a correção aplicada no PEL sobre a baseline 0.7.4.0.87. A candidata consolidada ainda exige homologação dos demais componentes nos portais.

## [v0.7.4.0.88] — Consolidação Core e PEL

- restaura o comportamento aprovado de notícias secundárias no layout #3 e o mantém também no #4;
- incorpora o histórico dos branches Core e PEL à mesma base;
- preserva o Core da v0.7.4.0.87 como base funcional na resolução dos conflitos;
- candidata para homologação: a validação visual e de integração da v0.7.4.0.88 ainda está pendente.

## [v0.7.4.0.87] — Correção de aplicação do layout #4

- restaura o mini layout lateral já homologado no bloco #3;
- aplica `mini-below` exclusivamente ao bloco #4 `3 destaques + 6 notícias`;
- remove a borda residual do último item empilhado.

## [v0.7.4.0.86] — Notícias secundárias empilhadas

- muda as seis notícias secundárias do layout #4 para imagem no topo;
- posiciona data e autor logo abaixo da imagem;
- mantém o título abaixo dos metadados e limita o ajuste ao layout #4.

## [v0.7.4.0.85] — Ajuste do layout editorial #4

- mantém três colunas de destaque com imagem retrato;
- posiciona categoria, data e autor imediatamente abaixo da imagem principal;
- preserva duas notícias secundárias por coluna com miniatura, título e meta compactos.

## [v0.7.4.0.84] — Baseline transversal Site Profile e Módulos

- absorve a nomenclatura administrativa comum aos portais: `M360 - Site Profile e Módulos`;
- mantém a configuração por Site Profile, módulos, idioma, paleta e capacidades de cada ambiente;
- prepara a mesma release para Mengão 360, Portal Energia Limpa e futuros portais.

## [v0.7.4.0.83] — Widgets laterais configuráveis

- permite selecionar categorias por nome ou slug com `include`;
- permite definir meses do bloco de arquivos com `months`;
- mantém `show_counts` para controlar a exibição das quantidades nos dois blocos.

## [v0.7.4.0.81] — Archive Elementor multilíngue

- aplica o shell Elementor às rotas de categoria, tag, data e autor;
- usa Header, Archive e Footer traduzidos conforme o idioma ativo;
- mantém os renderizadores do Core como fallback quando não houver Archive publicado.
- disponibiliza `[m360_archive_results]` para renderizar o conteúdo da rota atual dentro do template Archive.

## [v0.7.4.0.80] — Shell Elementor automático

- usa automaticamente Header, Search Results e Footer do Elementor quando Theme Builder está disponível;
- remove a chamada prematura ao Header legado antes da seleção do shell;
- mantém o fallback do Core para instalações sem Elementor.

## [v0.7.4.0.79] — Shell Elementor sem duplicação

- renderiza Header, Search Results e Footer do Elementor em um único shell no PEL;
- evita misturar `get_header()`/`get_footer()` do tema legado com as locations do Elementor;
- preserva o fallback do renderer do Core quando o template Search Results não estiver disponível.
- disponibiliza `[m360_search_results]` para inserir o corpo da busca em templates Elementor;
- mantém `[m360_search_form]` como formulário reutilizável e `[m360_search_toggle]` como controle de abertura.

## [v0.7.4.0.78] — Search Results do Elementor no roteamento do Core

- permite que o template Search Results/Archive ativo no Elementor forneça o corpo da busca pública;
- preserva o renderer de busca do Core como fallback quando não houver template dinâmico do Elementor;
- mantém o ownership da rota e a filtragem de idioma sob o M360 Core.

## [v0.7.4.0.77] — Rotas dinâmicas do Core no PEL

- incorpora a base de produção `v0.7.4.0.76`, incluindo a correção do Discovery Cron;
- permite que o perfil controlado do Portal Energia Limpa assuma busca, autor, categoria, tag e data pelos controladores do Core;
- mantém anúncios, newsletter e consentimento desligados no perfil portable-safe;
- usa o formulário de busca do Core quando ele está disponível, preservando o formulário PEL como fallback de compatibilidade.

## [v0.7.4.0.73] — Remoção dos pseudo-separadores do Newsroom

- neutraliza pseudo-elementos de colunas e cards do Newsroom que desenhavam linhas duplicadas;
- preserva o gradiente do artigo principal em destaque.

## [v0.7.4.0.72] — Tablet sem overflow e fallback de bandeira

- limita a barra unificada a 100% da viewport entre 768px e 1024px;
- impede overflow das três colunas no tablet;
- mantém o botão mobile na primeira coluna nessa faixa;
- adiciona fallback textual de bandeira ao botão flutuante e ao seletor da barra.

## [v0.7.4.0.71] — Contêiner interno de 1140px

- centraliza a barra unificada no mesmo limite de 1140px do Theme Builder;
- mantém a barra centralizada quando fixa durante a rolagem;
- garante o botão mobile dentro da primeira coluna no carregamento;
- preserva 100% de largura somente abaixo do breakpoint mobile.

## [v0.7.4.0.70] — Correção de breakpoint e largura do sticky

- esconde o botão mobile no desktop e mantém o menu completo em tablet/desktop;
- exibe o botão mobile apenas abaixo de 768px;
- força a barra unificada a ocupar a largura da viewport durante a rolagem;
- mantém busca e idioma dentro do mesmo wrapper fixo.

## [v0.7.4.0.69] — Barra de navegação unificada

- adiciona `[m360_header_navigation]`, reunindo menu, idioma e busca em uma única estrutura;
- usa colunas `80% | 10% | 10%` em desktop/tablet e `33% | 33% | 33%` no mobile;
- aplica sticky ao conjunto completo, evitando perda de alinhamento durante a rolagem;
- mantém `[m360_main_navigation]`, `[m360_language_navigation]` e `[m360_search_toggle]` disponíveis.

## [v0.7.4.0.68] — Sticky da barra completa

- escolhe a seção Elementor que contém navegação, idioma e busca como alvo do sticky;
- mantém os três componentes juntos durante a rolagem;
- reforça o desenho do ícone mobile com três barras independentes;
- zera espaçamento também na seção Elementor que hospeda o conjunto da barra.

## [v0.7.4.0.67] — Sticky no shell do Theme Builder

- aplica sticky diretamente no `m360-navigation-shell` quando o Theme Builder não emite `m360-header-topbar`;
- neutraliza margem, padding e altura mínima do widget Elementor que contém a navegação;
- remove bordas inferiores residuais de artigos/listas do Newsroom;
- reforça a visibilidade do SVG do seletor flutuante de idioma.

## [v0.7.4.0.66] — Sticky navigation e limpeza visual do newsroom

- fixa o shell de navegação no topo durante a rolagem, incluindo compensação do admin bar;
- normaliza o ícone de menu mobile com dimensões fixas;
- remove todos os separadores inferiores dos mini-itens que criavam linhas duplas no newsroom;
- mantém a bandeira SVG inline para o seletor flutuante e da barra.

## [v0.7.4.0.65] — Correção de alinhamento e renderização visual PEL

- substitui a bandeira baseada em emoji por SVG inline estável para PT/EN;
- fixa a altura do seletor de idioma em 54px e remove margens verticais do shell de navegação;
- usa tokens do Site Profile diretamente no CSS do botão de âncora;
- reforça a remoção da linha inferior redundante do último item mini.

## [v0.7.4.0.64] — Ajustes finais de integração PEL en-US

- permite que `menu_en` seja resolvido também no preview do Theme Builder quando o contexto do editor ainda não informa o idioma;
- mantém o seletor flutuante de idioma visível com fallback para a Home quando a página não possui tradução singular;
- corrige altura, margem e proporção da bandeira no seletor da barra de navegação;
- remove a linha inferior redundante do último item mini dos widgets editoriais;
- aplica a cor secundária do Site Profile aos controles do ticker.

## [v0.7.4.0.63] — Contraste e preview do Theme Builder

- corrige o contraste das etiquetas de categoria, mantendo texto branco sobre a cor primária;
- ajusta âncora de topo, seletor de idioma e seletor de navegação para utilizar a cor secundária com estados legíveis;
- mantém texto branco nos submenus em foco/hover;
- adiciona fallback visual de bandeiras por CSS quando emojis não são renderizados;
- enfileira estilos de navegação e paleta no preview/editor do Elementor para permitir ajuste de margens no Theme Builder.

## [v0.7.4.0.62] — Acoplagem progressiva do PEL

- adiciona ponte de paleta do Site Profile para os componentes, blocos e shortcodes M360, usando primária e secundária do portal sem depender das cores fixas do tema;
- permite que `[m360_main_navigation menu_pt="..."]` resolva o menu configurado também no en-US, com fallback explícito para `EL360 Menu Principal en-US`;
- prepara o cutover da Home do Portal Energia Limpa por perfil controlado, mantendo a assunção pública opt-in e reversível;
- preserva a convivência com Cream Magazine e Elementor até a ativação autorizada do takeover.

## [v0.7.4.0.61] — Próxima leva disponível na abertura inicial

- corrige a consulta da primeira leva da página dedicada para buscar `limit + 1` sempre que a navegação por cursor estiver ativa, mesmo antes de existir um cursor na URL;
- usa o único registro adicional apenas para determinar se o botão “CARREGAR MAIS” deve ser exibido e o remove do HTML da leva atual;
- mantém blocos-resumo buscando exatamente o limite configurado, sem item adicional, contagem total, offset crescente ou polling.

## [v0.7.4.0.60] — Detecção da página dedicada de Últimas Notícias

- reconhece automaticamente a página dedicada configurada ou localizada por idioma, mesmo quando o shortcode ainda mantém `pagination="false"` por causa da contenção temporária de produção;
- substitui nessa página o link circular “Ver todas as notícias” por “CARREGAR MAIS”, com cursor assinado no endereço da próxima leva;
- mantém posts e barra lateral como blocos-resumo apontando para a página dedicada, sem cursor, polling ou recarga automática;
- preserva a consulta limitada a `limit + 1`, a ordenação estável por data e ID e `no_found_rows=true`, sem contagem total ou deslocamento crescente.

## [v0.7.4.0.59] — Últimas Notícias por cursor

- substitui a paginação numérica do `[m360_latest_news]` por navegação sequencial com cursor assinado quando `pagination="true"` ou `navigation="cursor"` é usado;
- consulta uma leva mais um item, ordenada de forma estável por data e ID, sem total de páginas, `FOUND_ROWS()` ou deslocamento crescente por `paged`;
- mantém posts e sidebar sem paginação e adiciona link acessível para a página dedicada, resolvido por URL explícita, configuração por idioma, filtro ou páginas conhecidas;
- redireciona URLs legadas com `m360_news_page` e cursores inválidos ao URL limpo antes da renderização; páginas por cursor recebem `noindex,follow`;
- separa a chave de cache por idioma, contexto, cursor e opções de apresentação, preservando o cache de dez minutos e sem criar endpoint ou polling público.
## [v0.7.4.0.58] — Contenção de recursos para ambientes sob pressão

- reaplica o circuito de proteção do Content Discovery na atualização: writer assíncrono e backfill ficam em modo manual e os eventos pendentes são removidos;
- preserva o renderer público no modo já configurado: páginas continuam lendo snapshots promovidos, sem gerar, reparar ou agendar trabalho em visitas;
- adiciona cache somente em memória por requisição para slots, campanhas, criativos, mapas de anúncios e contextos, reduzindo leituras SQL repetidas sem criar transientes ou novas escritas;
- indicado para instalar durante incidentes de CPU/RAM. A retomada do writer exige liberação explícita do modo seguro e acompanhamento posterior da hospedagem.
## [v0.7.4.0.57] — Hotfix da busca e paleta

- corrige o destino do formulário: em Polylang com página inicial estática traduzida, a busca usa a raiz do idioma (`/en/` no PEL) em vez do permalink da página de capa;
- mantém `lang` explícito no formulário e aplica a mesma resolução de URL ao redirecionamento da busca legada; inclui filtro `m360_search_form_action_url` para instalações com outra estrutura de URLs;
- adiciona cores primária e secundária ao Site Profile (schema 4, importação dos schemas 1 a 3 preservada) e aplica a paleta ao botão, à lupa e aos estados do formulário de busca;
- não altera automaticamente a paleta salva, conteúdo, menus ou configurações de widgets; cada portal deve definir suas cores no Site Profile.

## [v0.7.4.0.56] — Home por idioma, busca e edição de widgets

- reutiliza `[m360_search_toggle]` e `[m360_search_form]` na navegação da Home do Core, com destino e parâmetro de idioma do Polylang; restringe a consulta principal de busca ao idioma ativo;
- permite ativar a Home do Core por locale no Site Profile, escolhendo menu e ordem dos widgets editoriais existentes; a capa pt-BR do PEL permanece no tema até ativação explícita;
- preserva automaticamente a Home legada somente em upgrades da linha 0.7.4.0.54/55; instalações PEL 0.7.4.0.23 não recebem takeover automático;
- recupera capacidades independentes de busca, autor, categoria, tag e data da linha PEL, com templates sem IDs fixos de Elementor;
- corrige o seletor de editorias de widgets en-US no painel pt-BR: carrega categorias de todos os idiomas antes de filtrar pelo idioma do widget e preserva as seleções caso a consulta falhe;
- não altera páginas, menus, widgets salvos nem o HTML/JavaScript manual do cabeçalho. A substituição deste último requer homologação no WordPress.

## [v0.7.4.0.55] — Core compartilhado PEL e Mengão 360

- consolida o pacote homologado `v0.7.4.0.54` do Mengão 360 como base funcional compartilhada;
- incorpora o controlador de Home, componentes de navegação, rodapé, utilidades de cabeçalho, preloader, sidebar, links sociais e assets correspondentes;
- preserva a extensão opcional do Portal Energia Limpa para dicionário externo de links internos e seu runner manual, sem credenciais ou dados de portal;
- aplica a resolução segura de categoria principal em Últimas Notícias: marcador M360, Yoast, Rank Math, filtro de integração e fallback WordPress;
- uniformiza os contadores e rótulos de arquivos editoriais como “notícias”/“news”, sem alterar menus configurados pelo tema ou WordPress;
- não altera automaticamente Site Profile, conteúdo, menus, cookies, preferências de visitantes, tabelas ou credenciais;
- requer homologação independente por portal antes de qualquer atualização de produção.

## [v0.7.4.0.42] — Alinhamento da nuvem de Tags no Footer

- remove margem e preenchimento internos da variante escura do `[m360_tag_cloud]`;
- torna o fundo transparente para acompanhar a superfície `#191919` do Footer sem formar um painel interno;
- alinha título, sublinhado e largura da nuvem com os blocos `[m360_footer_menu]`;
- mantém intactos a quantidade, o tamanho e a distribuição configurados para as tags.
- homologada no Mengão 360 em 15/09/2026, com alinhamento validado no Footer e sem alteração do shortcode existente.

## [v0.7.4.0.41] — Menus padronizados no Footer

- adiciona `[m360_footer_menu]` e o alias `[m360_navigation_menu]` para renderizar menus nativos do WordPress;
- aplica título, sublinhado na cor primária, tipografia e estados de foco/hover consistentes;
- inclui variantes `surface="dark"` e `surface="light"`, sem depender de HTML ou CSS manual no Elementor;
- mantém o nome, a ordem e os links dos menus administrados em Aparência > Menus.

## [v0.7.4.0.40] — Distribuição da nuvem de Tags

- altera a superfície escura do `[m360_tag_cloud]` para `#191919`, acompanhando o Footer do Mengão 360;
- adiciona `order="mixed"` como padrão, alternando tags mais e menos utilizadas para melhorar a distribuição visual;
- mantém ordens opcionais `order="popular"` e `order="name"`;
- preserva quantidade e escala tipográfica configuráveis por `limit`, `min_size` e `max_size`.

## [v0.7.4.0.39] — Tags no Footer escuro

- adiciona `surface="dark"` ao `[m360_tag_cloud]` e ao alias `[m360_tags]`;
- aplica fundo preto, título branco, etiquetas claras e destaque vermelho para foco e hover;
- permite usar a nuvem na quarta coluna do Footer sem inserir CSS ou HTML manual no Elementor.

## [v0.7.4.0.38] — Nuvem de Tags

- adiciona `[m360_tag_cloud]` e o alias `[m360_tags]` como bloco lateral independente;
- ordena as tags por utilização, limita a quantidade exibida e escala o tamanho da fonte entre `min_size` e `max_size`;
- aplica etiquetas com borda, fundo branco, título preto e cores primária/secundária do portal;
- mantém Categorias e Arquivos como blocos independentes e preserva o contrato combinado anterior.

## [v0.7.4.0.37] — Blocos laterais e tipografia editorial

- separa Categorias e Arquivos nos shortcodes independentes `[m360_categories]` e `[m360_archives]`;
- mantém `[m360_categories_archives]` e `[m360_sidebar_categories_archives]` como contratos combinados de compatibilidade;
- aplica fundo branco, título preto e sublinhado com a cor primária configurada em cada bloco lateral;
- adiciona ao painel Editorial a configuração global e portátil da família tipográfica e dos tamanhos de títulos de seção, destaque principal, demais destaques, cards/listas, resumos e metadados;
- eleva os tamanhos padrão dos cards, resumos, datas e autores para preservar legibilidade em temas com tamanho-base reduzido.

## [v0.7.4.0.36] — Navegação lateral e redes sociais

- mantém o ticker `[m360_sports_competitions_ticker]` fora do M360 Core; esse componente pertence ao pacote M360 Plus Editorial e não é registrado, empacotado ou inserido na Home pelo Core;
- adiciona `[m360_categories_archives]` e o alias `[m360_sidebar_categories_archives]` para sidebars com categorias e arquivos mensais;
- traduz automaticamente os títulos para PT-BR/en-US, mostra contagens opcionais e aceita cores primária/secundária por atributos;
- adiciona `[m360_social_links]` e o alias `[m360_social_networks]`, com ícones acessíveis para Facebook, Instagram, YouTube, WhatsApp, X, TikTok e LinkedIn;
- permite configurar URLs por shortcode, pela opção `m360_social_links` ou pelo filtro `m360_social_links`, além de variantes `boxed`, `plain` e `pill`.

## [v0.7.4.0.35] — Menu institucional em coluna única

- remove a grade de duas colunas do menu institucional no desktop;
- mantém os itens em uma única coluna, com largura consistente e texto sem quebra;
- preserva a coluna única e o espaçamento já aprovados no mobile.

## [v0.7.4.0.34] — Breadcrumb institucional e menu vertical

- inclui automaticamente o título da página atual no `[m360_breadcrumb]` para páginas institucionais e páginas fora da Home;
- preserva o comportamento anterior para posts, permitindo evitar duplicidade de título quando `show_current` permanece desativado;
- organiza o menu institucional em grade vertical com alturas e alinhamento consistentes;
- reduz o menu para uma coluna no mobile, mantendo áreas de toque uniformes.

## [v0.7.4.0.33] — Idioma de destino e preloader portátil

- corrige `[m360_language_navigation]` para exibir a bandeira e o código do idioma de destino, em conformidade com o link, o título e o texto acessível;
- adiciona o preloader nativo do M360 Core, independente do tema, com máscara sólida e transições curtas de entrada e saída;
- cobre o carregamento inicial e a navegação por links internos, com restauração segura pelo cache de navegação e limite de quatro segundos;
- adiciona a opção portátil `navigation.preloader_enabled` ao Site Profile para as rotas públicas assumidas pelo Core e mantém o recurso desativado durante upgrades;
- disponibiliza `[m360_preloader]` para páginas e templates M360 montados no Elementor, sem interferir no preloader das páginas do News Portal.

## [v0.7.4.0.32] — Idioma no Elementor Theme Builder

- corrige a ausência de renderização do shortcode `[m360_language_navigation]` na prévia do Elementor Theme Builder;
- preserva o link para a tradução correspondente quando a página ou notícia possui tradução publicada;
- usa a página inicial do outro idioma como destino seguro quando o objeto de prévia do Elementor não possui tradução vinculada;
- mantém a regra restrita do botão flutuante `[m360_language_switcher]` em conteúdos sem tradução.

## [v0.7.4.0.31] — Header fixo e idioma na navegação

- incorpora ao Core a fixação automática do contêiner `.m360-header-topbar`, sem script HTML no Elementor;
- isola os estilos do header fixo e preserva o espaço original da barra durante a rolagem;
- considera a altura da barra administrativa do WordPress no posicionamento;
- adiciona `[m360_language_navigation]`, botão inline com flag e código do idioma ativo para uso ao lado da pesquisa;
- mantém `[m360_language_switcher]` como opção flutuante independente.

## [v0.7.4.0.30] — Isolamento visual e pesquisa no cabeçalho

- corrige a regressão visual ao separar o botão de topo dos assets gerais de navegação;
- remove a injeção PHP adicional do seletor de idioma introduzida na versão anterior, preservando o componente automático já existente no Core;
- estabiliza alinhamento, entrada, saída e rolagem do botão de topo com CSS e JavaScript próprios;
- adiciona o shortcode `[m360_search_toggle]` para substituir a lupa e o formulário HTML mantidos manualmente no Elementor;
- encapsula a pesquisa flutuante, com textos por idioma, foco, tecla Esc, clique externo e posicionamento responsivo.

## [v0.7.4.0.29] — Controles flutuantes do Core

- refina o botão de voltar ao topo com formato quadrado, bordas arredondadas, contraste e sombra alinhados ao M360 Core;
- adiciona transições suaves de entrada e saída e uma curva progressiva para a rolagem ao topo;
- respeita a preferência de redução de movimento do visitante;
- confirma e amplia o seletor de idioma como componente nativo do Core, com renderização automática e proteção contra botões duplicados.

## [v0.7.4.0.28] — Navegação editorial responsiva

- corrige o estado visual e funcional do controle play/pause do ticker, incluindo o ícone de play após a pausa;
- evita repetir o título do conteúdo no breadcrumb e limita a trilha a uma linha com reticências no mobile;
- adiciona o componente nativo `m360_back_to_top`, renderizado automaticamente pelo Core e disponível também como shortcode;
- mantém o footer do Elementor livre de scripts obrigatórios para a rolagem ao topo.

## [v0.7.4.0.27] — Títulos, links e resumos por categoria

- traduz o rótulo do link de arquivo para `Ver todas` em widgets PT-BR;
- permite definir a categoria principal, usando seu nome como título e seu arquivo como destino; a URL manual continua disponível quando não houver categoria principal;
- usa o conteúdo publicado como fallback quando o post não possui resumo manual, garantindo a renderização do limite de palavras;
- mantém o shortcode e as configurações dos widgets da v0.7.4.0.26.

## [v0.7.4.0.26] — Gestão editorial multi-idioma e menu do Core

- permite criar e editar cada widget editorial com qualquer categoria disponível, sem vínculo fixo entre modelo e editoria;
- usa o idioma padrão do portal para novas instâncias e filtra as categorias por idioma quando o Polylang está ativo;
- mantém o shortcode por ID estável após alterações de modelo, título, idioma, categorias e quantidade;
- renomeia o menu administrativo para `M360 Core` e restaura os submenus Editorial, Discovery & SEO, Ads, Newsletter, Privacy & Consent e Site Profile e módulos;
- incorpora as correções anteriores de metadados do plugin e do controle play/pause do ticker.

## [Não lançado] — Fundação do Enriquecimento Editorial DW

- registra módulo desativado, resolução de vínculos explícitos e contrato interno de classificação;
- adiciona cache com leitura desacoplada da consulta e testes sintéticos;
- desenvolvimento parcial: sem provedor DW, agenda, agendador ou renderização pública. Ver `docs/01-modules/M360_Editorial_DW_Foundation_Development.md`.

## [v0.7.4.0.20] — Bootstrap de Consent Mode compatível com cache

- aplica o estado efetivo de consentimento antes da configuração Google, inclusive quando a página vem de cache/CDN;
- corrige a política opt-out aprovada: Analytics concedido na primeira visita;
- mantém Ads, dados de usuário para anúncios, personalização, Preferências e Mídia externa negados;
- elimina o estado inicial denied indevido para visitantes recorrentes que já autorizaram Analytics;
- amplia o modal e reduz sua altura de conteúdo para evitar scroll vertical em desktop.

\n\n## [v0.7.4.0.19] — Persistência de consentimento em páginas com cache\n\n- corrige a restauração da decisão persistida no navegador quando uma página é entregue por cache/CDN;\n- evita o retorno indevido do CMP ao estado default em nova navegação;\n- formaliza Analytics em opt-out, ativo na primeira visita por decisão do portal;\n- mantém Publicidade, personalização, Preferências e Mídia externa negadas por padrão;\n- permite revogar Analytics imediatamente em Ajustar cookies;\n- corrige a separação visual entre título e explicação das categorias no CMP.\n\n## [v0.7.4.0.18] — Consolidação PEL e correção de Consent Mode

- consolida a evolução técnica do Portal Energia Limpa v0.7.4.0.17 sobre a baseline de produção do Mengão 360 v0.7.4.0.1;
- atualiza a identificação distribuída para M360 - Core Editorial, versão 0.7.4.0.18, por M360;
- corrige a sequência do Google Consent Mode: default antecipado, restauração segura da decisão persistida e consent update imediato sem recarga;
- evita perda de eventos do CMP durante a inicialização e atualizações duplicadas;
- torna a interface de consentimento mais clara quanto a categorias necessárias, opcionais, concedidas e bloqueadas;
- adiciona diagnóstico restrito ao desenvolvimento para rastrear origem e estado final do consentimento;
- preserva a escolha do visitante: Analytics continua opcional e nenhuma categoria é forçada.

## [v0.7.4.0.1] — Existing Installation Detection Hotfix

- substitui a classificação baseada exclusivamente em `m360_core_version` por detecção de múltiplas opções e tabelas históricas do Core;
- classifica upgrades históricos sem Runtime Profile como `legacy-compatible`;
- mantém instalações realmente novas em `portable-safe`;
- preserva integralmente qualquer Runtime Profile já gravado ou ajustado pelo administrador;
- registra a origem da política, evidências, versão e data da classificação;
- exibe o diagnóstico da transição no M360 Dashboard;
- não altera módulos, Site Profile, conteúdo, schemas, filas, snapshots ou configurações dos providers.
- homologada no Mengão 360 em 27/07/2026 com política `legacy-compatible`, origem `preserved-existing-profile` e módulos Foundation, Editorial e Discovery & SEO `healthy`.

## [v0.7.4.0] — Portable Deployment Hardening

- adiciona política de runtime `portable-safe` e `legacy-compatible`;
- preserva automaticamente o comportamento de instalações M360 existentes;
- inicia instalações novas sem takeover de templates ou ownership público automático;
- adiciona gates para templates públicos, Ads, Ads automático, Newsletter e Consent;
- evolui o Site Profile para schema 2 com política exportável e importação retrocompatível do schema 1;
- impede seed de campanhas e criativos esportivos em instalações novas;
- remove a presunção da lista MailPoet `#3` e adota defaults editoriais genéricos;
- adiciona diagnóstico de política, Polylang e MailPoet no Dashboard;
- registra ADR, sprint, runbook e release notes da fase de crescimento multiplataforma;
- mantém o Portal Energia Limpa fora de produção até homologação específica.

## [v0.7.3.0.1] — Hidden Routes Access Hotfix

- corrige o bloqueio “Sem permissão para acessar esta página” ao abrir funcionalidades pelos cards;
- registra páginas especializadas como rotas administrativas ocultas, sem removê-las do controle de acesso do WordPress;
- mantém somente `M360 Dashboard` na navegação lateral;
- preserva destaque visual do Dashboard durante a navegação pelas rotas internas;
- não altera permissões, dados, front-end, backfill ou configurações.
- homologação operacional de 24/07/2026: Content Discovery com cobertura `100%`, backfill `completed`, ownership `automatic` e precursor Semantic Relations desativado sem impacto.

## [v0.7.3.0] — Unified Admin Dashboard

- consolida `M360 Platform` e `M360 Ads` em um único item lateral `M360 Dashboard`;
- organiza a gestão em abas de visão geral, Editorial, Discovery & SEO, Ads, Newsletter e Privacidade & Plataforma;
- preserva os slugs e callbacks administrativos existentes como rotas internas compatíveis;
- mantém páginas de criação e edição acessíveis sem ocupar a navegação principal;
- remove o Inventário Piloto da experiência administrativa e redireciona sua URL histórica para Slots;
- preserva Inventory Library, slots, campanhas, criativos, tabelas, shortcodes e APIs do runtime;
- adiciona indicadores de saúde modular e cobertura Discovery à visão geral;
- não altera front-end, schemas, snapshots, fila, cursor ou agendamento do backfill.

## [v0.7.0] — Publisher Platform Foundation

- adiciona contrato formal para módulos internos;
- adiciona registro com dependências, feature flags, ciclo de vida, permissões, configurações, assets e schema por módulo;
- adiciona boot ordenado, detecção de dependências circulares e health report;
- adiciona Site Profile portável, validado e sem dados pessoais ou credenciais;
- adiciona importação e exportação segura do Site Profile em JSON, com validação de versão e campos obrigatórios;
- adiciona painel M360 Platform com diagnóstico de ambiente, módulos e plugins precursores;
- preserva integralmente Home Editorial, Semantic Relations e os recursos da baseline v0.6.5.4;
- não executa absorção funcional nem migração de dados dos plugins precursores.

## [v0.6.5.4] — Newsletter UX Consolidation

- substitui a marca textual do rodapé por ícone informativo acessível;
- reforça contraste, legibilidade e espaçamento da mensagem de cancelamento;
- mantém mensagens próprias em PT-BR e EN-US;
- consolida a linha Newsletter Subscription Placement & UX após homologação.

## [v0.6.5.3] — Newsletter Cancellation Fine Print

- adiciona ao rodapé do formulário a informação de que o usuário pode cancelar quando quiser;
- disponibiliza a mensagem em PT-BR e EN-US.

## [v0.6.5.2] — Newsletter EN-US Localization Hotfix

- adiciona textos configuráveis EN-US para título, descrição, consentimento e CTA;
- traduz rótulos de nome e e-mail no ambiente inglês;
- envia o idioma da página ao endpoint REST;
- traduz respostas de sucesso, validação, antispam, limite e indisponibilidade;
- preserva o posicionamento após Related News e Related Topics.

## [v0.6.5.1] — Placement Order & Settings Preservation Hotfix

- preserva configurações de Delivery Readiness ao salvar o formulário;
- altera a atualização para mesclar campos com a opção existente;
- move a inserção automática para o final da cadeia `the_content`, após blocos relacionados que utilizem o mesmo filtro;
- mantém a origem `article_end` e todas as variantes da v0.6.5.

## [v0.6.5] — Newsletter Subscription Placement & UX

- variantes `card`, `compact`, `inline` e `footer` no shortcode;
- inserção automática opcional ao final dos artigos;
- título, descrição, CTA e período de ocultação configuráveis;
- origens normalizadas para home, artigo, sidebar, rodapé, arquivo e uso manual;
- métricas administrativas de registros por origem;
- cookie funcional para ocultação temporária após solicitação bem-sucedida;
- CSS responsivo e estados acessíveis preservados.

## [v0.6.4] — Newsletter Delivery Readiness

- checklist operacional de sete verificações para prontidão de entrega;
- cadastro do remetente e responsável editorial;
- declarações administrativas de DKIM e DMARC configurados;
- registro UTC do último teste de envio aprovado, válido por 30 dias;
- alertas de erros do provedor nas últimas 24 horas e bloqueios nos últimos sete dias;
- evento de auditoria `delivery_readiness_updated`;
- documentação do fluxo editorial e de homologação.

## [v0.6.3] — Newsletter Configuration & Form Hardening

- seleção administrativa da lista MailPoet, com migração padrão para ID `3`;
- texto e versão de consentimento configuráveis;
- limites por IP e janela de bloqueio configuráveis;
- honeypot e tempo mínimo de preenchimento auditados;
- bloqueio de duplo envio, estado `aria-busy` e foco acessível na resposta;
- validação da lista MailPoet antes de salvar;
- integração preservada com Double Opt-In, auditoria e sincronização da v0.6.2.

## [v0.6.2] — Newsletter Operations & Audit

- painel administrativo com métricas e diagnóstico do MailPoet/lista ID `3`;
- sincronização manual protegida por capacidade e nonce;
- trilha append-only de eventos com e-mail mascarado e hash SHA-256;
- visibilidade da última/próxima execução e resultado do WP-Cron;
- detecção de falhas do provedor e eventos de mudança de estado;
- retenção padrão de auditoria por 365 dias e limpeza de tokens expirados;
- schema Newsletter atualizado para a versão `2`.

## [v0.6.1.3] — Newsletter Foundation Consolidation

- formulário próprio `[m360_newsletter_form]` e adaptador desacoplado do MailPoet;
- lista MailPoet ID `3` com Double Opt-In gerenciado pelo provedor;
- auditoria do consentimento e sincronização de `pending`, `confirmed`, `unsubscribed` e `blocked`;
- reinscrição, rate limit por e-mail/IP e eventos somente em mudanças reais de estado;
- remoção do descadastro REST baseado somente em e-mail;
- consolidação das correções `v0.6.1.1` e `v0.6.1.2`.

## [v0.6.0.5] — Post Language Switch & EN Sticky Menu Hotfix

- incorpora ao M360 Core o seletor de idioma baseado no vínculo real do Polylang;
- navega sempre para a tradução publicada correspondente do post;
- oculta o seletor em posts sem tradução vinculada, evitando troca apenas do cabeçalho e rodapé;
- normaliza o componente legado existente e oferece o shortcode `[m360_language_switcher]`;
- corrige o menu fixo EN-US ao reconhecer a classe real `.m360-header-topbar` usada pelo Elementor;
- mantém compatibilidade com o script legado aplicado à classe `.m360-primary-menu-sticky`.

## [v0.6.0.4] — Compact Cookie Settings Launcher

- reduz o tamanho do botão permanente de preferências;
- adota os rótulos curtos `Ajustar cookies` e `Cookie settings`;
- preserva o posicionamento inferior esquerdo e a hierarquia do modal.

## [v0.6.0.3] — Consent Modal Proportion & Launcher Position Hotfix

- reduz e limita o modal de preferências de forma proporcional ao viewport;
- centraliza o painel e adiciona rolagem interna apenas quando necessária;
- compacta o espaçamento das categorias sem prejudicar a legibilidade;
- move o botão permanente de configurações para o canto inferior esquerdo;
- evita concorrência visual com a âncora de retorno ao topo.

## [v0.6.0.2] — Consent UI Contrast & Layering Hotfix

- isola os botões da interface de consentimento das regras visuais do tema;
- restaura os rótulos de rejeitar, gerenciar e cancelar em PT-BR e EN-US;
- garante contraste explícito dos botões primários e secundários;
- posiciona a camada de consentimento acima do seletor flutuante de idiomas;
- preserva a disposição responsiva dos controles no mobile.

## [v0.6.0.1] — Consent Frontend Initialization Hotfix

- corrige a ordem de inicialização entre o JavaScript e o HTML do banner no `wp_footer`;
- aguarda o DOM completo antes de localizar e ativar a interface de consentimento;
- antecipa a renderização do componente para compatibilidade com a fila de scripts do WordPress;
- renomeia o modo para `Interface própria M360 — homologação controlada`.

## [v0.6.0] — M360 Privacy & Consent Foundation

- contrato de consentimento independente de fornecedor;
- categorias normalizadas e APIs PHP/JavaScript;
- Consent Mode v2 com negação padrão e atualização após decisão;
- central multilíngue local para homologação;
- integração opcional com AdSense/GAM e diagnóstico administrativo;
- operação desativada por padrão e sem alegação de certificação CMP.

## [v0.5.5.1] — Breadcrumb Mobile Overflow Hotfix

- remoção da rolagem horizontal interna no breadcrumb em telas pequenas;
- quebra responsiva do título da página atual, preservando a leitura dentro do viewport;
- nova versão de assets para invalidar caches do navegador e de CDN.

## [v0.5.5] — Breadcrumb Navigation UX

- ajuste de homologação mobile: remoção da rolagem horizontal interna e quebra responsiva do título atual;
- hierarquia real de páginas, categorias e tipos de conteúdo no shortcode `[m360_breadcrumb]`;
- categoria primária do Yoast utilizada quando disponível, com filtro próprio para integrações futuras;
- contextos multilíngues para post, página, busca, categoria, tag, autor, data, arquivo e página 404;
- ícone de início, foco visível, item atual truncado de forma segura e navegação horizontal em telas pequenas;
- HTML semântico com `nav`, lista ordenada, `aria-label` e `aria-current`;
- `BreadcrumbList` em JSON-LD, emitido uma única vez por requisição e desativável por atributo ou filtro;
- compatibilidade preservada com Elementor, Polylang, Yoast SEO e o shortcode existente.

## [v0.5.4.3] — Current Post Exclusion

- exclusão automática do artigo atualmente aberto no componente `[m360_latest_news]`;
- comportamento aplicado aos layouts `list`, `compact` e `sidebar` em páginas individuais de posts;
- quantidade configurada preservada com o próximo post elegível da consulta;
- paginação recalculada sem contabilizar o artigo em leitura;
- chave de cache isolada pelo ID do post atual para impedir resultados cruzados.

## [v0.5.4.2] — Latest News List UX

- primeiro post ampliado como destaque editorial no layout `list`;
- título em negrito restrito ao primeiro post em destaque;
- títulos dos demais posts em peso regular;
- paginação opcional e multilíngue no rodapé do componente;
- navegação paginada por `m360_news_page`, sem conflito com as rotas do tema;
- compatibilidade preservada: paginação desativada por padrão e modo sidebar inalterado.
## [v0.5.4.1] — Latest News Sidebar Mode

- nova variante `sidebar` para `[m360_latest_news]`;
- cards compactos e uniformes, sem destaque ampliado para a primeira notícia;
- títulos das notícias em peso regular no modo sidebar para leitura visual mais suave;
- novo atributo `show_ads` para controlar a inserção automática do slot `latest-inline`;
- contrato recomendado para barras laterais: `[m360_latest_news layout="sidebar" show_ads="false"]`;
- compatibilidade preservada: o layout `list` e a publicidade continuam ativos por padrão.
- empacotamento Windows corrigido para preservar `m360-core/m360-core.php` e caminhos ZIP compatíveis com Linux.

## [v0.5.4] — Header Search & Ad Orchestration

- novo shortcode `[m360_header_orchestrator]` para o cabeçalho;
- prioridade determinística: campanha elegível → AdSense elegível → busca → recolher;
- novo slot exclusivo `header-adsense` com filtro estrito de provedor;
- busca multilíngue homologada como fallback útil;
- diagnóstico administrativo em `M360 Ads > Header Delivery`;
- atualização automática do inventário publicitário para o novo slot.

## [v0.5.3.3] — Minimal Search Hero

- título e subtítulo desativados por padrão no Search Hero;
- campo de busca passa a ser o único elemento informativo do box;
- redução das margens internas, altura, raio e sombra do componente;
- opção `show_intro="true"` preservada para usos editoriais futuros.

## [v0.5.3.2] — Elementor Search Column Width Hotfix

- identificação automática do widget hospedeiro do shortcode no Elementor;
- largura integral e comportamento flexível aplicados somente ao widget da busca;
- correção do Search Hero compactado e alinhado à direita no cabeçalho PT-BR.

## [v0.5.3.1] — Search Hero UX Polish

- remoção do timbre superior para uma composição mais limpa;
- redução das margens internas e da altura do bloco hero;
- botão de busca incorporado ao campo de entrada;
- alinhamento central do conteúdo em telas móveis;
- descrição padrão revisada para `Pesquise e encontre conteúdos em todo o portal.`.

## [v0.5.3] — M360 Search Experience

- novo shortcode `[m360_search_form]` nas variantes `hero`, `header` e `compact`;
- textos, destino e mensagens próprios para PT-BR e EN-US;
- campo acessível, navegação por teclado e botão de busca responsivo;
- bloqueio de consultas vazias, inclusive termos compostos apenas por espaços;
- formulário compacto integrado aos resultados e variante hero no estado vazio.

## [v0.5.2.2] — Multilingual Date Archive

- arquivos por dia, mês e ano incorporados ao M360 Core;
- títulos, descrições, breadcrumb, estado vazio e paginação próprios em PT-BR e EN-US;
- cards responsivos e slot `archive-inline` integrados ao arquivo por data;
- remoção da dependência do título de arquivo padrão do tema.

## [v0.5.2.1] — Post Info Avatar Cache Hotfix

- moldura circular própria com recorte do avatar e neutralização de estilos herdados do tema;
- atualização da versão dos assets para invalidar caches LiteSpeed, CDN e navegador.

## [v0.5.2] — Multilingual Post Navigation

- novo componente `[m360_post_info]` para substituir progressivamente o widget Meta Data do Elementor;
- autor com avatar e link, categoria, publicação, horário e última atualização;
- avatar com recorte circular resistente aos estilos do tema e data vinculada ao arquivo diário;
- rótulos e textos relativos próprios para PT-BR e EN-US;
- controles individuais de exibição, marcação semântica, acessibilidade e layout responsivo.

## [v0.5.1] — AdSense Approval Readiness

- auditoria real de slots, campanhas elegíveis e conteúdo disponível;
- métricas de cobertura e prontidão para entrega;
- recolhimento completo de slots vazios no front-end;
- placeholders preservados apenas no inventário administrativo;
- checklist editorial, institucional, mobile, consentimento e `ads.txt`.

## [v0.5.0] — Ads Manager Slot Management UX

- gestão de vínculos em cartões agrupados por contexto;
- filtros por nome, contexto, runtime e ocupação;
- indicadores visuais Livre/Ocupado e alterações pendentes;
- botão único para salvar todos os vínculos;
- persistência em lote com validação e transação de banco;
- interface responsiva para desktop e mobile.

## [v0.4.4.7] — Slot Runtime Mapping & Diagnostics

- `article-inline-1` canônico após o segundo parágrafo, com fallback legado.
- diagnóstico de slots automáticos, manuais, planejados e legados.
- mapeamento dos consumidores de busca, categoria, tag, autor, últimas notícias e arquivos.

Todas as mudanças relevantes do M360 Core serão registradas neste arquivo.

## [v0.4.4.6] — Campaign CRUD Hotfix

Status: pronta para build e homologação.

### Corrigido

- erro fatal ao editar campanhas com datas inicial/final nulas;
- validação de título, datas, período, enums e prioridade;
- tratamento de falhas do banco em criação, atualização e exclusão;
- validação da existência de campanhas e slots antes de vincular;
- mensagens administrativas de sucesso e erro para o CRUD.

## [v0.4.4.5] — M360 Universal Slot Renderer

Status: baseline estável homologada em PT-BR e EN-US.

### Consolidado

- `M360_Slot_Renderer` e API pública `m360_render_ad_slot()`.
- APIs e shortcodes históricos redirecionados ao renderer universal.
- Inline Ads Engine, Archive Ads Engine e Context Renderer integrados ao pipeline único.
- Compatibilidade com Elementor, News Portal, widgets e templates.
- Linha `v0.4.4.x — M360 AdSense Ready` encerrada como base da Plataforma Comercial.

### Próxima linha

- `v0.5.x — Plataforma Comercial M360`.

## [v0.3.7.0] — Sprint 10.6 Search Engine

Status: pronto para build via GitHub Actions.

### Adicionado

- `M360_Search_Controller`.
- Template dinâmico `plugin/templates/search.php`.
- CSS dedicado `plugin/assets/css/search.css`.
- Override controlado de `template_include` apenas para páginas de pesquisa.
- Layout de resultados com cards, imagem destacada, categoria, data e resumo.
- Empty State PT-BR / EN-US.
- Paginação integrada.
- Breadcrumb integrado via `[m360_breadcrumb]`.

### Observações

- Primeira entrega da Sprint 10.6 Dynamic View Engine.
- Não altera Author, Category ou Tag nesta versão.
- Próxima versão planejada: `v0.3.7.1` Author Engine.

## [v0.3.6.2] — Responsive Navigation Hotfix

Status: homologada.

### Corrigido

- Hamburger mobile/tablet restaurado.
- Menu EN-US mobile deixa de ficar expandido por padrão.
- Navegação principal PT/EN estabilizada.

## [v0.3.5] — Navigation Shortcode Recovery

Status: atualização urgente para produção.

### Corrigido

- Restaura o registro dos shortcodes de produção:
  - `[m360_main_navigation]`
  - `[m360_breadcrumb]`
  - `[m360_section_navigation]`
- Corrige shortcodes renderizados literalmente após a v0.3.4.1.
- Mantém compatibilidade com a fundação do View Engine.

### Observações

- Entrega focada em correção emergencial.
- O pipeline segue com pasta raiz fixa `m360-core/`.
- Próxima evolução funcional permanece planejada para Dynamic View Migration.

## [v0.3.4.1] — Plugin Upgrade Pipeline Fix

Status: homologada.

### Corrigido

- ZIP passa a usar pasta raiz fixa `m360-core/`.
- Proteção de constantes para evitar conflito em instalação paralela.
- Runtime isolado para evitar colisão com versão antiga.

## [v0.3.4] — View Engine Foundation

Status: entregue no GitHub para geração de artifact ZIP.

### Adicionado

- Fundação do M360 View Engine.
- `M360_View_Registry` para registro central de views.
- `M360_View_Loader` para resolução de templates por idioma/fallback.
- `M360_View_Renderer` para renderização segura de templates.
- Integração inicial do View Registry ao runtime do M360 Core.
- Views placeholder iniciais em `plugin/views/default/`.
- Shortcode `[m360_view]` conectado ao novo fluxo interno.

## [v0.3.2] — Layout Foundation

Status: instalada e ativa.

### Adicionado

- M360 Layout Engine Foundation.
- Shortcode `[m360_layout_shell view="search"]`.
- Shortcode `[m360_layout_shell view="author" author="luzia-aires"]`.
- Shortcode `[m360_layout_shell view="latest_news"]`.
