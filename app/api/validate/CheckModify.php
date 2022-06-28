<?php

namespace app\api\validate;

use think\Validate;

class CheckModify extends Validate
{
    protected $rule = [
        'id' => 'require|number',
        'name_background' => 'require|chsDash',
        'token' => 'require|alphaNum',
        'old_telephone' => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
        'new_telephone' => 'number|regex:(1[3-9])[0-9]{9}|length:11',
        'idcode' => 'require|alphaNum|length:18',
        'name' => 'require|chsDash',
        'code' => 'require|number|length:6',
        'identity'=>'number'

    ];

    protected $message = [
        'id.require' => '用户id必须',
        'id.number' => '抱歉，只允许填写数字',
        'name_background.require' => '机构名称必须',
        'name_background.chsDash' => '机构名称格式不正确',
        'name.require' => '机构名称必须',
        'name.chsDash' => '机构名称格式不正确',
        'token.require' => 'token码必须',
        'token.alphaNum' => 'token码格式错误',
        'old_telephone.require' => '原手机号必须',
        'old_telephone.number' => '原手机号必须是数字',
        'new_telephone.number' => '新手机号必须是数字',
        'code.require'         => '手机验证码必须',
        'code.number'          => '手机验证码必须是数字',
        'code.length'          => '手机验证码只能在6位',
        'idcode.require'       => '身份证号码必须',
        'idcode.alphaNum'      => '身份证号码格式错误',
        'identity.number'          => '身份必须是数字',
    ];
}