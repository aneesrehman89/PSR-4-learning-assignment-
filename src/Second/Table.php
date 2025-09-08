<?php
namespace App\Second;

class Table {
    public $title = "Sample Table";
    public $rows = 0;

    public function message(){
        echo "<h1>{$this->title} has {$this->rows} in the table</h1>";
    }
}
