<?php

namespace Darfio\PiguImportXml\ObjectValues;

use Darfio\PiguImportXml\Helpers;

class Variant{

    public $title;
    public $weight;
    public $length;
    public $width;
    public $height;
    //public $attributes = [];
    public $sku;
    public $barcode;
	public $price;
	public $sale_price;
	public $stock;
    public $delivery_hours;
    public $image;


    public function __construct($data){
        $this->setVariables($data);
    }

    private function setVariables($data){
        $this->title = $data['title'];
        $this->weight = (float)$data['weight'];
        $this->length = (float)$data['length'];
        $this->width = (float)$data['width'];
        $this->height = (float)$data['height'];
        $this->sku = $data['sku'];
        $this->barcode = $data['barcode'];
        $this->image = $data['image'] ?? null;
		$this->price = $data['price'] ?? null;
		$this->sale_price = $data['sale_price'] ?? null;
		$this->stock = $data['stock'] ?? null;
        $this->delivery_hours = $data['delivery_hours'] ?? null;
    }

}