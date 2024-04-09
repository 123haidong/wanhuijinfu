<?php

return [
    // 默认使用的数据库连接配置
    'default'         => env('database.driver', 'mysql'),

    // 自定义时间查询规则
    'time_query_rule' => [],

    // 自动写入时间戳字段
    // true为自动识别类型 false关闭
    // 字符串则明确指定时间字段类型 支持 int timestamp datetime date
    'auto_timestamp'  => true,

    // 时间字段取出后的默认时间格式
    'datetime_format' => 'Y-m-d H:i:s',

    // 时间字段配置 配置格式：create_time,update_time
    'datetime_field'  => '',

    // 数据库连接配置信息
    'connections'     => [
        'mysql' => [
            // 数据库类型
            'type'            => env('database.type', 'mysql'),
            // 服务器地址
            'hostname'        => env('database.hostname', '8.142.153.25'),
            // 数据库名
            'database'        => env('database.database', 'zybnew'),
            // 用户名
            'username'        => env('database.username', 'zybnew'),
            // 密码
            'password'        => env('database.password', '2x3knc5K76c3CzH2'),
            // 端口
            'hostport'        => env('database.hostport', '3306'),
            // 数据库连接参数
            'params'          => [],
            // 数据库编码默认采用utf8
            'charset'         => env('database.charset', 'utf8'),
            // 数据库表前缀
            'prefix'          => env('database.prefix', 'cj_'),

            // 数据库部署方式:0 集中式(单一服务器),1 分布式(主从服务器)
            'deploy'          => 0,
            // 数据库读写是否分离 主从式有效
            'rw_separate'     => false,
            // 读写分离后 主服务器数量
            'master_num'      => 1,
            // 指定从服务器序号
            'slave_no'        => '',
            // 是否严格检查字段是否存在
            'fields_strict'   => true,
            // 是否需要断线重连
            'break_reconnect' => false,
            // 监听SQL
            'trigger_sql'     => env('app_debug', true),
            // 开启字段缓存
            'fields_cache'    => false,
        ],

        'xiaohui' => [
            // 数据库类型
            'type'            => env('database1.type', 'mysql'),
            // 服务器地址
            'hostname'        => env('database1.hostname', '123.56.231.135'),
            // 数据库名
            'database'        => env('database1.database', 'xiaohui'),
            // 用户名
            'username'        => env('database1.username', 'xiaohui'),
            // 密码
            'password'        => env('database1.password', 'TJbMs77pCEcSEf2s'),
            // 端口
            'hostport'        => env('database1.hostport', '3306'),
            // 数据库连接参数
            'params'          => [],
            // 数据库编码默认采用utf8
            'charset'         => env('database1.charset', 'utf8'),
            // 数据库表前缀
            'prefix'          => env('database1.prefix', 'sh_'),

            // 数据库部署方式:0 集中式(单一服务器),1 分布式(主从服务器)
            'deploy'          => 0,
            // 数据库读写是否分离 主从式有效
            'rw_separate'     => false,
            // 读写分离后 主服务器数量
            'master_num'      => 1,
            // 指定从服务器序号
            'slave_no'        => '',
            // 是否严格检查字段是否存在
            'fields_strict'   => true,
            // 是否需要断线重连
            'break_reconnect' => false,
            // 监听SQL
            'trigger_sql'     => env('app_debug', true),
            // 开启字段缓存
            'fields_cache'    => false,
        ],


        '顺风车' => [
            // 数据库类型
            'type'            => env('database1.type', 'mysql'),
            // 服务器地址
            'hostname'        => env('database1.hostname', '8.142.153.25'),
            // 数据库名
            'database'        => env('database1.database', 'jyk'),
            // 用户名
            'username'        => env('database1.username', 'jyk'),
            // 密码
            'password'        => env('database1.password', '6ePRDnkiSN5Dtyph'),
            // 端口
            'hostport'        => env('database1.hostport', '3306'),
            // 数据库连接参数
            'params'          => [],
            // 数据库编码默认采用utf8
            'charset'         => env('database1.charset', 'utf8'),
            // 数据库表前缀
            'prefix'          => env('database1.prefix', 'sh_'),

            // 数据库部署方式:0 集中式(单一服务器),1 分布式(主从服务器)
            'deploy'          => 0,
            // 数据库读写是否分离 主从式有效
            'rw_separate'     => false,
            // 读写分离后 主服务器数量
            'master_num'      => 1,
            // 指定从服务器序号
            'slave_no'        => '',
            // 是否严格检查字段是否存在
            'fields_strict'   => true,
            // 是否需要断线重连
            'break_reconnect' => false,
            // 监听SQL
            'trigger_sql'     => env('app_debug', true),
            // 开启字段缓存
            'fields_cache'    => false,
        ],

        // 更多的数据库配置信息
    ],
];
