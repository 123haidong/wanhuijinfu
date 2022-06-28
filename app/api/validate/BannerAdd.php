<?php
namespace app\api\validate;

use think\Validate;

class BannerAdd extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'display_position'=> 'number',
		'banner_type'     => 'number',
		'app_menu_url' => 'length:0,80',
        'content'   => 'length:0,10000',
        'app_menu_id'   => 'number',
        'image_url'   => 'length:0,200',
        'banner_id'   => 'number',
        'operation_type' => 'number'
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'display_position.number'          => '显示位置必须为数字',
		'banner_type.number'        => '类型必须必须为数字',
		'app_menu_url.length'      => '菜单链接格式不正确',
        'content.length'        => '内容格式不正确',
		'app_menu_id.number'        => '菜单ID必须是数字',
        'image_url.length'        => '图片链接格式不正确',
        'banner_id.number'        => 'banner必须为数字',
        'operation_type.number'   => '操作类型只允许填数字'
    ];  
}