<?php

namespace Darfio\PiguImportXml\ObjectValues;

class Errors{

    private $prefix;
    private $items = [];

    public function __construct($prefix=''){
        $this->prefix = $prefix;
    }

    public function add($msg){
        $this->items[] = $msg;
    }

    public function get(){
        return $this->items;
    }

    public function hasErrors(){
        if(empty($this->items))
            return false;
        return true;
    }

    public function getMessage(){
        if(empty($this->items))
            return '';

        //$res = '[ ';
        $res = $this->prefix . ' - ';
        foreach($this->items as $msg){
            $res .= $msg;
            if(end($this->items) != $msg && !empty($msg))
                $res .= ' | ';
        }
        //$res .= ' ]';
        return $res;
    }

}