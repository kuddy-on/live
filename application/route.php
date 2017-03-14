<?php
// +----------------------------------------------------------------------
// | ThinkPHP [ WE CAN DO IT JUST THINK ]
// +----------------------------------------------------------------------
// | Copyright (c) 2006~2016 http://thinkphp.cn All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( http://www.apache.org/licenses/LICENSE-2.0 )
// +----------------------------------------------------------------------
// | Author: liu21st <liu21st@gmail.com>
// +----------------------------------------------------------------------

use think\Route;

Route::rule([
    '/'                         => 'index/index',
    'admin'                     => 'admin/index/index',
    'admin/:action'             => 'admin/index/:action',
    'admin/:controller/:action' => 'admin/:controller/:action',
    '[:type]'                   => 'index/index'
]);

Route::pattern([
    'type' => '\w+'
]);