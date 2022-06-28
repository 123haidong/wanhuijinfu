<?php
namespace app\api\validate;

use think\Validate;

class VshareIndex extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'token'     => 'require|alphaNum',
        'type'     => 'require|number',
        'count'     => 'require|number',
    ];

    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'token.require'    => 'token码必须',
        'token.alphaNum'   => 'token码格式错误',
        'type.require'       => 'type必须存在',
        'type.number'        => '抱歉，type允许填写数字',
        'count.require'          => 'count必须存在',
        'count.number'      => 'count必须是数字',
    ];
}