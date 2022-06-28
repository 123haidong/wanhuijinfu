<?php
namespace app\backend\service;


class Crypt3Des
{


    private static $_instance = NULL;
    private $key;//秘钥向量
    private $iv;//混淆向量 ->偏移量

    public function __construct($key)
    {
        $this->key = pack('H*', $key);
        $this->iv = pack('H*', '0000000000000000');
//        halt($this->iv);

    }



    /**
     *
     * @return Crypt3Des|null
     */
    public static function share($config)
    {
        if (is_null(self::$_instance)) {
            self::$_instance = new Crypt3Des($config);
        }
        return self::$_instance;
    }

    /**
     * 获取签名
     * @param $data
     * @return string
     */
    function process($data,$key)
    {
        //首先需要对数组按照键名排序
//        $key = '490493682EC6F188';
        ksort($data);
        //使用参数值（即value1value2value3…）拼接成字符串stringA
        $data = $key . implode("", $data);
        return md5($data);
    }

    /**
     * 加密算法
     * @param $input 要加密的数据
     * @return string 返回加密后的字符串
     */
    function encrypt($input, $type='bin2hex')
    {
        //获得加密算法的分组大小  8
        $size = mcrypt_get_block_size(MCRYPT_3DES, MCRYPT_MODE_ECB);
//        halt($size);
        //ascii 填充
        $input = $this->pkcs5_pad($input, $size);
        //用0填充秘钥为指定长度24 QM5Rejheziif3pyf+fsr0bGFtF7SMXZ1
//        $key = str_pad($this->key, 24, 0);
//        halt($key);
        $key = $this->key;
        //打开算法和模式对应的模块
        $td = mcrypt_module_open(MCRYPT_3DES, '', MCRYPT_MODE_ECB, '');
        //判断混淆向量是否为空
        if ($this->iv == '') {
            //从算法源随机生成混淆向量
            $iv = @mcrypt_create_iv(mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
        } else {
            //反之取设置的混淆向量
            $iv = $this->iv;
        }
        //初始化加密所需的缓冲区
        @mcrypt_generic_init($td, $key, $iv);
        //加密数据  $td为算法对象模块  $input为处理过后的值
        $data = mcrypt_generic($td, $input);
        //对加密模块进行清理工作
        mcrypt_generic_deinit($td);
        //关闭加密模块
        mcrypt_module_close($td);
        if ($type === 'bin2hex')
        {
            //使用 MIME bin2hex 对数据进行编码
            $data = bin2hex($data);//如需转换二进制可改成 bin2hex 转换
        }else{
            $data = base64_encode($data);
        }
        //如果设置了混淆向量 则加密的值是固定的   如果没设置混淆向量 则加密的值是随机的
        return $data;
    }


    /**
     * 解密算法
     * @param $encrypted 加密后的字符串
     * @return bool|string
     */
    function decrypt($encrypted)
    {
        //对使用 MIME base64 编码的数据进行解码
        $encrypted = hex2bin($encrypted); //如需转换二进制可改成 bin2hex 转换
        //使用另一个字符串填充字符串为指定长度 获取秘钥
        $key = $this->key;
        //打开算法和模式对应的模块
        $td = mcrypt_module_open(MCRYPT_3DES, '', MCRYPT_MODE_ECB, '');
        //判断混淆向量是否为空
        if ($this->iv == '') {
            //从算法源随机生成混淆向量
            $iv = @mcrypt_create_iv(mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
        } else {
            //反之取设置的混淆向量
            $iv = $this->iv;
        }
        //返回打开的模式所能支持的最长密钥
        $ks = mcrypt_enc_get_key_size($td);//3DES 24
        //初始化加密所需的缓冲区
        @mcrypt_generic_init($td, $key, $iv);
        //解密数据  $td为算法对象模块  $encrypted为需要解密的数据
        $decrypted = mdecrypt_generic($td, $encrypted);
        //对加密模块进行清理工作
        mcrypt_generic_deinit($td);
        //关闭加密模块
        mcrypt_module_close($td);
        //返回取出解密数据
        $data = $this->pkcs5_unpad($decrypted);

        return $data;
    }

    /**
     * 填补需加密的字符串
     * PKCS5Padding
     * 区别，PKCS5Padding的blocksize为8字节，而PKCS7Padding的blocksize可以为1到255字节
     * @param $text
     * @param $blocksize
     * @return string
     */
    private function pkcs5_pad($text, $blocksize)
    {
//        dump($blocksize);
        $pad = $blocksize - (strlen($text) % $blocksize);
        return $text . str_repeat(chr($pad), $pad);
    }

    /**
     * 去除加密填补的字符串
     * PKCS5Padding
     * 区别，PKCS5Padding的blocksize为8字节，而PKCS7Padding的blocksize可以为1到255字节
     * @param $text
     * @return bool|string
     */
    function pkcs5_unpad($text)
    {
        //取出最后一个字符串 {15}   ord返回字符的 ASCII 码值
        $pad = ord($text{strlen($text) - 1});//5
        //判断$pad的值是否大于本身字符串
        if ($pad > strlen($text)) {
            //如果大于  则多余
            return false;
        }
        //计算ASCII 码值中全部字符都存在于$text字符集合中的第一段子串的长度是否等于取出的$pad
        if (strspn($text, chr($pad), strlen($text) - $pad) != $pad) {
            //如果不相等  则缺失
            return false;
        }
        //返回字符串的子串
        return substr($text, 0, -1 * $pad);
    }

    /**
     * 加密
     * @param String input 加密的字符串
     * @param String key   解密的key
     * @return HexString
     */
    public function AesEncrypt($input = '',$key) {
        $size = mcrypt_get_block_size(MCRYPT_RIJNDAEL_128, MCRYPT_MODE_ECB);
        $input = $this->pkcs5_pad($input, $size);
        $td = mcrypt_module_open(MCRYPT_RIJNDAEL_128, '', MCRYPT_MODE_ECB, '');
        $iv = mcrypt_create_iv(mcrypt_enc_get_iv_size($td), MCRYPT_RAND);
        mcrypt_generic_init($td, $key, $iv);
        $data = mcrypt_generic($td, $input);
        mcrypt_generic_deinit($td);
        mcrypt_module_close($td);
        $data = base64_encode($data);
        return $data;

    }

    function encrypts($input, $key) {
        $alg = MCRYPT_RIJNDAEL_128; // AES
        $mode = MCRYPT_MODE_ECB; // not recommended unless used with OTP

        $iv_size = mcrypt_get_iv_size($alg, $mode);
        $block_size = mcrypt_get_block_size($alg, $mode);
        $iv = mcrypt_create_iv($iv_size, MCRYPT_DEV_URANDOM); // pull from /dev/urandom
        $input = pkcs5_pad($input, $block_size);

        $crypttext = mcrypt_encrypt($alg, $key, $input, $mode, $iv);
        return $crypttext;
    }



    /**
     * 解密
     * @param String input 解密的字符串
     * @param String key   解密的key
     * @return String
     */
    public function AesDecrypt($sStr,$key) {
        $decrypted= mcrypt_decrypt(MCRYPT_RIJNDAEL_128,$key,base64_decode($sStr), MCRYPT_MODE_ECB);
        $dec_s = strlen($decrypted);
        $padding = ord($decrypted[$dec_s-1]);
        $decrypted = substr($decrypted, 0, -$padding);

        return $decrypted;
    }

}