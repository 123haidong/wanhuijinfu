<?php
namespace app\api\validate;

use think\Validate;

class CloudgainSetTemplate extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'arylist'   	=> 'require|regex:\[{.*\}]',
        'traffic_code' => 'require|alphaNum',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
        'arylist.require'  => '参数数组必须',
        'arylist.regex'    => 'pos机json格式不正确',
        'traffic_code.require'=> '模板必须',
        'traffic_code.alphaNum' => '模板格式不正确',
    ];  
}