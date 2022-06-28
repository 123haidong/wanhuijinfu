<?php
namespace app\api\validate;

use think\Validate;

class PaidActionWx extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'appid'                => 'require|alphaNum',
        'adminuser_id'         => 'require|number',
        'mch_id'         => 'require|alphaNum',
        'key'         => 'length:5,50',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'appid.require'           => 'Appid必须',
        'appid.alphaNum'            => '抱歉，Appid格式不正确',
        'adminuser_id.require'            => '抱歉，机构必须',
        'adminuser_id.number'            => '抱歉，机构ID只允许填写数字',
        'mch_id.require'            => '抱歉，商户号必须',
        'mch_id.alphaNum'            => '抱歉，商户号格式不正确',
        'key.length:5,50'            => '抱歉，密钥格式不正确',
    ];
}