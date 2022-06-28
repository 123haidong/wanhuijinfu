<?php
namespace app\api\validate;

use think\Validate;

class MachineTerminalOperation extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'pos_sn'    => 'require|alphaNum',
		'traffic_card_id'      => 'require|alphaNum',
        'merchants_name'      => 'length:1,40|chsDash',
        'customer_no'      => 'alphaNum',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'pos_sn.require'          => 'SN必须',
		'pos_sn.alphaNum'      => 'SN格式错误',
        'traffic_card_id.require'          => 'ICCID必须',
        'traffic_card_id.alphaNum'       => 'ICCID格式错误',
        'merchants_name.chsDash'       => '商户名格式错误',
        'customer_no.alphaNum'       => '商户号格式错误',
    ];  
}