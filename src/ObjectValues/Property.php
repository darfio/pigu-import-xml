<?php

namespace Darfio\PiguImportXml\ObjectValues;

class Property
{
    private $id;
    private $values = [];

    public function getId(){
        return $this->id;
    }

    public function getValues(){
        return $this->values;
    }

    public function setId($id){
        $this->id = $id;
    }

    public function addValue($value){
        $this->values[] = $value;
    }

    public function setValues(Array $values){
        $this->values = $values;
    }

}
