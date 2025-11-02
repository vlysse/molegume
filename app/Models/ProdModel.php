<?php

namespace App\Models;

use App\App;
use App\Core\Paginator;

class ProdModel
{

    public static function get($prod_types, $filter=null)
    {
        $db = App::dbconnect();
        if(is_null($filter) or $filter === 'default') {
            $query = "SELECT * FROM `products` WHERE prod_type =".$db->quote($prod_types);
        }elseif($filter === 'A-Z'){
            $query = "SELECT * FROM `products` WHERE prod_type =".$db->quote($prod_types)." ORDER BY prod_name ASC";
        }elseif($filter === 'Z-A'){
            $query = "SELECT * FROM `products` WHERE prod_type =".$db->quote($prod_types)." ORDER BY prod_name DESC";
        }elseif ($filter === 'low-high'){
            $query = "SELECT * FROM `products` WHERE prod_type =".$db->quote($prod_types)." ORDER BY price ASC";
        }elseif ($filter === 'high-low'){
            $query = "SELECT * FROM `products` WHERE prod_type =".$db->quote($prod_types)." ORDER BY price DESC";
        }elseif ($filter === 'new-old'){
            $query = "SELECT * FROM `products` WHERE prod_type =".$db->quote($prod_types)." ORDER BY date_added DESC";
        }elseif ($filter === 'old-new'){
            $query = "SELECT * FROM `products` WHERE prod_type =".$db->quote($prod_types)." ORDER BY date_added ASC";
        }
        $paginator = new Paginator($query);
        return $paginator;
    }
    public function getQ($prod_types) {
        $db = App::dbconnect();
        $query = "SELECT * FROM `products` WHERE prod_type =".$db->quote($prod_types);
        return $query;
    }

}