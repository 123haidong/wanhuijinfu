<?php
namespace app\api\validate;

use think\Validate;

class PosDormat extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'page'      => 'number',
        'pagesize'  => 'number',
        'pos_sn'    => 'length:1,50',
        'institution_id' => 'number',
        "partner_id"=> "number",
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.number'      => '抱歉，页码允许填写数字',
        'pagesize.number'      => '抱歉，每页条数允许填写数字。',
        'institution_id.number'   => '抱歉，机构ID允许填写数字。',
        'partner_id.number'   => '抱歉，代理商ID允许填写数字。',
        "pos_sn.length"       => "SN搜索 过长。",
    ];  
}