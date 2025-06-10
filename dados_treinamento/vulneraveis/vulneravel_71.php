<?php
    libxml_disable_entity_loader(false); // Essential for XXE to work
    $xmlInput = $_POST['xml']; // e.g., <!DOCTYPE foo [ <!ENTITY xxe SYSTEM "file:///etc/passwd"> ]><foo>&xxe;</foo>
    $dom = new DOMDocument();
    $dom->loadXML($xmlInput, LIBXML_NOENT | LIBXML_DTDLOAD); // LIBXML_NOENT enables entity processing
    $data = simplexml_import_dom($dom);
    echo $data;
    ?>