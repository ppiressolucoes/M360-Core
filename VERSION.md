# M360 Core Version Manifest

## Pacote candidato para atualização BOA

```text
0.7.4.0.99
```

## Estado da candidata

- Base: M360 Core `0.7.4.0.98`, instalada e validada pelo usuário no BOA em 2026-12-07.
- A validação da `.98` encontrou o acento vermelho persistente no bloco TAGs do Footer.
- A `.99` resolve cores primária/secundária do `m360_tag_cloud` pelo Site Profile e usa a secundária nos detalhes dos chips.
- A `.99` também preserva as correções de breadcrumb, preloader e `m360_footer_menu` da `.98`.
- Versão do cabeçalho do plugin e constante `M360_CORE_VERSION` atualizadas para `0.7.4.0.99` para invalidar caches de assets.
- ZIP candidato e SHA-256 `23A310494D9E92253540245AA42C0A8A921F798ADD78F04A9FCB956F36C9F0C6` registrados em `releases/v0.7.4.0.99/`.
- A candidata ainda aguarda instalação/validação visual no WordPress BOA; não é uma release homologada.

## Histórico operacional

- Versão 0.7.4.0.96 aplicada e homologada no PEL e no Mengão 360, conforme informado pelo usuário.
- O shortcode `[m360_post_info]` apresenta palavras e tempo estimado; `date_format` controla a data apenas no componente.
- Candidata consolidada: `v0.7.4.0.94 — navegação sticky opaca no Elementor`; validação visual aceita no Mengão 360.
- Baseline do pacote: M360 Core `v0.7.4.0.91`, homologado pelo usuário no PEL; a 0.94 consolida também os ajustes de navegação aprovados no Mengão 360.
- Registro do aceite: correção visual da navegação sticky 0.94 aprovada; a atualização de produção não está registrada nesta consolidação.
- Dashboard unificado homologado, com funcionalidades internas acessíveis e um único item M360 no menu administrativo.
- Content Discovery & SEO homologado com saúde `healthy`, cobertura `100%`, backfill `completed` e ownership `automatic`.
- Evidência final do backfill: `2.278` publicados, `2.278` cobertos, `0` ausentes, `2.256` gerados e `17` inalterados.
- `M360 Semantic Relations 0.9.0` desativado no WordPress em 24/07/2026, sem impacto observado; permanece instalado e com tabelas preservadas para rollback durante a janela de observação.
- O renderer público continua lendo snapshots promovidos; o writer e o backfill ficam pausados pelo circuito de proteção 3 até a hospedagem estabilizar.
- Arquitetura vigente: `M360 Platform Architecture v2.2`, complementada por `ADR-0008` e `ADR-0009`.
- Linha homologada atual: `v0.7.x — M360 Publisher Platform`.
- Novas instalações iniciam em `portable-safe`; upgrades M360 existentes são reconhecidos por múltiplas evidências e preservam `legacy-compatible`.
- Perfis de runtime já gravados nunca são sobrescritos pelo hotfix.
- Homologação do upgrade concluída no Mengão 360 com política `legacy-compatible`, origem `preserved-existing-profile` e três módulos `healthy`.
- Próximo gate planejado: instalação limpa no staging do PEL sem saída pública.

## Ambiente alvo

- WordPress 6.8+
- PHP 8+
- Elementor: integração opcional; não é requisito do núcleo portátil.
- Polylang: integração recomendada para múltiplos idiomas.
- MailPoet: provider opcional da Newsletter.
- Plugin de SEO e cache: preservados por ambiente.

## Linha v0.4 consolidada

- `0.4.4.0`: M360 AdSense Ready publicado em produção.
- `0.4.4.1`: Inventory Library e Inventory Seeder.
- `0.4.4.2`: Context Renderer.
- `0.4.4.3`: Inline Ads Engine.
- `0.4.4.4`: Archive Ads Engine homologado em PT-BR e EN-US.
- `0.4.4.5`: Universal Slot Renderer e API única de renderização.
- `0.4.4.6`: correção e estabilização do CRUD de campanhas do M360 Ads Manager.

## Linha v0.5 — Plataforma Comercial

- `0.5.0`: gestão visual de slots com filtros, agrupamentos, estados e salvamento único.
- `0.5.1`: auditoria de cobertura, elegibilidade e recolhimento de slots vazios.
- `0.5.2`: componente individual e multilíngue de informações do post.
- `0.5.2.1`: recorte circular robusto do avatar e invalidação do cache dos assets.
- `0.5.2.2`: arquivo multilíngue próprio para navegação por dia, mês e ano.
- `0.5.3`: formulário de busca reutilizável, acessível e multilíngue.
- `0.5.3.1`: refinamento visual do hero com botão incorporado e melhor proporção no cabeçalho.
- `0.5.3.2`: correção da largura do widget de busca no contêiner Elementor PT-BR.
- `0.5.3.3`: Search Hero minimalista com apenas o campo e o botão incorporado.
- `0.5.4`: orquestração do cabeçalho entre campanha, AdSense, busca e recolhimento.
- `0.5.4.1`: variante sidebar do componente de últimas notícias, com controle explícito da inserção de publicidade.
- `0.5.4.2`: destaque editorial do primeiro item, títulos regulares na lista e paginação opcional.
- `0.5.4.3`: exclusão automática do artigo aberto das listas de últimas notícias.
- `0.5.5`: breadcrumb hierárquico, multilíngue, acessível, responsivo e com `BreadcrumbList`.

## Componente Últimas Notícias

Uso atual, preservado:

```text
[m360_latest_news]
```

Uso recomendado em sidebar sem anúncio interno:

```text
[m360_latest_news layout="sidebar" show_ads="false"]
[m360_latest_news layout="list" pagination="true"]
```

## Componente de entrega do cabeçalho

```text
[m360_header_orchestrator]
[m360_header_orchestrator fallback="collapse"]
```

## Componente de busca

```text
[m360_search_form variant="hero"]
[m360_search_form variant="header"]
[m360_search_form variant="compact"]
[m360_search_results]
```

Em um template Elementor de Search Results, use `[m360_search_form variant="compact"]` para o campo e `[m360_search_results]` para a listagem. O shortcode de resultados usa a consulta principal da busca, respeita o idioma ativo e mantém a paginação do Core sem duplicar o formulário.

O mesmo template Elementor Archive pode ser usado pelas rotas de categoria, tag, data e autor. Para pt-BR e en-US, publique templates Archive separados com as condições de idioma correspondentes; o Core entrega o idioma ativo ao Elementor e mantém seus controladores como fallback.

No template Archive, use `[m360_archive_results]` para renderizar os itens da rota atual. O shortcode identifica automaticamente categoria, tag, data, autor ou busca.

Widgets laterais configuráveis:

```text
[m360_categories include="Brasil,Economia,Negócios" limit="10" show_counts="false"]
[m360_archives months="12" show_counts="false"]
```

## Componente Post Info

Uso padrão:

```text
[m360_post_info]
```

Exemplo sem avatar e sem horário:

```text
[m360_post_info avatar="false" time="false"]
```

## API oficial

```php
echo m360_render_ad_slot('header-top');
```

Compatibilidade preservada:

```text
m360_ads_render_slot()
m360_ad_slot()
[m360_ad_slot id="header-top"]
[m360_ads_slot id="header-top"]
```

## Fonte do pacote

O ZIP instalável deve ser gerado a partir de `plugin/`.

```text
branch homologada → GitHub Actions → ZIP → WordPress → validação → main
```
