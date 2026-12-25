<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO\bizProcessDTOS\containedBizEvents;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO\bizProcessDTOS\precursorBizProcesses;
use AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\GetFactTableResponseBody\data\factTableDTO\bizProcessDTOS\refRelations;

class bizProcessDTOS extends Model
{
    /**
     * @var string
     */
    public $approvalProcessId;

    /**
     * @var int
     */
    public $approvalStatus;

    /**
     * @var string
     */
    public $bizUnitCn;

    /**
     * @var int
     */
    public $bizUnitId;

    /**
     * @var string
     */
    public $cn;

    /**
     * @var containedBizEvents[]
     */
    public $containedBizEvents;

    /**
     * @var int
     */
    public $dataDomainId;

    /**
     * @var bool
     */
    public $deleting;

    /**
     * @var string
     */
    public $des;

    /**
     * @var string
     */
    public $gmtCreate;

    /**
     * @var string
     */
    public $gmtModified;

    /**
     * @var bool
     */
    public $hasDependcy;

    /**
     * @var int
     */
    public $id;

    /**
     * @var string
     */
    public $lastModifier;

    /**
     * @var string
     */
    public $lastModifierName;

    /**
     * @var string
     */
    public $name;

    /**
     * @var string[]
     */
    public $nodeCns;

    /**
     * @var string[]
     */
    public $nodeNames;

    /**
     * @var int[]
     */
    public $nodes;

    /**
     * @var bool
     */
    public $offlining;

    /**
     * @var int
     */
    public $onlineStatus;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var string
     */
    public $ownerName;

    /**
     * @var precursorBizProcesses[]
     */
    public $precursorBizProcesses;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var bool
     */
    public $publishing;

    /**
     * @var int
     */
    public $refFactTableCount;

    /**
     * @var refRelations[]
     */
    public $refRelations;

    /**
     * @var int
     */
    public $status;

    /**
     * @var string
     */
    public $submitComment;

    /**
     * @var bool
     */
    public $submitting;

    /**
     * @var int
     */
    public $tenantId;

    /**
     * @var int
     */
    public $type;
    protected $_name = [
        'approvalProcessId' => 'ApprovalProcessId',
        'approvalStatus' => 'ApprovalStatus',
        'bizUnitCn' => 'BizUnitCn',
        'bizUnitId' => 'BizUnitId',
        'cn' => 'Cn',
        'containedBizEvents' => 'ContainedBizEvents',
        'dataDomainId' => 'DataDomainId',
        'deleting' => 'Deleting',
        'des' => 'Des',
        'gmtCreate' => 'GmtCreate',
        'gmtModified' => 'GmtModified',
        'hasDependcy' => 'HasDependcy',
        'id' => 'Id',
        'lastModifier' => 'LastModifier',
        'lastModifierName' => 'LastModifierName',
        'name' => 'Name',
        'nodeCns' => 'NodeCns',
        'nodeNames' => 'NodeNames',
        'nodes' => 'Nodes',
        'offlining' => 'Offlining',
        'onlineStatus' => 'OnlineStatus',
        'owner' => 'Owner',
        'ownerName' => 'OwnerName',
        'precursorBizProcesses' => 'PrecursorBizProcesses',
        'projectId' => 'ProjectId',
        'publishing' => 'Publishing',
        'refFactTableCount' => 'RefFactTableCount',
        'refRelations' => 'RefRelations',
        'status' => 'Status',
        'submitComment' => 'SubmitComment',
        'submitting' => 'Submitting',
        'tenantId' => 'TenantId',
        'type' => 'Type',
    ];

    public function validate()
    {
        if (\is_array($this->containedBizEvents)) {
            Model::validateArray($this->containedBizEvents);
        }
        if (\is_array($this->nodeCns)) {
            Model::validateArray($this->nodeCns);
        }
        if (\is_array($this->nodeNames)) {
            Model::validateArray($this->nodeNames);
        }
        if (\is_array($this->nodes)) {
            Model::validateArray($this->nodes);
        }
        if (\is_array($this->precursorBizProcesses)) {
            Model::validateArray($this->precursorBizProcesses);
        }
        if (\is_array($this->refRelations)) {
            Model::validateArray($this->refRelations);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->approvalProcessId) {
            $res['ApprovalProcessId'] = $this->approvalProcessId;
        }

        if (null !== $this->approvalStatus) {
            $res['ApprovalStatus'] = $this->approvalStatus;
        }

        if (null !== $this->bizUnitCn) {
            $res['BizUnitCn'] = $this->bizUnitCn;
        }

        if (null !== $this->bizUnitId) {
            $res['BizUnitId'] = $this->bizUnitId;
        }

        if (null !== $this->cn) {
            $res['Cn'] = $this->cn;
        }

        if (null !== $this->containedBizEvents) {
            if (\is_array($this->containedBizEvents)) {
                $res['ContainedBizEvents'] = [];
                $n1 = 0;
                foreach ($this->containedBizEvents as $item1) {
                    $res['ContainedBizEvents'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->dataDomainId) {
            $res['DataDomainId'] = $this->dataDomainId;
        }

        if (null !== $this->deleting) {
            $res['Deleting'] = $this->deleting;
        }

        if (null !== $this->des) {
            $res['Des'] = $this->des;
        }

        if (null !== $this->gmtCreate) {
            $res['GmtCreate'] = $this->gmtCreate;
        }

        if (null !== $this->gmtModified) {
            $res['GmtModified'] = $this->gmtModified;
        }

        if (null !== $this->hasDependcy) {
            $res['HasDependcy'] = $this->hasDependcy;
        }

        if (null !== $this->id) {
            $res['Id'] = $this->id;
        }

        if (null !== $this->lastModifier) {
            $res['LastModifier'] = $this->lastModifier;
        }

        if (null !== $this->lastModifierName) {
            $res['LastModifierName'] = $this->lastModifierName;
        }

        if (null !== $this->name) {
            $res['Name'] = $this->name;
        }

        if (null !== $this->nodeCns) {
            if (\is_array($this->nodeCns)) {
                $res['NodeCns'] = [];
                $n1 = 0;
                foreach ($this->nodeCns as $item1) {
                    $res['NodeCns'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nodeNames) {
            if (\is_array($this->nodeNames)) {
                $res['NodeNames'] = [];
                $n1 = 0;
                foreach ($this->nodeNames as $item1) {
                    $res['NodeNames'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->nodes) {
            if (\is_array($this->nodes)) {
                $res['Nodes'] = [];
                $n1 = 0;
                foreach ($this->nodes as $item1) {
                    $res['Nodes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->offlining) {
            $res['Offlining'] = $this->offlining;
        }

        if (null !== $this->onlineStatus) {
            $res['OnlineStatus'] = $this->onlineStatus;
        }

        if (null !== $this->owner) {
            $res['Owner'] = $this->owner;
        }

        if (null !== $this->ownerName) {
            $res['OwnerName'] = $this->ownerName;
        }

        if (null !== $this->precursorBizProcesses) {
            if (\is_array($this->precursorBizProcesses)) {
                $res['PrecursorBizProcesses'] = [];
                $n1 = 0;
                foreach ($this->precursorBizProcesses as $item1) {
                    $res['PrecursorBizProcesses'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->publishing) {
            $res['Publishing'] = $this->publishing;
        }

        if (null !== $this->refFactTableCount) {
            $res['RefFactTableCount'] = $this->refFactTableCount;
        }

        if (null !== $this->refRelations) {
            if (\is_array($this->refRelations)) {
                $res['RefRelations'] = [];
                $n1 = 0;
                foreach ($this->refRelations as $item1) {
                    $res['RefRelations'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
        }

        if (null !== $this->submitComment) {
            $res['SubmitComment'] = $this->submitComment;
        }

        if (null !== $this->submitting) {
            $res['Submitting'] = $this->submitting;
        }

        if (null !== $this->tenantId) {
            $res['TenantId'] = $this->tenantId;
        }

        if (null !== $this->type) {
            $res['Type'] = $this->type;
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
        if (isset($map['ApprovalProcessId'])) {
            $model->approvalProcessId = $map['ApprovalProcessId'];
        }

        if (isset($map['ApprovalStatus'])) {
            $model->approvalStatus = $map['ApprovalStatus'];
        }

        if (isset($map['BizUnitCn'])) {
            $model->bizUnitCn = $map['BizUnitCn'];
        }

        if (isset($map['BizUnitId'])) {
            $model->bizUnitId = $map['BizUnitId'];
        }

        if (isset($map['Cn'])) {
            $model->cn = $map['Cn'];
        }

        if (isset($map['ContainedBizEvents'])) {
            if (!empty($map['ContainedBizEvents'])) {
                $model->containedBizEvents = [];
                $n1 = 0;
                foreach ($map['ContainedBizEvents'] as $item1) {
                    $model->containedBizEvents[$n1] = containedBizEvents::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['DataDomainId'])) {
            $model->dataDomainId = $map['DataDomainId'];
        }

        if (isset($map['Deleting'])) {
            $model->deleting = $map['Deleting'];
        }

        if (isset($map['Des'])) {
            $model->des = $map['Des'];
        }

        if (isset($map['GmtCreate'])) {
            $model->gmtCreate = $map['GmtCreate'];
        }

        if (isset($map['GmtModified'])) {
            $model->gmtModified = $map['GmtModified'];
        }

        if (isset($map['HasDependcy'])) {
            $model->hasDependcy = $map['HasDependcy'];
        }

        if (isset($map['Id'])) {
            $model->id = $map['Id'];
        }

        if (isset($map['LastModifier'])) {
            $model->lastModifier = $map['LastModifier'];
        }

        if (isset($map['LastModifierName'])) {
            $model->lastModifierName = $map['LastModifierName'];
        }

        if (isset($map['Name'])) {
            $model->name = $map['Name'];
        }

        if (isset($map['NodeCns'])) {
            if (!empty($map['NodeCns'])) {
                $model->nodeCns = [];
                $n1 = 0;
                foreach ($map['NodeCns'] as $item1) {
                    $model->nodeCns[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['NodeNames'])) {
            if (!empty($map['NodeNames'])) {
                $model->nodeNames = [];
                $n1 = 0;
                foreach ($map['NodeNames'] as $item1) {
                    $model->nodeNames[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Nodes'])) {
            if (!empty($map['Nodes'])) {
                $model->nodes = [];
                $n1 = 0;
                foreach ($map['Nodes'] as $item1) {
                    $model->nodes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['Offlining'])) {
            $model->offlining = $map['Offlining'];
        }

        if (isset($map['OnlineStatus'])) {
            $model->onlineStatus = $map['OnlineStatus'];
        }

        if (isset($map['Owner'])) {
            $model->owner = $map['Owner'];
        }

        if (isset($map['OwnerName'])) {
            $model->ownerName = $map['OwnerName'];
        }

        if (isset($map['PrecursorBizProcesses'])) {
            if (!empty($map['PrecursorBizProcesses'])) {
                $model->precursorBizProcesses = [];
                $n1 = 0;
                foreach ($map['PrecursorBizProcesses'] as $item1) {
                    $model->precursorBizProcesses[$n1] = precursorBizProcesses::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['Publishing'])) {
            $model->publishing = $map['Publishing'];
        }

        if (isset($map['RefFactTableCount'])) {
            $model->refFactTableCount = $map['RefFactTableCount'];
        }

        if (isset($map['RefRelations'])) {
            if (!empty($map['RefRelations'])) {
                $model->refRelations = [];
                $n1 = 0;
                foreach ($map['RefRelations'] as $item1) {
                    $model->refRelations[$n1] = refRelations::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        if (isset($map['SubmitComment'])) {
            $model->submitComment = $map['SubmitComment'];
        }

        if (isset($map['Submitting'])) {
            $model->submitting = $map['Submitting'];
        }

        if (isset($map['TenantId'])) {
            $model->tenantId = $map['TenantId'];
        }

        if (isset($map['Type'])) {
            $model->type = $map['Type'];
        }

        return $model;
    }
}
