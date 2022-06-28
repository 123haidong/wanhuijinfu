<?php
namespace app\api\validate;

use think\Validate;

class MenuEeitor extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'platform_id'        => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'platform_id.require'       => '菜单id必须',
        'platform_id.number'        => '抱歉，只允许填写数字',
    ];  
}