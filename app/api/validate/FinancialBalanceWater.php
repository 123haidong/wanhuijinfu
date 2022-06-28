<?php
namespace app\api\validate;

use think\Validate;

class FinancialBalanceWater extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      =>'number',
        'pagesize'      =>'number',
        'telephone'         => 'number|regex:(1[3-9])[0-9]{9}|length:11',
        'type_water'   => 'number',
        'month'   => 'length:1,8',
        'agent_id'   => 'number',
        'identity'   => 'number'

    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.number'     => '抱歉，页码只允许填写数字',
        'pagesize.require'     => '页码条数必须',
        'pagesize.number'     => '抱歉，页码条数只允许填写数字',
        'telephone.require'    => '电话必须',
        'telephone.number'     => '电话必须是数字',
        'telephone.regex'      => '电话格式不正确',
        'telephone.length'     => '电话只能在11位',
        'type_water.number'       => '类型ID必须是数字',
        'month.length'       => '月份在1到8个字符',
        'agent_id.number'     => '机构ID必须是数字',
        'identity.number'     => '身份ID必须是数字',
    ];  
}