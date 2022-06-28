<?php
namespace app\api\validate;

use think\Validate;

class AnalysisSetPreferential extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'pos_sn'        => 'require',
        'is_optimal'    => 'require|regex:[1-2]{1}',
                'rate_rose' => 'float'
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'pos_sn.require'       => 'SN数组必须',
        'is_optimal.require' => '优享设置为1或2',  
        'is_optimal.regex' => '优享设置为1或2',
        'rate_rose.regex'      => '费率格式不正确',
    ];  
}