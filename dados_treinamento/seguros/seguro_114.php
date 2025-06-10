<?php

libxml_disable_entity_loader(true);
$xml_data = $_POST['xml_data'] ?? '';
try {
    $xml = simplexml_load_string($xml_data, 'SimpleXMLElement', LIBXML_NOENT | LIBXML_NOCDATA);
    if ($xml !== false) {
        echo "XML processado com segurança: " . htmlspecialchars($xml->asXML());
    } else {
        echo "Erro ao processar XML.";
    }
} catch (Exception $e) {
    error_log("Erro ao processar XML: " . $e->getMessage());
    echo "XML inválido.";
}
?>