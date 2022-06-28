<?php
namespace app\api\validate;

use think\Validate;

class PartnerIdenti extends Validate
{
    protected $rule =   [
        'id'                => 'require|number',
        'name'              => 'require|length:2,12|chs',
        'idcode'            => 'require|alphaNum|length:18',
        'idimage1'          => 'require|min:60',
        'idimage2'          => 'require|min:60',
        'safetycode'        => 'require',
        'token'             => 'require|alphaNum',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'name.require'         => '用户真名必须',
        'name.length'          => '用户真名只能在2到4位',
        'name.chs'             => '抱歉，只允许填写中文',
        'idcode.require'       => '身份证号码必须',
        'idcode.alphaNum'      => '身份证号码格式错误',
        'idcode.length'        => '身份证号码只能在18位',
        'idimage1.require'     => '身份证正面必须',
        'idimage1.min'         => '图片格式不正确',
        'idimage2.require'     => '身份证反面必须',
        'idimage2.min'         => '图片格式不正确',
        'safetycode.require'   => '安全码必须',
        'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
    ];
}