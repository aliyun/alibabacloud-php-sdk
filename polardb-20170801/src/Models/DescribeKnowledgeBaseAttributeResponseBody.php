<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Polardb\V20170801\Models\DescribeKnowledgeBaseAttributeResponseBody\shardingStrategyConfig;

class DescribeKnowledgeBaseAttributeResponseBody extends Model
{
    /**
     * @var string[]
     */
    public $administrators;

    /**
     * @var int
     */
    public $bindingAppCount;

    /**
     * @var string
     */
    public $creationTime;

    /**
     * @var string
     */
    public $description;

    /**
     * @var int
     */
    public $embeddingDimension;

    /**
     * @var string
     */
    public $embeddingModel;

    /**
     * @var string
     */
    public $indexMode;

    /**
     * @var bool
     */
    public $inheritSpaceStrategy;

    /**
     * @var string
     */
    public $knowledgeBaseId;

    /**
     * @var string
     */
    public $knowledgeBaseType;

    /**
     * @var string
     */
    public $knowledgeSpaceId;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $rerankModel;

    /**
     * @var string
     */
    public $searchMode;

    /**
     * @var int
     */
    public $shardCount;

    /**
     * @var shardingStrategyConfig
     */
    public $shardingStrategyConfig;

    /**
     * @var bool
     */
    public $sourceDeleteSyncEnabled;

    /**
     * @var bool
     */
    public $stagingEnabled;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $totalDocs;

    /**
     * @var int
     */
    public $totalSizeBytes;
    protected $_name = [
        'administrators' => 'Administrators',
        'bindingAppCount' => 'BindingAppCount',
        'creationTime' => 'CreationTime',
        'description' => 'Description',
        'embeddingDimension' => 'EmbeddingDimension',
        'embeddingModel' => 'EmbeddingModel',
        'indexMode' => 'IndexMode',
        'inheritSpaceStrategy' => 'InheritSpaceStrategy',
        'knowledgeBaseId' => 'KnowledgeBaseId',
        'knowledgeBaseType' => 'KnowledgeBaseType',
        'knowledgeSpaceId' => 'KnowledgeSpaceId',
        'name' => 'Name',
        'requestId' => 'RequestId',
        'rerankModel' => 'RerankModel',
        'searchMode' => 'SearchMode',
        'shardCount' => 'ShardCount',
        'shardingStrategyConfig' => 'ShardingStrategyConfig',
        'sourceDeleteSyncEnabled' => 'SourceDeleteSyncEnabled',
        'stagingEnabled' => 'StagingEnabled',
        'status' => 'Status',
        'totalDocs' => 'TotalDocs',
        'totalSizeBytes' => 'TotalSizeBytes',
    ];

    public function validate()
    {
        if (\is_array($this->administrators)) {
            Model::validateArray($this->administrators);
        }
        if (null !== $this->shardingStrategyConfig) {
            $this->shardingStrategyConfig->validate();
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->administrators) {
            if (\is_array($this->administrators)) {
                $res['Administrators'] = [];
                $n1 = 0;
                foreach ($this->administrators as $item1) {
                    $res['Administrators'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->bindingAppCount) {
            $res['BindingAppCount'] = $this->bindingAppCount;
        }

        if (null !== $this->creationTime) {
            $res['CreationTime'] = $this->creationTime;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->embeddingDimension) {
            $res['EmbeddingDimension'] = $this->embeddingDimension;
        }

        if (null !== $this->embeddingModel) {
            $res['EmbeddingModel'] = $this->embeddingModel;
        }

        if (null !== $this->indexMode) {
            $res['IndexMode'] = $this->indexMode;
        }

        if (null !== $this->inheritSpaceStrategy) {
            $res['InheritSpaceStrategy'] = $this->inheritSpaceStrategy;
        }

        if (null !== $this->knowledgeBaseId) {
            $res['KnowledgeBaseId'] = $this->knowledgeBaseId;
        }

        if (null !== $this->knowledgeBaseType) {
            $res['KnowledgeBaseType'] = $this->knowledgeBaseType;
        }

        if (null !== $this->knowledgeSpaceId) {
            $res['KnowledgeSpaceId'] = $this->knowledgeSpaceId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->rerankModel) {
            $res['RerankModel'] = $this->rerankModel;
        }

        if (null !== $this->searchMode) {
            $res['SearchMode'] = $this->searchMode;
        }

        if (null !== $this->shardCount) {
            $res['ShardCount'] = $this->shardCount;
        }

        if (null !== $this->shardingStrategyConfig) {
            $res['ShardingStrategyConfig'] = null !== $this->shardingStrategyConfig ? $this->shardingStrategyConfig->toArray($noStream) : $this->shardingStrategyConfig;
        }

        if (null !== $this->sourceDeleteSyncEnabled) {
            $res['SourceDeleteSyncEnabled'] = $this->sourceDeleteSyncEnabled;
        }

        if (null !== $this->stagingEnabled) {
            $res['StagingEnabled'] = $this->stagingEnabled;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->totalDocs) {
            $res['TotalDocs'] = $this->totalDocs;
        }

        if (null !== $this->totalSizeBytes) {
            $res['TotalSizeBytes'] = $this->totalSizeBytes;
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
        if (isset($map['Administrators'])) {
            if (!empty($map['Administrators'])) {
                $model->administrators = [];
                $n1 = 0;
                foreach ($map['Administrators'] as $item1) {
                    $model->administrators[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['BindingAppCount'])) {
            $model->bindingAppCount = $map['BindingAppCount'];
        }

        if (isset($map['CreationTime'])) {
            $model->creationTime = $map['CreationTime'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['EmbeddingDimension'])) {
            $model->embeddingDimension = $map['EmbeddingDimension'];
        }

        if (isset($map['EmbeddingModel'])) {
            $model->embeddingModel = $map['EmbeddingModel'];
        }

        if (isset($map['IndexMode'])) {
            $model->indexMode = $map['IndexMode'];
        }

        if (isset($map['InheritSpaceStrategy'])) {
            $model->inheritSpaceStrategy = $map['InheritSpaceStrategy'];
        }

        if (isset($map['KnowledgeBaseId'])) {
            $model->knowledgeBaseId = $map['KnowledgeBaseId'];
        }

        if (isset($map['KnowledgeBaseType'])) {
            $model->knowledgeBaseType = $map['KnowledgeBaseType'];
        }

        if (isset($map['KnowledgeSpaceId'])) {
            $model->knowledgeSpaceId = $map['KnowledgeSpaceId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['RerankModel'])) {
            $model->rerankModel = $map['RerankModel'];
        }

        if (isset($map['SearchMode'])) {
            $model->searchMode = $map['SearchMode'];
        }

        if (isset($map['ShardCount'])) {
            $model->shardCount = $map['ShardCount'];
        }

        if (isset($map['ShardingStrategyConfig'])) {
            $model->shardingStrategyConfig = shardingStrategyConfig::fromMap($map['ShardingStrategyConfig']);
        }

        if (isset($map['SourceDeleteSyncEnabled'])) {
            $model->sourceDeleteSyncEnabled = $map['SourceDeleteSyncEnabled'];
        }

        if (isset($map['StagingEnabled'])) {
            $model->stagingEnabled = $map['StagingEnabled'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['TotalDocs'])) {
            $model->totalDocs = $map['TotalDocs'];
        }

        if (isset($map['TotalSizeBytes'])) {
            $model->totalSizeBytes = $map['TotalSizeBytes'];
        }

        return $model;
    }
}
