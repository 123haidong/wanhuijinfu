<?php
namespace app\api\validate;

use think\Validate;

class MenuAction extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'column_id'         => 'number',
        'type_column'              => 'require|number',
		'superior'          => 'number',
		'column_name'       => 'require|length:2,10',
		'operation_type'    => 'require|number',
        'url'               => 'require',
    ];
    
    protected $message  =   [
        'id.number'            => '抱歉，只允许填写数字',
        'id.require'            => '抱歉，用户id必须',
        'column_id.number'       => '抱歉，只允许填写数字',
        'type_column.require'      => '产品id必须',
		'type_column.number'       => '抱歉，只允许填写数字',
        'superior.number'        => '抱歉，只允许填写数字',
        'column_name.require'         => '菜单名字必须',
        'column_name.length'          => '菜单名字只能在2到10位',
		'operation_type.require'     => '类别必须',
		'operation_type.number'      => '抱歉，只允许填写数字',
        'url.require'        => 'url必须',
    ];  
}