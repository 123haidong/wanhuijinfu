<?php
namespace app\api\validate;

use think\Validate;

class MachineCart extends Validate
{
    protected $rule =   [
        'goodsid'           => 'require|number',
		'number'            => 'require|number',
		'type'              => 'require|number',
		'partner_id'        => 'require|number',
		'order_id'          => 'require|number',
		'id'                => 'require|number',
    ];
    
    protected $message  =   [
        'goodsid.require'      => '产品id必须',
		'goodsid.number'       => '抱歉，只允许填写数字',
		'id.require'           => 'id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'partner_id.require'   => '代理商id必须',
		'partner_id.number'    => '抱歉，只允许填写数字',
		'order_id.require'     => '订单id必须',
		'order_id.number'      => '抱歉，只允许填写数字',
		'number.require'       => '购买数量必须',
		'number.number'        => '抱歉，只允许填写数字',
		'type.require'         => '套餐类型必须',
		'type.number'          => '抱歉，只允许填写数字',
    ];  
}