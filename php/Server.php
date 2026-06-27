<?php
// Инициализируем механизм сессий для отслеживания корзины и клиентов ресторана "Панчан"
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Database {
    private $dbSettings;
    private $host;
    private $db;
    private $user;
    private $pass;
    private $charset;

    public function __construct($iniFileName) {
        // Парсинг конфигурационного .ini файла
        if (!file_exists($iniFileName)) {
            throw new Exception("Конфигурационный файл {$iniFileName} не найден.");
        }
        $this->dbSettings = parse_ini_file($iniFileName);
        $this->host = $this->dbSettings['HOST'];
        $this->db = $this->dbSettings['DB'];
        $this->user = $this->dbSettings['USER'];
        $this->pass = $this->dbSettings['PASWD'];
        $this->charset = $this->dbSettings['CHARSET'];
    }

    public function connect() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->db};charset={$this->charset}";
            return new PDO($dsn, $this->user, $this->pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Строгие исключения при ошибках
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Ассоциативные массивы по умолчанию
                PDO::ATTR_EMULATE_PREPARES   => false,                  // Отключение эмуляции для защиты от инъекций
            ]);
        } catch (PDOException $e) {
            die("Критическая ошибка подключения к БД: " . $e->getMessage());
        }
    }
}