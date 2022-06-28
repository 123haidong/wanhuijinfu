<?php
namespace app\api\validate;

use think\Validate;

class SystemCode extends Validate
{
    protected $rule =   [
        'id'             => 'require|number',
        'mobile'         => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
		'type_code'           => 'require|number|between:1,10',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'mobile.require'        => '电话号码必须',
		'mobile.number'         => '抱歉，只允许填写数字',
		'mobile.regex'          => '电话号码格式不正确',
		'mobile.length'         => '电话号码必须为11位',
		'type_code.require'          => '类型必须',
		'type_code.number'           => '抱歉，只允许填写数字',
		'type_code.between'          => '抱歉，只能在1~10之间',
    ];  
}