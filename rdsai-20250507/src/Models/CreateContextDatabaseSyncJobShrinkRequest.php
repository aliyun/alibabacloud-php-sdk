<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\RdsAi\V20250507\Models;

use AlibabaCloud\Dara\Model;

class CreateContextDatabaseSyncJobShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $clientToken;

    /**
     * @var string
     */
    public $customMetadataMappingShrink;

    /**
     * @var string
     */
    public $filtersShrink;

    /**
     * @var string
     */
    public $jobConfigShrink;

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
    public $sourceId;

    /**
     * @var string
     */
    public $targetId;

    /**
     * @var string
     */
    public $targetKnowledgeBaseId;

    /**
     * @var string
     */
    public $targetKnowledgeBaseName;

    /**
     * @var string
     */
    public $workspaceId;
    protected $_name = [
        'clientToken' => 'ClientToken',
        'customMetadataMappingShrink' => 'CustomMetadataMapping',
        'filtersShrink' => 'Filters',
        'jobConfigShrink' => 'JobConfig',
        'knowledgeBaseId' => 'KnowledgeBaseId',
        'name' => 'Name',
        'sourceId' => 'SourceId',
        'targetId' => 'TargetId',
        'targetKnowledgeBaseId' => 'TargetKnowledgeBaseId',
        'targetKnowledgeBaseName' => 'TargetKnowledgeBaseName',
        'workspaceId' => 'WorkspaceId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->clientToken) {
            $res['ClientToken'] = $this->clientToken;
        }

        if (null !== $this->customMetadataMappingShrink) {
            $res['CustomMetadataMapping'] = $this->customMetadataMappingShrink;
        }

        if (null !== $this->filtersShrink) {
            $res['Filters'] = $this->filtersShrink;
        }

        if (null !== $this->jobConfigShrink) {
            $res['JobConfig'] = $this->jobConfigShrink;
        }

        if (null !== $this->knowledgeBaseId) {
            $res['KnowledgeBaseId'] = $this->knowledgeBaseId;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->sourceId) {
            $res['SourceId'] = $this->sourceId;
        }

        if (null !== $this->targetId) {
            $res['TargetId'] = $this->targetId;
        }

        if (null !== $this->targetKnowledgeBaseId) {
            $res['TargetKnowledgeBaseId'] = $this->targetKnowledgeBaseId;
        }

        if (null !== $this->targetKnowledgeBaseName) {
            $res['TargetKnowledgeBaseName'] = $this->targetKnowledgeBaseName;
        }

        if (null !== $this->workspaceId) {
            $res['WorkspaceId'] = $this->workspaceId;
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
        if (isset($map['ClientToken'])) {
            $model->clientToken = $map['ClientToken'];
        }

        if (isset($map['CustomMetadataMapping'])) {
            $model->customMetadataMappingShrink = $map['CustomMetadataMapping'];
        }

        if (isset($map['Filters'])) {
            $model->filtersShrink = $map['Filters'];
        }

        if (isset($map['JobConfig'])) {
            $model->jobConfigShrink = $map['JobConfig'];
        }

        if (isset($map['KnowledgeBaseId'])) {
            $model->knowledgeBaseId = $map['KnowledgeBaseId'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['SourceId'])) {
            $model->sourceId = $map['SourceId'];
        }

        if (isset($map['TargetId'])) {
            $model->targetId = $map['TargetId'];
        }

        if (isset($map['TargetKnowledgeBaseId'])) {
            $model->targetKnowledgeBaseId = $map['TargetKnowledgeBaseId'];
        }

        if (isset($map['TargetKnowledgeBaseName'])) {
            $model->targetKnowledgeBaseName = $map['TargetKnowledgeBaseName'];
        }

        if (isset($map['WorkspaceId'])) {
            $model->workspaceId = $map['WorkspaceId'];
        }

        return $model;
    }
}
