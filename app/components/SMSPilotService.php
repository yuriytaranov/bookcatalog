<?php

namespace app\components;

use yii\base\Component;

class SMSPilotService extends Component
{
    public $apiKey;
    public $endpoint;

    public function send($phone, $text)
    {

        $params = [
            'send' => $text,
            'to' => $phone,
            'format' => 'json',
            'apikey' => $this->apiKey,
        ];

        $url = $this->endpoint . '?' . http_build_query($params);

        //$response = file_get_contents($url);

//        if ($response === false) {
//            throw new \RuntimeException('SMSPilot request failed');
//        }
//
//        $result = json_decode($response, true);
//
//        return $result['send'][0]['status'] ?? null === '0';

        return true;
    }
}