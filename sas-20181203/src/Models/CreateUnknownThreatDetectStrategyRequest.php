<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Sas\V20181203\Models;

use AlibabaCloud\Dara\Model;

class CreateUnknownThreatDetectStrategyRequest extends Model
{
    /**
     * @var string
     */
    public $assetSelectionType;

    /**
     * @var int
     */
    public $durationDaysAfterInit;

    /**
     * @var int
     */
    public $durationDaysAfterStop;

    /**
     * @var string
     */
    public $name;

    /**
     * @var int
     */
    public $resourceDirectoryAccountId;

    /**
     * @var string
     */
    public $studyMode;
    protected $_name = [
        'assetSelectionType' => 'AssetSelectionType',
        'durationDaysAfterInit' => 'DurationDaysAfterInit',
        'durationDaysAfterStop' => 'DurationDaysAfterStop',
        'name' => 'Name',
        'resourceDirectoryAccountId' => 'ResourceDirectoryAccountId',
        'studyMode' => 'StudyMode',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->assetSelectionType) {
            $res['AssetSelectionType'] = $this->assetSelectionType;
        }

        if (null !== $this->durationDaysAfterInit) {
            $res['DurationDaysAfterInit'] = $this->durationDaysAfterInit;
        }

        if (null !== $this->durationDaysAfterStop) {
            $res['DurationDaysAfterStop'] = $this->durationDaysAfterStop;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->resourceDirectoryAccountId) {
            $res['ResourceDirectoryAccountId'] = $this->resourceDirectoryAccountId;
        }

        if (null !== $this->studyMode) {
            $res['StudyMode'] = $this->studyMode;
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
        if (isset($map['AssetSelectionType'])) {
            $model->assetSelectionType = $map['AssetSelectionType'];
        }

        if (isset($map['DurationDaysAfterInit'])) {
            $model->durationDaysAfterInit = $map['DurationDaysAfterInit'];
        }

        if (isset($map['DurationDaysAfterStop'])) {
            $model->durationDaysAfterStop = $map['DurationDaysAfterStop'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['ResourceDirectoryAccountId'])) {
            $model->resourceDirectoryAccountId = $map['ResourceDirectoryAccountId'];
        }

        if (isset($map['StudyMode'])) {
            $model->studyMode = $map['StudyMode'];
        }

        return $model;
    }
}
