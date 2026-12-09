<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Bailian\V20231229\Models;

use AlibabaCloud\Dara\Model;

class ListIndexFileDetailsRequest extends Model
{
    /**
     * @var string
     */
    public $documentName;

    /**
     * @var string
     */
    public $documentStatus;

    /**
     * @var string
     */
    public $enableNameLike;

    /**
     * @var string[]
     */
    public $fileIds;

    /**
     * @var string
     */
    public $indexId;

    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;
    protected $_name = [
        'documentName' => 'DocumentName',
        'documentStatus' => 'DocumentStatus',
        'enableNameLike' => 'EnableNameLike',
        'fileIds' => 'FileIds',
        'indexId' => 'IndexId',
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
    ];

    public function validate()
    {
        if (\is_array($this->fileIds)) {
            Model::validateArray($this->fileIds);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->documentName) {
            $res['DocumentName'] = $this->documentName;
        }

        if (null !== $this->documentStatus) {
            $res['DocumentStatus'] = $this->documentStatus;
        }

        if (null !== $this->enableNameLike) {
            $res['EnableNameLike'] = $this->enableNameLike;
        }

        if (null !== $this->fileIds) {
            if (\is_array($this->fileIds)) {
                $res['FileIds'] = [];
                $n1 = 0;
                foreach ($this->fileIds as $item1) {
                    $res['FileIds'][$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->indexId) {
            $res['IndexId'] = $this->indexId;
        }

        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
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
        if (isset($map['DocumentName'])) {
            $model->documentName = $map['DocumentName'];
        }

        if (isset($map['DocumentStatus'])) {
            $model->documentStatus = $map['DocumentStatus'];
        }

        if (isset($map['EnableNameLike'])) {
            $model->enableNameLike = $map['EnableNameLike'];
        }

        if (isset($map['FileIds'])) {
            if (!empty($map['FileIds'])) {
                $model->fileIds = [];
                $n1 = 0;
                foreach ($map['FileIds'] as $item1) {
                    $model->fileIds[$n1] = $item1;
                    ++$n1;
                }
            }
        }

        if (isset($map['IndexId'])) {
            $model->indexId = $map['IndexId'];
        }

        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        return $model;
    }
}
