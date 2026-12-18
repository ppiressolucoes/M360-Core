# M360 Core v0.7.4.0.100 — Correção de Últimas Notícias

## Consolidação

- Base de equalização: pacote `m360-core-v0.7.4.0.99.zip` fornecido pelo usuário (SHA-256 `23A310494D9E92253540245AA42C0A8A921F798ADD78F04A9FCB956F36C9F0C6`).
- Candidata consolidada: `m360-core-v0.7.4.0.100.zip` (SHA-256 `35C8EDA2D349123A592AD11B9DC764EA893A74D3A1B2AFFB19A13D18A077618E`).

## Correção

O renderizador de `[m360_latest_news]` percorre os posts da consulta usando cada objeto `WP_Post` explicitamente para título, permalink, thumbnail, categoria e data. Isso evita que os itens herdem o contexto global da página onde o componente está inserido.

## Validação registrada

Em 11/12/2026, o usuário confirmou que a anomalia foi resolvida em produção no PEL. A evidência visual mostra itens distintos com miniaturas, categorias, títulos e horários coerentes. A versão ativa não está visível na captura.

## Escopo da release

A release também consolida o restante da base do pacote v0.7.4.0.99, incluindo ajustes de navegação e preloader. Esta atualização do repositório registra a correção e a evidência de produção; ela não executa implantação no WordPress.
