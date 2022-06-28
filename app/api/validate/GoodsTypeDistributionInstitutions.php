<?php
namespace app\api\validate;

use think\Validate;

class GoodsTypeDistributionInstitutions extends Validate
{
    protected $rule =   [
	    'arylist'   	=> 'require|regex:\[{.*\}]',
		'id'        	=> 'require|number',
        'institutions_id'      => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
		'arylist.require'  => 'pos机json必须',
		'arylist.regex'    => 'pos机json格式不正确',
        'institutions_id.require' => '机构ID必须',
        'institutions_id.number'  => '抱歉，机构ID只允许填写数字',
    ];  
}