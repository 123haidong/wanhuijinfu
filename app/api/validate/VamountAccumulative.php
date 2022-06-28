<?php
namespace app\api\validate;

use think\Validate;

class VamountAccumulative extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'token'     => 'require|alphaNum',
        'count'     => 'require|number',
    ];

    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'token.require'    => 'token码必须',
        'token.alphaNum'   => 'token码格式错误',
        'count.require'       => '用户count必须',
        'count.number'        => '抱歉，count只允许填写数字',
    ];
}