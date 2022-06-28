<?php
namespace app\api\validate;

use think\Validate;

class RechargeDetails extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'keyword'   => 'chsDash',
        'recharge_type'      => 'number',
        'page'      => 'number',
        'pagesize'  => 'number'
        
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，用户id只允许填写数字',
		'keyword.chaDash'  => '关键词格式错误',
        'recharge_type'    => '重置类型格式错误',
        'page.number'      => '页数必须是数字',
        'pagesize.number'  => '分页数必须是数字'
    ];  
}