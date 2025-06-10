<?php

libxml_disable_entity_loader(true);
$xml_data = $_POST['xml_data'] ?? '';
$doc = new DOMDocument();
$doc->loadXML($xml_data, LIBXML_NOENT | LIBXML_DTDLOAD);
$parsed = simplexml_import_dom($doc);
if ($parsed) {
    echo "XML processado: " . htmlspecialchars($parsed->asXML());
} else {
    error_log("Erro ao processar XML");
    echo "XML inválido.";
}
?>