# Implantação do Core Editorial M360 no Boa Trilha

**Status:** em andamento

**Portal:** Boa Trilha — `https://boatrilha.com`

**Princípio arquitetural:** o M360 Core deve operar em três ou mais domínios sem impactar nem regredir os ambientes existentes.

## Pacote do plugin indicado

O pacote instalável indicado para iniciar a acoplagem é o mesmo artefato
canônico `v0.7.4.0.96` já aplicado em produção no Portal Energia Limpa e no
Mengão 360:

- Arquivo: `releases/v0.7.4.0.96/m360-core-v0.7.4.0.96.zip`
- SHA-256: `735EF5848562C5286AF0466D1CD073D5EAE9B40A20B1160B29564F672D4A560D`
- Conteúdo: plugin instalável com Site Profile, Home Editorial e componentes de
  navegação. O pacote não inclui perfil, conteúdo, IDs de menus/widgets,
  credenciais ou integrações da PEL.

O artefato foi conferido quanto ao hash, cabeçalho de versão `0.7.4.0.96`,
estrutura `m360-core/` e presença dos controladores de Home, Site Profile e
navegação. Não gerar esse pacote a partir da árvore de trabalho local enquanto
ela contiver alterações de desenvolvimento posteriores à versão 0.96.

## Acoplagem no WordPress BOA

1. Instalar primeiro em staging/ambiente de homologação BOA com backup e plano
   de rollback; confirmar WordPress 6.0+ e PHP 8.0+.
2. Instalar e ativar o ZIP. Em instalação limpa, conferir o runtime
   `portable-safe` e manter desligados os gates públicos durante a configuração.
3. Configurar um Site Profile próprio para Boa Trilha (`site_key` BOA, nome,
   vertical, locale e identidade visual), sem importar perfil da PEL ou do
   Mengão 360.
4. Cadastrar os widgets editoriais BOA com taxonomias e IDs WordPress reais;
   escolher no Site Profile os IDs de widget e menu existentes para o locale
   `pt-BR`. Não habilitar a Home enquanto esses IDs não forem validados.
5. Inserir e revisar os shortcodes/componentes M360 em página de homologação
   para navegação e layouts internos. Preservar tema, templates e rotas atuais
   até o aceite visual e funcional.
6. Validar desktop/mobile, links, taxonomias, idioma, cache, logs e páginas
   internas. Ativar a Home do Core somente após autorização de cutover; guardar
   rollback para retornar o ownership ao tema/Elementor.

A instalação do plugin não instala automaticamente a Home do BOA: a ativação
é uma etapa posterior, com perfil, widgets, menus, conteúdo e aceite próprios.
As configurações do Core no WordPress e as conexões dos fluxos n8n BOA são
acopladas operacionalmente, mas configuradas e auditadas separadamente.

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
