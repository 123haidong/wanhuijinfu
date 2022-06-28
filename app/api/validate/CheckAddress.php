<?php
namespace app\api\validate;

use think\Validate;

class CheckAddress extends Validate
{
    protected $rule =   [
	    'id'                => 'require|number',
        'addressid'         => 'number',
		'area'              => 'require|chs',
		'address'           => 'require|chsDash',
		'contact'           => 'require|chs|length:2,12',
		'isdefault'         => 'require|number|length:1',
		'mobile'            => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
		'token'             => 'require|alphaNum',
    ];
    
    protected $message  =   [
	    'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'addressid.number'     => '抱歉，只允许填写数字',
		'area.require'         => '地区必须',
		'area.chs'             => '抱歉，只允许填写中文',
		'contact.require'      => '联系人必须',
		'contact.chs'          => '抱歉，只允许填写中文',
		'contact.length'       => '用户真名只能在2到4位',
		'address.require'      => '地址必须',
		'address.chsDash'      => '抱歉，只允许填写中文及英文',
		'isdefault.require'    => '默认地址必须',
		'isdefault.number'     => '抱歉，只允许填写数字',
		'isdefault.length'     => '默认地址只能一位',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
		'mobile.require'       => '联系电话必须',
		'mobile.number'        => '联系电话必须是数字',
		'mobile.regex'         => '联系电话格式不正确',
    ];  
}