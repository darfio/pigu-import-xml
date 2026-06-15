<?php

namespace Darfio\PiguImportXml\Transformers;

use Darfio\PiguImportXml\Contracts\Transformer;
use Darfio\PiguImportXml\ObjectValues\Modification;
use Darfio\PiguImportXml\ObjectValues\ModificationAttributes;
use Darfio\PiguImportXml\ObjectValues\Errors;
use Darfio\PiguImportXml\Helpers;
use Darfio\PiguImportXml\ObjectValues\Variant;


class VariantsToModificationsTransformer implements Transformer{

    private $variants;

    public function __construct($variants){
        $this->validate($variants);
        $this->variants = $variants;
    }

    private function validate($variants){
        foreach($variants as $variant){
            if( !$variant instanceof Variant ){
                throw new \Exception('item is not a Variant class');
            }
        }
    }

    public function transform(){
        $modifications = [];
        foreach($this->variants as $variant){

            $attributes = new ModificationAttributes;
            $attributes->setSku($variant->sku);
            if(isset($variant->barcode) && !empty($variant->barcode))
                $attributes->addBarcode($variant->barcode);

            $modification = new Modification;
            $modification->setTitle($variant->title);
            $modification->setWeight($variant->weight);
            $modification->setHeight($variant->height);
            $modification->setLength($variant->length);
            $modification->setWidth($variant->width);
            $modification->setAttributes($attributes);

            $errors = $this->getErrors($modification);
            if($errors->hasErrors()){
                $modification->setErrors($errors);
            }

            $modifications[] = $modification;
        }
        return $modifications;
    }

    private function getErrors($modification)
    {    
        $attributes = $modification->getAttributes();
        $sku = $attributes->getSku();
        $barcodes = $attributes->getBarcodes();
        $has_barcode = false;

        $errors = new Errors;

        if(empty($sku)){
            $errors->add('sku is missing');
        }
        //dd($barcodes);
        if(!empty($barcodes)){
            foreach($barcodes as $barcode){
                if(!Helpers::validateBarcode($barcode) ){
                    $errors->add('barcode is invalid');
                }
            }
        }
        else{
            $has_dimensions = true;

            if(empty($modification->getWeight())){
                $errors->add('weight is missing');
                $has_dimensions = false;
            }   

            if(empty($modification->getLength())){
                $errors->add('length is missing');
                $has_dimensions = false;
            }

            if(empty($modification->getWidth())){
                $errors->add('width is missing');
                $has_dimensions = false;
            }

            if(empty($modification->getHeight())){
                $errors->add('height is missing');
                $has_dimensions = false;
            }

            if(!$has_dimensions){
                $errors->add('barcode is missing');
            }
        }
        
        return $errors;
    }

}