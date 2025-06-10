// PUT /api/items/{itemId}
    <?php
    $itemId = $routeParams['itemId']; // from URL like /api/items/123
    $newItemData = json_decode(file_get_contents('php://input'), true);
    // Vulnerable: Updates item without checking if current user owns item 123
    updateItemInDB($itemId, $newItemData);
    ?>