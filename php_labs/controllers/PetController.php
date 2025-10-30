<?php
require_once 'models/Pet.php';
require_once 'models/Submission.php';

class PetController {
    private $pet;
    private $submission;
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        if ($pdo) {
            $this->pet = new Pet($pdo);
            $this->submission = new Submission($pdo);
        }
    }
    
    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
            $this->handlePost();
        } else {
            $this->displayPage();
        }
    }
    
    private function handlePost() {
        header('Content-Type: application/json; charset=utf-8');
        
        switch ($_POST['action']) {
            case 'add_submission':
                $this->addSubmission();
                break;
            case 'add_pet':
                $this->addPet();
                break;
            case 'update_pet':
                $this->updatePet();
                break;
            case 'delete_pet':
                $this->deletePet();
                break;
            case 'login':
                $this->login();
                break;
        }
    }
    
    private function addSubmission() {
        $petId = $_POST['petId'] ?? null;
        $name = filter_var(trim($_POST['name'] ?? ''), FILTER_SANITIZE_STRING);
        $phone = filter_var(trim($_POST['phone'] ?? ''), FILTER_SANITIZE_STRING);
        $message = filter_var(trim($_POST['message'] ?? ''), FILTER_SANITIZE_STRING);
        
        if ($name && $phone && $message) {
            $ok = $this->submission->create($petId, $name, $phone, $message);
            echo json_encode(['success' => (bool)$ok, 'message' => 'Заявка успешно отправлена']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Неверные данные']);
        }
        exit;
    }
    
    private function addPet() {
        if (!$this->isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
            exit;
        }
        
        $name = filter_var(trim($_POST['name'] ?? ''), FILTER_SANITIZE_STRING);
        $type = filter_var(trim($_POST['type'] ?? 'other'), FILTER_SANITIZE_STRING);
        $age = isset($_POST['age']) ? floatval($_POST['age']) : 0;
        $desc = filter_var(trim($_POST['desc'] ?? ''), FILTER_SANITIZE_STRING);
        
        if ($name && $type) {
            $ok = $this->pet->create($name, $type, $age, $desc, null);
            echo json_encode(['success' => (bool)$ok, 'message' => 'Питомец успешно добавлен']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Неверные данные']);
        }
        exit;
    }
    
    private function updatePet() {
        if (!$this->isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
            exit;
        }
        
        $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        $name = filter_var(trim($_POST['name'] ?? ''), FILTER_SANITIZE_STRING);
        $type = filter_var(trim($_POST['type'] ?? 'other'), FILTER_SANITIZE_STRING);
        $age = isset($_POST['age']) ? floatval($_POST['age']) : 0;
        $desc = filter_var(trim($_POST['desc'] ?? ''), FILTER_SANITIZE_STRING);
        
        if ($id && $name && $type) {
            $ok = $this->pet->update($id, $name, $type, $age, $desc, null);
            echo json_encode(['success' => (bool)$ok, 'message' => 'Питомец успешно обновлен']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Неверные данные']);
        }
        exit;
    }
    
    private function deletePet() {
        if (!$this->isAdmin()) {
            echo json_encode(['success' => false, 'message' => 'Доступ запрещен']);
            exit;
        }
        
        $id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
        if ($id) {
            $ok = $this->pet->delete($id);
            echo json_encode(['success' => (bool)$ok, 'message' => 'Питомец успешно удален']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Неверные данные']);
        }
        exit;
    }
    
    private function login() {
        $username = filter_var(trim($_POST['username'] ?? ''), FILTER_SANITIZE_STRING);
        $password = $_POST['password'] ?? '';
        
        $user = $this->getUser($username);
        if ($user && password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            echo json_encode(['success' => true, 'message' => 'Успешный вход', 'role' => $user['role']]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Неверные данные']);
        }
        exit;
    }
    
    private function getUser($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        return $stmt->fetch();
    }
    
    private function isAdmin() {
        session_start();
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
    
    private function displayPage() {
        $filter = $_GET['filter'] ?? 'all';
        $search = $_GET['search'] ?? '';
        $sort = $_GET['sort'] ?? 'recent';
        
        // Загружаем данные из БД если подключение есть
        if ($this->pdo) {
            $pets = $this->pet->getAll($filter, $search, $sort);
            $totalPets = $this->pet->getCount($filter, $search);
            $submissions = $this->submission->getAll();
        } else {
            // Если БД недоступна - тестовые данные
            $pets = $this->getTestData();
            $totalPets = count($pets);
            $submissions = [];
        }
        
        $IMAGES = [
            'cat' => [
                'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?w=400&q=80',
                'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400&q=80',
                'https://images.unsplash.com/photo-1472491235688-bdc81a63246e?w=400&q=80',
                'https://images.unsplash.com/photo-1533738363-b7f9aef128ce?w=400&q=80',
                'https://images.unsplash.com/photo-1543852786-1cf6624b9987?w=400&q=80'
            ],
            'dog' => [
                'https://images.unsplash.com/photo-1581285217236-a2355291f9c9?w=400&q=80',
                'https://images.unsplash.com/photo-1507146426996-ef05306b995a?w=400&q=80',
                'https://images.unsplash.com/photo-1518020382113-a7e8fc38eac9?w=400&q=80',
                'https://images.unsplash.com/photo-1521673461164-de300ebcfb17?w=400&q=80',
                'https://images.unsplash.com/photo-1552053831-71594a27632d?w=400&q=80'
            ],
            'bird' => [
                'https://images.unsplash.com/photo-1702452957177-94a26699f7e1?w=400&q=80',
                'https://images.unsplash.com/photo-1486365227551-f3f90034a57c?w=400&q=80',
                'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=400&q=80'
            ]
        ];
        
        $TYPE_RU = ['cat' => 'Кошка', 'dog' => 'Собака', 'bird' => 'Птица', 'other' => 'Другое'];
        $isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
        
        require_once 'views/header.php';
        require_once 'views/sidebar.php';
        require_once 'views/pets_grid.php';
        require_once 'views/footer.php';
    }
    
    private function getTestData() {
        return [
            ['id' => 1, 'name' => 'Моня', 'type' => 'cat', 'age' => 3, 'description' => 'Спокойный кот, не любит на руки.', 'image_url' => 'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?w=400&q=80', 'added_date' => date('Y-m-d H:i:s')],
            ['id' => 2, 'name' => 'Бублик', 'type' => 'dog', 'age' => 1, 'description' => 'Игривая и активная, любит гулять.', 'image_url' => 'https://images.unsplash.com/photo-1581285217236-a2355291f9c9?w=400&q=80', 'added_date' => date('Y-m-d H:i:s')],
            ['id' => 3, 'name' => 'Тучка', 'type' => 'cat', 'age' => 2, 'description' => 'Ласковая, любит окна и поваляться.', 'image_url' => 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400&q=80', 'added_date' => date('Y-m-d H:i:s')]
        ];
    }
}
?>
