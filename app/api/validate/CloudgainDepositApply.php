<?php
namespace app\api\validate;

use think\Validate;

class CloudgainDepositApply extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'arylist'   	=> 'require|regex:\[{.*\}]',
        'frozen_status'   => 'require|number',
//        'merchants'   => 'require|alphaNum',
        'frozen_money' => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'arylist.require'  => '参数数组必须',
        'arylist.regex'    => 'pos机json格式不正确',
        'frozen_status.require'        => '冻结状态必须',
        'frozen_status.number'       => '冻结状态格式错误',
//        'merchants.require'        => '商户号必须',
//        'merchants.alphaNum'       => '商户号格式不正确',
        'frozen_money.require'=> '冻结金额必须',
        'frozen_money.number' => '冻结金额必须为数字',
    ];  
}