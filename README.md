# Sistema de Gerenciamento de Tarefas Kanban

Sistema simples para organizar tarefas no estilo quadro Kanban.

## Como Instalar

1. Abra o XAMPP e inicie o Apache e MySQL

2. Acesse http://localhost/phpmyadmin

3. Crie um banco de dados chamado `gerenciamento_tarefas`

4. Importe o arquivo `database.sql` que esta na pasta do projeto

5. Acesse o sistema em: http://localhost/duncker/testee

## Como Usar

### Primeiro Acesso

1. Abra o sistema no navegador
2. Clique em "cadastrar"
3. Preencha seu nome, email e senha
4. Clique em "cadastrar"

### Fazer Login

1. Na pagina inicial clique em "login"
2. Digite seu email e senha
3. Clique em "entrar"

### Cadastrar uma Tarefa

1. Apos fazer login, clique em "nova tarefa"
2. Escreva a descricao da tarefa
3. Digite o nome do setor
4. Escolha a prioridade: baixa, media ou alta
5. Clique em "cadastrar"

### Ver suas Tarefas

1. Clique em "gerenciar tarefas"
2. Voce vera 3 colunas:
   - a fazer: tarefas que ainda nao comecaram
   - fazendo: tarefas em andamento
   - pronto: tarefas concluidas

### Mudar o Status de uma Tarefa

1. Na tarefa, clique no menu de status
2. Escolha o novo status
3. Confirme a alteracao
4. A tarefa vai aparecer na coluna correta

### Editar uma Tarefa

1. Na tarefa, clique em "editar"
2. Altere o que quiser
3. Clique em "atualizar"

### Excluir uma Tarefa

1. Na tarefa, clique em "excluir"
2. Confirme a exclusao

### Cadastrar Outro Usuario

1. Quando estiver logado, clique em "cadastrar usuario"
2. Preencha os dados do novo usuario
3. Clique em "cadastrar"

### Sair do Sistema

1. Clique no botao "sair" no canto superior direito

## Cores das Prioridades

- Verde: prioridade baixa
- Amarelo: prioridade media
- Vermelho: prioridade alta

## Observacoes

- Cada usuario so ve suas proprias tarefas
- E necessario estar logado para usar o sistema
- As senhas sao criptografadas para seguranca
