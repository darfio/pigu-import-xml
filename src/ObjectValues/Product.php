<?php

namespace Darfio\PiguImportXml\ObjectValues;

use Darfio\PiguImportXml\ObjectValues\Variant;
use Darfio\PiguImportXml\ObjectValues\Modification;
use Darfio\PiguImportXml\ObjectValues\Property;

class Product{

    public $id;
    public $title;
    public $title_ru;
    public $title_lv;
    public $title_ee;
    public $description;
    public $description_ru;
    public $description_lv;
    public $description_ee;
    public $category_names = '';
    public $category_ids = '';
    public $video_youtube;
    public $properties = [];
    public $images = [];
    public $modifications = [];


    public function __construct($index)
    {
        $this->id = $index;
    }

    public function setImages($images){
        $this->validateImages($images);
        $this->images = $images;
    }

    public function setModifications($modifications){
        $this->validateModifications($modifications);
        $this->modifications = $modifications;
    }

    public function setProperties($properties){
        $this->validateProperties($properties);
        $this->properties = $properties;
    }

    public function validateImages($images){
        if(!is_array($images))
            throw new \Exception('images is not an array');
    }

    public function validateModifications($modifications){
        if(!is_array($modifications))
            throw new \Exception('modifications is not an array');
        foreach($modifications as $item){
            if( !$item instanceof Modification ){
                throw new \Exception('item is not a Modification class');
            }
        }
    } 

    public function validateProperties($properties){
        if(!is_array($properties))
            throw new \Exception('properties is not an array');
        foreach($properties as $item){
            if( !$item instanceof Property ){
                throw new \Exception('item is not a Property class');
            }
        }
    } 

}