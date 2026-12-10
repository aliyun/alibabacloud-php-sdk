<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\StartSessionRunRequest\resources\testObjectRefs\selection;

use AlibabaCloud\Dara\Model;

class featureRevisions extends Model
{
    /**
     * @var string
     */
    public $featureId;

    /**
     * @var int
     */
    public $revision;
    protected $_name = [
        'featureId' => 'FeatureId',
        'revision' => 'Revision',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->featureId) {
            $res['FeatureId'] = $this->featureId;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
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
        if (isset($map['FeatureId'])) {
            $model->featureId = $map['FeatureId'];
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        return $model;
    }
}
