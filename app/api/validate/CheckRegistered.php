<?php

namespace app\api\validate;

use think\Validate;

class CheckRegistered extends Validate
{
    protected $rule = [
        'id' => 'require|number',
        'name_background' => 'require|chsDash',
        'token' => 'require|alphaNum',
        'telephone' => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
        'idcode' => 'require|alphaNum|length:18',
        'name' => 'require|chsDash',
        'password' => 'require|alphaNum',
        'cpassword' => 'require|alphaNum',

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
        'telephone.require' => '手机号必须',
        'telephone.number' => '手机号必须是数字',
        'password.require'     => '密码必须',
        'password.alphaNum'    => '密码只能为字母和数字',
        'cpassword.require'     => '重复密码必须',
        'cpassword.alphaNum'    => '重复密码只能为字母和数字',
    ];
}