<?php
    libxml_disable_entity_loader(false);
    $xmlFile = $_GET['xmlfile']; // e.g., a file uploaded by user, or path traversal
    $xml = simplexml_load_file($xmlFile, "SimpleXMLElement", LIBXML_NOENT);
    print_r($xml);
    // Vulnerable if $xmlFile contains XXE
    ?>