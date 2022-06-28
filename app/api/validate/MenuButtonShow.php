<?php
namespace app\api\validate;

use think\Validate;

class MenuButtonShow extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'column_id'        => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'column_id.require'       => '菜单id必须',
        'column_id.number'        => '抱歉，只允许填写数字',
    ];  
}