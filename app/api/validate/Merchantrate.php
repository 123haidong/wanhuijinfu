<?php
namespace app\api\validate;

use think\Validate;

class Merchantrate extends Validate
{
    protected $rule =   [
        'id'        => 'require|number',
		'token'     => 'require|alphaNum',
        'page'      => 'number',
        'pagesize'  => 'number',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'keywordsn'   => 'length:1,30|chsDash',
        'keywordname'   => 'length:1,100|chsDash',
    ];
    
    protected $message  =   [
        'id.require'           => '用户id必须',
		'token.require'        => 'token码必须',
		'token.alphaNum'       => 'token码格式错误',
        'page.number'          => '当前页必须是数字',
        'pagesize.number'      => '分页数必须是数字',
        'keywordsn.length'       => '关键词在1到30个字符',
        'keywordsn.chsDash'      => '关键词不符合规则',
        'keywordname.length'       => '关键词在1到100个字符',
        'keywordname.chsDash'      => '关键词不符合规则',
    ];
}