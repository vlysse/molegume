<?php

namespace App\Models\Product;

use DateTime;

class product
{
    private $prodName;
    private $prodType;
    private $prodUnit;
    private $price;
    private $quantity;
    private $imageDirectory;
    private $date;

    //private $prodinfo;

    public function __construct(array $prodinfo)
    {
        //$this->prodinfo= $prodinfo;
        $this->prodName = $prodinfo['prod_name'];
        $this->prodType = $prodinfo['prod_type'];
        $this->prodUnit = $prodinfo['prod_unit'];
        $this->price = floatval($prodinfo['price']);
        $this->quantity = intval($prodinfo['quantity']);
        $this->imageDirectory = $this->dirCorrect($prodinfo['image']);
        $this->date = new DateTime($prodinfo['date_added']);
        $ndate = $this->date->format('d-m-Y');
        $this->date = $ndate;
    }
    /**
     * @param string $dir
     * @return string $nDir
    */
    private function dirCorrect(string $dir): string
    {
        if(str_contains($dir,'public'.DIRECTORY_SEPARATOR)){
            $ndir = str_replace([DIRECTORY_SEPARATOR.'public'.DIRECTORY_SEPARATOR,'public'.DIRECTORY_SEPARATOR],DIRECTORY_SEPARATOR,$dir);
            return $ndir;
        }
        return $dir;
    }
    public function getName(): string
    {
        return $this->prodName;
    }
    public function getProdType(): string
    {
        return $this->prodType;
    }
    public function getUnit(): string
    {
        return $this->prodUnit;
    }
    public function getPrice(): float
    {
        return $this->price;
    }
    public function getQuantity(): int
    {
        return $this->quantity;
    }
    public function getDate(): DateTime
    {
        return $this->date;
    }
    public function getImageDirectory(): string
    {
        return $this->imageDirectory;
    }
}