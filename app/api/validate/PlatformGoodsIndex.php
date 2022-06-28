<?php
namespace app\api\validate;

use think\Validate;

class PlatformGoodsIndex extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'page'      => 'number',
        'pagesize'  => 'number',
        'platform_id'  => 'number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'platform_id.number'      => '平台ID必须是数字',
    ];
}