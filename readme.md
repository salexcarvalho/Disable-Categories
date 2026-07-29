# Disable Categories

**Version:** 1.0  
**Author:** Sergio Alexandre de Carvalho

## Description

Disable Categories é um plugin para WordPress que permite desabilitar categorias para que elas não sejam exibidas no front-end, painel administrativo e resultados de busca. O plugin oferece recursos de ações em massa, colunas de status, e filtros que garantem o controle total sobre a visibilidade das categorias.

## Features

- **Ações em Massa:** Permite desabilitar ou habilitar categorias em lote na tela de edição de categorias.
- **Coluna de Status:** Adiciona uma coluna "Status" na listagem de categorias, exibindo um ícone vermelho (desabilitado) ou verde (habilitado).
- **Edição Inline:** Insere campos personalizados nos formulários de criação e edição de categorias para definir o status de desabilitação.
- **Filtragem:** Remove categorias desabilitadas de dropdowns no admin e da API REST, evitando sua exibição em áreas indesejadas.

## Installation

1. Faça o upload da pasta do plugin para o diretório `/wp-content/plugins/` do seu site WordPress.
2. Ative o plugin através do menu **Plugins** no painel de administração.
3. Utilize as opções disponíveis na tela de categorias para habilitar ou desabilitar as categorias conforme necessário.

## Usage

- **Ações em Massa:** Na tela de edição de categorias, selecione as categorias desejadas e escolha a ação "Desabilitar Categorias" ou "Habilitar Categorias" para atualizar o status de todas elas.
- **Coluna de Status:** A coluna "Status" na listagem de categorias exibirá um ícone indicando se a categoria está desabilitada (× em vermelho) ou habilitada (✓ em verde).
- **Campos Personalizados:** Ao adicionar ou editar uma categoria, marque a opção "Desabilitar Categoria" para evitar que a categoria seja exibida no front-end, admin e resultados de busca.
- **Filtros:** O plugin remove automaticamente categorias desabilitadas dos dropdowns e da API REST, garantindo que elas não apareçam em áreas indesejadas.

## License

Distribuído sob a licença GPLv2 ou superior.
