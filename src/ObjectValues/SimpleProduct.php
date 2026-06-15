<?php

namespace Darfio\PiguImportXml\ObjectValues;

use Darfio\PiguImportXml\ObjectValues\Errors;

class SimpleProduct{

    public $id;
    public $sku;
    public $barcode;
	public $price;
	public $sale_price;
	public $stock;
    public $delivery_hours;
    public $errors;

    public function __construct($index)
    {
        $this->id = $index;
        $this->errors = new Errors;
    }

    public function setErrors($errors){
        $this->errors = $errors;
    }

    public function hasErrors(){
        $has_errors = $this->errors->hasErrors() ?? false;
        if(!$has_errors)
            return false;
        return true;
    }
     
}