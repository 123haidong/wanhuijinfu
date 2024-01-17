<?php

namespace app\backend\business;
/**
 * 合利宝插件控制器
 */

class HeLiBao
{

    // +-----------------------------------------
    // | 公共配置
    // +-----------------------------------------

    /**
     * @var string 系统正式公钥
     */
    public static $SYS_PUK = "MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAoaw6xt9jXehpxOa_h35n3C6iqFiE8P4SZZraj-G5xsM1uvwAqnyZSRNta6cs89LlM5B6bYuR-46rwXxoXfYB9HOj6BSwELVX_TONmaGDNAz_5DeK5K5vheVER8yulYZdHLtmnbzGYshZDg_cO8NO1JecstMsazohseHO4qG6yaHzKENrgnPu53bJaKuTZ8SqiTP_LwwDuukeQ-boLfyc6qcmKpv1sdT1Z-EBlxn7AiNhheFq1hIem98X--1jtvB9gMFgsHhRBJ1nVvJA0H-JrrV5fmEKzJCP4y1TG-PIJroqzv8BicW7DexUIwE0nK3xzblxV0RYo8TOfDz-FJQiFwIDAQAB";
    /**
     * 合利宝官方公钥
     * @var string
     */
    public  $HollibaoPublicKey='MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAoaw6xt9jXehpxOa_h35n3C6iqFiE8P4SZZraj-G5xsM1uvwAqnyZSRNta6cs89LlM5B6bYuR-46rwXxoXfYB9HOj6BSwELVX_TONmaGDNAz_5DeK5K5vheVER8yulYZdHLtmnbzGYshZDg_cO8NO1JecstMsazohseHO4qG6yaHzKENrgnPu53bJaKuTZ8SqiTP_LwwDuukeQ-boLfyc6qcmKpv1sdT1Z-EBlxn7AiNhheFq1hIem98X--1jtvB9gMFgsHhRBJ1nVvJA0H-JrrV5fmEKzJCP4y1TG-PIJroqzv8BicW7DexUIwE0nK3xzblxV0RYo8TOfDz-FJQiFwIDAQAB';
    /**
     * 接收方自定义公钥
     * @var string
     */
    public $ReceivePublicKey='MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAwDLByYs0tKDnvIOIM8sBWAyD4IkP6NsRqieH4QFUQHemmL07DnhgyxhDh23gGp7BlkPhJI1ujKHh0D51DrSIK9HErxDQ0mhRLS3tabWCV+PCnib+hKCSZ58r/zX7UywGFUD8cFt8riTOowD6l/uoyrM3i94Lc1HNXBXkjzv7n29xjWuAgL/n3piWReXaSnCL3diyydjQMOICPtXJmhfp56KLnJHWvrKmgw05hC/9n0kCipcXjUjAAz3JwHRlVq93U0NG59ZmGVwr0Gw5IDw46AaGAobLJL/erGmI9wb0BRIy/m4PNvlAfE1lKFHOs1YzvbjEA0QLpOP6yrbYE+c2iwIDAQAB';
    /**
     * 接收方自定义私钥
     * @var string
     */
//    public $ReceivePrivateKey='MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQDAMsHJizS0oOe8g4gzywFYDIPgiQ/o2xGqJ4fhAVRAd6aYvTsOeGDLGEOHbeAansGWQ+EkjW6MoeHQPnUOtIgr0cSvENDSaFEtLe1ptYJX48KeJv6EoJJnnyv/NftTLAYVQPxwW3yuJM6jAPqX+6jKszeL3gtzUc1cFeSPO/ufb3GNa4CAv+femJZF5dpKcIvd2LLJ2NAw4gI+1cmaF+nnoouckda+sqaDDTmEL/2fSQKKlxeNSMADPcnAdGVWr3dTQ0bn1mYZXCvQbDkgPDjoBoYChsskv96saYj3BvQFEjL+bg82+UB8TWUoUc6zVjO9uMQDRAuk4/rKttgT5zaLAgMBAAECggEATwVPWY7rZ4x0WrR1jl3bupjCq9GOgf134M6J9j+2pR7MlyXOHx/tI/Ng6FCLgEZfb2mPKpkfp6BzGExlkls1VVbUl+nBAZE0NvAYGYswAPS6so1zvZHLP+FYlIBcSZDjG1/xqjxjIbIuZyRi45PrjRNsNgxgBtTOKxsxMpbF2IGh7aamrORu2wpBQ65mZ+H6uXjF0l45yKyxafiSCQBYojYGvGgUiglzIXtQZH0pOpQ+Uzlgugpj+dPGOK6UsTwSnHN6wbpgYpOo46uVrMhvcRyfoD2gp5KUbBeVAhPYYTVvYGhIqoyG0tMuUE3fTUPEGzdj6cKCrBRCuxt0JklmYQKBgQDZa+pEZepo0fYMn/H9XajJTStml18+5MSI4Whnh5hZnZTh6hLqQ/D5WOSwBVpAZURk76mYIorWwgt8Ewzpko1nFNZOZzYOV4JFhB6+yJSknuXhXDWM5kNsW2++kThOWqW21vLFY5o2naa2hNeqT5IGK//VvTXc2g3UHyNHfRoDOwKBgQDiTRuvz3GdzI9rSy9PEyQaNMBrh5LKdI4/hu1Urh5MLChQL46Zw55ZyTeT/ukRCTUvUKcsSkkvCUbmmTUT9jbVcC5A9C8I5pcpS3i48J3z6AdCaY6emYLqqqAmN4yOExsRFz91/yPHPxzwEPQWz8y3OhxHnjqHUMU7XAsN6sPE8QKBgQCq1wj1Rb+zLYfQ070qAPYnduOrcTX+DXQAul13PCyR/iiGe47xVQF8bEUFqq8H+oqLZWY1jK7boQ21KKL0xZsmbFEYujDXhBtw1Cf0cVebIuAu/G13kVdZRV/AtgswRjoAOVX5lBIQ6D+fGzL7OBrdjqUwJcS1DQHgs7bc7YgLEQKBgFcetD/0rpq/O59krGvWxJlKIaHD6aEDShfuy8ND3OoaPdLQ3CcaBgYuzrSs9/DVCKKUfCcy2gW/non8BVEQAoAc1dGvr8PPcfY11d3s1AIoG1NX683m712EHm9YB0ZS2KK1vnqgpJd6FpvdCvsVOIx5VJXFtmaNk8CMaL0M2h0hAoGAGWLEqbIy63P2RTlgU4R6zXXHgzvF5xHBLyjd4xHdLB5WrDXkbz+fuK77lTYZU43yjkBK8fvSZnpv4//Lm+xIpLbQz2FBIeUYHZpugh+gp0MXRA1ovTSyvY3hAj/QkIOh5kmSAKQs4GUP+Ncey3oaKhgsk1M9qQk3U/MAgvcl/w4=';
    public static $ReceivePrivateKey = "MIIEvQIBADANBgkqhkiG9w0BAQEFAASCBKcwggSjAgEAAoIBAQCxp3sPnhCQ5Ru1q6DW9SKwAKUHGNwQq+vyWTkz0yrvGa+WEjpUkr/vfdnVXWL2mAlVK+D08h04KMWKsXZcqL6wIgCnM8yXATJ7vZygYS9yzCtmifsH4auIUP+4yaqDmRuBTCh20G4IEnpk88MuM1g3qgEUhMGhvQFiMGfspZIo8ZBExjTHfKQkP/hJw2fL1QHQmBt/h5CkIreSGixlBERfpBUjUc5WST+FQYJ4T5DzRwWr/F7O6MuOYiYBAlSvKivAWcmSwi5sD8GC3hgaLb78xtTTmVFy869RYSZk6XYztJsd6FSLdWbr84OyIFU419dVkrEbMRB3PcWF043BcvLjAgMBAAECggEAd/NXWfIlyU+IaB+cF8eoRiIJS0NzwyXxx86Kmv1nrc0wCyn/jH8RbUkSPcgyO8Hn+0QHPhwDspmE1+J+wo2FQzOSMVL+Pq8mQPqDuJ4mBWLpovBjOK0cvovCPiicIwLL2X9sitysjnK7hVI5ZQZx+BOnaw1AGE6fkoaQhO4+Q7nD+qVTxQ2mNKX36cSwaCvQ0sidksWU15rttPH65yn2yfcPmCUPZ+BACM6TGt2Cd4boyHt4Bb6OB1ibwI3EndcxPOKkNDYbQYxHGLoT6ydhq5PUsXUr/jr39ZXJP5V2M/B6I6SXjhCkHZHPhrW4qT0OfM8VkdqgqIpq1rQEA2A98QKBgQD2BmHGOywbIZrOQMDpQawsxDfWdGOZBn3o+yABTXDZ0uw4UzXi7A6JaYuYsxUe6KF5a4h5iuiBzEccfeS5IobcAn5NwlLuCLQCe2DYm9Rt6ji2gWT100fWQiFBo2LOZrmvMg7nGRvrjFJYYMIIAfBgxMZo9nXDbQObLB2Od0Rb5QKBgQC423HCP25hT0+keh7jOOXSLOSLAMcyPL277VSg2ewsum9Ca01RMkCurH2Bw+3IS2k6eWDzmDhoLY7sEd18745ooSyrHCajKyOxw3VyGKij3cXaQVjO/Hw43HHIAbFLYMeDSZcb/009Of2ioY6fyddS3vuvOIEzrpTn5NTFW/P3JwKBgGBlE74lxRxESHFzsaIzFxDbOL2QEM4OWxsD+gBIpWTTXbab88sbjn6MmiOUVzwrDcmTNn/Yy0zAC0TAlvNq8cgWOgKhlvio9E7cpI96TvtaACqR/ErNI6JxerJLIBWa7joUtP4bOnNKIaF7F8snZ1WjA9JwbqfJeNY9rL77QA95AoGASjP0Rxf1M+SFQK2wpl8ZibNxjgai7xyIwN30oZi4f//aV1wBLj2wzyz4OFWwpjz3IXzFmSKaSd83xrUpJlR24rMH3iuvqsHPUzT1ePZDA3wrRoACqRuataxvk+xyAaL4k0+/84IYvCICGP0m5ic8YsyVVPGmk1tZ9HfbnNlbZfMCgYEAqGbZF1RWQ3IAMV0hBgGO7jlC4VgXN4wUH+4smjE9MFKVkV0vbhwPg7Saak8eNryC2AK+D/rqFp43oO3OxdoK6ZDJ2/7PR56WzWEaC/GETSsNdvycEhgPTZCOuB9A5wZ8TVlRjQRW3dNddC3WAuig5C4y5d2B8XHHdPCYSqrxppA=";
    /**
     * @var array 机构代理商信息
     */
    public static $orgNos = [
        "A88888888888888" => [
            "MCH_PVK" => "MIIEugIBADANBgkqhkiG9w0BAQEFAASCBKQwggSgAgEAAoIBAQCcslgzkQBxZw08G1juA_jqAaqudAFqeTwDp6eNn3nvVT7Ctxopuf7BkaNcJ93KhHELzWx8lJH8Ov6kxiBBC4HtaeID74gm-GHFOxL9rcNN_fBCUyq2RJi3-qKRD66b6SBH0Mw4GFEKlYIDoNo-AeGEWvlfJPSvh4k7h4sFZr036DQQzPXl-9OWtmSxAX7nXQEAw7OZ8kxOvWNGeCnG1XJQhdbGPrAn9shmX7ZPJ-fgzEOPbz46amyJ4cP5Xn7agkhPxtItZybRUAZIYNzmlw5BYsHdenSSXivTzijupxmMgJQlcqRf7Q5SZvCdRVty2TND3gV-yf0h9r4MgV3P58EtAgMBAAECggEASJW8kbZ7dAx-bvdkDG0-onc_LyyBc2bRTAgfb1UOULU2K1BSCD4mKlhiSdAVxzfufb8cn-DadvKE_qLgUgEYoHdJwPT2Jscr0wb4VxZkv_3_i1mnEWNZMvAg2f1frs0grOOlld59u99hqHicX9jTNFJH7bDav2yTP0YcOdZLlFd7ajSUc8PE5qBNWXYE2asaH6I7AmTM38wZdWntfYKLO_vDmcKrCWB2md4BnTLm4kZeryKY3GTBznAAjczf1WIbMNBa-Q_PKTHgpYW4FhgGNW_3hnYc41wNuHvsEsynLR252ovyrXo_ZqTdpns4gASWg4plZ1HoBCyG4nJ9Mat7aQKBgQDbCnvCsORQZweHqgo6dEiepPZPphT69GLlrUxUbmR0C3b81QPS8YsxGKR_Iux79zOuCWOC7Fvm1VuMR721N0_SdoNfSMpS9aNSFN2etV5CDIt7qLEE3s72x4PFd-JY-8qYp8ydY2uVnXsaufdFu3IJ9MLUeO8N3lePYZ0_0t-V7wKBgQC3IuMhfu09-_Jb5Ar_TdMIUyoLJqXah_dYXRW_upBj7hMfLcZET3g5MR9ZjRpHwo8UrRQUf2h7DZNDVSjtpJjyUxG7O9Eot2Ns0KUCwpnJv6RIMVUfAUAZb09111Vw09x-quq-VcQ794U9oe1nb4wTQ8x5Ab7xkvO8jEkgiKNWowKBgBi1kQqAa_EJ_lZ2fxri_UIwN7z6bkl1AicIqqCnp1tT48NXwEuuhdYvAnd5GBZP55uNYZVmVmOu09n6SdNEfxOt3NoF2xUKsrbStcFukkh_I8j6WaXEALLkBOBkyrrhBJS98R4cFgnVrwpvyg4qvA2Vd9kCH22AFH6PM278uc4vAn9V2ASfrt-GLpNsf3ioM9K4FEOg9nzH8vP-d6O6O7lzHiXYd5x4aMfyBxSq5XlsKcbn6jl_YjmXdMWSylhlDMKk1Et7eI6Sh2QTnbm7kXyFFU_shzNfVTa2tXaJxmZGfQjeVz-x-IIDmgLa4Qxnb-I5JY6zKh5XHosh1qBwn5vxAoGAITYGn_fEoBrvz9uUeaFQTAtitvlSRSSYFCMluS-YefUwTWrx8LwniYw6x82KmN_EmA2oQ8x_TAxeSSSXIXd4lzreifvRNE2yLoaO0sIpBa0DlBlmKzDVZz4IPj9N16QT1nwKTdFsBe9vf9oiDCjuQ_UibYzwDIj81iFxTPEyjCw",
            "MCH_PUK" => "",
        ]
    ];

    // +-----------------------------------------
    // | 公共方法
    // +-----------------------------------------

    /**
     * 获取签名拼接字符串
     * @param array $data
     * @return string
     */
    public static function signData($data = array(), $butKeys = "sign", $filter = true)
    {
        if(empty($data) || !is_array($data)){
            return "";
        }
        if(!empty($butKeys)){
            $butKeys = is_string($butKeys) ? explode(",", $butKeys) : $butKeys;
            if(!is_string($butKeys) && !is_array($butKeys)){
                $butKeys = [];
            }else{
                $butKeys = is_string($butKeys) ? explode(",", $butKeys) : $butKeys;
            }
            foreach ($butKeys as $butKey){
                if(!empty($butKey) && isset($data[$butKey])){
                    unset($data[$butKey]);
                }
            }
        }
        array_walk($data, function (&$item){
            if(is_array($item)){
                $item = json_encode($item,JSON_UNESCAPED_UNICODE);
            }
        });
        if($filter === true){
            $data = array_filter($data);
        }
        ksort($data);
        $signData = urldecode(http_build_query($data));
        return $signData;
    }

    /**
     * 生成 sha1WithRSA 签名
     * @param mixed $data 签名数据
     * @param string $privateKey 私钥字符串
     * @return string
     */
    public static function sign($data, $priKey)
    {
        $data = is_array($data) ? self::signData($data) : $data;
        //这里他是拼接成和pem文件一样的格式
        $priKey = str_replace(PHP_EOL, '', $priKey);
        $priKey = strtr($priKey, '-_', '+/');
        $priKey = str_pad($priKey, ceil(strlen($priKey)/4) * 4, '=');
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" .
            wordwrap($priKey, 64, "\n", true) .
            "\n-----END RSA PRIVATE KEY-----";
        $key = openssl_get_privatekey($privateKey);
        openssl_sign($data, $signature, $key, OPENSSL_ALGO_SHA1);
        openssl_free_key($key);
        $sign = base64_encode($signature);
        return $sign;
    }

    /**
     * 校验 sha1WithRSA 签名
     * @param mixed $data 签名数据
     * @param string $sign 签名
     * @param string $pubKey 公钥字符串
     * @return bool
     */
    public static function verifySign($data, $sign = "", $pubKey = null)
    {
        if(is_array($data)){
            $sign = $sign ? $sign : $data["sign"];
            $data = self::signData($data);
        }
        $sign = base64_decode($sign);

        $pubKey = is_null($pubKey) ? self::$SYS_PUK : $pubKey;
        $pubKey = str_replace(PHP_EOL, '', $pubKey);
        $pubKey = strtr($pubKey, '-_', '+/');
        $pubKey = "-----BEGIN PUBLIC KEY-----\n" .
            wordwrap($pubKey, 64, "\n", true) .
            "\n-----END PUBLIC KEY-----";
        $key = openssl_pkey_get_public($pubKey);
        $result = openssl_verify($data, $sign, $key, OPENSSL_ALGO_SHA1) === 1;
        return $result;
    }

    /**
     * RSA加密
     * @param mixed $data 原始字符串
     * @param string $pubKey 公钥字符串
     * @return string|false
     */
    public static function encrypt($data, $pubKey = null)
    {
        //拼接成和pem文件一样的格式
        $pubKey = is_null($pubKey) ? self::$SYS_PUK : $pubKey;
        $pubKey = str_replace(PHP_EOL, '', $pubKey);
        $pubKey = strtr($pubKey, '-_', '+/');

        $chunk_size = ceil(strlen($pubKey)/256) * 128 - 11;

        $pubKey = "-----BEGIN PUBLIC KEY-----\n" .
            wordwrap($pubKey, 64, "\n", true) .
            "\n-----END PUBLIC KEY-----";
        //从证书中提取公钥
        $public_key = openssl_pkey_get_public($pubKey);
        if(!$public_key){
            return false;
        }

        //加密
        $out = ""; //输出数据
        while(strlen($data) / $chunk_size > 0){
            $_data = substr($data, 0, $chunk_size);
            $return_en = openssl_public_encrypt($_data, $crypted, $public_key);
            if(!$return_en){
                return false;
            }
            $out .= $crypted;
            $data = substr($data, $chunk_size);
        }

        //释放资源
        openssl_free_key($public_key);

        //base64编码
        $out = base64_encode($out);

        //处理特殊符号 '+' => '-'、'/' => '_'
        $out = rtrim(strtr($out, '+/', '-_'), '=');

        return $out;
    }

    /**
     * RSA解密
     * @param mixed $data 加密字符串
     * @param string $priKey 私钥字符串
     * @return string|false
     */
    public static function decrypt($data)
    {
        //处理特殊符号 '-' => '+'、'_' => '/'
        $data = strtr($data, '-_', '+/');
        //base64解码
        $eb64_cry = base64_decode($data);
        //拼接成和pem文件一样的格式
        $priKey = str_replace(PHP_EOL, '', self::$ReceivePrivateKey);
        $priKey = strtr($priKey, '-_', '+/');
        $priKey = str_pad($priKey, ceil(strlen($priKey)/4) * 4, '=');
        $chunk_size = ceil(strlen($priKey)/1024) * 128;
        $privateKey = "-----BEGIN RSA PRIVATE KEY-----\n" .
            wordwrap($priKey, 64, "\n", true) .
            "\n-----END RSA PRIVATE KEY-----";
        //从证书中提取私钥
        $private_key = openssl_pkey_get_private($privateKey);
        if(!$private_key){
            return false;
        }
        //解密
        $out = ""; //输出数据
        while(strlen($eb64_cry) / $chunk_size > 0){
            $_eb64_cry = substr($eb64_cry, 0, $chunk_size);
            $return_de = openssl_private_decrypt($_eb64_cry, $decrypted, $private_key);
            if(!$return_de){
                return false;
            }
            $out .= $decrypted;
            $eb64_cry = substr($eb64_cry, $chunk_size);
        }
        //释放资源
        //openssl_free_key($private_key);
        return $out;
    }
    // +-----------------------------------------
    // | 测试方法
    // +-----------------------------------------

    /**
     * 签名测试
     */
    public function sign_test()
    {
        echo '【签名测试】：';
        echo "<hr/>";

        $data = array (
            'reqData' => 'RiYNG71iPwyHrpDVDgRDqZONT_OzhM8_PKgyql8TBlDsEEI9TiFX1ax-t4MQZWtkqObTr5WTS_Um9dZYMalW693PnBT8ORyV42lbY94uQAkyEE41CjMWo9_IiBBr49WKqhICAPPszYNHDm911QxdxmM-ptdRjXBsa4b8UBBfWFQbuqnDVGWu6024zt6H0k3ybL-zxot-GnNC1or6BGdvfyT_mkp4BkIZzIqbGMnE5jeQCFs-wYBJ5t6JOdnBKhqvcdoC45mBz3cYiv0N1Iy9Epe0zM89p4C6CUItSp1Gjt4Dq489tbieX5tb2L0BimxDrokSAPK7LucJ-91fYRVf9Q',
            'orgNo' => 'A88888888888888',
            'sign' => 'KTw4dtKUzOSEHaXNFvIhveoGJ3HPfyVaEu8eDMS4eULfGwO1HfJUZJJUQpjy9k4v4e/zjkDKTiL2lXUZn6tdBftkGQMGj6jZb1KTavVjyEuiJJHbMPW5AqzmRhJhtZj6pjJyKd3oRnA608YF1RY/xwXn2ESjvwShMbNymo0nWlYJgC2Ca8YLzcufWzflr0/zZWaWgtolMBSgQ4+/wrYsuMwBEIgelpK/gecndHFrfxhhOxNVGesyewOLtKp0bm66wzqV9fgl9tOf9PfM3oDnxPOG96x3kTtTMvQsdxVfsKHEyQWYkSyx2vqh+Wr36pmBpqx5nwMfB2jOgS4kw+G6VQ==',
            'signType' => 'RSA',
            'version' => '1.0',
            'reqId' => 1679975540578,
            'timestamp' => '20230328115220'
        );

        $signData = self::signData($data);
        echo '签名字符串：';
        echo "<br/>";
        echo($signData);
        echo "<hr/>";
        echo $pvk = self::$orgNos['A88888888888888']['MCH_PVK'];
        echo "<hr/>";
        $sign = self::sign($signData, $pvk);
        echo '签名：';
        echo "<br/>";
        echo($sign);

        dump($sign == $data['sign']);
        echo "<hr/>";
    }

    /**
     * 验签测试
     */
    public function verifySign_test()
    {
        echo '【验签测试】：';
        echo "<hr/>";

        $data = array (
            'orgNo' => 'A88888888888888',
            'resultCode' => '0000',
            'sign' => 'hTsL1YIbmwtoOmxGCXREMNDFUbRvEPHCnmNax4JO7sqiYOnJKYPolpvmdyYNCucEWzSmn+/Dkke6JvFw8xp/+y5wNEueZktM0K4CT0CIdl7WdH4vF1fq4trJ3vrtgahykJVqat/Zl2hmQG/OeF1jgAtrgdEvx48LkQBfR7CG/BtVdVxDtEJDrYneE5CbvFX8x7rb3mM4u15J4rK3Dee2VWnyxCNU+UhmNZ/MYwRAGc1R0GodeRFMrsIDS1kjXN8Hh0ZImquUl96zzCE2AA3lbpFyiAt2xITSBp5/k0483aQC78Gdn0hrQALpGAFLnr8qF2SVbJqZCzpv32Fg7vLKzA==',
            'signType' => 'RSA',
            'respData' => 'YcX9VehpVOFhmw1cz0PPuYCJ5v1nAnbQTvzMcW0Y3wvkmaaRREG98ou3SXuDTFMXCsNtAfmlzRScIddiz06qSKkGd7PO94ppCbI4dKn3efEnfOnLouIYqAAnmOYp7iiCYUK8LScAnQQk1D1JFc6vE8KLrQuHYw-8bFacbTdN20vescCIvCQu0wlnbimWPJxnO5pPfLjnHHTBDed_SnCJomJM4m8mL_g8uUSiXaXZW12yJ2o68tpF2USkzIywwLphHvixxCzgroJTVRXdVfwhc51ErEzSDSNjRB7iLD2UdHrmyuDwIU9NgLFxxgf1cmjfeVuYNuf_Ph4qz6GjlAdFpwTgDWvklioZcYDFsA1DNRAMB1KHibTv4cGucXG5QqsaV7RF13UY2X5LGY6fZViIhV8JTMoc-n3wvRX8n7NmVtglPNPUGuy_2nI8jXRpKckyvgeeh1vQX_R9gxZnw86hyJH3saT1dL7-CvVFkR_m2VXyolun7oGcJR2HV7OYbzjGiiOFOHJcVp8I6SgZNAQiGemrVNaG9DvkZIlcy2HRYQDv2P9QhRnKoQH2B8TlTAZv0nKmh4DDbryH45wVlNMGLZk-Mg2xEoSV3vRoiRh5t2CkFwwL4Zc1s-nEsKC8fqDdxUcxR3Q3ocYiRjqTgZByj0K96JAvUxPh9T_hTXX3CFQ',
            'reqId' => 'F4154E6370D64F19BC39BD87EB4272F7',
            'resultMsg' => '成功'
        );

        $signData = self::signData($data);
        echo '签名字符串：';
        echo "<br/>";
        echo($signData);
        echo "<hr/>";
        $result = self::verifySign($signData, $data['sign']);
        echo '验签：';
        echo "<br/>";
        echo($result);
        echo "<hr/>";
    }

    /**
     * 解密测试
     */
    public function decrypt_test()
    {
        echo '【解密测试】：';
        echo "<hr/>";

        echo $enStr = 'YcX9VehpVOFhmw1cz0PPuYCJ5v1nAnbQTvzMcW0Y3wvkmaaRREG98ou3SXuDTFMXCsNtAfmlzRScIddiz06qSKkGd7PO94ppCbI4dKn3efEnfOnLouIYqAAnmOYp7iiCYUK8LScAnQQk1D1JFc6vE8KLrQuHYw-8bFacbTdN20vescCIvCQu0wlnbimWPJxnO5pPfLjnHHTBDed_SnCJomJM4m8mL_g8uUSiXaXZW12yJ2o68tpF2USkzIywwLphHvixxCzgroJTVRXdVfwhc51ErEzSDSNjRB7iLD2UdHrmyuDwIU9NgLFxxgf1cmjfeVuYNuf_Ph4qz6GjlAdFpwTgDWvklioZcYDFsA1DNRAMB1KHibTv4cGucXG5QqsaV7RF13UY2X5LGY6fZViIhV8JTMoc-n3wvRX8n7NmVtglPNPUGuy_2nI8jXRpKckyvgeeh1vQX_R9gxZnw86hyJH3saT1dL7-CvVFkR_m2VXyolun7oGcJR2HV7OYbzjGiiOFOHJcVp8I6SgZNAQiGemrVNaG9DvkZIlcy2HRYQDv2P9QhRnKoQH2B8TlTAZv0nKmh4DDbryH45wVlNMGLZk-Mg2xEoSV3vRoiRh5t2CkFwwL4Zc1s-nEsKC8fqDdxUcxR3Q3ocYiRjqTgZByj0K96JAvUxPh9T_hTXX3CFQ';
        echo "<hr/>";
        $pvk = self::$orgNos['A88888888888888']['MCH_PVK'];
        echo $str = self::decrypt($enStr, $pvk);
        dump(strlen($str));
        dump(json_decode($str, true));
        echo "<hr/>";
    }

    /**
     * 加密测试 RSA1024
     */
    public function encrypt_test1()
    {
        echo '【加密测试 RSA1024】：';
        echo "<hr/>";

        $pp = [
            "MCH_PVK" => "MIICdgIBADANBgkqhkiG9w0BAQEFAASCAmAwggJcAgEAAoGBAK3CI6f/X1k7fokEB8Y+P9i8rA8iYDOOp75JbREzogwHg9xb1HukXtXIPxFFpBXM9vz6hGqUivPORb6or71hgSx9MB6rRWpPIqdRlZvMIdIZU8iwRMM8c8GCg+0zJRrcUX5pFnawgvz2MWXyXvc25zM2RZZQeIUNBl8ESqQTyKP7AgMBAAECgYAKycP2+UcNPkFj9mkZKOJD7artIaBBczj8+ogYClGkV48bTmRJ7PGqak1oIB/I7rnjCRbRmzlpW8Q+yzBmHLitVONp9KIDV5hw1zLUxiAxzAD2npyGGtWOvef81yZ6kmbSlwUxaijR5xxhvEmvSdYIqW0AN4lomkT25+k7KDQxiQJBAPnax8tr8G5fknkH/gh/XgKxDRX5Uyt8IAQID7vVW8xZNThx1yw8LItzNm1hEAPII0uJ1LrIcyNJcTTQz5ltBB0CQQCyCDc5sZb4Hfc8W0lFvoSveHpS8LuKmkrEtrTQgSbhEtYg/a7YgTHwazX1JG7/846JDE88Huq8x/2sPCtV+Jz3AkAGt60beQFz1jn36xEXZWU/qUbyyktEJgguU5EouanIKrXVmKnyVIPWE/joo+1sTJs2UrRXeUAvOLBEfUC3nUi5AkABth6ByXlADVmxFNeRehFgdnIGlhXXcUBCv9bhIjyzcTDpxEaIAkXun7k3EBCZGUhHfPzOASYUhn+jxjhMbUVlAkEAmvUg0Kc9yOvLcB9t3bYF8YMTGihmJllEC3DxSLbU97eyOOhy2Y1BVntcn1FcW7jjCAt5di92zHU/5qoW0EBHAA==",
            "MCH_PUK" => "MIGfMA0GCSqGSIb3DQEBAQUAA4GNADCBiQKBgQCtwiOn/19ZO36JBAfGPj/YvKwPImAzjqe+SW0RM6IMB4PcW9R7pF7VyD8RRaQVzPb8+oRqlIrzzkW+qK+9YYEsfTAeq0VqTyKnUZWbzCHSGVPIsETDPHPBgoPtMyUa3FF+aRZ2sIL89jFl8l73NuczNkWWUHiFDQZfBEqkE8ij+wIDAQAB",
        ];

        $str = '{"resultCode":"0000","respData":"{\"merNo\":\"M10000000009103\",\"serial\":\"2a02e18c018442ab8a83485010226ad8\",\"phone\":\"188****1628\",\"respMsg\":\"成功\",\"retCode\":\"0000\",\"merStatus\":\"2\",\"orgMerNo\":\"92345329\"}","resultMsg":"操作成功！"}';
        echo $enStr =  self::encrypt($str, $pp['MCH_PUK']);
        dump($enStr);
        echo "<hr/>";
        echo $str = self::decrypt($enStr, $pp['MCH_PVK']);
        echo "<hr/>";
    }

    /**
     * 加密测试 RSA2048
     */
    public function encrypt_test2()
    {
        echo '【加密测试 RSA2048】：';
        echo "<hr/>";

        $pp = [
            "MCH_PVK" => "MIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQDRIqOYH7vt3d2W3sdyFTgD2R9jiudaOnLPKwuu0mWL6phsah/D/IRMzYsFlrcvQ0ZYaBsrR/xUkEXQapNE7dKbKF2P3/aFi0z21aLBY9LIPQN7VzWHuGU3haihKDMz9FxM0I5h+UdTJGPBGFmpC0LGlIyViwU0/VmdEmUQVx3cCzY1MF+Eyu1YKzusOYngFYakTL/4xmAKrnXh+BMP4GBi+RiApEy8Rqsyy2VrXDX9OVPFiOZiuM6892HHek1CwMz4zTwipP19nH/TX+BA50I91VEgqhKQP1plsbwayLHaH44qsMsxKtyaEytkYi6wK0/MW0uR9Ezm7t9uZjySWu1JAgMBAAECggEAIeIU0z7A+ebqUdlCQw+BBc6VsVD97rZth3cX63kXDrYxf88p2lz9Klxa28rxXuztZsFnNXnyPdkqFnxN4+sMJitCDV9h130cORmfxulfayXHfKJCf/y2GWrESWfz88Txd1iK2QDEN4o7xzsku6ihZv8GT+w4Kb+qVzJ1wVH7+nxjS5G9AK+ziQigQHHWFk7Cxfj55ZK6oiPKrb8DGaZn5s1Aw+DzindC8EgxAEzp2VbHypabnPSKRbczFGsUMTeI4LkfFvL0F2ND+KxszOEhniSuskRszCBli7LA3/QfPyJQyqi6FsEC6rQH5pzfHtdgkkl0wBTkUgqPnuxPyBWUAQKBgQD7wMpU7uS1hP5dBQQR7Bue4clStppF8zpbEJluoG+Ugrg7I3Ww9lPfllFAk9MafcNIiXNyXSoJ4Oo8nm8VhX4znOC4mMEr8pRfuu5spT2A1tZgqcNhZkFQONegSB7t/6sEgsbUBGgc0vEszxqYfp2e+LgHuaVyRb1/B4UeHFd6QQKBgQDUqc0rjstB+0pZcZYKWHI8g02RdV3ogCEAgDkO/E2bShGF6fFuaYofxCKLopeR3zX6//Ge8rMxluqmD8XQfj5ByQu3eEngDJDw47qpiOg8kt5rNa4/vL7IcvTnum7DV0JXrS531p0ANOgqA4pICS5sErV3mJ425na5nw6rfrVhCQKBgQDRIAzzEJ8byiYhzxDacm9fQ9+gvd7ZTHqlOty5cLw/eXbgaUxSe8ygZpWIN0OdNesKTmOAFLPfEN6DDHjqP8Hdzes+bGXKw+9MtlNoHLtCUzQxh9OtDOwkX5N+qWpH+aFuVdQkOqThjLiaqE9HbaYxcBovEJ/GlPgclXqW0KQ6AQKBgEKKZtIMOfkJQbg+3C2cgxIAG5M54ApRnQHlHPVdaIMAZ/84tfxQNZG+8vgyBa704pUI5HdRhVQs3nrbUI/uEFjRKUNc9fCOvgNBnjRRzCi347Qz9bOnwSJDJfIj2WhxsyZv36xLkJBx/Xq35NqpVMcoC3PCYy7Waaum4xYx7VrRAoGBAKr1o+hFNl6LqlighKeyY0Y/1ZLe6l4tJO7kAYm69sgS8Jgk5HgQyqLdrq4J4y67skb3a09SaAfuF5LrJc0tK9rHt3C6RttduEGOWhTFPC39k3h2Ao3JIUYF81KtWNQ3AlltocW/fhcRFUd+SuHcy5udfKCT1ZevygzB913xWs/V",
            "MCH_PUK" => "MIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEA0SKjmB+77d3dlt7HchU4A9kfY4rnWjpyzysLrtJli+qYbGofw/yETM2LBZa3L0NGWGgbK0f8VJBF0GqTRO3Smyhdj9/2hYtM9tWiwWPSyD0De1c1h7hlN4WooSgzM/RcTNCOYflHUyRjwRhZqQtCxpSMlYsFNP1ZnRJlEFcd3As2NTBfhMrtWCs7rDmJ4BWGpEy/+MZgCq514fgTD+BgYvkYgKRMvEarMstla1w1/TlTxYjmYrjOvPdhx3pNQsDM+M08IqT9fZx/01/gQOdCPdVRIKoSkD9aZbG8Gsix2h+OKrDLMSrcmhMrZGIusCtPzFtLkfRM5u7fbmY8klrtSQIDAQAB",
        ];

        $str = '{"resultCode":"0000","respData":"{\"merNo\":\"M10000000009103\",\"serial\":\"2a02e18c018442ab8a83485010226ad8\",\"phone\":\"188****1628\",\"respMsg\":\"成功\",\"retCode\":\"0000\",\"merStatus\":\"2\",\"orgMerNo\":\"92345329\"}","resultMsg":"操作成功！"}';
        echo $enStr =  self::encrypt($str, $pp['MCH_PUK']);
        dump($enStr);
        echo "<hr/>";
        echo $str = self::decrypt($enStr, $pp['MCH_PVK']);
        echo "<hr/>";
    }
}
