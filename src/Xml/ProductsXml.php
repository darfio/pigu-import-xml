<?php

namespace Darfio\PiguImportXml\Xml;

use Darfio\PiguImportXml\Xml\ArrayToXml;
use Darfio\PiguImportXml\Contracts\XmlBuilder;


class ProductsXml implements XmlBuilder{

    protected $products = [];

    public function getProducts(){
        return $this->products;
    }

    public function prepare($items)
    { 
        $this->products = [];

        foreach($items as $product){
            $properties = $this->prepareProperties($product->properties);
            $images = $this->prepareImages($product->images);
            $modifications = $this->prepareModifications($product->modifications);

            if(!empty($modifications) && !empty($product->category_ids) && $product->category_names){
                $this->products['__custom:product:'.$product->id] = [
                    'category-id' => $product->category_ids,
                    'category-name' => ['_cdata' => $product->category_names],
                    'title' => ['_cdata' => $product->title],
                    'title-ru' => $product->title_ru,
                    'title-lv' => $product->title_lv,
                    'title-ee' => $product->title_ee,
                    'long-description' => ['_cdata' => $product->description],
                    'long-description-ru' => $product->description_ru,
                    'long-description-lv' => $product->description_lv,
                    'long-description-ee' => $product->description_ee,
                    //'price' => $product->price,
                    'video-youtube' => $product->video_youtube,
                    'properties' => $properties,
                    'colours' => [
                        'colour' => [
                            'colour-title' => '', //95% tuscias buna
                            'images' => $images,
                            'modifications' => $modifications,
                        ],
                    ],
                    //'comments' => '',
                    //'guarantee' => 0,
                    //'delivery_hours' => 0,
                ];
            }

        }

    }

    public function build()
    {
        $arrayToXml = new ArrayToXml($this->products, 'products');
        $result = $arrayToXml->prettify()->toXml();

        return $result;
    }

    private function prepareImages($images)
    {
        $images_arr = [];
        foreach($images as $key => $image_url){
            $images_arr['__custom:image:'.$key] = [
                'url' => $image_url
            ];
        }
        return $images_arr;
    }

    private function prepareModifications($modifications)
    {
        $modifications_arr = [];
        foreach($modifications as $key => $modification){

            if(!$modification->hasErrors()){
                $sku = $modification->getAttributes()->getSku() ?? null;
                $barcodes = $modification->getAttributes()->getBarcodes() ?? null;

                $modification_arr['modification-title'] = '';
                if(!empty($modification->getTitle()))
                    $modification_arr['modification-title'] = ['_cdata' => $modification->getTitle()];

                $modification_arr['weight'] = $modification->getWeight();
                $modification_arr['length'] = $modification->getLength();
                $modification_arr['height'] = $modification->getHeight();
                $modification_arr['width'] = $modification->getWidth();
 
                if(!isset($barcodes) || empty($barcodes)){
                    $modification_arr['attributes']['barcodes']['barcode'] = '';
                }
                else{
                    foreach($barcodes as $bkey => $barcode){
                        $modification_arr['attributes']['barcodes']['__custom:barcode:'.$bkey] = $barcode;
                    }
                }

                
                $modification_arr['attributes']['supplier-code'] = ['_cdata' => $sku];
                $modifications_arr['__custom:modification:'.$key] = $modification_arr;
            }

        }

        return $modifications_arr;
    }

    private function prepareProperties($properties)
    {
        $properties_arr = [];

        foreach($properties as $key => $property){

            $values_arr = [];
            foreach($property->getValues() as $value){
                $values_arr["__custom:value:{$value}"] = $value;
            }

            $properties_arr["__custom:property:{$key}"]['id'] = $property->getId();
            $properties_arr["__custom:property:{$key}"]['values'] = $values_arr;

        }

        return $properties_arr;
    }

}