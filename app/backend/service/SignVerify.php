<?php
namespace app\backend\service;
use Shandian\Service;
use think\Exception;


class SignVerify{
    /**
     * CFCA签名 (支付接口文档中的接口用)
     * @param array $order 请求参数
     * @return json 签名后的base64编码
     */
    static function signCFCA($order)
    {
        $cert_base64 = '';
        $key_index = '';
        $pfx_path = dirname(__FILE__) . DS . 'gdzh.pfx';
        $fp = fopen($pfx_path, 'rb');
        $pfx_content = fread($fp, filesize($pfx_path));
        fclose($fp);
        $pfx_base64 = base64_encode($pfx_content);
        $order_base64 = base64_encode(json_encode($order));
        //引入service
        $service = new Service();
        try {
            $result = $service->lajpCall("cfca.sadk.api.CertKit::getCertFromPFX", $pfx_base64, 'gdzh1688');
            $result = json_decode($result);
            $cert_base64 = $result->Base64CertString;
        } catch (Exception $e) {
            echo $e;
        }
        // 密钥索引
        $kit_result = $service->lajpCall("cfca.sadk.api.KeyKit::getPrivateKeyIndexFromPFX", $pfx_base64, 'gdzh1688');
        $key_index = json_decode($kit_result)->privateKeyIndex;
        // P7带原文消息签名
        $sign_result = $service->lajpCall("cfca.sadk.api.SignatureKit::P7SignMessageAttach", 'sha256WithRSAEncryption', $order_base64, $key_index, $cert_base64);

        return json_decode($sign_result)->Base64CertString;

    }

    /**
     * P7带原文消息验签 （通知接口文档中的接口用）
     * @param string $check_value P7签名后的编码
     * @return object $result 验签结果
     */
    static function verify($check_value)
    {
        $check_value = urldecode($check_value);

       $service = new Service();
        $verify_result = $service->lajpCall("cfca.sadk.api.SignatureKit::P7VerifyMessageAttach", $check_value);
        $result = json_decode($verify_result)->Base64Source;
        $result = json_decode(base64_decode($result));
        return SignVerify::object_array($result);
    }

    static function object_array($array)
    {
        if (is_object($array)) {
            $array = (array) $array;
        }
        if (is_array($array)) {
            foreach ($array as $key => $value) {
                $array[$key] = SignVerify::object_array($value);
            }
        }
        return $array;
    }
}