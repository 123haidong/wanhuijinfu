<?php
namespace app\api\validate;

use think\Validate;

class AnalysisCardClassDetails extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'pos_sn'    => 'length:1,40',
        'partner_id'    => 'number',
        'institutions_id'   => 'number',
        'investment_id'     => 'number',
        'directly_agent'    => 'number',
        'trading_month'     => 'number|length:6',
        'page'      => 'number',
        'pagesize'  => 'number'
    ];
    
    protected $message  =   [
        'id.require'    => '用户id必须',
		'id.number'     => '抱歉，只允许填写数字',
        "pos_sn.length" => 'SN格式不正确',
        "partner_id.number"         => '服务商ID格式错误',
        "institutions_id.number"    => '机构ID格式错误',
        "investment_id.number"      => "招商中心ID不正确",
        "directly_agent.number"     => "一级ID格式不正确" ,  
        "trading_month.number"      => "月份条件格式不正确" ,
        "trading_month.length"      => "月份条件长度为6", 
        "page.number"   => "页数格式不正确",
        "pagesize.number"      => "每页条数格式不正确",
    ];  
}