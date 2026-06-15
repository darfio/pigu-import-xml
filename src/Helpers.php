<?php

namespace Darfio\PiguImportXml;

class Helpers{

    public static function validateBarcode($barcode){
        if(!self::validateBarcodeSimbols($barcode)){
            return false;
        }
        //if(!self::isEan13BarcodeValid($barcode)){
        //    return false;
        //}
        return true;
    }

    public static function validateBarcodeSimbols($barcode)
    {
        $pattern = '/^[^\W_]+$/';
    
        if (!preg_match($pattern, $barcode)) {
            return false;
        }
    
        if (strlen($barcode) > 20) {
            return false;
        }
    
        return true;
    }

    public static function isEan13BarcodeValid($ean){
        if ( 13 != strlen( $ean ) ) {
            return false;
        }
        $ean = preg_split( "//", $ean, -1, PREG_SPLIT_NO_EMPTY );
        $a = $b = 0;
        for ( $i = 0; $i < 6; $i++ ) {
            $a += ( int ) array_shift( $ean );
            $b += ( int ) array_shift( $ean );
        }
        $total    = ( $a * 1 ) + ( $b * 3 );
        $next_ten = ceil( $total / 10 ) * 10;
        return ( $next_ten - $total == array_shift( $ean ) );
    }
}