<?php
namespace app\api\validate;

use think\Validate;

class WithdrawalCash extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'keyword'   => 'chs|length:2,12',
        'adminuser_id'    => 'number',
        'status_id'    => 'number',
        'pay_type'     => 'number',
        'page'     => 'require|number',
        'pagesize'     => 'require|number',
        'start' => 'date',
        'end'   => 'date',
        'type_partner' => 'require|number',
        'bankpass'      	=> 'require|length:6,18',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'keyword.chs'      => '用户姓名必须为汉字',
        'keyword.length:2,12'      => '用户姓名位数不正确',
        'status_id.number'        => '抱歉，提现状态只允许填写数字',
        'adminuser_id.number'        => '抱歉，机构只允许填写数字',
        'pay_type.number'        => '抱歉，提现方式必须填写数字',
        'page.require'          => '页码必须存在',
        'page.number'          => '当前页必须是数字',
        'pagesize.require'      => '分页数必须存在',
        'pagesize.number'      => '分页数必须是数字',
        'start_time.date'      => '开始时间格式不正确',
        'end_time.date'        => '结束时间格式不正确',
        'type_partner.require'           => '用户类型必须',
        'type_partner.number'            => '抱歉，用户类型只允许填写数字',
        'bankpass.require' 		=> '操作密码必须',
        'bankpass.length' 		=> '操作密码长度6~18位',
    ];
}