<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Adb\V20211201\Models\GetLineageEdgesResponseBody\data;

use AlibabaCloud\Dara\Model;

class downstream extends Model
{
    /**
     * @var string
     */
    public $edgeType;

    /**
     * @var int
     */
    public $evidenceCount;

    /**
     * @var string
     */
    public $lastEventTime;

    /**
     * @var string
     */
    public $sourceCatalog;

    /**
     * @var string
     */
    public $sourceObjectName;

    /**
     * @var string
     */
    public $sourceSchema;

    /**
     * @var string
     */
    public $sourceTable;

    /**
     * @var string
     */
    public $targetCatalog;

    /**
     * @var string
     */
    public $targetObjectName;

    /**
     * @var string
     */
    public $targetSchema;

    /**
     * @var string
     */
    public $targetTable;

    /**
     * @var int
     */
    public $updateTime;
    protected $_name = [
        'edgeType' => 'EdgeType',
        'evidenceCount' => 'EvidenceCount',
        'lastEventTime' => 'LastEventTime',
        'sourceCatalog' => 'SourceCatalog',
        'sourceObjectName' => 'SourceObjectName',
        'sourceSchema' => 'SourceSchema',
        'sourceTable' => 'SourceTable',
        'targetCatalog' => 'TargetCatalog',
        'targetObjectName' => 'TargetObjectName',
        'targetSchema' => 'TargetSchema',
        'targetTable' => 'TargetTable',
        'updateTime' => 'UpdateTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->edgeType) {
            $res['EdgeType'] = $this->edgeType;
        }

        if (null !== $this->evidenceCount) {
            $res['EvidenceCount'] = $this->evidenceCount;
        }

        if (null !== $this->lastEventTime) {
            $res['LastEventTime'] = $this->lastEventTime;
        }

        if (null !== $this->sourceCatalog) {
            $res['SourceCatalog'] = $this->sourceCatalog;
        }

        if (null !== $this->sourceObjectName) {
            $res['SourceObjectName'] = $this->sourceObjectName;
        }

        if (null !== $this->sourceSchema) {
            $res['SourceSchema'] = $this->sourceSchema;
        }

        if (null !== $this->sourceTable) {
            $res['SourceTable'] = $this->sourceTable;
        }

        if (null !== $this->targetCatalog) {
            $res['TargetCatalog'] = $this->targetCatalog;
        }

        if (null !== $this->targetObjectName) {
            $res['TargetObjectName'] = $this->targetObjectName;
        }

        if (null !== $this->targetSchema) {
            $res['TargetSchema'] = $this->targetSchema;
        }

        if (null !== $this->targetTable) {
            $res['TargetTable'] = $this->targetTable;
        }

        if (null !== $this->updateTime) {
            $res['UpdateTime'] = $this->updateTime;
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
        if (isset($map['EdgeType'])) {
            $model->edgeType = $map['EdgeType'];
        }

        if (isset($map['EvidenceCount'])) {
            $model->evidenceCount = $map['EvidenceCount'];
        }

        if (isset($map['LastEventTime'])) {
            $model->lastEventTime = $map['LastEventTime'];
        }

        if (isset($map['SourceCatalog'])) {
            $model->sourceCatalog = $map['SourceCatalog'];
        }

        if (isset($map['SourceObjectName'])) {
            $model->sourceObjectName = $map['SourceObjectName'];
        }

        if (isset($map['SourceSchema'])) {
            $model->sourceSchema = $map['SourceSchema'];
        }

        if (isset($map['SourceTable'])) {
            $model->sourceTable = $map['SourceTable'];
        }

        if (isset($map['TargetCatalog'])) {
            $model->targetCatalog = $map['TargetCatalog'];
        }

        if (isset($map['TargetObjectName'])) {
            $model->targetObjectName = $map['TargetObjectName'];
        }

        if (isset($map['TargetSchema'])) {
            $model->targetSchema = $map['TargetSchema'];
        }

        if (isset($map['TargetTable'])) {
            $model->targetTable = $map['TargetTable'];
        }

        if (isset($map['UpdateTime'])) {
            $model->updateTime = $map['UpdateTime'];
        }

        return $model;
    }
}
