<?php

namespace plugin\mch\app\service;

use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\BorderPart;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;

/**
 * 商户平台 Excel 写入类
 */
class OpenSpoutWriter
{
    /**
     * 操作实例
     * @var Writer
     */
    protected $instance;

    /**
     * 文件路径
     * @var string
     */
    protected $filepath;

    /**
     * 初始化
     * @param string $fileName 文件名称
     */
    public function __construct(string $fileName)
    {
        $this->filepath = $this->getFileName($fileName);
        $this->instance = new Writer();
        $this->instance->openToFile($this->filepath);
    }

    /**
     * 获取完整的文件路径
     */
    public function getFileName(string $fileName): string
    {
        $path = config('plugin.mch.sys_cache.export_path', base_path() . '/plugin/mch/public/export/');
        @mkdir($path, 0777, true);
        return $path . $fileName;
    }

    /**
     * 设置表格宽度
     */
    public function setWidth(array $width = []): void
    {
        if (empty($width)) {
            return;
        }
        $sheet = $this->instance->getCurrentSheet();
        foreach ($width as $key => $value) {
            $sheet->setColumnWidth($value, $key + 1);
        }
    }

    /**
     * 设置表头
     */
    public function setHeader(array $header = [], $style = null): void
    {
        if (empty($style)) {
            $style = $this->makeDefaultStyle(true);
        }
        $this->instance->addRow(Row::fromValues($header, $style));
    }

    /**
     * 设置数据
     */
    public function setData(array $data = [], $style = null, array $filter = []): void
    {
        if (empty($style)) {
            $style = $this->makeDefaultStyle();
        }
        foreach ($data as $row) {
            if (!empty($filter)) {
                foreach ($filter as $key => $value) {
                    foreach ($value as $item) {
                        if (($item['value'] ?? null) == ($row[$key] ?? null)) {
                            $row[$key] = $item['label'] ?? $row[$key];
                            break;
                        }
                    }
                }
            }
            $this->instance->addRow(Row::fromValues($row, $style));
        }
    }

    /**
     * 获取文件
     */
    public function returnFile(): string
    {
        $this->instance->close();
        return $this->filepath;
    }

    /**
     * 默认单元格样式
     */
    private function makeDefaultStyle(bool $bold = false): Style
    {
        $border = new Border(
            new BorderPart('top', 'black', 'thin'),
            new BorderPart('right', 'black', 'thin'),
            new BorderPart('bottom', 'black', 'thin'),
            new BorderPart('left', 'black', 'thin'),
        );
        $style = new Style();
        if ($bold) {
            $style->setFontBold();
        }
        $style->setCellAlignment('center');
        $style->setBorder($border);
        return $style;
    }
}
