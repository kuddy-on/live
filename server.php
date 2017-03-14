#!/usr/bin/env php
<?php
/**
 * Created by PhpStorm.
 * User: hui
 * Date: 2017/2/27
 * Time: 17:14
 */

define('APP_PATH', __DIR__ . '/socket/');
define('BIND_MODULE','server/Worker');
// 加载框架引导文件
require __DIR__ . '/thinkphp/start.php';