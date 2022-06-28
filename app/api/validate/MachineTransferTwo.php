<?php
namespace app\api\validate;

use think\Validate;

class MachineTransferTwo extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'pos_sn'    => 'require|alphaNum',
		'partner_id'=> 'require|number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'pos_sn.require'          => 'SN必须',
		'pos_sn.alphaNum'      => 'SN格式错误',
        'partner_id.require'     => '指定用户ID必须',
        'partner_id.number'       => '指定用户ID必须为数字',
    ];  
}