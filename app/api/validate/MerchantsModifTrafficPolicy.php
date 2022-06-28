<?php
namespace app\api\validate;

use think\Validate;

class MerchantsModifTrafficPolicy extends Validate
{
    protected $rule =   [
		'id'        => 'require|number',
        'arylist'   	=> 'require|regex:\[{.*\}]',
        'CardTemplateCode'     => 'require',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'CardTemplateCode.require'       => '流量卡政策代码必须',
        'arylist.require'  => 'pos机json必须',
        'arylist.regex'    => 'pos机json格式不正确',
    ];  
}