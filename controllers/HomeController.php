<?php
// controllers/HomeController.php - Controller principal com CRUD completo

require_once 'models/User.php';

class HomeController {
    private $userModel;
    private $message = '';
    private $messageType = '';

    public function __construct() {
        // Iniciar sessão se não estiver iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new User();
    }

    // ✅ Método principal - Lista todos os usuários
    public function index() {
        $users = $this->userModel->getAll();
        $controller = $this;
        require __DIR__ . '/../views/pages/home.php';
    }

    // ✅ CREATE - Criar novo usuário
    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');

            // Validação
            if (empty($name) || empty($email)) {
                $this->setMessage('Por favor, preencha todos os campos.', 'error');
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->setMessage('Email inválido.', 'error');
            } elseif ($this->userModel->emailExists($email)) {
                $this->setMessage('Este email já está cadastrado.', 'error');
            } else {
                if ($this->userModel->create(['name' => $name, 'email' => $email])) {
                    $this->setMessage('Usuário criado com sucesso!', 'success');
                    header('Location: ?');
                    exit;
                } else {
                    $this->setMessage('Erro ao criar usuário.', 'error');
                }
            }
        }
        $this->index();
    }

    // ✅ UPDATE - Atualizar usuário
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');

            // Validação
            if (empty($name) || empty($email)) {
                $this->setMessage('Por favor, preencha todos os campos.', 'error');
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->setMessage('Email inválido.', 'error');
            } elseif ($this->userModel->emailExists($email, $id)) {
                $this->setMessage('Este email já está cadastrado.', 'error');
            } else {
                if ($this->userModel->update($id, ['name' => $name, 'email' => $email])) {
                    $this->setMessage('Usuário atualizado com sucesso!', 'success');
                    header('Location: ?');
                    exit;
                } else {
                    $this->setMessage('Erro ao atualizar usuário.', 'error');
                }
            }
        }
        $this->index();
    }

    // ✅ DELETE - Deletar usuário
    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = intval($_POST['id'] ?? 0);

            if ($id > 0) {
                if ($this->userModel->delete($id)) {
                    $this->setMessage('Usuário deletado com sucesso!', 'success');
                    header('Location: ?');
                    exit;
                } else {
                    $this->setMessage('Erro ao deletar usuário.', 'error');
                }
            }
        }
        $this->index();
    }

    // ✅ Armazena mensagem na SESSION
    private function setMessage($message, $type) {
        $_SESSION['flash_message'] = $message;
        $_SESSION['flash_type'] = $type;
    }

    // ✅ Verifica se existe mensagem (NÃO limpa ainda)
    public function hasMessage() {
        return isset($_SESSION['flash_message']);
    }

    // ✅ Recupera mensagem SEM limpar
    public function getMessage() {
        return $_SESSION['flash_message'] ?? '';
    }

    // ✅ Recupera tipo SEM limpar
    public function getMessageType() {
        return $_SESSION['flash_type'] ?? '';
    }

    // ✅ NOVO - Limpa as mensagens após exibição
    public function clearMessage() {
        unset($_SESSION['flash_message']);
        unset($_SESSION['flash_type']);
    }

    public function getUserById($id) {
        return $this->userModel->getById($id);
    }
}