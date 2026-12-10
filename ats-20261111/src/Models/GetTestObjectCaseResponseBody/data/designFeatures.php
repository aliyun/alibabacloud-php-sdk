<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetTestObjectCaseResponseBody\data;

use AlibabaCloud\Dara\Model;

class designFeatures extends Model
{
    /**
     * @var string
     */
    public $currentModuleId;

    /**
     * @var string
     */
    public $featureId;

    /**
     * @var string
     */
    public $relationSource;
    protected $_name = [
        'currentModuleId' => 'CurrentModuleId',
        'featureId' => 'FeatureId',
        'relationSource' => 'RelationSource',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->currentModuleId) {
            $res['CurrentModuleId'] = $this->currentModuleId;
        }

        if (null !== $this->featureId) {
            $res['FeatureId'] = $this->featureId;
        }

        if (null !== $this->relationSource) {
            $res['RelationSource'] = $this->relationSource;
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
        if (isset($map['CurrentModuleId'])) {
            $model->currentModuleId = $map['CurrentModuleId'];
        }

        if (isset($map['FeatureId'])) {
            $model->featureId = $map['FeatureId'];
        }

        if (isset($map['RelationSource'])) {
            $model->relationSource = $map['RelationSource'];
        }

        return $model;
    }
}
