<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models\BatchUpdateAppDatabaseRecordsResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var int
     */
    public $affectedCount;

    /**
     * @var mixed[][]
     */
    public $failedItems;

    /**
     * @var string[]
     */
    public $updatedIds;
    protected $_name = [
        'affectedCount' => 'AffectedCount',
        'failedItems' => 'FailedItems',
        'updatedIds' => 'UpdatedIds',
    ];

    public function validate()
    {
        if (\is_array($this->failedItems)) {
            Model::validateArray($this->failedItems);
        }
        if (\is_array($this->updatedIds)) {
            Model::validateArray($this->updatedIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->affectedCount) {
            $res['AffectedCount'] = $this->affectedCount;
        }

        if (null !== $this->failedItems) {
            if (\is_array($this->failedItems)) {
                $res['FailedItems'] = [];
                $n1 = 0;
                foreach ($this->failedItems as $item1) {
                    if (\is_array($item1)) {
                        $res['FailedItems'][$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $res['FailedItems'][$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (null !== $this->updatedIds) {
            if (\is_array($this->updatedIds)) {
                $res['UpdatedIds'] = [];
                $n1 = 0;
                foreach ($this->updatedIds as $item1) {
                    $res['UpdatedIds'][$n1] = $item1;
                    ++$n1;
                }
            }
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
        if (isset($map['AffectedCount'])) {
            $model->affectedCount = $map['AffectedCount'];
        }

        if (isset($map['FailedItems'])) {
            if (!empty($map['FailedItems'])) {
                $model->failedItems = [];
                $n1 = 0;
                foreach ($map['FailedItems'] as $item1) {
                    if (!empty($item1)) {
                        $model->failedItems[$n1] = [];
                        foreach ($item1 as $key2 => $value2) {
                            $model->failedItems[$n1][$key2] = $value2;
                        }
                    }
                    ++$n1;
                }
            }
        }

        if (isset($map['UpdatedIds'])) {
            if (!empty($map['UpdatedIds'])) {
                $model->updatedIds = [];
                $n1 = 0;
                foreach ($map['UpdatedIds'] as $item1) {
                    $model->updatedIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        return $model;
    }
}
