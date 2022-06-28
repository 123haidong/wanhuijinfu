<?php
namespace app\api\validate;

use think\Validate;

class ActDetail extends Validate
{
    protected $rule =   [
        'possn'     => 'require|alphaNum',
		'id'        => 'require|number',
		'token'     => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'possn.require'    => '机器sn必须',
		'possn.alphaNum'   => '抱歉，只允许填写数字和英文',
		'id.require'       => '客户id必须',
		'id.number'        => '抱歉，只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
    ];  
}