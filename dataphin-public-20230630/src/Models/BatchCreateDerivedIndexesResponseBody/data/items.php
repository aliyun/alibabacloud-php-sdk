<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\Dataphinpublic\V20230630\Models\BatchCreateDerivedIndexesResponseBody\data;

use AlibabaCloud\Dara\Model;

class items extends Model
{
    /**
     * @var int
     */
    public $derivedIndexId;

    /**
     * @var int
     */
    public $domainSummaryId;
    protected $_name = [
        'derivedIndexId' => 'DerivedIndexId',
        'domainSummaryId' => 'DomainSummaryId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->derivedIndexId) {
            $res['DerivedIndexId'] = $this->derivedIndexId;
        }

        if (null !== $this->domainSummaryId) {
            $res['DomainSummaryId'] = $this->domainSummaryId;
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
        if (isset($map['DerivedIndexId'])) {
            $model->derivedIndexId = $map['DerivedIndexId'];
        }

        if (isset($map['DomainSummaryId'])) {
            $model->domainSummaryId = $map['DomainSummaryId'];
        }

        return $model;
    }
}
