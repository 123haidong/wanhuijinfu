<?php
namespace app\api\validate;

use think\Validate;

class GoodsChoose extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'        => 'require|number',
        'pagesize'        => 'require|number',
        'platform_id'        => 'number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.require'     => '页码必须',
        'page.number'     => '抱歉，页码只允许填写数字',
        'pagesize.require'     => '页码条数必须',
        'pagesize.number'     => '抱歉，页码条数只允许填写数字',
        'platform_id.require'     => '平台ID必须',
        'platform_id.number'     => '抱歉，平台ID只允许填写数字',
    ];  
}