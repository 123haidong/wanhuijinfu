<?php
namespace app\api\validate;

use think\Validate;

class ElectricSilverInvoice extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      =>'number',
        'pagesize'      =>'number',
        'institutions_id' => 'number',
        'trading_month' => 'length:1,40',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.require'     => '页码必须',
        'page.number'     => '抱歉，页码只允许填写数字',
        'pagesize.require'     => '页码条数必须',
        'pagesize.number'     => '抱歉，页码条数只允许填写数字',
        'institutions_id.number'        => '机构ID格式错误',
        'trading_month.length'    => '激活代码格式不正确',
    ];  
}