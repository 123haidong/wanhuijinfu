<?php
namespace app\api\validate;

use think\Validate;

class WithdrawalChangPaid extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'bankname'   => 'require|chs|length:2,50',
        'partner_name'   => 'require|chs|length:2,12',
        'money'    => 'require|number',
        'pid'     => 'require|number',
        'idcode'     => 'require|alphaNum',
        'phone'     => 'require|number|regex:(1[3-9])[0-9]{9}|length:11',
        'cardnum' => 'require|alphaNum',
        'pay_type'   => 'require|number',
        'cash_id'   => 'require|number',

    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'partner_name.require'      => '用户姓名必须',
        'partner_name.chs'      => '用户姓名必须为汉字',
        'partner_name.length:2,12'      => '用户姓名位数不正确',
        'bankname.require'      => '银行卡开户行必须',
        'bankname.chs'      => '银行开户行必须为汉字',
        'bankname.length:2,50'      => '银行开户行位数不正确',
        'money.require'           => '金额必须',
        'money.number'            => '抱歉，金额只允许填写数字',
        'pid.require'           => '代理商ID必须',
        'pid.number'            => '抱歉，代理商ID只允许填写数字',
        'idcode.require'           => '身份证号必须',
        'idcode.alphaNum'            => '抱歉，身份证号格式不正确',
        'phone.require'           => '电话号必须',
        'phone.number'            => '抱歉，电话号只允许填写数字',
        'phone.regex:(1[3-9])[0-9]{9}|length:11'           => '电话号格式不正确',
        'cardnum.require'           => '银行卡号必须',
        'cardnum.alphaNum'            => '抱歉，银行卡号格式不正确',
        'pay_type.require'           => '支付类型必须',
        'pay_type.number'            => '抱歉，支付类型只允许填写数字',
        'cash_id.require'           => '提现流水ID必须',
        'cash_id.number'            => '抱歉，提现流水ID只允许填写数字',
    ];
}