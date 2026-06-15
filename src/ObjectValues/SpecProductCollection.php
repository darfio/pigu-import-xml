<?php

namespace Darfio\PiguImportXml\ObjectValues;

use Darfio\PiguImportXml\ObjectValues\SpecProduct;
use Darfio\PiguImportXml\ObjectValues\Variant;


class SpecProductCollection{

    private $items = [];
    private $spec_attribute;


    public function __construct($spec_attribute)
    {
        $this->spec_attribute = $spec_attribute;
    }

    public function getItems(){
        return $this->items;
    }

    public function addVariant(Variant $variant, $spec_attribute_value)
    {
        if(!isset($this->items[$spec_attribute_value]))
            $this->addProduct($spec_attribute_value);
        
        $this->items[$spec_attribute_value]->addVariant($variant);
    }

    private function addProduct($spec_attribute_value)
    {
        $spec_attribute = !empty($spec_attribute_value) ? $this->spec_attribute : null;
        $spec_attribute_value = !empty($spec_attribute_value) ? $spec_attribute_value : null;

        $product = new SpecProduct;
        $product->spec_attribute = $spec_attribute;
        $product->spec_attribute_value = $spec_attribute_value;

        $this->items[$spec_attribute_value] = $product;
    }

}