<?php
namespace app\api\validate;

use think\Validate;

class FinancialDeductionsDetail extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      =>'number',
        'pagesize'      =>'number',
        'pos_sn'      =>'alphaNum',
        'keyword'   => 'length:1,40|chsDash',
        'deductions_object'   => 'length:1,40|chsDash',
        'start' => 'date',
        'end'   => 'date',
        'deductions_type'=>'number'

    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.require'     => '页码必须',
        'page.number'     => '抱歉，页码只允许填写数字',
        'pagesize.require'     => '页码条数必须',
        'pagesize.number'     => '抱歉，页码条数只允许填写数字',
        'pos_sn.alphaNum'       => 'SN格式错误',
        'keyword.length'       => '关键词在1到10个字符',
        'keyword.chsDash'      => '关键词不符合规则',
        'deductions_object.length'       => '扣款对象在1到10个字符',
        'deductions_object.chsDash'      => '扣款对象不符合规则',
        'start_time.date'      => '时间格式不正确',
        'end_time.date'        => '时间格式不正确',
        'deductions_type.number'     => '抱歉，扣款类型必须为数字',
    ];  
}