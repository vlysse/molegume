<?php
namespace Test\Motest;

use PHPUnit\Framework\TestCase;
use App\Models\Product\Product;

class ProdTest extends TestCase
{
    public function setUp():void
    {
        $prodInfo = ['prod_name'=>'banana','prod_type'=>'Fruit','prod_unit'=>'PC','price'=>'100','quantity'=>'1000','image'=>'\public\images\Products\fruits\banana.jpg'];
        $this->product= new Product($prodInfo);
    }
    public function testImageDir()
    {
        $dir = '\images\Products\fruits\banana.jpg';
        $obj_dir = $this->product->getImageDirectory();
        $this -> assertEquals($dir,$obj_dir);
    }
}