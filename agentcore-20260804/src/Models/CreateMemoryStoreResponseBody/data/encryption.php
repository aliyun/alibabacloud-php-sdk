<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\CreateMemoryStoreResponseBody\data;

use AlibabaCloud\Dara\Model;

class encryption extends Model
{
    /**
     * @var string
     */
    public $coverageVersion;

    /**
     * @var string
     */
    public $keyStatus;

    /**
     * @var string
     */
    public $maskedKeyId;

    /**
     * @var string
     */
    public $mode;

    /**
     * @var string
     */
    public $scope;
    protected $_name = [
        'coverageVersion' => 'coverageVersion',
        'keyStatus' => 'keyStatus',
        'maskedKeyId' => 'maskedKeyId',
        'mode' => 'mode',
        'scope' => 'scope',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->coverageVersion) {
            $res['coverageVersion'] = $this->coverageVersion;
        }

        if (null !== $this->keyStatus) {
            $res['keyStatus'] = $this->keyStatus;
        }

        if (null !== $this->maskedKeyId) {
            $res['maskedKeyId'] = $this->maskedKeyId;
        }

        if (null !== $this->mode) {
            $res['mode'] = $this->mode;
        }

        if (null !== $this->scope) {
            $res['scope'] = $this->scope;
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
        if (isset($map['coverageVersion'])) {
            $model->coverageVersion = $map['coverageVersion'];
        }

        if (isset($map['keyStatus'])) {
            $model->keyStatus = $map['keyStatus'];
        }

        if (isset($map['maskedKeyId'])) {
            $model->maskedKeyId = $map['maskedKeyId'];
        }

        if (isset($map['mode'])) {
            $model->mode = $map['mode'];
        }

        if (isset($map['scope'])) {
            $model->scope = $map['scope'];
        }

        return $model;
    }
}
