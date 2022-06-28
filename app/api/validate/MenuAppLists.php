<?php
namespace app\api\validate;

use think\Validate;

class MenuAppLists extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'page_type'      => 'require|number',
    ];
    
    protected $message  =   [
        'id.number'            => '抱歉，只允许填写数字',
        'id.require'            => '抱歉，用户id必须',
        'page_type.number'          => '当前页必须是数字',
        'page_type.require'          => '当前页必须',
    ];
}