<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\ModelStudio\V20260210\Models;

use AlibabaCloud\Dara\Model;

class QueryPayAsYouGoQuotaRuleShrinkRequest extends Model
{
    /**
     * @var string
     */
    public $accSubObjType;

    /**
     * @var string
     */
    public $accSubObjValuesShrink;

    /**
     * @var string
     */
    public $billTime;
    protected $_name = [
        'accSubObjType' => 'accSubObjType',
        'accSubObjValuesShrink' => 'accSubObjValues',
        'billTime' => 'billTime',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->accSubObjType) {
            $res['accSubObjType'] = $this->accSubObjType;
        }

        if (null !== $this->accSubObjValuesShrink) {
            $res['accSubObjValues'] = $this->accSubObjValuesShrink;
        }

        if (null !== $this->billTime) {
            $res['billTime'] = $this->billTime;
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
        if (isset($map['accSubObjType'])) {
            $model->accSubObjType = $map['accSubObjType'];
        }

        if (isset($map['accSubObjValues'])) {
            $model->accSubObjValuesShrink = $map['accSubObjValues'];
        }

        if (isset($map['billTime'])) {
            $model->billTime = $map['billTime'];
        }

        return $model;
    }
}
