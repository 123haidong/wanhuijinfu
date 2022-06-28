<?php
namespace app\api\validate;

use think\Validate;

class V7MerchantList extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'platform_id'       => 'require|number',
        'token'             => 'require|alphaNum',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'platform_id.require'  => '平台必须',
        'platform_id.number'   => '平台必须为数字',
        'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
    ];
}