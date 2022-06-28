<?php
namespace app\api\validate;

use think\Validate;

class PartnerQuoteDetail extends Validate
{
    protected $rule =   [
	    'id'               => 'require|number',
		'token'            => 'require|alphaNum',
        'page'             => 'require|number',
        'pagesize'         => 'require|number',
        'state_id'         => 'require|number',
    ];
    
    protected $message  =   [
		'id.require'           => '用户id必须',
		'id.number'            => '抱歉，只允许填写数字',
		'token.require'        => 'token码必须',
        'token.alphaNum'       => 'token码格式错误',
        'page.require'        => '页码必须',
        'page.number'       => '页码必须是数字',
        'pagesize.require'     => '每页条数必须',
        'pagesize.number'       => '每页条数必须是数字',
        'state_id.require'        => '状态必须',
        'state_id.number'       => '状态必须是数字',
    ];  
}