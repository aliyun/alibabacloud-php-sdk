<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\SearchKnowledgeBaseResponseBody\data\chunks;

use AlibabaCloud\Dara\Model;

class location extends Model
{
    /**
     * @var int[]
     */
    public $boxPx;

    /**
     * @var int
     */
    public $endMs;

    /**
     * @var int
     */
    public $figure;

    /**
     * @var string
     */
    public $kind;

    /**
     * @var int
     */
    public $matchedFrameMs;

    /**
     * @var int
     */
    public $page;

    /**
     * @var int[]
     */
    public $pageSizePx;

    /**
     * @var int
     */
    public $paragraph;

    /**
     * @var int
     */
    public $slide;

    /**
     * @var int
     */
    public $startMs;
    protected $_name = [
        'boxPx' => 'boxPx',
        'endMs' => 'endMs',
        'figure' => 'figure',
        'kind' => 'kind',
        'matchedFrameMs' => 'matchedFrameMs',
        'page' => 'page',
        'pageSizePx' => 'pageSizePx',
        'paragraph' => 'paragraph',
        'slide' => 'slide',
        'startMs' => 'startMs',
    ];

    public function validate()
    {
        if (\is_array($this->boxPx)) {
            Model::validateArray($this->boxPx);
        }
        if (\is_array($this->pageSizePx)) {
            Model::validateArray($this->pageSizePx);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->boxPx) {
            if (\is_array($this->boxPx)) {
                $res['boxPx'] = [];
                $n1 = 0;
                foreach ($this->boxPx as $item1) {
                    $res['boxPx'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->endMs) {
            $res['endMs'] = $this->endMs;
        }

        if (null !== $this->figure) {
            $res['figure'] = $this->figure;
        }

        if (null !== $this->kind) {
            $res['kind'] = $this->kind;
        }

        if (null !== $this->matchedFrameMs) {
            $res['matchedFrameMs'] = $this->matchedFrameMs;
        }

        if (null !== $this->page) {
            $res['page'] = $this->page;
        }

        if (null !== $this->pageSizePx) {
            if (\is_array($this->pageSizePx)) {
                $res['pageSizePx'] = [];
                $n1 = 0;
                foreach ($this->pageSizePx as $item1) {
                    $res['pageSizePx'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->paragraph) {
            $res['paragraph'] = $this->paragraph;
        }

        if (null !== $this->slide) {
            $res['slide'] = $this->slide;
        }

        if (null !== $this->startMs) {
            $res['startMs'] = $this->startMs;
        }

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['boxPx'])) {
            if (!empty($map['boxPx'])) {
                $model->boxPx = [];
                $n1 = 0;
                foreach ($map['boxPx'] as $item1) {
                    $model->boxPx[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['endMs'])) {
            $model->endMs = $map['endMs'];
        }

        if (isset($map['figure'])) {
            $model->figure = $map['figure'];
        }

        if (isset($map['kind'])) {
            $model->kind = $map['kind'];
        }

        if (isset($map['matchedFrameMs'])) {
            $model->matchedFrameMs = $map['matchedFrameMs'];
        }

        if (isset($map['page'])) {
            $model->page = $map['page'];
        }

        if (isset($map['pageSizePx'])) {
            if (!empty($map['pageSizePx'])) {
                $model->pageSizePx = [];
                $n1 = 0;
                foreach ($map['pageSizePx'] as $item1) {
                    $model->pageSizePx[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['paragraph'])) {
            $model->paragraph = $map['paragraph'];
        }

        if (isset($map['slide'])) {
            $model->slide = $map['slide'];
        }

        if (isset($map['startMs'])) {
            $model->startMs = $map['startMs'];
        }

        return $model;
    }
}
