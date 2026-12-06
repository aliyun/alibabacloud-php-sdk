<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\WebsiteBuild\V20250429\Models;

use AlibabaCloud\Dara\Model;

class BrandKnowledgeInitialImport extends Model
{
    /**
     * @var BrandKnowledgeProfileAnalysis
     */
    public $analysis;

    /**
     * @var int
     */
    public $completedCount;

    /**
     * @var string[]
     */
    public $documentIds;

    /**
     * @var string
     */
    public $errorCode;

    /**
     * @var string
     */
    public $errorMessage;

    /**
     * @var int
     */
    public $expectedVersion;

    /**
     * @var string
     */
    public $knowledgeBaseId;

    /**
     * @var string
     */
    public $phase;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $taskId;

    /**
     * @var int
     */
    public $totalCount;

    /**
     * @var string[]
     */
    public $urls;

    /**
     * @var string
     */
    public $websiteId;
    protected $_name = [
        'analysis' => 'Analysis',
        'completedCount' => 'CompletedCount',
        'documentIds' => 'DocumentIds',
        'errorCode' => 'ErrorCode',
        'errorMessage' => 'ErrorMessage',
        'expectedVersion' => 'ExpectedVersion',
        'knowledgeBaseId' => 'KnowledgeBaseId',
        'phase' => 'Phase',
        'status' => 'Status',
        'taskId' => 'TaskId',
        'totalCount' => 'TotalCount',
        'urls' => 'Urls',
        'websiteId' => 'WebsiteId',
    ];

    public function validate()
    {
        if (null !== $this->analysis) {
            $this->analysis->validate();
        }
        if (\is_array($this->documentIds)) {
            Model::validateArray($this->documentIds);
        }
        if (\is_array($this->urls)) {
            Model::validateArray($this->urls);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->analysis) {
            $res['Analysis'] = null !== $this->analysis ? $this->analysis->toArray($noStream) : $this->analysis;
        }

        if (null !== $this->completedCount) {
            $res['CompletedCount'] = $this->completedCount;
        }

        if (null !== $this->documentIds) {
            if (\is_array($this->documentIds)) {
                $res['DocumentIds'] = [];
                $n1 = 0;
                foreach ($this->documentIds as $item1) {
                    $res['DocumentIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->errorCode) {
            $res['ErrorCode'] = $this->errorCode;
        }

        if (null !== $this->errorMessage) {
            $res['ErrorMessage'] = $this->errorMessage;
        }

        if (null !== $this->expectedVersion) {
            $res['ExpectedVersion'] = $this->expectedVersion;
        }

        if (null !== $this->knowledgeBaseId) {
            $res['KnowledgeBaseId'] = $this->knowledgeBaseId;
        }

        if (null !== $this->phase) {
            $res['Phase'] = $this->phase;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->taskId) {
            $res['TaskId'] = $this->taskId;
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
        }

        if (null !== $this->urls) {
            if (\is_array($this->urls)) {
                $res['Urls'] = [];
                $n1 = 0;
                foreach ($this->urls as $item1) {
                    $res['Urls'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->websiteId) {
            $res['WebsiteId'] = $this->websiteId;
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
        if (isset($map['Analysis'])) {
            $model->analysis = BrandKnowledgeProfileAnalysis::fromMap($map['Analysis']);
        }

        if (isset($map['CompletedCount'])) {
            $model->completedCount = $map['CompletedCount'];
        }

        if (isset($map['DocumentIds'])) {
            if (!empty($map['DocumentIds'])) {
                $model->documentIds = [];
                $n1 = 0;
                foreach ($map['DocumentIds'] as $item1) {
                    $model->documentIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['ErrorCode'])) {
            $model->errorCode = $map['ErrorCode'];
        }

        if (isset($map['ErrorMessage'])) {
            $model->errorMessage = $map['ErrorMessage'];
        }

        if (isset($map['ExpectedVersion'])) {
            $model->expectedVersion = $map['ExpectedVersion'];
        }

        if (isset($map['KnowledgeBaseId'])) {
            $model->knowledgeBaseId = $map['KnowledgeBaseId'];
        }

        if (isset($map['Phase'])) {
            $model->phase = $map['Phase'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TaskId'])) {
            $model->taskId = $map['TaskId'];
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        if (isset($map['Urls'])) {
            if (!empty($map['Urls'])) {
                $model->urls = [];
                $n1 = 0;
                foreach ($map['Urls'] as $item1) {
                    $model->urls[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['WebsiteId'])) {
            $model->websiteId = $map['WebsiteId'];
        }

        return $model;
    }
}
