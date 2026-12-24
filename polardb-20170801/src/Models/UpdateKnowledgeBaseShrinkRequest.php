<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Polardb\V20170801\Models;

use AlibabaCloud\Dara\Model;

class UpdateKnowledgeBaseShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $administrators;

    /**
     * @var string
     */
    public $description;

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
    public $name;

    /**
     * @var string
     */
    public $regionId;

    /**
     * @var string
     */
    public $searchMode;

    /**
     * @var string
     */
    public $shardingStrategyConfigShrink;

    /**
     * @var bool
     */
    public $sourceDeleteSyncEnabled;

    /**
     * @var bool
     */
    public $stagingEnabled;
    protected $_name = [
        'administrators' => 'Administrators',
        'description' => 'Description',
        'inheritSpaceStrategy' => 'InheritSpaceStrategy',
        'knowledgeBaseId' => 'KnowledgeBaseId',
        'name' => 'Name',
        'regionId' => 'RegionId',
        'searchMode' => 'SearchMode',
        'shardingStrategyConfigShrink' => 'ShardingStrategyConfig',
        'sourceDeleteSyncEnabled' => 'SourceDeleteSyncEnabled',
        'stagingEnabled' => 'StagingEnabled',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->administrators) {
            $res['Administrators'] = $this->administrators;
        }

        if (null !== $this->description) {
            $res['Description'] = $this->description;
        }

        if (null !== $this->inheritSpaceStrategy) {
            $res['InheritSpaceStrategy'] = $this->inheritSpaceStrategy;
        }

        if (null !== $this->knowledgeBaseId) {
            $res['KnowledgeBaseId'] = $this->knowledgeBaseId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->regionId) {
            $res['RegionId'] = $this->regionId;
        }

        if (null !== $this->searchMode) {
            $res['SearchMode'] = $this->searchMode;
        }

        if (null !== $this->shardingStrategyConfigShrink) {
            $res['ShardingStrategyConfig'] = $this->shardingStrategyConfigShrink;
        }

        if (null !== $this->sourceDeleteSyncEnabled) {
            $res['SourceDeleteSyncEnabled'] = $this->sourceDeleteSyncEnabled;
        }

        if (null !== $this->stagingEnabled) {
            $res['StagingEnabled'] = $this->stagingEnabled;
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
            $model->administrators = $map['Administrators'];
        }

        if (isset($map['Description'])) {
            $model->description = $map['Description'];
        }

        if (isset($map['InheritSpaceStrategy'])) {
            $model->inheritSpaceStrategy = $map['InheritSpaceStrategy'];
        }

        if (isset($map['KnowledgeBaseId'])) {
            $model->knowledgeBaseId = $map['KnowledgeBaseId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['RegionId'])) {
            $model->regionId = $map['RegionId'];
        }

        if (isset($map['SearchMode'])) {
            $model->searchMode = $map['SearchMode'];
        }

        if (isset($map['ShardingStrategyConfig'])) {
            $model->shardingStrategyConfigShrink = $map['ShardingStrategyConfig'];
        }

        if (isset($map['SourceDeleteSyncEnabled'])) {
            $model->sourceDeleteSyncEnabled = $map['SourceDeleteSyncEnabled'];
        }

        if (isset($map['StagingEnabled'])) {
            $model->stagingEnabled = $map['StagingEnabled'];
        }

        return $model;
    }
}
