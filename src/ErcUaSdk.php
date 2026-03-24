<?php

namespace NewTik\ErcUaSdk;

/* * ******************************************************* */
/* 	@copyright	NewTik 2020.					             */
/* 	@support	https://newtik-opencart.com/			     */
/* 	@license	LICENSE.txt								     */
/* * ******************************************************* */

use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;

class ErcUaSdk {
    /**
     * 
     * @var NewTik\ErcUaSdk\Resource\API
     */
    private $api;
    
    public function __construct($config, $client = null, $logger = null) {
        $this->api = new \NewTik\ErcUaSdk\Resource\API($config, $client, $logger);
    }
    
    
    public function Currency() {
        return new \NewTik\ErcUaSdk\Resource\Currency($this->api);
    }
    
}
