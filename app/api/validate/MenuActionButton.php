<?php
namespace app\api\validate;

use think\Validate;

class MenuActionButton extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'column_id'         => 'require|number',
		'button_name'       => 'require|length:2,10',
        'button_id'         => 'number',
    ];
    
    protected $message  =   [
        'id.number'            => '抱歉，只允许填写数字',
        'id.require'            => '抱歉，用户id必须',
        'column_id.require'            => '抱歉，菜单ID必须',
        'column_id.number'       => '抱歉，只允许填写数字',
        'button_name.require'         => '菜单名字必须',
        'button_name.length'          => '菜单名字只能在2到10位',
        'button_id.number'        => '抱歉，只允许填写数字',
    ];  
}