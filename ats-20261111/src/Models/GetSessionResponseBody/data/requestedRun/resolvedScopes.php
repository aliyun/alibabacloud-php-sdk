<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun\resolvedScopes\features;

class resolvedScopes extends Model
{
    /**
     * @var int
     */
    public $catalogRevision;

    /**
     * @var features[]
     */
    public $features;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string[]
     */
    public $moduleIds;

    /**
     * @var string
     */
    public $objectId;

    /**
     * @var string
     */
    public $objectType;
    protected $_name = [
        'catalogRevision' => 'CatalogRevision',
        'features' => 'Features',
        'mode' => 'Mode',
        'moduleIds' => 'ModuleIds',
        'objectId' => 'ObjectId',
        'objectType' => 'ObjectType',
    ];

    public function validate()
    {
        if (\is_array($this->features)) {
            Model::validateArray($this->features);
        }
        if (\is_array($this->moduleIds)) {
            Model::validateArray($this->moduleIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->catalogRevision) {
            $res['CatalogRevision'] = $this->catalogRevision;
        }

        if (null !== $this->features) {
            if (\is_array($this->features)) {
                $res['Features'] = [];
                $n1 = 0;
                foreach ($this->features as $item1) {
                    $res['Features'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->mode) {
            $res['Mode'] = $this->mode;
        }

        if (null !== $this->moduleIds) {
            if (\is_array($this->moduleIds)) {
                $res['ModuleIds'] = [];
                $n1 = 0;
                foreach ($this->moduleIds as $item1) {
                    $res['ModuleIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->objectId) {
            $res['ObjectId'] = $this->objectId;
        }

        if (null !== $this->objectType) {
            $res['ObjectType'] = $this->objectType;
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
        if (isset($map['CatalogRevision'])) {
            $model->catalogRevision = $map['CatalogRevision'];
        }

        if (isset($map['Features'])) {
            if (!empty($map['Features'])) {
                $model->features = [];
                $n1 = 0;
                foreach ($map['Features'] as $item1) {
                    $model->features[$n1] = features::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Mode'])) {
            $model->mode = $map['Mode'];
        }

        if (isset($map['ModuleIds'])) {
            if (!empty($map['ModuleIds'])) {
                $model->moduleIds = [];
                $n1 = 0;
                foreach ($map['ModuleIds'] as $item1) {
                    $model->moduleIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ObjectId'])) {
            $model->objectId = $map['ObjectId'];
        }

        if (isset($map['ObjectType'])) {
            $model->objectType = $map['ObjectType'];
        }

        return $model;
    }
}
