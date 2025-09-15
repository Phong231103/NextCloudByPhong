<?php
return [
    'routes' => [
        ['name' => 'api#getAll', 'url' => '/tasks', 'verb' => 'GET'],
        ['name' => 'api#get', 'url' => '/tasks/{id}', 'verb' => 'GET'],
        ['name' => 'api#create', 'url' => '/tasks', 'verb' => 'POST'],
        ['name' => 'api#update', 'url' => '/tasks/{id}', 'verb' => 'PUT'],
        ['name' => 'api#delete', 'url' => '/tasks/{id}', 'verb' => 'DELETE'],
    ]
];
