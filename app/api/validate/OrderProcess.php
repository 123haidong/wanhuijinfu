<?php
namespace app\api\validate;

use think\Validate;

class OrderProcess extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        "order_id"    => "require|number",
        "courier_company"    => "chsDash",
        "courier_code"      => "alphaNum",
        'state_id'          => 'number',
    ];
    
    protected $message  =   [
        'id.require'        => '用户id必须',
		'id.number'         => '用户ID格式错误',
        "order_id.number"   => "订单类型格式不正确",
        "order_id.require"  => "订单号必须",
        'courier_company.chsDash' => "快递公司必须是中文",
        "courier_code.alphaNum"      => "快递单号格式不正确",
        'state_id.number'         => '状态格式错误',

    ];  
}