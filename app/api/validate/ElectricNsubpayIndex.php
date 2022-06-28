<?php
namespace app\api\validate;

use think\Validate;

class ElectricNsubpayIndex extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'agentId'     => 'number',
        'page'      => 'number',
        'pagesize'  => 'number',
        'account_type'  => 'number',
        'types'  => 'number',
    ];
    
    protected $message  =   [
        'id.require'                   => '用户id必须',
		'id.number'                    => '抱歉，只允许填写数字',
        'agentId.number'   => '机构ID是数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'account_type.number'      => '钱包类型必须是数字',
        'types.number'      => '操作类型必须是数字',
    ];  
}