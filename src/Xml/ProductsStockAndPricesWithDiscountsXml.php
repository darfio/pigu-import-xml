<?php

namespace Darfio\PiguImportXml\Xml;

use Darfio\PiguImportXml\Xml\ArrayToXml;
use Darfio\PiguImportXml\Contracts\XmlBuilder;

 
class ProductsStockAndPricesWithDiscountsXml implements XmlBuilder{

    protected $products = [];

    public function getProducts(){
        return $this->products;
    }

    public function prepare($items)
    { 
        $this->products = [];

        foreach($items as $product){

            if(!$product->hasErrors()){
                $sale_price = $product->price;
                if(isset($product->sale_price) && !empty($product->sale_price))
                    $sale_price = $product->sale_price;
    
                $this->products['__custom:product:'.$product->id] = [
                    'sku' => $product->sku,
                    'ean' => $product->barcode,
                    'price-before-discount' => $product->price,
                    'price-after-discount' => $sale_price,
                    'stock' => $product->stock,
                    'collectionhours' => $product->delivery_hours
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