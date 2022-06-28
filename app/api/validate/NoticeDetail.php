<?php
namespace app\api\validate;

use think\Validate;

class NoticeDetail extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'noticeid'  => 'require|number',
		'token'     => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
		'noticeid.require' => '教程id必须',
		'noticeid.number'  => '抱歉，只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
    ];  
}