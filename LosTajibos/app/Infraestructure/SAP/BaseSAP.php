<?php

namespace App\Infraestructure\SAP;

use App\Helpers\Responses\TransactionResponse;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class BaseSAP
{
    private $bearer_token = "";
    private $client;
    private $base_url = "https://20.85.79.25:50000/b1s/v1";
    private $companyDB = "TAJIBOS_PRD";
    private $user_name = "manager";
    private $password = "AddProd25$";

    public function __construct($token)
    {
        $this->client = new Client([
            'verify' => false,
        ]);
        if (empty($token)) {
            $this->login();
        } else {
            $this->bearer_token = $token;
        }
    }
    private function login()
    {
        $url = "$this->base_url/Login";
        $payload = [
            "CompanyDB" => $this->companyDB,
            "UserName"  => $this->user_name,
            "Password"  => $this->password,
        ];

        try {
            $response = $this->client->post($url, [
                'json' => $payload,
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (isset($data['SessionId'])) {
                $this->bearer_token = $data['SessionId'];
            } else {
                Log::error("SAP Login: Token not found in response.", $data);
                $this->bearer_token = "";
            }
        } catch (RequestException $e) {
            return TransactionResponse::ERROR("Error al iniciar session en SAP", $e);
        }
    }
    public function get($endpoint, $query = [])
    {
        $url = "$this->base_url/$endpoint";
        try {
            $response = $this->client->get($url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Cookie' => "B1SESSION={$this->bearer_token}"
                ],
                'query' => $query,
            ]);
            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $errorBody = json_decode($e->getResponse()->getBody()->getContents(), true);

                if (isset($errorBody['error']['message']['value'])) {
                    throw new \Exception($errorBody['error']['message']['value']);
                } else {
                    throw new \Exception(json_encode($errorBody, JSON_PRETTY_PRINT));
                }
            }
            throw new \Exception($e->getMessage());
        }
    }


    public function post($endpoint, $data = [])
    {
        $url = "$this->base_url/$endpoint";
        try {
            $response = $this->client->post($url, [
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Cookie' => "B1SESSION={$this->bearer_token}"
                ],
                'json' => $data,
            ]);
            return json_decode($response->getBody()->getContents(), true);
        } catch (RequestException $e) {
            if ($e->hasResponse()) {
                $errorBody = json_decode($e->getResponse()->getBody()->getContents(), true);
                
                if (isset($errorBody['error']['message']['value'])) {
                    throw new \Exception($errorBody['error']['message']['value']);
                } else {
                    throw new \Exception(json_encode($errorBody, JSON_PRETTY_PRINT));
                }
            }
            throw new \Exception($e->getMessage());
        }
    }

}