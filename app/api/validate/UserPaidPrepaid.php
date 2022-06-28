<?php
namespace app\api\validate;

use think\Validate;

class UserPaidPrepaid extends Validate
{
    protected $rule =   [
        'partner_id'        => 'require|number',
        'money'     => 'require|float',
        'id'        => 'require|number',
    ];
    
    protected $message  =   [
        'partner_id.require'       => '用户id必须',
        'partner_id.number'        => '抱歉，只允许填写数字',
        'money.require'       => '充值金额必须',
		'money.float'        => '抱歉，只允许填写浮点型',
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
    ];  
}