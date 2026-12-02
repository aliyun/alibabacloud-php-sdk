<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OutboundBot\V20251111\Models;

use AlibabaCloud\Dara\Model;

class ListCallDetailRecordsRequest extends Model
{
    /**
     * @var string
     */
    public $accessChannelId;

    /**
     * @var string
     */
    public $accessChannelType;

    /**
     * @var string
     */
    public $callee;

    /**
     * @var string
     */
    public $caller;

    /**
     * @var string
     */
    public $caseId;

    /**
     * @var string[]
     */
    public $dispositionCodes;

    /**
     * @var string[]
     */
    public $dispositionReasons;

    /**
     * @var bool
     */
    public $draftVersion;

    /**
     * @var int
     */
    public $endTime;

    /**
     * @var bool
     */
    public $includeTranscripts;

    /**
     * @var string
     */
    public $instanceId;

    /**
     * @var string[]
     */
    public $labelSearch;

    /**
     * @var int
     */
    public $maxTalkTurns;

    /**
     * @var int
     */
    public $minTalkTurns;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var string
     */
    public $productCode;

    /**
     * @var string
     */
    public $scriptId;

    /**
     * @var string[]
     */
    public $sessionIds;

    /**
     * @var int
     */
    public $startTime;

    /**
     * @var bool
     */
    public $taskCompleted;
    protected $_name = [
        'accessChannelId' => 'AccessChannelId',
        'accessChannelType' => 'AccessChannelType',
        'callee' => 'Callee',
        'caller' => 'Caller',
        'caseId' => 'CaseId',
        'dispositionCodes' => 'DispositionCodes',
        'dispositionReasons' => 'DispositionReasons',
        'draftVersion' => 'DraftVersion',
        'endTime' => 'EndTime',
        'includeTranscripts' => 'IncludeTranscripts',
        'instanceId' => 'InstanceId',
        'labelSearch' => 'LabelSearch',
        'maxTalkTurns' => 'MaxTalkTurns',
        'minTalkTurns' => 'MinTalkTurns',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'productCode' => 'ProductCode',
        'scriptId' => 'ScriptId',
        'sessionIds' => 'SessionIds',
        'startTime' => 'StartTime',
        'taskCompleted' => 'TaskCompleted',
    ];

    public function validate()
    {
        if (\is_array($this->dispositionCodes)) {
            Model::validateArray($this->dispositionCodes);
        }
        if (\is_array($this->dispositionReasons)) {
            Model::validateArray($this->dispositionReasons);
        }
        if (\is_array($this->labelSearch)) {
            Model::validateArray($this->labelSearch);
        }
        if (\is_array($this->sessionIds)) {
            Model::validateArray($this->sessionIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessChannelId) {
            $res['AccessChannelId'] = $this->accessChannelId;
        }

        if (null !== $this->accessChannelType) {
            $res['AccessChannelType'] = $this->accessChannelType;
        }

        if (null !== $this->callee) {
            $res['Callee'] = $this->callee;
        }

        if (null !== $this->caller) {
            $res['Caller'] = $this->caller;
        }

        if (null !== $this->caseId) {
            $res['CaseId'] = $this->caseId;
        }

        if (null !== $this->dispositionCodes) {
            if (\is_array($this->dispositionCodes)) {
                $res['DispositionCodes'] = [];
                $n1 = 0;
                foreach ($this->dispositionCodes as $item1) {
                    $res['DispositionCodes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dispositionReasons) {
            if (\is_array($this->dispositionReasons)) {
                $res['DispositionReasons'] = [];
                $n1 = 0;
                foreach ($this->dispositionReasons as $item1) {
                    $res['DispositionReasons'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->draftVersion) {
            $res['DraftVersion'] = $this->draftVersion;
        }

        if (null !== $this->endTime) {
            $res['EndTime'] = $this->endTime;
        }

        if (null !== $this->includeTranscripts) {
            $res['IncludeTranscripts'] = $this->includeTranscripts;
        }

        if (null !== $this->instanceId) {
            $res['InstanceId'] = $this->instanceId;
        }

        if (null !== $this->labelSearch) {
            if (\is_array($this->labelSearch)) {
                $res['LabelSearch'] = [];
                foreach ($this->labelSearch as $key1 => $value1) {
                    $res['LabelSearch'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->maxTalkTurns) {
            $res['MaxTalkTurns'] = $this->maxTalkTurns;
        }

        if (null !== $this->minTalkTurns) {
            $res['MinTalkTurns'] = $this->minTalkTurns;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->productCode) {
            $res['ProductCode'] = $this->productCode;
        }

        if (null !== $this->scriptId) {
            $res['ScriptId'] = $this->scriptId;
        }

        if (null !== $this->sessionIds) {
            if (\is_array($this->sessionIds)) {
                $res['SessionIds'] = [];
                $n1 = 0;
                foreach ($this->sessionIds as $item1) {
                    $res['SessionIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->startTime) {
            $res['StartTime'] = $this->startTime;
        }

        if (null !== $this->taskCompleted) {
            $res['TaskCompleted'] = $this->taskCompleted;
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
        if (isset($map['AccessChannelId'])) {
            $model->accessChannelId = $map['AccessChannelId'];
        }

        if (isset($map['AccessChannelType'])) {
            $model->accessChannelType = $map['AccessChannelType'];
        }

        if (isset($map['Callee'])) {
            $model->callee = $map['Callee'];
        }

        if (isset($map['Caller'])) {
            $model->caller = $map['Caller'];
        }

        if (isset($map['CaseId'])) {
            $model->caseId = $map['CaseId'];
        }

        if (isset($map['DispositionCodes'])) {
            if (!empty($map['DispositionCodes'])) {
                $model->dispositionCodes = [];
                $n1 = 0;
                foreach ($map['DispositionCodes'] as $item1) {
                    $model->dispositionCodes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DispositionReasons'])) {
            if (!empty($map['DispositionReasons'])) {
                $model->dispositionReasons = [];
                $n1 = 0;
                foreach ($map['DispositionReasons'] as $item1) {
                    $model->dispositionReasons[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DraftVersion'])) {
            $model->draftVersion = $map['DraftVersion'];
        }

        if (isset($map['EndTime'])) {
            $model->endTime = $map['EndTime'];
        }

        if (isset($map['IncludeTranscripts'])) {
            $model->includeTranscripts = $map['IncludeTranscripts'];
        }

        if (isset($map['InstanceId'])) {
            $model->instanceId = $map['InstanceId'];
        }

        if (isset($map['LabelSearch'])) {
            if (!empty($map['LabelSearch'])) {
                $model->labelSearch = [];
                foreach ($map['LabelSearch'] as $key1 => $value1) {
                    $model->labelSearch[$key1] = $value1;
                }
            }
        }

        if (isset($map['MaxTalkTurns'])) {
            $model->maxTalkTurns = $map['MaxTalkTurns'];
        }

        if (isset($map['MinTalkTurns'])) {
            $model->minTalkTurns = $map['MinTalkTurns'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ProductCode'])) {
            $model->productCode = $map['ProductCode'];
        }

        if (isset($map['ScriptId'])) {
            $model->scriptId = $map['ScriptId'];
        }

        if (isset($map['SessionIds'])) {
            if (!empty($map['SessionIds'])) {
                $model->sessionIds = [];
                $n1 = 0;
                foreach ($map['SessionIds'] as $item1) {
                    $model->sessionIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['StartTime'])) {
            $model->startTime = $map['StartTime'];
        }

        if (isset($map['TaskCompleted'])) {
            $model->taskCompleted = $map['TaskCompleted'];
        }

        return $model;
    }
}
