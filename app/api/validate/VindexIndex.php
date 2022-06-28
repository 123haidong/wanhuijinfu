<?php
namespace app\api\validate;

use think\Validate;

class VindexIndex extends Validate
{
    protected $rule =   [
        'id'        	=> 'require|number',
        'type'        	=> 'require|number',
        'token'     	=> 'require|alphaNum',
    ];

    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'type.require'     => '操作type必须',
        'type.number'      => '抱歉，只允许填写数字',
        'token.require'    => 'token码必须',
        'token.alphaNum'   => 'token码格式错误',
    ];
}