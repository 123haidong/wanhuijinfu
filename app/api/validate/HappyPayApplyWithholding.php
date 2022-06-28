<?php
namespace app\api\validate;

use think\Validate;

class HappyPayApplyWithholding extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'arylist'   	=> 'require|regex:\[{.*\}]',
        'merchantId'   => 'require|alphaNum',
        'traffic_code' => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'arylist.require'  => '参数数组必须',
        'arylist.regex'    => 'pos机json格式不正确',
        'merchantId.require'        => '商户号必须',
        'merchantId.alphaNum'       => '商户号格式不正确',
        'traffic_code.require'=> '扣除费用必须',
        'traffic_code.number' => '扣除费用必须',
    ];  
}