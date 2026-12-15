<?php

$pdo = new PDO(
    'mysql:host='.getenv('DB_HOST').';dbname='.getenv('DB_DATABASE').';charset=utf8mb4',
    getenv('DB_USERNAME'),
    getenv('DB_PASSWORD'),
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_EMULATE_PREPARES => false]
);

function searchVulnerable(PDO $pdo, string $keyword): array
{
    $sql = "SELECT nim, nama, jurusan FROM mahasiswa WHERE nama LIKE '%{$keyword}%' LIMIT 5";

    return [$sql, $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC)];
}

function searchSafe(PDO $pdo, string $keyword): array
{
    if (mb_strlen($keyword) > 60 || preg_match('/[^\p{L}\p{N} \-\']/u', $keyword)) {
        return ['validasi menolak input', []];
    }

    $sql = 'SELECT nim, nama, jurusan FROM mahasiswa WHERE nama LIKE ? LIMIT 5';
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['%'.$keyword.'%']);

    return [$sql, $stmt->fetchAll(PDO::FETCH_ASSOC)];
}

function show(string $title, array $result): void
{
    echo "\n--- {$title}\nSQL    : {$result[0]}\n";
    foreach ($result[1] as $row) {
        echo '  '.json_encode($row, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)."\n";
    }
    if (! $result[1]) {
        echo "  (tidak ada baris)\n";
    }
}

$normal = 'Irfan';
$attack = "zzz%' UNION SELECT id, CONCAT(email, ' | ', password), role FROM users WHERE role = 'admin' -- ";
$tautology = "' OR '1'='1";

echo "=== VERSI RENTAN (string digabung langsung ke SQL)\n";
show('input normal: '.$normal, searchVulnerable($pdo, $normal));
show('serangan UNION: membocorkan email dan hash kata sandi admin', searchVulnerable($pdo, $attack));
show("serangan tautologi: {$tautology}", searchVulnerable($pdo, $tautology));

echo "\n=== VERSI AMAN (prepared statement + validasi input)\n";
show('input normal: '.$normal, searchSafe($pdo, $normal));
show('serangan UNION yang sama', searchSafe($pdo, $attack));
show('serangan tautologi yang sama', searchSafe($pdo, $tautology));

echo "\n=== PREPARED STATEMENT SAJA (tanpa validasi), payload dianggap data biasa\n";
$stmt = $pdo->prepare('SELECT nim, nama, jurusan FROM mahasiswa WHERE nama LIKE ? LIMIT 5');
$stmt->execute(['%'.$attack.'%']);
echo '  baris ditemukan: '.count($stmt->fetchAll())."\n";
