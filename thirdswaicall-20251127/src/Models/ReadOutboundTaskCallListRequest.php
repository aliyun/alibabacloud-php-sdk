<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ThirdswAicall\V20251127\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ThirdswAicall\V20251127\Models\ReadOutboundTaskCallListRequest\structuredLabelTags;

class ReadOutboundTaskCallListRequest extends Model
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
     * @var string[]
     */
    public $displayStatusList;

    /**
     * @var string[]
     */
    public $durationRangeList;

    /**
     * @var string[]
     */
    public $labelTags;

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
     * @var structuredLabelTags[]
     */
    public $structuredLabelTags;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var string[]
     */
    public $unconnectedReasonList;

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
        'displayStatusList' => 'DisplayStatusList',
        'durationRangeList' => 'DurationRangeList',
        'labelTags' => 'LabelTags',
        'maxResults' => 'MaxResults',
        'nextToken' => 'NextToken',
        'size' => 'Size',
        'structuredLabelTags' => 'StructuredLabelTags',
        'taskId' => 'TaskId',
        'unconnectedReasonList' => 'UnconnectedReasonList',
        'userId' => 'UserId',
    ];

    public function validate()
    {
        if (\is_array($this->displayStatusList)) {
            Model::validateArray($this->displayStatusList);
        }
        if (\is_array($this->durationRangeList)) {
            Model::validateArray($this->durationRangeList);
        }
        if (\is_array($this->labelTags)) {
            Model::validateArray($this->labelTags);
        }
        if (\is_array($this->structuredLabelTags)) {
            Model::validateArray($this->structuredLabelTags);
        }
        if (\is_array($this->unconnectedReasonList)) {
            Model::validateArray($this->unconnectedReasonList);
        }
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

        if (null !== $this->displayStatusList) {
            if (\is_array($this->displayStatusList)) {
                $res['DisplayStatusList'] = [];
                $n1 = 0;
                foreach ($this->displayStatusList as $item1) {
                    $res['DisplayStatusList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->durationRangeList) {
            if (\is_array($this->durationRangeList)) {
                $res['DurationRangeList'] = [];
                $n1 = 0;
                foreach ($this->durationRangeList as $item1) {
                    $res['DurationRangeList'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->labelTags) {
            if (\is_array($this->labelTags)) {
                $res['LabelTags'] = [];
                $n1 = 0;
                foreach ($this->labelTags as $item1) {
                    $res['LabelTags'][$n1] = $item1;
                    ++$n1;
                }
            }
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

        if (null !== $this->structuredLabelTags) {
            if (\is_array($this->structuredLabelTags)) {
                $res['StructuredLabelTags'] = [];
                $n1 = 0;
                foreach ($this->structuredLabelTags as $item1) {
                    $res['StructuredLabelTags'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->unconnectedReasonList) {
            if (\is_array($this->unconnectedReasonList)) {
                $res['UnconnectedReasonList'] = [];
                $n1 = 0;
                foreach ($this->unconnectedReasonList as $item1) {
                    $res['UnconnectedReasonList'][$n1] = $item1;
                    ++$n1;
                }
            }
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
            if (!empty($map['DisplayStatusList'])) {
                $model->displayStatusList = [];
                $n1 = 0;
                foreach ($map['DisplayStatusList'] as $item1) {
                    $model->displayStatusList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['DurationRangeList'])) {
            if (!empty($map['DurationRangeList'])) {
                $model->durationRangeList = [];
                $n1 = 0;
                foreach ($map['DurationRangeList'] as $item1) {
                    $model->durationRangeList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['LabelTags'])) {
            if (!empty($map['LabelTags'])) {
                $model->labelTags = [];
                $n1 = 0;
                foreach ($map['LabelTags'] as $item1) {
                    $model->labelTags[$n1] = $item1;
                    ++$n1;
                }
            }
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
            if (!empty($map['StructuredLabelTags'])) {
                $model->structuredLabelTags = [];
                $n1 = 0;
                foreach ($map['StructuredLabelTags'] as $item1) {
                    $model->structuredLabelTags[$n1] = structuredLabelTags::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['UnconnectedReasonList'])) {
            if (!empty($map['UnconnectedReasonList'])) {
                $model->unconnectedReasonList = [];
                $n1 = 0;
                foreach ($map['UnconnectedReasonList'] as $item1) {
                    $model->unconnectedReasonList[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['UserId'])) {
            $model->userId = $map['UserId'];
        }

        return $model;
    }
}
