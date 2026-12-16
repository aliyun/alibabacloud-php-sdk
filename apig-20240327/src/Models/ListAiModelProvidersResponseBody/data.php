<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\APIG\V20240327\Models\ListAiModelProvidersResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\APIG\V20240327\Models\ListAiModelProvidersResponseBody\data\items;
use AlibabaCloud\SDK\APIG\V20240327\Models\ListAiModelProvidersResponseBody\data\taskScenarioModels;

class data extends Model
{
    /**
     * @var items[]
     */
    public $items;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var taskScenarioModels[]
     */
    public $taskScenarioModels;

    /**
     * @var int
     */
    public $totalSize;
    protected $_name = [
        'items' => 'items',
        'pageNumber' => 'pageNumber',
        'pageSize' => 'pageSize',
        'taskScenarioModels' => 'taskScenarioModels',
        'totalSize' => 'totalSize',
    ];

    public function validate()
    {
        if (\is_array($this->items)) {
            Model::validateArray($this->items);
        }
        if (\is_array($this->taskScenarioModels)) {
            Model::validateArray($this->taskScenarioModels);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->items) {
            if (\is_array($this->items)) {
                $res['items'] = [];
                $n1 = 0;
                foreach ($this->items as $item1) {
                    $res['items'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->pageNumber) {
            $res['pageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['pageSize'] = $this->pageSize;
        }

        if (null !== $this->taskScenarioModels) {
            if (\is_array($this->taskScenarioModels)) {
                $res['taskScenarioModels'] = [];
                $n1 = 0;
                foreach ($this->taskScenarioModels as $item1) {
                    $res['taskScenarioModels'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->totalSize) {
            $res['totalSize'] = $this->totalSize;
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
        if (isset($map['items'])) {
            if (!empty($map['items'])) {
                $model->items = [];
                $n1 = 0;
                foreach ($map['items'] as $item1) {
                    $model->items[$n1] = items::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['pageNumber'])) {
            $model->pageNumber = $map['pageNumber'];
        }

        if (isset($map['pageSize'])) {
            $model->pageSize = $map['pageSize'];
        }

        if (isset($map['taskScenarioModels'])) {
            if (!empty($map['taskScenarioModels'])) {
                $model->taskScenarioModels = [];
                $n1 = 0;
                foreach ($map['taskScenarioModels'] as $item1) {
                    $model->taskScenarioModels[$n1] = taskScenarioModels::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['totalSize'])) {
            $model->totalSize = $map['totalSize'];
        }

        return $model;
    }
}
