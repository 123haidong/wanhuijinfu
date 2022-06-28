<?php
namespace app\api\validate;

use think\Validate;

class CloudgainApplyWithholding extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'arylist'   	=> 'require|regex:\[{.*\}]',
        'flow_time'   => 'require|dateFormat:Y-m-d H:i:s',
//        'merchants'   => 'require|alphaNum',
        'amount' => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'arylist.require'  => '参数数组必须',
        'arylist.regex'    => 'pos机json格式不正确',
        'flow_time.require'        => '扣费时间必须',
        'flow_time.dateFormat'       => '扣费时间格式错误',
//        'merchants.require'        => '商户号必须',
//        'merchants.alphaNum'       => '商户号格式不正确',
        'amount.require'=> '扣除费用必须',
        'amount.number' => '扣除费用必须',
    ];  
}