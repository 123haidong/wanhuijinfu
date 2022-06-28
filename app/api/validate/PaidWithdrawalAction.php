<?php
namespace app\api\validate;

use think\Validate;

class PaidWithdrawalAction extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'role_type' => 'require|number',
        'arylist' => 'require|regex:\[{.*\}]',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'role_type.require'       => '商户类型必须',
        'role_type.number'        => '抱歉，商户类型只允许填写数字',
        'arylist.require'  => '数据json必须',
        'arylist.regex'    => '数据json格式不正确',
    ];  
}