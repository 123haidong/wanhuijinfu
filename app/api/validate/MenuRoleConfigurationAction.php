<?php
namespace app\api\validate;

use think\Validate;

class MenuRoleConfigurationAction extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'role_id'  =>'require|number',
        'ary_list'  =>'require|regex:\[{.*\}]',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'role_id.require'       => '用户角色id必须',
        'role_id.number'        => '抱歉，只允许填写数字',
        'ary_list.require'  => '菜单栏目必须',
        'ary_list.regex'    => '菜单栏目json格式不正确',
    ];  
}