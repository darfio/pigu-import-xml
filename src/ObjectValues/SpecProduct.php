<?php

namespace Darfio\PiguImportXml\ObjectValues;

use Darfio\PiguImportXml\ObjectValues\Variant;


class SpecProduct{

    public $spec_attribute;
    public $spec_attribute_value;
    public $variants = [];

    public function addVariant(Variant $variant){
        $this->variants[] = $variant;
    }

}