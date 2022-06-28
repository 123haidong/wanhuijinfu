<?php
namespace app\api\validate;

use think\Validate;

class MenuRoleConfiguration extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'role_id'  =>'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'role_id.require'       => '用户角色id必须',
        'id.role_id'        => '抱歉，只允许填写数字',
    ];  
}