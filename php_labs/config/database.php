<?php
class Database {
    private $host = 'localhost';
    private $dbname = 'pets_shelter';
    private $username = 'root';
    private $password = '';
    public $pdo;

    public function __construct() {
        try {
            $temp_pdo = new PDO("mysql:host={$this->host};charset=utf8mb4", $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            
            $temp_pdo->exec("CREATE DATABASE IF NOT EXISTS `{$this->dbname}` CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci");
            
            $this->pdo = new PDO("mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4", $this->username, $this->password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            
            $this->createTables();
            
        } catch (PDOException $e) {
            error_log("Database error: " . $e->getMessage());
            $this->pdo = null;
        }
    }

    private function createTables() {
        $queries = [
            "CREATE TABLE IF NOT EXISTS pets (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                type VARCHAR(50) NOT NULL,
                age FLOAT NOT NULL,
                description TEXT,
                image_url VARCHAR(500),
                added_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                is_active BOOLEAN DEFAULT TRUE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            
            "CREATE TABLE IF NOT EXISTS submissions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                pet_id INT,
                customer_name VARCHAR(100) NOT NULL,
                phone VARCHAR(50) NOT NULL,
                message TEXT,
                submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                status VARCHAR(20) DEFAULT 'new',
                FOREIGN KEY (pet_id) REFERENCES pets(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
            
            "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                role ENUM('admin','user') DEFAULT 'user',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        ];

        foreach ($queries as $query) {
            $this->pdo->exec($query);
        }
        
        $this->createAdminUser();
        $this->addSamplePets();
    }
    
    private function createAdminUser() {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $hashed_password = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $this->pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
            $stmt->execute(['admin', $hashed_password]);
        }
    }
    
    private function addSamplePets() {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM pets");
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $pets = [
                // Кошки - разные фото
                ['Моня', 'cat', 3, 'Спокойный кот, не любит на руки. Идеален для тихой квартиры.', 'https://images.unsplash.com/photo-1518791841217-8f162f1e1131?w=400&q=80'],
                ['Тучка', 'cat', 2, 'Ласковая, любит окна и поваляться. Очень общительная.', 'https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=400&q=80'],
                ['Луна', 'cat', 4, 'Не любит громкую музыку. Предпочитает спокойную обстановку.', 'https://images.unsplash.com/photo-1472491235688-bdc81a63246e?w=400&q=80'],
                ['Багира', 'cat', 2, 'Черная кошка, очень грациозная и независимая.', 'https://images.unsplash.com/photo-1533738363-b7f9aef128ce?w=400&q=80'],
                ['Снежок', 'cat', 1, 'Белый котенок, очень игривый и любознательный.', 'https://images.unsplash.com/photo-1543852786-1cf6624b9987?w=400&q=80'],
                
                // Собаки - разные фото
                ['Бублик', 'dog', 1, 'Игривая и активная, любит гулять. Отлично ладит с детьми.', 'https://images.unsplash.com/photo-1581285217236-a2355291f9c9?w=400&q=80'],
                ['Рекс', 'dog', 6, 'Спокойный сторожевой пёс. Преданный и умный.', 'https://images.unsplash.com/photo-1507146426996-ef05306b995a?w=400&q=80'],
                ['Гром', 'dog', 0.8, 'Щенок — любит обниматься и играть. Очень ласковый.', 'https://images.unsplash.com/photo-1518020382113-a7e8fc38eac9?w=400&q=80'],
                ['Шарик', 'dog', 4, 'Дружелюбный пёс, любит детей и активные игры.', 'https://images.unsplash.com/photo-1521673461164-de300ebcfb17?w=400&q=80'],
                ['Джек', 'dog', 3, 'Энергичный, любит бегать и приносить палку.', 'https://images.unsplash.com/photo-1552053831-71594a27632d?w=400&q=80'],
                
                // Птицы - разные фото
                ['Перо', 'bird', 0.5, 'Птица — любит семечки и веселое щебетание по утрам.', 'https://images.unsplash.com/photo-1702452957177-94a26699f7e1?w=400&q=80'],
                ['Пихта', 'bird', 3, 'Птица, любит сидеть на плече и повторять слова.', 'https://images.unsplash.com/photo-1486365227551-f3f90034a57c?w=400&q=80'],
                ['Кеша', 'bird', 2, 'Попугай, умеет говорить несколько слов.', 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=400&q=80'],
                ['Цыпа', 'bird', 1, 'Маленькая птичка, очень общительная.', 'https://images.unsplash.com/photo-1552728089-57bdde30beb3?w=400&q=80&ixlib=rb-4.0.3']
            ];
            
            $stmt = $this->pdo->prepare("INSERT INTO pets (name, type, age, description, image_url) VALUES (?, ?, ?, ?, ?)");
            foreach ($pets as $pet) {
                $stmt->execute($pet);
            }
            
            // Добавим тестовые заявки
            $submissions = [
                [1, 'Анна Петрова', '+77001234567', 'Хочу взять кота для квартиры'],
                [2, 'Иван Сидоров', '+77007654321', 'Ищу активную собаку для дома с детьми'],
                [NULL, 'Мария Козлова', '+77005554433', 'Хочу помочь приюту, могу взять любого питомца']
            ];
            
            $stmt = $this->pdo->prepare("INSERT INTO submissions (pet_id, customer_name, phone, message) VALUES (?, ?, ?, ?)");
            foreach ($submissions as $submission) {
                $stmt->execute($submission);
            }
        }
    }
}
?>
