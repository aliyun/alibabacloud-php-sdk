<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class AlterPartitionStorageRequest extends Model
{
    /**
     * @var string
     */
    public $partitionName;

    /**
     * @var string
     */
    public $storageAction;

    /**
     * @var string[]
     */
    public $storageActionParams;

    /**
     * @var string
     */
    public $storageClass;
    protected $_name = [
        'partitionName' => 'partitionName',
        'storageAction' => 'storageAction',
        'storageActionParams' => 'storageActionParams',
        'storageClass' => 'storageClass',
    ];

    public function validate()
    {
        if (\is_array($this->storageActionParams)) {
            Model::validateArray($this->storageActionParams);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->partitionName) {
            $res['partitionName'] = $this->partitionName;
        }

        if (null !== $this->storageAction) {
            $res['storageAction'] = $this->storageAction;
        }

        if (null !== $this->storageActionParams) {
            if (\is_array($this->storageActionParams)) {
                $res['storageActionParams'] = [];
                foreach ($this->storageActionParams as $key1 => $value1) {
                    $res['storageActionParams'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->storageClass) {
            $res['storageClass'] = $this->storageClass;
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
        if (isset($map['partitionName'])) {
            $model->partitionName = $map['partitionName'];
        }

        if (isset($map['storageAction'])) {
            $model->storageAction = $map['storageAction'];
        }

        if (isset($map['storageActionParams'])) {
            if (!empty($map['storageActionParams'])) {
                $model->storageActionParams = [];
                foreach ($map['storageActionParams'] as $key1 => $value1) {
                    $model->storageActionParams[$key1] = $value1;
                }
            }
        }

        if (isset($map['storageClass'])) {
            $model->storageClass = $map['storageClass'];
        }

        return $model;
    }
}
