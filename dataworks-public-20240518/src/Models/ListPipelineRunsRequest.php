<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models;

use AlibabaCloud\Dara\Model;

class ListPipelineRunsRequest extends Model
{
    /**
     * @var string
     */
    public $creator;

    /**
     * @var int
     */
    public $modifyTimeFrom;

    /**
     * @var int
     */
    public $modifyTimeTo;

    /**
     * @var string
     */
    public $objectId;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var int
     */
    public $projectId;

    /**
     * @var string
     */
    public $status;
    protected $_name = [
        'creator' => 'Creator',
        'modifyTimeFrom' => 'ModifyTimeFrom',
        'modifyTimeTo' => 'ModifyTimeTo',
        'objectId' => 'ObjectId',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'projectId' => 'ProjectId',
        'status' => 'Status',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->creator) {
            $res['Creator'] = $this->creator;
        }

        if (null !== $this->modifyTimeFrom) {
            $res['ModifyTimeFrom'] = $this->modifyTimeFrom;
        }

        if (null !== $this->modifyTimeTo) {
            $res['ModifyTimeTo'] = $this->modifyTimeTo;
        }

        if (null !== $this->objectId) {
            $res['ObjectId'] = $this->objectId;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->projectId) {
            $res['ProjectId'] = $this->projectId;
        }

        if (null !== $this->status) {
            $res['Status'] = $this->status;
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
        if (isset($map['Creator'])) {
            $model->creator = $map['Creator'];
        }

        if (isset($map['ModifyTimeFrom'])) {
            $model->modifyTimeFrom = $map['ModifyTimeFrom'];
        }

        if (isset($map['ModifyTimeTo'])) {
            $model->modifyTimeTo = $map['ModifyTimeTo'];
        }

        if (isset($map['ObjectId'])) {
            $model->objectId = $map['ObjectId'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ProjectId'])) {
            $model->projectId = $map['ProjectId'];
        }

        if (isset($map['Status'])) {
            $model->status = $map['Status'];
        }

        return $model;
    }
}
