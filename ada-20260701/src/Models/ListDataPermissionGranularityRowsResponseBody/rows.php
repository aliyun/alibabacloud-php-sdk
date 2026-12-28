<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionGranularityRowsResponseBody;

use AlibabaCloud\Dara\Model;
use AlibabaCloud\SDK\Ada\V20260701\Models\ListDataPermissionGranularityRowsResponseBody\rows\matchedPrincipals;

class rows extends Model
{
    /**
     * @var string
     */
    public $customerUserId;

    /**
     * @var mixed[]
     */
    public $dimensions;

    /**
     * @var string
     */
    public $lastRequestId;

    /**
     * @var matchedPrincipals[]
     */
    public $matchedPrincipals;

    /**
     * @var string
     */
    public $remark;

    /**
     * @var int
     */
    public $updatedAtMs;
    protected $_name = [
        'customerUserId' => 'CustomerUserId',
        'dimensions' => 'Dimensions',
        'lastRequestId' => 'LastRequestId',
        'matchedPrincipals' => 'MatchedPrincipals',
        'remark' => 'Remark',
        'updatedAtMs' => 'UpdatedAtMs',
    ];

    public function validate()
    {
        if (\is_array($this->dimensions)) {
            Model::validateArray($this->dimensions);
        }
        if (\is_array($this->matchedPrincipals)) {
            Model::validateArray($this->matchedPrincipals);
        }
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->customerUserId) {
            $res['CustomerUserId'] = $this->customerUserId;
        }

        if (null !== $this->dimensions) {
            if (\is_array($this->dimensions)) {
                $res['Dimensions'] = [];
                foreach ($this->dimensions as $key1 => $value1) {
                    $res['Dimensions'][$key1] = $value1;
                }
            }
        }

        if (null !== $this->lastRequestId) {
            $res['LastRequestId'] = $this->lastRequestId;
        }

        if (null !== $this->matchedPrincipals) {
            if (\is_array($this->matchedPrincipals)) {
                $res['MatchedPrincipals'] = [];
                $n1 = 0;
                foreach ($this->matchedPrincipals as $item1) {
                    $res['MatchedPrincipals'][$n1] = null !== $item1 ? $item1->toArray($noStream) : $item1;
                    ++$n1;
                }
            }
        }

        if (null !== $this->remark) {
            $res['Remark'] = $this->remark;
        }

        if (null !== $this->updatedAtMs) {
            $res['UpdatedAtMs'] = $this->updatedAtMs;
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
        if (isset($map['CustomerUserId'])) {
            $model->customerUserId = $map['CustomerUserId'];
        }

        if (isset($map['Dimensions'])) {
            if (!empty($map['Dimensions'])) {
                $model->dimensions = [];
                foreach ($map['Dimensions'] as $key1 => $value1) {
                    $model->dimensions[$key1] = $value1;
                }
            }
        }

        if (isset($map['LastRequestId'])) {
            $model->lastRequestId = $map['LastRequestId'];
        }

        if (isset($map['MatchedPrincipals'])) {
            if (!empty($map['MatchedPrincipals'])) {
                $model->matchedPrincipals = [];
                $n1 = 0;
                foreach ($map['MatchedPrincipals'] as $item1) {
                    $model->matchedPrincipals[$n1] = matchedPrincipals::fromMap($item1);
                    ++$n1;
                }
            }
        }

        if (isset($map['Remark'])) {
            $model->remark = $map['Remark'];
        }

        if (isset($map['UpdatedAtMs'])) {
            $model->updatedAtMs = $map['UpdatedAtMs'];
        }

        return $model;
    }
}
