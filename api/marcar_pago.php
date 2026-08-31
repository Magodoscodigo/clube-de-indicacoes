<?php
require __DIR__ . '/config.php';


header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

try {
    $pdo->beginTransaction();

    foreach ($data['projetos'] as $id) {
        $stmt = $pdo->prepare("
            UPDATE projetos 
            SET pago = 1 
            WHERE id = ?
        ");
        $stmt->execute([$id]);
    }

    $pdo->commit();

    echo json_encode(['success' => true]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
