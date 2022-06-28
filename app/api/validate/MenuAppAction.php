<?php
namespace app\api\validate;

use think\Validate;

class MenuAppAction extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'ary_list'  =>'require|regex:\[{.*\}]',
        'page_type'      => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'ary_list.require'  => '菜单栏目必须',
        'ary_list.regex'    => '菜单栏目json格式不正确',
        'page_type.number'          => '当前页必须是数字',
        'page_type.require'          => '当前页必须',

    ];  
}