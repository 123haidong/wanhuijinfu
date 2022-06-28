<?php
namespace app\api\validate;

use think\Validate;

class MachineOrderPay extends Validate
{
    protected $rule =   [
        'id'             => 'require|number',
		'token'          => 'require|alphaNum',
		'bank_number'    => 'require',
		'ordersn'        => 'require|alphaNum|min:20',
		'safetycode'     => 'require',
		'price'          => 'require|float',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
		'bank_number.require'  => 'token码必须',
		'ordersn.require'      => '订单号必须',
		'ordersn.alphaNum'     => '订单号格式不正确',
		'ordersn.min'          => '订单号最小20位',
		'safetycode.require'   => '安全码必须',
		'price.require'        => '价钱必须',
		'price.float'          => '价钱格工不正确',
    ];  
}