<?php

namespace DagaSmart\Trade\Services;

use DagaSmart\Trade\Models\Trade;

/**
 * 交易分析服务类
 */
class StatService extends AdminService
{
    protected string $modelName = Trade::class;

    public function modeOption(): array
    {
        return $this->getModel()->modeOption();
    }
}
