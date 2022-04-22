<?php
declare (strict_types = 1);

namespace app\middleware;
use app\service\Token as TokenServer;

class Auth
{
    /**
     * 处理请求
     *
     * @param \think\Request $request
     * @param \Closure       $next
     * @return Response
     */
    public function handle($request, \Closure $next)
    {
        //
        //第一步先取token
        $token = $request->header('token');
        //jwt进行校验token
        $res = (new TokenServer())->chekToken($token);

        if ($res['code'] != 1) {
            return ['error_code' => 999, 'msg' => $res['msg'], 'data' => ''];
        }

        $request->uid = $res['data']->uid;
        return $next($request);
    }
}
