<?php
namespace app\api\validate;

use think\Validate;

class CheckImage extends Validate
{
    protected $rule =   [
	    'id'                => 'require|number',
        'image'             => 'require',
		'token'             => 'require|alphaNum',
    ];
    
    protected $message  =   [
	    'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'image.require'        => '用户头像必须',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
    ];  
}