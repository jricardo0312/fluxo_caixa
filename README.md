# 💰 Fluxo de Caixa - Sistema de Gestão Financeira

Este projeto foi desenvolvido com o auxílio da **DeepSeek AI** e **ChatGPT AI**
para solução de problemas técnicos, debugging e implementação de funcionalidades específicas.
**Não deve ser utilizado em produção**, ainda apresenta bugs e fragilidades de segurança. 

### Ferramentas Utilizadas
- **Laravel 12.x** - Framework PHP
- **Bootstrap 5.x** - Framework CSS  
- **MySQL 8.x** - Banco de dados
- **DeepSeek AI** e **ChatGPT AI** - Assistentes de desenvolvimento. 

![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-7952B3?style=for-the-badge&logo=bootstrap)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=for-the-badge&logo=mysql)

Um sistema completo de gestão financeira pessoal desenvolvido em Laravel 12.x para controle de receitas, despesas e categorias.

## 📋 Índice

- [Funcionalidades](#-funcionalidades)
- [Tecnologias](#-tecnologias)
- [Pré-requisitos](#-pré-requisitos)
- [Instalação](#-instalação)
- [Configuração](#-configuração)
- [Uso](#-uso)
- [Estrutura do Projeto](#-estrutura-do-projeto)
- [API Endpoints](#-api-endpoints)
- [Desenvolvimento](#-desenvolvimento)
- [Contribuição](#-contribuição)
- [Licença](#-licença)

## ✨ Funcionalidades

### 📊 Dashboard
- **Visão geral** do saldo atual
- **Métricas mensais** de receitas e despesas
- **Gráficos** e estatísticas financeiras
- **Últimas transações** realizadas

### 💳 Gestão de Transações
- **Cadastro** de receitas e despesas
- **Edição** e **exclusão** de transações
- **Filtros** por data, categoria e tipo
- **Categorização** automática

### 🏷️ Gestão de Categorias
- **CRUD completo** de categorias
- **Categorias por tipo** (receita/despesa)
- **Validação** de integridade
- **Estatísticas** por categoria

### 🔐 Autenticação
- **Sistema de login** seguro
- **Proteção de rotas**
- **Dados segregados** por usuário

## 🛠️ Tecnologias

- **Backend:** Laravel 12.x
- **Frontend:** Bootstrap 5.x, Vite
- **Database:** MySQL 8.x
- **Autenticação:** Laravel Auth
- **Icons:** Bootstrap Icons

## 📦 Pré-requisitos

- PHP 8.2 ou superior
- Composer 2.x
- MySQL 8.x
- Node.js 18.x ou superior
- NPM ou Yarn

## 🚀 Instalação

### 1. Clone o repositório
```bash
git clone https://github.com/jricardo0312/fluxo_caixa.git
cd fluxo_caixa
```

### 2. Instale as dependências do PHP
```bash
composer install
```

### 3. Instale as dependências do JavaScript
```bash
npm install
```

### 4. Configure o ambiente
```bash
cp .env.example .env
```

Edite o arquivo `.env` com suas configurações:
```env
APP_NAME="Fluxo de Caixa"
APP_ENV=local
APP_KEY=

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fluxo_caixa
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

### 5. Gere a chave da aplicação
```bash
php artisan key:generate
```

### 6. Execute as migrations
```bash
php artisan migrate
```

### 7. Popule o banco com dados de exemplo
```bash
php artisan db:seed
```

### 8. Compile os assets
```bash
npm run build
```

### 9. Inicie o servidor
```bash
php artisan serve
```

Acesse: http://localhost:8000

## ⚙️ Configuração

### Credenciais Padrão
Após executar o seeder, use:
- **Email:** `admin@fluxocaixa.com`
- **Senha:** `senha123`

### Configurações Adicionais

#### Permissões de Storage
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

#### Otimização (Opcional)
```bash
php artisan optimize
php artisan config:cache
php artisan route:cache
```

## 💻 Uso

### 📊 Dashboard
Acesse o dashboard para ter uma visão geral das suas finanças:
- Saldo atual
- Receitas e despesas do mês
- Gráficos de desempenho
- Últimas transações

### ➕ Adicionar Transação
1. Navegue até **Transações**
2. Clique em **Nova Transação**
3. Preencha os dados:
   - Descrição
   - Valor
   - Tipo (Receita/Despesa)
   - Data
   - Categoria (opcional)

### 🏷️ Gerenciar Categorias
1. Acesse **Categorias**
2. Crie categorias para organizar suas transações
3. Atribua tipo (Receita/Despesa)

## 📁 Estrutura do Projeto

```
fluxo_caixa/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── DashboardController.php
│   │       ├── CategoryController.php
│   │       └── TransactionController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Category.php
│   │   └── Transaction.php
│   └── Providers/
├── database/
│   ├── migrations/
│   │   ├── create_categories_table.php
│   │   └── create_transactions_table.php
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── components/
│   │   ├── categories/
│   │   ├── transactions/
│   │   ├── dashboard.blade.php
│   │   └── auth/
│   └── css/
├── routes/
│   └── web.php
└── public/
```

## 🔌 API Endpoints

### Autenticação
- `POST /login` - Efetuar login
- `POST /logout` - Efetuar logout

### Transações
- `GET /transactions` - Listar transações
- `POST /transactions` - Criar transação
- `GET /transactions/{id}` - Mostrar transação
- `PUT /transactions/{id}` - Atualizar transação
- `DELETE /transactions/{id}` - Excluir transação

### Categorias
- `GET /categories` - Listar categorias
- `POST /categories` - Criar categoria
- `GET /categories/{id}` - Mostrar categoria
- `PUT /categories/{id}` - Atualizar categoria
- `DELETE /categories/{id}` - Excluir categoria

## 🛠️ Desenvolvimento

### Modo Desenvolvimento
```bash
# Compilar assets em tempo real
npm run dev

# Servidor de desenvolvimento
php artisan serve
```

### Comandos Úteis
```bash
# Limpar cache
php artisan optimize:clear

# Criar novo controller
php artisan make:controller NomeController

# Criar nova migration
php artisan make:migration create_nome_table

# Executar testes
php artisan test
```

### Estrutura do Banco de Dados

#### Tabela: categories
```sql
id - BIGINT (Primary Key)
name - VARCHAR(255)
type - ENUM('revenue', 'expense')
user_id - BIGINT (Foreign Key)
created_at - TIMESTAMP
updated_at - TIMESTAMP
```

#### Tabela: transactions
```sql
id - BIGINT (Primary Key)
description - TEXT
amount - DECIMAL(10,2)
type - ENUM('revenue', 'expense')
date - DATE
category_id - BIGINT (Foreign Key, nullable)
user_id - BIGINT (Foreign Key)
created_at - TIMESTAMP
updated_at - TIMESTAMP
```

## 🤝 Contribuição

Contribuições são bem-vindas! Siga os passos:

1. Fork o projeto
2. Crie uma branch para sua feature (`git checkout -b feature/AmazingFeature`)
3. Commit suas mudanças (`git commit -m 'Add some AmazingFeature'`)
4. Push para a branch (`git push origin feature/AmazingFeature`)
5. Abra um Pull Request

### Padrões de Código
- Siga os [PSR standards](https://www.php-fig.org/psr/)
- Use commits semânticos
- Mantenha a documentação atualizada

## 📝 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para detalhes.

## 👥 Autores

- **J. Ricardo** - [jricardo0312](https://github.com/jricardo0312)

## 🙏 Agradecimentos

- Equipe do Laravel
- Comunidade Bootstrap
- Todos os contribuidores

---

## 📞 Suporte

Se encontrar algum problema ou tiver dúvidas:

1. Verifique a [documentação](#-uso)
2. Procure em [Issues](https://github.com/jricardo0312/fluxo_caixa/issues)
3. Crie uma nova issue se necessário

## 🔄 Atualizações Futuras

- [ ] Relatórios PDF
- [ ] Gráficos avançados
- [ ] Metas financeiras
- [ ] Importação/exportação de dados
- [ ] API REST completa
- [ ] App mobile

---

**Desenvolvido com ❤️ usando Laravel e Bootstrap**

--- 

<div align="center">

### ⭐️ Não esqueça de dar uma estrela no repositório se este projeto te ajudou!

</div>
