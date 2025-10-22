<?php

namespace App;

use PDO;

class FavoriteRepository
{
    private PDO $pdo;
    private Logger $logger;

    public function __construct(string $dbPath, Logger $logger)
    {
        $this->logger = $logger;
        $this->pdo = new PDO('sqlite:' . $dbPath);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->initialize();
    }

    private function initialize(): void
    {
        $this->pdo->exec('CREATE TABLE IF NOT EXISTS favorites (id INTEGER PRIMARY KEY AUTOINCREMENT, comic_num INTEGER NOT NULL, note TEXT)');

        $stmt = $this->pdo->query('SELECT COUNT(*) FROM favorites');
        $count = (int) $stmt->fetchColumn();
        if ($count === 0) {
            $insert = $this->pdo->prepare('INSERT INTO favorites (comic_num, note) VALUES (:num, :note)');
            $samples = [
                ['num' => 303, 'note' => 'Compiladores y dinosaurios'],
                ['num' => 936, 'note' => 'Famoso por “Passwords”'],
            ];
            foreach ($samples as $sample) {
                $insert->execute([':num' => $sample['num'], ':note' => $sample['note']]);
            }
            $this->logger->info('Seeded favorites table');
        }
    }

    public function getFavorites(): array
    {
        $stmt = $this->pdo->prepare('SELECT comic_num, note FROM favorites ORDER BY comic_num');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
