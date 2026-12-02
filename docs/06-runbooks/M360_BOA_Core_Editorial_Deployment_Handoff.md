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
navegação. Porém, as telas recebidas em 2026-12-02 mostram o WordPress BOA
executando **M360 Core `0.7.4.0.97`**. O ZIP 0.96 não identifica o binário
instalado no BOA; registrar o artefato, hash e revisão de origem exatos da
0.97 antes de nova distribuição. A cópia 0.96 neste workspace é somente a
referência canônica anterior.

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

O estado atual é seguro: instalar o Core não transferiu ownership da Home nem
ativou os gates públicos mostrados. O cadastro **M360 Core → Editorial** é
registrado pelo painel da plataforma mesmo com o módulo editorial inativo;
portanto, o próximo passo é criar ali os widgets BOA com taxonomias e IDs reais
e só depois selecionar IDs existentes no Site Profile.

Não ativar ainda **Editorial Layout & Home** diretamente em produção. No código
0.7.4.0.97 conferido localmente, uma ativação sem configuração anterior cria o
modo `hybrid`; esse modo registra shortcodes públicos e, sem precursor
detectado, permite ao Core assumir shortcodes legados. Antes de ligar o módulo,
inventariar páginas e shortcodes existentes e preparar preview isolado. A opção
**Assumir a página inicial deste idioma** deve continuar desmarcada até
homologação e aceite. `Content Discovery & SEO` é independente e permanece
desligado enquanto seu fluxo não for homologado.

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
5. Verificar shortcodes M360 em cada template. O BOA está com
   `editorial-layout-home` inativo; não presumir que blocos editoriais renderizem
   até habilitar e homologar o módulo. A ativação local observada pode iniciar
   em `hybrid`, portanto validar em staging após inventariar shortcodes
   existentes.
6. Publicar um site part por vez e conferir suas condições de exibição para
   evitar duplicação ou substituição inesperada do Header/Footer do tema.
7. Para a Home, decidir um único owner (página/Theme Builder ou Home do M360
   Core). Não habilitar o takeover da Home no Site Profile enquanto os widgets
   BOA não estiverem cadastrados e aprovados.

O exporte e a adaptação dos templates ainda não foram executados: nenhum JSON
ou kit foi recebido neste workspace e as telas BOA não identificam as versões
do Elementor/Elementor Pro nem a licença ativa.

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
