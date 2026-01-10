# Template Base - MVC Simplificado

<div align="center">

![IPPLS Logo](assets/images/logo/ippls-logo-removebg-preview.png)

**Instituto Politécnico Privado Lucrêcio dos Santos**

_Template desenvolvido como starter kit para desenvolvedores iniciantes_

[![PHP](https://img.shields.io/badge/PHP-%3E%3D7.4-777BB4?logo=php&logoColor=white)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-%3E%3D5.7-4479A1?logo=mysql&logoColor=white)](https://mysql.com)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

</div>

---

## 📑 Índice

- [Sobre o Projeto](#-sobre-o-projeto)
- [Início rápido](#-quick-start)
- [Estrutura do Projeto](#-estrutura-do-projeto)
- [Conceitos MVC](#-conceitos-mvc)
- [Funcionalidades](#-funcionalidades)
- [Desenvolvimento](#-desenvolvimento)
- [Sistema de Mensagens Flash](#sistema-de-mensagens-flash)
- [Cores e Estilos](#cores-e-estilos)
- [Criar Novas Funcionalidades](#-criar-novas-funcionalidades)
- [Solução de Problemas](#-solução-de-problemas)
- [Próximos Passos](#-próximos-passos)

---

## 🎯 Sobre o Projeto

Estrutura MVC fundamental e direta para iniciantes no desenvolvimento web. Este template inclui um **CRUD completo** funcionando, sistema de mensagens flash, validações e design responsivo com as cores oficiais do IPPLS.

### Requisitos

- **PHP** >= 7.4
- **MySQL** >= 5.7
- **Apache/Nginx** (XAMPP, WAMP ou MAMP)
- Conhecimento básico de PHP

---

## 🚀 Início rápido

### 1️⃣ Instalação dos Arquivos

Coloque os arquivos na pasta do seu servidor web:

| Servidor  | Caminho                                   |
| --------- | ----------------------------------------- |
| **XAMPP** | `C:\xampp\htdocs\template_base`           |
| **WAMP**  | `C:\wamp64\www\template_base`             |
| **MAMP**  | `/Applications/MAMP/htdocs/template_base` |

### 2️⃣ Banco de Dados

Execute o SQL abaixo no phpMyAdmin ou MySQL Workbench:

```sql
-- Template Base
CREATE DATABASE template_base CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE template_base;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email) VALUES
('Pai Grande Ngola', 'paigrandengola@ippls.edu.ao'),
('Professor Lengo Júnior', 'lengojunior@ippls.edu.ao'),
('Eng. Vanilson Manuel', 'vanilsonmanuel@ippls.edu.ao');
```

### 3️⃣ Configuração e Variáveis de Ambiente

```bash
# Criar .env automaticamente
npm run env-setup

# Ou manualmente
copy .env.example .env     # Windows
cp .env.example .env       # Linux/Mac
```

Edite `.env` com suas credenciais do MySQL:

```env
DB_HOST=localhost
DB_NAME=template_base
DB_USER=root
DB_PASS=          # Sua senha (vazio no XAMPP padrão)
```

> ⚠️ **Importante:** O arquivo `.env` está no `.gitignore` e nunca será versionado.

---

## 🔒 Segurança e Boas Práticas

### Por Que Usar .env?

✅ **Credenciais protegidas** - Não vão para o Git  
✅ **Padrão da indústria** - Usado em projetos profissionais  
✅ **Fácil configuração** - Cada dev tem suas próprias credenciais  
✅ **Preparação para mercado** - Você já aprende a forma correta

### Estrutura de Arquivos

```
.env.example    ← Commitado no Git (template com valores padrão)
.env           ← Ignorado pelo Git (suas credenciais reais)
```

### ⚠️ Se Perder o .env

```bash
# Recriar facilmente
npm run env-setup
# Ou: copy .env.example .env
```

### 4️⃣ Ambiente de Desenvolvimento

📦 Instalação

1. Instalar Node.js na sua máquina

Baixe e instale: https://nodejs.org (versão LTS recomendada)

Instale as dependências (apenas uma vez):

```bash
# Pré-requisito: Node.js LTS - https://nodejs.org
npm install
```

Inicie o servidor de desenvolvimento:

```bash
npm run dev
```

se encontrar alguma vulnerabilidades nos pacotes adicionados, execute: npm audit fix para resolver.

**Acesse:** `http://localhost:3000` ✨

O navegador abrirá automaticamente e **recarregará ao salvar qualquer arquivo** PHP, CSS ou JS!

> 💡 **Sem Node.js?** Você ainda pode acessar `localhost/template_base` diretamente, mas precisará atualizar o navegador manualmente (F5) após cada alteração.

---

✅ **Pronto!** O CRUD de usuários já está funcionando com hot reload ativo.

---

## 📁 Estrutura do Projeto

```
template_base/
├── 📄 index.php                 # Roteamento centralizado
├── 📄 favicon.ico               # Ícone do site
├── 📂 config/
│   └── database.php            # Configuração do banco
├── 📂 models/
│   └── User.php                # Model com CRUD completo
├── 📂 views/
│   └── pages/
│       └── home.php            # Página inicial
├── 📂 controllers/
│   └── HomeController.php      # Controller com mensagens flash
└── 📂 assets/
    ├── css/
    │   └── style.css           # Estilos IPPLS
    ├── js/
    │   └── main.js             # Scripts JavaScript
    └── images/
        └── logo/
            └── ippls-logo-removebg-preview.png
```

---

## 🎓 Conceitos MVC

### Fluxo de Requisição

```
┌─────────────┐
│   Usuário   │
│ (Browser)   │
└─────┬───────┘
      │
      ▼
┌─────────────────┐
│   index.php     │ ← Roteamento
│  (Router)       │
└─────┬───────────┘
      │
      ▼
┌─────────────────┐
│   Controller    │ ← Lógica + Sessões
│  (Processa)     │
└─────┬───────────┘
      │
      ▼
┌─────────────────┐
│     Model       │ ← Dados (CRUD)
│   (Database)    │
└─────┬───────────┘
      │
      ▼
┌─────────────────┐
│      View       │ ← Apresentação
│     (HTML)      │
└─────────────────┘
```

### Componentes

| Componente     | Responsabilidade                   | Exemplo                                   |
| -------------- | ---------------------------------- | ----------------------------------------- |
| **Model**      | Gerencia dados e lógica de negócio | `User.php` com métodos CRUD               |
| **View**       | Apresentação (HTML + PHP)          | `home.php` exibe lista de usuários        |
| **Controller** | Intermediário entre Model e View   | `HomeController.php` processa requisições |
| **Router**     | Gerencia rotas da aplicação        | `index.php` direciona para controllers    |

---

## ✨ Funcionalidades

### CRUD Completo de Usuários

- ✅ **Create** - Criar novos usuários
- ✅ **Read** - Listar todos os usuários
- ✅ **Update** - Editar usuários existentes
- ✅ **Delete** - Deletar usuários

### Recursos Incluídos

- ✅ Validação de formulários com feedback
- ✅ Mensagens flash persistentes (sessões)
- ✅ Redirecionamento PRG (Post-Redirect-Get)
- ✅ Interface responsiva
- ✅ Prevenção XSS e SQL Injection
- ✅ Design com cores oficiais IPPLS

---

## 💻 Desenvolvimento

### Detalhes do Hot Reload

Quando você roda `npm run dev`, o Browser-Sync cria um proxy do seu servidor Apache e monitora alterações nos arquivos.

#### Arquivos Monitorados

O Browser-Sync atualiza automaticamente quando você salva:

- `**/*.php` (models, views, controllers)
- `**/*.html`
- `assets/css/**/*.css`
- `assets/js/**/*.js`

#### Configuração Personalizada

Ajuste o proxy em `package.json` se seu projeto estiver em subpasta diferente:

```json
"dev": "browser-sync start --proxy 'localhost/SEU-PROJETO' --files '**/*.php' ..."
```

#### Problemas Comuns

| Problema                | Solução                                                                     |
| ----------------------- | --------------------------------------------------------------------------- |
| `Cannot GET /`          | Verifique a URL do proxy em `package.json`                                  |
| Navegador não recarrega | Confirme que salvou (Ctrl+S) e que o arquivo está na lista de monitoramento |
| Porta 3000 em uso       | Adicione `--port 3001` ao script `dev`                                      |
| XAMPP não conecta       | Certifique-se que Apache está rodando                                       |

**Parar o servidor:** Pressione `Ctrl + C` no terminal.

#### Dicas

- ✅ **Sempre use** `localhost:3000` durante desenvolvimento
- ✅ Mantenha XAMPP/Apache rodando (Browser-Sync faz proxy dele)
- ✅ Salve os arquivos (Ctrl+S) para ver mudanças instantâneas
- ✅ O navegador abrirá automaticamente ao rodar `npm run dev`
- 🚀 **Produtividade:** Trabalhe em múltiplos dispositivos sincronizados

---

### Sistema de Mensagens Flash

Mensagens que persistem entre redirecionamentos usando sessões PHP.

#### Como Funciona

```php
// 1. Controller armazena mensagem
$this->setMessage('Usuário criado com sucesso!', 'success');
header('Location: ?');
exit;

// 2. View verifica e exibe
<?php if (isset($controller) && $controller->hasMessage()): ?>
    <div class="alert alert-<?= $controller->getMessageType() ?>">
        <?= htmlspecialchars($controller->getMessage()) ?>
    </div>
    <?php $controller->clearMessage(); ?>
<?php endif; ?>
```

#### Métodos Disponíveis

```php
// Armazenar (privado - só no controller)
$this->setMessage('Texto', 'success'); // ou 'error'

// Verificar existência
$controller->hasMessage(); // true/false

// Recuperar (não limpa)
$controller->getMessage(); // string
$controller->getMessageType(); // 'success' ou 'error'

// Limpar da sessão
$controller->clearMessage();
```

#### Padrão PRG (Post-Redirect-Get)

```php
// ✅ Correto
if ($this->model->create($data)) {
    $this->setMessage('Criado com sucesso!', 'success');
    header('Location: ?page=sua-pagina');
    exit; // Importante!
}

// ❌ Errado (mensagem se perde no refresh)
if ($this->model->create($data)) {
    $this->message = 'Criado!';
}
```

---

### Cores e Estilos

O template usa as cores oficiais do IPPLS:

```css
/* Cores Principais */
--ippls-blue-dark: #07183b; /* Azul Escuro Principal */
--ippls-blue-medium: #4a8fc4; /* Azul Médio */
--ippls-red: #c1272d; /* Vermelho IPPLS */
--ippls-gold: #f4b41a; /* Dourado Principal */
--ippls-gold-dark: #d69e0e; /* Dourado Escuro */

/* Escala de Cinzas */
--gray-900: #0c2248; /* Fundo escuro */
--gray-800: #1a2f52; /* Cards e headers */
--gray-700: #2d4464; /* Bordas */
--gray-400: #a0a0a0; /* Texto secundário */
--gray-50: #f9f9f9; /* Texto claro */
```

**Uso:** Utilize essas variáveis CSS para manter consistência visual.

---

## 🛠️ Criar Novas Funcionalidades

### Guia Rápido

1. **Model** → Crie em `models/NomeModel.php`
2. **Controller** → Crie em `controllers/NomeController.php`
3. **View** → Crie em `views/pages/nome.php`
4. **Rota** → Adicione em `index.php`

### Exemplo: Sistema de Produtos

#### 1. Criar Tabela

```sql
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### 2. Model (`models/Product.php`)

```php
<?php
class Product {
    private $db;

    public function __construct() {
        $this->db = getConnection();
    }

    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO products (name, price) VALUES (?, ?)"
        );
        return $stmt->execute([
            htmlspecialchars($data['name']),
            floatval($data['price'])
        ]);
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM products ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare(
            "UPDATE products SET name = ?, price = ? WHERE id = ?"
        );
        return $stmt->execute([
            htmlspecialchars($data['name']),
            floatval($data['price']),
            $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
```

#### 3. Controller (`controllers/ProductController.php`)

```php
<?php
require_once 'models/Product.php';

class ProductController {
    private $productModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->productModel = new Product();
    }

    public function index() {
        $products = $this->productModel->getAll();
        $controller = $this;
        require __DIR__ . '/../views/pages/products.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $price = floatval($_POST['price'] ?? 0);

            if (empty($name) || $price <= 0) {
                $this->setMessage('Preencha todos os campos.', 'error');
            } else {
                if ($this->productModel->create(['name' => $name, 'price' => $price])) {
                    $this->setMessage('Produto criado com sucesso!', 'success');
                    header('Location: ?page=products');
                    exit;
                } else {
                    $this->setMessage('Erro ao criar produto.', 'error');
                }
            }
        }
        $this->index();
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $price = floatval($_POST['price'] ?? 0);

            if (empty($name) || $price <= 0) {
                $this->setMessage('Preencha todos os campos.', 'error');
            } else {
                if ($this->productModel->update($id, ['name' => $name, 'price' => $price])) {
                    $this->setMessage('Produto atualizado!', 'success');
                    header('Location: ?page=products');
                    exit;
                } else {
                    $this->setMessage('Erro ao atualizar.', 'error');
                }
            }
        }
        $this->index();
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            if ($id > 0 && $this->productModel->delete($id)) {
                $this->setMessage('Produto deletado!', 'success');
                header('Location: ?page=products');
                exit;
            } else {
                $this->setMessage('Erro ao deletar.', 'error');
            }
        }
        $this->index();
    }

    // Sistema de Mensagens Flash
    private function setMessage($message, $type) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }

    public function hasMessage() {
        return isset($_SESSION['flash_message']);
    }

    public function getMessage() {
        return $_SESSION['flash_message'] ?? '';
    }

    public function getMessageType() {
        return $_SESSION['flash_type'] ?? '';
    }

    public function clearMessage() {
        unset($_SESSION['flash_message'], $_SESSION['flash_type']);
    }

    public function getProductById($id) {
        return $this->productModel->getById($id);
    }
}
```

#### 4. View (`views/pages/products.php`)

Use a estrutura do `home.php` como base. Elementos essenciais:

```php
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Produtos - IPPLS</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Header -->
    <header class="page-header">
        <div class="page-header-content">
            <img src="assets/images/logo/ippls-logo-removebg-preview.png"
                 alt="IPPLS" class="page-header-logo">
            <div class="page-header-text">
                <h1>Gestão de Produtos</h1>
                <p>IPPLS - Template Base MVC</p>
            </div>
        </div>
    </header>

    <div class="main-container">
        <!-- Mensagens Flash -->
        <?php if (isset($controller) && $controller->hasMessage()): ?>
            <div class="alert alert-<?= $controller->getMessageType() ?>">
                <?= htmlspecialchars($controller->getMessage()) ?>
            </div>
            <?php $controller->clearMessage(); ?>
        <?php endif; ?>

        <!-- Formulário -->
        <div class="card">
            <form method="POST" action="?page=products&action=<?= isset($_GET['edit']) ? 'update' : 'create' ?>">
                <!-- Campos do formulário -->
                <input type="text" name="name" required>
                <input type="number" name="price" step="0.01" required>
                <button type="submit">SALVAR</button>
            </form>
        </div>

        <!-- Lista -->
        <div class="card">
            <table class="data-table">
                <!-- Tabela de produtos -->
            </table>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <!-- Conteúdo do footer -->
    </div>
</body>
</html>
```

#### 5. CSS para Header de Página

Adicione em `assets/css/style.css` **antes dos estilos do footer**:

```css
/* ============================================
   HEADER DE PÁGINAS INTERNAS
   ============================================ */

.page-header {
  background: var(--gray-900);
  color: white;
  padding: 2rem 1rem;
  text-align: center;
  border-bottom: 3px solid var(--ippls-gold);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}

@media (min-width: 768px) {
  .page-header {
    padding: 3rem 1.5rem;
  }
}

.page-header-content {
  max-width: 1400px;
  margin: 0 auto;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

@media (min-width: 768px) {
  .page-header-content {
    flex-direction: row;
    justify-content: space-between;
    text-align: left;
  }
}

.page-header-logo {
  height: 60px;
  width: auto;
  filter: drop-shadow(0 4px 8px rgba(255, 255, 255, 0.3));
  transition: transform 0.3s ease;
}

@media (min-width: 768px) {
  .page-header-logo {
    height: 80px;
  }
}

.page-header-logo:hover {
  transform: scale(1.05);
}

.page-header-text h1 {
  font-size: 1.75rem;
  font-weight: 700;
  margin: 0;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

@media (min-width: 768px) {
  .page-header-text h1 {
    font-size: 2.25rem;
  }
}

.page-header-text p {
  margin: 0.5rem 0 0 0;
  font-size: 0.875rem;
  color: var(--gray-400);
}

@media (min-width: 768px) {
  .page-header-text p {
    font-size: 1rem;
  }
}
```

#### 6. Adicionar Rota (`index.php`)

```php
<?php
require_once 'config/database.php';

$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// Roteamento
switch ($page) {
    case 'home':
        require_once 'controllers/HomeController.php';
        $controller = new HomeController();
        break;

    case 'products':  // ✅ Nova rota
        require_once 'controllers/ProductController.php';
        $controller = new ProductController();
        break;

    default:
        http_response_code(404);
        echo "404 - Página não encontrada";
        exit;
}

// Executar ação
switch ($action) {
    case 'create':
        $controller->create();
        break;
    case 'update':
        $controller->update();
        break;
    case 'delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}
```

#### 7. Acessar

Com o servidor de desenvolvimento rodando (`npm run dev`):

- **Home**: `http://localhost:3000`
- **Produtos**: `http://localhost:3000?page=products`

As mudanças aparecerão automaticamente no navegador! 🚀

---

## 🐛 Solução de Problemas

### Mensagens Flash não aparecem

**Causa:** Sessão não iniciada ou mensagem não limpa.

**Solução:**

```php
// 1. Iniciar sessão no controller
public function __construct() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// 2. Verificar antes de exibir
<?php if (isset($controller) && $controller->hasMessage()): ?>
    <!-- exibir mensagem -->
    <?php $controller->clearMessage(); ?>
<?php endif; ?>
```

---

### Páginas não carregam

**Causa:** Uso de `return` ao invés de `require`.

**Solução:**

```php
// ✅ Correto
public function index() {
    $data = $this->model->getAll();
    $controller = $this;
    require __DIR__ . '/../views/pages/suapagina.php';
}

// ❌ Errado
public function index() {
    return __DIR__ . '/../views/pages/suapagina.php';
}
```

---

### Edição não funciona

**Causa:** Formulário sem campo ID ou action incorreta.

**Solução:**

```php
// 1. Campo hidden com ID
<input type="hidden" name="id" value="<?= $item['id'] ?>">

// 2. Action correto
<form method="POST" action="?page=products&action=update">

// 3. Botão cancelar
<a href="?page=products" class="btn btn-secondary">CANCELAR</a>
```

---

### Hot Reload não funciona

**Causa:** Proxy incorreto ou XAMPP não está rodando.

**Solução:**

1. Verifique se o XAMPP/Apache está rodando
2. Ajuste o proxy em `package.json`:
   ```json
   "dev": "browser-sync start --proxy 'localhost/SEU-PROJETO' ..."
   ```
3. Use sempre `localhost:3000` (proxy) para desenvolvimento

---

## 💡 Dicas e Boas Práticas

### Fluxo de Trabalho

```bash
# 1. Inicie o servidor de desenvolvimento
npm run dev

# 2. Trabalhe nos arquivos
# O navegador atualiza automaticamente!

# 3. Para parar (quando terminar)
# Ctrl + C no terminal
```

### Segurança

```php
// ✅ Sempre
htmlspecialchars($data);           // Previne XSS
$stmt->execute([$param]);          // Previne SQL Injection
session_start();                   // Inicia sessões
filter_var($email, FILTER_VALIDATE_EMAIL); // Valida dados
```

### Organização

- 📁 Views em `views/pages/`
- 🔄 Mantenha estrutura MVC clara
- 🎨 Use variáveis CSS do IPPLS
- 📝 Comente código complexo

### Padrão PRG

**Sempre** redirecione após POST:

```php
if ($this->model->create($data)) {
    $this->setMessage('Sucesso!', 'success');
    header('Location: ?page=sua-pagina');
    exit; // Essencial!
}
```

### Roteamento Centralizado

- ✅ **index.php** gerencia TODAS as rotas
- ✅ Controllers NÃO têm roteamento interno
- ✅ Use `header('Location: ?page=nome')` após POST
- ✅ Use `require` para carregar views

---

## 📚 Próximos Passos

### Iniciante

- [ ] Adicionar mais modelos (Product, Category)
- [ ] Implementar paginação nas listagens
- [ ] Adicionar campo de busca

### Intermediário

- [ ] Sistema de autenticação (login/logout)
- [ ] Validações mais robustas
- [ ] Upload de arquivos/imagens

### Avançado

- [ ] Sistema de permissões (roles)
- [ ] API REST
- [ ] Testes automatizados

---

## 📞 Suporte

**IPPLS - Instituto Politécnico Privado Lucrêcio dos Santos**

- 📧 Email: ippls.dev@outlook.co.ao
- 🌐 Website: www.ippls.co.ao
- 📍 Localização: Luanda, Angola

---

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

---

<div align="center">

**Desenvolvido com ❤️ para estudantes do IPPLS**

_Template Base MVC • v1.0.0 • 2025_

**Aprenda criando! 🚀**

</div>
