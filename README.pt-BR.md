# Qualidade & ISO / Laravel

[Read in English](./README.md)

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](./LICENSE) ![Free](https://img.shields.io/badge/price-free-brightgreen)

Sistema de gestão da qualidade (ISO 9001) em Laravel 11 + Tailwind: site público com política, certificações e um canal para reportar problema (com anonimato); SGQ com não conformidades cujo status sai do próprio preenchimento — registro, causa em cinco porquês e Ishikawa, plano de ação e verificação de eficácia, que só libera depois de todas as ações concluídas. Auditorias com checklist por requisito, onde cada item não conforme gera a NC vinculada; documentos controlados com versão, aprovação e revisão vencendo; indicadores que respeitam a direção da meta; e matriz de treinamento por cargo com validade. i18n pt-BR/en/es, PWA, dark mode.

## Destaques

- NC com causa, ação e verificação de eficácia
- Auditoria cujo achado vira NC vinculada
- Documentos controlados com versão e revisão
- Indicadores com direção da meta
- i18n pt-BR/en/es, PWA, dark mode

## Telas em destaque

- Não conformidade: Causa, ações e eficácia
- Auditoria: Checklist por requisito
- Documentos: Versão e revisão
- Indicadores: Meta e tendência

## Stack

- Laravel 11
- PHP 8.2+
- Blade
- Alpine.js
- Tailwind CSS v4
- ApexCharts
- Vite

## Requisitos

- PHP 8.2 ou mais novo, com Composer
- Node.js 20 ou mais novo, com npm

## Como rodar

```bash
composer install
cp .env.example .env
php artisan key:generate
npm install
npm run build
php artisan serve
```

Não precisa de banco de dados: os dados de exemplo ficam em classes PHP e o login é simulado por middleware.

Durante o desenvolvimento, use `npm run dev` no lugar de `npm run build` para ter hot reload dos assets.

Conta de demonstração:

- `qualidade@conforme.com` / `demo123`

## Estrutura do projeto

```
app/
├── Http/  Controllers, Middleware
├── Models/
├── Providers/
├── Support/
resources/  css/, js/, views/
routes/  console.php, web.php
```

## Outras tecnologias

Este template também existe em outras 4 tecnologias, com as mesmas telas e a mesma identidade visual. Todas são gratuitas:

- React 19: https://github.com/danilo62x/quality-react
- Vue 3: https://github.com/danilo62x/quality-vue3
- Angular 19: https://github.com/danilo62x/quality-angular
- HTML estático: https://github.com/danilo62x/quality-html

Mais templates gratuitos (painéis admin, sistemas por segmento e apps Flutter): https://github.com/danilo62x?tab=repositories

## Licença

[MIT](./LICENSE), copyright 2026 Danilo Quinelato.
