<?php 

class Todo{
    public $id;
    public string $description;
    public string $due_date;
    public bool $isCompleted = false;
    

    public function __construct(string $description, string $due_date){
        $this->description = $description;
        $this->due_date = $due_date;
    }

    public function markAsCompleted(){
        $this->isCompleted = true;
        return $this;
    }

    public function formatDueDate(){
        return date('F jS, Y',strtotime($this->due_date));
    }
}

?>