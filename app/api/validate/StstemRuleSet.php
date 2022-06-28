<?php
namespace app\api\validate;

use think\Validate;

class StstemRuleSet extends Validate
{
    protected $rule =   [
        "id"        => 'require|number',
        "rule_json" => "require|regex:/\[.*\]/"
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        "rule_json.require"=> "规则数据必须",
        "rule_json.regex"  => "规则数据格式不正确" 
    ];  
}