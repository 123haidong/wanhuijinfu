<?php
namespace app\api\validate;

use think\Validate;

class ElectricNsubpayOrgCashPay extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'money'     => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'                   => '用户id必须',
		'id.number'                    => '抱歉，只允许填写数字',
        'money.number'   => '转账金额是数字',
        'money.require'  => '转账金额必须',
    ];  
}