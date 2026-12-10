<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\capabilities;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\messages;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\pendingInterrupt;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\requestedRun;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\resourceRefs;
use AlibabaCloud\SDK\ATS\V20261111\Models\GetSessionResponseBody\data\tasks;

class data extends Model
{
    /**
     * @var string
     */
    public $activeRunId;

    /**
     * @var bool
     */
    public $archived;

    /**
     * @var string
     */
    public $archivedAt;

    /**
     * @var capabilities
     */
    public $capabilities;

    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var bool
     */
    public $hasMore;

    /**
     * @var string
     */
    public $lastSequence;

    /**
     * @var string
     */
    public $latestRunId;

    /**
     * @var string
     */
    public $lifecycleETag;

    /**
     * @var messages[]
     */
    public $messages;

    /**
     * @var string
     */
    public $modelTier;

    /**
     * @var string
     */
    public $nextToken;

    /**
     * @var pendingInterrupt
     */
    public $pendingInterrupt;

    /**
     * @var requestedRun
     */
    public $requestedRun;

    /**
     * @var resourceRefs
     */
    public $resourceRefs;

    /**
     * @var int
     */
    public $revision;

    /**
     * @var string
     */
    public $sessionId;

    /**
     * @var tasks[]
     */
    public $tasks;

    /**
     * @var string
     */
    public $thinkingOption;

    /**
     * @var string
     */
    public $title;

    /**
     * @var string
     */
    public $updatedAt;
    protected $_name = [
        'activeRunId' => 'ActiveRunId',
        'archived' => 'Archived',
        'archivedAt' => 'ArchivedAt',
        'capabilities' => 'Capabilities',
        'createdAt' => 'CreatedAt',
        'hasMore' => 'HasMore',
        'lastSequence' => 'LastSequence',
        'latestRunId' => 'LatestRunId',
        'lifecycleETag' => 'LifecycleETag',
        'messages' => 'Messages',
        'modelTier' => 'ModelTier',
        'nextToken' => 'NextToken',
        'pendingInterrupt' => 'PendingInterrupt',
        'requestedRun' => 'RequestedRun',
        'resourceRefs' => 'ResourceRefs',
        'revision' => 'Revision',
        'sessionId' => 'SessionId',
        'tasks' => 'Tasks',
        'thinkingOption' => 'ThinkingOption',
        'title' => 'Title',
        'updatedAt' => 'UpdatedAt',
    ];

    public function validate()
    {
        if (null !== $this->capabilities) {
            $this->capabilities->validate();
        }
        if (\is_array($this->messages)) {
            Model::validateArray($this->messages);
        }
        if (null !== $this->pendingInterrupt) {
            $this->pendingInterrupt->validate();
        }
        if (null !== $this->requestedRun) {
            $this->requestedRun->validate();
        }
        if (null !== $this->resourceRefs) {
            $this->resourceRefs->validate();
        }
        if (\is_array($this->tasks)) {
            Model::validateArray($this->tasks);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->activeRunId) {
            $res['ActiveRunId'] = $this->activeRunId;
        }

        if (null !== $this->archived) {
            $res['Archived'] = $this->archived;
        }

        if (null !== $this->archivedAt) {
            $res['ArchivedAt'] = $this->archivedAt;
        }

        if (null !== $this->capabilities) {
            $res['Capabilities'] = null !== $this->capabilities ? $this->capabilities->toArray($noStream) : $this->capabilities;
        }

        if (null !== $this->createdAt) {
            $res['CreatedAt'] = $this->createdAt;
        }

        if (null !== $this->hasMore) {
            $res['HasMore'] = $this->hasMore;
        }

        if (null !== $this->lastSequence) {
            $res['LastSequence'] = $this->lastSequence;
        }

        if (null !== $this->latestRunId) {
            $res['LatestRunId'] = $this->latestRunId;
        }

        if (null !== $this->lifecycleETag) {
            $res['LifecycleETag'] = $this->lifecycleETag;
        }

        if (null !== $this->messages) {
            if (\is_array($this->messages)) {
                $res['Messages'] = [];
                $n1 = 0;
                foreach ($this->messages as $item1) {
                    $res['Messages'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->modelTier) {
            $res['ModelTier'] = $this->modelTier;
        }

        if (null !== $this->nextToken) {
            $res['NextToken'] = $this->nextToken;
        }

        if (null !== $this->pendingInterrupt) {
            $res['PendingInterrupt'] = null !== $this->pendingInterrupt ? $this->pendingInterrupt->toArray($noStream) : $this->pendingInterrupt;
        }

        if (null !== $this->requestedRun) {
            $res['RequestedRun'] = null !== $this->requestedRun ? $this->requestedRun->toArray($noStream) : $this->requestedRun;
        }

        if (null !== $this->resourceRefs) {
            $res['ResourceRefs'] = null !== $this->resourceRefs ? $this->resourceRefs->toArray($noStream) : $this->resourceRefs;
        }

        if (null !== $this->revision) {
            $res['Revision'] = $this->revision;
        }

        if (null !== $this->sessionId) {
            $res['SessionId'] = $this->sessionId;
        }

        if (null !== $this->tasks) {
            if (\is_array($this->tasks)) {
                $res['Tasks'] = [];
                $n1 = 0;
                foreach ($this->tasks as $item1) {
                    $res['Tasks'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->thinkingOption) {
            $res['ThinkingOption'] = $this->thinkingOption;
        }

        if (null !== $this->title) {
            $res['Title'] = $this->title;
        }

        if (null !== $this->updatedAt) {
            $res['UpdatedAt'] = $this->updatedAt;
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
        if (isset($map['ActiveRunId'])) {
            $model->activeRunId = $map['ActiveRunId'];
        }

        if (isset($map['Archived'])) {
            $model->archived = $map['Archived'];
        }

        if (isset($map['ArchivedAt'])) {
            $model->archivedAt = $map['ArchivedAt'];
        }

        if (isset($map['Capabilities'])) {
            $model->capabilities = capabilities::fromMap($map['Capabilities']);
        }

        if (isset($map['CreatedAt'])) {
            $model->createdAt = $map['CreatedAt'];
        }

        if (isset($map['HasMore'])) {
            $model->hasMore = $map['HasMore'];
        }

        if (isset($map['LastSequence'])) {
            $model->lastSequence = $map['LastSequence'];
        }

        if (isset($map['LatestRunId'])) {
            $model->latestRunId = $map['LatestRunId'];
        }

        if (isset($map['LifecycleETag'])) {
            $model->lifecycleETag = $map['LifecycleETag'];
        }

        if (isset($map['Messages'])) {
            if (!empty($map['Messages'])) {
                $model->messages = [];
                $n1 = 0;
                foreach ($map['Messages'] as $item1) {
                    $model->messages[$n1] = messages::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ModelTier'])) {
            $model->modelTier = $map['ModelTier'];
        }

        if (isset($map['NextToken'])) {
            $model->nextToken = $map['NextToken'];
        }

        if (isset($map['PendingInterrupt'])) {
            $model->pendingInterrupt = pendingInterrupt::fromMap($map['PendingInterrupt']);
        }

        if (isset($map['RequestedRun'])) {
            $model->requestedRun = requestedRun::fromMap($map['RequestedRun']);
        }

        if (isset($map['ResourceRefs'])) {
            $model->resourceRefs = resourceRefs::fromMap($map['ResourceRefs']);
        }

        if (isset($map['Revision'])) {
            $model->revision = $map['Revision'];
        }

        if (isset($map['SessionId'])) {
            $model->sessionId = $map['SessionId'];
        }

        if (isset($map['Tasks'])) {
            if (!empty($map['Tasks'])) {
                $model->tasks = [];
                $n1 = 0;
                foreach ($map['Tasks'] as $item1) {
                    $model->tasks[$n1] = tasks::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ThinkingOption'])) {
            $model->thinkingOption = $map['ThinkingOption'];
        }

        if (isset($map['Title'])) {
            $model->title = $map['Title'];
        }

        if (isset($map['UpdatedAt'])) {
            $model->updatedAt = $map['UpdatedAt'];
        }

        return $model;
    }
}
