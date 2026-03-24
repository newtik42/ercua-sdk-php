<?php

namespace NewTik\ErcUaSdk\Resource;

/* * ******************************************************* */
/* 	@copyright	NewTik Ltd. (https://newtik-opencart.com/).  */
/* 	@support	https://newtik-opencart.com/			     */
/* 	@license	https://opensource.org/licenses/GPL-3.0      */
/* * ******************************************************* */

class API {

    private $errors = [];

    /**
     * 
     * @var \Psr\Http\Client\ClientInterface
     */
    private $logger;

    /**
     * 
     * @var LoggerInterface
     */
    private $client;
    private $base_url = "https://connect.erc.ua/connectservice/api/specprice";
    private $email = "";
    private $password = "";

    /**
     * 
     * @param array $config
     * @param \Psr\Http\Client\ClientInterface $client
     * @param \Psr\Log\LoggerInterface\LoggerInterface $logger
     */
    public function __construct($config, $client = null, $logger = null) {
        if($client == null){
            $this->client = new \NewTik\ErcUaSdk\HttpClient\HttpCurl();
        }else{
            $this->client = $client;
        }
        
        if(empty($config['email'])){
            $this->errors[] = 'empty email';
        }
        if(empty($config['password'])){
            $this->errors[] = 'empty password';
        }
        $this->email = $config['email'];
        $this->password = $config['password'];
        $this->logger = $logger;
    }
    
    protected function dataDefault(){
        return [
            "email" => $this->email,
            "pass" => $this->pass,
            'IsJson' => true,
            'Lang' => "uk-ua",
        ];
    }
    
    public function connect($url, $data){

        $data_string = json_encode($data);

        $options = [
            'headers' => [
                'Content-Type' => 'application/json; charset=UTF8',
                'Content-Length' => strlen($data_string)
            ],
            'body' => $data_string
        ];

        $response = $this->client->request("POST", $url, $options);
        return json_decode($response->getBody());
    }
}
