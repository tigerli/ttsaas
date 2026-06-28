<?php
namespace plugin\admin\process;
class Test
{
    public function run($args): void
    {
        echo '任务[Test]调用：' . date('Y-m-d H:i:s') . "\n";
    }
}