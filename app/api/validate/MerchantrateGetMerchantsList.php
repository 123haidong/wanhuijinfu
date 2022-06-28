<?php
namespace app\api\validate;

use think\Validate;

class MerchantrateGetMerchantsList extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page' => 'number',
        'pagesize' => 'number',
        'merchants_name'  =>'chsDash',
        'agent_id'      => 'number',
        'agent_name'    => 'chsDash',
        'institutions_id'   => 'number',
        'merchants_type'=> 'number',
        'vip_level'     => 'number',
        'is_state_id'   => 'number',
        "phone"     => "regex:1[3-9]{1}[\d]{9}",
        "merchants_id"  => "number"
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'merchants_name.chsDash' =>"姓名不符合规则",
        'agent_id.number'   => "代理商ID为数字",
        'institutions_id.number'   => "机构ID为数字",
        'agent_name.chsDash' =>"服务商姓名不符合规则",
        'merchants_type.number'    => '类别只能为数字',
        'vip_level.number'  => 'vip等级只能为数字',
        'is_state_id.number'  => '绑定状态只能为数字',
        'page.number' => '页数为数字',
        'pagesize.number'      => '分页数必须是数字', 
        "phone.regex"     => "电话号码格式不正确",
        "merchants_id.number"     => "商户ID必须为数字",
    ];  
}