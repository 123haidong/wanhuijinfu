<?php
namespace app\api\validate;

use think\Validate;

class TreeRelationship extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      => 'number',
        'pagesize'      => 'number',
        'partner_id'   => 'number',
        'agentId'   => 'number',
        'superior_id'   => 'number',
        'user_level'   => 'number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.number'      => '抱歉，页码允许填写数字',
        'pagesize.number'      => '抱歉，每页条数允许填写数字',
        'partner_id.number'   => '抱歉，用户ID允许填写数字',
        'agentId.number'   => '抱歉，机构ID允许填写数字',
        'superior_id.number'   => '抱歉，上级ID允许填写数字',
        'user_level.number'   => '抱歉，用户等级ID允许填写数字',
    ];  
}