<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\ClearKgDataRequest;

use AlibabaCloud\Dara\Model;

class clearCommand extends Model
{
    /**
     * @var string[]
     */
    public $entityTypeCodes;

    /**
     * @var bool
     */
    public $isRetry;

    /**
     * @var string[]
     */
    public $relationTypeCodes;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'entityTypeCodes' => 'EntityTypeCodes',
        'isRetry' => 'IsRetry',
        'relationTypeCodes' => 'RelationTypeCodes',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        if (\is_array($this->entityTypeCodes)) {
            Model::validateArray($this->entityTypeCodes);
        }
        if (\is_array($this->relationTypeCodes)) {
            Model::validateArray($this->relationTypeCodes);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->entityTypeCodes) {
            if (\is_array($this->entityTypeCodes)) {
                $res['EntityTypeCodes'] = [];
                $n1 = 0;
                foreach ($this->entityTypeCodes as $item1) {
                    $res['EntityTypeCodes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->isRetry) {
            $res['IsRetry'] = $this->isRetry;
        }

        if (null !== $this->relationTypeCodes) {
            if (\is_array($this->relationTypeCodes)) {
                $res['RelationTypeCodes'] = [];
                $n1 = 0;
                foreach ($this->relationTypeCodes as $item1) {
                    $res['RelationTypeCodes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['EntityTypeCodes'])) {
            if (!empty($map['EntityTypeCodes'])) {
                $model->entityTypeCodes = [];
                $n1 = 0;
                foreach ($map['EntityTypeCodes'] as $item1) {
                    $model->entityTypeCodes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['IsRetry'])) {
            $model->isRetry = $map['IsRetry'];
        }

        if (isset($map['RelationTypeCodes'])) {
            if (!empty($map['RelationTypeCodes'])) {
                $model->relationTypeCodes = [];
                $n1 = 0;
                foreach ($map['RelationTypeCodes'] as $item1) {
                    $model->relationTypeCodes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
