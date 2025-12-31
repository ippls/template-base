# Template Base - MVC Simplificado

Estrutura MVC fundamental e direta para iniciantes no desenvolvimento web.

## 🏫 IPPLS
**Instituto Politécnico Privado Lucrêcio dos Santos**

Template desenvolvido para o curso de Gestão de Redes e Sistemas Informáticos.

## 📋 Requisitos

- PHP >= 7.4
- MySQL >= 5.7
- Apache/Nginx
- Conhecimento básico de PHP

## 🚀 Instalação

### 1. Configurar Servidor Local

Coloque os arquivos na pasta do seu servidor web:
- **XAMPP**: `C:\xampp\htdocs\meu-projeto`
- **WAMP**: `C:\wamp64\www\meu-projeto`
- **MAMP**: `/Applications/MAMP/htdocs/meu-projeto`

### 2. Criar Banco de Dados
```sql
CREATE DATABASE meu_projeto_base CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE meu_projeto_base;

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

### 3. Configurar Conexão

Edite `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'meu_projeto_base');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 4. Acessar Aplicação
```
http://localhost/meu-projeto
```

## 📁 Estrutura do Projeto
```
projeto_base/
├── index.php                    # Ponto de entrada e roteamento centralizado
├── favicon.ico                  # Ícone do site
├── config/
│   └── database.php            # Configuração do banco de dados
├── models/
│   └── User.php                # Model com CRUD completo
├── views/
│   └── pages/                  # 📁 Diretório para suas páginas
│       └── home.php            # Página inicial com CRUD funcional
├── controllers/
│   └── HomeController.php      # Controller com ações CRUD e mensagens flash
└── assets/
    ├── css/
    │   └── style.css           # Estilos com cores IPPLS
    ├── js/
    │   └── main.js             # Scripts JavaScript
    └── images/
        └── logo/
            └── ippls-logo-removebg-preview.png
```

## 🎯 Conceitos Aprendidos

- **Model**: Gerencia os dados e a lógica de negócio (CRUD completo)
- **View**: Responsável pela apresentação (HTML + PHP)
- **Controller**: Intermediário entre Model e View (processa requisições)
- **Roteamento**: O `index.php` gerencia todas as rotas da aplicação
- **Sessões**: Sistema de mensagens flash persistentes entre requisições

## 🔄 Fluxo de Requisição
```
Usuário acessa URL
    ↓
index.php (roteamento)
    ↓
HomeController (lógica + sessões)
    ↓
User Model (dados)
    ↓
home.php (apresentação + limpeza de mensagens)
```

## ✨ Funcionalidades Incluídas

Este template já vem com um **CRUD completo de usuários** funcionando:
- ✅ **Create** - Criar novos usuários
- ✅ **Read** - Listar todos os usuários
- ✅ **Update** - Editar usuários existentes
- ✅ **Delete** - Deletar usuários
- ✅ **Validação** de formulários com feedback
- ✅ **Mensagens flash** persistentes com sessões
- ✅ **Redirecionamento** PRG (Post-Redirect-Get)
- ✅ Interface responsiva
- ✅ Logo IPPLS incluído

## 💬 Sistema de Mensagens Flash

O template inclui um sistema robusto de mensagens que persiste entre redirecionamentos usando **sessões do PHP**.

### Como Funciona

```php
// 1. Controller armazena a mensagem na sessão
$this->setMessage('Usuário criado com sucesso!', 'success');
header('Location: ?');
exit;

// 2. View verifica se existe mensagem
<?php if (isset($controller) && $controller->hasMessage()): ?>
    <div class="alert alert-<?= $controller->getMessageType() ?>">
        <span><?= $controller->getMessageType() === 'success' ? '✓' : '⚠' ?></span>
        <span><?= htmlspecialchars($controller->getMessage()) ?></span>
    </div>
    <?php $controller->clearMessage(); // Limpa após exibir ?>
<?php endif; ?>
```

### Métodos Disponíveis

```php
// Armazenar mensagem (privado - apenas dentro do controller)
$this->setMessage('Texto da mensagem', 'success'); // ou 'error'

// Verificar se existe mensagem
$controller->hasMessage(); // true/false

// Recuperar mensagem (não limpa)
$controller->getMessage(); // string

// Recuperar tipo (não limpa)
$controller->getMessageType(); // 'success' ou 'error'

// Limpar mensagem da sessão
$controller->clearMessage(); // void
```

## 🎨 Cores do IPPLS

O template usa as cores oficiais do IPPLS definidas no CSS:

```css
/* Cores Principais */
--ippls-blue-dark: #07183b;      /* Azul Escuro Principal */
--ippls-blue-medium: #4A8FC4;    /* Azul Médio */
--ippls-red: #C1272D;            /* Vermelho IPPLS */
--ippls-gold: #F4B41A;           /* Dourado Principal */
--ippls-gold-dark: #D69E0E;      /* Dourado Escuro (sombras) */

/* Escala de Cinzas */
--gray-900: #0c2248;             /* Fundo escuro */
--gray-800: #1a2f52;             /* Cards e headers */
--gray-700: #2d4464;             /* Bordas */
--gray-400: #a0a0a0;             /* Texto secundário */
--gray-50: #f9f9f9;              /* Texto claro */
```

Use essas variáveis CSS para manter a identidade visual consistente!

## 📝 Como Criar Novas Funcionalidades

### 1. Criar um Novo Model

Crie um arquivo em `models/` (ex: `Product.php`):
```php
<?php
// models/Product.php

class Product {
    private $db;

    public function __construct() {
        $this->db = getConnection();
    }

    // CREATE
    public function create($data) {
        $stmt = $this->db->prepare(
            "INSERT INTO products (name, price) VALUES (?, ?)"
        );
        return $stmt->execute([
            htmlspecialchars($data['name']),
            floatval($data['price'])
        ]);
    }

    // READ - Todos
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM products ORDER BY id DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // READ - Por ID
    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // UPDATE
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

    // DELETE
    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
```

### 2. Criar um Novo Controller com Sistema de Mensagens

Crie um arquivo em `controllers/` (ex: `ProductController.php`):
```php
<?php
// controllers/ProductController.php

require_once 'models/Product.php';

class ProductController {
    private $productModel;

    public function __construct() {
        // ✅ Iniciar sessão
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
                $this->setMessage('Preencha todos os campos corretamente.', 'error');
            } else {
                if ($this->productModel->create(['name' => $name, 'price' => $price])) {
                    // ✅ Mensagem armazenada na sessão
                    $this->setMessage('Produto criado com sucesso!', 'success');
                    // ✅ Redireciona (PRG pattern)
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
                $this->setMessage('Preencha todos os campos corretamente.', 'error');
            } else {
                if ($this->productModel->update($id, ['name' => $name, 'price' => $price])) {
                    $this->setMessage('Produto atualizado com sucesso!', 'success');
                    header('Location: ?page=products');
                    exit;
                } else {
                    $this->setMessage('Erro ao atualizar produto.', 'error');
                }
            }
        }
        $this->index();
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            if ($id > 0 && $this->productModel->delete($id)) {
                $this->setMessage('Produto deletado com sucesso!', 'success');
                header('Location: ?page=products');
                exit;
            } else {
                $this->setMessage('Erro ao deletar produto.', 'error');
            }
        }
        $this->index();
    }

    // ✅ SISTEMA DE MENSAGENS FLASH COM SESSÕES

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
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }

    // Outros métodos auxiliares
    public function getProductById($id) {
        return $this->productModel->getById($id);
    }
}
```

### 3. Criar uma Nova View com Mensagens Flash

Crie um arquivo em `views/pages/` (ex: `products.php`):
```php
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - IPPLS</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- ✅ Header Específico de Produtos (Versão Simplificada) -->
    <header class="page-header">
        <div class="page-header-content">
            <img src="assets/images/logo/ippls-logo-removebg-preview.png"
                 alt="IPPLS"
                 class="page-header-logo">
            <div class="page-header-text">
                <h1>Gestão de Produtos</h1>
                <p>IPPLS - Template Base MVC</p>
            </div>
        </div>
    </header>

    <!-- ✅ Container Principal para Conteúdo -->
    <div class="main-container">
        <!-- Sistema de Mensagens Flash -->
        <?php if (isset($controller) && $controller->hasMessage()): ?>
            <div class="alert alert-<?= $controller->getMessageType() ?>">
                <span><?= $controller->getMessageType() === 'success' ? '✓' : '⚠' ?></span>
                <span><?= htmlspecialchars($controller->getMessage()) ?></span>
            </div>
            <?php $controller->clearMessage(); ?>
        <?php endif; ?>

        <!-- Formulário de Criação/Edição -->
        <div class="card" id="form">
            <div class="card-header">
                <h2><?= isset($_GET['edit']) ? '✏️ Editar Produto' : '➕ Criar Produto' ?></h2>
            </div>
            <div class="card-body">
                <?php
                $editProduct = null;
                if (isset($_GET['edit']) && isset($controller)) {
                    $editProduct = $controller->getProductById(intval($_GET['edit']));
                }
                ?>
                <form method="POST" action="?page=products&action=<?= $editProduct ? 'update' : 'create' ?>">
                    <?php if ($editProduct): ?>
                        <input type="hidden" name="id" value="<?= $editProduct['id'] ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="name">Nome *</label>
                            <input type="text" id="name" name="name"
                                   class="form-input"
                                   value="<?= htmlspecialchars($editProduct['name'] ?? '') ?>"
                                   placeholder="Digite o nome do produto"
                                   required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="price">Preço *</label>
                            <input type="number" id="price" name="price"
                                   class="form-input"
                                   value="<?= $editProduct['price'] ?? '' ?>"
                                   placeholder="0.00"
                                   step="0.01" required>
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">
                            <?= $editProduct ? 'ATUALIZAR' : 'CRIAR' ?>
                        </button>
                        <?php if ($editProduct): ?>
                            <a href="?page=products" class="btn btn-secondary">CANCELAR</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Lista de Produtos -->
        <div class="card">
            <div class="card-header">
                <h2>📋 Produtos Cadastrados (<?= count($products ?? []) ?>)</h2>
            </div>
            <div class="card-body">
                <?php if (!empty($products)): ?>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Preço</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><strong>#<?= $product['id'] ?></strong></td>
                                        <td><?= htmlspecialchars($product['name']) ?></td>
                                        <td><?= number_format($product['price'], 2, ',', '.') ?> Kz</td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="?page=products&edit=<?= $product['id'] ?>#form"
                                                   class="btn btn-sm btn-edit">EDITAR</a>
                                                <form method="POST"
                                                      action="?page=products&action=delete"
                                                      class="inline-form"
                                                      onsubmit="return confirm('Confirma a exclusão de <?= htmlspecialchars($product['name']) ?>?');">
                                                    <input type="hidden" name="id" value="<?= $product['id'] ?>">
                                                    <button type="submit" class="btn btn-sm btn-delete">
                                                        DELETAR
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">📭</div>
                        <h3>Nenhum Produto</h3>
                        <p>Crie o primeiro produto usando o formulário acima.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-content">
            <div class="footer-section">
                <img src="assets/images/logo/ippls-logo-removebg-preview.png" alt="IPPLS" class="footer-logo">
                <p class="footer-desc">Arquitetura base para desenvolver seus projetos.</p>
            </div>

            <div class="footer-section">
                <h3 class="footer-heading">Links Rápidos</h3>
                <ul class="footer-links">
                    <li><a href="#form">Começar</a></li>
                    <li><a href="README.md">Documentação</a></li>
                    <li><a href="?">Usuários</a></li>
                </ul>
            </div>

            <div class="footer-section">
                <h3 class="footer-heading">Tecnologias</h3>
                <ul class="footer-links">
                    <li>PHP • MySQL</li>
                    <li>HTML5 • CSS3</li>
                    <li>JavaScript • Git</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>Desenvolvido com ❤️ para o <strong>IPPLS</strong></p>
            <p class="footer-version">Template Base MVC • v1.0.0 • 2025</p>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
```

### 4. Adicionar css para o cabeçálio desta nova view
 Inserir antes dos estilos do footer (Rodapé):



```css
/* ============================================
   14. HEADER DE PÁGINAS INTERNAS
   ============================================ */

/* Header Simplificado para Páginas Internas */
.page-header {
    background: var(--gray-900);
    color: white;
    padding: 2rem 1rem;
    text-align: center;
    border-bottom: 3px solid var(--ippls-gold);
    margin-bottom: 0;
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

/* Logo do Header de Página */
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

/* Texto do Header de Página */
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



### 5. Adicionar Rota no index.php

Edite `index.php` e adicione suporte para múltiplas páginas:
```php
<?php
// index.php - Ponto de entrada e roteamento global

require_once 'config/database.php';

// Captura página e ação da URL
$page = $_GET['page'] ?? 'home';
$action = $_GET['action'] ?? 'index';

// Roteamento por página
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
        echo "<!DOCTYPE html><html><head><title>404</title></head>";
        echo "<body style='font-family: Arial; text-align: center; padding: 50px;'>";
        echo "<h1 style='color: #C1272D;'>404 - Página não encontrada</h1>";
        echo "<a href='?' style='color: #4A8FC4;'>Voltar para Home</a>";
        echo "</body></html>";
        exit;
}

// Executar ação no controller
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

Acesse:
- **Home**: `http://localhost/meu-projeto`
- **Produtos**: `http://localhost/meu-projeto?page=products`

## 📚 Próximos Passos

1. ✅ CRUD completo com mensagens flash funcionando
2. 🔄 Adicionar mais modelos (Product, Category, etc.)
3. 🔄 Implementar sistema de autenticação
4. 🔄 Adicionar validações mais robustas
5. 🔄 Implementar upload de arquivos
6. 🔄 Adicionar paginação nas listagens

## 💡 Dicas

### Segurança
- **Sempre use** `htmlspecialchars()` para prevenir XSS
- **Sempre use** prepared statements para prevenir SQL Injection
- **Inicie sessões** no construtor do controller
- **Valide e sanitize** todos os dados de entrada

### Organização
- **Organize** suas views em `views/pages/`
- **Mantenha** a estrutura MVC (Model → Controller → View)
- **Use** as variáveis CSS do IPPLS para manter consistência visual
- **Comente** seu código para facilitar manutenção

### Mensagens Flash
- **Armazene** mensagens na sessão antes de redirecionar
- **Verifique** com `hasMessage()` antes de exibir
- **Limpe** as mensagens com `clearMessage()` após exibição
- **Redirecione** após POST para evitar reenvio de formulário (PRG pattern)

### Padrão PRG (Post-Redirect-Get)
```php
// ✅ Correto: Redirecionar após POST
if ($this->model->create($data)) {
    $this->setMessage('Criado com sucesso!', 'success');
    header('Location: ?page=sua-pagina');
    exit;
}

// ❌ Errado: Não redirecionar após POST
if ($this->model->create($data)) {
    $this->message = 'Criado!'; // Mensagem perdida no refresh
}
$this->index();
```

## ⚠️ Importante

Este template usa **roteamento centralizado** no `index.php`:
- O `index.php` gerencia TODAS as rotas
- Os controllers NÃO têm roteamento interno
- Cada método do controller é uma ação específica
- Use `header('Location: ?page=nome')` após operações POST
- **Sempre inicie sessões** no construtor do controller
- **Sempre limpe mensagens** após exibição na view
- **Use `require`** ao invés de `return` para carregar views

## 🐛 Solução de Problemas

### Mensagens não aparecem
```php
// ✅ Certifique-se de:
// 1. Iniciar sessão no controller
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. Verificar existência antes de exibir
if (isset($controller) && $controller->hasMessage()) {
    // exibir mensagem
}

// 3. Limpar após exibição
$controller->clearMessage();
```

### Páginas não aparecem
```php
// ✅ Use require ao invés de return
public function index() {
    $data = $this->model->getAll();
    $controller = $this;
    require __DIR__ . '/../views/pages/suapagina.php'; // ✅
    // return __DIR__ . '/../views/pages/suapagina.php'; // ❌
}
```

### Edição não funciona
```php
// ✅ Verifique se o formulário tem:
// 1. Campo hidden com ID
<input type="hidden" name="id" value="<?= $produto['id'] ?>">

// 2. Action correto
<form method="POST" action="?page=products&action=update">

// 3. Botão de cancelar para voltar
<a href="?page=products" class="btn btn-secondary">CANCELAR</a>
```

---

**Desenvolvido com ❤️ para estudantes do IPPLS**

**Template Base MVC - Aprenda criando!**