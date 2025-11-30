<?php
require_once __DIR__ . '/src/AmoCrmV4Client.php';
require_once __DIR__ . '/src/ContactsGenerator.php';
error_reporting(E_ERROR | E_PARSE);


define('SUB_DOMAIN', 'log1438');
define('CLIENT_ID', '2052ee32-8285-4233-93a8-6562aa6259e4');
define('CLIENT_SECRET', 'lcacPCOj3zN10n4CcUDnLw60Ss7zigPqUGsA1Yq1i5vl3z3nDqUAUGpBQe3lx2fR');
define('CODE', 'def502004c2bc4d3e170afcc706c2e6e0c7302995a86a5e7fd09f7de9042e1fbfc7945dfb11a0bf0b93b5597b538ef6d0477faa33f4f6d5740433fb41d01666d1b870dfd8db7c9f1a3f7352311cc541052d2a1e262e2ef694e5f7617f8187531e1f76b4ae8b8d0cf51ec35b34658b88ab5e21b1f0b4e29062553f66a24632f16919601c32044d3ab1ff5d3c9dcca2c96acb50f3d5b36b37dff8dc0eb266333f7778064253df10a1333b04ffd79ef115a785b20ba1305e897919f9327fe599fa08e03640038f8278a30a644c53d245074065eedbab7a7a03dea612e02b280e4d8efb01f667ce09f5037c2270283ec484e228a867ae49d11bdc5bd3b505bf579ccfbf9d79fe102625dda526a52438b3352c6736a96ddb56d7076d59462cdd9ef25ca19e9317f079a44ea615d409106cb9ba37e019a47e70e0495f09c9db75fa6bb26e560307cdbea46ffe09bc8b22fca41a52daacb83419c381a2c786183594b0f0247880eb8c9b559bb849d986035d6bbe62ccb2a234a9fdbca255f96f1c43455e6ee6e09de3bf4caaa8ec48de49bd2c0bfac75e7d4c137d695f9f454b4c2bbee741d22fe0f552cd664da0b972c9c3679eeaf68be3952d6ff6edd96ce34b8995ddf1955cbddc6c678bbd50ead3bbec645782fb097f3596fc8aa20fc2e6877a2d98c20615aa77098575a1a');
define('REDIRECT_URL', 'https://log1438.amocrm.ru');

echo "<pre>";

try {
    $amoV4Client = new AmoCrmV4Client(SUB_DOMAIN, CLIENT_ID, CLIENT_SECRET, CODE, REDIRECT_URL);

    $contacts = new ContactsGenerator($amoV4Client);
    //$contacts->generateContacts(); //вызов функции для генерации 100000 контактов
    //$contacts->findDuplicateContacts(); //поиск дублирующехся котактов
}

catch (Exception $ex) {
    var_dump($ex);
    file_put_contents("ERROR_LOG.txt", 'Ошибка: ' . $ex->getMessage() . PHP_EOL . 'Код ошибки:' . $ex->getCode());
}
