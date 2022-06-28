<?php
namespace app\api\validate;

use think\Validate;

class HappyPayUnbundling extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'merchantId'   => 'require|alphaNum',
        'pos_sn' => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'merchantId.require'        => '商户号必须',
        'merchantId.alphaNum'       => '商户号格式不正确',
        'pos_sn.require'=> 'SN必须',
        'pos_sn.alphaNum' => 'SN格式不正确',
    ];  
}