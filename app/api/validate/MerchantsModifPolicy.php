<?php
namespace app\api\validate;

use think\Validate;

class MerchantsModifPolicy extends Validate
{
    protected $rule =   [
		'id'        => 'require|number',
        'arylist'   	=> 'require|regex:\[{.*\}]',
        'SolutionCode'     => 'require',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'arylist.require'  => 'pos机json必须',
        'arylist.regex'    => 'pos机json格式不正确',
        'SolutionCode.require'       => '政策代码必须',
    ];  
}