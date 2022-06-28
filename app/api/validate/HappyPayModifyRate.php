<?php
namespace app\api\validate;

use think\Validate;

class HappyPayModifyRate extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'merchantId'   => 'require|alphaNum',
        'pos_sn' => 'require|alphaNum',
        'feeCredit' => 'require|float',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'merchantId.require'        => '商户号必须',
        'merchantId.alphaNum'       => '商户号格式不正确',
        'pos_sn.require'=> 'SN必须',
        'pos_sn.alphaNum' => 'SN格式不正确',
        'feeCredit.require'=> '费率必须',
        'feeCredit.float' => '费率格式不正确',
    ];  
}