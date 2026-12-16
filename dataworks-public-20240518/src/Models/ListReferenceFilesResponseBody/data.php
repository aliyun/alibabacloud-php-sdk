<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListReferenceFilesResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dataworkspublic\V20240518\Models\ListReferenceFilesResponseBody\data\referenceFiles;

class data extends Model
{
    /**
     * @var int
     */
    public $pageNumber;

    /**
     * @var int
     */
    public $pageSize;

    /**
     * @var referenceFiles[]
     */
    public $referenceFiles;

    /**
     * @var int
     */
    public $totalCount;
    protected $_name = [
        'pageNumber' => 'PageNumber',
        'pageSize' => 'PageSize',
        'referenceFiles' => 'ReferenceFiles',
        'totalCount' => 'TotalCount',
    ];

    public function validate()
    {
        if (\is_array($this->referenceFiles)) {
            Model::validateArray($this->referenceFiles);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->pageNumber) {
            $res['PageNumber'] = $this->pageNumber;
        }

        if (null !== $this->pageSize) {
            $res['PageSize'] = $this->pageSize;
        }

        if (null !== $this->referenceFiles) {
            if (\is_array($this->referenceFiles)) {
                $res['ReferenceFiles'] = [];
                $n1 = 0;
                foreach ($this->referenceFiles as $item1) {
                    $res['ReferenceFiles'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->totalCount) {
            $res['TotalCount'] = $this->totalCount;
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
        if (isset($map['PageNumber'])) {
            $model->pageNumber = $map['PageNumber'];
        }

        if (isset($map['PageSize'])) {
            $model->pageSize = $map['PageSize'];
        }

        if (isset($map['ReferenceFiles'])) {
            if (!empty($map['ReferenceFiles'])) {
                $model->referenceFiles = [];
                $n1 = 0;
                foreach ($map['ReferenceFiles'] as $item1) {
                    $model->referenceFiles[$n1] = referenceFiles::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['TotalCount'])) {
            $model->totalCount = $map['TotalCount'];
        }

        return $model;
    }
}
