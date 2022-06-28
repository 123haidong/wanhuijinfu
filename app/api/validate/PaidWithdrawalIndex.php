<?php
namespace app\api\validate;

use think\Validate;

class PaidWithdrawalIndex extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'role_type' => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'role_type.require'       => '商户类型必须',
        'role_type.number'        => '抱歉，商户类型只允许填写数字',
    ];  
}