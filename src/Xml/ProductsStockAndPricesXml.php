<?php

namespace Darfio\PiguImportXml\Xml;

use Darfio\PiguImportXml\Xml\ArrayToXml;
use Darfio\PiguImportXml\Contracts\XmlBuilder;


class ProductsStockAndPricesXml implements XmlBuilder{

    protected $products = [];

    public function getProducts(){
        return $this->products;
    }

    public function prepare($items)
    { 
        $this->products = [];

        foreach($items as $product){
            if(!$product->hasErrors()){
                $this->products['__custom:product:'.$product->id] = [
                    'sku' => $product->sku,
                    'ean' => $product->barcode,
                    'price' => $product->price,
                    'stock' => $product->stock,
                    'collectionhours' => $product->delivery_hours,
                ];
            }
        }
    }

    public function build()
    {
        $arrayToXml = new ArrayToXml($this->products, 'products');
        $result = $arrayToXml->prettify()->toXml();

        return $result;
    }

}