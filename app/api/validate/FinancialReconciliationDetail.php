<?php
namespace app\api\validate;

use think\Validate;

class FinancialReconciliationDetail extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      =>'number',
        'pagesize'      =>'number',
        'operation'      =>'number',
        'partner_id'   => 'number',
        'type_partner'   => 'number',
        'month' => 'date',
        'affiliations'=>'number'

    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.require'     => '页码必须',
        'page.number'     => '抱歉，页码只允许填写数字',
        'pagesize.require'     => '页码条数必须',
        'pagesize.number'     => '抱歉，页码条数只允许填写数字',
        'operation.number'       => '操作类型只能为数字',
        'partner_id.number'       => '代理商ID只能为数字',
        'type_partner.number'       => '商户类型只能为数字',
        'month.date'      => '时间格式不正确',
        'affiliations.number'     => '机构ID只能为数字',
    ];  
}