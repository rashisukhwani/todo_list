<?php
require 'database/db.php';

$pdo = db_connect();

$conditions = [
    'id' => $_GET['id']
];

if (isset($_POST['description'])) {
    
    if (empty($_POST['description']) || empty($_POST['due_date'])) {
        $errorMessage = "All fields are required";
    } else {

        $fields = [
            'description' => $_POST['description'],
            'due_date' => $_POST['due_date'],
            'is_completed' => 0,
        ];

        $result = db_update($pdo, 'todos', $fields, $conditions);

        if ($result) {
            $successMessage = "Todo Edited successfully";
        }
    }
}

require 'views/edit.html';