<?php
require_once __DIR__ . '/config.php';

date_default_timezone_set('America/Sao_Paulo');
session_start();

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER, DB_PASS,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
        );
    }
    return $pdo;
}

/** Escapa texto para HTML. */
function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function agora(): string { return date('Y-m-d H:i:s'); }
function fmt_data(string $dt): string { return date('d/m H:i', strtotime($dt)); }

function ir(string $url): never { header('Location: ' . $url); exit; }

/** Identifica o visitante por um cookie (substitui o localStorage do site original). */
function visitante(): string {
    $id = $_COOKIE['esv_vis'] ?? '';
    if (!preg_match('/^[a-f0-9]{32}$/', $id)) {
        $id = bin2hex(random_bytes(16));
        setcookie('esv_vis', $id, ['expires' => time() + 31536000, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax']);
        $_COOKIE['esv_vis'] = $id;
    }
    db()->prepare('INSERT IGNORE INTO visitantes (id, criado_em) VALUES (?, ?)')->execute([$id, agora()]);
    return $id;
}

function mensagem_nota(int $s, int $t): string {
    $p = $s / $t;
    if ($p >= 0.9) return 'Excelente. Você domina o tema.';
    if ($p >= 0.7) return 'Muito bom. Faltam poucos pontos para revisar.';
    if ($p >= 0.5) return 'Bom caminho. Reveja os módulos dos temas que errou.';
    return 'Vale voltar ao curso e tentar de novo. Cada prova traz questões diferentes.';
}

const CAT_MODULO = [
    'Sedentarismo'     => 'módulos 1 e 4',
    'Corpo'            => 'módulo 2',
    'Mente e convívio' => 'módulo 3',
    'Prática segura'   => 'módulo 5',
];
