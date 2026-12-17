<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\IntelligenceProcessRecordsResponseBody;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $callSummary;

    /**
     * @var string
     */
    public $feedbackInfo;

    /**
     * @var string
     */
    public $gmtCreate;

    /**
     * @var string
     */
    public $noIntentionReason;

    /**
     * @var string
     */
    public $operatorEmpId;

    /**
     * @var string
     */
    public $operatorName;

    /**
     * @var string
     */
    public $recordType;

    /**
     * @var int
     */
    public $statusAfter;

    /**
     * @var int
     */
    public $statusBefore;
    protected $_name = [
        'callSummary' => 'CallSummary',
        'feedbackInfo' => 'FeedbackInfo',
        'gmtCreate' => 'GmtCreate',
        'noIntentionReason' => 'NoIntentionReason',
        'operatorEmpId' => 'OperatorEmpId',
        'operatorName' => 'OperatorName',
        'recordType' => 'RecordType',
        'statusAfter' => 'StatusAfter',
        'statusBefore' => 'StatusBefore',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->callSummary) {
            $res['CallSummary'] = $this->callSummary;
        }

        if (null !== $this->feedbackInfo) {
            $res['FeedbackInfo'] = $this->feedbackInfo;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->noIntentionReason) {
            $res['NoIntentionReason'] = $this->noIntentionReason;
        }

        if (null !== $this->operatorEmpId) {
            $res['OperatorEmpId'] = $this->operatorEmpId;
        }

        if (null !== $this->operatorName) {
            $res['OperatorName'] = $this->operatorName;
        }

        if (null !== $this->recordType) {
            $res['RecordType'] = $this->recordType;
        }

        if (null !== $this->statusAfter) {
            $res['StatusAfter'] = $this->statusAfter;
        }

        if (null !== $this->statusBefore) {
            $res['StatusBefore'] = $this->statusBefore;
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
        if (isset($map['CallSummary'])) {
            $model->callSummary = $map['CallSummary'];
        }

        if (isset($map['FeedbackInfo'])) {
            $model->feedbackInfo = $map['FeedbackInfo'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['NoIntentionReason'])) {
            $model->noIntentionReason = $map['NoIntentionReason'];
        }

        if (isset($map['OperatorEmpId'])) {
            $model->operatorEmpId = $map['OperatorEmpId'];
        }

        if (isset($map['OperatorName'])) {
            $model->operatorName = $map['OperatorName'];
        }

        if (isset($map['RecordType'])) {
            $model->recordType = $map['RecordType'];
        }

        if (isset($map['StatusAfter'])) {
            $model->statusAfter = $map['StatusAfter'];
        }

        if (isset($map['StatusBefore'])) {
            $model->statusBefore = $map['StatusBefore'];
        }

        return $model;
    }
}
