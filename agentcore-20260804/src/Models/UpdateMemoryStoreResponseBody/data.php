<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateMemoryStoreResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateMemoryStoreResponseBody\data\encryption;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateMemoryStoreResponseBody\data\importProgress;
use AlibabaCloud\SDK\AgentCore\V20260804\Models\UpdateMemoryStoreResponseBody\data\source;

class data extends Model
{
    /**
     * @var string
     */
    public $createdAt;

    /**
     * @var string
     */
    public $description;

    /**
     * @var encryption
     */
    public $encryption;

    /**
     * @var int
     */
    public $eventCount;

    /**
     * @var string
     */
    public $extractInstructions;

    /**
     * @var importProgress
     */
    public $importProgress;

    /**
     * @var int
     */
    public $memoryCount;

    /**
     * @var string
     */
    public $memoryStoreId;

    /**
     * @var string
     */
    public $memoryStoreName;

    /**
     * @var source
     */
    public $source;

    /**
     * @var string
     */
    public $status;

    /**
     * @var string
     */
    public $updatedAt;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'createdAt' => 'createdAt',
        'description' => 'description',
        'encryption' => 'encryption',
        'eventCount' => 'eventCount',
        'extractInstructions' => 'extractInstructions',
        'importProgress' => 'importProgress',
        'memoryCount' => 'memoryCount',
        'memoryStoreId' => 'memoryStoreId',
        'memoryStoreName' => 'memoryStoreName',
        'source' => 'source',
        'status' => 'status',
        'updatedAt' => 'updatedAt',
        'workspaceId' => 'workspaceId',
    ];

    public function validate()
    {
        if (null !== $this->encryption) {
            $this->encryption->validate();
        }
        if (null !== $this->importProgress) {
            $this->importProgress->validate();
        }
        if (null !== $this->source) {
            $this->source->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->description) {
            $res['description'] = $this->description;
        }

        if (null !== $this->encryption) {
            $res['encryption'] = null !== $this->encryption ? $this->encryption->toArray($noStream) : $this->encryption;
        }

        if (null !== $this->eventCount) {
            $res['eventCount'] = $this->eventCount;
        }

        if (null !== $this->extractInstructions) {
            $res['extractInstructions'] = $this->extractInstructions;
        }

        if (null !== $this->importProgress) {
            $res['importProgress'] = null !== $this->importProgress ? $this->importProgress->toArray($noStream) : $this->importProgress;
        }

        if (null !== $this->memoryCount) {
            $res['memoryCount'] = $this->memoryCount;
        }

        if (null !== $this->memoryStoreId) {
            $res['memoryStoreId'] = $this->memoryStoreId;
        }

        if (null !== $this->memoryStoreName) {
            $res['memoryStoreName'] = $this->memoryStoreName;
        }

        if (null !== $this->source) {
            $res['source'] = null !== $this->source ? $this->source->toArray($noStream) : $this->source;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
        }

        if (null !== $this->workspaceId) {
            $res['workspaceId'] = $this->workspaceId;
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
        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['description'])) {
            $model->description = $map['description'];
        }

        if (isset($map['encryption'])) {
            $model->encryption = encryption::fromMap($map['encryption']);
        }

        if (isset($map['eventCount'])) {
            $model->eventCount = $map['eventCount'];
        }

        if (isset($map['extractInstructions'])) {
            $model->extractInstructions = $map['extractInstructions'];
        }

        if (isset($map['importProgress'])) {
            $model->importProgress = importProgress::fromMap($map['importProgress']);
        }

        if (isset($map['memoryCount'])) {
            $model->memoryCount = $map['memoryCount'];
        }

        if (isset($map['memoryStoreId'])) {
            $model->memoryStoreId = $map['memoryStoreId'];
        }

        if (isset($map['memoryStoreName'])) {
            $model->memoryStoreName = $map['memoryStoreName'];
        }

        if (isset($map['source'])) {
            $model->source = source::fromMap($map['source']);
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        if (isset($map['workspaceId'])) {
            $model->workspaceId = $map['workspaceId'];
        }

        return $model;
    }
}
