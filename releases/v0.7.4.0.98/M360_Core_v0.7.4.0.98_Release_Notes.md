# M360 Core v0.7.4.0.98 — pacote candidato para Boa Trilha

**Status:** candidato para atualização no BOA; ainda não homologado em WordPress.

## Base e escopo

- Base instalada observada no BOA: `0.7.4.0.97`.
- Hash do ZIP-base local `.97`: `E420EBD69C53506AA916A047376E137DA987BA3C9D5C4975927DAA2B8B35F3E1`.
- Esta candidata preserva o conteúdo do pacote `.97` e inclui ajustes de CSS e navegação dependentes do Site Profile.
- Compatibilidade observada no BOA: WordPress `7.1.5`, PHP `8.3.37`.
- Não altera conteúdo editorial, opções do Site Profile, condições Elementor, gates de runtime, módulos ou ownership da Home.

## Alterações

- Breadcrumb usa `--m360-primary` e `--m360-secondary` para links, separadores, foco e estado atual.
- Os pontos do preloader usam a cor primária do Site Profile.
- `m360_footer_menu` usa os valores primário/secundário do Site Profile quando não recebe cores explícitas; a cor secundária passa a ser o acento padrão do Footer.
- Os atributos `primary`/`secondary` explícitos do shortcode continuam sendo aceitos como sobrescritas.
- A versão do plugin e `M360_CORE_VERSION` foram avançadas para `0.7.4.0.98` para invalidar caches dos assets.

## Artefato

- Arquivo: `m360-core-v0.7.4.0.98.zip`
- SHA-256: `9B44119AB229CB46BBCAA91C1F6869CE23EEACF887D48D0D7416200CE713EA04`
- Estrutura esperada: `m360-core/m360-core.php` na raiz do ZIP.

## Validação pendente

- Build local concluído com `scripts/build-plugin-package.ps1 -Version 0.7.4.0.98`; entry point, caminhos ZIP e versões do header/constante foram conferidos.
- Instalação e validação visual no BOA, incluindo breadcrumb, pontos do preloader, Footer e single post.
- Limpeza do cache WordPress/CDN e regeneração do CSS do Elementor se necessário.

O pacote é candidato de atualização solicitado para o ambiente BOA. A release
oficial e a homologação dependem do resultado da instalação e da conferência
visual nesse portal.
