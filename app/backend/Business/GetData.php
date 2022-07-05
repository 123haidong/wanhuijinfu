<?php

namespace app\backend\business;

use app\backend\Model\Finance as FinanceModel;

class GetData
{
    /**
     * 乐刷密钥
     * @var string[]
     */
    private $sign_key = ['brush' => "6aa647e5003343328976564758fbf035", 'happy' => "474A2609FCE7C9486881F270F16F331F", 'happy_curl' => "12C306E1F1FB465D953ABF7CCF1081C4"];
    /**
     * 乐Epay公钥
     * @var string
     */
    private $public_key = 'MFwwDQYJKoZIhvcNAQEBBQADSwAwSAJBAKx3yaBjWYxNstZAzTElz0ynTUuc4C8HS4zjJdn6bBKiot/io26mtSQztEeLDvTr7eVPJYePc1CqYylTTK5eTi8CAwEAAQ==';
    /**
     * 乐Epay私钥
     * @var string
     */
    private $private_key = '-----BEGIN RSA PRIVATE KEY-----
MIIBVQIBADANBgkqhkiG9w0BAQEFAASCAT8wggE7AgEAAkEAre5oPkvXkgMJsezN
zfz2DFAjMHe48zZWkbhA8xU29x+JPZzc2gRkwE7YFOwhAi2NzbB3+wNKLGpScYST
Z0JXIwIDAQABAkEApfmKOmBPTwNdHg+2eOn6tddHLToiINzqkVW9jPnioMBBkVBt
X9T8355YR1L5nenTQ09HBN/O6PqB2N8BBgG3YQIhANOmZDZEC7wUHCO6tABvhh6f
Tfed2au3DqvyL7MvwldzAiEA0mCo5wgvZtftbW04UNbSBIeuWxBWZed9YIKcatyc
NZECIQCvw5mrOx0npuergEwlpHgUDCW6gfsXUCE+CBU20G2rIwIgMOH83RHt0bvC
k3aZa08/JYZRYR9+s9cCLvaqWbpBIcECIDGOaVQ8O+sD/l5nGSkVR/iu3cIi2aTz
rTI/kZaVLC7q
-----END RSA PRIVATE KEY-----';

    /**
     * 　　　　 * UTF-8编码 GBK编码相互转换/（支持数组）
     * 　　　　* @param array $str 字符串，支持数组传递
     * 　　　　* @return array
     */
    public function array_iconv($str)
    {
        if (is_array($str)) {
            foreach ($str as $k => $v) {
                $str[$k] = $this->array_iconv($v);
            }
            return $str;
        } else {
            if (is_string($str)) {
                return iconv('GBK//IGNORE', 'UTF-8', $str);
            } else {
                return $str;
            }
        }
    }

    /**
     * @param $a
     * ���볩������ǩ��
     */
    static public function sign($data)
    {
        array_walk($data, function (&$v) {
            if (is_array($v)) {
                array_walk_recursive($v, function (&$v1) {
                    if (is_object($v1)) {
                        $v1 = get_object_vars($v1);
                        ksort($v1);
                    }
                });
                ksort($v);
            }
        });
        ksort($data);

        $sign_wait = "";
        foreach ($data as $k => $val) {
            if ($k == "sign") unset($data[$k]);
        }
        foreach ($data as $key => $value) {
            $sign_wait = $sign_wait . $value;
        }
        $key = "16D0462C164CB0E3AD6EF2B0B9514092";//正式
        $data_key = iconv("UTF-8", "GBK//IGNORE", $key . $sign_wait);
//        $data_key = mb_convert_encoding($key.$sign_wait, "GBK", "UTF-8");
        return md5($data_key);


    }


    /**
     * 将含有GBK的中文数组转为utf-8
     *
     * @param array $arr 数组
     * @param string $in_charset 原字符串编码
     * @param string $out_charset 输出的字符串编码
     * @return array
     */
    static public function array_ic($arr, $in_charset = "gbk", $out_charset = "utf-8")
    {
        $ret = eval('return ' . iconv($in_charset, $out_charset, var_export($arr, true) . ';'));
        return $ret;
        // 这里转码之后可以输出json
        // return json_encode($ret);
    }

    /**
     * 获取电银签名
     * @param $data
     * @return string
     */
    static public function getElectricSilversign($data)
    {
        $keys = "d6ab2b50daed4633";
        $data_key = md5(strtoupper(md5($keys)) . $data);
        return strtoupper($data_key);
    }


    /**
     * 乐刷加密
     * @param $data
     * @return string
     */
    public function signbrush($data, $filed)
    {
        $key = $this->sign_key[$filed];
        $data_key = "data=" . $data . "&key=" . $key;
        return base64_encode(md5($data_key));

    }


    /**
     * 乐Epay签名
     * @param $data
     * @return string
     */
    static public function sign_epay($data)
    {
        array_walk($data, function (&$v) {
            if (is_array($v)) {
                array_walk_recursive($v, function (&$v1) {
                    if (is_object($v1)) {
                        $v1 = get_object_vars($v1);
                        ksort($v1);
                    }
                });
                ksort($v);
            }
        });
        ksort($data);
        $sign_wait = "";
        unset($data['sign']);

        foreach ($data as $key => $value) {
            $sign_wait = $sign_wait . $key . '=' . $value . '&';
        }
        $newstr = rtrim($sign_wait, "&");
        return $newstr;
    }


    /**
     * 校验签名
     * @param string $pubKey 公钥
     * @param string $sign 签名
     * @param string $toSign 待签名字符串
     * @return   bool
     */
    public function checkSign($sign, $toSign)
    {
        $str = chunk_split($this->public_key, 64, PHP_EOL);//在每一个64字符后加一个\n
        $publicKey = "-----BEGIN PUBLIC KEY-----" . PHP_EOL . $str . "-----END PUBLIC KEY-----";
        $publicKeyId = openssl_pkey_get_public($publicKey);
        $result = openssl_verify($toSign, base64_decode($sign), $publicKeyId);
        openssl_free_key($publicKeyId);
        return $result === 1 ? true : false;
    }


    /**
     * RSA分段解密
     * @param $content
     * @param bool $withBase64
     * @return bool|string
     */
    public function superLongPrivateKeyDecrypt($content, $withBase64 = true)
    {

        $priKeyId = $this->private_key;//私钥

        if ($withBase64) {
            $data = base64_decode($content, true);
        }

        $RSA_DECRYPT_BLOCK_SIZE = 64;

        $result = '';
        $data = str_split($data, $RSA_DECRYPT_BLOCK_SIZE);
        foreach ($data as $block) {
            openssl_private_decrypt($block, $dataDecrypt, $priKeyId, OPENSSL_PKCS1_PADDING);
            $result .= $dataDecrypt;
        }

        if ($result) {
            return $result;
        } else {
            return false;
        }
    }

    /**
     * @param $text
     * @return false|string
     */
    private function pkcs5_unpad($text)
    {
        @$pad = ord($text[strlen($text) - 1]);
        if ($pad > strlen($text)) {
            return false;
        }
        return substr($text, 0, -1 * $pad);
    }

//    function pkcs5_unpad($text) {
//        $byte_len = strlen($text);
//        $pad = @ord($text{$byte_len-1});
//        if($pad > $byte_len) {
//            return false;
//        }
//        // int strspn ( string $subject , string $mask [, int $start [, int $length ]] )
//        // 计算字符串 $subject 中全部字符都存在于指定字符集合 $mask 中的第一段子串的长度
//        if(strspn($text, chr($pad), $byte_len - $pad) != $pad) {
//            return false;
//        }
//        return substr($text, 0, -1 * $pad);
//    }

    /**
     * @param $key
     * @param $value
     * @return false|string
     */
    public function decrypt($key, $value)
    {
        $ret = openssl_decrypt($value, 'des-ede3', $key, OPENSSL_RAW_DATA);
        return $ret;
    }

    function des_decrypt($str, $key) {
        $str = mcrypt_decrypt(MCRYPT_DES, $key, $str, MCRYPT_MODE_ECB);

        $len = strlen($str);

        $block = mcrypt_get_block_size('des', 'ecb');

        $pad = ord($str[$len - 1]);

        return substr($str, 0, $len - $pad);

    }

    /**
     * @param $key
     * @param $value
     * @return false|string
     */
    public function chineseFirDecrypt($value)
    {
        header("Content-type:text/html;charset=UTF-8");
        // DES 测试结果
        $method = 'DES-ECB';//加密方法
        $passwd = 'AFFC9F3E0C9773C570CFF4119526BBA3';//密钥
        $options = 3;//数据格式选项（可选）
        $iv = '';//加密初始化向量（可选）

//// 解密
        $acctDataDecrypt =  openssl_decrypt(hex2bin($value), $method, hex2bin($passwd), $options);
// 解密转码
        return '['.iconv("gbk","utf-8",$acctDataDecrypt).']\n';
    }








}
