<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest\resources\testObjectRefs;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest\resources\testObjectRefs\selection\featureRevisions;

class selection extends Model
{
    /**
     * @var string[]
     */
    public $featureIds;

    /**
     * @var featureRevisions[]
     */
    public $featureRevisions;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string[]
     */
    public $moduleIds;
    protected $_name = [
        'featureIds' => 'FeatureIds',
        'featureRevisions' => 'FeatureRevisions',
        'mode' => 'Mode',
        'moduleIds' => 'ModuleIds',
    ];

    public function validate()
    {
        if (\is_array($this->featureIds)) {
            Model::validateArray($this->featureIds);
        }
        if (\is_array($this->featureRevisions)) {
            Model::validateArray($this->featureRevisions);
        }
        if (\is_array($this->moduleIds)) {
            Model::validateArray($this->moduleIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->featureIds) {
            if (\is_array($this->featureIds)) {
                $res['FeatureIds'] = [];
                $n1 = 0;
                foreach ($this->featureIds as $item1) {
                    $res['FeatureIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->featureRevisions) {
            if (\is_array($this->featureRevisions)) {
                $res['FeatureRevisions'] = [];
                $n1 = 0;
                foreach ($this->featureRevisions as $item1) {
                    $res['FeatureRevisions'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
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

        return $res;
    }

    public function toMap($noStream = false)
    {
        return $this->toArray($noStream);
    }

    public static function fromMap($map = [])
    {
        $model = new self();
        if (isset($map['FeatureIds'])) {
            if (!empty($map['FeatureIds'])) {
                $model->featureIds = [];
                $n1 = 0;
                foreach ($map['FeatureIds'] as $item1) {
                    $model->featureIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['FeatureRevisions'])) {
            if (!empty($map['FeatureRevisions'])) {
                $model->featureRevisions = [];
                $n1 = 0;
                foreach ($map['FeatureRevisions'] as $item1) {
                    $model->featureRevisions[$n1] = featureRevisions::fromMap($item1);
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

        return $model;
    }
}
