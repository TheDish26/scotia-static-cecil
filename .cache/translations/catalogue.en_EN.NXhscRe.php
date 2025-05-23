<?php

use Symfony\Component\Translation\MessageCatalogue;

$catalogue = new MessageCatalogue('en_EN', array (
));

$catalogueEn = new MessageCatalogue('en', array (
  'messages' => 
  array (
    'source' => 'Source',
    'documentation' => 'Documentation',
    'demo' => 'Demo',
    'Go to the demo' => 'Go to the demo',
    'Screenshot' => 'Screenshot',
    'Powered by %powered_by%' => 'Powered by %powered_by%',
  ),
));
$catalogue->addFallbackCatalogue($catalogueEn);

return $catalogue;
