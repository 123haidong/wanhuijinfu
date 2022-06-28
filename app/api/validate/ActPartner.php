<?php
namespace app\api\validate;

use think\Validate;

class ActPartner extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'page'      => 'number',
		'pagesize'  => 'number',
		'keyword'   => 'length:1,40',
		'type'      => 'require|number',
		'token'     => 'require|alphaNum',
		'partner_id'=> 'require|number',
        'status'     => 'require|number',
        'type_source'     => 'require|number',
        'pos_type'     => 'require|number',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'partner_id.require'   => '用户partner_id必须',
		'partner_id.number'    => '抱歉，只允许填写数字',
		'page.number'          => '当前页必须是数字',
		'pagesize.number'      => '分页数必须是数字',
		'keyword.length'       => '关键词在1到10个字符',
		'keyword.chsDash'      => '关键词不符合规则',
		'type.number'          => '属性值必须是数字',
		'type.require'         => '属性值必须',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'status.number'        => '状态值必须是数字',
        'status.require'       => '状态值必须',
        'type_source.number'   => '来源值必须是数字',
        'type_source.require'  => '来源值必须',
        'pos_type.number'      => '机器类型值必须是数字',
        'pos_type.require'     => '机器类型值必须',
    ];  
}