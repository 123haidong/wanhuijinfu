<?php
namespace app\api\validate;

use think\Validate;

class UserPartnerIndex extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'institution_id'        => 'number',
        'partner_id'        => 'number',
        'user_level'        => 'number',
        'keyword_partner'   => 'length:1,40',
        'state_id'   => 'number',
        'page'      => 'number',
        'pagesize'  => 'number',
        "phone" => 'regex:1[3-9]{1}[\d]{9}',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'institution_id.number'            => '抱歉，只允许填写数字',
        'partner_id.number'            => '抱歉，只允许填写数字',
        'user_level.number'            => '抱歉，只允许填写数字',
        'keyword_partner.length'       => '关键词在1到10个字符',
        'keyword_partner.chsDash'      => '关键词不符合规则',
        'state_id.number'            => '抱歉，筛选类型只允许填写数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        "phone.regex"       => '电话号码格式不正确',
    ];  
}