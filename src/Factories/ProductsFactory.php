<?php

namespace Darfio\PiguImportXml\Factories;

use Darfio\PiguImportXml\Contracts\Fetcher;

class ProductsFactory{

    protected $products;

    public function __construct(Fetcher $fetcher){
        $fetcher->fetch();
        $this->products = $fetcher->getItems();
    }

    public function getProducts(){
        return $this->products;
    }

}