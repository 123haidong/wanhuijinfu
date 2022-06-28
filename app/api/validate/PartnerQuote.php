<?php
namespace app\api\validate;

use think\Validate;

class PartnerQuote extends Validate
{
    protected $rule =   [
	    'id'                => 'require|number',
	    'name'              => 'require|length:2,12|chs',
        'idcard'            => 'require|length:2,20',
		'idimage1'          => 'require|min:60',
		'idimage2'          => 'require|min:60',
        'idimage3'          => 'require|min:60',
        'idimage4'          => 'require|min:60',
        'idimage5'          => 'require|min:60',
		'safetycode'        => 'require',
		'token'             => 'require|alphaNum',
        'pos_sn'             => 'require|alphaNum|length:5,30',
        'rate'             => 'require|float',
        'deposit'             => 'require|number',
        'telephone'             => 'require|max:11|/^1[3-8]{1}[0-9]{9}$/',
        'opening_bank'             => 'require|length:2,30|chs',
        'card_number'             => 'require|length:12,22',
        'address'             => 'require|length:2,90|chs',
    ];
    
    protected $message  =   [
		'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'name.require'         => '用户真名必须',
		'name.length'          => '用户真名只能在2到4位',
		'name.chs'             => '抱歉，只允许填写中文',
        'address.require'         => '用户真名必须',
        'address.length'          => '用户真名只能在2到30位',
        'address.chs'             => '抱歉，只允许填写中文',
        'opening_bank.require'         => '用户真名必须',
        'opening_bank.length'          => '用户真名只能在2到10位',
        'opening_bank.chs'             => '抱歉，只允许填写中文',
		'idcard.require'       => '身份证号码必须',
		'idcard.length:2,20'      => '身份证号码格式错误',
        'card_number.require'       => '银行卡号码必须',
        'card_number.length:12,22'      => '银行卡号格式错误',
		'idimage1.require'     => '身份证正面必须',
		'idimage1.min'         => '图片格式不正确',
		'idimage2.require'     => '身份证反面必须',
		'idimage2.min'         => '图片格式不正确',
        'idimage3.require'     => '手持身份证必须',
        'idimage3.min'         => '图片格式不正确',
        'idimage4.require'     => '银行卡正面必须',
        'idimage4.min'         => '图片格式不正确',
        'idimage5.require'     => '银行卡反面必须',
        'idimage5.min'         => '图片格式不正确',
		'safetycode.require'   => '安全码必须',
		'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
        'pos_sn.require'        => 'SN必须',
        'pos_sn.alphaNum'       => 'pos_sn格式错误',
        'pos_sn.length:5,30'        => 'pos_sn必须是5到30位',
        'rate.require'       => '费率必须',
        'rate.float'       => '费率必须是小数',
        'deposit.require'           => '用户押金必须',
        'deposit.number'            => '抱歉，押金只允许填写数字',
        'telephone.require'           => '用户手机号必须',
        'telephone.max:11|/^1[3-8]{1}[0-9]{9}$/'          => '抱歉，手机号格式不正确',
    ];  
}