<?php 

namespace Darfio\PiguImportXml\Contracts;

interface XmlBuilder{
    public function prepare($items);
    public function build();
}