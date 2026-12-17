<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\LeadsProcessRecordsResponseBody;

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
     * @var int
     */
    public $gmtCreate;

    /**
     * @var int
     */
    public $leadsStatusAfter;

    /**
     * @var int
     */
    public $leadsStatusBefore;

    /**
     * @var string
     */
    public $noIntentionReason;

    /**
     * @var string
     */
    public $operatorName;

    /**
     * @var string
     */
    public $recordType;
    protected $_name = [
        'callSummary' => 'CallSummary',
        'feedbackInfo' => 'FeedbackInfo',
        'gmtCreate' => 'GmtCreate',
        'leadsStatusAfter' => 'LeadsStatusAfter',
        'leadsStatusBefore' => 'LeadsStatusBefore',
        'noIntentionReason' => 'NoIntentionReason',
        'operatorName' => 'OperatorName',
        'recordType' => 'RecordType',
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

        if (null !== $this->leadsStatusAfter) {
            $res['LeadsStatusAfter'] = $this->leadsStatusAfter;
        }

        if (null !== $this->leadsStatusBefore) {
            $res['LeadsStatusBefore'] = $this->leadsStatusBefore;
        }

        if (null !== $this->noIntentionReason) {
            $res['NoIntentionReason'] = $this->noIntentionReason;
        }

        if (null !== $this->operatorName) {
            $res['OperatorName'] = $this->operatorName;
        }

        if (null !== $this->recordType) {
            $res['RecordType'] = $this->recordType;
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

        if (isset($map['LeadsStatusAfter'])) {
            $model->leadsStatusAfter = $map['LeadsStatusAfter'];
        }

        if (isset($map['LeadsStatusBefore'])) {
            $model->leadsStatusBefore = $map['LeadsStatusBefore'];
        }

        if (isset($map['NoIntentionReason'])) {
            $model->noIntentionReason = $map['NoIntentionReason'];
        }

        if (isset($map['OperatorName'])) {
            $model->operatorName = $map['OperatorName'];
        }

        if (isset($map['RecordType'])) {
            $model->recordType = $map['RecordType'];
        }

        return $model;
    }
}
