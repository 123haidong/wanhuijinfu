<?php
namespace app\api\validate;

use think\Validate;

class UserEditUser extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'partner_id'    => 'require|number',
        'partner_title' => 'require|length:2,16',
        'partner_name'  => 'require|chsAlpha',
        'partner_telephone'     => 'regex:(1[3-9])[0-9]{9}',
        'partner_idcode'        => 'require|length:18',
        'partner_state' => 'require|number',
        'province'      => 'require|chs',
        'city'          => 'require|chs',
        'area'          => 'require|chs',
        'password'      => 'length:6~18',
        
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
        'partner_id.require'   => '指定的代理商ID必须',
        'partner_id.number'    => '指定的代理商ID格式不正确',
        'partner_title.require'=> '代理商的名字必须',
        'partner_title.length' => '代理商的名称长度为2~16',
        'partner_name.require'      => '用户名必须',
        'partner_name.chsAlpha'     => '名字为汉字',
        'partner_telephone.regex'   => '电话格式不正确，且位数为11位',
        'partner_idcode.require'    => '身份证号码必须',
        'partner_idcode.length'     => '身份证号码18位',
        'partner_state.require'     => '状态必须',
        'partner_state.number' => '状态格式不正确',
        'province.require'     => '省必须',
        'province.chs'      => '省为汉字',
        'city.require'      => '市必须',
        'city.chs'          => '市为汉字',
        'area.require'      => '区必须',
        'area.chs'          => '区为汉字',
        'password'          => '密码长度6~18位',
    ];  
}