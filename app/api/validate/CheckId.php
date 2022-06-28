<?php
namespace app\api\validate;

use think\Validate;

class CheckId extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      => 'number',
        'pagesize'      => 'number',
        'platform_id'   => 'number',
        'agentId'   => 'number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.number'      => '抱歉，页码允许填写数字',
        'pagesize.number'      => '抱歉，每页条数允许填写数字',
        'platform_id.number'   => '抱歉，平台ID允许填写数字',
        'agentId.number'   => '抱歉，机构ID允许填写数字',
    ];  
}