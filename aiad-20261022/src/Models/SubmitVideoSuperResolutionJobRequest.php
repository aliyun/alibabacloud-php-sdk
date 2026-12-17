<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Aiad\V20261022\Models;

use AlibabaCloud\Dara\Model;

class SubmitVideoSuperResolutionJobRequest extends Model
{
    /**
     * @var string
     */
    public $algoType;

    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $mediaId;

    /**
     * @var string
     */
    public $strength;

    /**
     * @var int
     */
    public $targetResolution;

    /**
     * @var string
     */
    public $userData;
    protected $_name = [
        'algoType' => 'AlgoType',
        'clientToken' => 'ClientToken',
        'mediaId' => 'MediaId',
        'strength' => 'Strength',
        'targetResolution' => 'TargetResolution',
        'userData' => 'UserData',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->algoType) {
            $res['AlgoType'] = $this->algoType;
        }

        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->mediaId) {
            $res['MediaId'] = $this->mediaId;
        }

        if (null !== $this->strength) {
            $res['Strength'] = $this->strength;
        }

        if (null !== $this->targetResolution) {
            $res['TargetResolution'] = $this->targetResolution;
        }

        if (null !== $this->userData) {
            $res['UserData'] = $this->userData;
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
        if (isset($map['AlgoType'])) {
            $model->algoType = $map['AlgoType'];
        }

        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['MediaId'])) {
            $model->mediaId = $map['MediaId'];
        }

        if (isset($map['Strength'])) {
            $model->strength = $map['Strength'];
        }

        if (isset($map['TargetResolution'])) {
            $model->targetResolution = $map['TargetResolution'];
        }

        if (isset($map['UserData'])) {
            $model->userData = $map['UserData'];
        }

        return $model;
    }
}
