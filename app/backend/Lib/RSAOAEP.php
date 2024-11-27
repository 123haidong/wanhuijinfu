<?php

namespace app\backend\Lib;

require 'vendor/autoload.php';

class RSAOAEP
{
    public static function decrypt($encryptedData)
    {
        // 读取私钥文件
        $privateKeyPath = __DIR__ . '/private_key.pem';
        $privateKey = openssl_pkey_get_private(file_get_contents($privateKeyPath));
        
        if (!$privateKey) {
            throw new \Exception('无法加载私钥');
        }
        
        // Base64解码加密数据
        $encryptedBinary = base64_decode($encryptedData);
        
        // 使用私钥解密
        $decrypted = '';
        $result = openssl_private_decrypt(
            $encryptedBinary,
            $decrypted,
            $privateKey,
            OPENSSL_PKCS1_OAEP_PADDING
        );
        
        if (!$result) {
            throw new \Exception('解密失败: ' . openssl_error_string());
        }
        
        return $decrypted;
    }
}

