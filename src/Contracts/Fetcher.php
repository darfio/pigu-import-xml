<?php

namespace Darfio\PiguImportXml\Contracts;

interface Fetcher{
    public function fetch();
    public function getItems();
}