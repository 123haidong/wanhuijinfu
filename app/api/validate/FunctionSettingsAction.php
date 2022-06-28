<?php
namespace app\api\validate;

use think\Validate;

class FunctionSettingsAction extends Validate
{
    protected $rule =   [
	    'ary_list'   	=> 'require|regex:\[{.*\}]',
		'id'        	=> 'require|number',
        'platform_id'   => 'number',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
        'id.number'        => '抱歉，只允许填写数字',
		'ary_list.require'  => 'pos机json必须',
		'ary_list.regex'    => 'pos机json格式不正确',
        'platform_id.number'   => '抱歉，平台ID允许填写数字',

    ];  
}