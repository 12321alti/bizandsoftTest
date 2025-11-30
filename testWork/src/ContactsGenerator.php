<?php

class ContactsGenerator
{
private $amo;

public function __construct($amo){
    $this->amo = $amo;
}

public function generateContacts($total = 100000, $batchSize = 250){
    $contactsBatch = [];
    $userId = 13126666;
    $phoneFieldId = 1165257;
    $emailFieldId = 1165259;

    $phonePool = [];
    $emailPool = [];
    for ($i = 0; $i < 50000; $i++) {
        $phonePool[] = '9' . str_pad(rand(100000000, 999999999), 9, '0', STR_PAD_LEFT);
        $emailPool[] = 'test' . rand(1,50000) . '@example.com';
    }

    for ($i = 1; $i <= $total; $i++) {
        $phone1 = $phonePool[array_rand($phonePool)];
        $phone2 = $phonePool[array_rand($phonePool)];
        $email1 = $emailPool[array_rand($emailPool)];
        $email2 = $emailPool[array_rand($emailPool)];

        $contactsBatch[] = [
            'name' => 'Тест Контакт ' . $i,
            'responsible_user_id' => $userId,
            'custom_fields_values' => [
                [
                    'field_id' => $phoneFieldId,
                    'values' => [
                        ['value' => $phone1, 'enum_code' => 'WORK'],
                        ['value' => $phone2, 'enum_code' => 'WORK']
                    ]
                ],
                [
                    'field_id' => $emailFieldId,
                    'values' => [
                        ['value' => $email1, 'enum_code' => 'WORK'],
                        ['value' => $email2, 'enum_code' => 'WORK']
                    ]
                ]
            ]
        ];

        if (count($contactsBatch) === $batchSize || $i === $total) {
            $contactsBatch = [];
            sleep(1);
        }
    }
}

    public function findDuplicateContacts() {
        $page = 1;
        $perPage = 250;
        $allContacts = [];

        do {
            $contacts = $this->amo->GETRequestApi('contacts', ['limit' => $perPage, 'page' => $page]);
            if (empty($contacts['_embedded']['contacts'])) break;

            $allContacts = array_merge($allContacts, $contacts['_embedded']['contacts']);
            $page++;
            usleep(150000);
        } while (count($contacts['_embedded']['contacts']) === $perPage);

        $phones = [];
        $emails = [];
        $contactNames = [];

        foreach ($allContacts as $contact) {
            $contactNames[$contact['id']] = $contact['name'] ?? 'Без имени';

            if (!empty($contact['custom_fields_values'])) {
                foreach ($contact['custom_fields_values'] as $field) {
                    if ($field['field_code'] === 'PHONE') {
                        foreach ($field['values'] as $v) {
                            $phones[$v['value']][] = $contact['id'];
                        }
                    }
                    if ($field['field_code'] === 'EMAIL') {
                        foreach ($field['values'] as $v) {
                            $emails[$v['value']][] = $contact['id'];
                        }
                    }
                }
            }
        }

        $printDuplicates = function($items, $type) use ($contactNames) {
            echo "Дубли по $type:\n";
            foreach ($items as $value => $ids) {
                if (count($ids) > 1) {
                    $names = array_map(fn($id) => $contactNames[$id], $ids);
                    echo count($ids) . " $value → " . implode(', ', $names) . "\n";
                }
            }
            echo "\n";
        };
        $printDuplicates($phones, 'телефону');
        $printDuplicates($emails, 'email');
    }

public function getContacts(){
    $contacts = $this->amo->GETAll("contacts");

    var_dump($contacts);
}

}