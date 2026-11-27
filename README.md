# PortifolioAgroTracer

Landing page de apresentação do **AgroTracer**, a plataforma de rastreabilidade pecuária declarada e de estimativa versionada da pegada de carbono, desenvolvida pelo **Grupo Winners**.

Este repositório contém o tema WordPress **AgroTracer Official** (v3.3.0), usado como portfólio público do projeto.

- Repositório da plataforma: [GrupoWinners/AgroTracer](https://github.com/GrupoWinners/AgroTracer)

## Estrutura

```
├── style.css          # Cabeçalho do tema e design tokens
├── functions.php      # Setup do tema, enqueue de assets e constantes
├── header.php / footer.php
├── front-page.php     # Landing page (hero, funcionalidades, arquitetura, equipe)
├── index.php
└── assets/
    ├── css/agrotracer.css
    ├── js/agrotracer.js
    └── images/
```

## Como rodar localmente

1. Instale o WordPress 6.0+ com PHP 8.0+ (por exemplo, com o [LocalWP](https://localwp.com/)).
2. Copie esta pasta para `wp-content/themes/agrotracer`.
3. No painel, vá em **Aparência → Temas** e ative **AgroTracer Official**.
4. Em **Configurações → Leitura**, use uma página estática como página inicial para exibir a `front-page.php`.

## Equipe

Grupo Winners: João Vitor, Samela Maria e Nadiny Martins.
