<?php
namespace app\api\validate;

use think\Validate;

class TranfficGetStatisticalDataMaturity extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        "page"      => "number",
        "pagesize"  => "number",
        "iccid"     => "max:40",
        "partner_id"=> "number",
        "category_id"   => "number",
        "expiry_month"  => "number|length:6",
        "institutions_id"=> "number",
        "state_id"=> "number"  
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.number'          => '当前页必须是数字',
        "pagesize.number"   => "每页条数必须是数字",
        "iccid.max"         => "长度不超过40位",
        "partner_id.number"      => "代理商ID格式不正确",
        "category_id.number" => "分类类型ID格式不正确",
        "expiry_month.number"=> "月份格式错误",
        "expiry_month.length"=> "月份长度为6位",
        "institutions_id.number"      =>"机构ID格式不正确"
    ];  
}