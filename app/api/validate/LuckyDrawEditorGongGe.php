<?php
namespace app\api\validate;

use think\Validate;

class LuckyDrawEditorGongGe extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'ary_list'  =>'require|regex:\[{.*\}]',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'ary_list.require'  => '数据必须',
        'ary_list.regex'    => '数据json格式不正确',

    ];  
}