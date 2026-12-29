<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ThirdswAicall\V20251127\Models;

use AlibabaCloud\Dara\Model;

class ReadOutboundTaskCallListShrinkRequest extends Model
{
    /**
     * @var int
     */
    public $callEndTimeBegin;

    /**
     * @var int
     */
    public $callEndTimeEnd;

    /**
     * @var string
     */
    public $callId;

    /**
     * @var int
     */
    public $callStartTimeBegin;

    /**
     * @var int
     */
    public $callStartTimeEnd;

    /**
     * @var string
     */
    public $callerUacAccountId;

    /**
     * @var int
     */
    public $current;

    /**
     * @var string
     */
    public $currentWorkspaceCode;

    /**
     * @var string
     */
    public $currentWorkspaceId;

    /**
     * @var string
     */
    public $customerNameOrPhone;

    /**
     * @var string
     */
    public $displayStatusListShrink;

    /**
     * @var string
     */
    public $durationRangeListShrink;

    /**
     * @var string
     */
    public $labelTagsShrink;

    /**
     * @var int
     */
    public $maxResults;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var int
     */
    public $size;

    /**
     * @var string
     */
    public $structuredLabelTagsShrink;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string
     */
    public $unconnectedReasonListShrink;

    /**
     * @var string
     */
    public $userId;
    protected $_name = [
        'callEndTimeBegin' => 'CallEndTimeBegin',
        'callEndTimeEnd' => 'CallEndTimeEnd',
        'callId' => 'CallId',
        'callStartTimeBegin' => 'CallStartTimeBegin',
        'callStartTimeEnd' => 'CallStartTimeEnd',
        'callerUacAccountId' => 'CallerUacAccountId',
        'current' => 'Current',
        'currentWorkspaceCode' => 'CurrentWorkspaceCode',
        'currentWorkspaceId' => 'CurrentWorkspaceId',
        'customerNameOrPhone' => 'CustomerNameOrPhone',
        'displayStatusListShrink' => 'DisplayStatusList',
        'durationRangeListShrink' => 'DurationRangeList',
        'labelTagsShrink' => 'LabelTags',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'size' => 'Size',
        'structuredLabelTagsShrink' => 'StructuredLabelTags',
        'taskId' => 'TaskId',
        'unconnectedReasonListShrink' => 'UnconnectedReasonList',
        'userId' => 'UserId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->callEndTimeBegin) {
            $res['CallEndTimeBegin'] = $this->callEndTimeBegin;
        }

        if (null !== $this->callEndTimeEnd) {
            $res['CallEndTimeEnd'] = $this->callEndTimeEnd;
        }

        if (null !== $this->callId) {
            $res['CallId'] = $this->callId;
        }

        if (null !== $this->callStartTimeBegin) {
            $res['CallStartTimeBegin'] = $this->callStartTimeBegin;
        }

        if (null !== $this->callStartTimeEnd) {
            $res['CallStartTimeEnd'] = $this->callStartTimeEnd;
        }

        if (null !== $this->callerUacAccountId) {
            $res['CallerUacAccountId'] = $this->callerUacAccountId;
        }

        if (null !== $this->current) {
            $res['Current'] = $this->current;
        }

        if (null !== $this->currentWorkspaceCode) {
            $res['CurrentWorkspaceCode'] = $this->currentWorkspaceCode;
        }

        if (null !== $this->currentWorkspaceId) {
            $res['CurrentWorkspaceId'] = $this->currentWorkspaceId;
        }

        if (null !== $this->customerNameOrPhone) {
            $res['CustomerNameOrPhone'] = $this->customerNameOrPhone;
        }

        if (null !== $this->displayStatusListShrink) {
            $res['DisplayStatusList'] = $this->displayStatusListShrink;
        }

        if (null !== $this->durationRangeListShrink) {
            $res['DurationRangeList'] = $this->durationRangeListShrink;
        }

        if (null !== $this->labelTagsShrink) {
            $res['LabelTags'] = $this->labelTagsShrink;
        }

        if (null !== $this->maxResults) {
            $res['MaxResults'] = $this->maxResults;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->size) {
            $res['Size'] = $this->size;
        }

        if (null !== $this->structuredLabelTagsShrink) {
            $res['StructuredLabelTags'] = $this->structuredLabelTagsShrink;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->unconnectedReasonListShrink) {
            $res['UnconnectedReasonList'] = $this->unconnectedReasonListShrink;
        }

        if (null !== $this->userId) {
            $res['UserId'] = $this->userId;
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
        if (isset($map['CallEndTimeBegin'])) {
            $model->callEndTimeBegin = $map['CallEndTimeBegin'];
        }

        if (isset($map['CallEndTimeEnd'])) {
            $model->callEndTimeEnd = $map['CallEndTimeEnd'];
        }

        if (isset($map['CallId'])) {
            $model->callId = $map['CallId'];
        }

        if (isset($map['CallStartTimeBegin'])) {
            $model->callStartTimeBegin = $map['CallStartTimeBegin'];
        }

        if (isset($map['CallStartTimeEnd'])) {
            $model->callStartTimeEnd = $map['CallStartTimeEnd'];
        }

        if (isset($map['CallerUacAccountId'])) {
            $model->callerUacAccountId = $map['CallerUacAccountId'];
        }

        if (isset($map['Current'])) {
            $model->current = $map['Current'];
        }

        if (isset($map['CurrentWorkspaceCode'])) {
            $model->currentWorkspaceCode = $map['CurrentWorkspaceCode'];
        }

        if (isset($map['CurrentWorkspaceId'])) {
            $model->currentWorkspaceId = $map['CurrentWorkspaceId'];
        }

        if (isset($map['CustomerNameOrPhone'])) {
            $model->customerNameOrPhone = $map['CustomerNameOrPhone'];
        }

        if (isset($map['DisplayStatusList'])) {
            $model->displayStatusListShrink = $map['DisplayStatusList'];
        }

        if (isset($map['DurationRangeList'])) {
            $model->durationRangeListShrink = $map['DurationRangeList'];
        }

        if (isset($map['LabelTags'])) {
            $model->labelTagsShrink = $map['LabelTags'];
        }

        if (isset($map['MaxResults'])) {
            $model->maxResults = $map['MaxResults'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['Size'])) {
            $model->size = $map['Size'];
        }

        if (isset($map['StructuredLabelTags'])) {
            $model->structuredLabelTagsShrink = $map['StructuredLabelTags'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['UnconnectedReasonList'])) {
            $model->unconnectedReasonListShrink = $map['UnconnectedReasonList'];
        }

        if (isset($map['UserId'])) {
            $model->userId = $map['UserId'];
        }

        return $model;
    }
}
