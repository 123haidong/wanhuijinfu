<?php

namespace app\backend\controller;

use app\BaseController;
use think\facade\Db;
use app\backend\Business\Index as IndexBusiness;

//控制器 controller	负责调用业务层，返回组装数据给视图层或api接口
//业务逻辑层 business	负责调用第三方库或模型层获取数据
//基础库 lib	负责封装特定功能的库或引用第三方类库
//模型层 model	负责连接数据库返回数据

class Openssl
{

        //证书内容获取/补充
        public static function replenishKey($key, $type)
        {
            // $key = file_get_contents($key);
            if(!$key){
                throw new \Exception('密钥获取失败');
            }
    
            switch ($type)
            {
                case 1:
                    $replenishKey = "-----BEGIN PUBLIC KEY-----\n" .
                        wordwrap($key, 64, "\n", true) .
                        "\n-----END PUBLIC KEY-----";
                    break;
                case 2:
                    $replenishKey = "-----BEGIN RSA PRIVATE KEY-----\n" .
                        wordwrap($key, 64, "\n", true) .
                        "\n-----END RSA PRIVATE KEY-----";
                    break;
                default:
                    throw new \Exception('未知密钥类型');
            }
    
            if(!$replenishKey){
                throw new \Exception('密钥补全失败');
            }
    
            return $replenishKey;
        }
    
        //aes加密
        public static function aesEncrypt($content, $cipherAlgo, $securityKey, $securityOffSet)
        {
            return base64_encode(openssl_encrypt($content, $cipherAlgo, $securityKey, OPENSSL_RAW_DATA, $securityOffSet));
        }
    
        //ase解密
        public static function aesDecryp($content, $cipherAlgo, $securityKey, $securityOffSet)
        {
            return openssl_decrypt(base64_decode($content), $cipherAlgo, $securityKey, OPENSSL_RAW_DATA, $securityOffSet);
        }
    
        //rsa公钥加密
        public static function rsaEncrypt($content, $publicKey)
        {
            openssl_public_encrypt($content, $encryptedData, $publicKey);
    
            return base64_encode($encryptedData);
        }
    
        //rsa私钥解密
        public static function rsaDecrypt($content, $privateKey)
        {
            openssl_private_decrypt(base64_decode($content), $encryptedData, $privateKey);
    
            return $encryptedData;
        }
    
        //rsa私钥加签
        public static function rsaSign($content, $privateKey)
        {
            openssl_sign($content, $encryptedData, $privateKey, OPENSSL_ALGO_SHA256);
    
            return base64_encode($encryptedData);
        }
    
        //rsa公钥验签
        public static function rsaVerify($content, $sign, $publicKey)
        {
            return openssl_verify($content, base64_decode($sign), $publicKey, "SHA256");
        }
}
