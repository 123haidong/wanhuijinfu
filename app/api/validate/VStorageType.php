<?php
namespace app\api\validate;

use think\Validate;

class VStorageType extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'token'     => 'require|alphaNum',
        'type_id'     => 'require|number',
    ];

    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'token.require'    => 'token码必须',
        'token.alphaNum'   => 'token码格式错误',
        'type_id.require'   => 'type_id必须',
        'type_id.number'   => '抱歉，type_id只允许填写数字',
    ];
}