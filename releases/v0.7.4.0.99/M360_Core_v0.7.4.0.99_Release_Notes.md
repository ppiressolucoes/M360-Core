# M360 Core v0.7.4.0.99 — pacote candidato para Boa Trilha

**Status:** candidato para atualizar o BOA; validação visual ainda pendente.

## Base e escopo

- Base: M360 Core `0.7.4.0.98`, instalado e validado parcialmente pelo usuário no BOA.
- A validação da `.98` encontrou acentos vermelhos no bloco TAGs do Footer.
- Não altera conteúdo editorial, opções do Site Profile, condições Elementor, gates de runtime, módulos ou ownership da Home.
- Compatibilidade observada no BOA: WordPress `7.1.5`, PHP `8.3.37`.

## Alterações

- `m360_tag_cloud` lê as cores primária e secundária do Site Profile quando não recebe valores explícitos.
- Usa a cor secundária nos contornos e no estado hover/foco dos chips, além do sublinhado do título, tanto em superfícies claras quanto escuras.
- Mantém suporte a `primary` e `secondary` explícitos no shortcode.
- Avança o header e a constante `M360_CORE_VERSION` para `0.7.4.0.99`.
- Preserva as correções de breadcrumb, preloader e `m360_footer_menu` da `.98`.

## Artefato

- Arquivo: `m360-core-v0.7.4.0.99.zip`
- SHA-256: `23A310494D9E92253540245AA42C0A8A921F798ADD78F04A9FCB956F36C9F0C6`
- Estrutura esperada: `m360-core/m360-core.php` na raiz do ZIP.

## Validação

- Build oficial concluído; entry point, caminhos ZIP, arquivos alterados e versões do header/constante foram conferidos.
- Instalação e conferência visual no BOA pendentes.
- Após instalar, conferir Footer TAGs em desktop/mobile e limpar cache WordPress/CDN; regenerar CSS do Elementor se necessário.

Este artefato é uma candidata de atualização solicitada para o BOA, não uma
release homologada.
