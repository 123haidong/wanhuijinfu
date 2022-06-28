<?php
namespace app\backend\service;

class HFRequest
{
    /*
     * 请求接口工具函数 
     *   */
    static function postData($data,$postUrl)
    {
        $body = [
            'merId' => '3100043001711725'
        ];
        //*******************加签得到checkValue
        $body['checkValue'] = SignVerify::signCFCA($data);

        // get cURL resource
        $ch = curl_init();
        $this_header = array(
            "content-type: application/x-www-form-urlencoded;
        charset=UTF-8"
        );
        // set url
        curl_setopt($ch, CURLOPT_URL, $postUrl);
        // set method
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        // return the transfer as a string
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        // set headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $this_header);
        // set body
        $body = http_build_query($body);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $body);

        //跳过 hhtps的证书验证************************************
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        // send the request and save response to $response
        $response = curl_exec($ch);

        // stop if fails
        if (! $response) {
            die('Error: "' . curl_error($ch) . '" - Code: ' . curl_errno($ch));
        }
        // echo 'HTTP Status Code: ' . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
        // echo 'Response Body: ' . $response . PHP_EOL;

        // close curl resource to free up system resources
        curl_close($ch);

        // log_message('info','收到新增代理商响应~~~~~~~~~~~~~~~~');
        $response = json_decode($response, true);
        $check_value = '';
        if (! empty($response['check_value'])) {
            $check_value = $response['check_value'];
        } else {
            $check_value = $response['checkValue'];
        }

        //*****将请求得到返签 解签得到返回数据
        $data = SignVerify::verify($check_value);

        return $data;
    }
}