<?php
namespace app\api\validate;

use think\Validate;

class MenuAppFenrunSwitch extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        "fenrun_status" => "require|number"
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'fenrun_status.number'   => '抱歉，分润页面状态仅允许填写数字',
        "fenrun_status.require"  => "分润页面状态必须",
    ];  
}