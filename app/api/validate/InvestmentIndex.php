<?php
namespace app\api\validate;

use think\Validate;

class InvestmentIndex extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'keyword_partner'   => 'length:1,40',
        'keyword_investment'   => 'length:1,40',
        'keyword_telephone'   => 'length:1,40',
        'state_id'   => 'number',
        'page'      => 'number',
        'pagesize'  => 'number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'keyword_partner.length'       => '关键词在1到10个字符',
        'keyword_partner.chsDash'      => '关键词不符合规则',
        'keyword_investment.length'       => '关键词在1到10个字符',
        'keyword_investment.chsDash'      => '关键词不符合规则',
        'keyword_telephone.length'       => '关键词在1到10个字符',
        'keyword_telephone.chsDash'      => '关键词不符合规则',
        'state_id.number'            => '抱歉，筛选类型只允许填写数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
    ];  
}