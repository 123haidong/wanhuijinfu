<?php
namespace app\api\validate;

use think\Validate;

class PosRateAction extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
        'water_id'      => 'number',
        'pagesize'  => 'number',
        "pos_sn"    => "alphaNum",
        "status"    => "number",
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '抱歉，只允许填写数字',
        'page.number'      => '抱歉，页码允许填写数字',
        'pagesize.number'  => '抱歉，每页条数允许填写数字',
        "pos_sn.number"    => "SN码格式错误",
        "status.number"    => "状态码格式错误",
    ];  
}