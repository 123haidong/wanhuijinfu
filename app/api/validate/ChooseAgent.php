<?php
namespace app\api\validate;

use think\Validate;

class ChooseAgent extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
		'token'         => 'require|alphaNum',
        'name'          => 'length:2,12|chs',
        'telephone'     => 'number|regex:(1[3-9])[0-9]{9}|length:11',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
//        'name.require'         => '用户真名必须',
        'name.length'          => '用户真名只能在2到4位',
        'name.chs'             => '抱歉，只允许填写中文',
        'telephone.regex'      => '电话格式不正确',
        'telephone.length'     => '电话只能在11位',
    ];  
}