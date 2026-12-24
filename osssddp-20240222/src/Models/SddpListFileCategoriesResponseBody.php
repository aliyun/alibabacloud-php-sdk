<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\OssSddp\V20240222\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\OssSddp\V20240222\Models\SddpListFileCategoriesResponseBody\fileCategoryList;

class SddpListFileCategoriesResponseBody extends Model
{
    /**
     * @var fileCategoryList[]
     */
    public $fileCategoryList;

    /**
     * @var string
     */
    public $requestId;
    protected $_name = [
        'fileCategoryList' => 'FileCategoryList',
        'requestId' => 'RequestId',
    ];

    public function validate()
    {
        if (\is_array($this->fileCategoryList)) {
            Model::validateArray($this->fileCategoryList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->fileCategoryList) {
            if (\is_array($this->fileCategoryList)) {
                $res['FileCategoryList'] = [];
                $n1 = 0;
                foreach ($this->fileCategoryList as $item1) {
                    $res['FileCategoryList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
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
        if (isset($map['FileCategoryList'])) {
            if (!empty($map['FileCategoryList'])) {
                $model->fileCategoryList = [];
                $n1 = 0;
                foreach ($map['FileCategoryList'] as $item1) {
                    $model->fileCategoryList[$n1] = fileCategoryList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        return $model;
    }
}
