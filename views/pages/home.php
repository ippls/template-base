<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Template Base MVC - IPPLS</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Hero Section - Brutal Design with IPPLS Logo -->
    <div class="hero-section">
        <div class="hero-container">
            <div class="hero-grid">
                <!-- Left Section: Text Content -->
                <div class="hero-content">
                    <!-- Welcome IPPLS -->
                    <div class="welcome-container">
                        <span class="welcome-icon">👋</span>
                        <span class="welcome-text">Bem-vindo ao futuro do desenvolvimento no ITLS</span>
                    </div>
                    <h1 class="hero-title">
                        Template <span class="hero-title-highlight">MVC BASE</span>
                    </h1>
                    <p class="hero-subtitle">
                        Arquitetura base para desenvolvimento rápido. Construa projetos sem concessões.
                    </p>
                    <div class="hero-buttons">
                        <a href="#home" class="btn-hero btn-hero-primary">Começar Agora</a>
                        <a href="README.md" class="btn-hero btn-hero-secondary">Documentação</a>
                    </div>
                </div>
                <!-- Right Section: Visual Block -->
                <div class="hero-visual">
                    <div class="decoration-block-top">
                        <img src="assets/images/logo/ippls-logo-removebg-preview.png" alt="IPPLS Logo" class="logo">
                    </div>
                    <div class="feature-card">
                        <h2 class="feature-card-title">Ousado. Forte. Real.</h2>
                        <p class="feature-card-subtitle">IPPLS - Instituto Politécnico</p>
                    </div>
                    <div class="decoration-block-bottom">
                        <img src="assets/images/logo/ippls-logo-removebg-preview.png" alt="IPPLS Logo" class="logo">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Alert Messages -->
        <?php if (isset($controller) && $controller->hasMessage()): ?>
            <div class="alert alert-<?= $controller->getMessageType() ?>">
                <span><?= $controller->getMessageType() === 'success' ? '✓' : '⚠' ?></span>
                <span><?= htmlspecialchars($controller->getMessage()) ?></span>
            </div>
            <?php $controller->clearMessage(); // Limpa APÓS exibir ?>
        <?php endif; ?>

        <h1 class="hero-title">
            CRUD - <span class="hero-title-highlight">CREATE</span> READ <span class="hero-title-highlight">UPDATE</span> DELETE
        </h1><br>

        <!-- Create/Edit User Card -->
        <div class="card" id="form">
            <div class="card-header">
                <h2><?= isset($_GET['edit']) ? '✏️ Editar Usuário' : '➕ Criar Usuário' ?></h2>
            </div>
            <div class="card-body">
                <?php
                $editUser = null;
                if (isset($_GET['edit']) && isset($controller)) {
                    $editUser = $controller->getUserById(intval($_GET['edit']));
                }
                ?>
                <form method="POST" action="?action=<?= $editUser ? 'update' : 'create' ?>">
                    <?php if ($editUser): ?>
                        <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
                    <?php endif; ?>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label" for="name">Nome Completo *</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                class="form-input"
                                value="<?= htmlspecialchars($editUser['name'] ?? '') ?>"
                                placeholder="Digite o nome"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="email">Email *</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-input"
                                value="<?= htmlspecialchars($editUser['email'] ?? '') ?>"
                                placeholder="exemplo@ippls.edu.ao"
                                required
                            >
                        </div>
                    </div>

                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">
                            <?= $editUser ? 'ATUALIZAR' : 'CRIAR' ?>
                        </button>
                        <?php if ($editUser): ?>
                            <a href="?" class="btn btn-secondary">CANCELAR</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

        <!-- Users List Card -->
        <div class="card">
            <div class="card-header">
                <h2>📋 Usuários Cadastrados (<?= count($users ?? []) ?>)</h2>
            </div>
            <div class="card-body">
                <?php if (!empty($users)): ?>
                    <div class="table-wrapper">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Nome</th>
                                    <th>Email</th>
                                    <th>Data</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><strong>#<?= $user['id'] ?></strong></td>
                                        <td><?= htmlspecialchars($user['name']) ?></td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td><?= date('d/m/Y', strtotime($user['created_at'] ?? 'now')) ?></td>
                                        <td>
                                            <div class="action-buttons">
                                                <a href="?edit=<?= $user['id'] ?>" class="btn btn-sm btn-edit">
                                                    EDITAR
                                                </a>
                                                <form method="POST" action="?action=delete" class="inline-form"
                                                      onsubmit="return confirm('Confirma a exclusão?');">
                                                    <input type="hidden" name="id" value="<?= $user['id'] ?>">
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
                        <h3>Nenhum Usuário</h3>
                        <p>Crie o primeiro usuário usando o formulário acima.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="skills-section">
        <h2 class="skills-title">Requisitos Técnicos</h2>
        <div class="skills-grid">
                <a href="https://developer.mozilla.org/pt-BR/docs/Web/HTML" target="_blank" rel="noopener noreferrer" class="skill-card">
                    <img src="assets/images/skills/html5.svg" alt="HTML" class="skill-icon">
                    <span class="skill-name">HTML5</span>
                </a>
                <a href="https://developer.mozilla.org/pt-BR/docs/Web/CSS" target="_blank" rel="noopener noreferrer" class="skill-card">
                    <img src="assets/images/skills/css3.svg" alt="CSS" class="skill-icon">
                    <span class="skill-name">CSS3</span>
                </a>
                <a href="https://developer.mozilla.org/pt-BR/docs/Web/JavaScript" target="_blank" rel="noopener noreferrer" class="skill-card">
                    <img src="assets/images/skills/javascript.svg" alt="JavaScript" class="skill-icon">
                    <span class="skill-name">JavaScript</span>
                </a>
                <a href="https://www.php.net/manual/pt_BR/" target="_blank" rel="noopener noreferrer" class="skill-card">
                    <img src="assets/images/skills/php.svg" alt="PHP" class="skill-icon">
                    <span class="skill-name">PHP</span>
                </a>
                <a href="https://dev.mysql.com/doc/" target="_blank" rel="noopener noreferrer" class="skill-card">
                    <img src="assets/images/skills/mysql.svg" alt="MySQL" class="skill-icon">
                    <span class="skill-name">MySQL</span>
                </a>
                <a href="https://httpd.apache.org/docs/" target="_blank" rel="noopener noreferrer" class="skill-card">
                    <img src="assets/images/skills/apache.svg" alt="Apache" class="skill-icon">
                    <span class="skill-name">Apache</span>
                </a>
                <a href="https://www.apachefriends.org/" target="_blank" rel="noopener noreferrer" class="skill-card">
                    <img src="assets/images/skills/xampp.svg" alt="XAMPP" class="skill-icon">
                    <span class="skill-name">XAMPP</span>
                </a>
                <a href="https://git-scm.com/doc" target="_blank" rel="noopener noreferrer" class="skill-card">
                    <img src="assets/images/skills/git.svg" alt="Git" class="skill-icon">
                    <span class="skill-name">Git</span>
                </a>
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
                    <li><a href="#home">Começar</a></li>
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