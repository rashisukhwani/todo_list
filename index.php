<?php
require 'classes/Todo.php';
require 'database/db.php';

$pdo = db_connect();

$rows = db_fetch_all($pdo, 'todos');

$dueToday = date('Y-m-d');
$todos = [];
$todoDueToday = [];

foreach ($rows as $row) {
    $todo = new Todo($row['description'], $row['due_date']);
    if ($row['is_completed']) {
        $todo->markAsCompleted();
    }

    if($row['due_date'] == $dueToday){
        $todoDueToday[] = $todo;
    }
    
    $todo->id = $row['id'];
    $todos[] = $todo;
}


require 'views/index.html';