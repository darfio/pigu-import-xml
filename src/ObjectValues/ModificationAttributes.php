<?php

namespace Darfio\PiguImportXml\ObjectValues;


class ModificationAttributes{
    private $barcodes = [];
    private $sku;

    public function getSku(){
        return $this->sku;
    }

    public function getBarcodes(){
        return $this->barcodes;
    }

    public function setSku($sku){
        $this->sku = $sku;
    }

    public function addBarcode($barcode){
        $this->barcodes[] = $barcode;
    }
}