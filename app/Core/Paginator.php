<?php

namespace App\Core;
use App\App;
class Paginator
{
    private $_database;
    public $_limit;
    private $_page;
    public $_total;
    private $_query;
    public $_row_start;

    public $_row_end;

    public function __construct($_query)
    {
        $this->_database = App::dbconnect();
        $this->_query = $_query;
        $result = $this->_database->prepare($this->_query);
        $result->execute();
        $this->_total = $result->rowCount();

    }
    public function getData($_limit = 20, $_page = 1)
    {
        $this->_limit = $_limit;
        $this->_page = $_page;
        $this->_row_start = (($this->_page - 1) * $this->_limit);
        if($this->_total > $this->_limit) {
            $this->_row_end = ($this->_row_start + $this->_limit) + 1;
        }else {
            $this->_row_end = $this->_total;
        }
        $query = $this->_database->prepare($this->_query. " LIMIT $this->_row_start , $this->_limit");
        $query->execute();
        $results = $query->fetchAll(\PDO::FETCH_ASSOC);
        $result = new \stdClass();
        $result->_row_start = $this->_row_start + 1;
        $result->_page = $this->_page;
        $result->_total = $this->_total;
        $result->_data = $results;
        return $result;
    }
    public function createLinks($links, $list_class)
    {
        $last = ceil($this->_total / $this->_limit);
        if($this->_page - $links > 0){
            $start = $this->_page - $links;
        }else {
            $start = 1;
        }
        if (($this->_page + $links) < $last) {
            $end = $this->_page + $links;
        }else {
            $end = $last;
        }
        echo '<ul class="'.$list_class.'">';

        if($this->_page == 1){
            echo '<li class="disabled"><a href="">&laquo;</a></li>';
        }else {
            echo '<li><a href="?page='.($this->_page-1).'">&laquo;</a></li>';
        }
        if($start > 1){
            echo '<li><a href="?page=1">1</a></li>';
            echo '<li class="disabled"><span>...</span></li>';
        }
        for($i = $start; $i <= $end; $i++){
            if ($i == $this->_page){
                echo '<li class="active"><a href="?page='.$i.'">'.$i.'</a></li>';
            }else {
                echo '<li><a href="?page='.$i.'">'.$i.'</a></li>';
            }
        }
        if ($end < $last) {
            echo '<li class="disabled"><span>...</span></li>';
            echo '<li><a href="?page='.($this->_page+1).'">&raquo;</a></li>';
        }
        if($this->_page == $last){
            echo '<li class="disabled"><a href="">&raquo;</a></li>';
        }else {
            echo '<li><a href="?page='.($this->_page+1).'">&raquo;</a></li>';
        }

    }
}