# Implantação do Core Editorial M360 no Boa Trilha

**Status:** em andamento

**Portal:** Boa Trilha — `https://boatrilha.com`

**Princípio arquitetural:** o M360 Core deve operar em três ou mais domínios sem impactar nem regredir os ambientes existentes.

## Pacote e versão instalada

O pacote canônico `v0.7.4.0.96` foi inicialmente indicado por já estar em
produção no Portal Energia Limpa e no Mengão 360:

- Arquivo: `releases/v0.7.4.0.96/m360-core-v0.7.4.0.96.zip`
- SHA-256: `735EF5848562C5286AF0466D1CD073D5EAE9B40A20B1160B29564F672D4A560D`
- Conteúdo: plugin instalável com Site Profile, Home Editorial e componentes de
  navegação. O pacote não inclui perfil, conteúdo, IDs de menus/widgets,
  credenciais ou integrações da PEL.

Esse artefato foi conferido quanto ao hash, cabeçalho de versão `0.7.4.0.96`,
estrutura `m360-core/` e presença dos controladores de Home, Site Profile e
navegação. As telas recebidas em 2026-12-02 mostram o WordPress BOA executando
**M360 Core `0.7.4.0.97`**. Foi encontrado o ZIP local
`outputs/m360-core-v0.7.4.0.97/m360-core-v0.7.4.0.97.zip`, SHA-256
`E420EBD69C53506AA916A047376E137DA987BA3C9D5C4975927DAA2B8B35F3E1`; a
revisão de origem desse artefato `.97` não está identificada. A cópia `.96`
neste workspace é somente a referência canônica anterior.

O pacote `0.7.4.0.98` foi gerado para atualização do BOA em
`releases/v0.7.4.0.98/m360-core-v0.7.4.0.98.zip` (SHA-256
`9B44119AB229CB46BBCAA91C1F6869CE23EEACF887D48D0D7416200CE713EA04`). Em
2026-12-07, o usuário confirmou validação da `.98` e reportou que os acentos
do bloco TAGs do Footer (`m360_tag_cloud`) ainda aparecem vermelhos.

Nova candidata `.99`:
`releases/v0.7.4.0.99/m360-core-v0.7.4.0.99.zip` (SHA-256
`23A310494D9E92253540245AA42C0A8A921F798ADD78F04A9FCB956F36C9F0C6`). Ela
preserva as correções da `.98` e inclui o uso da cor secundária nos detalhes
do `m360_tag_cloud`; aguarda instalação/validação visual.

## Estado observado no WordPress BOA — 2026-12-02

Fonte: telas de diagnóstico e Site Profile fornecidas pelo usuário.

- Ambiente: WordPress `7.1.5`, PHP `8.3.37`, Core `0.7.4.0.97`.
- Runtime: `portable-safe`, origem `fresh-installation-no-evidence`; não há
  evidências históricas nem precursores Home Editorial / Semantic Relations.
- Dependências: Polylang e MailPoet não detectados.
- Módulos: `publisher-foundation` ativo e saudável; `editorial-layout-home`
  e `content-discovery-seo` inativos/desabilitados.
- Site Profile: `site_key=boatrilhacom`, nome `Boa Trilha`, vertical
  `publisher`, locale padrão e suportado `pt-BR`; paleta própria preenchida.
- Preloader desativado; Home do Core não assumida; gates de capacidades
  públicas desmarcados.
- Há IDs digitados no campo da Home, mas o diagnóstico informa que nenhum
  widget `pt-BR` está cadastrado. Esses valores ainda não são IDs validados.

O estado inicial era seguro: instalar o Core não transferiu ownership da Home
nem ativou os gates públicos mostrados. O cadastro **M360 Core → Editorial** é
registrado pelo painel da plataforma mesmo com o módulo editorial inativo; é
ali que devem ser criados widgets BOA com taxonomias e IDs reais antes de
selecioná-los no Site Profile.

**Atualização do piloto — 2026-12-03:** após autorização do responsável, o
módulo **Editorial Layout & Home** foi ativado no BOA em produção e o usuário
confirmou que o bloco ticker renderizou. Esse resultado valida que o shortcode
editorial dependia do módulo. Manter **Assumir a página inicial deste idioma**
desmarcado enquanto widgets, menu e composição da Home não forem homologados;
`Content Discovery & SEO` segue independente e desligado.

No código 0.7.4.0.97 conferido localmente, uma ativação sem configuração
anterior pode inicializar o modo `hybrid`; esse modo registra shortcodes
públicos e, sem precursor detectado, permite ao Core assumir shortcodes
legados. Como o módulo já está ativo, revisar páginas que usem
`m360_news_ticker`, `m360_news_hero` ou `m360_news_section` e confirmar o modo
efetivo antes de expandir o uso editorial.

## Diagnóstico de shortcodes no Elementor — 2026-12-03

A captura do Elementor mostra o widget exibindo literalmente
`[m360_editorial_ticker lang="pt" ...]`. Isso indica que o shortcode não está
registrado nessa renderização. O shortcode `m360_editorial_ticker` não está na
lista geral enviada; ele pertence ao módulo **Editorial Layout & Home**. No
último diagnóstico de módulos BOA recebido, `editorial-layout-home` estava
inativo. Essa é a causa mais provável do texto bruto e não indica, por si só,
defeito no widget Shortcode do Elementor.

No código local identificado como `0.7.4.0.97`, os shortcodes gerais abaixo
são registrados pelo Core no `init`, independentemente de
`editorial-layout-home`:

| Shortcode | Regra de renderização/validação |
|---|---|
| `[m360_main_navigation]` | Registrado; requer menu BOA existente. A seleção automática procura nomes/aliases conhecidos; prefira passar o menu BOA explicitamente se retornar vazio. |
| `[m360_section_navigation]` | Registrado; pode usar navegação institucional, menu compatível ou categorias do post atual; fora desses contextos pode retornar vazio. |
| `[m360_breadcrumb]` | Registrado; a hierarquia depende do contexto de página, post ou arquivo. |
| `[m360_search_results]` | Registrado; retorna vazio fora de uma consulta de busca. Colocar no template Search Results. |
| `[m360_search_form variant="compact" show_intro="false"]` | Registrado e apropriado para testar um shortcode geral em página de prévia. |
| `[m360_archive_results]` | Registrado; só renderiza em busca, categoria, tag, autor ou arquivo por data. |
| `[m360_latest_news]` e variantes `list`/`sidebar` | Registrados; precisam de posts publicados compatíveis com locale e filtros. Não dependem do módulo Editorial. |
| `[m360_post_info]` | Registrado; precisa do contexto de um post padrão (ou `id` válido); em uma página/Home genérica retorna vazio. |
| `[m360_header_orchestrator]` | Registrado; tenta anúncio elegível, depois AdSense e usa busca como fallback padrão. |
| `[m360_tag_cloud]`, `[m360_categories]`, `[m360_archives]` | Registrados; dependem de tags, categorias e arquivos com dados correspondentes. O filtro `include` aceita nomes ou slugs da taxonomia BOA. |

Já `[m360_editorial_ticker]`, `[m360_editorial_hero]`,
`[m360_editorial_section]`, `[m360_editorial_newsroom]`, `[m360_newsroom]` e
`[m360_editorial_widget]` são registrados apenas quando o módulo Editorial
está habilitado e seu modo não é `off`/`shadow`. Um widget editorial salvo
também é necessário para `[m360_editorial_widget id="..."]` e para a Home do
Core; não é necessário para o ticker simples.

### Próximas validações

1. Manter o takeover da Home desmarcado e `Content Discovery & SEO` desligado.
2. Em uma página de validação, testar
   `[m360_search_form variant="compact" show_intro="false"]` para confirmar
   também o bootstrap geral de shortcodes no Elementor.
3. Revisar usos existentes de `m360_news_ticker`, `m360_news_hero` e
   `m360_news_section`, pois o modo `hybrid` pode registrar fallbacks legados.
4. Se o ticker ficar vazio em outro bloco, conferir posts publicados, locale
   `pt-BR` e filtros; se aparecer como texto literal, verificar módulo ativo e
   modo diferente de `off`/`shadow`.
5. Cadastrar widgets editoriais BOA antes de usar IDs na Home; deixar o
   takeover desativado até validar IDs, menu e composição.

O diagnóstico inicial foi baseado no código e nas telas fornecidas. A ativação
do módulo e a renderização do ticker foram confirmadas pelo usuário; não houve
inspeção independente ao vivo das opções no banco BOA.

## Acoplagem no WordPress BOA

1. Preservar o runtime `portable-safe` atualmente observado e guardar o ZIP e
   hash da versão efetivamente instalada para rollback/reprodução.
2. Antes de ativar módulos, inventariar páginas e shortcodes legados no BOA;
   o estado `hybrid` pode registrar fallbacks públicos quando o módulo ligar.
3. Configurar um Site Profile próprio para Boa Trilha (`site_key` BOA, nome,
   vertical, locale e identidade visual), sem importar perfil da PEL ou do
   Mengão 360.
4. Criar primeiro os widgets pela tela administrativa **M360 Core → Editorial**
   (disponível com o módulo inativo), usando taxonomias e IDs WordPress reais;
   selecionar no Site Profile apenas IDs de widget e menu existentes para
   `pt-BR`.
5. Em staging ou página isolada, ativar o módulo conforme plano de preview e
   inserir/revisar os shortcodes/componentes M360 para Home, navegação e layouts
   internos. Preservar tema, templates e rotas atuais durante a validação.
6. Validar desktop/mobile, links, taxonomias, idioma, cache, logs e páginas
   internas. Ativar a Home do Core somente após autorização de cutover; guardar
   rollback para retornar o ownership ao tema/Elementor.

A instalação do plugin não instala automaticamente a Home do BOA: a ativação
da Home gerenciada é uma etapa posterior, com perfil, widgets, menus, conteúdo
e aceite próprios. O cadastro de widgets pode ser feito antes de ativar o
módulo; ativar o módulo e assumir a Home são decisões distintas.
As configurações do Core no WordPress e as conexões dos fluxos n8n BOA são
acopladas operacionalmente, mas configuradas e auditadas separadamente.

## Reaproveitamento de templates Elementor

É possível reduzir retrabalho exportando os site parts homologados do
Theme Builder — Header, Footer, Single Post, Search Results e Archive — como
JSON por template, ou como um Website Template Kit `.zip`. A documentação do
Elementor descreve exportação/importação de templates do Theme Builder e de
kits com seleção granular de componentes:

- [Exportar/importar partes do Theme Builder](https://elementor.com/help/the-elementor-theme-builder/)
- [Exportar/importar Website Template Kits](https://elementor.com/help/import-and-export-elementor-website-templates/)
- [Definir condições de exibição](https://elementor.com/help/conditions/)

Procedimento proposto para BOA:

1. Definir a instalação M360 de origem e inventariar dependências, versão do
   Elementor/Elementor Pro, tema, plugins, fontes globais e shortcodes usados
   por cada template.
2. Exportar os templates individualmente ou criar um kit com **Templates**
   selecionado. Não incluir conteúdo da PEL/Mengão, nem aplicar **Settings &
   Configurations** sem revisar global colors/fonts e estilos; a paleta BOA
   registrada no Site Profile é própria.
3. Confirmar Elementor Pro/licença no destino para os recursos Pro do Theme
   Builder. A documentação do Elementor informa que templates Pro importados
   em uma instalação somente Core podem ficar bloqueados/inativos.
4. Importar em staging ou com condições desativadas, conferir prévia e adaptar
   logo, menus, URLs, imagens, fontes, condições, campos dinâmicos e widgets
   específicos do ambiente.
5. Verificar shortcodes M360 em cada template. No BOA, o usuário ativou
   `editorial-layout-home` em 2026-12-03 e confirmou que o ticker renderizou.
   A ativação pode inicializar `hybrid`; revisar usos de shortcodes legados
   antes de expandir a publicação.
6. Publicar um site part por vez e conferir suas condições de exibição para
   evitar duplicação ou substituição inesperada do Header/Footer do tema.
7. Para a Home, decidir um único owner (página/Theme Builder ou Home do M360
   Core). Não habilitar o takeover da Home no Site Profile enquanto os widgets
   BOA não estiverem cadastrados e aprovados.

O exporte e a adaptação dos templates ainda não foram executados: nenhum JSON
ou kit foi recebido neste workspace e as telas BOA não identificam as versões
do Elementor/Elementor Pro nem a licença ativa.

## Aplicação do Single Post no BOA — 2026-12-04

Fonte: capturas recentes do Theme Builder e Site Profile fornecidas pelo
usuário; leitura do código local `0.7.4.0.97`.

- O Theme Builder lista `M360 Post Individual pt...`, mas mostra
  **Instances: No instances**. O template existe e tem prévia, porém não tem
  condição de exibição associada; por isso não atende posts públicos e o tema
  continua entregando seu template nativo.
- As capacidades `public_views`, `search_view`, `author_view`,
  `category_view`, `tag_view` e `date_view` do Core gerenciam busca e arquivos.
  Não existe capacidade de takeover de Single Post no Site Profile nem filtro
  `single_template` no bootstrap do Core 0.7.4.0.97. O single criado no Theme
  Builder é atribuído pelo próprio Elementor.
- Na captura, o grupo de busca/arquivos e as capacidades individuais aparecem
  marcados. Isso pode transferir busca, autor, categoria, tag e data para os
  renderizadores do Core; é independente do Single Post e deve ser validado
  como cutover separado.

### Atribuição e validação

1. Em **Elementor → Theme Builder → Single Post**, abra **Edit Conditions** no
   template `M360 Post Individual pt...`.
2. Adicione a condição **Include → Singular → Posts → All** (ou restrinja a um
   post/categoria para o piloto) e salve/publice o template. Confirme que a
   lista deixa de mostrar **No instances**.
3. Abra em janela anônima a URL de um post padrão publicado. Se continuar no
   tema nativo, confira nas configurações do post que o layout/template é
   **Default** (Single Post não se aplica a posts com Canvas/Full Width), limpe
   caches de página/CDN e regenere os arquivos CSS do Elementor; depois confira
   novamente a condição e o estado publicado.
4. Mantenha a Home do Core desmarcada. Decida separadamente se as capacidades
   de busca e arquivos marcadas devem continuar assumidas pelo Core; elas não
   habilitam nem desabilitam o template Single Post do Elementor.

## Paleta do breadcrumb e do preloader — 2026-12-04

O usuário confirmou que o breadcrumb `[m360_breadcrumb]` e os pontos do
preloader continuam vermelhos mesmo com a paleta BOA configurada. A leitura do
código encontrou cores fixas em `m360-navigation-components.css` e
`m360-preloader.css`; os seletores ignoravam `--m360-primary`/`--m360-secondary`
publicados pelo Site Profile. O tom vermelho, portanto, era definido pelo CSS
do próprio Core, e não prova por si só que dados/configurações da PEL foram
copiados para o BOA.

A candidata `0.7.4.0.98` troca os acentos fixos por tokens do Site Profile para
links, separadores e estado de foco do breadcrumb, usa a cor primária no
preloader e faz o fundo/borda do item atual derivarem da cor primária. Os
handles de CSS dependem do stylesheet da paleta para garantir a ordem dos
tokens. O título vermelho visto na captura pertence ao estilo do
template/Elementor e deve ser revisado separadamente.

**Atualização do menu do Footer — 2026-12-06:** o usuário reportou o sublinhado
vermelho no `m360_footer_menu`. A causa está nos defaults do shortcode
(`primary=#d71920`, `secondary=#b81218`) e no CSS, que usava o token primário
para sublinhado/hover, sem ler a paleta do Site Profile. A correção local agora
busca primária/secundária no perfil e usa a cor secundária como acento padrão
do componente; atributos explícitos de cor no shortcode continuam podendo
substituir os defaults. A correção está incluída no pacote candidato
`0.7.4.0.98`; validada pelo usuário junto com a instalação da `.98`.

**Atualização TAGs do Footer — 2026-12-07:** a captura da `.98` mostra que
`m360_tag_cloud` ainda tinha defaults fixos `primary=#d71920` e
`secondary=#b81218`; o CSS do modo escuro também substituía as bordas por
branco e não usava a cor secundária do Site Profile no título nem nos chips.
A correção candidata `.99` busca as cores do profile quando não há atributos
explícitos e usa a secundária no contorno, sublinhado e hover/foco dos chips.

## Objetivo

Consolidar a implantação do Core Editorial M360 no ambiente BOA, revisar suas
integrações e preparar a operação editorial. A evolução deve preservar o
isolamento e o comportamento de PEL, Mengão 360 e futuros portais. O Core é
compartilhado; contexto editorial, catálogos, credenciais, dados e integrações
operacionais pertencem a cada ambiente.

## Escopo do Core Editorial

O fluxo editorial contempla descoberta de pautas (e-mail, RSS, descoberta web
e pesquisas SERP), deduplicação e semântica editorial, extração de metadados,
edição, classificação, mídia, reescrita/SEO e publicação. O fluxo genérico
`SUB1 - LLM Reescreve Conteudo v0.2 [ Core Editorial ]` não deve ser tornado
especialista no Boa Trilha. Os fluxos e parâmetros BOA adaptam o contexto do
portal sem alterar os ambientes existentes.

## Estado registrado

As informações abaixo consolidam a contextualização da tarefa e ainda devem
ser conferidas contra as exportações atuais do n8n e o estado do banco antes de
servirem como evidência de uma nova homologação.

- Criada a estrutura inicial no banco de automação `u164126954_flow`, com
  tabelas de deduplicação, links internos, administração e vocabulário
  editorial.
- Preparadas as procedures `SP_DEDUPLICA_EDITORIAL`,
  `SP_DEDUPLICA_EDITORIAL_FINALIZA` e `SP_VOCABULARIO_EDITORIAL`.
- Criada/confirmada `ADM_analise_editorial_observacao` para análise e
  confirmação da publicação.
- Carga inicial BOA de `WP_links_internos` ativada e conferida: oito categorias
  e quinze tags, tipo de conteúdo `aventura`, idioma `pt`, IDs WordPress e URLs
  relativas `/category/.../` e `/tag/.../`.
- Vocabulário BOA v0.1.0 ativado no domínio `AVENTURA`, consumidor `BOA`, com
  as facetas Trekking, Mountain Bike, Corrida, Off-Road, Mergulho, Rapel,
  Camping e Alpinismo.
- Classificador `SUB - Classifica BOA _ Categoria - Autor - Tags _ GROQ v0.1`
  executado; a validação relatada confirmou IDs existentes nos catálogos de
  categorias, tags e autores. O catálogo de autores foi ajustado aos IDs 1 e
  2, e o usuário ID 1 usa o login `boatrilha`.
- Worker Cloudflare `n8n-boa-proxy` respondeu ao health check e encaminha para
  `boatrilha.com`.
- Subfluxo `SUB | WEB Edição Detalhes BOA v0.1 [ Core Editorial ]` validado;
  o nó de classificação chama o classificador BOA.
- `Prepara Referência Publicada BOA` persiste `portal = BOA` e valida URLs
  HTTPS de `boatrilha.com`; `SQL | Persiste Referência Publicada` gravou a
  auditoria sem erro.
- `SUB | Deduplicação e Semântica - BOA [ Core Editorial ]` concluiu com
  `concluido: true`.
- Um artigo foi publicado no WordPress com status `publish` (post ID 40),
  registrado em `titulos_deduplica`, com referência persistida em
  `ADM_analise_editorial_observacao`.

## Limites da homologação registrada

O caminho de sucesso da pauta até a publicação e a auditoria final foi
exercitado. Na análise do artigo, `total_comparados` foi zero; a detecção de
duplicidade e suspeita com registros comparáveis reais ainda não foi validada.

Também está pendente a revisão operacional de ponta a ponta: configurações de
discovery, credenciais e conexões BOA, erros e retries, gravação de logs e
observabilidade da fila. JSONs locais podem estar desatualizados. Antes de
alterar qualquer configuração, comparar a exportação atual do n8n e o estado
do banco; eles são as fontes de verdade operacional.

## Plano de consolidação

1. Inventariar os fluxos e subfluxos BOA ativos no n8n e comparar com os
   exports locais, anotando divergências e versão observada.
2. Validar em sequência discovery, extração de metadados, deduplicação,
   edição, classificação, mídia e publicação.
3. Exercitar os casos de duplicidade, suspeito, título novo, falha de
   publicação e retry; conferir efeitos no banco, no WordPress e nos logs.
4. Revisar em cada nó o mapeamento `AVENTURA` / `BOA`, idioma, URLs relativas e
   IDs de categorias, tags e autores.
5. Consolidar documentação operacional, critérios de homologação, rollback e
   rotina diária do BOA com evidências observadas.

## Critérios de aceite

- Cada execução identifica explicitamente seu portal e usa os catálogos,
  credenciais, dados e destino correspondentes ao contexto BOA.
- Casos de duplicidade e suspeita usam comparáveis reais e produzem os efeitos
  esperados, assim como título novo, falha de publicação e retry.
- Logs, auditoria e estado da fila permitem acompanhar o resultado da
  execução.
- Fluxos genéricos permanecem genéricos e parâmetros BOA não alteram PEL ou
  Mengão 360.
- A promoção do Core comum registra verificação de regressão dos ambientes já
  operacionais antes de ampliar a implantação para novos domínios.
- Rollback e operação diária estão documentados antes do encerramento da
  homologação BOA.

## Diretriz de trabalho

Avançar nó a nó com evidências de execução e dados observados. Para qualquer
alteração em nó de código, entregar o código completo e atualizado para
substituição no fluxo. Não presumir que uma configuração está desatualizada
sem comparação com exportação ou execução recente. Não alterar PEL ou Mengão
360 como efeito colateral da implantação BOA.
