<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\DlfNext\V20250310\Models;

use AlibabaCloud\Dara\Model;

class CleanRoom extends Model
{
    /**
     * @var string[]
     */
    public $allowedRuntimes;

    /**
     * @var string
     */
    public $callerAlias;

    /**
     * @var bool
     */
    public $callerCanExecute;

    /**
     * @var bool
     */
    public $callerCanManage;

    /**
     * @var string
     */
    public $callerStatus;

    /**
     * @var string
     */
    public $cleanRoomId;

    /**
     * @var string
     */
    public $cleanRoomName;

    /**
     * @var CleanRoomCollaborator[]
     */
    public $collaborators;

    /**
     * @var string
     */
    public $comment;

    /**
     * @var int
     */
    public $createdAt;

    /**
     * @var string
     */
    public $createdBy;

    /**
     * @var CleanRoomOutputDestination[]
     */
    public $outputDestinations;

    /**
     * @var string
     */
    public $owner;

    /**
     * @var int
     */
    public $ownerTenantId;

    /**
     * @var string
     */
    public $status;

    /**
     * @var int
     */
    public $updatedAt;

    /**
     * @var string
     */
    public $updatedBy;
    protected $_name = [
        'allowedRuntimes' => 'allowedRuntimes',
        'callerAlias' => 'callerAlias',
        'callerCanExecute' => 'callerCanExecute',
        'callerCanManage' => 'callerCanManage',
        'callerStatus' => 'callerStatus',
        'cleanRoomId' => 'cleanRoomId',
        'cleanRoomName' => 'cleanRoomName',
        'collaborators' => 'collaborators',
        'comment' => 'comment',
        'createdAt' => 'createdAt',
        'createdBy' => 'createdBy',
        'outputDestinations' => 'outputDestinations',
        'owner' => 'owner',
        'ownerTenantId' => 'ownerTenantId',
        'status' => 'status',
        'updatedAt' => 'updatedAt',
        'updatedBy' => 'updatedBy',
    ];

    public function validate()
    {
        if (\is_array($this->allowedRuntimes)) {
            Model::validateArray($this->allowedRuntimes);
        }
        if (\is_array($this->collaborators)) {
            Model::validateArray($this->collaborators);
        }
        if (\is_array($this->outputDestinations)) {
            Model::validateArray($this->outputDestinations);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->allowedRuntimes) {
            if (\is_array($this->allowedRuntimes)) {
                $res['allowedRuntimes'] = [];
                $n1 = 0;
                foreach ($this->allowedRuntimes as $item1) {
                    $res['allowedRuntimes'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->callerAlias) {
            $res['callerAlias'] = $this->callerAlias;
        }

        if (null !== $this->callerCanExecute) {
            $res['callerCanExecute'] = $this->callerCanExecute;
        }

        if (null !== $this->callerCanManage) {
            $res['callerCanManage'] = $this->callerCanManage;
        }

        if (null !== $this->callerStatus) {
            $res['callerStatus'] = $this->callerStatus;
        }

        if (null !== $this->cleanRoomId) {
            $res['cleanRoomId'] = $this->cleanRoomId;
        }

        if (null !== $this->cleanRoomName) {
            $res['cleanRoomName'] = $this->cleanRoomName;
        }

        if (null !== $this->collaborators) {
            if (\is_array($this->collaborators)) {
                $res['collaborators'] = [];
                $n1 = 0;
                foreach ($this->collaborators as $item1) {
                    $res['collaborators'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->comment) {
            $res['comment'] = $this->comment;
        }

        if (null !== $this->createdAt) {
            $res['createdAt'] = $this->createdAt;
        }

        if (null !== $this->createdBy) {
            $res['createdBy'] = $this->createdBy;
        }

        if (null !== $this->outputDestinations) {
            if (\is_array($this->outputDestinations)) {
                $res['outputDestinations'] = [];
                $n1 = 0;
                foreach ($this->outputDestinations as $item1) {
                    $res['outputDestinations'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->owner) {
            $res['owner'] = $this->owner;
        }

        if (null !== $this->ownerTenantId) {
            $res['ownerTenantId'] = $this->ownerTenantId;
        }

        if (null !== $this->status) {
            $res['status'] = $this->status;
        }

        if (null !== $this->updatedAt) {
            $res['updatedAt'] = $this->updatedAt;
        }

        if (null !== $this->updatedBy) {
            $res['updatedBy'] = $this->updatedBy;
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
        if (isset($map['allowedRuntimes'])) {
            if (!empty($map['allowedRuntimes'])) {
                $model->allowedRuntimes = [];
                $n1 = 0;
                foreach ($map['allowedRuntimes'] as $item1) {
                    $model->allowedRuntimes[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['callerAlias'])) {
            $model->callerAlias = $map['callerAlias'];
        }

        if (isset($map['callerCanExecute'])) {
            $model->callerCanExecute = $map['callerCanExecute'];
        }

        if (isset($map['callerCanManage'])) {
            $model->callerCanManage = $map['callerCanManage'];
        }

        if (isset($map['callerStatus'])) {
            $model->callerStatus = $map['callerStatus'];
        }

        if (isset($map['cleanRoomId'])) {
            $model->cleanRoomId = $map['cleanRoomId'];
        }

        if (isset($map['cleanRoomName'])) {
            $model->cleanRoomName = $map['cleanRoomName'];
        }

        if (isset($map['collaborators'])) {
            if (!empty($map['collaborators'])) {
                $model->collaborators = [];
                $n1 = 0;
                foreach ($map['collaborators'] as $item1) {
                    $model->collaborators[$n1] = CleanRoomCollaborator::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['comment'])) {
            $model->comment = $map['comment'];
        }

        if (isset($map['createdAt'])) {
            $model->createdAt = $map['createdAt'];
        }

        if (isset($map['createdBy'])) {
            $model->createdBy = $map['createdBy'];
        }

        if (isset($map['outputDestinations'])) {
            if (!empty($map['outputDestinations'])) {
                $model->outputDestinations = [];
                $n1 = 0;
                foreach ($map['outputDestinations'] as $item1) {
                    $model->outputDestinations[$n1] = CleanRoomOutputDestination::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['owner'])) {
            $model->owner = $map['owner'];
        }

        if (isset($map['ownerTenantId'])) {
            $model->ownerTenantId = $map['ownerTenantId'];
        }

        if (isset($map['status'])) {
            $model->status = $map['status'];
        }

        if (isset($map['updatedAt'])) {
            $model->updatedAt = $map['updatedAt'];
        }

        if (isset($map['updatedBy'])) {
            $model->updatedBy = $map['updatedBy'];
        }

        return $model;
    }
}
