# Sistema de Contatos em PHP

Sistema simples de gerenciamento de contatos desenvolvido em PHP com banco de dados MySQL, utilizando PDO e arquitetura organizada por camadas.

---

## Funcionalidades

- Listar contatos
- Cadastrar novo contato
- Editar contato
- Excluir contato
- Buscar contato por nome
- Interface com tema escuro

---

## 🛠 Tecnologias Utilizadas

- PHP 8+
- MySQL
- HTML5
- CSS3
- PDO

---

## Estrutura do Projeto

sistema-contatos 
├── config 
│   └── database.php 
├── database 
│   └── schema.sql 
├── public 
│   ├── assets 
│   │   └── style.css 
│   ├── index.php 
│   ├── create.php 
│   ├── insert.php 
│   ├── edit.php 
│   ├── update.php 
│   └── delete.php 

---

## Como Executar o Projeto


1. Clone o repositório:
git clone https://github.com/seu-usuario/sistema-contatos.git


2. Crie o banco de dados e importe:

database/schema.sql


3. Configure o arquivo:

config/database.php


4. Inicie o servidor:

php -S localhost:8000 -t public


5. Acesse:

http://localhost:8000

---

## Autor

RikelmyF 
Contato: rikelmyfellipy57@gmail.com 




