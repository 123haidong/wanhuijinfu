<?php
namespace app\api\validate;

use think\Validate;

class AnalysisPartnerList extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'institutions_id'        => 'number',
        'partner_id'        => 'number',
        'user_level'        => 'number',
        'keyword_partner'   => 'length:1,40',
        'state_id'   => 'number',
        'page'      => 'number',
        'pagesize'  => 'number',
        'is_optimize_card'  => "regex:[1-2]{1}",
        'is_optimize_share_price'  => "regex:[1-2]{1}",
        'is_trading'  => "regex:[1-2]{1}",
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => 'ID只允许填写数字',
        'institutions_id.number'            => '抱歉，只允许填写数字',
        'partner_id.number'            => '抱歉，代理商编码只允许填写数字',
        'keyword_partner.length'       => '代理商姓名关键词在1到10个字符',
        'keyword_partner.chsDash'      => '代理商姓名关键词不符合规则',
        'state_id.number'            => '抱歉，筛选类型只允许填写数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'is_optimize_card.regex'    => "卡类规则开关为1或2", 
        'is_optimize_share_price.regex'    => "分润规则开关为1或2", 
        'is_trading.regex'    => "交易规则开关为1或2",
    ];  
}