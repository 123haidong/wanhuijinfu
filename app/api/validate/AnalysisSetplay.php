<?php
namespace app\api\validate;

use think\Validate;

class AnalysisSetplay extends Validate
{
    protected $rule =   [
        'id'            => 'require|number',
        'partner_id'    => 'require|number',
        'title_array'   => 'require',
    ];
    
    protected $message  =   [
        'id.require'       => '用户id必须',
		'id.number'        => '用户id规则错误',
        'partnerid.require'=> '指定用户id必须',
		'partnerid.number' => '指定用户id规则错误',
        'title_array.require'   => '修改的值必须',
    ];  
}