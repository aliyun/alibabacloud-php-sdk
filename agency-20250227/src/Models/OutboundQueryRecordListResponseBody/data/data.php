<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Agency\V20250227\Models\OutboundQueryRecordListResponseBody\data;

use AlibabaCloud\Dara\Model;

class data extends Model
{
    /**
     * @var string
     */
    public $asrText;

    /**
     * @var string
     */
    public $asrTextShow;

    /**
     * @var int
     */
    public $callDuration;

    /**
     * @var string
     */
    public $callEndTime;

    /**
     * @var string
     */
    public $callStartTime;

    /**
     * @var int
     */
    public $callStatus;

    /**
     * @var string
     */
    public $callStatusName;

    /**
     * @var string
     */
    public $callerName;

    /**
     * @var string
     */
    public $contactName;

    /**
     * @var string
     */
    public $contactPhone;

    /**
     * @var string
     */
    public $ctiId;

    /**
     * @var string
     */
    public $customerAccountName;

    /**
     * @var string
     */
    public $customerName;

    /**
     * @var string
     */
    public $customerUid;

    /**
     * @var string
     */
    public $gmtCreate;

    /**
     * @var bool
     */
    public $hasAsrText;

    /**
     * @var bool
     */
    public $hasRecording;

    /**
     * @var string
     */
    public $leadName;

    /**
     * @var string
     */
    public $recordingUrl;

    /**
     * @var string
     */
    public $summary;
    protected $_name = [
        'asrText' => 'AsrText',
        'asrTextShow' => 'AsrTextShow',
        'callDuration' => 'CallDuration',
        'callEndTime' => 'CallEndTime',
        'callStartTime' => 'CallStartTime',
        'callStatus' => 'CallStatus',
        'callStatusName' => 'CallStatusName',
        'callerName' => 'CallerName',
        'contactName' => 'ContactName',
        'contactPhone' => 'ContactPhone',
        'ctiId' => 'CtiId',
        'customerAccountName' => 'CustomerAccountName',
        'customerName' => 'CustomerName',
        'customerUid' => 'CustomerUid',
        'gmtCreate' => 'GmtCreate',
        'hasAsrText' => 'HasAsrText',
        'hasRecording' => 'HasRecording',
        'leadName' => 'LeadName',
        'recordingUrl' => 'RecordingUrl',
        'summary' => 'Summary',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->asrText) {
            $res['AsrText'] = $this->asrText;
        }

        if (null !== $this->asrTextShow) {
            $res['AsrTextShow'] = $this->asrTextShow;
        }

        if (null !== $this->callDuration) {
            $res['CallDuration'] = $this->callDuration;
        }

        if (null !== $this->callEndTime) {
            $res['CallEndTime'] = $this->callEndTime;
        }

        if (null !== $this->callStartTime) {
            $res['CallStartTime'] = $this->callStartTime;
        }

        if (null !== $this->callStatus) {
            $res['CallStatus'] = $this->callStatus;
        }

        if (null !== $this->callStatusName) {
            $res['CallStatusName'] = $this->callStatusName;
        }

        if (null !== $this->callerName) {
            $res['CallerName'] = $this->callerName;
        }

        if (null !== $this->contactName) {
            $res['ContactName'] = $this->contactName;
        }

        if (null !== $this->contactPhone) {
            $res['ContactPhone'] = $this->contactPhone;
        }

        if (null !== $this->ctiId) {
            $res['CtiId'] = $this->ctiId;
        }

        if (null !== $this->customerAccountName) {
            $res['CustomerAccountName'] = $this->customerAccountName;
        }

        if (null !== $this->customerName) {
            $res['CustomerName'] = $this->customerName;
        }

        if (null !== $this->customerUid) {
            $res['CustomerUid'] = $this->customerUid;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->hasAsrText) {
            $res['HasAsrText'] = $this->hasAsrText;
        }

        if (null !== $this->hasRecording) {
            $res['HasRecording'] = $this->hasRecording;
        }

        if (null !== $this->leadName) {
            $res['LeadName'] = $this->leadName;
        }

        if (null !== $this->recordingUrl) {
            $res['RecordingUrl'] = $this->recordingUrl;
        }

        if (null !== $this->summary) {
            $res['Summary'] = $this->summary;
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
        if (isset($map['AsrText'])) {
            $model->asrText = $map['AsrText'];
        }

        if (isset($map['AsrTextShow'])) {
            $model->asrTextShow = $map['AsrTextShow'];
        }

        if (isset($map['CallDuration'])) {
            $model->callDuration = $map['CallDuration'];
        }

        if (isset($map['CallEndTime'])) {
            $model->callEndTime = $map['CallEndTime'];
        }

        if (isset($map['CallStartTime'])) {
            $model->callStartTime = $map['CallStartTime'];
        }

        if (isset($map['CallStatus'])) {
            $model->callStatus = $map['CallStatus'];
        }

        if (isset($map['CallStatusName'])) {
            $model->callStatusName = $map['CallStatusName'];
        }

        if (isset($map['CallerName'])) {
            $model->callerName = $map['CallerName'];
        }

        if (isset($map['ContactName'])) {
            $model->contactName = $map['ContactName'];
        }

        if (isset($map['ContactPhone'])) {
            $model->contactPhone = $map['ContactPhone'];
        }

        if (isset($map['CtiId'])) {
            $model->ctiId = $map['CtiId'];
        }

        if (isset($map['CustomerAccountName'])) {
            $model->customerAccountName = $map['CustomerAccountName'];
        }

        if (isset($map['CustomerName'])) {
            $model->customerName = $map['CustomerName'];
        }

        if (isset($map['CustomerUid'])) {
            $model->customerUid = $map['CustomerUid'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['HasAsrText'])) {
            $model->hasAsrText = $map['HasAsrText'];
        }

        if (isset($map['HasRecording'])) {
            $model->hasRecording = $map['HasRecording'];
        }

        if (isset($map['LeadName'])) {
            $model->leadName = $map['LeadName'];
        }

        if (isset($map['RecordingUrl'])) {
            $model->recordingUrl = $map['RecordingUrl'];
        }

        if (isset($map['Summary'])) {
            $model->summary = $map['Summary'];
        }

        return $model;
    }
}
