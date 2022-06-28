<?php
namespace app\api\validate;

use think\Validate;

class V1TeamDistribute extends Validate
{
    protected $rule =   [
	    'arylist'   	=> 'require|regex:\[{.*\}]',
        'partnerid' 	=> 'require|number',
		'id'        	=> 'require|number',
        'type'        	=> 'require|number',
		'token'     	=> 'require|alphaNum',
        'goods_name'    => 'require|chsDash',
    ];
    
    protected $message  =   [
        'partnerid.require'=> '客户id必须',
		'partnerid.number' => '抱歉，只允许填写数字',
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'type.require'     => '操作type必须',
        'type.number'      => '抱歉，只允许填写数字',
		'token.require'    => 'token码必须',
		'token.alphaNum'   => 'token码格式错误',
		'arylist.require'  => 'pos机json必须',
		'arylist.regex'    => 'pos机json格式不正确',
        'goods_name.require'         => '姓名必须',
        'goods_name.chsDash'         => '姓名格式不正确',
    ];  
}