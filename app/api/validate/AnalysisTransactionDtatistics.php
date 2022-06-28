<?php
namespace app\api\validate;

use think\Validate;

class AnalysisTransactionDtatistics extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        "pos_sn"    => "alphaNum",
        "partner_name"      => "chsDash",
        "institutions_id"   => "number",
        "page"      => "number",
        "pagesize"  => "number",
        "year"      => "regex:[\d]{4}"
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        "pos_sn.alphaNum"       => "SN格式不正确",
        "partner_name.chsDash"  => "代理商名字格式不正确",
        "institutions_id.number"=> "招商中心ID格式不正确",
        "page.number"       => "页数格式不正确",
        "pagesize.number"      => "每页条数格式不正确",
        "year.regex"        => "年份的格式不正确",
    ];  
}