# Sistema de Gerenciamento de Tarefas Kanban

Sistema web para gerenciamento de tarefas no formato Kanban desenvolvido em PHP com MySQL.

## Funcionalidades

- Cadastro de usuarios com senha criptografada
- Sistema de login e sessao
- Cadastro de tarefas vinculadas ao usuario
- Gerenciamento de tarefas em quadro Kanban com 3 colunas
- Edicao e exclusao de tarefas
- Alteracao de status das tarefas
- Sistema de prioridades
- Integracao com API externa para exibicao de frases

## Tecnologias Utilizadas

- PHP
- MySQL com PDO
- HTML5
- CSS3
- API Advice Slip

## Requisitos

- XAMPP instalado
- PHP 7.4 ou superior
- MySQL 5.7 ou superior
- Extensao cURL habilitada no PHP

## Instalacao

1. Clone ou copie os arquivos para a pasta htdocs do XAMPP:
```
c:\xampp\htdocs\duncker\testee
```

2. Inicie o Apache e MySQL no painel do XAMPP

3. Acesse o phpMyAdmin em http://localhost/phpmyadmin

4. Importe o arquivo database.sql ou execute o script SQL:
```sql
CREATE DATABASE IF NOT EXISTS gerenciamento_tarefas;
USE gerenciamento_tarefas;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    idusuario INT NOT NULL,
    descricao TEXT NOT NULL,
    setor VARCHAR(100) NOT NULL,
    prioridade ENUM('baixa', 'media', 'alta') NOT NULL,
    status ENUM('afazer', 'fazendo', 'pronto') DEFAULT 'afazer' NOT NULL,
    datacadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (idusuario) REFERENCES usuarios(id) ON DELETE CASCADE
);
```

5. Acesse o sistema em:
```
http://localhost/duncker/testee
```

## Estrutura do Projeto

```
testee/
├── config/
│   └── conexao.php          # Configuracao do banco de dados
├── pages/
│   ├── cadastrousuario.php  # Tela de cadastro de usuario
│   ├── login.php            # Tela de login
│   ├── logout.php           # Script de logout
│   ├── cadastrotarefa.php   # Tela de cadastro e edicao de tarefas
│   └── gerenciamento.php    # Tela principal do Kanban
├── styles/
│   └── estilo.css           # Estilos do sistema
├── assets/                  # Pasta para imagens
├── database.sql             # Script de criacao do banco
├── index.php                # Pagina inicial
└── README.md                # Documentacao
```

## Uso do Sistema

### 1. Primeiro Acesso - Cadastro de Usuario

- Acesse a pagina inicial
- Clique em "Cadastrar"
- Preencha nome, email e senha
- O email deve ser unico e valido
- A senha e criptografada automaticamente
- Apos cadastrar, faca o login

### 2. Login

- Na pagina inicial clique em "Login"
- Informe email e senha cadastrados
- Apos login sera redirecionado para o gerenciamento de tarefas

### 3. Dashboard e Navegacao

Apos o login, o usuario tem acesso a um menu de navegacao com:
- Nova Tarefa: cadastrar novas tarefas
- Gerenciar Tarefas: visualizar e gerenciar o quadro Kanban
- Cadastrar Usuario: permite que usuarios logados cadastrem novos usuarios
- Sair: encerrar a sessao

### 4. Cadastro de Tarefas

- No menu, clique em "Nova Tarefa"
- Preencha descricao, setor e prioridade
- A tarefa sera criada com status "A Fazer"
- Todos os campos sao obrigatorios
- Apos cadastrar, a tarefa aparecera no gerenciamento

### 5. Gerenciamento de Tarefas (Quadro Kanban)

- No menu, clique em "Gerenciar Tarefas"
- Visualize suas tarefas organizadas em 3 colunas
- A Fazer: tarefas pendentes
- Fazendo: tarefas em andamento
- Pronto: tarefas concluidas

#### Acoes Disponiveis:

- Alterar status: use o dropdown na tarefa e confirme
- Editar: clique no botao "Editar" para modificar a tarefa
- Excluir: clique no botao "Excluir" e confirme a exclusao

### 6. Cadastro de Novos Usuarios (Usuario Logado)

- Usuario logado pode cadastrar outros usuarios
- No menu de navegacao, clique em "Cadastrar Usuario"
- Preencha nome, email e senha do novo usuario
- Util para adicionar membros da equipe ao sistema

### 7. Sistema de Prioridades

As tarefas tem indicador visual por prioridade:
- Baixa: borda verde
- Media: borda amarela
- Alta: borda vermelha

### 8. Integracao com API

A pagina inicial exibe uma frase motivacional obtida da API Advice Slip, demonstrando integracao com servico externo.

## Navegacao do Sistema

### Usuario Nao Logado:
- Pagina inicial com opcoes: Login e Cadastrar
- Pode se cadastrar para criar conta
- Pode fazer login com credenciais existentes

### Usuario Logado:
- Menu de navegacao sempre visivel nas telas internas
- Opcoes: Nova Tarefa, Gerenciar Tarefas, Cadastrar Usuario
- Informacoes do usuario e botao Sair no topo
- Cada tela indica qual opcao esta ativa

## Controle de Sessao

- Apenas usuarios logados acessam as telas internas
- Cada usuario visualiza apenas suas proprias tarefas
- Sessao permanece ativa durante o uso
- Use "Sair" no menu para encerrar a sessao
- Usuario logado pode cadastrar novos usuarios no sistema

## Seguranca

- Senhas armazenadas com hash usando password_hash
- Validacao de email no cadastro
- Protecao contra SQL Injection usando PDO com prepared statements
- Controle de sessao para acesso as paginas
- Validacao de propriedade das tarefas

## Configuracao do Banco

O arquivo config/conexao.php usa as credenciais:
- Host: localhost
- Database: gerenciamento_tarefas
- Usuario: root
- Senha: root

Se necessario, altere as credenciais no arquivo.

## API Utilizada

O sistema consome a API Advice Slip para exibir frases aleatorias:
- URL: https://api.adviceslip.com/advice
- Metodo: GET
- Retorno: JSON com frase em ingles
- Exibicao: pagina inicial do sistema

## Observacoes

- Sistema desenvolvido para ambiente de desenvolvimento XAMPP
- Nao usar em producao sem ajustes de seguranca adicionais
- CSS simplificado com cores solidas
- Codigo sem comentarios conforme solicitado
- Todas as divs e classes em portugues minusculo

## Creditos

Desenvolvido como projeto de gerenciamento de tarefas para industria alimenticia.
