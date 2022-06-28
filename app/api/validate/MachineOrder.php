<?php
namespace app\api\validate;

use think\Validate;

class MachineOrder extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'integral'          => 'require|number',
		'addressid'         => 'require|number',
		'safetycode'        => 'require',
		'token'             => 'require|alphaNum',
		'arylist'           => 'require|regex:\[{.*\}]',
		'comment'           => 'chsDash',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'integral.require'         => '用户integral必须',
        'integral.number'          => '抱歉，只允许填写数字',
		'addressid.require'    => '地址必须',
		'addressid.number'     => '抱歉，只允许填写数字',
		'safetycode.require'   => '安全码必须',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
		'arylist.require'      => '产品json必须',
		'arylist.regex'        => '产品json格式不正确',
		'comment.chsDash'      => '抱歉，只允许填写中文及英文',
    ];  
}