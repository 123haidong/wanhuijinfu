<?php
namespace app\api\validate;

use think\Validate;

class DistributionPageInstitutions extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
        'pos_start'  => 'alphaNum',
        'pos_end'    => 'alphaNum',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
        'pos_start.alphaNum'     => '开始时间类型错误',
        'pos_end.alphaNum'       => '结束时间类型错误',
    ];  
}