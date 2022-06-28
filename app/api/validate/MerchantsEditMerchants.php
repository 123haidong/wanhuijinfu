<?php
namespace app\api\validate;

use think\Validate;

class MerchantsEditMerchants extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'merchants_id'  =>'require|number',
        'merchants_name'      => 'require|chsAlpha',
        'telephone' => 'require|regex:(1[3-9])[0-9]{9}|length:11',
        'merchants_idcode'    => 'require|length:18'
    ];  
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'merchants_id.require'       => '商户id必须',
        'merchants_id.number'       => '商户ID只允许填写数字',
        'name.require'  => '名字必须',
        'name.chsAlpha'    => '名字格式错误',
        'telephone.require'           => '电话号码必须',
        'telephone.regex'     => '电话格式不正确',
        'telephone.length'     => '电话号码只能在11位',
        'idcode.require'           => '身份证号码必须',
        'idcode.length'            => '身份证号18位'

    ];  
}