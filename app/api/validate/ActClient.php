<?php
namespace app\api\validate;

use think\Validate;

class ActClient extends Validate
{
    protected $rule =   [
	    'possn'             => 'require|alphaNum',
        'id'                => 'require|number',
		'client'            => 'require|length:0,24|chsDash',
		'mobile'            => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
		'token'             => 'require|alphaNum',
        'identity'      => 'number'
    ];
    
    protected $message  =   [
	    'possn.require'        => '机器sn码必须',
		'possn.alphaNum'       => '机器sn码格式错误',
		'mobile.require'       => '电话必须',
		'mobile.number'        => '电话必须是数字',
		'mobile.regex'         => '电话格式不正确',
		'mobile.length'        => '电话只能在11位',
		'client.require'       => '客户名称必须',
		'client.length'        => '客户名称只能在2到4位',
		'client.chsDash'       => '抱歉，只允许填写中文',
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
    ];  
}