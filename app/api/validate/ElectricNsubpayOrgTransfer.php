<?php
namespace app\api\validate;

use think\Validate;

class ElectricNsubpayOrgTransfer extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'account_type'      => 'require|number',
        'operation_type'     => 'require|number',
        'money'     => 'require|number',
        'transfer_type' => 'number'
    ];
    
    protected $message  =   [
        'id.require'                   => '用户id必须',
		'id.number'                    => '抱歉，只允许填写数字',
		'account_type.number'          => '钱包类型必须是数字',
		'account_type.require'         => '钱包类型值必须',
        'operation_type.number'        => '钱包类型必须是数字',
        'operation_type.require'       => '钱包类型必须',
        'money.number'   => '转账金额是数字',
        'money.require'  => '转账金额必须',
        'transfer_type.number'  => '转账类型必须为数字',
    ];
}