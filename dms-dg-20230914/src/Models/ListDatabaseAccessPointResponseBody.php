<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dmsdg\V20230914\Models;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\ListDatabaseAccessPointResponseBody\accessDeniedDetail;
use AlibabaCloud\SDK\Dmsdg\V20230914\Models\ListDatabaseAccessPointResponseBody\dbInstanceAccessPointList;

class ListDatabaseAccessPointResponseBody extends Model
{
    /**
     * @var accessDeniedDetail
     */
    public $accessDeniedDetail;

    /**
     * @var string
     */
    public $code;

    /**
     * @var int
     */
    public $count;

    /**
     * @var dbInstanceAccessPointList[]
     */
    public $dbInstanceAccessPointList;

    /**
     * @var string
     */
    public $errorMsg;

    /**
     * @var string
     */
    public $requestId;

    /**
     * @var string
     */
    public $success;
    protected $_name = [
        'accessDeniedDetail' => 'AccessDeniedDetail',
        'code' => 'Code',
        'count' => 'Count',
        'dbInstanceAccessPointList' => 'DbInstanceAccessPointList',
        'errorMsg' => 'ErrorMsg',
        'requestId' => 'RequestId',
        'success' => 'Success',
    ];

    public function validate()
    {
        if (null !== $this->accessDeniedDetail) {
            $this->accessDeniedDetail->validate();
        }
        if (\is_array($this->dbInstanceAccessPointList)) {
            Model::validateArray($this->dbInstanceAccessPointList);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accessDeniedDetail) {
            $res['AccessDeniedDetail'] = null !== $this->accessDeniedDetail ? $this->accessDeniedDetail->toArray($noStream) : $this->accessDeniedDetail;
        }

        if (null !== $this->code) {
            $res['Code'] = $this->code;
        }

        if (null !== $this->count) {
            $res['Count'] = $this->count;
        }

        if (null !== $this->dbInstanceAccessPointList) {
            if (\is_array($this->dbInstanceAccessPointList)) {
                $res['DbInstanceAccessPointList'] = [];
                $n1 = 0;
                foreach ($this->dbInstanceAccessPointList as $item1) {
                    $res['DbInstanceAccessPointList'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->errorMsg) {
            $res['ErrorMsg'] = $this->errorMsg;
        }

        if (null !== $this->requestId) {
            $res['RequestId'] = $this->requestId;
        }

        if (null !== $this->success) {
            $res['Success'] = $this->success;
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
        if (isset($map['AccessDeniedDetail'])) {
            $model->accessDeniedDetail = accessDeniedDetail::fromMap($map['AccessDeniedDetail']);
        }

        if (isset($map['Code'])) {
            $model->code = $map['Code'];
        }

        if (isset($map['Count'])) {
            $model->count = $map['Count'];
        }

        if (isset($map['DbInstanceAccessPointList'])) {
            if (!empty($map['DbInstanceAccessPointList'])) {
                $model->dbInstanceAccessPointList = [];
                $n1 = 0;
                foreach ($map['DbInstanceAccessPointList'] as $item1) {
                    $model->dbInstanceAccessPointList[$n1] = dbInstanceAccessPointList::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['ErrorMsg'])) {
            $model->errorMsg = $map['ErrorMsg'];
        }

        if (isset($map['RequestId'])) {
            $model->requestId = $map['RequestId'];
        }

        if (isset($map['Success'])) {
            $model->success = $map['Success'];
        }

        return $model;
    }
}
