<?php

namespace Darfio\PiguImportXml\ObjectValues;

use Darfio\PiguImportXml\ObjectValues\ModificationAttributes;
use Darfio\PiguImportXml\ObjectValues\Errors;

class Modification{
    private $title;
    private $weight;
    private $length;
    private $height;
    private $width;
    private $attributes = [];
    private $errors;

    public function __construct(){
        $this->errors = new Errors;
    }

    public function hasErrors(){
        $has_errors = $this->errors->hasErrors() ?? false;
        if(!$has_errors)
            return false;
        return true;
    }

    public function getErrors(){
        return $this->errors;
    }

    public function getTitle(){
        return $this->title;
    }

    public function getWeight(){
        return $this->weight;
    }

    public function getLength(){
        return $this->length;
    }

    public function getHeight(){
        return $this->height;
    }

    public function getWidth(){
        return $this->width;
    }

    public function getAttributes(){
        return $this->attributes;
    }

    public function setErrors($errors){
        $this->errors = $errors;
    }

    public function setTitle($title){
        $this->title = $title;
    }

    public function setWeight($weight){
        $this->weight = (float)$weight;
    }

    public function setLength($length){
        $this->length = (float)$length;
    }

    public function setHeight($height){
        $this->height = (float)$height;
    }

    public function setWidth($width){
        $this->width = (float)$width;
    }

    public function setAttributes($attributes){
        $this->validateAttributes($attributes);
        $this->attributes = $attributes;
    }

    public function validateAttributes($attributes){
        // if(!is_array($attributes))
        //     throw new \Exception('attributes is not an array');
        
        if( !$attributes instanceof ModificationAttributes ){
            throw new \Exception('item is not a ModificationAttributes class');
        }
        
    }
}
