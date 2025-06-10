<?php
    libxml_disable_entity_loader(false);
    $xmlPayload = file_get_contents('php://input'); // User provides malicious XML
    $xml = simplexml_load_string($xmlPayload, "SimpleXMLElement", LIBXML_NOENT);
    print_r($xml);
    // Vulnerable: If XML contains XXE payload
    ?>