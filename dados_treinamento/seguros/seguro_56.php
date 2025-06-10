<?php

// 56. Evitando XXE (XML External Entity) ao processar XML
libxml_disable_entity_loader(true);
$xml = simplexml_load_string($xmlString);
