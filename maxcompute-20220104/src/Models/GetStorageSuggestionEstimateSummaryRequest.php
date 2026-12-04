<?php

// This file is auto-generated, don't edit it. Thanks.

namespace AlibabaCloud\SDK\MaxCompute\V20220104\Models;

use AlibabaCloud\Dara\Model;

class GetStorageSuggestionEstimateSummaryRequest extends Model
{
    /**
     * @var int
     */
    public $dayToLongTerm;

    /**
     * @var int
     */
    public $dayToLowFrequency;

    /**
     * @var string
     */
    public $region;

    /**
     * @var string
     */
    public $tenantId;
    protected $_name = [
        'dayToLongTerm' => 'dayToLongTerm',
        'dayToLowFrequency' => 'dayToLowFrequency',
        'region' => 'region',
        'tenantId' => 'tenantId',
    ];

    public function validate()
    {
        parent::validate();
    }

    public function toArray($noStream = false)
    {
        $res = [];
        if (null !== $this->dayToLongTerm) {
            $res['dayToLongTerm'] = $this->dayToLongTerm;
        }

        if (null !== $this->dayToLowFrequency) {
            $res['dayToLowFrequency'] = $this->dayToLowFrequency;
        }

        if (null !== $this->region) {
            $res['region'] = $this->region;
        }

        if (null !== $this->tenantId) {
            $res['tenantId'] = $this->tenantId;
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
        if (isset($map['dayToLongTerm'])) {
            $model->dayToLongTerm = $map['dayToLongTerm'];
        }

        if (isset($map['dayToLowFrequency'])) {
            $model->dayToLowFrequency = $map['dayToLowFrequency'];
        }

        if (isset($map['region'])) {
            $model->region = $map['region'];
        }

        if (isset($map['tenantId'])) {
            $model->tenantId = $map['tenantId'];
        }

        return $model;
    }
}
