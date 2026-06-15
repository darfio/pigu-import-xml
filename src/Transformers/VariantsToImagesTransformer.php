<?php

namespace Darfio\PiguImportXml\Transformers;

use Darfio\PiguImportXml\Contracts\Transformer;
use Darfio\PiguImportXml\ObjectValues\Variant;


class VariantsToImagesTransformer implements Transformer{

    private $variants;

    public function __construct($variants){
        $this->validate($variants);
        $this->variants = $variants;
    }

    public function transform(){
        $images = [];
        foreach($this->variants as $variant){
            if(isset($variant->image) && !in_array($variant->image, $images))
                $images[] = $variant->image;
        }
        return $images;
    }

    private function validate($variants){
        foreach($variants as $variant){
            if( !$variant instanceof Variant ){
                throw new \Exception('item is not a Variant class');
            }
        }
    }

}