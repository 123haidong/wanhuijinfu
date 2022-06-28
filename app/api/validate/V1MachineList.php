<?php
namespace app\api\validate;

use think\Validate;

class V1MachineList extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      => 'number',
        'pagesize'  => 'number',
        'token'     => 'require|alphaNum',
        'goods_id'  => 'require|alphaNum',
        'name'      => 'chsDash',
        'start_time' => 'date',
        'end_time'   => 'date',
        'telephone'  => 'number|regex:(1[3-9])[0-9]{9}|length:11',
        'pos_sn'   => 'alphaNum',
        'type'     => 'number',
        'type_time'=> 'number',
    ];

    protected $message  =   [
        'id.require'           => '用户id必须',
        'id.number'            => '抱歉，只允许填写数字',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
        'goods_id.require'     => 'pos机类型必须',
        'goods_id.number'      => '抱歉，只允许填写数字',
        'name.require'         => '姓名必须',
        'name.chsDash'         => '姓名格式不正确',
        'start_time.date'      => '时间格式不正确',
        'end_time.date'        => '时间格式不正确',
        'telephone.require'    => '电话必须',
        'telephone.number'     => '电话必须是数字',
        'telephone.regex'      => '电话格式不正确',
        'telephone.length'     => '电话只能在11位',
        'pos_sn.alphaNum'       => '机具SN必须是字母和数字',
        'type.require'         => '类型必须',
        'type.number'          => '抱歉，类型只允许填写数字',
        'type_time.require'         => '时间类型必须',
        'type_time.number'          => '抱歉，时间类型只允许填写数字',
    ];
}