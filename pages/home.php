<h3>HOME</h3>

<?
$conf = [
    'host' => 'MySQL-8.2',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8',
    'dbname' => 'site',
    'options' => [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]
];

try {
    $dsn = "mysql:host={$conf['host']};dbname={$conf['dbname']};charset={$conf['charset']}";
    $conn = new PDO($dsn, $conf['username'], $conf['password'], $conf['options']);
    echo "Connected succsesfully";
} catch (PDOException $e) {
    echo "DB ERROR: {$e->getMessage()}";
}