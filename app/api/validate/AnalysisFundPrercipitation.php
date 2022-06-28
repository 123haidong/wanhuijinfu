<?php
namespace app\api\validate;

use think\Validate;

class AnalysisFundPrercipitation extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
		'institution_id'	=> 'number',
		'investment_id'		=> 'number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，用户ID只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
		'institution_id.number'=> '机构ID格式错误',
		'investment_id.number' => '招商中心ID格式错误'
    ];  
}