<?php
namespace NewTik\ErcUaSdk\Resource;

/* * ******************************************************* */
/* 	@copyright	NewTik 2020.					             */
/* 	@support	https://newtik-opencart.com/			     */
/* 	@license	LICENSE.txt								     */
/* * ******************************************************* */

class Currency {
    /**
     * 
     * @param \NewTik\ErcUaSdk\Resource\API $api
     */
    private $api;


    public function __construct($api) {
        $this->api = $api;
    }
    
    public function get($lang = "uk-ua", $CurrencyRateDate = "") {
        return $this->api->connect("/DoExport", ['Lang' => $lang]);
    }
}
