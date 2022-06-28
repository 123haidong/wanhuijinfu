<?php
namespace app\api\validate;

use think\Validate;

class MerchantsTerminal extends Validate
{
    protected $rule =   [
		'id'        => 'require|number',
        'arylist'   	=> 'require|regex:\[{.*\}]',
        'debit_card'     => 'require|float',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'arylist.require'  => 'pos机json必须',
        'arylist.regex'    => 'pos机json格式不正确',
        'debit_card.require'       => '费率必须',
        'debit_card.float'       => '费率必须是小数',
    ];  
}