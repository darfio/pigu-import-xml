<?php

namespace Darfio\PiguImportXml\Abstracts;

use Darfio\PiguImportXml\Contracts\Fetcher;
use Darfio\PiguImportXml\Contracts\XmlBuilder;

abstract class ProductsForm{

    public $name;
    public $id;
    public $title;
    public $xml_url;
    public $xml_url_title;
    public $filename;
    public $success_message;
    public $error_message;
    public $has_errors;
    public $has_success;
    //public $updated;
    //public $updated1;

    public abstract function store(Fetcher $products_fetcher, XmlBuilder $products_xml);
}