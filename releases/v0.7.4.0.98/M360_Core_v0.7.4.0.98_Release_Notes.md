# M360 Core v0.7.4.0.98 — pacote candidato para Boa Trilha

**Status:** instalado e validado parcialmente no BOA pelo usuário em 2026-12-07; TAGs do Footer ainda não usam a cor secundária.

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

- O usuário confirmou a instalação/validação da `.98`; a captura mostrou que o `m360_tag_cloud` ainda exibe acentos vermelhos no Footer.
- A correção do tag cloud foi preparada na candidata `0.7.4.0.99`.
- Homologação da `.98` permanece incompleta; usar o pacote `.99` para validar tags, breadcrumb, preloader, Footer e single post.

O pacote é candidato de atualização solicitado para o ambiente BOA. A release
oficial e a homologação dependem do resultado da instalação e da conferência
visual nesse portal.
