<?php
namespace app\api\validate;

use think\Validate;

class V5BillFenrunDetail extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
		'name'       => 'length:1,11|chsDash',
		'pos_sn'     => 'length:0,30',
		'start_time' => 'date',
        'end_time'   => 'date',
		'token'      => 'require|alphaNum',
        'type'        => 'require|number',
        'receive_type'=>'require|number'
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
		'name.length'          => '关键词在1到10个字符',
		'name.chsDash'         => '关键词不符合规则',
		'pos_sn.length'        => 'sn必须',
		'start_time.date'      => '时间格式不正确',
        'end_time.date'        => '时间格式不正确',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'type.number'          => '抱歉，卡类型只允许填写数字',
        'type.require'          => '抱歉，类型必须',
        'receive_type.number'          => '抱歉，平台只允许填写数字',
        'receive_type.require'          => '抱歉，平台必须',

    ];  
}